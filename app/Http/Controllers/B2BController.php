<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class B2BController extends Controller
{
    /**
     * Menampilkan Halaman B2B / Private Label & Maklon Gaspro.
     */
    public function index()
    {
        return view('pages.b2b');
    }
}
