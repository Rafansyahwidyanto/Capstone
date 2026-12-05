@extends('layouts.app')

@section('title', 'Favorit Saya (Wishlist) - Gaspro Automotive')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8" id="wishlist-page">

    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-neutral-400">
        <a href="{{ route('home') }}" class="hover:text-[#C8102E] transition">Beranda</a>
        <i class="fa-solid fa-chevron-right text-[10px]"></i>
        <span class="text-neutral-800 dark:text-zinc-300 font-semibold">Produk Favorit (Wishlist)</span>
    </nav>

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-neutral-200 dark:border-zinc-800">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-[#111111] dark:text-white font-heading flex items-center gap-3">
                <span>Daftar Favorit Saya</span>
                <span id="wishlist-count-badge" class="gaspro-wishlist-badge px-3 py-1 rounded-full text-xs font-bold bg-red-100 dark:bg-red-950/60 text-[#C8102E]">0 Item</span>
            </h1>
            <p class="text-xs sm:text-sm text-neutral-500 dark:text-zinc-400 mt-1">Simpan produk impian Anda dan masukkan ke keranjang belanja kapan saja</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('products.index') }}" class="px-4 py-2 rounded-lg border border-neutral-300 dark:border-zinc-700 hover:border-[#C8102E] text-xs font-semibold text-neutral-700 dark:text-zinc-300 transition flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Lanjut Belanja</span>
            </a>
            <button type="button" onclick="moveAllWishlistToCart()" class="px-4 py-2 rounded-lg bg-[#C8102E] hover:bg-[#9B0B22] text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                <i class="fa-solid fa-cart-shopping"></i>
                <span>Pindah Semua ke Keranjang</span>
            </button>
        </div>
    </div>

    <!-- Wishlist Items Container (Dynamic JS Rendered & Static Fallback) -->
    <div id="wishlist-items-container" class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Rendered by renderWishlistItems() -->
    </div>

    <!-- Empty State (Hidden when items exist) -->
    <div id="wishlist-empty-state" class="hidden bg-white dark:bg-[#1A1A1A] dark:text-white dark:border-zinc-800 rounded-2xl border border-neutral-200 p-12 text-center space-y-4 shadow-sm">
        <div class="w-16 h-16 rounded-full bg-red-50 dark:bg-red-950/60 text-[#C8102E] flex items-center justify-center text-3xl mx-auto">
            <i class="fa-regular fa-heart"></i>
        </div>
        <h3 class="text-lg font-bold text-neutral-800 dark:text-white">Daftar Favorit Anda Masih Kosong</h3>
        <p class="text-xs text-neutral-500 dark:text-zinc-400 max-w-sm mx-auto">Jelajahi produk berkualitas Gaspro dan klik ikon hati untuk menyimpan produk incaran Anda.</p>
        <div class="pt-2">
            <a href="{{ route('products.index') }}" class="px-6 py-2.5 rounded-xl bg-[#C8102E] hover:bg-[#9B0B22] text-white text-xs font-bold transition inline-flex items-center gap-2">
                <i class="fa-solid fa-basket-shopping"></i>
                <span>Jelajahi Produk Sekarang</span>
            </a>
        </div>
    </div>

    <!-- Rekomendasi Terkait -->
    <div class="bg-neutral-50 dark:bg-[#1A1A1A] dark:border-zinc-800 rounded-2xl border border-neutral-200 p-6 space-y-4">
        <h4 class="font-bold text-sm text-neutral-800 dark:text-white">Belum menemukan yang Anda cari?</h4>
        <p class="text-xs text-neutral-500 dark:text-zinc-400">Lihat seluruh varian produk kami mulai dari radiator coolant hingga pelindung bodi mobil nano ceramic.</p>
        <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-[#C8102E] hover:underline">
            <span>Buka Katalog Lengkap</span>
            <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>

</div>

@push('scripts')
<script>
    function renderWishlistItems() {
        const container = document.getElementById('wishlist-items-container');
        const emptyState = document.getElementById('wishlist-empty-state');
        const badge = document.getElementById('wishlist-count-badge');
        const items = window.GasproStore.wishlist || [];

        if (badge) badge.textContent = items.length + ' Item';

        if (!items || items.length === 0) {
            container.innerHTML = '';
            container.classList.add('hidden');
            emptyState.classList.remove('hidden');
            return;
        }

        container.classList.remove('hidden');
        emptyState.classList.add('hidden');

        container.innerHTML = items.map(item => `
            <div id="wishlist-item-${item.id}" class="bg-white dark:bg-[#1A1A1A] dark:border-zinc-800 rounded-2xl border border-neutral-200 p-6 flex flex-col sm:flex-row items-center gap-6 shadow-sm hover:border-[#C8102E] transition relative group">
                <div class="w-32 h-32 rounded-xl bg-neutral-100 dark:bg-zinc-900 border border-neutral-200 dark:border-zinc-800 p-2 flex items-center justify-center text-[#C8102E] shrink-0 group-hover:scale-105 transition-transform overflow-hidden">
                    ${item.image ? `<img src="${item.image}" alt="${item.name}" class="w-full h-full object-contain">` : `<i class="fa-solid ${item.image_icon || 'fa-bottle-droplet'} text-5xl"></i>`}
                </div>
                <div class="flex-1 space-y-2 text-center sm:text-left w-full">
                    <div class="flex items-center justify-center sm:justify-start gap-2">
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-100 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-400">Stok Tersedia</span>
                        <span class="text-[10px] text-neutral-400 dark:text-zinc-400">${item.category || 'Automotive Care'}</span>
                    </div>
                    <h3 class="font-bold text-base text-neutral-900 dark:text-white group-hover:text-[#C8102E] transition cursor-pointer" onclick="window.location='{{ url('/products') }}/${item.slug || 'super-coolant'}'">
                        ${item.name}
                    </h3>
                    <div class="flex items-baseline justify-center sm:justify-start gap-2">
                        <span class="text-lg font-black text-[#111111] dark:text-white">Rp ${(item.price || 45000).toLocaleString('id-ID')}</span>
                        <span class="text-xs text-neutral-400 dark:text-zinc-500 line-through">Rp ${((item.price || 45000) * 1.2).toLocaleString('id-ID')}</span>
                    </div>
                    <div class="pt-3 flex flex-wrap items-center justify-center sm:justify-start gap-2">
                        <!-- Tombol Pindah ke Keranjang (Requirement 4.2) -->
                        <button type="button" onclick="handleMoveToCart(${item.id})" class="px-4 py-2 rounded-lg bg-[#C8102E] hover:bg-[#9B0B22] text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm active:scale-95">
                            <i class="fa-solid fa-cart-plus"></i>
                            <span>Pindah ke Keranjang</span>
                        </button>
                        <a href="{{ url('/products') }}/${item.slug || 'super-coolant'}" class="p-2 rounded-lg border border-neutral-200 dark:border-zinc-700 hover:border-neutral-400 text-neutral-600 dark:text-zinc-400 text-xs transition" title="Lihat Detail">
                            <i class="fa-regular fa-eye"></i>
                        </a>
                        <!-- Tombol Hapus Sampah (Requirement 4.1) -->
                        <button type="button" onclick="handleDeleteWishlist(${item.id})" class="p-2 rounded-lg border border-neutral-200 dark:border-zinc-700 hover:border-red-300 text-neutral-400 hover:text-red-600 text-xs transition cursor-pointer active:scale-90" title="Hapus dari Favorit">
                            <i class="fa-regular fa-trash-can"></i>
                        </button>
                    </div>
                </div>
            </div>
        `).join('');
    }

    // Requirement 4.1: Delete item from wishlist
    function handleDeleteWishlist(id) {
        window.GasproStore.removeFromWishlist(id);
        renderWishlistItems();
    }

    // Requirement 4.2: Move item to cart & remove from wishlist
    function handleMoveToCart(id) {
        window.GasproStore.moveToCart(id);
        renderWishlistItems();
    }

    function moveAllWishlistToCart() {
        const items = [...window.GasproStore.wishlist];
        if (items.length === 0) {
            window.showGasproToast('Wishlist Anda kosong.');
            return;
        }
        items.forEach(item => {
            window.GasproStore.moveToCart(item.id);
        });
        renderWishlistItems();
        setTimeout(() => {
            window.location.href = "{{ route('cart') }}";
        }, 800);
    }

    document.addEventListener('DOMContentLoaded', function() {
        renderWishlistItems();
    });
</script>
@endpush
@endsection
