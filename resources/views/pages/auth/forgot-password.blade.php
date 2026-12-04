@extends('layouts.app')

@section('title', 'Lupa Kata Sandi - Gaspro Automotive Care')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-white dark:bg-[#1A1A1A] p-8 sm:p-10 rounded-3xl border border-gray-200 dark:border-zinc-800 shadow-xl">
        
        <!-- Header & Logo -->
        <div class="text-center space-y-3">
            <div class="inline-flex items-center justify-center">
                <x-gaspro-logo class="w-16 h-16 drop-shadow-lg" />
            </div>
            <h2 class="text-2xl sm:text-3xl font-black text-gray-900 dark:text-white font-heading tracking-tight">
                Lupa Kata Sandi
            </h2>
            <p class="text-xs sm:text-sm text-gray-600 dark:text-zinc-400">
                Tahap 1: Verifikasi alamat email dan nomor telepon terdaftar untuk mengatur ulang kata sandi Anda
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

        <!-- Form Verifikasi Tahap 1 (Semua input kosong saat dibuka) -->
        <form action="{{ route('auth.forgot-password.post') }}" method="POST" autocomplete="off" class="space-y-4">
            @csrf
            
            <div class="space-y-1">
                <label for="email" class="text-xs font-bold text-gray-700 dark:text-zinc-300">
                    Alamat Email Terdaftar <span class="text-red-500">*</span>
                </label>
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
                           class="w-full pl-10 pr-3.5 py-3 rounded-xl border border-gray-300 dark:border-zinc-700 text-sm outline-none focus:border-[#C8102E] focus:ring-1 focus:ring-[#C8102E] bg-gray-50/50 dark:bg-zinc-900 text-gray-900 dark:text-white placeholder-gray-400">
                </div>
            </div>

            <div class="space-y-1">
                <label for="no_telp" class="text-xs font-bold text-gray-700 dark:text-zinc-300">
                    Nomor WhatsApp / Telepon Terdaftar <span class="text-red-500">*</span>
                </label>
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
                           class="w-full pl-10 pr-3.5 py-3 rounded-xl border border-gray-300 dark:border-zinc-700 text-sm outline-none focus:border-[#C8102E] focus:ring-1 focus:ring-[#C8102E] bg-gray-50/50 dark:bg-zinc-900 text-gray-900 dark:text-white placeholder-gray-400">
                </div>
                <p class="text-[11px] text-gray-500 dark:text-zinc-400">
                    Kombinasi email dan nomor telepon digunakan sebagai kunci validasi keamanan identitas pemilik akun.
                </p>
            </div>

            <button type="submit" class="w-full py-3.5 rounded-xl bg-[#C8102E] hover:bg-[#9B0B22] text-white font-bold text-sm transition shadow-lg shadow-red-900/40 flex items-center justify-center gap-2 cursor-pointer active:scale-95">
                <i class="fa-solid fa-shield-check"></i>
                <span>Verifikasi Identitas Akun</span>
            </button>
        </form>

        <!-- Footer Links -->
        <div class="pt-4 border-t border-gray-100 dark:border-zinc-800 text-center space-y-3 text-xs">
            <p class="text-gray-500 dark:text-zinc-400">
                Sudah ingat kata sandi Anda?
                <a href="{{ route('auth.login') }}" class="font-bold text-[#C8102E] hover:underline ml-1">Masuk Sekarang</a>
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
