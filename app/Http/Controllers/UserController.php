<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class UserController extends Controller
{
    /**
     * Tampilkan profil akun customer yang sedang login beserta riwayat pesanan.
     */
    public function profile()
    {
        $customerId = session('customer_id');

        if (!$customerId) {
            return redirect()
                ->route('auth.login')
                ->with('error', 'Silakan masuk ke akun Anda terlebih dahulu.');
        }

        $customer = Customer::where('id_customer', $customerId)->first();

        if (!$customer) {
            session()->forget('customer_id');
            return redirect()
                ->route('auth.login')
                ->with('error', 'Akun tidak ditemukan. Silakan login kembali.');
        }

        $orders = DB::table('orders as o')
            ->where('o.id_customer', $customerId)
            ->orderByDesc('o.tgl_order')
            ->get()
            ->map(function ($order) {
                $date = Carbon::parse($order->tgl_order);

                $order->order_number = '#GSP-' .
                    $date->format('Ymd') . '-' .
                    str_pad($order->id_order, 3, '0', STR_PAD_LEFT);

                $order->date_label = $date->format('d M Y, H:i');

                // Grand total dibaca langsung dari database tanpa kalkulasi ulang
                $order->grand_total = $order->grand_total ?? $order->total_harga;

                // Status & metode pembayaran otomatis Midtrans
                $rawPayStatus = strtolower(trim((string) ($order->payment_status ?? '')));
                if ($rawPayStatus === '') {
                    $rawPayStatus = in_array($order->status_pesanan, ['Diproses', 'Dikirim', 'Selesai'], true)
                        ? 'paid'
                        : (in_array($order->status_pesanan, ['Dibatalkan', 'Batal'], true) ? 'failed' : 'pending');
                }
                $order->payment_status = $rawPayStatus;
                $order->payment_type_label = Order::formatPaymentType($order->payment_type ?? null);
                $order->paid_at_label = !empty($order->paid_at)
                    ? Carbon::parse($order->paid_at)->format('d M Y, H:i') . ' WIB'
                    : null;

                // Ambil relasi item pesanan langsung dari tabel order_details & products di MySQL
                $order->items = DB::table('order_details as od')
                    ->join('products as p', 'p.id_produk', '=', 'od.id_produk')
                    ->where('od.id_order', $order->id_order)
                    ->select('od.*', 'p.nama_produk', 'p.gambar', 'p.image', 'p.slug', 'p.ukuran')
                    ->get();

                $order->items_summary = $order->items->map(function ($it) {
                    return $it->nama_produk . ' (x' . $it->qty . ')';
                })->implode(', ');

                return $order;
            });

        return view('pages.user-profile', compact('customer', 'orders'));
    }

    /**
     * Update detail profil pelanggan (nama, no handphone, kota/kecamatan tujuan default, alamat lengkap) ke MySQL.
     */
    public function updateProfile(Request $request)
    {
        $customerId = session('customer_id');

        if (!$customerId) {
            return redirect()
                ->route('auth.login')
                ->with('error', 'Sesi Anda telah berakhir. Silakan login kembali.');
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'no_telp' => 'nullable|string|max:30',
            'alamat' => 'nullable|string|max:1000',
            'destination_id' => 'nullable|string|max:50',
            'destination_label' => 'nullable|string|max:255',
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nama.max' => 'Nama lengkap maksimal 255 karakter.',
            'no_telp.max' => 'Nomor handphone maksimal 30 karakter.',
            'alamat.max' => 'Alamat pengiriman maksimal 1000 karakter.',
        ]);

        $destinationPair = Customer::normalizeDestinationPair(
            $validated['destination_id'] ?? null,
            $validated['destination_label'] ?? null
        );

        Customer::where('id_customer', $customerId)->update([
            'nama' => $validated['nama'],
            'no_telp' => $validated['no_telp'] ?? null,
            'alamat' => $validated['alamat'] ?? null,
            'destination_id' => $destinationPair['destination_id'],
            'destination_label' => $destinationPair['destination_label'],
        ]);

        session(['customer_name' => $validated['nama']]);

        return redirect()
            ->route('user.profile')
            ->with('success', 'Profil dan alamat pengiriman utama Anda berhasil diperbarui!');
    }
}
