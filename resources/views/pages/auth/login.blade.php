@extends('layouts.app')

@section('title', 'Masuk Akun - Gaspro Automotive Care')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-white dark:bg-[#1A1A1A] p-8 sm:p-10 rounded-3xl border border-neutral-200 dark:border-zinc-800 shadow-xl">
        
        <!-- Header & Logo -->
        <div class="text-center space-y-3">
            <div class="inline-flex w-12 h-12 rounded-2xl bg-[#C8102E] items-center justify-center text-white text-2xl font-black shadow-lg shadow-red-900/30">
                <i class="fa-solid fa-bolt"></i>
            </div>
            <h2 class="text-2xl sm:text-3xl font-black text-[#111111] dark:text-white font-heading tracking-tight">
                Masuk ke Akun Gaspro
            </h2>
            <p class="text-xs sm:text-sm text-neutral-500 dark:text-zinc-400">
                Akses status pesanan, pembayaran QRIS, dan produk favorit Anda
            </p>
        </div>

        <!-- Form Login -->
        <form action="{{ route('auth.login.post') }}" method="POST" class="space-y-5">
            @csrf
            
            <div class="space-y-1">
                <label for="email" class="text-xs font-bold text-neutral-700 dark:text-zinc-300">Alamat Email</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-neutral-400 text-sm">
                        <i class="fa-regular fa-envelope"></i>
                    </span>
                    <input type="email" id="email" name="email" value="rizky.pratama@example.com" required placeholder="nama@email.com" class="w-full pl-10 pr-3.5 py-3 rounded-xl border border-neutral-300 dark:border-zinc-700 text-sm outline-none focus:border-[#C8102E] focus:ring-1 focus:ring-[#C8102E] bg-neutral-50/50 dark:bg-zinc-900 text-neutral-900 dark:text-white">
                </div>
            </div>

            <div class="space-y-1">
                <div class="flex items-center justify-between">
                    <label for="password" class="text-xs font-bold text-neutral-700 dark:text-zinc-300">Kata Sandi</label>
                    <a href="#" class="text-xs text-[#C8102E] hover:underline font-semibold">Lupa sandi?</a>
                </div>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-neutral-400 text-sm">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input type="password" id="password" name="password" value="password123" required placeholder="••••••••" class="w-full pl-10 pr-3.5 py-3 rounded-xl border border-neutral-300 dark:border-zinc-700 text-sm outline-none focus:border-[#C8102E] focus:ring-1 focus:ring-[#C8102E] bg-neutral-50/50 dark:bg-zinc-900 text-neutral-900 dark:text-white">
                </div>
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="flex items-center gap-2 text-neutral-600 dark:text-zinc-400 cursor-pointer">
                    <input type="checkbox" checked class="rounded text-[#C8102E] focus:ring-[#C8102E]">
                    <span>Ingat saya di perangkat ini</span>
                </label>
            </div>

            <button type="submit" class="w-full py-3.5 rounded-xl bg-[#C8102E] hover:bg-[#9B0B22] text-white font-bold text-sm transition shadow-lg shadow-red-900/40 flex items-center justify-center gap-2">
                <i class="fa-solid fa-arrow-right-to-bracket"></i>
                <span>Masuk Sekarang</span>
            </button>
        </form>

        <!-- Footer Links -->
        <div class="pt-4 border-t border-neutral-100 dark:border-zinc-800 text-center space-y-3 text-xs">
            <p class="text-neutral-500 dark:text-zinc-400">
                Belum memiliki akun?
                <a href="{{ route('auth.register') }}" class="font-bold text-[#C8102E] hover:underline ml-1">Daftar Akun Baru</a>
            </p>
            <p>
                <a href="{{ route('home') }}" class="text-neutral-400 hover:text-neutral-700 dark:hover:text-zinc-300 transition">
                    ← Kembali ke Halaman Utama
                </a>
            </p>
        </div>

    </div>
</div>
@endsection
