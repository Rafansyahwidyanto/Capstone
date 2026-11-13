<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WishlistController extends Controller
{
    /**
     * Menampilkan Halaman Wishlist / Favorit Item Pelanggan.
     */
    public function index()
    {
        return view('pages.wishlist');
    }
}
