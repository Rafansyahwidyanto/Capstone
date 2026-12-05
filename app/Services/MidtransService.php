<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class MidtransService
{
    protected string $serverKey;
    protected string $clientKey;
    protected bool $isProduction;
    protected bool $isSanitized;
    protected bool $is3ds;
    protected string $snapUrl;
    protected string $statusApiBaseUrl;

    public function __construct()
    {
        $this->serverKey = trim((string) config('services.midtrans.server_key', ''));
        $this->clientKey = trim((string) config('services.midtrans.client_key', ''));
        $this->isProduction = (bool) config('services.midtrans.is_production', false);
        $this->isSanitized = (bool) config('services.midtrans.is_sanitized', true);
        $this->is3ds = (bool) config('services.midtrans.is_3ds', true);

        $this->snapUrl = $this->isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $this->statusApiBaseUrl = $this->isProduction
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2';
    }

    /**
     * Pastikan kredensial Server Key Midtrans sudah dikonfigurasi dengan benar.
     */
    public function isConfigured(): bool
    {
        return $this->serverKey !== '' && $this->serverKey !== 'isi_server_key_sandbox_anda';
    }

    /**
     * Siapkan HTTP client Laravel dengan autentikasi Basic Auth Midtrans, timeout 20 detik,
     * dan bypass SSL verification otomatis saat environment local (XAMPP Windows).
     */
    protected function client(): PendingRequest
    {
        $request = Http::withBasicAuth($this->serverKey, '')
            ->acceptJson()
            ->asJson()
            ->timeout(20);

        if (app()->environment('local')) {
            $request = $request->withoutVerifying();
        }

        return $request;
    }

    /**
     * Buat transaksi Midtrans Snap beserta token dan redirect URL.
     *
     * @param  object|array<string, mixed>  $order
     * @param  array<int, array<string, mixed>>  $items
     * @param  object|array<string, mixed>|null  $customer
     * @return array{success: bool, midtrans_order_id?: string, snap_token?: string, token?: string, redirect_url?: string|null, message?: string}
     */
    public function createSnapTransaction(object|array $order, array $items, object|array|null $customer = null): array
    {
        if (!$this->isConfigured()) {
            return [
                'success' => false,
                'message' => 'Kredensial MIDTRANS_SERVER_KEY belum diisi pada file .env. Silakan lengkapi Server Key Sandbox Midtrans Anda.',
            ];
        }

        $orderObj = is_array($order) ? (object) $order : $order;
        $customerObj = is_array($customer) ? (object) $customer : $customer;

        // Buat ID order unik dan aman untuk URL API Midtrans (maks. 50 karakter tanpa '#')
        $baseOrderNumber = trim((string) ($orderObj->order_number ?? ('GSP-' . date('Ymd') . '-' . str_pad((string) ($orderObj->id_order ?? 0), 3, '0', STR_PAD_LEFT))));
        $cleanOrderNumber = preg_replace('/[^A-Za-z0-9\-_]/', '', ltrim($baseOrderNumber, '#')) ?: ('GSP-' . ($orderObj->id_order ?? 0));
        $midtransOrderId = substr($cleanOrderNumber, 0, 35) . '-' . time();

        // Susun item_details untuk setiap produk yang dibeli
        $itemDetails = [];
        $computedSum = 0;

        foreach ($items as $idx => $item) {
            $unitPrice = (int) round((float) ($item['harga_satuan'] ?? $item['price'] ?? 0));
            $qty = max(1, (int) ($item['qty'] ?? $item['quantity'] ?? 1));
            $itemName = trim((string) ($item['nama_produk'] ?? $item['name'] ?? ('Produk #' . ($item['id_produk'] ?? ($idx + 1)))));

            if ($unitPrice <= 0) {
                continue;
            }

            if ($this->isSanitized) {
                $itemName = $this->sanitizeText($itemName);
            }

            $itemDetails[] = [
                'id' => (string) ($item['id_produk'] ?? $item['id'] ?? ('ITEM-' . ($idx + 1))),
                'price' => $unitPrice,
                'quantity' => $qty,
                'name' => mb_substr($itemName, 0, 50),
            ];
            $computedSum += ($unitPrice * $qty);
        }

        // Tambahkan 1 item ongkos kirim agar penjumlahan item_details identik dengan gross_amount
        $shippingCost = (int) round((float) ($orderObj->shipping_cost ?? $orderObj->biaya_pengiriman ?? 0));
        if ($shippingCost > 0) {
            $courierCode = strtoupper(trim((string) ($orderObj->courier ?? '')));
            $courierService = trim((string) ($orderObj->courier_service ?? ''));
            $shippingLabel = trim('Ongkir ' . ($courierCode !== '' ? $courierCode . ' ' . $courierService : ($orderObj->kurir_pengiriman ?? 'Ekspedisi')));

            if ($this->isSanitized) {
                $shippingLabel = $this->sanitizeText($shippingLabel);
            }

            $itemDetails[] = [
                'id' => 'SHIPPING-FEE',
                'price' => $shippingCost,
                'quantity' => 1,
                'name' => mb_substr($shippingLabel, 0, 50),
            ];
            $computedSum += $shippingCost;
        }

        $grossAmount = $computedSum > 0
            ? $computedSum
            : (int) round((float) ($orderObj->grand_total ?? $orderObj->total_harga ?? 0));

        if ($grossAmount <= 0 || empty($itemDetails)) {
            return [
                'success' => false,
                'message' => 'Total tagihan atau rincian produk tidak valid untuk diproses ke Midtrans.',
            ];
        }

        $customerName = trim((string) ($customerObj->nama ?? $customerObj->name ?? 'Pelanggan Gaspro'));
        $customerEmail = trim((string) ($customerObj->email ?? 'customer@gaspro.co.id'));
        $customerPhone = trim((string) ($customerObj->no_telp ?? $customerObj->phone ?? '087713624328'));
        $shippingAddress = trim((string) ($orderObj->alamat_pengiriman ?? $customerObj->alamat ?? 'Indonesia'));
        $destinationLabel = trim((string) ($orderObj->destination_label ?? ''));

        if ($this->isSanitized) {
            $customerName = $this->sanitizeText($customerName);
            $shippingAddress = $this->sanitizeText($shippingAddress);
            $destinationLabel = $this->sanitizeText($destinationLabel);
        }

        $payload = [
            'transaction_details' => [
                'order_id' => $midtransOrderId,
                'gross_amount' => $grossAmount,
            ],
            'item_details' => $itemDetails,
            'customer_details' => [
                'first_name' => mb_substr($customerName, 0, 50),
                'email' => $customerEmail,
                'phone' => $customerPhone,
                'shipping_address' => [
                    'first_name' => mb_substr($customerName, 0, 50),
                    'phone' => $customerPhone,
                    'address' => mb_substr($shippingAddress, 0, 200),
                    'city' => mb_substr($destinationLabel !== '' ? $destinationLabel : 'Indonesia', 0, 50),
                    'country_code' => 'IDN',
                ],
            ],
            'credit_card' => [
                'secure' => $this->is3ds,
            ],
        ];

        try {
            $response = $this->client()->post($this->snapUrl, $payload);

            if (!$response->successful()) {
                $body = $response->json();
                $errorMessage = is_array($body['error_messages'] ?? null)
                    ? implode('; ', $body['error_messages'])
                    : ($body['status_message'] ?? $body['message'] ?? 'Gagal membuat sesi pembayaran Midtrans.');

                Log::warning('Midtrans createSnapTransaction HTTP error', [
                    'status' => $response->status(),
                    'midtrans_order_id' => $midtransOrderId,
                    'body' => $response->body(),
                ]);

                return [
                    'success' => false,
                    'message' => 'Midtrans Snap error: ' . $errorMessage,
                ];
            }

            $json = $response->json();
            $token = (string) ($json['token'] ?? '');

            if ($token === '') {
                return [
                    'success' => false,
                    'message' => 'Token pembayaran Midtrans tidak diterima dari server.',
                ];
            }

            return [
                'success' => true,
                'midtrans_order_id' => $midtransOrderId,
                'snap_token' => $token,
                'token' => $token,
                'redirect_url' => $json['redirect_url'] ?? null,
            ];
        } catch (Throwable $e) {
            Log::error('Midtrans createSnapTransaction exception: ' . $e->getMessage(), [
                'midtrans_order_id' => $midtransOrderId,
            ]);

            return [
                'success' => false,
                'message' => 'Tidak dapat terhubung ke server Midtrans. Silakan coba beberapa saat lagi.',
            ];
        }
    }

    /**
     * Ambil status transaksi terbaru langsung dari API Midtrans (/v2/{order_id}/status).
     *
     * @return array{success: bool, status_code?: int, data?: array<string, mixed>, message?: string}
     */
    public function getTransactionStatus(string $midtransOrderId): array
    {
        $orderId = trim($midtransOrderId);
        if ($orderId === '') {
            return [
                'success' => false,
                'message' => 'ID transaksi Midtrans tidak valid.',
            ];
        }

        if (!$this->isConfigured()) {
            return [
                'success' => false,
                'message' => 'Kredensial MIDTRANS_SERVER_KEY belum dikonfigurasi.',
            ];
        }

        try {
            $url = $this->statusApiBaseUrl . '/' . rawurlencode($orderId) . '/status';
            $response = $this->client()->get($url);
            $json = $response->json() ?? [];

            if (!$response->successful()) {
                $msg = $json['status_message'] ?? 'Transaksi belum tercatat atau gagal mengambil status dari Midtrans.';

                Log::warning('Midtrans getTransactionStatus HTTP error', [
                    'http_status' => $response->status(),
                    'midtrans_order_id' => $orderId,
                    'body' => $response->body(),
                ]);

                return [
                    'success' => false,
                    'status_code' => $response->status(),
                    'data' => is_array($json) ? $json : [],
                    'message' => $msg,
                ];
            }

            // Midtrans dapat mengembalikan HTTP 200 dengan body status_code "404" bila customer belum memilih metode pembayaran di popup
            if ((string) ($json['status_code'] ?? '') === '404') {
                return [
                    'success' => false,
                    'status_code' => 404,
                    'data' => $json,
                    'message' => 'Pelanggan belum memilih metode pembayaran di Midtrans Snap.',
                ];
            }

            return [
                'success' => true,
                'status_code' => $response->status(),
                'data' => $json,
            ];
        } catch (Throwable $e) {
            Log::error('Midtrans getTransactionStatus exception: ' . $e->getMessage(), [
                'midtrans_order_id' => $orderId,
            ]);

            return [
                'success' => false,
                'message' => 'Gagal menghubungi server Midtrans saat memeriksa status pembayaran.',
            ];
        }
    }

    /**
     * Validasi signature SHA-512 notifikasi webhook resmi dari Midtrans.
     * Rumus resmi: SHA512(order_id + status_code + gross_amount + server_key)
     *
     * @param  array<string, mixed>  $payload
     */
    public function isValidSignature(array $payload): bool
    {
        if (!$this->isConfigured()) {
            return false;
        }

        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');

        if ($orderId === '' || $statusCode === '' || $grossAmount === '' || $signatureKey === '') {
            return false;
        }

        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $this->serverKey);

        return hash_equals($expectedSignature, $signatureKey);
    }

    /**
     * Petakan respons transaction_status & fraud_status Midtrans menjadi status aplikasi Gaspro.
     *
     * @param  array<string, mixed>  $payload
     * @return array{payment_status: string, order_status: string, payment_type: string|null, paid_at: Carbon|null, payment_table_status: string}
     */
    public function mapTransactionOutcome(array $payload): array
    {
        $txStatus = strtolower(trim((string) ($payload['transaction_status'] ?? 'pending')));
        $fraudStatus = strtolower(trim((string) ($payload['fraud_status'] ?? '')));
        $paymentType = trim((string) ($payload['payment_type'] ?? '')) ?: null;

        $paidAt = null;
        if (!empty($payload['settlement_time'])) {
            try {
                $paidAt = Carbon::parse((string) $payload['settlement_time']);
            } catch (Throwable) {
                $paidAt = Carbon::now();
            }
        }

        if ($txStatus === 'settlement') {
            return [
                'payment_status' => 'paid',
                'order_status' => 'Diproses',
                'payment_type' => $paymentType,
                'paid_at' => $paidAt ?? Carbon::now(),
                'payment_table_status' => 'Lunas',
            ];
        }

        if ($txStatus === 'capture') {
            if ($fraudStatus === '' || $fraudStatus === 'accept') {
                return [
                    'payment_status' => 'paid',
                    'order_status' => 'Diproses',
                    'payment_type' => $paymentType,
                    'paid_at' => $paidAt ?? Carbon::now(),
                    'payment_table_status' => 'Lunas',
                ];
            }

            return [
                'payment_status' => 'pending',
                'order_status' => 'Menunggu Pembayaran',
                'payment_type' => $paymentType,
                'paid_at' => null,
                'payment_table_status' => 'Menunggu Verifikasi FDS',
            ];
        }

        if ($txStatus === 'expire') {
            return [
                'payment_status' => 'expired',
                'order_status' => 'Dibatalkan',
                'payment_type' => $paymentType,
                'paid_at' => null,
                'payment_table_status' => 'Kedaluwarsa',
            ];
        }

        if (in_array($txStatus, ['deny', 'cancel'], true)) {
            return [
                'payment_status' => 'failed',
                'order_status' => 'Dibatalkan',
                'payment_type' => $paymentType,
                'paid_at' => null,
                'payment_table_status' => 'Gagal / Dibatalkan',
            ];
        }

        return [
            'payment_status' => 'pending',
            'order_status' => 'Menunggu Pembayaran',
            'payment_type' => $paymentType,
            'paid_at' => null,
            'payment_table_status' => 'Menunggu Pembayaran',
        ];
    }

    /**
     * Bersihkan karakter kontrol atau karakter non-standar ketika sanitasi Midtrans diaktifkan.
     */
    protected function sanitizeText(string $text): string
    {
        $clean = preg_replace('/[^\p{L}\p{N}\s\.\,\-\/\(\)\:\#]/u', ' ', $text) ?? $text;
        return trim(preg_replace('/\s+/', ' ', $clean) ?? $clean);
    }
}
