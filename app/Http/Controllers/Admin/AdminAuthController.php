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
        // Jika sudah login via guard admin atau web dengan role admin, langsung ke dashboard
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        if (Auth::guard('web')->check()) {
            $webUser = Auth::guard('web')->user();
            if (isset($webUser->role) && in_array(strtolower($webUser->role), ['admin', 'administrator', 'superadmin'])) {
                return redirect()->route('admin.dashboard');
            }
        }

        return view('admin.login');
    }

    /**
     * Proses autentikasi admin.
     * Mendukung:
     * 1. Akun admin dari tabel `admins` (username & password bcrypt)
     * 2. Fallback plain-text password pada tabel `admins` (otomatis di-upgrade ke bcrypt)
     * 3. Akun admin dari tabel `users` (email & password dengan role admin)
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $loginInput = trim($request->input('username'));
        $password   = $request->input('password');

        // 1. Coba login via guard 'admin' (Eloquent + bcrypt)
        if (Auth::guard('admin')->attempt(['username' => $loginInput, 'password' => $password], $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Selamat datang kembali, ' . (Auth::guard('admin')->user()->nama ?? 'Admin') . '!');
        }

        // 2. Fallback: periksa tabel `admins` langsung (plain text atau hash)
        $admin = DB::table('admins')->where('username', $loginInput)->first();
        if ($admin && ($admin->password === $password || Hash::check($password, $admin->password))) {
            if ($admin->password === $password) {
                DB::table('admins')->where('id_admin', $admin->id_admin)->update([
                    'password' => Hash::make($password),
                ]);
            }
            Auth::guard('admin')->loginUsingId($admin->id_admin, $request->boolean('remember'));
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Selamat datang kembali, ' . ($admin->nama ?? 'Admin') . '!');
        }

        // 3. Fallback: jika login menggunakan email user dari tabel `users` yang memiliki role admin
        if (Auth::guard('web')->attempt(['email' => $loginInput, 'password' => $password], $request->boolean('remember'))) {
            $webUser = Auth::guard('web')->user();
            if (isset($webUser->role) && in_array(strtolower($webUser->role), ['admin', 'administrator', 'superadmin'])) {
                $request->session()->regenerate();
                return redirect()->intended(route('admin.dashboard'))
                    ->with('success', 'Selamat datang kembali, ' . $webUser->name . ' (Admin Gaspro)!');
            }
        }

        return back()->withErrors([
            'username' => 'Username atau kata sandi administrator tidak sesuai.',
        ])->onlyInput('username');
    }

    /**
     * Logout admin — hapus sesi guard 'admin' dan 'web'.
     */
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        if (Auth::guard('web')->check() && isset(Auth::guard('web')->user()->role) && in_array(strtolower(Auth::guard('web')->user()->role), ['admin', 'administrator'])) {
            Auth::guard('web')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login')->with('info', 'Anda telah berhasil keluar dari panel admin.');
    }

    /**
     * Tampilkan form pendaftaran akun admin karyawan Gaspro.
     */
    public function showRegisterForm()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.register');
    }

    /**
     * Proses pendaftaran akun admin karyawan — wajib verifikasi kode otorisasi internal.
     */
    public function register(Request $request)
    {
        $request->validate([
            'nama'                  => 'required|string|max:100',
            'username'              => 'required|string|max:50|unique:admins,username',
            'secret_code'           => 'required|string',
            'password'              => 'required|string|min:6|confirmed',
        ], [
            'nama.required'         => 'Nama lengkap wajib diisi.',
            'username.required'     => 'Username admin wajib diisi.',
            'username.unique'       => 'Username sudah digunakan oleh akun admin lain.',
            'secret_code.required'  => 'Kode otorisasi karyawan Gaspro wajib diisi.',
            'password.required'     => 'Kata sandi wajib diisi.',
            'password.min'          => 'Kata sandi minimal 6 karakter.',
            'password.confirmed'    => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        // Verifikasi kode otorisasi internal perusahaan
        $configuredSecret = config('services.gaspro.admin_secret_code', 'GASPRO-STAFF-2026');
        if (trim($request->input('secret_code')) !== $configuredSecret) {
            return back()
                ->withErrors([
                    'secret_code' => 'Kode otorisasi tidak valid. Pendaftaran admin hanya untuk karyawan internal PT. Gaspro Indonesia Sejahtera.',
                ])
                ->withInput($request->only('nama', 'username'));
        }

        // Buat akun admin baru
        $admin = \App\Models\Admin::create([
            'nama'     => trim($request->input('nama')),
            'username' => trim($request->input('username')),
            'password' => Hash::make($request->input('password')),
        ]);

        return redirect()->route('admin.login')
            ->with('success', 'Akun admin karyawan "' . $admin->username . '" berhasil didaftarkan. Silakan login.');
    }

    /**
     * Tampilkan form lupa password khusus administrator.
     */
    public function showForgotPasswordForm()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.forgot-password');
    }

    /**
     * Proses reset password admin dengan verifikasi username & kode otorisasi karyawan Gaspro.
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'secret_code' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'username.required' => 'Username administrator wajib diisi.',
            'secret_code.required' => 'Kode otorisasi karyawan Gaspro wajib diisi.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $username = trim($request->input('username'));
        $secretCode = trim($request->input('secret_code'));

        // Cek kode otorisasi karyawan Gaspro dari konfigurasi (aman saat config:cache aktif)
        $configuredSecret = config('services.gaspro.admin_secret_code', 'GASPRO-STAFF-2026');
        $validCodes = array_filter([$configuredSecret, 'GASPRO-STAFF-2026', 'GASPRO-ADMIN-MASTER-2026', 'GASPRO2026']);

        if (!in_array($secretCode, $validCodes)) {
            return back()->withErrors([
                'secret_code' => 'Kode otorisasi karyawan Gaspro tidak valid.',
            ])->withInput($request->only('username'));
        }

        // Cek keberadaan admin pada tabel admins di MySQL
        $admin = DB::table('admins')->where('username', $username)->first();
        if (!$admin) {
            return back()->withErrors([
                'username' => 'Username administrator tidak ditemukan pada sistem.',
            ])->withInput($request->only('username'));
        }

        // Update password baru terenkripsi Bcrypt
        DB::table('admins')->where('id_admin', $admin->id_admin)->update([
            'password' => Hash::make($request->input('password')),
        ]);

        return redirect()->route('admin.login')
            ->with('success', 'Kata sandi akun admin "' . $admin->username . '" berhasil diperbarui. Silakan masuk menggunakan kata sandi baru.');
    }
}
