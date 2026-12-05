@extends('layouts.app')

@section('title', 'Katalog Produk Otomotif - Gaspro Automotive Care')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

    <!-- Breadcrumb & Header -->
    <div>
        <nav class="flex items-center gap-2 text-xs text-gray-500 dark:text-zinc-400 mb-3">
            <a href="{{ route('home') }}" class="hover:text-[#C8102E] transition">Beranda</a>
            <i class="fa-solid fa-chevron-right text-[10px]"></i>
            <span class="text-gray-900 dark:text-white font-semibold">Katalog Produk</span>
        </nav>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-black text-gray-900 dark:text-white font-heading">Katalog Produk Gaspro</h1>
                <p class="text-xs sm:text-sm text-gray-600 dark:text-zinc-400 mt-1">Klik langsung pada produk untuk melihat spesifikasi dan panduan teknis lengkap</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-xs text-gray-600 dark:text-zinc-400 font-medium">Urutkan:</span>
                <select id="sort-select" onchange="handleSortChange(this.value)" class="text-xs font-semibold bg-white dark:bg-[#1A1A1A] border border-gray-200 dark:border-zinc-800 text-gray-800 dark:text-white rounded-lg px-3 py-2 outline-none focus:border-[#C8102E] shadow-sm">
                    <option value="" {{ request('sort') == '' ? 'selected' : '' }}>Paling Populer</option>
                    <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Harga: Terendah ke Tertinggi</option>
                    <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Harga: Tertinggi ke Terendah</option>
                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Produk Terbaru</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Main Content Layout with Filter Sidebar -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        
        <!-- Sidebar Filter -->
        <aside class="space-y-6">
            <form id="filter-form" method="GET" action="{{ route('products.index') }}">
                @if(request('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                @endif
                @if(request('sort'))
                    <input type="hidden" name="sort" value="{{ request('sort') }}">
                @endif

<<<<<<< HEAD
                <!-- Kategori Filter -->
                <div class="space-y-3">
                    <h4 class="text-xs font-bold text-neutral-400 uppercase tracking-wider">Kategori</h4>
                    <div class="space-y-2 text-sm">
                        <label class="flex items-center justify-between text-neutral-700 hover:text-[#C8102E] cursor-pointer">
                            <span class="flex items-center gap-2">
                                <input type="checkbox" name="category[]" checked class="rounded text-[#C8102E] focus:ring-[#C8102E]">
                                <span>Semua Kategori</span>
                            </span>
                            <span class="text-xs text-neutral-400">8</span>
                        </label>
                        <label class="flex items-center justify-between text-neutral-700 hover:text-[#C8102E] cursor-pointer">
                            <span class="flex items-center gap-2">
                                <input type="checkbox" class="rounded text-[#C8102E] focus:ring-[#C8102E]">
                                <span>Radiator Coolant</span>
                            </span>
                            <span class="text-xs text-neutral-400">3</span>
                        </label>
                        <label class="flex items-center justify-between text-neutral-700 hover:text-[#C8102E] cursor-pointer">
                            <span class="flex items-center gap-2">
                                <input type="checkbox" class="rounded text-[#C8102E] focus:ring-[#C8102E]">
                                <span>Engine Cleaner</span>
                            </span>
                            <span class="text-xs text-neutral-400">2</span>
                        </label>
                        <label class="flex items-center justify-between text-neutral-700 hover:text-[#C8102E] cursor-pointer">
                            <span class="flex items-center gap-2">
                                <input type="checkbox" class="rounded text-[#C8102E] focus:ring-[#C8102E]">
                                <span>Car Care & Polish</span>
                            </span>
                            <span class="text-xs text-neutral-400">3</span>
                        </label>
=======
                <div class="bg-white dark:bg-[#1A1A1A] rounded-2xl border border-gray-200 dark:border-zinc-800 p-6 space-y-6 shadow-sm">
                    <div class="flex items-center justify-between pb-4 border-b border-gray-100 dark:border-zinc-800">
                        <h3 class="font-bold text-sm text-gray-900 dark:text-white">Filter Produk</h3>
                        <a href="{{ route('products.index') }}" class="text-xs text-[#C8102E] hover:underline font-semibold">Reset</a>
>>>>>>> webupdate1
                    </div>

                    <!-- Kategori Filter Dinamis -->
                    <div class="space-y-3">
                        <h4 class="text-xs font-bold text-gray-400 dark:text-zinc-500 uppercase tracking-wider">Kategori</h4>
                        <div class="space-y-2 text-sm">
                            <label class="flex items-center justify-between text-gray-700 dark:text-zinc-300 hover:text-[#C8102E] cursor-pointer">
                                <span class="flex items-center gap-2">
                                    <input type="radio" name="category" value="" onchange="this.form.submit()" {{ !request('category') ? 'checked' : '' }} class="text-[#C8102E] focus:ring-[#C8102E]">
                                    <span>Semua Kategori</span>
                                </span>
                            </label>
                            @foreach ($categories as $cat)
                            <label class="flex items-center justify-between text-gray-700 dark:text-zinc-300 hover:text-[#C8102E] cursor-pointer">
                                <span class="flex items-center gap-2">
                                    <input type="radio" name="category" value="{{ $cat->slug }}" onchange="this.form.submit()" {{ request('category') == $cat->slug ? 'checked' : '' }} class="text-[#C8102E] focus:ring-[#C8102E]">
                                    <span>{{ $cat->nama_kategori }}</span>
                                </span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Rentang Harga -->
                    <div class="space-y-3 pt-4 border-t border-gray-100 dark:border-zinc-800">
                        <h4 class="text-xs font-bold text-gray-400 dark:text-zinc-500 uppercase tracking-wider">Rentang Harga (Rp)</h4>
                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <input type="text" name="min_price" value="{{ request('min_price') }}" placeholder="Min (30.000)" class="px-2.5 py-1.5 border border-gray-300 dark:border-zinc-700 rounded-lg bg-gray-50 dark:bg-zinc-900 text-gray-900 dark:text-white outline-none focus:border-[#C8102E]">
                            <input type="text" name="max_price" value="{{ request('max_price') }}" placeholder="Max (200.000)" class="px-2.5 py-1.5 border border-gray-300 dark:border-zinc-700 rounded-lg bg-gray-50 dark:bg-zinc-900 text-gray-900 dark:text-white outline-none focus:border-[#C8102E]">
                        </div>
                        <button type="submit" class="w-full py-2 bg-gray-900 dark:bg-zinc-700 hover:bg-[#C8102E] text-white text-xs font-bold rounded-xl transition shadow-sm">
                            Terapkan
                        </button>
                    </div>

                    <!-- Card B2B Sidebar: Light Mode Seragam (bg-gray-50 / bg-white border-gray-200, text-gray-900 & text-gray-600) -->
                    <div class="pt-4 border-t border-gray-100 dark:border-zinc-800">
                        <div class="bg-gray-50 dark:bg-zinc-900 border border-gray-200 dark:border-zinc-800 rounded-xl p-4 text-xs space-y-2.5 shadow-sm">
                            <div class="font-bold text-[#C8102E] flex items-center gap-1.5">
                                <i class="fa-solid fa-industry"></i>
                                <span>Pesanan Jumlah Besar?</span>
                            </div>
                            <p class="text-gray-600 dark:text-zinc-400 leading-relaxed">
                                Dapatkan harga pabrik khusus distributor, agen, dan jaringan bengkel mitra.
                            </p>
                            <a href="{{ route('b2b') }}" class="inline-flex items-center gap-1.5 font-bold text-gray-900 dark:text-white hover:text-[#C8102E] dark:hover:text-[#C8102E] transition pt-1">
                                <span>Konsultasi B2B</span>
                                <i class="fa-solid fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>

                </div>
            </form>
        </aside>

        <!-- Product Grid Area (dynamic from DB) -->
        <div class="lg:col-span-3 space-y-6">

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

            @forelse ($products as $p)
            @php
                $icons = [
                    'radiator-coolant' => 'fa-bottle-droplet',
                    'coolant-fluids'   => 'fa-bottle-droplet',
                    'engine-cleaner'   => 'fa-spray-can',
                    'car-care-polish'  => 'fa-pump-soap',
                    'fuel-treatment'   => 'fa-gas-pump',
                    'brake-lubricant'  => 'fa-oil-can',
                ];
                $catSlug   = $p->category?->slug ?? 'coolant-fluids';
                $icon      = $icons[$catSlug] ?? 'fa-bottle-droplet';
                $catName   = $p->category?->nama_kategori ?? 'Perawatan Otomotif';
                $harga     = number_format($p->harga, 0, ',', '.');
                $hargaDisc = number_format($p->harga * 1.18, 0, ',', '.');
            @endphp
                <div onclick="window.location='{{ route('products.show', $p->slug) }}'"
                     class="bg-white dark:bg-[#1A1A1A] rounded-2xl border border-gray-200 dark:border-zinc-800 hover:border-[#C8102E] hover:shadow-xl transition flex flex-col justify-between overflow-hidden group cursor-pointer shadow-sm">
                    <div class="relative bg-gray-50 dark:bg-zinc-900 p-6 flex items-center justify-center aspect-square overflow-hidden border-b border-gray-100 dark:border-zinc-800/60">
                        @if ($loop->first)
                            <span class="absolute top-3 left-3 z-10 bg-[#C8102E] text-white text-[10px] font-black px-2 py-0.5 rounded shadow-sm">TERLARIS</span>
                        @endif
                        <button type="button"
                            onclick="event.stopPropagation(); GasproStore.addToWishlist({ id: {{ $p->id_produk }}, name: '{{ addslashes($p->nama_produk) }}', price: {{ (int)$p->harga }}, category: '{{ addslashes($catName) }}', slug: '{{ $p->slug }}', image: '{{ asset('storage/' . $p->image) }}', image_icon: '{{ $icon }}' })"
                            title="Simpan ke Favorit"
                            class="absolute top-3 right-3 z-10 w-8 h-8 rounded-full bg-white dark:bg-zinc-800 border border-gray-200 dark:border-zinc-700 text-gray-400 hover:text-[#C8102E] flex items-center justify-center shadow-sm transition">
                            <i class="fa-regular fa-heart"></i>
                        </button>
                        @if ($p->image)
                            <img src="{{ asset('storage/' . $p->image) }}" alt="{{ $p->nama_produk }}" class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="text-[#C8102E] text-5xl group-hover:scale-110 transition-transform duration-300">
                                <i class="fa-solid {{ $icon }}"></i>
                            </div>
                        @endif
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-[11px] font-bold text-gray-400 dark:text-zinc-400 uppercase tracking-wider">{{ $catName }}</span>
                            <h3 class="font-bold text-gray-900 dark:text-white text-sm mt-1 group-hover:text-[#C8102E] transition line-clamp-2 leading-snug">
                                {{ $p->nama_produk }}
                            </h3>
                            <div class="flex items-center gap-2 mt-2 text-xs text-gray-500 dark:text-zinc-500">
                                <i class="fa-solid fa-box text-[11px]"></i>
                                <span>Stok: {{ number_format($p->stok, 0, ',', '.') }}{{ $p->ukuran ? ' · ' . $p->ukuran : '' }}</span>
                            </div>
                        </div>
                        <div class="pt-4 mt-3 border-t border-gray-100 dark:border-zinc-800 flex items-center justify-between">
                            <div>
                                <div class="text-[11px] text-gray-400 dark:text-zinc-500 line-through">Rp {{ $hargaDisc }}</div>
                                <div class="text-base font-black text-gray-900 dark:text-white">Rp {{ $harga }}</div>
                            </div>
                            <button type="button"
                                onclick="event.preventDefault(); event.stopPropagation(); GasproStore.buyNow({ id: {{ $p->id_produk }}, name: '{{ addslashes($p->nama_produk) }}', price: {{ (int)$p->harga }}, qty: 1, size: '{{ $p->ukuran ?? '1 Liter' }}', category: '{{ addslashes($catName) }}', image: '{{ asset('storage/' . $p->image) }}', image_icon: '{{ $icon }}' }, event)"
                                class="px-4 py-2 rounded-xl bg-[#C8102E] hover:bg-[#9B0B22] text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm active:scale-95">
                                <i class="fa-solid fa-cart-shopping"></i>
                                <span>Beli</span>
                            </button>
                        </div>
                    </div>
                </div>

            @empty
                <div class="col-span-3 text-center py-16 space-y-3 bg-white dark:bg-[#1A1A1A] rounded-2xl border border-gray-200 dark:border-zinc-800 p-8 shadow-sm">
                    <i class="fa-solid fa-box-open text-5xl text-gray-300 dark:text-zinc-700"></i>
                    <p class="text-gray-600 dark:text-zinc-400 font-semibold">Tidak ada produk ditemukan sesuai kriteria filter.</p>
                    <a href="{{ route('products.index') }}" class="inline-block text-xs font-bold text-[#C8102E] hover:underline">Reset dan lihat semua produk →</a>
                </div>
            @endforelse

            </div>

            {{-- Pagination --}}
            @if ($products->hasPages())
            <div class="flex justify-center pt-4">
                {{ $products->links() }}
            </div>
            @endif

        </div>

    </div>

</div>

@push('scripts')
<script>
function handleSortChange(sortVal) {
    const url = new URL(window.location.href);
    if (sortVal) {
        url.searchParams.set('sort', sortVal);
    } else {
        url.searchParams.delete('sort');
    }
    window.location.href = url.toString();
}
</script>
@endpush
@endsection
