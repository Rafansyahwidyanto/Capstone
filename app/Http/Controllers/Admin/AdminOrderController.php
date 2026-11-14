<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class AdminOrderController extends Controller
{
    /**
     * Menampilkan pesanan dari database MySQL.
     */
    public function index()
    {
        // Menggabungkan nama produk dan jumlah barang per pesanan.
        $itemsSummary = DB::table('order_details as od')
            ->join('products as p', 'p.id_produk', '=', 'od.id_produk')
            ->select('od.id_order')
            ->selectRaw("
                GROUP_CONCAT(
                    CONCAT(p.nama_produk, ' (x', od.qty, ')')
                    ORDER BY od.id_detail SEPARATOR ', '
                ) AS items_summary
            ")
            ->groupBy('od.id_order');

        $orders = DB::table('orders as o')
            ->leftJoin('customers as c', 'c.id_customer', '=', 'o.id_customer')
            ->leftJoinSub($itemsSummary, 'items', function ($join) {
                $join->on('items.id_order', '=', 'o.id_order');
            })
            ->select(
                'o.id_order',
                'o.id_customer',
                'o.tgl_order',
                'o.kurir_pengiriman',
                'o.biaya_pengiriman',
                'o.total_harga',
                'o.status_pesanan',
                'o.no_resi',
                'c.nama as customer_name',
                'c.no_telp as customer_phone',
                'items.items_summary'
            )
            ->orderByDesc('o.tgl_order')
            ->get()
            ->map(function ($order) {
                $date = Carbon::parse($order->tgl_order);

                return [
                    'id' => $order->id_order,
                    'order_number' => '#GSP-' . $date->format('Ymd') . '-' .
                        str_pad($order->id_order, 3, '0', STR_PAD_LEFT),

                    'date' => $date->format('d M Y, H:i'),
                    'customer_name' => $order->customer_name ?? 'Pelanggan',
                    'customer_phone' => $order->customer_phone ?? '-',
                    'items_summary' => $order->items_summary ?? '-',
                    'courier' => $order->kurir_pengiriman,
                    'total_amount' => $order->total_harga,
                    'status' => $order->status_pesanan,
                ];
            });

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Menyimpan perubahan status ke MySQL.
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => [
                'required',
                'in:Menunggu Pembayaran,Menunggu Verifikasi,Diproses,Dikirim,Selesai,Dibatalkan'
            ],
        ]);

        $orderExists = DB::table('orders')
            ->where('id_order', $id)
            ->exists();

        if (!$orderExists) {
            abort(404, 'Pesanan tidak ditemukan.');
        }

        DB::table('orders')
            ->where('id_order', $id)
            ->update([
                'status_pesanan' => $request->status,
            ]);

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Status pesanan berhasil diperbarui!');
    }
}
