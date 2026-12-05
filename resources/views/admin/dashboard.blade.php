@extends('layouts.admin')

@section('title', 'Dashboard Administrator - Gaspro Automotive Care')
@section('header_title', 'Ringkasan Manajemen Toko')

@section('content')
<div class="space-y-8">

    <!-- Welcome Banner (High Contrast Clean Style) -->
    <div class="bg-gradient-to-r from-slate-900 via-slate-800 to-zinc-900 rounded-2xl p-6 sm:p-8 text-white border border-slate-700 shadow-md flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="space-y-2 text-center md:text-left">
            <span class="inline-block px-3 py-1 rounded-full bg-[#C8102E]/25 text-red-400 border border-red-500/30 text-xs font-bold uppercase tracking-wider">
                Panel Kontrol Toko
            </span>
            <h2 class="text-2xl sm:text-3xl font-black font-heading tracking-tight">
                Selamat Datang, {{ Auth::guard('admin')->user()->nama ?? 'Admin Gaspro' }}!
            </h2>
            <p class="text-xs sm:text-sm text-slate-300 max-w-xl leading-relaxed">
                Pantau status pembayaran otomatis Midtrans, kelola stok produk chemical otomotif, dan perbarui status pengiriman pesanan customer secara langsung.
            </p>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('home') }}" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-xs font-bold transition border border-slate-600 flex items-center gap-2 shadow-sm">
                <i class="fa-solid fa-arrow-up-right-from-square text-[#C8102E]"></i>
                <span>Toko Publik Gaspro</span>
            </a>
            <a href="{{ route('admin.orders.index') }}" class="px-4 py-2.5 rounded-xl bg-[#C8102E] hover:bg-[#9B0B22] text-white text-xs font-bold transition shadow-lg shadow-red-900/40 flex items-center gap-2">
                <i class="fa-solid fa-receipt"></i>
                @if($pendingVerifications > 0)
                    <span>{{ $pendingVerifications }} Menunggu Bayar</span>
                @else
                    <span>Daftar Pesanan</span>
                @endif
            </a>
        </div>
    </div>

    <!-- 4 Stats Metric Cards (High Contrast Light Theme) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

        <!-- Stat 1: Total Pendapatan -->
        <a href="{{ route('admin.reports.index') }}" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-2 hover:border-[#C8102E] hover:shadow-md transition block group">
            <div class="flex items-center justify-between text-slate-600">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Pendapatan</span>
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center justify-center text-lg group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-wallet"></i>
                </div>
            </div>
            <div class="text-2xl sm:text-3xl font-black text-slate-900 font-heading">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </div>
            <div class="text-xs text-emerald-700 font-semibold flex items-center gap-1">
                <i class="fa-solid fa-arrow-trend-up"></i>
                <span>Dari {{ $totalOrders }} transaksi terverifikasi</span>
            </div>
        </a>

        <!-- Stat 2: Total Pesanan -->
        <a href="{{ route('admin.orders.index') }}" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-2 hover:border-[#C8102E] hover:shadow-md transition block group">
            <div class="flex items-center justify-between text-slate-600">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Pesanan Masuk</span>
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 border border-blue-200 flex items-center justify-center text-lg group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-box"></i>
                </div>
            </div>
            <div class="text-2xl sm:text-3xl font-black text-slate-900 font-heading">{{ $totalOrders }} Pesanan</div>
            <div class="text-xs text-slate-600 font-medium">
                {{ $totalCustomers }} pelanggan terdaftar
            </div>
        </a>

        <!-- Stat 3: Menunggu Pembayaran Midtrans -->
        <a href="{{ route('admin.orders.index', ['status' => 'Menunggu Pembayaran']) }}" class="bg-white rounded-2xl border-2 {{ $pendingVerifications > 0 ? 'border-amber-400 bg-amber-50/20' : 'border-slate-200' }} p-6 shadow-sm space-y-2 block group hover:border-[#C8102E] hover:shadow-md transition relative">
            <div class="flex items-center justify-between">
                <span class="text-xs font-black uppercase tracking-wider {{ $pendingVerifications > 0 ? 'text-amber-800' : 'text-slate-500' }}">Pembayaran Midtrans</span>
                <div class="w-10 h-10 rounded-xl {{ $pendingVerifications > 0 ? 'bg-amber-100 text-amber-700 border border-amber-300' : 'bg-slate-100 text-slate-500' }} flex items-center justify-center text-lg">
                    <i class="fa-solid fa-credit-card"></i>
                </div>
            </div>
            <div class="text-2xl sm:text-3xl font-black {{ $pendingVerifications > 0 ? 'text-amber-700' : 'text-slate-900' }} font-heading">
                {{ $pendingVerifications }} Menunggu
            </div>
            <div class="text-xs {{ $pendingVerifications > 0 ? 'text-amber-800 font-bold' : 'text-slate-600 font-medium' }}">
                {{ $pendingVerifications > 0 ? 'Menunggu penyelesaian pembayaran customer' : '✓ Semua transaksi selesai diproses' }}
            </div>
        </a>

        <!-- Stat 4: Produk & Stok -->
        <a href="{{ route('admin.products.index') }}" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-2 hover:border-[#C8102E] hover:shadow-md transition block group">
            <div class="flex items-center justify-between text-slate-600">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Katalog Produk</span>
                <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-700 border border-purple-200 flex items-center justify-center text-lg group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
            </div>
            <div class="text-2xl sm:text-3xl font-black text-slate-900 font-heading">{{ $totalProducts }} SKU</div>
            <div class="text-xs {{ $lowStockProducts > 0 || $outOfStockProducts > 0 ? 'text-orange-700 font-bold' : 'text-slate-600 font-medium' }}">
                @if($outOfStockProducts > 0)
                    <i class="fa-solid fa-triangle-exclamation text-red-600"></i> {{ $outOfStockProducts }} Habis • {{ $lowStockProducts }} Menipis
                @elseif($lowStockProducts > 0)
                    <i class="fa-solid fa-triangle-exclamation text-amber-600"></i> {{ $lowStockProducts }} Produk stok menipis
                @else
                    <i class="fa-solid fa-check-circle text-emerald-600"></i> Semua stok aman
                @endif
            </div>
        </a>

    </div>

    <!-- Recent Orders Table (High Contrast White & Slate) -->
    @if($recentOrders->count() > 0)
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-200 flex items-center justify-between bg-slate-50">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-receipt text-[#C8102E]"></i>
                <h3 class="text-sm font-black text-slate-900 uppercase tracking-wider font-heading">10 Pesanan Terbaru</h3>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="text-xs text-[#C8102E] font-bold hover:underline flex items-center gap-1">
                <span>Lihat Semua Pesanan</span>
                <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-800">
                <thead class="bg-slate-100 text-slate-700 uppercase tracking-wider border-b border-slate-200 font-bold">
                    <tr>
                        <th class="py-3.5 px-6">No. Pesanan</th>
                        <th class="py-3.5 px-6">Pelanggan</th>
                        <th class="py-3.5 px-6">Waktu Transaksi</th>
                        <th class="py-3.5 px-6">Total Tagihan</th>
                        <th class="py-3.5 px-6">Status Pesanan</th>
                        <th class="py-3.5 px-6 text-center">Pembayaran Midtrans</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($recentOrders as $ro)
                        @php
                            $badge = match($ro['status']) {
                                'Menunggu Pembayaran',
                                'Menunggu Verifikasi',
                                'Menunggu Verifikasi QRIS Manual' => 'bg-amber-100 text-amber-900 border border-amber-300',
                                'Diproses' => 'bg-blue-100 text-blue-900 border border-blue-300',
                                'Dikirim'  => 'bg-purple-100 text-purple-900 border border-purple-300',
                                'Selesai'  => 'bg-emerald-100 text-emerald-900 border border-emerald-300',
                                'Dibatalkan' => 'bg-red-100 text-red-900 border border-red-300',
                                default => 'bg-slate-100 text-slate-800 border border-slate-300'
                            };
                            $payStatus = $ro['payment_status'] ?? 'pending';
                            $payBadge = match($payStatus) {
                                'paid' => 'bg-emerald-50 text-emerald-800 border border-emerald-200',
                                'expired' => 'bg-slate-100 text-slate-700 border border-slate-300',
                                'failed' => 'bg-red-50 text-red-800 border border-red-200',
                                default => 'bg-amber-50 text-amber-800 border border-amber-200',
                            };
                            $payLabel = match($payStatus) {
                                'paid' => 'Lunas (' . ($ro['payment_type_label'] ?? 'Midtrans') . ')',
                                'expired' => 'Kedaluwarsa',
                                'failed' => 'Gagal',
                                default => 'Menunggu Bayar',
                            };
                        @endphp
                        <tr class="bg-white even:bg-slate-50/60 hover:bg-slate-100 transition">
                            <td class="py-4 px-6 font-black text-slate-900">{{ $ro['order_number'] }}</td>
                            <td class="py-4 px-6 font-bold text-slate-900">{{ $ro['customer'] }}</td>
                            <td class="py-4 px-6 text-slate-600 font-medium">{{ $ro['date'] }}</td>
                            <td class="py-4 px-6 font-black text-slate-900 text-sm">Rp {{ number_format($ro['grand_total'], 0, ',', '.') }}</td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $badge }}">{{ $ro['status'] }}</span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold {{ $payBadge }}">{{ $payLabel }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- Quick Navigation to CRUD Modules (High Contrast Clean Cards) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- Module 1: CRUD Produk -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4 flex flex-col justify-between hover:shadow-md transition">
            <div class="space-y-2">
                <div class="w-12 h-12 rounded-xl bg-red-50 text-[#C8102E] border border-red-100 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
                <h3 class="text-base font-bold text-slate-900">Kelola Produk & Stok</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Tambah varian chemical baru, perbarui harga, ubah stok fisik gudang, dan atur status tayang.</p>
            </div>
            <div class="pt-2 flex items-center gap-2">
                <a href="{{ route('admin.products.index') }}" class="px-4 py-2 rounded-xl bg-[#C8102E] text-white text-xs font-bold hover:bg-[#9B0B22] transition shadow-sm">
                    Kelola Produk
                </a>
                <a href="{{ route('admin.products.create') }}" class="px-3.5 py-2 rounded-xl border border-slate-300 text-slate-700 bg-white hover:bg-slate-50 text-xs font-bold transition shadow-sm">
                    + Tambah
                </a>
            </div>
        </div>

        <!-- Module 2: CRUD Kategori -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4 flex flex-col justify-between hover:shadow-md transition">
            <div class="space-y-2">
                <div class="w-12 h-12 rounded-xl bg-red-50 text-[#C8102E] border border-red-100 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-tags"></i>
                </div>
                <h3 class="text-base font-bold text-slate-900">Kategori Chemical</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Kelola pengelompokan produk seperti Radiator Coolant, Engine Cleaner, dan Car Care.</p>
            </div>
            <div class="pt-2">
                <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 rounded-xl bg-slate-900 text-white text-xs font-bold hover:bg-black transition inline-block shadow-sm">
                    Kelola Kategori
                </a>
            </div>
        </div>

        <!-- Module 3: Pesanan & Pelanggan -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4 flex flex-col justify-between hover:shadow-md transition">
            <div class="space-y-2">
                <div class="w-12 h-12 rounded-xl bg-red-50 text-[#C8102E] border border-red-100 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-receipt"></i>
                </div>
                <h3 class="text-base font-bold text-slate-900">Pesanan & Pengiriman</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Pantau status pembayaran otomatis Midtrans, ubah status pengiriman, dan input nomor resi.</p>
            </div>
            <div class="pt-2">
                <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 rounded-xl bg-slate-800 text-white text-xs font-bold hover:bg-slate-700 transition inline-block shadow-sm">
                    Buka Daftar Pesanan
                </a>
            </div>
        </div>

    </div>

</div>
@endsection
