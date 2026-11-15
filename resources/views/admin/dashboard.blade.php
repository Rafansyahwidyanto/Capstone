@extends('layouts.admin')

@section('title', 'Dashboard Administrator - Gaspro Automotive Care')
@section('header_title', 'Ringkasan Manajemen Toko')

@section('content')
<div class="space-y-8">

    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-[#111111] via-[#1c1c1c] to-[#252525] rounded-2xl p-6 sm:p-8 text-white border border-neutral-800 shadow-md flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="space-y-2 text-center md:text-left">
            <span class="inline-block px-3 py-1 rounded-full bg-[#C8102E]/20 text-[#C8102E] border border-[#C8102E]/30 text-xs font-bold uppercase tracking-wider">
                Panel Kontrol Toko
            </span>
            <h2 class="text-2xl font-black font-heading">
                Selamat Datang, {{ Auth::guard('admin')->user()->nama ?? 'Admin Gaspro' }}!
            </h2>
            <p class="text-xs sm:text-sm text-neutral-400 max-w-xl">
                Pantau verifikasi manual bukti transfer QRIS, kelola stok produk chemical otomotif, dan perbarui status pesanan customer secara langsung.
            </p>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('home') }}" class="px-4 py-2.5 rounded-xl bg-neutral-800 hover:bg-neutral-700 text-white text-xs font-bold transition border border-neutral-700 flex items-center gap-2">
                <i class="fa-solid fa-arrow-up-right-from-square text-[#C8102E]"></i>
                <span>Toko Publik Gaspro</span>
            </a>
            <a href="{{ route('admin.orders.index') }}" class="px-4 py-2.5 rounded-xl bg-[#C8102E] hover:bg-[#9B0B22] text-white text-xs font-bold transition shadow-lg shadow-red-900/40 flex items-center gap-2">
                <i class="fa-solid fa-qrcode"></i>
                @if($pendingVerifications > 0)
                    <span>Verifikasi {{ $pendingVerifications }} QRIS Baru</span>
                @else
                    <span>Daftar Pesanan</span>
                @endif
            </a>
        </div>
    </div>

    <!-- 4 Stats Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

        <!-- Stat 1: Total Pendapatan -->
        <a href="{{ route('admin.reports.index') }}" class="bg-white dark:bg-gray-800 rounded-2xl border border-neutral-200 p-6 shadow-sm space-y-2 hover:border-[#C8102E] transition block group">
            <div class="flex items-center justify-between text-neutral-500">
                <span class="text-xs font-bold uppercase tracking-wider">Total Pendapatan</span>
                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-base group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-wallet"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-[#111111] dark:text-white font-heading">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </div>
            <div class="text-xs text-emerald-600 font-semibold flex items-center gap-1">
                <i class="fa-solid fa-arrow-trend-up"></i>
                <span>Dari {{ $totalOrders }} total transaksi</span>
            </div>
        </a>

        <!-- Stat 2: Total Pesanan -->
        <a href="{{ route('admin.orders.index') }}" class="bg-white dark:bg-gray-800 rounded-2xl border border-neutral-200 p-6 shadow-sm space-y-2 hover:border-[#C8102E] transition block group">
            <div class="flex items-center justify-between text-neutral-500">
                <span class="text-xs font-bold uppercase tracking-wider">Pesanan Masuk</span>
                <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-base group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-box"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-[#111111] dark:text-white font-heading">{{ $totalOrders }} Pesanan</div>
            <div class="text-xs text-neutral-400">
                {{ $totalCustomers }} pelanggan terdaftar
            </div>
        </a>

        <!-- Stat 3: Verifikasi QRIS (Urgent) -->
        <a href="{{ route('admin.orders.index') }}" class="bg-white dark:bg-gray-800 rounded-2xl border-2 {{ $pendingVerifications > 0 ? 'border-amber-300' : 'border-neutral-200' }} p-6 shadow-sm space-y-2 block group hover:border-[#C8102E] transition relative">
            <div class="flex items-center justify-between {{ $pendingVerifications > 0 ? 'text-amber-700' : 'text-neutral-500' }}">
                <span class="text-xs font-black uppercase tracking-wider">Verifikasi QRIS</span>
                <div class="w-9 h-9 rounded-xl {{ $pendingVerifications > 0 ? 'bg-amber-100 text-amber-600 animate-bounce' : 'bg-neutral-100 text-neutral-500' }} flex items-center justify-center text-base">
                    <i class="fa-solid fa-qrcode"></i>
                </div>
            </div>
            <div class="text-2xl font-black {{ $pendingVerifications > 0 ? 'text-amber-600' : 'text-neutral-400' }} font-heading">
                {{ $pendingVerifications }} Menunggu
            </div>
            <div class="text-xs {{ $pendingVerifications > 0 ? 'text-amber-700 font-semibold' : 'text-neutral-400' }}">
                {{ $pendingVerifications > 0 ? 'Klik untuk setujui / tolak' : 'Semua bukti terverifikasi ✓' }}
            </div>
        </a>

        <!-- Stat 4: Produk & Stok -->
        <a href="{{ route('admin.products.index') }}" class="bg-white dark:bg-gray-800 rounded-2xl border border-neutral-200 p-6 shadow-sm space-y-2 hover:border-[#C8102E] transition block group">
            <div class="flex items-center justify-between text-neutral-500">
                <span class="text-xs font-bold uppercase tracking-wider">Katalog Produk</span>
                <div class="w-9 h-9 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-base group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-[#111111] dark:text-white font-heading">{{ $totalProducts }} SKU</div>
            <div class="text-xs {{ $lowStockProducts > 0 || $outOfStockProducts > 0 ? 'text-orange-500 font-semibold' : 'text-neutral-400' }}">
                @if($outOfStockProducts > 0)
                    <i class="fa-solid fa-triangle-exclamation"></i> {{ $outOfStockProducts }} Habis • {{ $lowStockProducts }} Menipis
                @elseif($lowStockProducts > 0)
                    <i class="fa-solid fa-triangle-exclamation"></i> {{ $lowStockProducts }} Produk stok menipis
                @else
                    <i class="fa-solid fa-check-circle text-emerald-500"></i> Semua stok tersedia
                @endif
            </div>
        </a>

    </div>

    <!-- Recent Orders Table -->
    @if($recentOrders->count() > 0)
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-neutral-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-neutral-100 flex items-center justify-between bg-neutral-50/50">
            <h3 class="text-xs font-bold text-neutral-700 uppercase tracking-wider">10 Pesanan Terbaru</h3>
            <a href="{{ route('admin.orders.index') }}" class="text-xs text-[#C8102E] font-semibold hover:underline">Lihat Semua →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-neutral-700">
                <thead class="bg-neutral-50 text-neutral-500 uppercase tracking-wider border-b border-neutral-200 font-bold">
                    <tr>
                        <th class="py-3 px-5">No. Pesanan</th>
                        <th class="py-3 px-5">Pelanggan</th>
                        <th class="py-3 px-5">Waktu</th>
                        <th class="py-3 px-5">Total</th>
                        <th class="py-3 px-5">Status</th>
                        <th class="py-3 px-5 text-center">Bukti</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100">
                    @foreach ($recentOrders as $ro)
                        @php
                            $statusColors = [
                                'Menunggu Pembayaran'              => 'bg-yellow-100 text-yellow-800',
                                'Menunggu Verifikasi'              => 'bg-amber-100 text-amber-800',
                                'Menunggu Verifikasi QRIS Manual'  => 'bg-amber-100 text-amber-800',
                                'Diproses'                         => 'bg-blue-100 text-blue-800',
                                'Dikirim'                          => 'bg-indigo-100 text-indigo-800',
                                'Selesai'                          => 'bg-emerald-100 text-emerald-800',
                                'Dibatalkan'                       => 'bg-red-100 text-red-700',
                            ];
                            $badge = $statusColors[$ro['status']] ?? 'bg-neutral-100 text-neutral-700';
                        @endphp
                        <tr class="hover:bg-neutral-50 transition">
                            <td class="py-3.5 px-5 font-bold text-neutral-900">{{ $ro['order_number'] }}</td>
                            <td class="py-3.5 px-5 font-medium">{{ $ro['customer'] }}</td>
                            <td class="py-3.5 px-5 text-neutral-500">{{ $ro['date'] }}</td>
                            <td class="py-3.5 px-5 font-black text-neutral-900">Rp {{ number_format($ro['grand_total'], 0, ',', '.') }}</td>
                            <td class="py-3.5 px-5">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $badge }}">{{ $ro['status'] }}</span>
                            </td>
                            <td class="py-3.5 px-5 text-center">
                                @if($ro['proof_url'])
                                    <a href="{{ $ro['proof_url'] }}" target="_blank" class="text-[#C8102E] hover:underline text-[10px] font-semibold">
                                        <i class="fa-solid fa-image"></i> Lihat
                                    </a>
                                @else
                                    <span class="text-neutral-300 text-[10px]">—</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- Quick Navigation to CRUD Modules -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- Module 1: CRUD Produk -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-neutral-200 p-6 shadow-sm space-y-4 flex flex-col justify-between">
            <div class="space-y-2">
                <div class="w-10 h-10 rounded-xl bg-red-50 text-[#C8102E] flex items-center justify-center text-lg">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
                <h3 class="text-base font-bold text-neutral-900 dark:text-white">Kelola Produk & Stok</h3>
                <p class="text-xs text-neutral-500 leading-relaxed">Tambah varian chemical baru, perbarui harga, ubah stok fisik gudang, dan atur status tayang.</p>
            </div>
            <div class="pt-2 flex items-center gap-2">
                <a href="{{ route('admin.products.index') }}" class="px-3.5 py-2 rounded-lg bg-[#C8102E] text-white text-xs font-bold hover:bg-[#9B0B22] transition">
                    Kelola Produk
                </a>
                <a href="{{ route('admin.products.create') }}" class="px-3 py-2 rounded-lg border border-neutral-300 text-neutral-700 text-xs font-semibold hover:bg-neutral-50 transition">
                    + Tambah
                </a>
            </div>
        </div>

        <!-- Module 2: CRUD Kategori -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-neutral-200 p-6 shadow-sm space-y-4 flex flex-col justify-between">
            <div class="space-y-2">
                <div class="w-10 h-10 rounded-xl bg-red-50 text-[#C8102E] flex items-center justify-center text-lg">
                    <i class="fa-solid fa-tags"></i>
                </div>
                <h3 class="text-base font-bold text-neutral-900 dark:text-white">Kategori Chemical</h3>
                <p class="text-xs text-neutral-500 leading-relaxed">Kelola pengelompokan produk seperti Radiator Coolant, Engine Cleaner, dan Car Care.</p>
            </div>
            <div class="pt-2">
                <a href="{{ route('admin.categories.index') }}" class="px-3.5 py-2 rounded-lg bg-[#111111] text-white text-xs font-bold hover:bg-black transition inline-block">
                    Kelola Kategori
                </a>
            </div>
        </div>

        <!-- Module 3: Pesanan & Pelanggan -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-neutral-200 p-6 shadow-sm space-y-4 flex flex-col justify-between">
            <div class="space-y-2">
                <div class="w-10 h-10 rounded-xl bg-red-50 text-[#C8102E] flex items-center justify-center text-lg">
                    <i class="fa-solid fa-receipt"></i>
                </div>
                <h3 class="text-base font-bold text-neutral-900 dark:text-white">Pesanan & Pengiriman</h3>
                <p class="text-xs text-neutral-500 leading-relaxed">Pantau pembayaran transfer QRIS manual, ubah status pesanan, dan input nomor resi.</p>
            </div>
            <div class="pt-2">
                <a href="{{ route('admin.orders.index') }}" class="px-3.5 py-2 rounded-lg bg-neutral-800 text-white text-xs font-bold hover:bg-neutral-700 transition inline-block">
                    Buka Daftar Pesanan
                </a>
            </div>
        </div>

    </div>

</div>
@endsection
