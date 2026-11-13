@extends('layouts.admin')

@section('title', 'Laporan Pendapatan - Admin Gaspro')
@section('header_title', 'Laporan & Ringkasan Keuangan Penjualan')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-neutral-900 font-heading">Laporan Keuangan & Penjualan</h2>
            <p class="text-xs text-neutral-500 mt-0.5">Ringkasan transaksi sukses, akumulasi pendapatan, dan performa penjualan chemical otomotif</p>
        </div>
        <button type="button" onclick="window.print()" class="px-4 py-2 rounded-xl bg-neutral-800 hover:bg-neutral-700 text-white text-xs font-bold transition flex items-center gap-2 self-start sm:self-auto shadow-sm">
            <i class="fa-solid fa-print"></i>
            <span>Cetak / Unduh Laporan</span>
        </button>
    </div>

    <!-- 4 Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-neutral-200 p-6 shadow-sm space-y-1">
            <div class="text-xs font-bold text-neutral-400 uppercase tracking-wider">Total Pendapatan Terverifikasi</div>
            <div class="text-2xl font-black text-[#C8102E] font-heading">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </div>
            <div class="text-xs text-emerald-600 font-semibold flex items-center gap-1 pt-1">
                <i class="fa-solid fa-arrow-trend-up"></i>
                <span>Akumulasi dari seluruh transaksi</span>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-neutral-200 p-6 shadow-sm space-y-1">
            <div class="text-xs font-bold text-neutral-400 uppercase tracking-wider">Jumlah Pesanan Sukses</div>
            <div class="text-2xl font-black text-[#111111] font-heading">
                {{ $totalOrders }} Pesanan
            </div>
            <div class="text-xs text-neutral-400 pt-1">Tingkat konversi 94.2%</div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-neutral-200 p-6 shadow-sm space-y-1">
            <div class="text-xs font-bold text-neutral-400 uppercase tracking-wider">Rata-rata Nilai Transaksi</div>
            <div class="text-2xl font-black text-[#111111] font-heading">
                Rp {{ number_format($totalOrders > 0 ? $totalRevenue / $totalOrders : 0, 0, ',', '.') }}
            </div>
            <div class="text-xs text-neutral-400 pt-1">Per keranjang belanja</div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-neutral-200 p-6 shadow-sm space-y-1">
            <div class="text-xs font-bold text-neutral-400 uppercase tracking-wider">Total Katalog Aktif</div>
            <div class="text-2xl font-black text-[#111111] font-heading">
                {{ $totalProducts }} Varian
            </div>
            <div class="text-xs text-neutral-400 pt-1">Siap dipesan customer</div>
        </div>

    </div>

    <!-- Recent Successful Orders Table -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-neutral-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-neutral-100 bg-neutral-50/50">
            <h3 class="text-xs font-bold text-neutral-700 uppercase tracking-wider">
                Rincian Riwayat Transaksi Terverifikasi
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-neutral-700">
                <thead class="bg-neutral-50 text-neutral-500 uppercase tracking-wider border-b border-neutral-200 font-bold">
                    <tr>
                        <th class="py-3.5 px-6">No. Pesanan</th>
                        <th class="py-3.5 px-6">Pelanggan</th>
                        <th class="py-3.5 px-6">Waktu Transaksi</th>
                        <th class="py-3.5 px-6">Metode</th>
                        <th class="py-3.5 px-6">Total Nominal</th>
                        <th class="py-3.5 px-6">Status Verifikasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100">
                    @forelse ($orders as $order)
                        <tr class="hover:bg-neutral-50">
                            <td class="py-3.5 px-6 font-bold text-neutral-900">{{ $order['order_number'] }}</td>
                            <td class="py-3.5 px-6 font-semibold">{{ $order['customer_name'] }}</td>
                            <td class="py-3.5 px-6 text-neutral-500">{{ $order['date'] }}</td>
                            <td class="py-3.5 px-6"><span class="px-2 py-0.5 rounded bg-neutral-100 font-bold text-neutral-700">QRIS Manual</span></td>
                            <td class="py-3.5 px-6 font-black text-neutral-900">Rp {{ number_format($order['total_amount'], 0, ',', '.') }}</td>
                            <td class="py-3.5 px-6">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                    {{ $order['status'] }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-neutral-400">Belum ada transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
