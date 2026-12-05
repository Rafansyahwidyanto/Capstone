<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    /**
     * Menampilkan form login admin.
     */
    public function showLoginForm()
    {
        return view('admin.login');
    }

    /**
     * Proses autentikasi admin (dummy login untuk prototype).
     */
    public function login(Request $request)
    {
        // Langsung arahkan ke dashboard admin untuk keperluan clickable prototype
        return redirect()->route('admin.dashboard');
    }

    /**
     * Logout admin.
     */
    public function logout(Request $request)
    {
        return redirect()->route('admin.login');
    }
}
