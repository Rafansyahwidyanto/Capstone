<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\Models\Product;

class CheckoutController extends Controller
{
    /**
     * Hitung ringkasan harga checkout secara real-time dari database MySQL
     */
    public function calculate(Request $request)
    {
        $items = $request->input('items', []);
        $courierCost = (float) $request->input('shipping_cost', 15000);

        if (empty($items)) {
            return response()->json([
                'success' => true,
                'subtotal' => 0,
                'shipping_cost' => 0,
                'discount' => 0,
                'grand_total' => 0,
                'items' => [],
            ]);
        }

        // Kumpulkan ID Produk
        $productIds = [];
        foreach ($items as $item) {
            $id = $item['id_produk'] ?? $item['id'] ?? null;
            if ($id) {
                $productIds[] = $id;
            }
        }
        $productIds = array_unique(array_filter($productIds));

        // Ambil produk langsung dari tabel products di MySQL
        $products = Product::whereIn('id_produk', $productIds)->get()->keyBy('id_produk');

        $subtotal = 0;
        $calculatedItems = [];

        foreach ($items as $item) {
            $id = $item['id_produk'] ?? $item['id'] ?? null;
            $qty = max(1, (int) ($item['qty'] ?? 1));

            if ($id && isset($products[$id])) {
                $product = $products[$id];
                $unitPrice = (float) $product->harga;
                $itemSubtotal = $unitPrice * $qty;
                $subtotal += $itemSubtotal;

                $calculatedItems[] = [
                    'id_produk' => $product->id_produk,
                    'nama_produk' => $product->nama_produk,
                    'harga' => $unitPrice,
                    'qty' => $qty,
                    'subtotal' => $itemSubtotal,
                    'gambar' => $product->gambar,
                    'image' => $product->image,
                ];
            }
        }

        // Diskon QRIS Rp 10.000 jika ada pembelian
        $discount = $subtotal > 0 ? 10000 : 0;
        $grandTotal = max(0, $subtotal + $courierCost - $discount);

        return response()->json([
            'success' => true,
            'subtotal' => $subtotal,
            'shipping_cost' => $courierCost,
            'discount' => $discount,
            'grand_total' => $grandTotal,
            'items' => $calculatedItems,
        ]);
    }

    /**
     * Proses submit checkout / pembuatan order dengan upload bukti transfer
     */
    public function process(Request $request)
    {
        $customerId = session('customer_id');

        if (!$customerId) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan masuk ke akun Anda terlebih dahulu untuk menyelesaikan pesanan.'
            ], 401);
        }

        $customer = DB::table('customers')->where('id_customer', $customerId)->first();
        if (!$customer) {
            session()->forget('customer_id');
            return response()->json([
                'success' => false,
                'message' => 'Data akun pelanggan tidak ditemukan. Silakan login kembali.'
            ], 404);
        }

        // Ambil data items (bisa berupa array atau JSON string dari FormData)
        $items = $request->input('items', []);
        if (is_string($items)) {
            $items = json_decode($items, true) ?? [];
        }

        if (empty($items)) {
            return response()->json([
                'success' => false,
                'message' => 'Keranjang belanja kosong.'
            ], 422);
        }

        // Kumpulkan ID Produk
        $productIds = [];
        foreach ($items as $item) {
            $id = $item['id_produk'] ?? $item['id'] ?? null;
            if ($id) {
                $productIds[] = $id;
            }
        }

        // Ambil harga asli langsung dari MySQL products table
        $products = Product::whereIn('id_produk', array_unique($productIds))->get()->keyBy('id_produk');

        if ($products->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan di database.'
            ], 422);
        }

        $courierName = $request->input('courier_name', 'JNE Express (1-2 Hari)');
        $shippingCost = (float) $request->input('shipping_cost', 15000);
        $shippingAddress = $request->input('shipping_address') ?: ($customer->alamat ?: 'Alamat pengiriman belum diatur');

        $subtotal = 0;
        $orderItemsData = [];

        foreach ($items as $item) {
            $id = $item['id_produk'] ?? $item['id'] ?? null;
            $qty = max(1, (int) ($item['qty'] ?? 1));

            if ($id && isset($products[$id])) {
                $product = $products[$id];
                $unitPrice = (float) $product->harga; // HARGA ASLI DARI DATABASE
                $itemSubtotal = $unitPrice * $qty;
                $subtotal += $itemSubtotal;

                $orderItemsData[] = [
                    'id_produk' => $product->id_produk,
                    'qty' => $qty,
                    'harga_satuan' => $unitPrice,
                    'subtotal' => $itemSubtotal,
                ];
            }
        }

        // Diskon QRIS Rp 10.000
        $discount = $subtotal > 0 ? 10000 : 0;
        $grandTotal = max(0, $subtotal + $shippingCost - $discount);

        // Handle upload file bukti transfer
        $proofPath = 'payment_proofs/sample-qris-receipt.svg';
        if ($request->hasFile('payment_proof') && $request->file('payment_proof')->isValid()) {
            $proofPath = $request->file('payment_proof')->store('payment_proofs', 'public');
        }

        // Simpan ke database dengan transaksi DB
        $orderId = DB::transaction(function () use ($customerId, $shippingAddress, $courierName, $shippingCost, $grandTotal, $orderItemsData, $proofPath) {
            $now = Carbon::now();

            $id = DB::table('orders')->insertGetId([
                'id_customer' => $customerId,
                'tgl_order' => $now,
                'alamat_pengiriman' => $shippingAddress,
                'kurir_pengiriman' => $courierName,
                'biaya_pengiriman' => $shippingCost,
                'no_resi' => null,
                'total_harga' => $grandTotal,
                'grand_total' => $grandTotal,
                'payment_proof' => $proofPath,
                'bukti_pembayaran' => $proofPath,
                'nominal_transfer' => $grandTotal,
                'catatan_penolakan' => null,
                'tgl_bayar' => $now,
                'status_pesanan' => 'Menunggu Verifikasi QRIS Manual',
            ]);

            foreach ($orderItemsData as $od) {
                DB::table('order_details')->insert([
                    'id_order' => $id,
                    'id_produk' => $od['id_produk'],
                    'qty' => $od['qty'],
                    'harga_satuan' => $od['harga_satuan'],
                    'subtotal' => $od['subtotal'],
                ]);
            }

            // Catat juga ke tabel payments
            DB::table('payments')->insert([
                'id_order' => $id,
                'id_admin' => null,
                'metode_pembayaran' => 'QRIS Manual',
                'jumlah_bayar' => $grandTotal,
                'bukti_pembayaran' => $proofPath,
                'status_pembayaran' => 'Menunggu Verifikasi',
                'catatan_verifikasi' => null,
                'tgl_upload' => $now,
                'tgl_verifikasi' => null,
            ]);

            // Bersihkan keranjang belanja customer di database MySQL
            $userCart = DB::table('carts')->where('id_customer', $customerId)->first();
            if ($userCart) {
                DB::table('cart_items')->where('id_cart', $userCart->id_cart)->delete();
            }

            return $id;
        });

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil dibuat.',
            'order_id' => $orderId,
            'grand_total' => $grandTotal,
            'payment_proof' => $proofPath,
            'redirect' => route('user.profile'),
        ]);
    }
}
