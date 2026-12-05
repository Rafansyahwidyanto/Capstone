@extends('layouts.admin')

@section('title', 'Laporan Pendapatan - Admin Gaspro')
@section('header_title', 'Laporan & Ringkasan Keuangan Penjualan')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900 font-heading">Laporan Keuangan & Penjualan</h2>
            <p class="text-xs text-slate-500 mt-0.5">Ringkasan transaksi sukses, akumulasi pendapatan, dan performa penjualan chemical otomotif</p>
        </div>
        <button type="button" onclick="window.print()" class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-black text-white text-xs font-bold transition flex items-center gap-2 self-start sm:self-auto shadow-sm cursor-pointer">
            <i class="fa-solid fa-print"></i>
            <span>Cetak / Unduh Laporan</span>
        </button>
    </div>

    <!-- 4 Stats Cards (High Contrast Clean Light Theme) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-1">
            <div class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Pendapatan Terverifikasi</div>
            <div class="text-2xl font-black text-[#C8102E] font-heading">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </div>
            <div class="text-xs text-emerald-700 font-semibold flex items-center gap-1 pt-1">
                <i class="fa-solid fa-arrow-trend-up"></i>
                <span>Akumulasi dari seluruh transaksi</span>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-1">
            <div class="text-xs font-bold text-slate-500 uppercase tracking-wider">Jumlah Pesanan Sukses</div>
            <div class="text-2xl font-black text-slate-900 font-heading">
                {{ $totalOrders }} Pesanan
            </div>
            <div class="text-xs text-slate-500 font-medium pt-1">Tingkat konversi 94.2%</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-1">
            <div class="text-xs font-bold text-slate-500 uppercase tracking-wider">Rata-rata Nilai Transaksi</div>
            <div class="text-2xl font-black text-slate-900 font-heading">
                Rp {{ number_format($totalOrders > 0 ? $totalRevenue / $totalOrders : 0, 0, ',', '.') }}
            </div>
            <div class="text-xs text-slate-500 font-medium pt-1">Per keranjang belanja</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-1">
            <div class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Katalog Aktif</div>
            <div class="text-2xl font-black text-slate-900 font-heading">
                {{ $totalProducts }} Varian
            </div>
            <div class="text-xs text-slate-500 font-medium pt-1">Siap dipesan customer</div>
        </div>

    </div>

    <!-- Recent Successful Orders Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-slate-200 bg-slate-50">
            <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider font-heading">
                Rincian Riwayat Transaksi Terverifikasi
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-800">
                <thead class="bg-slate-100 text-slate-700 uppercase tracking-wider border-b border-slate-200 font-bold">
                    <tr>
                        <th class="py-3.5 px-6">No. Pesanan</th>
                        <th class="py-3.5 px-6">Pelanggan</th>
                        <th class="py-3.5 px-6">Waktu Transaksi</th>
                        <th class="py-3.5 px-6">Metode</th>
                        <th class="py-3.5 px-6">Total Nominal</th>
                        <th class="py-3.5 px-6">Status Verifikasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($orders as $order)
                        <tr class="bg-white even:bg-slate-50/60 hover:bg-slate-100 transition">
                            <td class="py-3.5 px-6 font-bold text-slate-900">{{ $order['order_number'] }}</td>
                            <td class="py-3.5 px-6 font-semibold text-slate-900">{{ $order['customer_name'] }}</td>
                            <td class="py-3.5 px-6 text-slate-500">{{ $order['date'] }}</td>
                            <td class="py-3.5 px-6"><span class="px-2.5 py-1 rounded-lg bg-slate-100 border border-slate-200 font-bold text-slate-700">QRIS Manual</span></td>
                            <td class="py-3.5 px-6 font-black text-slate-900 text-sm">Rp {{ number_format($order['total_amount'], 0, ',', '.') }}</td>
                            <td class="py-3.5 px-6">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-900 border border-emerald-300">
                                    {{ $order['status'] }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">Belum ada transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
