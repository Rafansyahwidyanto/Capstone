<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;

class OrderController extends Controller
{
    /**
     * Detail riwayat pesanan (JSON / View)
     */
    public function show($id)
    {
        $customerId = session('customer_id');

        $order = DB::table('orders')
            ->where('id_order', $id)
            ->when($customerId, function ($q) use ($customerId) {
                return $q->where('id_customer', $customerId);
            })
            ->first();

        if (!$order) {
            return response()->json(['error' => 'Pesanan tidak ditemukan'], 404);
        }

        $items = DB::table('order_details as od')
            ->join('products as p', 'p.id_produk', '=', 'od.id_produk')
            ->where('od.id_order', $id)
            ->select('od.*', 'p.nama_produk', 'p.gambar', 'p.ukuran')
            ->get();

        return response()->json([
            'order' => $order,
            'items' => $items,
        ]);
    }
}
