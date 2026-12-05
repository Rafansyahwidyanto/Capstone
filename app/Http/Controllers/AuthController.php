<?php

namespace App\Http\Controllers;

use App\Models\Customer;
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
            'destination_id' => $request->input('destination_id'),
            'destination_label' => $request->input('destination_label'),
        ];

        $rules = [
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:customers,email',
            'password' => 'required|string|min:6',
            'no_telp' => 'nullable|string|max:30',
            'alamat' => 'required|string|max:1000',
            'destination_id' => 'nullable|string|max:50',
            'destination_label' => 'nullable|string|max:255',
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

        $destinationPair = Customer::normalizeDestinationPair(
            $validated['destination_id'] ?? null,
            $validated['destination_label'] ?? null
        );

        $customer = Customer::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'no_telp' => $validated['no_telp'] ?? null,
            'alamat' => $validated['alamat'] ?? null,
            'destination_id' => $destinationPair['destination_id'],
            'destination_label' => $destinationPair['destination_label'],
        ]);

        $customerId = $customer->id_customer;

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

    /**
     * Tampilkan form tahap 1 lupa password (verifikasi email & no telp).
     */
    public function showForgotPassword()
    {
        if (session('customer_id')) {
            return redirect()->route('user.profile');
        }

        return view('pages.auth.forgot-password');
    }

    /**
     * Proses tahap 1: Verifikasi kecocokan email dan nomor telepon terdaftar di MySQL.
     */
    public function verifyForgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'no_telp' => 'required|string',
        ], [
            'email.required' => 'Alamat email akun wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'no_telp.required' => 'Nomor WhatsApp / telepon wajib diisi.',
        ]);

        $email = trim($request->input('email'));
        $inputPhone = trim($request->input('no_telp'));

        $customer = DB::table('customers')->where('email', $email)->first();

        // Bersihkan digit nomor telepon untuk pencocokan yang fleksibel
        $inputDigits = preg_replace('/[^0-9]/', '', $inputPhone);
        $customerDigits = $customer && $customer->no_telp ? preg_replace('/[^0-9]/', '', $customer->no_telp) : '';

        $isMatch = false;
        if ($customer && !empty($inputDigits) && !empty($customerDigits)) {
            if ($inputDigits === $customerDigits) {
                $isMatch = true;
            } elseif (substr($customerDigits, -9) === substr($inputDigits, -9)) {
                $isMatch = true;
            }
        }

        if (!$isMatch) {
            return back()->withErrors([
                'email' => 'Kombinasi email dan nomor telepon tidak ditemukan atau tidak sesuai data akun terdaftar.',
            ])->withInput($request->only('email', 'no_telp'));
        }

        // Buat token reset sementara yang aman dan simpan di session (berlaku 30 menit)
        $resetToken = bin2hex(random_bytes(32));
        session([
            'password_reset_token' => $resetToken,
            'password_reset_email' => $customer->email,
            'password_reset_customer_id' => $customer->id_customer,
            'password_reset_expires_at' => now()->addMinutes(30)->timestamp,
        ]);

        return redirect()->route('auth.reset-password', ['token' => $resetToken])
            ->with('success', 'Verifikasi identitas berhasil! Silakan tentukan kata sandi baru untuk akun Anda.');
    }

    /**
     * Tampilkan form tahap 2 reset password (input password baru & konfirmasi).
     */
    public function showResetPassword(Request $request)
    {
        $token = $request->query('token') ?? session('password_reset_token');
        $sessToken = session('password_reset_token');
        $expiresAt = session('password_reset_expires_at');
        $customerId = session('password_reset_customer_id');

        if (!$sessToken || !$customerId || $token !== $sessToken || time() > $expiresAt) {
            return redirect()->route('auth.forgot-password')
                ->with('error', 'Sesi pemulihan kata sandi tidak valid atau telah kedaluwarsa. Silakan ulangi verifikasi data akun.');
        }

        $email = session('password_reset_email');
        return view('pages.auth.reset-password', compact('token', 'email'));
    }

    /**
     * Proses tahap 2: Simpan kata sandi baru ke tabel customers di MySQL.
     */
    public function resetPassword(Request $request)
    {
        $sessToken = session('password_reset_token');
        $expiresAt = session('password_reset_expires_at');
        $customerId = session('password_reset_customer_id');
        $token = $request->input('token');

        if (!$sessToken || !$customerId || $token !== $sessToken || time() > $expiresAt) {
            return redirect()->route('auth.forgot-password')
                ->with('error', 'Sesi pemulihan kata sandi tidak valid atau telah kedaluwarsa. Silakan ulangi verifikasi data akun.');
        }

        $request->validate([
            'password' => 'required|string|min:6|confirmed',
        ], [
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        DB::table('customers')->where('id_customer', $customerId)->update([
            'password' => Hash::make($request->input('password')),
        ]);

        // Hapus token pemulihan dari sesi setelah berhasil digunakan
        session()->forget([
            'password_reset_token',
            'password_reset_email',
            'password_reset_customer_id',
            'password_reset_expires_at',
        ]);

        return redirect()->route('auth.login')
            ->with('success', 'Kata sandi berhasil diperbarui. Silakan login dengan kata sandi baru Anda.');
    }
}
