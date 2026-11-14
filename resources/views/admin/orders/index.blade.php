@extends('layouts.admin')

@section('title', 'Pesanan Masuk & Verifikasi - Admin Gaspro')
@section('header_title', 'Manajemen Pesanan & Verifikasi Pembayaran')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-neutral-900 font-heading">Daftar Seluruh Pesanan Pelanggan</h2>
            <p class="text-xs text-neutral-500 mt-0.5">Verifikasi bukti transfer QRIS manual dan perbarui status pemrosesan paket pengiriman</p>
        </div>
    </div>

    <!-- Orders Table Card -->
    <div class="bg-white rounded-2xl border border-neutral-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-neutral-100 flex items-center justify-between bg-neutral-50/50">
            <div class="text-xs font-bold text-neutral-600">
                Total Transaksi: <span class="text-[#C8102E] font-black">{{ count($orders) }}</span> Pesanan
            </div>
            <span class="text-[11px] text-neutral-400">Pembaruan status langsung terlihat di akun pengguna</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-neutral-700">
                <thead class="bg-neutral-50 text-neutral-500 uppercase tracking-wider border-b border-neutral-200 font-bold">
                    <tr>
                        <th class="py-3.5 px-6">No. Pesanan & Waktu</th>
                        <th class="py-3.5 px-6">Pelanggan</th>
                        <th class="py-3.5 px-6">Ringkasan Barang</th>
                        <th class="py-3.5 px-6">Kurir & Ongkir</th>
                        <th class="py-3.5 px-6">Total Tagihan</th>
                        <th class="py-3.5 px-6">Status Saat Ini</th>
                        <th class="py-3.5 px-6 text-center">Ubah Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100">
                    @forelse ($orders as $order)
                        <tr class="hover:bg-neutral-50/80 transition">
                            <td class="py-4 px-6 font-bold text-neutral-900">
                                <div>{{ $order['order_number'] }}</div>
                                <div class="text-[10px] text-neutral-400 font-normal mt-0.5">{{ $order['date'] }}</div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-bold text-neutral-900">{{ $order['customer_name'] }}</div>
                                <div class="text-[10px] text-neutral-400">{{ $order['customer_phone'] }}</div>
                            </td>
                            <td class="py-4 px-6 text-neutral-600 max-w-[220px]">
                                {{ $order['items_summary'] }}
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2 py-0.5 rounded bg-neutral-100 font-semibold text-neutral-700">
                                    {{ $order['courier'] }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="font-black text-sm text-[#C8102E]">
                                    Rp {{ number_format($order['total_amount'], 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                @php
                                    $status = $order['status'];
                                    $badgeClass = match($status) {
                                        'Menunggu Verifikasi' => 'bg-amber-100 text-amber-800 border-amber-300',
                                        'Diproses' => 'bg-blue-100 text-blue-800 border-blue-300',
                                        'Dikirim' => 'bg-purple-100 text-purple-800 border-purple-300',
                                        'Selesai' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                                        default => 'bg-neutral-100 text-neutral-800 border-neutral-300'
                                    };
                                @endphp
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $badgeClass }}">
                                    {{ $status }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <form action="{{ route('admin.orders.updateStatus', $order['id']) }}" method="POST" class="flex items-center justify-center gap-1.5">
                                    @csrf
                                    <select name="status" class="text-xs bg-neutral-50 border border-neutral-300 rounded-lg px-2 py-1 outline-none focus:border-[#C8102E]">
                                       <option value="Menunggu Pembayaran"
    {{ $order['status'] === 'Menunggu Pembayaran' ? 'selected' : '' }}>
    Menunggu Pembayaran
</option> 
                                    <option value="Menunggu Verifikasi" {{ $order['status'] === 'Menunggu Verifikasi' ? 'selected' : '' }}>Menunggu</option>
                                        <option value="Diproses" {{ $order['status'] === 'Diproses' ? 'selected' : '' }}>Diproses</option>
                                        <option value="Dikirim" {{ $order['status'] === 'Dikirim' ? 'selected' : '' }}>Dikirim</option>
                                        <option value="Selesai" {{ $order['status'] === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                        <option value="Dibatalkan" {{ $order['status'] === 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                    </select>
                                    <button type="submit" class="px-2.5 py-1 bg-[#111111] hover:bg-[#C8102E] text-white rounded-lg text-xs font-bold transition" title="Simpan Status">
                                        Update
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-neutral-400">Belum ada data pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
