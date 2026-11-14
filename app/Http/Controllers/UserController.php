<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class UserController extends Controller
{
    public function profile()
    {
        $customerId = session('customer_id');

        if (!$customerId) {
            return redirect()
                ->route('auth.login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $customer = DB::table('customers')
            ->where('id_customer', $customerId)
            ->first();

        if (!$customer) {
            session()->forget('customer_id');

            return redirect()->route('auth.login');
        }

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
            ->leftJoinSub($itemsSummary, 'items', function ($join) {
                $join->on('items.id_order', '=', 'o.id_order');
            })
            ->where('o.id_customer', $customerId)
            ->select('o.*', 'items.items_summary')
            ->orderByDesc('o.tgl_order')
            ->get()
            ->map(function ($order) {
                $date = Carbon::parse($order->tgl_order);

                $order->order_number = '#GSP-' .
                    $date->format('Ymd') . '-' .
                    str_pad($order->id_order, 3, '0', STR_PAD_LEFT);

                $order->date_label = $date->format('d M Y, H:i');

                return $order;
            });

        return view('pages.user-profile', compact('customer', 'orders'));
    }
}
