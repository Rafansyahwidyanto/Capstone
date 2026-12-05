<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class WishlistController extends Controller
{
    /**
     * Menampilkan Halaman Wishlist / Favorit Item Pelanggan.
     */
    public function index()
    {
        return view('pages.wishlist');
    }

    /**
     * Sinkronisasi data wishlist customer ke database MySQL.
     */
    public function sync(Request $request)
    {
        $customerId = session('customer_id');
        if (!$customerId) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $items = $request->input('items', []);

        DB::transaction(function () use ($customerId, $items) {
            // Hapus wishlist lama milik customer ini
            DB::table('wishlists')->where('id_customer', $customerId)->delete();

            if (!empty($items)) {
                $productIds = array_column($items, 'id');
                $validProductIds = DB::table('products')
                    ->whereIn('id_produk', $productIds)
                    ->pluck('id_produk')
                    ->toArray();

                $now = Carbon::now();
                $toInsert = [];
                foreach (array_unique($validProductIds) as $pid) {
                    $toInsert[] = [
                        'id_customer' => $customerId,
                        'id_produk' => $pid,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                if (!empty($toInsert)) {
                    DB::table('wishlists')->insert($toInsert);
                }
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Wishlist berhasil disinkronkan dengan database.',
            'count' => count($items),
        ]);
    }

    /**
     * Toggle item favorit (tambah / hapus) per customer di database MySQL.
     */
    public function toggle(Request $request)
    {
        $customerId = session('customer_id');
        if (!$customerId) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $productId = (int) ($request->input('id_produk') ?? $request->input('id'));
        if (!$productId) {
            return response()->json(['success' => false, 'message' => 'ID Produk tidak valid.'], 400);
        }

        $existing = DB::table('wishlists')
            ->where('id_customer', $customerId)
            ->where('id_produk', $productId)
            ->first();

        if ($existing) {
            DB::table('wishlists')
                ->where('id_customer', $customerId)
                ->where('id_produk', $productId)
                ->delete();

            return response()->json([
                'success' => true,
                'action' => 'removed',
                'message' => 'Produk dihapus dari favorit.',
            ]);
        } else {
            DB::table('wishlists')->insert([
                'id_customer' => $customerId,
                'id_produk' => $productId,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);

            return response()->json([
                'success' => true,
                'action' => 'added',
                'message' => 'Produk ditambahkan ke favorit.',
            ]);
        }
    }
}
