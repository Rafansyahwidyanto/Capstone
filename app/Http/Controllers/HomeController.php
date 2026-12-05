<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Menampilkan Halaman Utama / Beranda Gaspro.
     */
    public function index()
    {
        return view('pages.home');
    }
}
