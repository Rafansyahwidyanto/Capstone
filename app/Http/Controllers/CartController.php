<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    /**
     * Menampilkan Halaman Keranjang dan Pembayaran (Checkout).
     * Hanya pelanggan yang sudah login (session customer_id) yang boleh mengakses.
     */
    public function index()
    {
        if (!session('customer_id')) {
            return redirect()->route('auth.login')
                ->with('error', 'Silakan masuk ke akun Anda terlebih dahulu untuk mengakses keranjang belanja.');
        }

        $customer = DB::table('customers')
            ->where('id_customer', session('customer_id'))
            ->first();

        return view('pages.cart', compact('customer'));
    }

    /**
     * Sinkronisasi data keranjang belanja customer ke database MySQL.
     */
    public function sync(Request $request)
    {
        $customerId = session('customer_id');
        if (!$customerId) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $items = $request->input('items', []);

        DB::transaction(function () use ($customerId, $items) {
            // Dapatkan atau buat entri cart untuk customer ini
            $cart = DB::table('carts')->where('id_customer', $customerId)->first();
            if (!$cart) {
                $cartId = DB::table('carts')->insertGetId([
                    'id_customer' => $customerId,
                ], 'id_cart');
            } else {
                $cartId = $cart->id_cart;
            }

            // Hapus isi cart lama
            DB::table('cart_items')->where('id_cart', $cartId)->delete();

            // Masukkan item baru
            if (!empty($items)) {
                $productIds = array_column($items, 'id');
                $validProductIds = DB::table('products')
                    ->whereIn('id_produk', $productIds)
                    ->pluck('id_produk')
                    ->toArray();

                $toInsert = [];
                foreach ($items as $item) {
                    $pid = (int) ($item['id'] ?? 0);
                    if (in_array($pid, $validProductIds)) {
                        $toInsert[] = [
                            'id_cart' => $cartId,
                            'id_produk' => $pid,
                            'qty' => max(1, (int) ($item['qty'] ?? 1)),
                            'size' => $item['size'] ?? '1 Liter',
                        ];
                    }
                }

                if (!empty($toInsert)) {
                    DB::table('cart_items')->insert($toInsert);
                }
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Keranjang berhasil disinkronkan dengan database.',
            'count' => count($items),
        ]);
    }

    /**
     * Bersihkan keranjang belanja customer dari database MySQL.
     */
    public function clear(Request $request)
    {
        $customerId = session('customer_id');
        if ($customerId) {
            $cart = DB::table('carts')->where('id_customer', $customerId)->first();
            if ($cart) {
                DB::table('cart_items')->where('id_cart', $cart->id_cart)->delete();
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Keranjang berhasil dikosongkan.',
        ]);
    }
}
