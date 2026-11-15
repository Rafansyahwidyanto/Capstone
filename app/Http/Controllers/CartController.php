<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    /**
     * Menampilkan Halaman Keranjang dan Pembayaran (Checkout).
     */
    public function index()
    {
        $customer = null;
        if (session('customer_id')) {
            $customer = DB::table('customers')
                ->where('id_customer', session('customer_id'))
                ->first();
        }

        return view('pages.cart', compact('customer'));
    }
}
