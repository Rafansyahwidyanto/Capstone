<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function showLogin()
    {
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
        ]);

        $customer = DB::table('customers')
            ->where('email', $credentials['email'])
            ->first();

        if (!$customer || !Hash::check($credentials['password'], $customer->password)) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->withInput($request->only('email'));
        }

        $request->session()->regenerate();

        $request->session()->put('customer_id', $customer->id_customer);

        return redirect()->route('user.profile');
    }

    public function showRegister()
    {
        return view('pages.auth.register');
    }

    /**
     * Registrasi customer baru.
     */
    public function register(Request $request)
    {
        $data = [
            'nama' => $request->input('nama') ?? $request->input('name'),
            'email' => $request->input('email'),
            'password' => $request->input('password'),
            'no_telp' => $request->input('no_telp') ?? $request->input('phone'),
            'alamat' => $request->input('alamat') ?? $request->input('address'),
        ];

        $validated = Validator::make($data, [
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:customers,email',
            'password' => 'required|string|min:8',
            'no_telp' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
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

        return redirect()->route('user.profile');
    }

    /**
     * Logout customer.
     */
    public function logout(Request $request)
    {
        $request->session()->forget('customer_id');
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}

   