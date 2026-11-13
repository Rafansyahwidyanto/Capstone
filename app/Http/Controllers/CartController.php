<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Menampilkan Halaman Keranjang dan Pembayaran (Checkout).
     */
    public function index()
    {
        return view('pages.cart');
    }
}
