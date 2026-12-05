
@extends('layouts.app')

@section('title', 'Profil Akun Saya - Gaspro Automotive')

@section('content')

@php
    $customerName = $customer->nama ?? 'Pelanggan Gaspro';
    $customerEmail = $customer->email ?? '-';
    $customerPhone = $customer->no_telp ?? '-';
    $customerAddress = $customer->alamat ?? '-';

    $orderCount = $orders->count();
    $initials = strtoupper(substr(trim($customerName), 0, 2));
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-neutral-400">
        <a href="{{ route('home') }}" class="hover:text-[#C8102E] transition">
            Beranda
        </a>
        <i class="fa-solid fa-chevron-right text-[10px]"></i>
        <span class="text-neutral-800 dark:text-white font-semibold">
            Profil Akun Pengguna
        </span>
    </nav>

    <!-- Flash Messages -->
    @if (session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-300 dark:border-emerald-700/60 text-emerald-800 dark:text-emerald-300 text-xs font-semibold flex items-center gap-3 shadow-sm">
            <i class="fa-solid fa-circle-check text-emerald-600 dark:text-emerald-400 text-base shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="p-4 rounded-2xl bg-red-50 dark:bg-red-950/40 border border-red-300 dark:border-red-700/60 text-red-800 dark:text-red-300 text-xs font-semibold flex items-center gap-3 shadow-sm">
            <i class="fa-solid fa-triangle-exclamation text-[#C8102E] text-base shrink-0"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 rounded-2xl bg-red-50 dark:bg-red-950/40 border border-red-300 dark:border-red-700/60 text-red-800 dark:text-red-300 text-xs font-semibold space-y-1 shadow-sm">
            @foreach ($errors->all() as $err)
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation text-[#C8102E] text-xs shrink-0"></i>
                    <span>{{ $err }}</span>
                </div>
            @endforeach
        </div>
    @endif

    <!-- User Header Card -->
    <div class="bg-gradient-to-r from-[#111111] to-[#252525] rounded-2xl p-6 sm:p-8 text-white border border-neutral-800 shadow-lg">

        <div class="flex flex-col sm:flex-row items-center sm:items-start justify-between gap-6">

            <div class="flex flex-col sm:flex-row items-center gap-5 text-center sm:text-left">

                <div class="w-20 h-20 rounded-2xl bg-[#C8102E] text-white font-black text-2xl flex items-center justify-center shadow-lg border-2 border-white/20">
                    {{ $initials }}
                </div>

                <div class="space-y-1">

                    <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">

                        <h1 class="text-2xl font-bold font-heading">
                            {{ $customerName }}
                        </h1>

                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-400/20 text-amber-300 border border-amber-400/30">
                            <i class="fa-solid fa-user text-[9px]"></i>
                            Pelanggan Gaspro
                        </span>

                    </div>

                    <p class="text-xs text-neutral-400">
                        {{ $customerEmail }} • {{ $customerPhone }}
                    </p>

                    <p class="text-xs text-neutral-500">
                        {{ $orderCount }} Pesanan Tercatat
                    </p>

                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3">

                <button type="button"
                        onclick="openEditProfileModal()"
                        class="px-4 py-2 rounded-xl bg-[#C8102E] hover:bg-[#9B0B22] text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm cursor-pointer">
                    <i class="fa-solid fa-user-pen"></i>
                    <span>Edit Profil</span>
                </button>

                <a href="{{ route('wishlist') }}"
                   class="px-4 py-2 rounded-xl bg-neutral-800 hover:bg-neutral-700 text-white text-xs font-semibold transition border border-neutral-700 flex items-center gap-1.5">

                    <i class="fa-regular fa-heart text-[#C8102E]"></i>
                    <span>Wishlist</span>

                </a>

                <form action="{{ route('auth.logout') }}" method="POST">
                    @csrf

                    <button type="submit"
                            class="px-4 py-2 rounded-xl bg-red-900/40 hover:bg-red-900/70 text-red-200 text-xs font-semibold transition border border-red-700/50 flex items-center gap-1.5 cursor-pointer">

                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                        <span>Logout</span>

                    </button>
                </form>

            </div>

        </div>
    </div>

    <!-- Main Profile Content -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        <!-- Left Column -->
        <div class="lg:col-span-4 space-y-6">

            <!-- Navigation -->
            <div class="bg-white dark:bg-[#1A1A1A] rounded-2xl border border-neutral-200 dark:border-zinc-800 p-5 space-y-2 shadow-sm">

                <a href="{{ route('user.profile') }}"
                   class="flex items-center justify-between p-3 rounded-xl bg-red-50 dark:bg-red-950/40 text-[#C8102E] font-bold text-xs">

                    <span class="flex items-center gap-2.5">
                        <i class="fa-solid fa-clock-rotate-left text-sm"></i>
                        Riwayat Pesanan
                    </span>

                    <span class="px-2 py-0.5 rounded-full bg-[#C8102E] text-white text-[10px]">
                        {{ $orderCount }}
                    </span>

                </a>

                <button type="button"
                        onclick="openEditProfileModal()"
                        class="w-full text-left flex items-center p-3 rounded-xl text-neutral-700 dark:text-zinc-300 hover:bg-neutral-50 dark:hover:bg-zinc-800 font-semibold text-xs transition cursor-pointer">
                    <span class="flex items-center gap-2.5">
                        <i class="fa-solid fa-user-pen text-sm text-[#C8102E]"></i>
                        Edit Detail Profil
                    </span>
                </button>

                <a href="{{ route('wishlist') }}"
                   class="flex items-center p-3 rounded-xl text-neutral-700 dark:text-zinc-300 hover:bg-neutral-50 dark:hover:bg-zinc-800 font-semibold text-xs transition">

                    <span class="flex items-center gap-2.5">
                        <i class="fa-regular fa-heart text-sm"></i>
                        Daftar Favorit
                    </span>

                </a>

                <a href="{{ route('cart') }}"
                   class="flex items-center p-3 rounded-xl text-neutral-700 dark:text-zinc-300 hover:bg-neutral-50 dark:hover:bg-zinc-800 font-semibold text-xs transition">

                    <span class="flex items-center gap-2.5">
                        <i class="fa-solid fa-cart-shopping text-sm"></i>
                        Keranjang Belanja
                    </span>

                </a>

            </div>

            <!-- Address Card -->
            <div class="bg-white dark:bg-[#1A1A1A] rounded-2xl border border-neutral-200 dark:border-zinc-800 p-6 space-y-3 shadow-sm">

                <div class="flex items-center justify-between pb-2 border-b border-neutral-100 dark:border-zinc-800">

                    <h4 class="font-bold text-sm text-[#111111] dark:text-white flex items-center gap-2">
                        <i class="fa-solid fa-location-dot text-[#C8102E]"></i>
                        Alamat Pengiriman Utama
                    </h4>

                    <button type="button"
                            onclick="openEditProfileModal()"
                            class="px-2.5 py-1 rounded-lg bg-red-50 dark:bg-red-950/40 text-[#C8102E] hover:bg-red-100 dark:hover:bg-red-900/60 text-xs font-bold transition flex items-center gap-1 cursor-pointer">
                        <i class="fa-solid fa-pen-to-square text-[10px]"></i>
                        <span>Ubah</span>
                    </button>

                </div>

                <div class="text-xs text-neutral-600 dark:text-zinc-400 leading-relaxed space-y-2">

                    <div class="font-bold text-neutral-800 dark:text-zinc-200">
                        {{ $customerName }}
                    </div>

                    <div>
                        {{ $customerPhone }}
                    </div>

                    @if (!empty($customer->destination_label))
                        <div class="p-2.5 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800/60 text-[11px] flex items-start gap-2">
                            <i class="fa-solid fa-map-location-dot text-emerald-600 dark:text-emerald-400 mt-0.5 shrink-0"></i>
                            <div class="min-w-0">
                                <div class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-400">Wilayah Tujuan Default</div>
                                <div class="font-semibold text-neutral-800 dark:text-zinc-100 leading-snug">{{ $customer->destination_label }}</div>
                            </div>
                        </div>
                    @else
                        <div class="p-2.5 rounded-xl bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800/60 text-[11px] text-amber-800 dark:text-amber-300 flex items-center gap-2">
                            <i class="fa-solid fa-circle-info shrink-0"></i>
                            <span>Kota/Kecamatan tujuan default belum diatur.</span>
                        </div>
                    @endif

                    <div>
                        {{ $customerAddress }}
                    </div>

                </div>

            </div>

        </div>

        <!-- Right Column: Riwayat Pesanan -->
        <div class="lg:col-span-8 space-y-6">

            <div class="flex items-center justify-between">

                <h2 class="text-lg font-bold text-[#111111] dark:text-white">
                    Riwayat Pesanan Terbaru
                </h2>

                <a href="{{ route('products.index') }}"
                   class="text-xs font-bold text-[#C8102E] hover:underline flex items-center gap-1">

                    Belanja Lagi
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>

                </a>

            </div>

            <!-- Pesanan dari Database -->
            @forelse ($orders as $order)

                @php

                    $status = $order->status_pesanan;

                    $badgeClass = match($status) {

                        'Menunggu Pembayaran',
                        'Menunggu Verifikasi',
                        'Menunggu Verifikasi QRIS Manual'
                            => 'bg-amber-100 dark:bg-amber-950/60 text-amber-800 dark:text-amber-300 border-amber-300 dark:border-amber-700',

                        'Diproses'
                            => 'bg-blue-100 dark:bg-blue-950/60 text-blue-800 dark:text-blue-300 border-blue-300 dark:border-blue-700',

                        'Dikirim'
                            => 'bg-purple-100 dark:bg-purple-950/60 text-purple-800 dark:text-purple-300 border-purple-300 dark:border-purple-700',

                        'Selesai'
                            => 'bg-emerald-100 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-300 border-emerald-300 dark:border-emerald-700',

                        'Dibatalkan'
                            => 'bg-red-100 dark:bg-red-950/60 text-red-800 dark:text-red-300 border-red-300 dark:border-red-700',

                        default
                            => 'bg-neutral-100 dark:bg-zinc-800 text-neutral-800 dark:text-zinc-300 border-neutral-300 dark:border-zinc-700'

                    };

                @endphp

                <div class="bg-white dark:bg-[#1A1A1A] rounded-2xl border border-neutral-200 dark:border-zinc-800 p-6 space-y-4 shadow-sm">

                    <!-- Header Pesanan -->
                    <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-neutral-100 dark:border-zinc-800">

                        <div>

                            <div class="text-xs text-neutral-400 dark:text-zinc-500">
                                Nomor Pesanan
                            </div>

                            <div class="text-sm font-black text-neutral-900 dark:text-white">
                                {{ $order->order_number }}
                            </div>

                            <div class="text-[10px] text-neutral-400 mt-1">
                                {{ $order->date_label }}
                            </div>

                        </div>

                        @php
                            $payStatus = strtolower(trim((string) ($order->payment_status ?? 'pending')));
                            $isPaidOrder = $payStatus === 'paid' || in_array($status, ['Diproses', 'Dikirim', 'Selesai'], true);
                            $isExpiredOrFailedOrder = in_array($payStatus, ['expired', 'failed'], true) || in_array($status, ['Dibatalkan', 'Batal'], true);

                            $payBadgeClass = match(true) {
                                $isPaidOrder => 'bg-emerald-50 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800',
                                $isExpiredOrFailedOrder => 'bg-red-50 dark:bg-red-950/50 text-red-700 dark:text-red-300 border-red-200 dark:border-red-800',
                                default => 'bg-amber-50 dark:bg-amber-950/50 text-amber-700 dark:text-amber-300 border-amber-200 dark:border-amber-800',
                            };

                            $payStatusText = match(true) {
                                $isPaidOrder => 'Lunas (' . ($order->payment_type_label ?? 'Midtrans') . ')',
                                $payStatus === 'expired' => 'Kedaluwarsa',
                                $isExpiredOrFailedOrder => 'Gagal / Dibatalkan',
                                default => 'Menunggu Pembayaran',
                            };
                        @endphp

                        <!-- Status Pesanan & Pembayaran Midtrans -->
                        <div class="flex flex-wrap items-center justify-end gap-2">
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $payBadgeClass }} flex items-center gap-1">
                                <i class="fa-solid {{ $isPaidOrder ? 'fa-circle-check' : ($isExpiredOrFailedOrder ? 'fa-circle-xmark' : 'fa-clock') }}"></i>
                                <span>{{ $payStatusText }}</span>
                            </span>
                            <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $badgeClass }}">
                                {{ $status }}
                            </span>
                        </div>

                    </div>

                    <!-- Informasi Produk -->
                    <div class="space-y-3 text-xs text-neutral-600 dark:text-zinc-300">

                        @if (isset($order->items) && count($order->items) > 0)
                            <div class="space-y-2 border-b border-neutral-100 dark:border-zinc-800 pb-3">
                                @foreach ($order->items as $item)
                                    <div class="flex items-center justify-between gap-3">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <div class="w-12 h-12 rounded-xl bg-neutral-100 dark:bg-zinc-800 border border-neutral-200 dark:border-zinc-700 p-1 shrink-0 flex items-center justify-center overflow-hidden">
                                                @if (!empty($item->image ?? $item->gambar))
                                                    <img src="{{ asset('storage/' . ($item->image ?? $item->gambar)) }}" alt="{{ $item->nama_produk }}" class="w-full h-full object-contain">
                                                @else
                                                    <i class="fa-solid fa-bottle-droplet text-[#C8102E] text-base"></i>
                                                @endif
                                            </div>
                                            <div class="min-w-0">
                                                <h5 class="font-bold text-xs text-neutral-900 dark:text-white truncate">{{ $item->nama_produk }}</h5>
                                                <div class="text-[11px] text-neutral-400 dark:text-zinc-400">
                                                    {{ $item->qty }} unit x Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-xs font-bold text-neutral-900 dark:text-white shrink-0">
                                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 shrink-0 rounded-lg bg-red-50 dark:bg-red-950/40 text-[#C8102E] flex items-center justify-center text-lg">
                                    <i class="fa-solid fa-box"></i>
                                </div>
                                <div class="flex-1">
                                    <div class="font-bold text-neutral-900 dark:text-white mb-1">
                                        Ringkasan Produk
                                    </div>
                                    <div class="text-neutral-500 dark:text-zinc-400">
                                        {{ $order->items_summary ?? 'Detail produk belum tersedia.' }}
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="space-y-2 p-3.5 rounded-xl bg-neutral-50 dark:bg-zinc-900/60 border border-neutral-100 dark:border-zinc-800">

                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <span class="font-bold text-neutral-800 dark:text-zinc-200">Kurir &amp; Layanan:</span>
                                    @if (!empty($order->courier) && !empty($order->courier_service))
                                        <span class="font-semibold text-neutral-900 dark:text-white">{{ strtoupper($order->courier) }} - {{ $order->courier_service }}</span>
                                        @if (!empty($order->etd))
                                            <span class="text-[11px] text-emerald-700 dark:text-emerald-400 font-semibold">(Est. {{ $order->etd }})</span>
                                        @endif
                                    @else
                                        <span>{{ $order->kurir_pengiriman }}</span>
                                    @endif
                                </div>
                                <div class="font-bold text-neutral-800 dark:text-zinc-200">
                                    Ongkir:
                                    <span class="text-[#C8102E]">
                                        Rp {{ number_format((($order->shipping_cost ?? 0) > 0 ? $order->shipping_cost : ($order->biaya_pengiriman ?? 0)), 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>

                            @if (!empty($order->destination_label))
                                <div>
                                    <span class="font-bold text-neutral-800 dark:text-zinc-200">Kecamatan / Kota Tujuan:</span>
                                    <span>{{ $order->destination_label }}</span>
                                </div>
                            @endif

                            <div>
                                <span class="font-bold text-neutral-800 dark:text-zinc-200">Alamat Pengiriman:</span>
                                <span>{{ $order->alamat_pengiriman }}</span>
                            </div>

                            @if ($order->no_resi)

                                <div class="text-[#C8102E]">
                                    <span class="font-bold">Nomor Resi:</span>
                                    {{ $order->no_resi }}
                                </div>

                            @endif

                        </div>

                    </div>

                    <!-- Total Pembayaran -->
                    <div class="pt-3 border-t border-neutral-100 dark:border-zinc-800 flex flex-wrap items-center justify-between gap-3">

                        <div>

                            <div class="text-[11px] text-neutral-400 dark:text-zinc-500">
                                Total Pembayaran (Grand Total)
                            </div>

                            <div class="text-lg font-black text-[#C8102E]">
                                Rp {{ number_format($order->grand_total ?? $order->total_harga, 0, ',', '.') }}
                            </div>

                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            @if (!$isPaidOrder && !$isExpiredOrFailedOrder && !empty($order->snap_token))
                                <button type="button"
                                        onclick="payPendingOrder('{{ $order->snap_token }}', '{{ $order->midtrans_order_id }}', {{ $order->id_order }})"
                                        class="px-4 py-2 rounded-lg bg-[#C8102E] hover:bg-[#9B0B22] text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm cursor-pointer">
                                    <i class="fa-solid fa-credit-card"></i>
                                    <span>Bayar Sekarang</span>
                                </button>

                                <button type="button"
                                        onclick="checkPendingOrderStatus(this, '{{ $order->midtrans_order_id }}', {{ $order->id_order }})"
                                        class="px-3.5 py-2 rounded-lg border border-amber-300 dark:border-amber-700 bg-amber-50 dark:bg-amber-950/40 hover:bg-amber-100 dark:hover:bg-amber-900/60 text-amber-800 dark:text-amber-300 text-xs font-bold transition flex items-center gap-1.5 cursor-pointer">
                                    <i class="fa-solid fa-rotate"></i>
                                    <span>Cek Status Pembayaran</span>
                                </button>
                            @endif

                            <a href="{{ route('products.index') }}"
                               class="px-4 py-2 rounded-lg {{ (!$isPaidOrder && !$isExpiredOrFailedOrder && !empty($order->snap_token)) ? 'border border-neutral-300 dark:border-zinc-700 text-neutral-700 dark:text-zinc-300 hover:bg-neutral-100 dark:hover:bg-zinc-800' : 'bg-[#C8102E] hover:bg-[#9B0B22] text-white' }} text-xs font-bold transition flex items-center gap-1.5">

                                <i class="fa-solid fa-cart-shopping"></i>
                                Belanja Lagi

                            </a>
                        </div>

                    </div>

                    @php
                        $orderNote = trim((string) ($order->catatan_penolakan ?? ''));
                        $isCancelledOrder = in_array(strtolower(trim((string) $status)), ['dibatalkan', 'batal'], true);
                        $isDefaultRejectNote = ($orderNote === 'Bukti transfer QRIS tidak valid atau dana belum masuk ke rekening Gaspro.');
                    @endphp

                    @if ($orderNote !== '' && ($isCancelledOrder || !$isDefaultRejectNote))
                        @if ($isCancelledOrder)
                            <div class="p-3 rounded-xl bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-900 text-xs text-red-800 dark:text-red-300 flex items-start gap-2">
                                <i class="fa-solid fa-circle-exclamation mt-0.5 text-red-600"></i>
                                <div>
                                    <strong class="font-bold">Catatan Verifikasi Admin:</strong>
                                    <p class="mt-0.5 text-[11px]">{{ $orderNote }}</p>
                                </div>
                            </div>
                        @else
                            <div class="p-3 rounded-xl bg-blue-50 dark:bg-blue-950/40 border border-blue-200 dark:border-blue-900 text-xs text-blue-800 dark:text-blue-300 flex items-start gap-2">
                                <i class="fa-solid fa-circle-info mt-0.5 text-blue-600 dark:text-blue-400"></i>
                                <div>
                                    <strong class="font-bold">Catatan Informasi Admin:</strong>
                                    <p class="mt-0.5 text-[11px]">{{ $orderNote }}</p>
                                </div>
                            </div>
                        @endif
                    @endif

                </div>

            @empty

                <!-- Jika Belum Ada Pesanan -->
                <div class="bg-white dark:bg-[#1A1A1A] rounded-2xl border border-neutral-200 dark:border-zinc-800 p-10 text-center">

                    <i class="fa-solid fa-box-open text-3xl text-neutral-400 mb-3"></i>

                    <p class="font-bold text-neutral-700 dark:text-white">
                        Belum Ada Pesanan
                    </p>

                    <p class="text-xs text-neutral-500 mt-1">
                        Pesanan yang kamu lakukan akan muncul di halaman ini.
                    </p>

                    <a href="{{ route('products.index') }}"
                       class="inline-block mt-4 px-5 py-2 bg-[#C8102E] text-white rounded-lg text-xs font-bold">

                        Mulai Belanja

                    </a>

                </div>

            @endforelse

        </div>

    </div>

</div>

<!-- Modal Edit Profil & Alamat Pengiriman -->
<div id="edit-profile-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm hidden">
    <div class="bg-white dark:bg-[#1A1A1A] border border-neutral-200 dark:border-zinc-800 rounded-3xl p-6 sm:p-8 max-w-lg w-full max-h-[90vh] overflow-y-auto shadow-2xl space-y-6 animate-in fade-in zoom-in duration-200">
        
        <div class="flex items-center justify-between pb-3 border-b border-neutral-100 dark:border-zinc-800">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-red-100 dark:bg-red-950/40 text-[#C8102E] flex items-center justify-center text-lg">
                    <i class="fa-solid fa-user-pen"></i>
                </div>
                <div>
                    <h3 class="text-base font-bold text-neutral-900 dark:text-white">Edit Detail Profil</h3>
                    <p class="text-xs text-neutral-500 dark:text-zinc-400">Perbarui informasi kontak & alamat pengiriman Anda</p>
                </div>
            </div>
            <button type="button" onclick="closeEditProfileModal()" class="w-8 h-8 rounded-lg text-neutral-400 hover:text-neutral-700 dark:hover:text-white hover:bg-neutral-100 dark:hover:bg-zinc-800 flex items-center justify-center transition">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <form action="{{ route('user.profile.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="space-y-1">
                <label for="edit_nama" class="text-xs font-bold text-neutral-700 dark:text-zinc-300">Nama Lengkap <span class="text-[#C8102E]">*</span></label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-neutral-400 text-sm">
                        <i class="fa-regular fa-user"></i>
                    </span>
                    <input type="text"
                           id="edit_nama"
                           name="nama"
                           value="{{ old('nama', $customer->nama) }}"
                           required
                           placeholder="Nama Lengkap Anda"
                           class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-neutral-300 dark:border-zinc-700 text-sm outline-none focus:border-[#C8102E] focus:ring-1 focus:ring-[#C8102E] bg-neutral-50/50 dark:bg-zinc-900 text-neutral-900 dark:text-white">
                </div>
            </div>

            <div class="space-y-1">
                <label class="text-xs font-bold text-neutral-700 dark:text-zinc-300">Alamat Email (Akun)</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-neutral-400 text-sm">
                        <i class="fa-regular fa-envelope"></i>
                    </span>
                    <input type="email"
                           value="{{ $customer->email }}"
                           disabled
                           class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-neutral-200 dark:border-zinc-800 text-sm bg-neutral-100 dark:bg-zinc-800/60 text-neutral-500 dark:text-zinc-400 cursor-not-allowed">
                </div>
                <p class="text-[10px] text-neutral-400">Email terikat secara permanen sebagai identitas akun Anda.</p>
            </div>

            <div class="space-y-1">
                <label for="edit_no_telp" class="text-xs font-bold text-neutral-700 dark:text-zinc-300">Nomor Handphone / WhatsApp</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-neutral-400 text-sm">
                        <i class="fa-solid fa-phone"></i>
                    </span>
                    <input type="tel"
                           id="edit_no_telp"
                           name="no_telp"
                           value="{{ old('no_telp', $customer->no_telp) }}"
                           placeholder="0812-xxxx-xxxx"
                           class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-neutral-300 dark:border-zinc-700 text-sm outline-none focus:border-[#C8102E] focus:ring-1 focus:ring-[#C8102E] bg-neutral-50/50 dark:bg-zinc-900 text-neutral-900 dark:text-white">
                </div>
            </div>

            <x-destination-autocomplete
                prefix="profile-dest"
                label="Kota / Kecamatan Tujuan Default (RajaOngkir)"
                :destinationId="old('destination_id', $customer->destination_id ?? '')"
                :destinationLabel="old('destination_label', $customer->destination_label ?? '')"
                placeholder="Ketik kecamatan, kota, atau kode pos (contoh: Karang Tengah / 15157)..."
                helperText="Wilayah ini akan otomatis terpilih saat Anda membuka halaman Checkout untuk mempercepat cek ongkir."
            />

            <div class="space-y-1">
                <label for="edit_alamat" class="text-xs font-bold text-neutral-700 dark:text-zinc-300">Detail Alamat Lengkap (Jalan, No. Rumah, RT/RW)</label>
                <textarea id="edit_alamat"
                          name="alamat"
                          rows="3"
                          placeholder="Nama jalan, nomor rumah, RT/RW, patokan lokasi..."
                          class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 dark:border-zinc-700 text-sm outline-none focus:border-[#C8102E] focus:ring-1 focus:ring-[#C8102E] bg-neutral-50/50 dark:bg-zinc-900 text-neutral-900 dark:text-white leading-relaxed">{{ old('alamat', $customer->alamat) }}</textarea>
                <p class="text-[10px] text-neutral-400">Alamat ini akan otomatis terisi di form Checkout dan tetap bisa Anda ubah kapan saja.</p>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-neutral-100 dark:border-zinc-800">
                <button type="button"
                        onclick="closeEditProfileModal()"
                        class="px-4 py-2.5 rounded-xl text-xs font-semibold text-neutral-600 dark:text-zinc-300 hover:bg-neutral-100 dark:hover:bg-zinc-800 transition cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-[#C8102E] hover:bg-[#9B0B22] text-white text-xs font-bold transition flex items-center gap-2 shadow-md shadow-red-900/30 cursor-pointer">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>

    </div>
</div>

<x-midtrans-snap-scripts />

@push('scripts')
<script>
    function openEditProfileModal() {
        const modal = document.getElementById('edit-profile-modal');
        if (modal) modal.classList.remove('hidden');
    }

    function closeEditProfileModal() {
        const modal = document.getElementById('edit-profile-modal');
        if (modal) modal.classList.add('hidden');
    }

    function payPendingOrder(snapToken, midtransOrderId, orderId) {
        if (!window.GasproMidtrans) return;
        window.GasproMidtrans.openSnap(snapToken, {
            midtransOrderId: midtransOrderId,
            orderId: orderId,
            successUrl: "{{ route('checkout.success') }}?order_id=" + orderId,
            pendingUrl: "{{ route('user.profile') }}",
            closeUrl: null,
        });
    }

    async function checkPendingOrderStatus(btn, midtransOrderId, orderId) {
        if (!window.GasproMidtrans) return;
        const originalHtml = btn ? btn.innerHTML : '';
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> <span>Memeriksa...</span>';
        }

        const res = await window.GasproMidtrans.syncStatus(midtransOrderId, orderId);
        if (res && res.success) {
            window.showGasproToast(res.pending_selection
                ? 'Pembayaran belum diselesaikan. Klik Bayar Sekarang untuk memilih metode bayar.'
                : 'Status diperbarui: ' + (res.payment_status === 'paid' ? 'Lunas & Diproses!' : res.status_pesanan));

            if (!res.pending_selection) {
                setTimeout(() => window.location.reload(), 700);
                return;
            }
        } else {
            window.showGasproToast((res && res.message) || 'Gagal mengecek status pembayaran ke Midtrans.');
        }

        if (btn) {
            btn.disabled = false;
            btn.innerHTML = originalHtml;
        }
    }

    // Auto-open modal jika ada error validasi update profil
    @if ($errors->any())
        document.addEventListener('DOMContentLoaded', function() {
            openEditProfileModal();
        });
    @endif
</script>
@endpush

@endsection
