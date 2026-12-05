<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Menampilkan Halaman Profil Akun Pengguna / Pelanggan.
     */
    public function profile()
    {
        return view('pages.user-profile');
    }
}
