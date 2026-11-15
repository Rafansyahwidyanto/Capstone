<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminAuthController extends Controller
{
    /**
     * Menampilkan form login admin.
     */
    public function showLoginForm()
    {
        // Jika sudah login, langsung ke dashboard
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    /**
     * Proses autentikasi admin menggunakan guard 'admin' (tabel admins).
     * Credential: username & password (bcrypt).
     * Fallback: jika password belum ter-hash di DB (plain text admin123), cek manual.
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $credentials = [
            'username' => $request->input('username'),
            'password' => $request->input('password'),
        ];

        // Coba login via guard 'admin' (Eloquent + bcrypt)
        if (Auth::guard('admin')->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Selamat datang kembali, ' . Auth::guard('admin')->user()->nama . '!');
        }

        // Fallback: periksa plain text password lama (migrasi database lama)
        $admin = DB::table('admins')->where('username', $request->input('username'))->first();
        if ($admin && $admin->password === $request->input('password')) {
            // Password masih plain text — hash dan simpan ke DB, lalu login via session manual
            DB::table('admins')->where('id_admin', $admin->id_admin)->update([
                'password' => Hash::make($request->input('password')),
            ]);
            // Login ulang setelah update
            if (Auth::guard('admin')->attempt($credentials)) {
                $request->session()->regenerate();
                return redirect()->route('admin.dashboard')
                    ->with('success', 'Login berhasil! Password admin telah diamankan dengan enkripsi.');
            }
        }

        return back()->withErrors([
            'username' => 'Username atau password admin tidak valid.',
        ])->onlyInput('username');
    }

    /**
     * Logout admin — hapus sesi guard 'admin'.
     */
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login')->with('info', 'Anda telah berhasil logout dari panel admin.');
    }
}
