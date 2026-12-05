<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class AdminDashboardController extends Controller
{
    /**
     * Menampilkan Dashboard Admin dengan statistik real dari MySQL.
     */
    public function index()
    {
        // --- Statistik Utama ---

        // 1. Total Pendapatan (pesanan terverifikasi / sukses)
        $totalRevenue = DB::table('orders')
            ->whereIn('status_pesanan', ['Diproses', 'Dikirim', 'Selesai'])
            ->sum('grand_total');

        // 2. Pesanan yang masih menunggu pembayaran Midtrans
        $pendingVerifications = DB::table('orders')
            ->whereIn('status_pesanan', [
                'Menunggu Pembayaran',
                'Menunggu Verifikasi',
                'Menunggu Verifikasi QRIS Manual',
            ])
            ->count();

        // 3. Total semua pesanan
        $totalOrders = DB::table('orders')->count();

        // 4. Total pelanggan terdaftar
        $totalCustomers = DB::table('customers')->count();

        // 5. Total produk aktif di katalog
        $totalProducts = DB::table('products')->count();

        // 6. Produk dengan stok menipis (stok <= 15)
        $lowStockProducts = DB::table('products')
            ->where('stok', '<=', 15)
            ->where('stok', '>', 0)
            ->count();

        $outOfStockProducts = DB::table('products')
            ->where('stok', '<=', 0)
            ->count();

        // 7. Pesanan terbaru (10 terakhir) untuk tabel ringkasan
        $recentOrders = DB::table('orders as o')
            ->leftJoin('customers as c', 'c.id_customer', '=', 'o.id_customer')
            ->select(
                'o.id_order',
                'o.tgl_order',
                'o.status_pesanan',
                'o.grand_total',
                'o.total_harga',
                'o.payment_status',
                'o.payment_type',
                'c.nama as customer_name'
            )
            ->orderByDesc('o.tgl_order')
            ->limit(10)
            ->get()
            ->map(function ($o) {
                $date = Carbon::parse($o->tgl_order);
                $grandTotal = (float) ($o->grand_total ?? $o->total_harga ?? 0);
                $payStatus = strtolower(trim((string) ($o->payment_status ?? '')));
                if ($payStatus === '') {
                    $payStatus = in_array($o->status_pesanan, ['Diproses', 'Dikirim', 'Selesai'], true)
                        ? 'paid'
                        : (in_array($o->status_pesanan, ['Dibatalkan', 'Batal'], true) ? 'failed' : 'pending');
                }

                return [
                    'id'                 => $o->id_order,
                    'order_number'       => '#GSP-' . $date->format('Ymd') . '-' . str_pad($o->id_order, 3, '0', STR_PAD_LEFT),
                    'customer'           => $o->customer_name ?? 'Pelanggan Gaspro',
                    'date'               => $date->format('d M Y, H:i'),
                    'grand_total'        => $grandTotal,
                    'status'             => $o->status_pesanan,
                    'payment_status'     => $payStatus,
                    'payment_type_label' => Order::formatPaymentType($o->payment_type ?? null),
                ];
            });

        return view('admin.dashboard', compact(
            'totalRevenue',
            'pendingVerifications',
            'totalOrders',
            'totalCustomers',
            'totalProducts',
            'lowStockProducts',
            'outOfStockProducts',
            'recentOrders'
        ));
    }
}
