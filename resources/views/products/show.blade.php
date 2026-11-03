<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gaspro Care Formula Super Coolant 1L - Detail Produk Otomotif</title>

    <!-- Google Fonts: Montserrat & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Montserrat:wght@600;700;800;900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        gaspro: {
                            red: '#C8102E',       // Racing Red Gaspro
                            redDark: '#A00D25',
                            redLight: '#E31B3B',
                            black: '#111111',     // Charcoal Black Utama
                            dark: '#181818',      // Background Card
                            surface: '#222222',   // Secondary Card / Border
                            border: '#2E2E33',
                            muted: '#8E8E93',
                        }
                    },
                    fontFamily: {
                        heading: ['Montserrat', 'sans-serif'],
                        body: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js untuk interaktivitas UI -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, h5, h6, .font-heading { font-family: 'Montserrat', sans-serif; }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #111111; }
        ::-webkit-scrollbar-thumb { background: #C8102E; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #A00D25; }
    </style>
</head>
<body class="bg-gaspro-black text-gray-100 antialiased selection:bg-gaspro-red selection:text-white">

    <!-- ================================================================= -->
    <!-- 1. TOP ANNOUNCEMENT BAR                                           -->
    <!-- ================================================================= -->
    <header class="border-b border-gaspro-border bg-[#0D0D0D] text-xs text-gray-400">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-col md:flex-row justify-between items-center gap-2 text-[11px]">
            <div class="flex items-center space-x-2">
                <span class="inline-block px-1.5 py-0.5 rounded text-[10px] font-bold bg-gaspro-red text-white uppercase tracking-wider">
                    Official
                </span>
                <span>Gaspro Automotive Care • PT. Gaspro Indonesia Sejahtera</span>
            </div>
            <div class="hidden md:flex items-center space-x-4">
                <a href="#" class="hover:text-white transition">Konsultasi Teknis</a>
                <span class="text-gaspro-border">|</span>
                <a href="#" class="hover:text-white transition">Garansi 100% Original</a>
                <span class="text-gaspro-border">|</span>
                <span class="text-gaspro-red font-semibold">📞 (021) 5555-0123</span>
            </div>
        </div>
    </header>

    <!-- ================================================================= -->
    <!-- 2. NAVIGATION BAR (BADGE SET TO 0 BY DEFAULT)                     -->
    <!-- ================================================================= -->
    <nav x-data="{ mobileOpen: false, searchOpen: false }" class="sticky top-0 z-50 bg-gaspro-black/95 backdrop-blur-md border-b border-gaspro-border">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20 gap-4">
                
                <!-- Logo Gaspro -->
                <a href="{{ url('/') }}" class="flex items-center space-x-3 shrink-0 group">
                    <div class="w-10 h-10 bg-gaspro-red rounded-xl flex items-center justify-center shadow-lg shadow-gaspro-red/25 group-hover:scale-105 transition-transform">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-baseline space-x-0.5">
                            <span class="font-heading font-extrabold text-2xl tracking-tight text-[#F4F4F5]">Gas</span>
                            <span class="font-heading font-extrabold text-2xl tracking-tight text-gaspro-red">pro</span>
                        </div>
                        <p class="text-[9px] uppercase tracking-[0.2em] text-[#A1A1AA] font-semibold -mt-1">AUTOMOTIVE CARE</p>
                    </div>
                </a>

                <!-- Search Bar with Category Dropdown -->
                <div class="hidden md:flex flex-1 max-w-2xl mx-4">
                    <div class="relative w-full flex rounded-lg overflow-hidden border border-gaspro-border focus-within:border-gaspro-red bg-[#151517] transition-colors">
                        <select class="bg-[#1D1D20] text-xs font-medium text-gray-300 px-3.5 py-2.5 border-r border-gaspro-border focus:outline-none cursor-pointer hover:text-white">
                            <option>Semua Kategori</option>
                            <option selected>Cooling System</option>
                            <option>Engine Care</option>
                            <option>Polishes & Cleaners</option>
                            <option>Additives</option>
                        </select>
                        <input type="text" placeholder="Cari coolant, polish, engine cleaner…"
                               class="w-full bg-transparent px-4 py-2.5 text-sm text-[#F4F4F5] placeholder-gray-500 focus:outline-none">
                        <button class="bg-[#050505] hover:bg-gaspro-red text-white px-5 flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Right Actions: Wishlist & Cart (Badge Default: 0) -->
                <div class="flex items-center space-x-2 sm:space-x-3">
                    
                    <!-- Guest Profile -->
                    <a href="#" class="hidden sm:flex items-center space-x-2 px-3 py-2 rounded-lg bg-[#151517] border border-gaspro-border hover:border-gaspro-red/50 text-gray-300 hover:text-white transition">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <span class="text-xs font-semibold">Guest</span>
                    </a>

                    <!-- Wishlist (Favorit / Love) -> BADGE DEFAULT 0 -->
                    <a href="#" class="relative p-2.5 rounded-lg bg-[#151517] border border-gaspro-border text-gray-300 hover:text-gaspro-red hover:border-gaspro-red/50 transition" title="Wishlist">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                        <span class="absolute -top-1 -right-1 w-4 h-4 bg-gaspro-red text-white text-[9px] font-bold rounded-full flex items-center justify-center">
                            0
                        </span>
                    </a>

                    <!-- Keranjang Belanja (Cart) -> BADGE DEFAULT 0 -->
                    <a href="{{ url('/cart') }}" class="relative p-2.5 rounded-lg bg-[#151517] border border-gaspro-border text-gray-300 hover:text-gaspro-red hover:border-gaspro-red/50 transition" title="Keranjang Belanja">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        <span class="absolute -top-1 -right-1 w-4 h-4 bg-gaspro-red text-white text-[9px] font-bold rounded-full flex items-center justify-center">
                            0
                        </span>
                    </a>

                    <!-- Mobile Menu Button -->
                    <button @click="mobileOpen = !mobileOpen" class="md:hidden p-2 text-gray-400 hover:text-white transition">
                        <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        <svg x-show="mobileOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Secondary Categories Subnav -->
        <div class="hidden md:block border-t border-gaspro-border/70 bg-[#0F0F10]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between text-xs font-semibold">
                <div class="flex items-center space-x-1 py-1">
                    <a href="{{ url('/') }}" class="px-4 py-2.5 text-gray-400 hover:text-white transition">Home</a>
                    <a href="{{ url('/') }}" class="px-4 py-2.5 text-gray-400 hover:text-white transition">Products</a>
                    <a href="{{ url('/produk/super-coolant') }}" class="px-4 py-2.5 text-white border-b-2 border-gaspro-red transition flex items-center space-x-1">
                        <span>⚡ Super Coolant</span>
                    </a>
                    <a href="#guide" class="px-4 py-2.5 text-gray-400 hover:text-white transition">Product Knowledge</a>
                    <a href="#" class="px-4 py-2.5 text-gray-400 hover:text-white transition">B2B / Private Label</a>
                    <a href="#" class="px-4 py-2.5 text-gray-400 hover:text-white transition">About Us</a>
                </div>
                <a href="#" class="text-xs font-medium text-gray-400 hover:text-white transition">Admin ↗</a>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div x-show="mobileOpen" x-cloak class="md:hidden bg-[#151517] border-t border-gaspro-border px-4 py-3 space-y-2 text-sm">
            <a href="{{ url('/') }}" class="block px-3 py-2 rounded-lg text-white hover:bg-gaspro-surface">Home</a>
            <a href="{{ url('/') }}" class="block px-3 py-2 rounded-lg text-gray-300 hover:bg-gaspro-surface">Products</a>
            <a href="{{ url('/produk/super-coolant') }}" class="block px-3 py-2 rounded-lg text-gaspro-red font-semibold hover:bg-gaspro-surface">Detail Super Coolant</a>
            <a href="{{ url('/cart') }}" class="block px-3 py-2 rounded-lg text-gray-300 hover:bg-gaspro-surface">Keranjang Belanja (0)</a>
        </div>
    </nav>

    <!-- ================================================================= -->
    <!-- 3. BREADCRUMB                                                     -->
    <!-- ================================================================= -->
    <div class="border-b border-gaspro-border bg-[#0C0C0D]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5">
            <nav class="flex items-center space-x-2 text-xs text-gray-400">
                <a href="{{ url('/') }}" class="hover:text-white transition">Home</a>
                <span class="text-gaspro-border">•</span>
                <a href="{{ url('/') }}" class="hover:text-white transition">Products</a>
                <span class="text-gaspro-border">•</span>
                <span class="text-gray-400">Cooling System</span>
                <span class="text-gaspro-border">•</span>
                <span class="text-[#F4F4F5] font-semibold truncate">Gaspro Care Formula Super Coolant 1L</span>
            </nav>
        </div>
    </div>

    <!-- ================================================================= -->
    <!-- 4. PRODUCT DETAIL HERO SECTION                                    -->
    <!-- ================================================================= -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start" x-data="{ 
            currentImage: 0,
            qty: 1,
            unitPrice: 45000,
            images: [
                { title: 'Tampak Depan (Kemasan 1 Liter)', label: 'Front View' },
                { title: 'Tampak Belakang & Label Spesifikasi', label: 'Back Specs' },
                { title: 'Segel Keaslian Tutup Botol Gaspro', label: 'Bottle Cap' },
                { title: 'Warna Cairan (Fluorescent Green)', label: 'Fluid Color' }
            ]
        }">
            
            <!-- Gallery (5 Cols) -->
            <div class="lg:col-span-5 flex flex-col gap-4">
                <div class="relative aspect-square w-full rounded-2xl bg-[#151517] border border-gaspro-border overflow-hidden flex items-center justify-center p-8 group shadow-2xl">
                    <div class="absolute top-4 left-4 flex flex-col gap-2 z-10">
                        <span class="px-2.5 py-1 rounded bg-gaspro-red text-white text-[10px] font-black uppercase tracking-wider shadow-md shadow-gaspro-red/30">
                            100% ORIGINAL
                        </span>
                        <span class="px-2.5 py-1 rounded bg-gaspro-surface text-gray-300 border border-gaspro-border text-[10px] font-bold uppercase tracking-wider">
                            READY TO USE
                        </span>
                    </div>

                    <button class="absolute top-4 right-4 p-2.5 rounded-xl bg-gaspro-surface border border-gaspro-border text-gray-400 hover:text-gaspro-red hover:border-gaspro-red/50 transition z-10" title="Simpan ke Wishlist">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </button>

                    <div class="absolute inset-0 bg-gradient-to-tr from-gaspro-red/10 via-transparent to-transparent opacity-60"></div>

                    <!-- Botol Visual Gaspro -->
                    <div class="relative w-48 h-72 flex flex-col items-center justify-center group-hover:scale-105 transition-transform duration-300 select-none">
                        <div class="w-16 h-8 bg-gaspro-red rounded-t-lg border-2 border-gaspro-redDark shadow-inner relative flex items-center justify-center">
                            <div class="w-12 h-1 bg-[#F58B99] rounded-full opacity-60"></div>
                            <div class="absolute -bottom-1 w-20 h-2 bg-gaspro-redDark rounded-full"></div>
                        </div>
                        <div class="w-14 h-6 bg-[#1D1D20] border-x-2 border-gaspro-border"></div>
                        <div class="w-44 h-56 bg-gradient-to-b from-[#1E1E22] via-[#151517] to-[#0E0E10] border-2 border-gaspro-border rounded-2xl relative overflow-hidden flex flex-col items-center justify-between p-3 shadow-2xl">
                            <div class="absolute left-2 top-4 bottom-4 w-1.5 bg-[#222226] rounded-full overflow-hidden flex flex-col justify-end">
                                <div class="w-full h-4/5 bg-gradient-to-t from-emerald-500 to-green-400 opacity-90 animate-pulse"></div>
                            </div>
                            <div class="w-36 mt-4 bg-gradient-to-b from-[#18181B] to-[#111113] border border-gaspro-border rounded-xl p-3 flex flex-col items-center text-center shadow-lg">
                                <div class="flex items-center space-x-1">
                                    <span class="font-heading font-black text-xs text-white">GAS</span>
                                    <span class="font-heading font-black text-xs text-gaspro-red">PRO</span>
                                </div>
                                <span class="text-[7px] font-bold text-gray-400 tracking-widest uppercase mt-0.5">CARE FORMULA</span>
                                <div class="my-2 py-1 px-2 w-full bg-gaspro-red rounded text-white font-heading font-black text-[11px] tracking-wider uppercase shadow">
                                    SUPER COOLANT
                                </div>
                                <p class="text-[7px] text-gray-300 leading-tight">High Boiling Point 128°C<br>Anti-Rust & OAT Technology</p>
                                <span class="text-[8px] font-mono font-bold text-emerald-400 mt-1.5">NETTO: 1000 ML</span>
                            </div>
                            <div class="w-full flex justify-between items-center text-[7px] font-mono text-gray-500 px-2">
                                <span>JIS K2234</span>
                                <span class="text-gaspro-red font-bold">ALL RADIATOR</span>
                            </div>
                        </div>
                    </div>

                    <div class="absolute bottom-3 left-0 right-0 text-center">
                        <span class="text-[11px] text-gray-500" x-text="images[currentImage].title"></span>
                    </div>
                </div>

                <!-- Thumbnails -->
                <div class="grid grid-cols-4 gap-3">
                    <template x-for="(img, idx) in images" :key="idx">
                        <button @click="currentImage = idx"
                                :class="currentImage === idx ? 'border-gaspro-red ring-1 ring-gaspro-red' : 'border-gaspro-border hover:border-gray-500'"
                                class="aspect-square rounded-xl bg-[#151517] border p-2 flex flex-col items-center justify-center transition group">
                            <span class="text-xl group-hover:scale-110 transition">🧪</span>
                            <span class="text-[9px] font-bold text-gray-400 mt-1 uppercase text-center line-clamp-1" x-text="img.label"></span>
                        </button>
                    </template>
                </div>
            </div>

            <!-- Detail & Form (7 Cols) -->
            <div class="lg:col-span-7 flex flex-col">
                <div class="flex items-center space-x-3 mb-2">
                    <span class="text-gaspro-red text-xs font-bold uppercase tracking-wider">
                        Cooling System & Radiator
                    </span>
                    <span class="text-gaspro-border">•</span>
                    <span class="text-gray-400 text-xs">SKU: GSP-CLN-01L</span>
                </div>

                <h1 class="font-heading text-2xl sm:text-3xl font-black text-white leading-tight">
                    Gaspro Care Formula Super Coolant 1L (Radiator Protection)
                </h1>

                <!-- Rating & Stock Badge -->
                <div class="flex flex-wrap items-center gap-3 mt-3.5 pb-5 border-b border-gaspro-border text-xs">
                    <div class="flex items-center space-x-1 text-yellow-400">
                        <div class="flex">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        </div>
                        <span class="font-bold text-white ml-1">5.0</span>
                    </div>
                    <span class="text-gray-500">|</span>
                    <span class="text-gray-400">148 Ulasan Terverifikasi</span>
                    <span class="text-gray-500">|</span>
                    <span class="text-gray-400">1.840+ Terjual</span>
                    <span class="text-gray-500">|</span>
                    <span class="inline-flex items-center space-x-1.5 px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-400 font-semibold border border-emerald-500/20">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-ping"></span>
                        <span>Stok Tersedia (85 unit)</span>
                    </span>
                </div>

                <!-- Price Box -->
                <div class="mt-5 p-5 rounded-2xl bg-[#151517] border border-gaspro-border flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <span class="text-xs text-gray-400 block mb-1">Harga Spesial Promo:</span>
                        <div class="flex items-baseline space-x-3">
                            <span class="font-heading font-black text-3xl sm:text-4xl text-[#F4F4F5]">Rp 45.000</span>
                            <span class="text-gray-500 text-sm line-through">Rp 65.000</span>
                            <span class="px-2 py-0.5 rounded bg-gaspro-red/20 text-gaspro-red text-xs font-bold border border-gaspro-red/30">
                                Diskon 31%
                            </span>
                        </div>
                    </div>
                    <div class="text-left sm:text-right border-t sm:border-t-0 sm:border-l border-gaspro-border sm:pl-5 pt-3 sm:pt-0">
                        <span class="text-[11px] text-gray-400 block">Jaminan Perlindungan:</span>
                        <span class="text-xs font-bold text-white flex items-center sm:justify-end space-x-1 mt-0.5">
                            <span class="text-gaspro-red">🛡️</span>
                            <span>Garansi Resmi Gaspro</span>
                        </span>
                    </div>
                </div>

                <!-- Spec Mini Cards -->
                <div class="grid grid-cols-3 gap-2.5 my-5 text-center">
                    <div class="p-2.5 rounded-xl bg-[#18181B] border border-gaspro-border">
                        <span class="text-xs block text-gray-400">Titik Didih</span>
                        <span class="font-heading font-bold text-sm text-white">128°C</span>
                    </div>
                    <div class="p-2.5 rounded-xl bg-[#18181B] border border-gaspro-border">
                        <span class="text-xs block text-gray-400">Volume</span>
                        <span class="font-heading font-bold text-sm text-white">1.000 ml</span>
                    </div>
                    <div class="p-2.5 rounded-xl bg-[#18181B] border border-gaspro-border">
                        <span class="text-xs block text-gray-400">Formula</span>
                        <span class="font-heading font-bold text-sm text-white">OAT Technology</span>
                    </div>
                </div>

                <!-- Quantity & Actions -->
                <div class="pt-5 border-t border-gaspro-border space-y-4">
                    <div class="flex items-center space-x-4">
                        <span class="text-xs font-bold text-gray-300 uppercase tracking-wider">Jumlah:</span>
                        <div class="flex items-center border border-gaspro-border rounded-xl overflow-hidden bg-[#18181B]">
                            <button @click="qty = Math.max(1, qty - 1)" class="px-3.5 py-2 text-gray-300 hover:bg-gaspro-surface hover:text-white transition font-bold text-base">
                                -
                            </button>
                            <input type="number" x-model.number="qty" min="1" max="85"
                                   class="w-14 bg-transparent text-center text-sm font-bold text-white focus:outline-none [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                            <button @click="qty = Math.min(85, qty + 1)" class="px-3.5 py-2 text-gray-300 hover:bg-gaspro-surface hover:text-white transition font-bold text-base">
                                +
                            </button>
                        </div>
                        <span class="text-xs text-gray-400">
                            Subtotal: <strong class="text-white font-mono" x-text="'Rp ' + (qty * unitPrice).toLocaleString('id-ID')">Rp 45.000</strong>
                        </span>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 pt-2">
                        <!-- Tambah ke Keranjang -->
                        <a href="{{ url('/cart') }}"
                           class="flex-1 py-3.5 px-6 rounded-xl bg-[#1D1D20] hover:bg-[#26262B] text-white border border-gaspro-border hover:border-gaspro-red/60 font-heading font-bold text-xs uppercase tracking-wider transition flex items-center justify-center space-x-2">
                            <svg class="w-5 h-5 text-gaspro-red" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                            <span>Tambah ke Keranjang</span>
                        </a>

                        <!-- Beli Sekarang -->
                        <a href="{{ url('/cart') }}"
                           class="flex-1 py-3.5 px-6 rounded-xl bg-gaspro-red hover:bg-gaspro-redDark text-white font-heading font-bold text-xs uppercase tracking-wider transition shadow-lg shadow-gaspro-red/30 flex items-center justify-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            <span>Beli Sekarang</span>
                        </a>
                    </div>

                    <div class="flex items-center space-x-3 text-xs text-gray-400 pt-2">
                        <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Gratis packing bubble wrap tebal berlapis anti-pecah untuk pengiriman cairan antar kota.</span>
                    </div>
                </div>

            </div>

        </div>

        <!-- ============================================================= -->
        <!-- 5. TABS: SPESIFIKASI & PANDUAN PENGGUNAAN                     -->
        <!-- ============================================================= -->
        <div id="guide" class="mt-16 pt-10 border-t border-gaspro-border" x-data="{ activeTab: 'specs' }">
            <div class="flex border-b border-gaspro-border space-x-2 overflow-x-auto">
                <button @click="activeTab = 'specs'"
                        :class="activeTab === 'specs' ? 'border-gaspro-red text-white font-bold bg-[#151517]' : 'border-transparent text-gray-400 hover:text-white'"
                        class="py-3 px-6 text-xs sm:text-sm uppercase tracking-wider border-b-2 rounded-t-xl transition whitespace-nowrap">
                    Spesifikasi Teknis
                </button>
                <button @click="activeTab = 'guide'"
                        :class="activeTab === 'guide' ? 'border-gaspro-red text-white font-bold bg-[#151517]' : 'border-transparent text-gray-400 hover:text-white'"
                        class="py-3 px-6 text-xs sm:text-sm uppercase tracking-wider border-b-2 rounded-t-xl transition whitespace-nowrap">
                    Product Knowledge & Panduan Penggunaan
                </button>
                <button @click="activeTab = 'faq'"
                        :class="activeTab === 'faq' ? 'border-gaspro-red text-white font-bold bg-[#151517]' : 'border-transparent text-gray-400 hover:text-white'"
                        class="py-3 px-6 text-xs sm:text-sm uppercase tracking-wider border-b-2 rounded-t-xl transition whitespace-nowrap">
                    Tanya Jawab (FAQ)
                </button>
            </div>

            <!-- Tab 1: Tabel Spesifikasi Teknis -->
            <div x-show="activeTab === 'specs'" class="py-8">
                <div class="rounded-2xl bg-[#151517] border border-gaspro-border overflow-hidden">
                    <div class="p-6 border-b border-gaspro-border bg-[#18181B]">
                        <h3 class="font-heading font-bold text-base text-white uppercase tracking-tight">
                            Tabel Spesifikasi Teknis (Technical Data Sheet)
                        </h3>
                        <p class="text-xs text-gray-400 mt-1">Standar mutu cairan pendingin mesin Gaspro Automotive Care</p>
                    </div>

                    <div class="divide-y divide-gaspro-border text-xs sm:text-sm">
                        <div class="grid grid-cols-1 sm:grid-cols-3 p-4 hover:bg-[#1C1C20] transition">
                            <span class="text-gray-400 font-semibold">Nama Produk Resmi</span>
                            <span class="sm:col-span-2 text-white font-bold">Gaspro Care Formula Super Coolant</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 p-4 hover:bg-[#1C1C20] transition">
                            <span class="text-gray-400 font-semibold">Isi Bersih (Volume)</span>
                            <span class="sm:col-span-2 text-white">1.000 mL (1 Liter)</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 p-4 hover:bg-[#1C1C20] transition">
                            <span class="text-gray-400 font-semibold">Warna Cairan</span>
                            <span class="sm:col-span-2 text-emerald-400 font-semibold">Fluorescent Green (Hijau Terang Deteksi Cepat)</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 p-4 hover:bg-[#1C1C20] transition">
                            <span class="text-gray-400 font-semibold">Titik Didih (Boiling Point)</span>
                            <span class="sm:col-span-2 text-white font-bold">128°C (Tekanan Tutup Radiator 1.1 Bar)</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 p-4 hover:bg-[#1C1C20] transition">
                            <span class="text-gray-400 font-semibold">Tipe Formulasi</span>
                            <span class="sm:col-span-2 text-white">Organic Acid Technology (OAT) Bebas Silikat, Nitrit & Borat</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 p-4 hover:bg-[#1C1C20] transition">
                            <span class="text-gray-400 font-semibold">Kompatibilitas Material</span>
                            <span class="sm:col-span-2 text-white">Aman untuk Blok Aluminium, Tembaga, Kuningan, dan Selang Karet EPDM</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 p-4 hover:bg-[#1C1C20] transition">
                            <span class="text-gray-400 font-semibold">Sertifikasi Kualitas</span>
                            <span class="sm:col-span-2 text-white">Memenuhi Standar Industri JIS K2234 (Jepang) & ASTM D3306</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 p-4 hover:bg-[#1C1C20] transition">
                            <span class="text-gray-400 font-semibold">Interval Pergantian</span>
                            <span class="sm:col-span-2 text-white">Setiap 40.000 KM atau 2 Tahun Pemakaian Normal</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab 2: Panduan Penggunaan -->
            <div x-show="activeTab === 'guide'" class="py-8" x-cloak>
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="p-6 rounded-2xl bg-[#151517] border border-gaspro-border">
                        <div class="w-10 h-10 rounded-xl bg-gaspro-red/20 text-gaspro-red font-bold flex items-center justify-center mb-4">
                            1
                        </div>
                        <h4 class="font-heading font-bold text-white text-sm mb-2">Pastikan Mesin Dingin</h4>
                        <p class="text-xs text-gray-400 leading-relaxed">
                            Jangan pernah membuka tutup radiator saat mesin masih dalam suhu kerja panas guna menghindari semburan uap air bertekanan tinggi.
                        </p>
                    </div>

                    <div class="p-6 rounded-2xl bg-[#151517] border border-gaspro-border">
                        <div class="w-10 h-10 rounded-xl bg-gaspro-red/20 text-gaspro-red font-bold flex items-center justify-center mb-4">
                            2
                        </div>
                        <h4 class="font-heading font-bold text-white text-sm mb-2">Kuras Cairan Lama</h4>
                        <p class="text-xs text-gray-400 leading-relaxed">
                            Buka keran pembuangan di bagian bawah radiator. Kuras cairan pendingin lama hingga tuntas, lalu bilas radiator bila terdapat endapan kerak.
                        </p>
                    </div>

                    <div class="p-6 rounded-2xl bg-[#151517] border border-gaspro-border">
                        <div class="w-10 h-10 rounded-xl bg-gaspro-red/20 text-gaspro-red font-bold flex items-center justify-center mb-4">
                            3
                        </div>
                        <h4 class="font-heading font-bold text-white text-sm mb-2">Isi Langsung (Premixed)</h4>
                        <p class="text-xs text-gray-400 leading-relaxed">
                            Tutup keran pembuangan. Tuangkan Gaspro Super Coolant murni tanpa dicampur air ke radiator dan tabung cadangan (reservoir) sampai batas MAX.
                        </p>
                    </div>
                </div>

                <div class="mt-6 p-6 rounded-2xl bg-[#18181B] border border-gaspro-red/30 flex items-start space-x-4">
                    <span class="text-2xl">💡</span>
                    <div>
                        <h5 class="font-heading font-bold text-white text-xs uppercase tracking-wider mb-1">
                            Langkah Penting: Bleeding Udara Radiator
                        </h5>
                        <p class="text-xs text-gray-400 leading-relaxed">
                            Nyalakan mesin selama 5-10 menit dalam kondisi tutup radiator terbuka agar gelembung udara dalam blok mesin keluar. Tambahkan coolant bila level cairan turun, lalu pasang kembali tutup radiator hingga rapat.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Tab 3: FAQ -->
            <div x-show="activeTab === 'faq'" class="py-8 space-y-4" x-cloak>
                <div class="p-5 rounded-2xl bg-[#151517] border border-gaspro-border">
                    <h4 class="font-heading font-bold text-sm text-white mb-2">Apakah perlu dicampur air lagi?</h4>
                    <p class="text-xs text-gray-400 leading-relaxed">
                        Tidak perlu. Gaspro Super Coolant merupakan cairan <em>Ready-To-Use</em> dengan takaran air demineralisasi presisi agar perlindungan anti-karat bekerja optimal.
                    </p>
                </div>
                <div class="p-5 rounded-2xl bg-[#151517] border border-gaspro-border">
                    <h4 class="font-heading font-bold text-sm text-white mb-2">Apakah aman untuk radiator sepeda motor?</h4>
                    <p class="text-xs text-gray-400 leading-relaxed">
                        Ya, sangat aman untuk seluruh motor bervolume radiator kecil maupun besar seperti Vario, NMAX, PCX, Ninja 250, CBR, dsb.
                    </p>
                </div>
            </div>
        </div>

    </main>

    <!-- ================================================================= -->
    <!-- 6. FOOTER                                                         -->
    <!-- ================================================================= -->
    <footer class="bg-black border-t border-gaspro-border text-gray-400 text-xs py-10 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex items-center space-x-2">
                <div class="w-7 h-7 bg-gaspro-red rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <span class="font-heading font-black text-lg text-white">GAS<span class="text-gaspro-red">PRO</span></span>
                <span class="text-gray-500 text-xs ml-2">© 2026 PT Gaspro Indonesia Sejahtera. All rights reserved.</span>
            </div>
            <div class="flex space-x-6 text-xs">
                <a href="{{ url('/') }}" class="hover:text-white">Home</a>
                <a href="{{ url('/produk/super-coolant') }}" class="hover:text-white">Super Coolant</a>
                <a href="{{ url('/cart') }}" class="hover:text-white">Keranjang Belanja</a>
            </div>
        </div>
    </footer>

</body>
</html>
