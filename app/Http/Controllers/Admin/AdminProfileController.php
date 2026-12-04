<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminProfileController extends Controller
{
    /**
     * Tampilkan halaman profil admin yang sedang login.
     */
    public function show()
    {
        $admin = Auth::guard('admin')->user();
        return view('admin.profile', compact('admin'));
    }

    /**
     * Perbarui nama lengkap dan username — validasi unik kecuali akun sendiri.
     */
    public function update(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $request->validate([
            'nama'     => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:admins,username,' . $admin->id_admin . ',id_admin',
        ], [
            'nama.required'     => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique'   => 'Username sudah digunakan oleh admin lain.',
        ]);

        Admin::where('id_admin', $admin->id_admin)->update([
            'nama'     => trim($request->input('nama')),
            'username' => trim($request->input('username')),
        ]);

        // Refresh instance guard agar data sesi (nama di sidebar) langsung diperbarui
        Auth::guard('admin')->setUser(Admin::find($admin->id_admin));

        return redirect()->route('admin.profile')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Ubah kata sandi admin — wajib verifikasi password saat ini dulu.
     */
    public function updatePassword(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $request->validate([
            'current_password'      => 'required|string',
            'password'              => 'required|string|min:6|confirmed',
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'password.required'         => 'Password baru wajib diisi.',
            'password.min'              => 'Password baru minimal 6 karakter.',
            'password.confirmed'        => 'Konfirmasi password baru tidak cocok.',
        ]);

        // Ambil data admin langsung dari DB untuk memastikan password hash terbaru
        $adminFresh = Admin::find($admin->id_admin);

        if (!Hash::check($request->input('current_password'), $adminFresh->password)) {
            return back()
                ->withErrors(['current_password' => 'Password saat ini tidak sesuai.'])
                ->withInput();
        }

        Admin::where('id_admin', $admin->id_admin)->update([
            'password' => Hash::make($request->input('password')),
        ]);

        return redirect()->route('admin.profile')
            ->with('success', 'Kata sandi berhasil diperbarui.');
    }
}
