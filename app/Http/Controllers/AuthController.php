<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    /**
     * Tampilkan form login pelanggan.
     */
    public function showLogin()
    {
        if (session('customer_id')) {
            return redirect()->route('user.profile');
        }

        return view('pages.auth.login');
    }

    /**
     * Login customer menggunakan tabel customers.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $customer = DB::table('customers')
            ->where('email', $credentials['email'])
            ->first();

        $passwordValid = false;
        if ($customer) {
            if (Hash::check($credentials['password'], $customer->password)) {
                $passwordValid = true;
            } elseif ($customer->password === $credentials['password']) {
                // Auto-upgrade password plaintext lama ke format Hash Bcrypt
                DB::table('customers')
                    ->where('id_customer', $customer->id_customer)
                    ->update([
                        'password' => Hash::make($credentials['password']),
                    ]);
                $passwordValid = true;
            }
        }

        if (!$passwordValid) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi yang Anda masukkan salah.'])
                ->withInput($request->only('email'));
        }

        $request->session()->regenerate();
        $request->session()->put('customer_id', $customer->id_customer);
        $request->session()->put('customer_name', $customer->nama);

        return redirect()
            ->intended(route('user.profile'))
            ->with('success', 'Selamat datang kembali, ' . $customer->nama . '!');
    }

    /**
     * Tampilkan form registrasi pelanggan.
     */
    public function showRegister()
    {
        if (session('customer_id')) {
            return redirect()->route('user.profile');
        }

        return view('pages.auth.register');
    }

    /**
     * Registrasi customer baru ke tabel customers di MySQL.
     */
    public function register(Request $request)
    {
        $data = [
            'nama' => $request->input('nama') ?? $request->input('name'),
            'email' => $request->input('email'),
            'password' => $request->input('password'),
            'password_confirmation' => $request->input('password_confirmation'),
            'no_telp' => $request->input('no_telp') ?? $request->input('phone'),
            'alamat' => $request->input('alamat') ?? $request->input('address'),
        ];

        $rules = [
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:customers,email',
            'password' => 'required|string|min:6',
            'no_telp' => 'nullable|string|max:30',
            'alamat' => 'required|string|max:1000',
        ];

        if ($request->filled('password_confirmation')) {
            $rules['password'] .= '|confirmed';
        }

        $validated = Validator::make($data, $rules, [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nama.max' => 'Nama lengkap maksimal 255 karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Alamat email ini sudah terdaftar. Silakan login.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'no_telp.max' => 'Nomor handphone maksimal 30 karakter.',
            'alamat.required' => 'Alamat lengkap / alamat rumah wajib diisi untuk keperluan pengiriman.',
            'alamat.max' => 'Alamat pengiriman maksimal 1000 karakter.',
        ])->validate();

        $customerId = DB::table('customers')->insertGetId([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'no_telp' => $validated['no_telp'] ?? null,
            'alamat' => $validated['alamat'] ?? null,
        ], 'id_customer');

        $request->session()->regenerate();
        $request->session()->put('customer_id', $customerId);
        $request->session()->put('customer_name', $validated['nama']);

        return redirect()
            ->route('user.profile')
            ->with('success', 'Akun Anda berhasil didaftarkan dan Anda telah masuk!');
    }

    /**
     * Logout customer dan hapus sesi secara menyeluruh.
     */
    public function logout(Request $request)
    {
        $request->session()->forget(['customer_id', 'customer_name']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('success', 'Anda telah berhasil keluar dari akun.');
    }
}
