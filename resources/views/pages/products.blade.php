@extends('layouts.app')

@section('title', 'Katalog Produk Otomotif - Gaspro Automotive Care')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

    <!-- Breadcrumb & Header -->
    <div>
        <nav class="flex items-center gap-2 text-xs text-neutral-400 mb-3">
            <a href="{{ route('home') }}" class="hover:text-[#C8102E] transition">Beranda</a>
            <i class="fa-solid fa-chevron-right text-[10px]"></i>
            <span class="text-neutral-800 font-semibold">Katalog Produk</span>
        </nav>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-black text-[#111111] font-heading">Katalog Produk Gaspro</h1>
                <p class="text-xs sm:text-sm text-neutral-500 mt-1">Klik langsung pada produk untuk melihat spesifikasi dan panduan teknis lengkap</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-xs text-neutral-500 font-medium">Urutkan:</span>
                <select name="sort" class="text-xs font-semibold bg-white border border-neutral-300 rounded-lg px-3 py-2 outline-none focus:border-[#C8102E]">
                    <option>Paling Populer</option>
                    <option>Harga: Terendah ke Tertinggi</option>
                    <option>Harga: Tertinggi ke Terendah</option>
                    <option>Produk Terbaru</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Main Content Layout with Filter Sidebar -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        
        <!-- Sidebar Filter -->
        <aside class="space-y-6"><form method="GET" action="{{ route('products.index') }}">
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-neutral-200 p-6 space-y-6">
                <div class="flex items-center justify-between pb-4 border-b border-neutral-100">
                    <h3 class="font-bold text-sm text-[#111111]">Filter Produk</h3>
                    <a href="{{ route('products.index') }}" class="text-xs text-[#C8102E] hover:underline">Reset</a>
                </div>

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
                    </div>
                </div>

                <!-- Rentang Harga -->
                <div class="space-y-3 pt-4 border-t border-neutral-100">
                    <h4 class="text-xs font-bold text-neutral-400 uppercase tracking-wider">Rentang Harga (Rp)</h4>
                    <div class="grid grid-cols-2 gap-2 text-xs">
                        <input type="text" name="min_price" placeholder="Min (30.000)" class="px-2.5 py-1.5 border border-neutral-300 rounded bg-neutral-50 outline-none">
                        <input type="text" name="max_price" placeholder="Max (200.000)" class="px-2.5 py-1.5 border border-neutral-300 rounded bg-neutral-50 outline-none">
                    </div>
                    <button type="submit" class="w-full py-1.5 bg-neutral-800 hover:bg-[#C8102E] text-white text-xs font-bold rounded transition">>
                        Terapkan
                    </button>
                </div>

                <!-- B2B Banner Mini -->
                <div class="pt-4 border-t border-neutral-100">
                    <div class="bg-neutral-900 text-white rounded-lg p-4 text-xs space-y-2">
                        <div class="font-bold text-[#C8102E] flex items-center gap-1.5">
                            <i class="fa-solid fa-industry"></i>
                            <span>Pesanan Jumlah Besar?</span>
                        </div>
                        <p class="text-neutral-400 leading-relaxed">Dapatkan harga pabrik khusus distributor dan bengkel.</p>
                        <a href="{{ route('b2b') }}" class="inline-block font-bold text-white underline hover:text-[#C8102E] pt-1">
                            Konsultasi B2B ↗
                        </a>
                    </div>
                </div>

            </div>
        </aside>

        <!-- Product Grid Area (Each entire card clickable to detail, no eye icons) -->
        <div class="lg:col-span-3 space-y-6">
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                <!-- Item 1: Super Coolant 1L -->
                <div onclick="window.location='{{ route('products.show', 'super-coolant') }}'" class="bg-white rounded-xl border border-neutral-200 hover:border-[#C8102E] hover:shadow-xl transition flex flex-col justify-between overflow-hidden group cursor-pointer">
                    <div class="relative bg-neutral-50 p-6 flex items-center justify-center aspect-square">
                        <span class="absolute top-3 left-3 bg-[#C8102E] text-white text-[10px] font-black px-2 py-0.5 rounded">TERLARIS</span>
                        <button type="button" onclick="event.stopPropagation(); GasproStore.addToWishlist({ id: 1, name: 'Gaspro Super Coolant 1L Red Formula', price: 45000, category: 'Radiator Coolant', slug: 'super-coolant', image_icon: 'fa-bottle-droplet' })" title="Simpan ke Favorit" class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white text-neutral-400 hover:text-[#C8102E] flex items-center justify-center shadow-sm transition">
                            <i class="fa-regular fa-heart"></i>
                        </button>
                        <div class="text-[#C8102E] text-5xl group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-bottle-droplet"></i>
                        </div>
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-[11px] font-bold text-neutral-400 uppercase">Radiator Coolant</span>
                            <h3 class="font-bold text-neutral-900 text-sm mt-1 group-hover:text-[#C8102E] transition">
                                Gaspro Super Coolant 1L Red Formula
                            </h3>
                            <div class="flex items-center gap-1.5 mt-1.5 text-xs text-amber-500">
                                <i class="fa-solid fa-star text-[11px]"></i>
                                <span class="font-bold text-neutral-800">4.9</span>
                                <span class="text-neutral-400">(248)</span>
                            </div>
                        </div>
                        <div class="pt-4 mt-3 border-t border-neutral-100 flex items-center justify-between">
                            <div>
                                <div class="text-[11px] text-neutral-400 line-through">Rp 55.000</div>
                                <div class="text-base font-black text-[#111111]">Rp 45.000</div>
                            </div>
                            <button type="button" onclick="event.stopPropagation(); GasproStore.addToCart({ id: 1, name: 'Gaspro Super Coolant 1L Red Formula', price: 45000, qty: 1, size: '1 Liter', category: 'Radiator Coolant', image_icon: 'fa-bottle-droplet' })" class="px-4 py-2 rounded-lg bg-[#C8102E] hover:bg-[#9B0B22] text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                                <i class="fa-solid fa-cart-shopping"></i>
                                <span>Beli</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Item 2: Super Coolant 5L Galon -->
                <div onclick="window.location='{{ route('products.show', 'super-coolant-5l') }}'" class="bg-white rounded-xl border border-neutral-200 hover:border-[#C8102E] hover:shadow-xl transition flex flex-col justify-between overflow-hidden group cursor-pointer">
                    <div class="relative bg-neutral-50 p-6 flex items-center justify-center aspect-square">
                        <span class="absolute top-3 left-3 bg-neutral-800 text-white text-[10px] font-bold px-2 py-0.5 rounded">EKONOMIS 5L</span>
                        <button type="button" onclick="event.stopPropagation(); GasproStore.addToWishlist({ id: 2, name: 'Gaspro Super Coolant 5L Galon', price: 195000, category: 'Radiator Coolant', slug: 'super-coolant-5l', image_icon: 'fa-box-archive' })" title="Simpan ke Favorit" class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white text-neutral-400 hover:text-[#C8102E] flex items-center justify-center shadow-sm transition">
                            <i class="fa-regular fa-heart"></i>
                        </button>
                        <div class="text-neutral-700 text-5xl group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-box-archive"></i>
                        </div>
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-[11px] font-bold text-neutral-400 uppercase">Radiator Coolant</span>
                            <h3 class="font-bold text-neutral-900 text-sm mt-1 group-hover:text-[#C8102E] transition">
                                Gaspro Super Coolant 5L Galon
                            </h3>
                            <div class="flex items-center gap-1.5 mt-1.5 text-xs text-amber-500">
                                <i class="fa-solid fa-star text-[11px]"></i>
                                <span class="font-bold text-neutral-800">5.0</span>
                                <span class="text-neutral-400">(64)</span>
                            </div>
                        </div>
                        <div class="pt-4 mt-3 border-t border-neutral-100 flex items-center justify-between">
                            <div>
                                <div class="text-[11px] text-neutral-400 line-through">Rp 225.000</div>
                                <div class="text-base font-black text-[#111111]">Rp 195.000</div>
                            </div>
                            <button type="button" onclick="event.stopPropagation(); GasproStore.addToCart({ id: 2, name: 'Gaspro Super Coolant 5L Galon', price: 195000, qty: 1, size: '5 Liter Galon', category: 'Radiator Coolant', image_icon: 'fa-box-archive' })" class="px-4 py-2 rounded-lg bg-[#C8102E] hover:bg-[#9B0B22] text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                                <i class="fa-solid fa-cart-shopping"></i>
                                <span>Beli</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Item 3: Engine Degreaser Pro -->
                <div onclick="window.location='{{ route('products.show', 'engine-degreaser') }}'" class="bg-white rounded-xl border border-neutral-200 hover:border-[#C8102E] hover:shadow-xl transition flex flex-col justify-between overflow-hidden group cursor-pointer">
                    <div class="relative bg-neutral-50 p-6 flex items-center justify-center aspect-square">
                        <span class="absolute top-3 left-3 bg-neutral-800 text-white text-[10px] font-bold px-2 py-0.5 rounded">HEAVY DUTY</span>
                        <button type="button" onclick="event.stopPropagation(); GasproStore.addToWishlist({ id: 3, name: 'Gaspro Engine Degreaser Pro 1L', price: 65000, category: 'Engine Cleaner', slug: 'engine-degreaser', image_icon: 'fa-spray-can' })" title="Simpan ke Favorit" class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white text-neutral-400 hover:text-[#C8102E] flex items-center justify-center shadow-sm transition">
                            <i class="fa-regular fa-heart"></i>
                        </button>
                        <div class="text-neutral-700 text-5xl group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-spray-can"></i>
                        </div>
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-[11px] font-bold text-neutral-400 uppercase">Engine Cleaner</span>
                            <h3 class="font-bold text-neutral-900 text-sm mt-1 group-hover:text-[#C8102E] transition">
                                Gaspro Engine Degreaser Pro 1L
                            </h3>
                            <div class="flex items-center gap-1.5 mt-1.5 text-xs text-amber-500">
                                <i class="fa-solid fa-star text-[11px]"></i>
                                <span class="font-bold text-neutral-800">4.8</span>
                                <span class="text-neutral-400">(112)</span>
                            </div>
                        </div>
                        <div class="pt-4 mt-3 border-t border-neutral-100 flex items-center justify-between">
                            <div>
                                <div class="text-[11px] text-neutral-400 line-through">Rp 75.000</div>
                                <div class="text-base font-black text-[#111111]">Rp 65.000</div>
                            </div>
                            <button type="button" onclick="event.stopPropagation(); GasproStore.addToCart({ id: 3, name: 'Gaspro Engine Degreaser Pro 1L', price: 65000, qty: 1, size: '1 Liter', category: 'Engine Cleaner', image_icon: 'fa-spray-can' })" class="px-4 py-2 rounded-lg bg-[#C8102E] hover:bg-[#9B0B22] text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                                <i class="fa-solid fa-cart-shopping"></i>
                                <span>Beli</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Item 4: Wash & Wax Shampoo -->
                <div onclick="window.location='{{ route('products.show', 'car-shampoo') }}'" class="bg-white rounded-xl border border-neutral-200 hover:border-[#C8102E] hover:shadow-xl transition flex flex-col justify-between overflow-hidden group cursor-pointer">
                    <div class="relative bg-neutral-50 p-6 flex items-center justify-center aspect-square">
                        <span class="absolute top-3 left-3 bg-emerald-600 text-white text-[10px] font-bold px-2 py-0.5 rounded">pH NETRAL</span>
                        <button type="button" onclick="event.stopPropagation(); GasproStore.addToWishlist({ id: 4, name: 'Gaspro Wash & Wax Shampoo 1L', price: 38000, category: 'Car Care', slug: 'car-shampoo', image_icon: 'fa-pump-soap' })" title="Simpan ke Favorit" class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white text-neutral-400 hover:text-[#C8102E] flex items-center justify-center shadow-sm transition">
                            <i class="fa-regular fa-heart"></i>
                        </button>
                        <div class="text-neutral-700 text-5xl group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-pump-soap"></i>
                        </div>
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-[11px] font-bold text-neutral-400 uppercase">Car Care</span>
                            <h3 class="font-bold text-neutral-900 text-sm mt-1 group-hover:text-[#C8102E] transition">
                                Gaspro Wash & Wax Shampoo 1L
                            </h3>
                            <div class="flex items-center gap-1.5 mt-1.5 text-xs text-amber-500">
                                <i class="fa-solid fa-star text-[11px]"></i>
                                <span class="font-bold text-neutral-800">5.0</span>
                                <span class="text-neutral-400">(89)</span>
                            </div>
                        </div>
                        <div class="pt-4 mt-3 border-t border-neutral-100 flex items-center justify-between">
                            <div>
                                <div class="text-[11px] text-neutral-400 line-through">Rp 45.000</div>
                                <div class="text-base font-black text-[#111111]">Rp 38.000</div>
                            </div>
                            <button type="button" onclick="event.stopPropagation(); GasproStore.addToCart({ id: 4, name: 'Gaspro Wash & Wax Shampoo 1L', price: 38000, qty: 1, size: '1 Liter', category: 'Car Care', image_icon: 'fa-pump-soap' })" class="px-4 py-2 rounded-lg bg-[#C8102E] hover:bg-[#9B0B22] text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                                <i class="fa-solid fa-cart-shopping"></i>
                                <span>Beli</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Item 5: Nano Ceramic Quick Coat -->
                <div onclick="window.location='{{ route('products.show', 'nano-ceramic') }}'" class="bg-white rounded-xl border border-neutral-200 hover:border-[#C8102E] hover:shadow-xl transition flex flex-col justify-between overflow-hidden group cursor-pointer">
                    <div class="relative bg-neutral-50 p-6 flex items-center justify-center aspect-square">
                        <span class="absolute top-3 left-3 bg-[#C8102E] text-white text-[10px] font-bold px-2 py-0.5 rounded">SHINE & SHIELD</span>
                        <button type="button" onclick="event.stopPropagation(); GasproStore.addToWishlist({ id: 5, name: 'Gaspro Nano Ceramic Quick Coat 250ml', price: 89000, category: 'Paint Protection', slug: 'nano-ceramic', image_icon: 'fa-wand-magic-sparkles' })" title="Simpan ke Favorit" class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white text-neutral-400 hover:text-[#C8102E] flex items-center justify-center shadow-sm transition">
                            <i class="fa-regular fa-heart"></i>
                        </button>
                        <div class="text-neutral-700 text-5xl group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-wand-magic-sparkles"></i>
                        </div>
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-[11px] font-bold text-neutral-400 uppercase">Paint Protection</span>
                            <h3 class="font-bold text-neutral-900 text-sm mt-1 group-hover:text-[#C8102E] transition">
                                Gaspro Nano Ceramic Quick Coat 250ml
                            </h3>
                            <div class="flex items-center gap-1.5 mt-1.5 text-xs text-amber-500">
                                <i class="fa-solid fa-star text-[11px]"></i>
                                <span class="font-bold text-neutral-800">4.9</span>
                                <span class="text-neutral-400">(154)</span>
                            </div>
                        </div>
                        <div class="pt-4 mt-3 border-t border-neutral-100 flex items-center justify-between">
                            <div>
                                <div class="text-[11px] text-neutral-400 line-through">Rp 110.000</div>
                                <div class="text-base font-black text-[#111111]">Rp 89.000</div>
                            </div>
                            <button type="button" onclick="event.stopPropagation(); GasproStore.addToCart({ id: 5, name: 'Gaspro Nano Ceramic Quick Coat 250ml', price: 89000, qty: 1, size: '250ml', category: 'Paint Protection', image_icon: 'fa-wand-magic-sparkles' })" class="px-4 py-2 rounded-lg bg-[#C8102E] hover:bg-[#9B0B22] text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                                <i class="fa-solid fa-cart-shopping"></i>
                                <span>Beli</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Item 6: Radiator Flush -->
                <div onclick="window.location='{{ route('products.show', 'radiator-flush') }}'" class="bg-white rounded-xl border border-neutral-200 hover:border-[#C8102E] hover:shadow-xl transition flex flex-col justify-between overflow-hidden group cursor-pointer">
                    <div class="relative bg-neutral-50 p-6 flex items-center justify-center aspect-square">
                        <span class="absolute top-3 left-3 bg-neutral-800 text-white text-[10px] font-bold px-2 py-0.5 rounded">FAST ACTING</span>
                        <button type="button" onclick="event.stopPropagation(); GasproStore.addToWishlist({ id: 6, name: 'Gaspro Radiator Flush Pro 300ml', price: 32000, category: 'Cooling Maintenance', slug: 'radiator-flush', image_icon: 'fa-filter' })" title="Simpan ke Favorit" class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white text-neutral-400 hover:text-[#C8102E] flex items-center justify-center shadow-sm transition">
                            <i class="fa-regular fa-heart"></i>
                        </button>
                        <div class="text-neutral-700 text-5xl group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-filter"></i>
                        </div>
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-[11px] font-bold text-neutral-400 uppercase">Cooling Maintenance</span>
                            <h3 class="font-bold text-neutral-900 text-sm mt-1 group-hover:text-[#C8102E] transition">
                                Gaspro Radiator Flush Pro 300ml
                            </h3>
                            <div class="flex items-center gap-1.5 mt-1.5 text-xs text-amber-500">
                                <i class="fa-solid fa-star text-[11px]"></i>
                                <span class="font-bold text-neutral-800">4.8</span>
                                <span class="text-neutral-400">(41)</span>
                            </div>
                        </div>
                        <div class="pt-4 mt-3 border-t border-neutral-100 flex items-center justify-between">
                            <div>
                                <div class="text-[11px] text-neutral-400 line-through">Rp 40.000</div>
                                <div class="text-base font-black text-[#111111]">Rp 32.000</div>
                            </div>
                            <button type="button" onclick="event.stopPropagation(); GasproStore.addToCart({ id: 6, name: 'Gaspro Radiator Flush Pro 300ml', price: 32000, qty: 1, size: '300ml', category: 'Cooling Maintenance', image_icon: 'fa-filter' })" class="px-4 py-2 rounded-lg bg-[#C8102E] hover:bg-[#9B0B22] text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                                <i class="fa-solid fa-cart-shopping"></i>
                                <span>Beli</span>
                            </button>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>

</div>
@endsection
