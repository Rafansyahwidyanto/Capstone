<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Product;

class MidtransController extends Controller
{
    private const STOCK_DEDUCTED_STATUSES = ['Diproses', 'Dikirim', 'Selesai'];

    private const PENDING_ORDER_STATUSES = [
        'Menunggu Pembayaran',
        'Menunggu Verifikasi',
        'Menunggu Verifikasi QRIS Manual',
    ];

    public function __construct(protected MidtransService $midtrans)
    {
    }

    /**
     * Webhook resmi Midtrans (POST /midtrans/notification).
     * Memverifikasi SHA-512 signature key lalu memperbarui status pesanan secara otomatis.
     */
    public function notification(Request $request): JsonResponse
    {
        $payload = $request->all();
        Log::info('Midtrans Webhook Incoming', $payload);

        $midtransOrderId = trim((string) ($payload['order_id'] ?? ''));

        // Loloskan tombol "Test Notification" Midtrans Sandbox Dashboard / ping uji kosong
        if ($midtransOrderId === '' || str_starts_with($midtransOrderId, 'payment_notif_test_')) {
            return response()->json([
                'status' => 'ok',
                'message' => 'Test notification acknowledged',
            ], 200);
        }

        if (!$this->midtrans->isValidSignature($payload)) {
            Log::warning('Midtrans webhook invalid signature', [
                'order_id' => $midtransOrderId,
                'status_code' => $payload['status_code'] ?? null,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Invalid Midtrans notification signature.',
            ], 403);
        }

        $order = DB::table('orders')->where('midtrans_order_id', $midtransOrderId)->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found.',
            ], 404);
        }

        $updated = $this->applyTransactionPayload($order, $payload);

        return response()->json([
            'success' => true,
            'message' => 'Midtrans notification processed.',
            'data' => $updated,
        ]);
    }

    /**
     * Sinkronisasi langsung status transaksi dari frontend ke Midtrans Status API
     * (mendukung pengujian localhost XAMPP tanpa webhook ngrok).
     */
    public function syncStatus(Request $request): JsonResponse
    {
        $customerId = session('customer_id');
        $isAdmin = Auth::guard('admin')->check();

        if (!$customerId && !$isAdmin) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan masuk ke akun Anda terlebih dahulu.',
            ], 401);
        }

        $midtransOrderId = trim((string) $request->input('midtrans_order_id', ''));
        $orderId = $request->input('order_id');

        $query = DB::table('orders');
        if ($midtransOrderId !== '') {
            $query->where('midtrans_order_id', $midtransOrderId);
        } elseif (!empty($orderId)) {
            $query->where('id_order', (int) $orderId);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Parameter midtrans_order_id atau order_id wajib dikirim.',
            ], 422);
        }

        $order = $query->first();
        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan tidak ditemukan.',
            ], 404);
        }

        if (!$isAdmin && (int) $order->id_customer !== (int) $customerId) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses ke pesanan ini.',
            ], 403);
        }

        if (empty($order->midtrans_order_id)) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan ini belum memiliki transaksi Midtrans.',
            ], 422);
        }

        $statusRes = $this->midtrans->getTransactionStatus((string) $order->midtrans_order_id);

        if (!$statusRes['success']) {
            // Bila user menutup popup Snap sebelum memilih channel pembayaran, status Midtrans = 404 (belum dipilih)
            if (($statusRes['status_code'] ?? 0) === 404) {
                return response()->json([
                    'success' => true,
                    'pending_selection' => true,
                    'order_id' => $order->id_order,
                    'midtrans_order_id' => $order->midtrans_order_id,
                    'payment_status' => $order->payment_status ?? 'pending',
                    'payment_type' => $order->payment_type,
                    'payment_type_label' => Order::formatPaymentType($order->payment_type),
                    'status_pesanan' => $order->status_pesanan,
                    'message' => $statusRes['message'] ?? 'Menunggu pelanggan memilih metode pembayaran.',
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => $statusRes['message'] ?? 'Gagal mengecek status pembayaran ke Midtrans.',
            ], 502);
        }

        $updated = $this->applyTransactionPayload($order, $statusRes['data'] ?? []);

        return response()->json([
            'success' => true,
            'message' => 'Status pembayaran berhasil disinkronkan dengan Midtrans.',
            'order_id' => $updated['order_id'],
            'midtrans_order_id' => $updated['midtrans_order_id'],
            'payment_status' => $updated['payment_status'],
            'payment_type' => $updated['payment_type'],
            'payment_type_label' => $updated['payment_type_label'],
            'status_pesanan' => $updated['status_pesanan'],
            'paid_at' => $updated['paid_at'],
        ]);
    }

    /**
     * Terapkan perubahan status pembayaran & pesanan secara atomik dan idempoten.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    protected function applyTransactionPayload(object $order, array $payload): array
    {
        $outcome = $this->midtrans->mapTransactionOutcome($payload);

        return DB::transaction(function () use ($order, $outcome) {
            $lockedOrder = DB::table('orders')
                ->where('id_order', $order->id_order)
                ->lockForUpdate()
                ->first();

            $prevOrderStatus = (string) ($lockedOrder->status_pesanan ?? 'Menunggu Pembayaran');
            $paymentStatus = $outcome['payment_status'];
            $paymentType = $outcome['payment_type'] ?: ($lockedOrder->payment_type ?? null);
            $paidAt = $lockedOrder->paid_at ? Carbon::parse($lockedOrder->paid_at) : null;
            $nextOrderStatus = $prevOrderStatus;
            $nextNote = $lockedOrder->catatan_penolakan;

            if ($paymentStatus === 'paid') {
                $paidAt = $paidAt ?? $outcome['paid_at'] ?? Carbon::now();
                if (in_array($prevOrderStatus, self::PENDING_ORDER_STATUSES, true) || in_array($prevOrderStatus, ['Dibatalkan', 'Batal'], true)) {
                    $nextOrderStatus = 'Diproses';
                }
                $nextNote = null;
            } elseif (in_array($paymentStatus, ['expired', 'failed'], true)) {
                $nextOrderStatus = 'Dibatalkan';
                $nextNote = $paymentStatus === 'expired'
                    ? 'Batas waktu pembayaran Midtrans telah berakhir (kedaluwarsa).'
                    : 'Pembayaran dibatalkan atau gagal diproses melalui Midtrans.';
            } else {
                // Pending: pertahankan status menunggu pembayaran jika belum diproses
                if (!in_array($prevOrderStatus, self::STOCK_DEDUCTED_STATUSES, true)) {
                    $nextOrderStatus = 'Menunggu Pembayaran';
                }
                $nextNote = null;
            }

            $updateData = [
                'payment_status' => $paymentStatus,
                'payment_type' => $paymentType,
                'paid_at' => $paidAt,
                'status_pesanan' => $nextOrderStatus,
                'catatan_penolakan' => $nextNote,
            ];

            if ($paymentStatus === 'paid' && empty($lockedOrder->tgl_bayar)) {
                $updateData['tgl_bayar'] = $paidAt;
            }

            DB::table('orders')
                ->where('id_order', $lockedOrder->id_order)
                ->update($updateData);

            // Sinkronkan juga status pada tabel payments
            $paymentMethodLabel = 'Midtrans (' . Order::formatPaymentType($paymentType) . ')';
            DB::table('payments')
                ->where('id_order', $lockedOrder->id_order)
                ->update([
                    'metode_pembayaran' => $paymentMethodLabel,
                    'status_pembayaran' => $outcome['payment_table_status'],
                    'catatan_verifikasi' => $nextNote,
                    'tgl_verifikasi' => $paymentStatus === 'paid' ? $paidAt : null,
                ]);

            // Penyesuaian stok produk secara idempoten (hanya saat transisi masuk/keluar status terproses)
            $wasDeducted = in_array($prevOrderStatus, self::STOCK_DEDUCTED_STATUSES, true);
            $shouldDeduct = in_array($nextOrderStatus, self::STOCK_DEDUCTED_STATUSES, true);

            if ($wasDeducted !== $shouldDeduct) {
                $details = DB::table('order_details')
                    ->where('id_order', $lockedOrder->id_order)
                    ->get();

                foreach ($details as $detail) {
                    if ($shouldDeduct) {
                        Product::where('id_produk', $detail->id_produk)->decrement('stok', $detail->qty);
                    } else {
                        Product::where('id_produk', $detail->id_produk)->increment('stok', $detail->qty);
                    }
                }
            }

            return [
                'order_id' => $lockedOrder->id_order,
                'midtrans_order_id' => $lockedOrder->midtrans_order_id,
                'payment_status' => $paymentStatus,
                'payment_type' => $paymentType,
                'payment_type_label' => Order::formatPaymentType($paymentType),
                'status_pesanan' => $nextOrderStatus,
                'paid_at' => $paidAt ? $paidAt->toIso8601String() : null,
            ];
        });
    }
}
