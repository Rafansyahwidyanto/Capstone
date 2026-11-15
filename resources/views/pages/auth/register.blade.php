@extends('layouts.app')

@section('title', 'Daftar Akun Baru - Gaspro Automotive Care')

@section('content')
<div class="min-h-[75vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-white dark:bg-[#1A1A1A] p-8 sm:p-10 rounded-3xl border border-gray-200 dark:border-zinc-800 shadow-xl">
        
        <!-- Header & Logo -->
        <div class="text-center space-y-3">
            <div class="inline-flex w-12 h-12 rounded-2xl bg-[#C8102E] items-center justify-center text-white text-2xl font-black shadow-lg shadow-red-900/30">
                <i class="fa-solid fa-bolt"></i>
            </div>
            <h2 class="text-2xl sm:text-3xl font-black text-gray-900 dark:text-white font-heading tracking-tight">
                Daftar Akun Gaspro
            </h2>
            <p class="text-xs sm:text-sm text-gray-600 dark:text-zinc-400">
                Nikmati kemudahan transaksi, pelacakan ekspedisi, dan voucher belanja
            </p>
        </div>

        <!-- Session Flash Alerts -->
        @if (session('error'))
            <div class="p-3.5 rounded-xl bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-900/50 text-red-700 dark:text-red-300 text-xs font-semibold flex items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation text-[#C8102E] text-sm shrink-0"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="p-3.5 rounded-xl bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-900/50 text-red-700 dark:text-red-300 text-xs font-semibold space-y-1">
                @foreach ($errors->all() as $err)
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-circle-exclamation text-[#C8102E] text-xs shrink-0"></i>
                        <span>{{ $err }}</span>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Form Register Pelanggan (Input Kosong saat pertama dibuka) -->
        <form action="{{ route('auth.register.post') }}" method="POST" autocomplete="off" class="space-y-4">
            @csrf
            
            <div class="space-y-1">
                <label for="nama" class="text-xs font-bold text-gray-700 dark:text-zinc-300">Nama Lengkap</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400 text-sm">
                        <i class="fa-regular fa-user"></i>
                    </span>
                    <input type="text"
                           id="nama"
                           name="nama"
                           value="{{ old('nama') }}"
                           required
                           autocomplete="off"
                           placeholder="Nama Lengkap Anda"
                           class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-gray-300 dark:border-zinc-700 text-sm outline-none focus:border-[#C8102E] focus:ring-1 focus:ring-[#C8102E] bg-gray-50/50 dark:bg-zinc-900 text-gray-900 dark:text-white placeholder-gray-400">
                </div>
            </div>

            <div class="space-y-1">
                <label for="email" class="text-xs font-bold text-gray-700 dark:text-zinc-300">Alamat Email Aktif</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400 text-sm">
                        <i class="fa-regular fa-envelope"></i>
                    </span>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autocomplete="off"
                           placeholder="nama@email.com"
                           class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-gray-300 dark:border-zinc-700 text-sm outline-none focus:border-[#C8102E] focus:ring-1 focus:ring-[#C8102E] bg-gray-50/50 dark:bg-zinc-900 text-gray-900 dark:text-white placeholder-gray-400">
                </div>
            </div>

            <div class="space-y-1">
                <label for="no_telp" class="text-xs font-bold text-gray-700 dark:text-zinc-300">Nomor WhatsApp / Telepon</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400 text-sm">
                        <i class="fa-solid fa-phone"></i>
                    </span>
                    <input type="tel"
                           id="no_telp"
                           name="no_telp"
                           value="{{ old('no_telp') }}"
                           required
                           autocomplete="off"
                           placeholder="0812xxxxxxxx"
                           class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-gray-300 dark:border-zinc-700 text-sm outline-none focus:border-[#C8102E] focus:ring-1 focus:ring-[#C8102E] bg-gray-50/50 dark:bg-zinc-900 text-gray-900 dark:text-white placeholder-gray-400">
                </div>
            </div>

            <div class="space-y-1">
                <label for="alamat" class="text-xs font-bold text-gray-700 dark:text-zinc-300">Alamat Pengiriman (Opsional)</label>
                <div class="relative">
                    <textarea id="alamat"
                              name="alamat"
                              rows="2"
                              autocomplete="off"
                              placeholder="Nama jalan, nomor rumah, RT/RW, kota, kode pos"
                              class="w-full px-3.5 py-2 rounded-xl border border-gray-300 dark:border-zinc-700 text-sm outline-none focus:border-[#C8102E] focus:ring-1 focus:ring-[#C8102E] bg-gray-50/50 dark:bg-zinc-900 text-gray-900 dark:text-white placeholder-gray-400 leading-relaxed">{{ old('alamat') }}</textarea>
                </div>
            </div>

            <div class="space-y-1">
                <label for="password" class="text-xs font-bold text-gray-700 dark:text-zinc-300">Kata Sandi</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400 text-sm">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input type="password"
                           id="password"
                           name="password"
                           value=""
                           required
                           autocomplete="new-password"
                           placeholder="Minimal 8 karakter"
                           class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-gray-300 dark:border-zinc-700 text-sm outline-none focus:border-[#C8102E] focus:ring-1 focus:ring-[#C8102E] bg-gray-50/50 dark:bg-zinc-900 text-gray-900 dark:text-white placeholder-gray-400">
                </div>
            </div>

            <div class="pt-2 text-xs">
                <label class="flex items-start gap-2 text-gray-600 dark:text-zinc-400 cursor-pointer">
                    <input type="checkbox" required class="rounded text-[#C8102E] focus:ring-[#C8102E] mt-0.5">
                    <span>Saya menyetujui <a href="#" class="text-[#C8102E] underline">Syarat & Ketentuan</a> serta Kebijakan Privasi Gaspro.</span>
                </label>
            </div>

            <button type="submit" class="w-full py-3.5 rounded-xl bg-[#C8102E] hover:bg-[#9B0B22] text-white font-bold text-sm transition shadow-lg shadow-red-900/40 flex items-center justify-center gap-2 cursor-pointer active:scale-95">
                <i class="fa-solid fa-user-plus"></i>
                <span>Buat Akun Sekarang</span>
            </button>
        </form>

        <!-- Footer Links -->
        <div class="pt-4 border-t border-gray-100 dark:border-zinc-800 text-center space-y-3 text-xs">
            <p class="text-gray-500 dark:text-zinc-400">
                Sudah memiliki akun terdaftar?
                <a href="{{ route('auth.login') }}" class="font-bold text-[#C8102E] hover:underline ml-1">Masuk di Sini</a>
            </p>
            <p>
                <a href="{{ route('home') }}" class="text-gray-400 hover:text-gray-700 dark:hover:text-zinc-300 transition">
                    ← Kembali ke Halaman Utama
                </a>
            </p>
        </div>

    </div>
</div>
@endsection
