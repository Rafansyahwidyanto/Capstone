<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminStaffController extends Controller
{
    /**
     * Tampilkan daftar seluruh akun admin karyawan.
     */
    public function index()
    {
        $staffList    = Admin::orderBy('id_admin')->get();
        $currentAdmin = Auth::guard('admin')->user();

        return view('admin.staff.index', compact('staffList', 'currentAdmin'));
    }

    /**
     * Tambah akun admin karyawan baru langsung dari dashboard.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'       => 'required|string|max:100',
            'username'   => 'required|string|max:50|unique:admins,username',
            'password'   => 'required|string|min:6|confirmed',
        ], [
            'nama.required'      => 'Nama lengkap wajib diisi.',
            'username.required'  => 'Username admin wajib diisi.',
            'username.unique'    => 'Username sudah digunakan oleh akun admin lain.',
            'password.required'  => 'Kata sandi wajib diisi.',
            'password.min'       => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        Admin::create([
            'nama'     => trim($request->input('nama')),
            'username' => trim($request->input('username')),
            'password' => Hash::make($request->input('password')),
        ]);

        return redirect()->route('admin.staff.index')
            ->with('success', 'Akun admin karyawan "' . trim($request->input('username')) . '" berhasil ditambahkan.');
    }

    /**
     * Hapus akun admin — dilindungi agar tidak bisa hapus akun sendiri.
     */
    public function destroy($id)
    {
        $currentAdmin = Auth::guard('admin')->user();

        if ((int) $id === (int) $currentAdmin->id_admin) {
            return redirect()->route('admin.staff.index')
                ->with('error', 'Anda tidak dapat menghapus akun admin yang sedang aktif login.');
        }

        $admin = Admin::findOrFail($id);
        $nama  = $admin->username;
        $admin->delete();

        return redirect()->route('admin.staff.index')
            ->with('success', 'Akun admin "' . $nama . '" berhasil dihapus.');
    }
}
