<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\Models\Product;

class ProfileController extends Controller
{
    /**
     * Menampilkan Halaman Riwayat Profil dan Pesanan Pengguna.
     * Sumber data tunggal adalah database MySQL (tabel customers, orders, order_details, products).
     */
    public function profile()
    {
        $customerId = session('customer_id');

        if (!$customerId) {
            $firstCust = DB::table('customers')->first();
            if ($firstCust) {
                $customerId = $firstCust->id_customer;
                session(['customer_id' => $customerId]);
            } else {
                return redirect()
                    ->route('auth.login')
                    ->with('error', 'Silakan login terlebih dahulu.');
            }
        }

        $customer = DB::table('customers')
            ->where('id_customer', $customerId)
            ->first();

        if (!$customer) {
            session()->forget('customer_id');
            return redirect()->route('auth.login');
        }

        $orders = DB::table('orders as o')
            ->where('o.id_customer', $customerId)
            ->orderByDesc('o.tgl_order')
            ->get()
            ->map(function ($order) {
                $date = Carbon::parse($order->tgl_order);

                $order->order_number = '#GSP-' .
                    $date->format('Ymd') . '-' .
                    str_pad($order->id_order, 3, '0', STR_PAD_LEFT);

                $order->date_label = $date->format('d M Y, H:i');

                // Grand total dibaca langsung dari database tanpa kalkulasi ulang
                $order->grand_total = $order->grand_total ?? $order->total_harga;

                // Ambil relasi item pesanan langsung dari tabel order_details & products di MySQL
                $order->items = DB::table('order_details as od')
                    ->join('products as p', 'p.id_produk', '=', 'od.id_produk')
                    ->where('od.id_order', $order->id_order)
                    ->select('od.*', 'p.nama_produk', 'p.gambar', 'p.image', 'p.slug', 'p.ukuran')
                    ->get();

                $order->items_summary = $order->items->map(function ($it) {
                    return $it->nama_produk . ' (x' . $it->qty . ')';
                })->implode(', ');

                return $order;
            });

        return view('pages.user-profile', compact('customer', 'orders'));
    }
}
