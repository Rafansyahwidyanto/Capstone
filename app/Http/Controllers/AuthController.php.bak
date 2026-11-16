<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    /**
     * Menampilkan Halaman Sign In Pelanggan.
     */
    public function showLogin()
    {
        return view('pages.auth.login');
    }

    /**
     * Proses Sign In Dummy (mengembalikan ke Profil User).
     */
    public function login(Request $request)
    {
        return redirect()->route('user.profile');
    }

    /**
     * Menampilkan Halaman Sign Up Pelanggan.
     */
    public function showRegister()
    {
        return view('pages.auth.register');
    }

    /**
     * Proses Sign Up Dummy (mengembalikan ke Profil User).
     */
    public function register(Request $request)
    {
        return redirect()->route('user.profile');
    }

    /**
     * Logout Pelanggan.
     */
    public function logout(Request $request)
    {
        return redirect()->route('home');
    }
}
