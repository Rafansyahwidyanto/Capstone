<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class AdminReportController extends Controller
{
    /**
     * Menampilkan laporan penjualan & keuangan langsung dari MySQL.
     */
    public function index()
    {
        $verifiedStatuses = ['Diproses', 'Dikirim', 'Selesai'];

        // Statistik utama dari tabel orders
        $totalRevenue  = DB::table('orders')
            ->whereIn('status_pesanan', $verifiedStatuses)
            ->sum('grand_total');

        $totalOrders   = DB::table('orders')
            ->whereIn('status_pesanan', $verifiedStatuses)
            ->count();

        $totalProducts = DB::table('products')->count();

        $totalCustomers = DB::table('customers')->count();

        // Daftar pesanan (semua status) untuk tabel laporan
        $rawOrders = DB::table('orders as o')
            ->leftJoin('customers as c', 'c.id_customer', '=', 'o.id_customer')
            ->select(
                'o.id_order',
                'o.tgl_order',
                'o.status_pesanan',
                'o.grand_total',
                'o.total_harga',
                'c.nama as customer_name'
            )
            ->orderByDesc('o.tgl_order')
            ->limit(200)
            ->get();

        $orders = $rawOrders->map(function ($o) {
            $date = Carbon::parse($o->tgl_order);
            $grandTotal = (float) ($o->grand_total ?? $o->total_harga ?? 0);
            return [
                'order_number'  => '#GSP-' . $date->format('Ymd') . '-' . str_pad($o->id_order, 3, '0', STR_PAD_LEFT),
                'customer_name' => $o->customer_name ?? 'Pelanggan Gaspro',
                'date'          => $date->format('d M Y, H:i'),
                'total_amount'  => $grandTotal,
                'status'        => $o->status_pesanan,
            ];
        });

        return view('admin.reports.index', compact(
            'totalRevenue',
            'totalOrders',
            'totalProducts',
            'totalCustomers',
            'orders'
        ));
    }
}
