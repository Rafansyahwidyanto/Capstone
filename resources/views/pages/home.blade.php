@extends('layouts.app')

@section('title', 'Beranda - Gaspro Automotive Care')

@section('content')
<div class="space-y-16 py-8">

    <!-- Hero Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-br from-[#111111] via-[#1a1a1a] to-[#242424] rounded-2xl overflow-hidden shadow-2xl border border-neutral-800 text-white relative">
            <div class="absolute top-0 right-0 w-96 h-96 bg-[#C8102E]/10 rounded-full blur-3xl pointer-events-none"></div>
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center p-8 sm:p-12 lg:p-16 relative z-10">
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-neutral-800/80 border border-neutral-700 text-xs font-semibold text-neutral-300">
                        <span class="w-2 h-2 rounded-full bg-[#C8102E]"></span>
                        <span>Gaspro Automotive Care • Standar Formulasi Internasional</span>
                    </div>

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight leading-tight font-heading">
                        Solusi Perawatan <span class="text-[#C8102E]">Otomotif Terpercaya</span>
                    </h1>

                    <p class="text-neutral-400 text-base sm:text-lg leading-relaxed max-w-xl">
                        Formulasi chemical performa tinggi untuk pendinginan radiator maksimal, perlindungan mesin dari korosi, dan kilau bodi kendaraan tahan lama.
                    </p>

                    <!-- Interactive CTAs -->
                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <a href="{{ route('products.index') }}" class="px-6 py-3.5 rounded-xl bg-[#C8102E] hover:bg-[#9B0B22] text-white font-bold text-sm transition shadow-lg shadow-red-900/40 flex items-center gap-2">
                            <i class="fa-solid fa-basket-shopping"></i>
                            <span>Jelajahi Katalog Produk</span>
                        </a>
                        <a href="{{ route('b2b') }}" class="px-6 py-3.5 rounded-xl bg-neutral-800 hover:bg-neutral-700 text-white font-bold text-sm transition border border-neutral-700 flex items-center gap-2">
                            <i class="fa-solid fa-industry text-[#C8102E]"></i>
                            <span>Maklon & Private Label B2B</span>
                        </a>
                    </div>

                    <!-- Trust Stats -->
                    <div class="grid grid-cols-3 gap-4 pt-6 border-t border-neutral-800/80">
                        <div>
                            <div class="text-2xl font-black text-white font-heading">100%</div>
                            <div class="text-xs text-neutral-400">Formula Anti-Karat</div>
                        </div>
                        <div>
                            <div class="text-2xl font-black text-[#C8102E] font-heading">50+</div>
                            <div class="text-xs text-neutral-400">Mitra Bengkel & Toko</div>
                        </div>
                        <div>
                            <div class="text-2xl font-black text-white font-heading">ISO</div>
                            <div class="text-xs text-neutral-400">Standar Manufaktur</div>
                        </div>
                    </div>
                </div>

                <!-- Hero Image Visual Mockup -->
                <div class="lg:col-span-5 flex justify-center">
                    <div class="relative w-full max-w-sm aspect-square rounded-2xl bg-gradient-to-tr from-[#161616] to-[#252525] border border-neutral-800 flex flex-col items-center justify-center p-8 text-center group hover:border-[#C8102E]/50 transition shadow-inner cursor-pointer" onclick="window.location='{{ route('products.show', 'super-coolant') }}'">
                        <div class="w-32 h-32 rounded-2xl bg-[#C8102E]/20 border border-[#C8102E]/40 flex items-center justify-center text-[#C8102E] text-6xl shadow-xl group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-bottle-droplet"></i>
                        </div>
                        <div class="mt-6">
                            <span class="inline-block px-2.5 py-0.5 rounded text-[11px] font-bold bg-[#C8102E] text-white uppercase tracking-wider mb-2">Flagship Product</span>
                            <h3 class="text-xl font-bold text-white">Gaspro Super Coolant 1L</h3>
                            <p class="text-xs text-neutral-400 mt-1">High Performance Radiator Coolant Formula</p>
                        </div>
                        <div class="mt-4 flex items-center gap-3">
                            <span class="text-xs font-bold text-[#C8102E] group-hover:underline flex items-center gap-1">
                                Lihat Detail <i class="fa-solid fa-arrow-right text-[10px]"></i>
                            </span>
                            <span class="text-neutral-600">•</span>
                            <button type="button" onclick="event.stopPropagation(); GasproStore.addToCart({ id: 1, name: 'Gaspro Super Coolant 1L', price: 45000, qty: 1, size: '1 Liter', category: 'Radiator Coolant', image_icon: 'fa-bottle-droplet' })" class="text-xs font-bold text-white hover:text-[#C8102E] flex items-center gap-1">
                                <i class="fa-solid fa-cart-plus"></i> Tambah Keranjang
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Kategori Populer -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-2xl font-black text-[#111111] dark:text-white font-heading">Kategori Produk</h2>
                <p class="text-sm text-neutral-500 dark:text-zinc-400">Pilih lini perawatan kendaraan sesuai kebutuhan Anda</p>
            </div>
            <a href="{{ route('products.index') }}" class="text-sm font-bold text-[#C8102E] hover:text-[#9B0B22] flex items-center gap-1 transition">
                <span>Lihat Semua</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
            <a href="{{ route('products.index', ['category' => 'radiator-coolant']) }}" class="bg-white dark:bg-[#1A1A1A] dark:border-zinc-800 dark:text-white p-6 rounded-xl border border-neutral-200 hover:border-[#C8102E] hover:shadow-lg transition group flex flex-col items-center text-center">
                <div class="w-14 h-14 rounded-full bg-red-50 dark:bg-red-950/60 text-[#C8102E] flex items-center justify-center text-2xl mb-4 group-hover:bg-[#C8102E] group-hover:text-white transition">
                    <i class="fa-solid fa-temperature-low"></i>
                </div>
                <h3 class="font-bold text-neutral-800 dark:text-white text-sm group-hover:text-[#C8102E] transition">Radiator Coolant</h3>
                <p class="text-xs text-neutral-400 dark:text-zinc-400 mt-1">Pendingin suhu mesin ekstrem</p>
            </a>

            <a href="{{ route('products.index', ['category' => 'engine-cleaner']) }}" class="bg-white dark:bg-[#1A1A1A] dark:border-zinc-800 dark:text-white p-6 rounded-xl border border-neutral-200 hover:border-[#C8102E] hover:shadow-lg transition group flex flex-col items-center text-center">
                <div class="w-14 h-14 rounded-full bg-red-50 dark:bg-red-950/60 text-[#C8102E] flex items-center justify-center text-2xl mb-4 group-hover:bg-[#C8102E] group-hover:text-white transition">
                    <i class="fa-solid fa-gears"></i>
                </div>
                <h3 class="font-bold text-neutral-800 dark:text-white text-sm group-hover:text-[#C8102E] transition">Engine Cleaner</h3>
                <p class="text-xs text-neutral-400 dark:text-zinc-400 mt-1">Pembersih kerak oli & ruang mesin</p>
            </a>

            <a href="{{ route('products.index', ['category' => 'car-care-polish']) }}" class="bg-white dark:bg-[#1A1A1A] dark:border-zinc-800 dark:text-white p-6 rounded-xl border border-neutral-200 hover:border-[#C8102E] hover:shadow-lg transition group flex flex-col items-center text-center">
                <div class="w-14 h-14 rounded-full bg-red-50 dark:bg-red-950/60 text-[#C8102E] flex items-center justify-center text-2xl mb-4 group-hover:bg-[#C8102E] group-hover:text-white transition">
                    <i class="fa-solid fa-spray-can-sparkles"></i>
                </div>
                <h3 class="font-bold text-neutral-800 dark:text-white text-sm group-hover:text-[#C8102E] transition">Car Care & Polish</h3>
                <p class="text-xs text-neutral-400 dark:text-zinc-400 mt-1">Shampoo, wax, dan ceramic coating</p>
            </a>

            <a href="{{ route('b2b') }}" class="bg-white dark:bg-[#1A1A1A] dark:border-zinc-800 dark:text-white p-6 rounded-xl border border-neutral-200 hover:border-[#C8102E] hover:shadow-lg transition group flex flex-col items-center text-center">
                <div class="w-14 h-14 rounded-full bg-red-50 dark:bg-red-950/60 text-[#C8102E] flex items-center justify-center text-2xl mb-4 group-hover:bg-[#C8102E] group-hover:text-white transition">
                    <i class="fa-solid fa-industry"></i>
                </div>
                <h3 class="font-bold text-neutral-800 dark:text-white text-sm group-hover:text-[#C8102E] transition">Maklon / B2B</h3>
                <p class="text-xs text-neutral-400 dark:text-zinc-400 mt-1">Produksi OEM merek Anda sendiri</p>
            </a>
        </div>
    </section>

    <!-- Produk Unggulan Gaspro (Entire Card Clickable to Detail) -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-2xl font-black text-[#111111] dark:text-white font-heading">Produk Unggulan</h2>
                <p class="text-sm text-neutral-500 dark:text-zinc-400">Pilihan terlaris dengan ulasan pelanggan terbaik</p>
            </div>
            <a href="{{ route('products.index') }}" class="text-sm font-bold text-[#C8102E] hover:text-[#9B0B22] flex items-center gap-1 transition">
                <span>Katalog Lengkap</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            
            <!-- Product Card 1: Super Coolant -->
            <div onclick="window.location='{{ route('products.show', 'super-coolant') }}'" class="bg-white dark:bg-[#1A1A1A] dark:border-zinc-800 rounded-xl border border-neutral-200 hover:border-[#C8102E] hover:shadow-xl transition flex flex-col overflow-hidden group cursor-pointer">
                <div class="relative bg-neutral-100 dark:bg-zinc-900 p-8 flex items-center justify-center aspect-square">
                    <span class="absolute top-3 left-3 bg-[#C8102E] text-white text-[10px] font-black px-2 py-0.5 rounded uppercase">Best Seller</span>
                    <button type="button" onclick="event.stopPropagation(); GasproStore.addToWishlist({ id: 1, name: 'Gaspro Super Coolant 1L Red Formula', price: 45000, category: 'Radiator Coolant', slug: 'super-coolant', image_icon: 'fa-bottle-droplet' })" title="Simpan ke Favorit" class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white dark:bg-zinc-800 text-neutral-400 hover:text-[#C8102E] flex items-center justify-center shadow-sm transition">
                        <i class="fa-regular fa-heart"></i>
                    </button>
                    <div class="text-[#C8102E] text-6xl group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-bottle-droplet"></i>
                    </div>
                </div>
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <div class="text-xs font-semibold text-neutral-400 dark:text-zinc-400 uppercase tracking-wider">Coolant Radiator</div>
                        <h3 class="font-bold text-neutral-900 dark:text-white text-base mt-1 group-hover:text-[#C8102E] transition">
                            Gaspro Super Coolant 1L
                        </h3>
                        <div class="flex items-center gap-2 mt-2 text-xs text-amber-500">
                            <div class="flex items-center">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </div>
                            <span class="text-neutral-500 dark:text-zinc-400 font-semibold">(4.9 • 248 ulasan)</span>
                        </div>
                    </div>
                    <div class="pt-4 mt-4 border-t border-neutral-100 dark:border-zinc-800 flex items-center justify-between">
                        <div>
                            <div class="text-xs text-neutral-400 dark:text-zinc-500 line-through">Rp 55.000</div>
                            <div class="text-lg font-black text-[#111111] dark:text-white">Rp 45.000</div>
                        </div>
                        <button type="button" onclick="event.stopPropagation(); GasproStore.addToCart({ id: 1, name: 'Gaspro Super Coolant 1L', price: 45000, qty: 1, size: '1 Liter', category: 'Radiator Coolant', image_icon: 'fa-bottle-droplet' })" class="px-3.5 py-2 rounded-lg bg-[#C8102E] hover:bg-[#9B0B22] text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                            <i class="fa-solid fa-cart-shopping"></i>
                            <span>Beli</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Product Card 2: Engine Degreaser -->
            <div onclick="window.location='{{ route('products.show', 'engine-degreaser') }}'" class="bg-white dark:bg-[#1A1A1A] dark:border-zinc-800 rounded-xl border border-neutral-200 hover:border-[#C8102E] hover:shadow-xl transition flex flex-col overflow-hidden group cursor-pointer">
                <div class="relative bg-neutral-100 dark:bg-zinc-900 p-8 flex items-center justify-center aspect-square">
                    <span class="absolute top-3 left-3 bg-neutral-800 text-white text-[10px] font-bold px-2 py-0.5 rounded uppercase">Stok Siap</span>
                    <button type="button" onclick="event.stopPropagation(); GasproStore.addToWishlist({ id: 3, name: 'Gaspro Engine Degreaser Pro 1L', price: 65000, category: 'Engine Cleaner', slug: 'engine-degreaser', image_icon: 'fa-spray-can' })" title="Simpan ke Favorit" class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white dark:bg-zinc-800 text-neutral-400 hover:text-[#C8102E] flex items-center justify-center shadow-sm transition">
                        <i class="fa-regular fa-heart"></i>
                    </button>
                    <div class="text-neutral-700 dark:text-neutral-300 text-6xl group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-spray-can"></i>
                    </div>
                </div>
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <div class="text-xs font-semibold text-neutral-400 dark:text-zinc-400 uppercase tracking-wider">Engine Cleaner</div>
                        <h3 class="font-bold text-neutral-900 dark:text-white text-base mt-1 group-hover:text-[#C8102E] transition">
                            Gaspro Engine Degreaser Pro 1L
                        </h3>
                        <div class="flex items-center gap-2 mt-2 text-xs text-amber-500">
                            <div class="flex items-center">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star-half-stroke"></i>
                            </div>
                            <span class="text-neutral-500 dark:text-zinc-400 font-semibold">(4.8 • 112 ulasan)</span>
                        </div>
                    </div>
                    <div class="pt-4 mt-4 border-t border-neutral-100 dark:border-zinc-800 flex items-center justify-between">
                        <div>
                            <div class="text-xs text-neutral-400 dark:text-zinc-500 line-through">Rp 75.000</div>
                            <div class="text-lg font-black text-[#111111] dark:text-white">Rp 65.000</div>
                        </div>
                        <button type="button" onclick="event.stopPropagation(); GasproStore.addToCart({ id: 3, name: 'Gaspro Engine Degreaser Pro 1L', price: 65000, qty: 1, size: '1 Liter', category: 'Engine Cleaner', image_icon: 'fa-spray-can' })" class="px-3.5 py-2 rounded-lg bg-[#C8102E] hover:bg-[#9B0B22] text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                            <i class="fa-solid fa-cart-shopping"></i>
                            <span>Beli</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Product Card 3: Premium Car Shampoo -->
            <div onclick="window.location='{{ route('products.show', 'car-shampoo') }}'" class="bg-white dark:bg-[#1A1A1A] dark:border-zinc-800 rounded-xl border border-neutral-200 hover:border-[#C8102E] hover:shadow-xl transition flex flex-col overflow-hidden group cursor-pointer">
                <div class="relative bg-neutral-100 dark:bg-zinc-900 p-8 flex items-center justify-center aspect-square">
                    <span class="absolute top-3 left-3 bg-emerald-600 text-white text-[10px] font-bold px-2 py-0.5 rounded uppercase">pH Balanced</span>
                    <button type="button" onclick="event.stopPropagation(); GasproStore.addToWishlist({ id: 4, name: 'Gaspro Wash & Wax Shampoo 1L', price: 38000, category: 'Car Care', slug: 'car-shampoo', image_icon: 'fa-pump-soap' })" title="Simpan ke Favorit" class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white dark:bg-zinc-800 text-neutral-400 hover:text-[#C8102E] flex items-center justify-center shadow-sm transition">
                        <i class="fa-regular fa-heart"></i>
                    </button>
                    <div class="text-neutral-700 dark:text-neutral-300 text-6xl group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-pump-soap"></i>
                    </div>
                </div>
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <div class="text-xs font-semibold text-neutral-400 dark:text-zinc-400 uppercase tracking-wider">Car Care</div>
                        <h3 class="font-bold text-neutral-900 dark:text-white text-base mt-1 group-hover:text-[#C8102E] transition">
                            Gaspro Wash & Wax Shampoo 1L
                        </h3>
                        <div class="flex items-center gap-2 mt-2 text-xs text-amber-500">
                            <div class="flex items-center">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </div>
                            <span class="text-neutral-500 dark:text-zinc-400 font-semibold">(5.0 • 89 ulasan)</span>
                        </div>
                    </div>
                    <div class="pt-4 mt-4 border-t border-neutral-100 dark:border-zinc-800 flex items-center justify-between">
                        <div>
                            <div class="text-xs text-neutral-400 dark:text-zinc-500 line-through">Rp 45.000</div>
                            <div class="text-lg font-black text-[#111111] dark:text-white">Rp 38.000</div>
                        </div>
                        <button type="button" onclick="event.stopPropagation(); GasproStore.addToCart({ id: 4, name: 'Gaspro Wash & Wax Shampoo 1L', price: 38000, qty: 1, size: '1 Liter', category: 'Car Care', image_icon: 'fa-pump-soap' })" class="px-3.5 py-2 rounded-lg bg-[#C8102E] hover:bg-[#9B0B22] text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                            <i class="fa-solid fa-cart-shopping"></i>
                            <span>Beli</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Product Card 4: Nano Ceramic Quick Coat -->
            <div onclick="window.location='{{ route('products.show', 'nano-ceramic') }}'" class="bg-white dark:bg-[#1A1A1A] dark:border-zinc-800 rounded-xl border border-neutral-200 hover:border-[#C8102E] hover:shadow-xl transition flex flex-col overflow-hidden group cursor-pointer">
                <div class="relative bg-neutral-100 dark:bg-zinc-900 p-8 flex items-center justify-center aspect-square">
                    <span class="absolute top-3 left-3 bg-[#C8102E] text-white text-[10px] font-black px-2 py-0.5 rounded uppercase">Hydrophobic</span>
                    <button type="button" onclick="event.stopPropagation(); GasproStore.addToWishlist({ id: 5, name: 'Gaspro Nano Ceramic Quick Coat 250ml', price: 89000, category: 'Paint Protection', slug: 'nano-ceramic', image_icon: 'fa-wand-magic-sparkles' })" title="Simpan ke Favorit" class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white dark:bg-zinc-800 text-neutral-400 hover:text-[#C8102E] flex items-center justify-center shadow-sm transition">
                        <i class="fa-regular fa-heart"></i>
                    </button>
                    <div class="text-neutral-700 dark:text-neutral-300 text-6xl group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                    </div>
                </div>
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <div class="text-xs font-semibold text-neutral-400 dark:text-zinc-400 uppercase tracking-wider">Paint Protection</div>
                        <h3 class="font-bold text-neutral-900 dark:text-white text-base mt-1 group-hover:text-[#C8102E] transition">
                            Gaspro Nano Ceramic Quick Coat 250ml
                        </h3>
                        <div class="flex items-center gap-2 mt-2 text-xs text-amber-500">
                            <div class="flex items-center">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </div>
                            <span class="text-neutral-500 dark:text-zinc-400 font-semibold">(4.9 • 154 ulasan)</span>
                        </div>
                    </div>
                    <div class="pt-4 mt-4 border-t border-neutral-100 dark:border-zinc-800 flex items-center justify-between">
                        <div>
                            <div class="text-xs text-neutral-400 dark:text-zinc-500 line-through">Rp 110.000</div>
                            <div class="text-lg font-black text-[#111111] dark:text-white">Rp 89.000</div>
                        </div>
                        <button type="button" onclick="event.stopPropagation(); GasproStore.addToCart({ id: 5, name: 'Gaspro Nano Ceramic Quick Coat 250ml', price: 89000, qty: 1, size: '250ml', category: 'Paint Protection', image_icon: 'fa-wand-magic-sparkles' })" class="px-3.5 py-2 rounded-lg bg-[#C8102E] hover:bg-[#9B0B22] text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                            <i class="fa-solid fa-cart-shopping"></i>
                            <span>Beli</span>
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- SECTION: Product Knowledge (Figma Node 3:479 - 100% Persis Desain Figma) -->
    <section id="product-knowledge" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-[#151517] rounded-xl border border-[#2e2e33] p-8 sm:p-10 shadow-2xl relative overflow-hidden">
            
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 pb-8 border-b border-[#2e2e33]">
                <div class="space-y-2 max-w-2xl">
                    <span class="text-sm font-semibold text-[#c8102e] tracking-wide block">
                        Product Knowledge
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#f4f4f5] tracking-tight font-heading">
                        Panduan aplikasi aman untuk mobil & motor
                    </h2>
                </div>
                <div class="max-w-md">
                    <p class="text-sm text-[#f4f4f5]/70 leading-relaxed">
                        Langkah sederhana bagi pemilik mobil dan motor agar perawatan di rumah tetap aman dan hasilnya maksimal.
                    </p>
                </div>
            </div>

            <!-- 4 Step Articles Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 pt-8">
                
                <!-- Step 01 -->
                <div class="bg-[#1d1d20] rounded-lg p-6 flex flex-col justify-between border border-[#2e2e33]/60 hover:border-[#c8102e]/60 transition group">
                    <div>
                        <div class="flex items-center justify-between">
                            <div class="w-11 h-11 rounded-lg bg-[#050505] flex items-center justify-center text-[#c8102e] text-lg">
                                <i class="fa-solid fa-car-side"></i>
                            </div>
                            <span class="text-2xl font-extrabold text-[#2e2e33] font-heading group-hover:text-[#c8102e] transition-colors">01</span>
                        </div>
                        <h3 class="text-base font-bold text-[#f4f4f5] mt-5 tracking-tight font-heading">
                            Pilih produk yang sesuai
                        </h3>
                        <p class="text-sm text-[#f4f4f5]/70 mt-2 leading-relaxed">
                            Cocokkan jenis produk dengan kendaraan dan kebutuhan: bensin, diesel, atau motor. Periksa kompatibilitas pada label.
                        </p>
                    </div>
                </div>

                <!-- Step 02 -->
                <div class="bg-[#1d1d20] rounded-lg p-6 flex flex-col justify-between border border-[#2e2e33]/60 hover:border-[#c8102e]/60 transition group">
                    <div>
                        <div class="flex items-center justify-between">
                            <div class="w-11 h-11 rounded-lg bg-[#050505] flex items-center justify-center text-[#c8102e] text-lg">
                                <i class="fa-solid fa-book-open"></i>
                            </div>
                            <span class="text-2xl font-extrabold text-[#2e2e33] font-heading group-hover:text-[#c8102e] transition-colors">02</span>
                        </div>
                        <h3 class="text-base font-bold text-[#f4f4f5] mt-5 tracking-tight font-heading">
                            Baca petunjuk kemasan
                        </h3>
                        <p class="text-sm text-[#f4f4f5]/70 mt-2 leading-relaxed">
                            Kocok botol, perhatikan takaran, dan baca peringatan sebelum membuka segel produk.
                        </p>
                    </div>
                </div>

                <!-- Step 03 -->
                <div class="bg-[#1d1d20] rounded-lg p-6 flex flex-col justify-between border border-[#2e2e33]/60 hover:border-[#c8102e]/60 transition group">
                    <div>
                        <div class="flex items-center justify-between">
                            <div class="w-11 h-11 rounded-lg bg-[#050505] flex items-center justify-center text-[#c8102e] text-lg">
                                <i class="fa-solid fa-wind"></i>
                            </div>
                            <span class="text-2xl font-extrabold text-[#2e2e33] font-heading group-hover:text-[#c8102e] transition-colors">03</span>
                        </div>
                        <h3 class="text-base font-bold text-[#f4f4f5] mt-5 tracking-tight font-heading">
                            Gunakan di area berventilasi
                        </h3>
                        <p class="text-sm text-[#f4f4f5]/70 mt-2 leading-relaxed">
                            Kenakan sarung tangan, hindari api terbuka, dan pastikan mesin dalam kondisi dingin saat aplikasi.
                        </p>
                    </div>
                </div>

                <!-- Step 04 -->
                <div class="bg-[#1d1d20] rounded-lg p-6 flex flex-col justify-between border border-[#2e2e33]/60 hover:border-[#c8102e]/60 transition group">
                    <div>
                        <div class="flex items-center justify-between">
                            <div class="w-11 h-11 rounded-lg bg-[#050505] flex items-center justify-center text-[#c8102e] text-lg">
                                <i class="fa-solid fa-lock"></i>
                            </div>
                            <span class="text-2xl font-extrabold text-[#2e2e33] font-heading group-hover:text-[#c8102e] transition-colors">04</span>
                        </div>
                        <h3 class="text-base font-bold text-[#f4f4f5] mt-5 tracking-tight font-heading">
                            Simpan dengan aman
                        </h3>
                        <p class="text-sm text-[#f4f4f5]/70 mt-2 leading-relaxed">
                            Tutup rapat, simpan di tempat sejuk dan kering, jauh dari jangkauan anak-anak.
                        </p>
                    </div>
                </div>

            </div>

            <!-- Footer Link of Section -->
            <div class="pt-6 mt-6 border-t border-[#2e2e33] flex items-center">
                <a href="{{ route('products.index') }}" class="text-sm font-semibold text-[#c8102e] hover:underline inline-flex items-center gap-1.5">
                    <span>Baca panduan lengkap</span>
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
            </div>

        </div>
    </section>

    <!-- SECTION: B2B & Private Label (Figma Node 3:562 - 100% Persis Desain Figma) -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-[#050505] rounded-xl border border-neutral-800 p-8 sm:p-12 relative overflow-hidden shadow-2xl flex flex-col md:flex-row items-center justify-between gap-8">
            <!-- Red Blur Glow from Figma -->
            <div class="absolute left-1/3 top-1/2 -translate-y-1/2 w-64 h-64 bg-[#c8102e]/30 rounded-full blur-[64px] pointer-events-none"></div>

            <div class="space-y-4 max-w-2xl relative z-10 text-left">
                <p class="font-semibold text-sm text-[#c8102e]">
                    B2B & Private Label
                </p>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-white tracking-tight leading-tight font-heading">
                    Kemitraan untuk Bengkel & Private Label
                </h2>
                <p class="text-neutral-400 text-sm sm:text-base leading-relaxed">
                    Pasokan partai besar, formulasi kustom, dan produksi dengan merek Anda sendiri, didukung tim teknis kami.
                </p>
            </div>

            <div class="relative z-10 shrink-0">
                <a href="{{ route('b2b') }}" class="px-7 py-3.5 rounded-lg bg-[#c8102e] hover:bg-[#9B0B22] text-white font-bold text-sm transition shadow-xl shadow-red-900/40 inline-flex items-center gap-2 whitespace-nowrap">
                    <span>Hubungi Tim Teknis</span>
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
            </div>
        </div>
    </section>

</div>
@endsection
