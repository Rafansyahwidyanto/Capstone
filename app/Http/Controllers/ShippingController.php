<?php

namespace App\Http\Controllers;

use App\Services\RajaOngkirService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ShippingController extends Controller
{
    public function __construct(protected RajaOngkirService $rajaOngkir)
    {
    }

    /**
     * GET /shipping/destinations
     * Cari kecamatan/kota/kode pos tujuan pengiriman via RajaOngkir.
     */
    public function destinations(Request $request): JsonResponse
    {
        $keyword = trim((string) $request->input('q', $request->input('search', '')));

        if (mb_strlen($keyword) < 2) {
            return response()->json([
                'success' => true,
                'data' => [],
            ]);
        }

        $results = $this->rajaOngkir->searchDestination($keyword, 15, 0);

        return response()->json([
            'success' => true,
            'data' => $results,
        ]);
    }

    /**
     * POST /shipping/cost
     * Hitung ongkos kirim otomatis berdasarkan total berat keranjang aktif pelanggan yang sedang login.
     */
    public function cost(Request $request): JsonResponse
    {
        $customerId = session('customer_id');
        if (!$customerId) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan masuk ke akun Anda terlebih dahulu untuk menghitung ongkos kirim.',
                'services' => [],
            ], 401);
        }

        $validated = $request->validate([
            'destination_id' => 'required',
            'courier' => 'required|string|in:jne,jnt,sicepat,pos,tiki,anteraja',
        ], [
            'destination_id.required' => 'Kota / Kecamatan tujuan pengiriman wajib dipilih.',
            'courier.required' => 'Kurir ekspedisi wajib dipilih.',
            'courier.in' => 'Kurir ekspedisi tidak dikenali.',
        ]);

        // Hitung total berat otomatis dari keranjang aktif di database MySQL
        $weightInfo = $this->calculateCustomerCartWeight((int) $customerId, $request->input('items', []));
        $totalWeight = max(100, $weightInfo['weight']);

        $result = $this->rajaOngkir->calculateCost(
            $validated['destination_id'],
            $totalWeight,
            $validated['courier']
        );

        if (!$result['success']) {
            return response()->json([
                'success' => false,
                'message' => $result['message'] ?? 'Gagal menghitung ongkos kirim.',
                'weight' => $totalWeight,
                'courier' => $validated['courier'],
                'services' => [],
            ], 200);
        }

        return response()->json([
            'success' => true,
            'weight' => $totalWeight,
            'total_qty' => $weightInfo['total_qty'],
            'courier' => $validated['courier'],
            'services' => $result['services'],
        ]);
    }

    /**
     * Hitung total berat (gram) dari keranjang aktif pelanggan.
     * Menggunakan kolom berat produk jika ada (> 0), atau fallback default 500 gram per unit.
     *
     * @return array{weight: int, total_qty: int}
     */
    protected function calculateCustomerCartWeight(int $customerId, array $fallbackItems = []): array
    {
        $hasBeratCol = Schema::hasColumn('products', 'berat');
        $hasWeightCol = Schema::hasColumn('products', 'weight');

        $cart = DB::table('carts')->where('id_customer', $customerId)->first();

        $totalWeight = 0;
        $totalQty = 0;

        if ($cart) {
            $selectCols = ['ci.qty', 'p.id_produk'];
            if ($hasBeratCol) {
                $selectCols[] = 'p.berat';
            }
            if ($hasWeightCol) {
                $selectCols[] = 'p.weight';
            }

            $cartItems = DB::table('cart_items as ci')
                ->join('products as p', 'p.id_produk', '=', 'ci.id_produk')
                ->where('ci.id_cart', $cart->id_cart)
                ->select($selectCols)
                ->get();

            foreach ($cartItems as $item) {
                $qty = max(1, (int) $item->qty);
                $rawWeight = 0;
                if ($hasBeratCol && isset($item->berat) && (int) $item->berat > 0) {
                    $rawWeight = (int) $item->berat;
                } elseif ($hasWeightCol && isset($item->weight) && (int) $item->weight > 0) {
                    $rawWeight = (int) $item->weight;
                }

                $unitWeight = $rawWeight > 0 ? $rawWeight : 500;
                $totalWeight += $unitWeight * $qty;
                $totalQty += $qty;
            }
        }

        // Fallback jika cart_items masih kosong atau sedang dalam proses sinkronisasi dari frontend
        if ($totalQty === 0 && !empty($fallbackItems) && is_array($fallbackItems)) {
            $productIds = [];
            foreach ($fallbackItems as $fi) {
                $pid = (int) ($fi['id_produk'] ?? $fi['id'] ?? 0);
                if ($pid > 0) {
                    $productIds[] = $pid;
                }
            }
            $productIds = array_unique($productIds);

            if (!empty($productIds)) {
                $selectCols = ['id_produk'];
                if ($hasBeratCol) {
                    $selectCols[] = 'berat';
                }
                if ($hasWeightCol) {
                    $selectCols[] = 'weight';
                }
                $products = DB::table('products')
                    ->whereIn('id_produk', $productIds)
                    ->select($selectCols)
                    ->get()
                    ->keyBy('id_produk');

                foreach ($fallbackItems as $fi) {
                    $pid = (int) ($fi['id_produk'] ?? $fi['id'] ?? 0);
                    $qty = max(1, (int) ($fi['qty'] ?? 1));
                    if ($pid > 0 && isset($products[$pid])) {
                        $prod = $products[$pid];
                        $rawWeight = 0;
                        if ($hasBeratCol && isset($prod->berat) && (int) $prod->berat > 0) {
                            $rawWeight = (int) $prod->berat;
                        } elseif ($hasWeightCol && isset($prod->weight) && (int) $prod->weight > 0) {
                            $rawWeight = (int) $prod->weight;
                        }
                        $unitWeight = $rawWeight > 0 ? $rawWeight : 500;
                        $totalWeight += $unitWeight * $qty;
                        $totalQty += $qty;
                    }
                }
            }
        }

        // Jika keranjang masih 0 item, terapkan default 500 gram agar estimasi dasar tetap bisa dihitung
        if ($totalWeight <= 0) {
            $totalWeight = 500;
        }

        return [
            'weight' => $totalWeight,
            'total_qty' => $totalQty,
        ];
    }
}
