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
}
