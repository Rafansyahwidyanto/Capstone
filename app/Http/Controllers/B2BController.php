<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class B2BController extends Controller
{
    /**
     * Menampilkan Halaman B2B / Private Label & Maklon Gaspro.
     */
    public function index()
    {
        $customer = null;
        if (session('customer_id')) {
            $customer = DB::table('customers')
                ->where('id_customer', session('customer_id'))
                ->first();
        }

        return view('pages.b2b', compact('customer'));
    }

    /**
     * Proses pengajuan formulir konsultasi B2B / OEM.
     * Wajib login untuk mengirim form agar tercatat atas akun customer.
     */
    public function store(Request $request)
    {
        $customerId = session('customer_id');

        if (!$customerId) {
            return redirect()
                ->route('auth.login')
                ->with('error', 'Silakan login ke akun Anda terlebih dahulu sebelum mengirim form B2B / OEM agar pengajuan tercatat atas nama akun Anda.');
        }

        $validated = $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'nama_pic' => 'required|string|max:255',
            'no_wa' => 'required|string|max:30',
            'kategori_produk' => 'required|string|max:255',
            'estimasi_volume' => 'nullable|string|max:255',
            'catatan' => 'nullable|string|max:2000',
        ], [
            'nama_perusahaan.required' => 'Nama perusahaan atau brand wajib diisi.',
            'nama_pic.required' => 'Nama penanggung jawab (PIC) wajib diisi.',
            'no_wa.required' => 'Nomor WhatsApp aktif wajib diisi.',
            'kategori_produk.required' => 'Kategori produk yang diinginkan wajib dipilih.',
        ]);

        DB::table('b2b_requests')->insert([
            'id_customer'     => $customerId,
            'nama_perusahaan' => $validated['nama_perusahaan'],
            'nama_pic'        => $validated['nama_pic'],
            'no_wa'           => $validated['no_wa'],
            'kategori_produk' => $validated['kategori_produk'],
            'estimasi_volume' => $validated['estimasi_volume'] ?? null,
            'catatan'         => $validated['catatan'] ?? null,
            'status'          => 'pending',
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        return redirect()
            ->route('b2b')
            ->with('success', 'Permintaan konsultasi maklon B2B Anda berhasil dikirim! Tim account executive kami akan menghubungi Anda dalam waktu 1x24 jam kerja.');
    }
}
