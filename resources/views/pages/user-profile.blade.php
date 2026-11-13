@extends('layouts.app')

@section('title', 'Profil Akun Saya - Gaspro Automotive')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-neutral-400">
        <a href="{{ route('home') }}" class="hover:text-[#C8102E] transition">Beranda</a>
        <i class="fa-solid fa-chevron-right text-[10px]"></i>
        <span class="text-neutral-800 font-semibold">Profil Akun Pengguna</span>
    </nav>

    <!-- User Header Card -->
    <div class="bg-gradient-to-r from-[#111111] to-[#252525] rounded-2xl p-6 sm:p-8 text-white border border-neutral-800 shadow-lg">
        <div class="flex flex-col sm:flex-row items-center sm:items-start justify-between gap-6">
            <div class="flex flex-col sm:flex-row items-center gap-5 text-center sm:text-left">
                <div class="w-20 h-20 rounded-2xl bg-[#C8102E] text-white font-black text-2xl flex items-center justify-center shadow-lg shadow-red-900/40 border-2 border-white/20">
                    RP
                </div>
                <div class="space-y-1">
                    <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                        <h1 class="text-2xl font-bold font-heading">Rizky Pratama</h1>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-400/20 text-amber-300 border border-amber-400/30">
                            <i class="fa-solid fa-crown text-[9px]"></i> Member Gold
                        </span>
                    </div>
                    <p class="text-xs text-neutral-400">rizky.pratama@example.com • +62 812-3456-7890</p>
                    <p class="text-xs text-neutral-500">Bergabung sejak: Oktober 2026 • 8 Transaksi Berhasil</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('wishlist') }}" class="px-4 py-2 rounded-xl bg-neutral-800 hover:bg-neutral-700 text-white text-xs font-semibold transition border border-neutral-700 flex items-center gap-1.5">
                    <i class="fa-regular fa-heart text-[#C8102E]"></i>
                    <span>Wishlist (2)</span>
                </a>
                <form action="{{ route('auth.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-red-900/40 hover:bg-red-900/70 text-red-200 text-xs font-semibold transition border border-red-700/50 flex items-center gap-1.5">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Main Profile Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Left Column: Navigation Tabs & Information -->
        <div class="lg:col-span-4 space-y-6">
            
            <div class="bg-white rounded-2xl border border-neutral-200 p-5 space-y-2 shadow-sm">
                <a href="{{ route('user.profile') }}" class="flex items-center justify-between p-3 rounded-xl bg-red-50 text-[#C8102E] font-bold text-xs">
                    <span class="flex items-center gap-2.5">
                        <i class="fa-solid fa-clock-rotate-left text-sm"></i>
                        <span>Riwayat Pesanan</span>
                    </span>
                    <span class="px-2 py-0.5 rounded-full bg-[#C8102E] text-white text-[10px]">2</span>
                </a>
                <a href="{{ route('wishlist') }}" class="flex items-center justify-between p-3 rounded-xl text-neutral-700 hover:bg-neutral-50 font-semibold text-xs transition">
                    <span class="flex items-center gap-2.5">
                        <i class="fa-regular fa-heart text-sm"></i>
                        <span>Daftar Favorit</span>
                    </span>
                    <span class="text-neutral-400 text-xs">2 item</span>
                </a>
                <a href="{{ route('cart') }}" class="flex items-center justify-between p-3 rounded-xl text-neutral-700 hover:bg-neutral-50 font-semibold text-xs transition">
                    <span class="flex items-center gap-2.5">
                        <i class="fa-solid fa-cart-shopping text-sm"></i>
                        <span>Keranjang Belanja</span>
                    </span>
                    <span class="text-neutral-400 text-xs">1 pesanan</span>
                </a>
            </div>

            <!-- Card Alamat Tersimpan -->
            <div class="bg-white rounded-2xl border border-neutral-200 p-6 space-y-3 shadow-sm">
                <div class="flex items-center justify-between">
                    <h4 class="font-bold text-sm text-[#111111]">Alamat Pengiriman Utama</h4>
                    <span class="text-xs text-[#C8102E] font-semibold cursor-pointer">Edit</span>
                </div>
                <div class="text-xs text-neutral-600 leading-relaxed space-y-1">
                    <div class="font-bold text-neutral-800">Rizky Pratama</div>
                    <div>+62 812-3456-7890</div>
                    <div>Jl. Raya Pajajaran No. 12, Baranangsiang, Kec. Bogor Timur, Kota Bogor, Jawa Barat 16143</div>
                </div>
            </div>

        </div>

        <!-- Right Column: Riwayat Pesanan -->
        <div class="lg:col-span-8 space-y-6">
            
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-[#111111]">Riwayat Pesanan Terbaru</h2>
                <a href="{{ route('products.index') }}" class="text-xs font-bold text-[#C8102E] hover:underline flex items-center gap-1">
                    <span>Belanja Lagi</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>

            <!-- Pesanan 1: Menunggu Verifikasi QRIS -->
            <div class="bg-white rounded-2xl border-2 border-amber-300 p-6 space-y-4 shadow-sm relative overflow-hidden">
                <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-neutral-100">
                    <div class="space-y-0.5">
                        <div class="text-xs text-neutral-400 font-semibold">Nomor Pesanan</div>
                        <div class="text-sm font-black text-[#111111]">#GSP-20261107-001</div>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-300 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                        <span>Menunggu Verifikasi QRIS Manual</span>
                    </span>
                </div>

                <div class="space-y-3 text-xs">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-red-50 text-[#C8102E] flex items-center justify-center text-lg">
                                <i class="fa-solid fa-bottle-droplet"></i>
                            </div>
                            <div>
                                <div class="font-bold text-neutral-900">Gaspro Super Coolant 1L (x2)</div>
                                <div class="text-neutral-400">Radiator Coolant Red Formula</div>
                            </div>
                        </div>
                        <span class="font-bold text-neutral-900">Rp 90.000</span>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-neutral-100 text-neutral-700 flex items-center justify-center text-lg">
                                <i class="fa-solid fa-spray-can"></i>
                            </div>
                            <div>
                                <div class="font-bold text-neutral-900">Gaspro Engine Degreaser Pro 1L (x1)</div>
                                <div class="text-neutral-400">Heavy Duty Engine Cleaner</div>
                            </div>
                        </div>
                        <span class="font-bold text-neutral-900">Rp 65.000</span>
                    </div>
                </div>

                <div class="pt-3 border-t border-neutral-100 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <div class="text-[11px] text-neutral-400">Total Pembayaran QRIS</div>
                        <div class="text-lg font-black text-[#C8102E]">Rp 160.000</div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-neutral-500 italic">Bukti transfer terunggah • Sedang dicek admin</span>
                        <a href="{{ route('cart') }}" class="px-3.5 py-2 rounded-lg bg-neutral-100 hover:bg-neutral-200 text-neutral-800 text-xs font-semibold transition">
                            Detail Pesanan
                        </a>
                    </div>
                </div>
            </div>

            <!-- Pesanan 2: Selesai -->
            <div class="bg-white rounded-2xl border border-neutral-200 p-6 space-y-4 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-neutral-100">
                    <div class="space-y-0.5">
                        <div class="text-xs text-neutral-400 font-semibold">Nomor Pesanan</div>
                        <div class="text-sm font-black text-[#111111]">#GSP-20261025-089</div>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300 flex items-center gap-1.5">
                        <i class="fa-solid fa-circle-check text-[11px]"></i>
                        <span>Pesanan Selesai</span>
                    </span>
                </div>

                <div class="space-y-3 text-xs">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-neutral-100 text-neutral-700 flex items-center justify-center text-lg">
                                <i class="fa-solid fa-pump-soap"></i>
                            </div>
                            <div>
                                <div class="font-bold text-neutral-900">Gaspro Wash & Wax Shampoo 1L (x1)</div>
                                <div class="text-neutral-400">Car Care & Polish</div>
                            </div>
                        </div>
                        <span class="font-bold text-neutral-900">Rp 38.000</span>
                    </div>
                </div>

                <div class="pt-3 border-t border-neutral-100 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <div class="text-[11px] text-neutral-400">Total Transaksi</div>
                        <div class="text-base font-bold text-neutral-900">Rp 50.000</div>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('cart') }}" class="px-4 py-2 rounded-lg bg-[#C8102E] hover:bg-[#9B0B22] text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                            <i class="fa-solid fa-rotate-right"></i>
                            <span>Beli Lagi</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>
@endsection
