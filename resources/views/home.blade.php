<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GASPRO Automotive - Sparepart & Aksesori Resmi Terpercaya</title>

    <!-- Google Fonts: Montserrat & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Montserrat:wght@600;700;800;900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN (Support Arbitrary Values) -->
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
                            border: '#2E2E2E',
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

    <!-- Alpine.js untuk interaktivitas UI dropdown & tabs (opsional/ringan) -->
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
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-col md:flex-row justify-between items-center gap-2">
            <div class="flex items-center space-x-3">
                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-gaspro-red text-white uppercase tracking-wider">
                    Gratis Ongkir
                </span>
                <span>Bebas ongkir se-Jabodetabek & subsidi hingga Rp50.000 untuk luar kota</span>
            </div>
            <div class="flex items-center space-x-5 text-[11px]">
                <a href="#" class="hover:text-white transition">Konsultasi Mekanik</a>
                <span class="text-gaspro-border">|</span>
                <a href="#" class="hover:text-white transition">Lacak Pengiriman</a>
                <span class="text-gaspro-border">|</span>
                <div class="flex items-center space-x-1 text-gaspro-red font-semibold">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    <span>0800-1-GASPRO (Bebas Pulsa)</span>
                </div>
            </div>
        </div>
    </header>

    <!-- ================================================================= -->
    <!-- 2. MAIN NAVIGATION                                                -->
    <!-- ================================================================= -->
    <nav class="sticky top-0 z-50 bg-gaspro-black/95 backdrop-blur-md border-b border-gaspro-border">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20 gap-4 lg:gap-8">
                
                <!-- Logo Gaspro -->
                <a href="/" class="flex items-center space-x-3 shrink-0 group">
                    <div class="w-11 h-11 bg-gaspro-red rounded-xl flex items-center justify-center shadow-lg shadow-gaspro-red/20 group-hover:scale-105 transition-transform">
                        <!-- Speedometer / Piston Icon -->
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-baseline space-x-1">
                            <span class="font-heading font-black text-2xl tracking-tighter text-white">GAS</span>
                            <span class="font-heading font-black text-2xl tracking-tighter text-gaspro-red">PRO</span>
                        </div>
                        <p class="text-[9px] uppercase tracking-[0.25em] text-gray-400 font-semibold -mt-1">Automotive Store</p>
                    </div>
                </a>

                <!-- Search Bar with Vehicle Selector -->
                <div class="hidden md:flex flex-1 max-w-2xl">
                    <div class="relative w-full flex rounded-xl overflow-hidden border border-gaspro-border focus-within:border-gaspro-red bg-gaspro-dark transition-colors">
                        <!-- Kategori Dropdown -->
                        <select class="bg-[#1C1C1C] text-xs font-medium text-gray-300 px-3.5 py-3 border-r border-gaspro-border focus:outline-none cursor-pointer hover:text-white">
                            <option>Semua Bagian</option>
                            <option>Mesin & Transmisi</option>
                            <option>Oli & Cairan</option>
                            <option>Rem & Suspensi</option>
                            <option>Kelistrikan & Aki</option>
                            <option>Ban & Velg</option>
                            <option>Bodi & Aksesori</option>
                        </select>
                        <!-- Input Cari -->
                        <input type="text" placeholder="Ketik nomor seri part (OEM), nama sparepart, atau tipe kendaraan..."
                               class="w-full bg-transparent px-4 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none">
                        <!-- Tombol Cari -->
                        <button class="bg-gaspro-red hover:bg-gaspro-redLight text-white px-5 flex items-center justify-center transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Right Action Icons -->
                <div class="flex items-center space-x-2 sm:space-x-4">
                    <!-- Garasi Saya (Fitur khusus sparepart) -->
                    <a href="#" class="hidden lg:flex items-center space-x-2 px-3 py-2 rounded-xl bg-gaspro-dark border border-gaspro-border hover:border-gaspro-red/50 transition">
                        <svg class="w-5 h-5 text-gaspro-red" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <div class="text-left text-xs leading-tight">
                            <span class="text-gray-400 block text-[10px]">Garasi Saya</span>
                            <span class="text-white font-semibold">Pilih Kendaraan</span>
                        </div>
                    </a>

                    <!-- Wishlist -->
                    <a href="#" class="relative p-2.5 rounded-xl bg-gaspro-dark border border-gaspro-border text-gray-300 hover:text-gaspro-red hover:border-gaspro-red/40 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        <span class="absolute -top-1 -right-1 w-4 h-4 bg-gaspro-red text-white text-[9px] font-bold rounded-full flex items-center justify-center">0</span>
                    </a>

                    <!-- Keranjang Belanja -->
                    <a href="{{ url('/cart') }}" class="relative p-2.5 rounded-xl bg-gaspro-dark border border-gaspro-border text-gray-300 hover:text-gaspro-red hover:border-gaspro-red/40 transition flex items-center space-x-2">
                        <div class="relative">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                            <span class="absolute -top-1 -right-1.5 w-4 h-4 bg-gaspro-red text-white text-[9px] font-bold rounded-full flex items-center justify-center">0</span>
                        </div>
                        <div class="hidden xl:block text-left text-xs leading-none pl-1">
                            <span class="text-gray-400 text-[10px] block">Keranjang</span>
                            <span class="text-white font-bold">Rp 1.450.000</span>
                        </div>
                    </a>

                    <!-- User Account -->
                    <a href="#" class="flex items-center space-x-2 px-3.5 py-2.5 rounded-xl bg-gaspro-red hover:bg-gaspro-redLight text-white text-xs font-bold uppercase tracking-wider transition shadow-md shadow-gaspro-red/20">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span>Masuk</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Secondary Categories Bar -->
        <div class="hidden lg:block border-t border-gaspro-border/70 bg-[#0F0F0F]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between text-xs font-semibold tracking-wide">
                <div class="flex items-center space-x-1">
                    <a href="#" class="px-4 py-3 bg-gaspro-red text-white flex items-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        <span>SEMUA KATEGORI</span>
                    </a>
                    <a href="#" class="px-4 py-3 text-gray-300 hover:text-gaspro-red transition">Oli Mesin & Transmisi</a>
                    <a href="#" class="px-4 py-3 text-gray-300 hover:text-gaspro-red transition">Kampas & Piringan Rem</a>
                    <a href="#" class="px-4 py-3 text-gray-300 hover:text-gaspro-red transition">Filter Udara & Oli</a>
                    <a href="#" class="px-4 py-3 text-gray-300 hover:text-gaspro-red transition">Aki & Kelistrikan</a>
                    <a href="#" class="px-4 py-3 text-gray-300 hover:text-gaspro-red transition">Suspensi & Shock</a>
                    <a href="#" class="px-4 py-3 text-gaspro-red hover:text-white transition flex items-center space-x-1">
                        <span>🔥 Flash Deals</span>
                    </a>
                </div>
                <div class="flex items-center space-x-4 text-gray-400">
                    <a href="#" class="hover:text-white transition">Garansi Resmi 100%</a>
                    <span>•</span>
                    <a href="#" class="hover:text-white transition">Panduan Pemasangan</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- ================================================================= -->
    <!-- 3. HERO BANNER & VEHICLE COMPATIBILITY FILTER                     -->
    <!-- ================================================================= -->
    <section class="relative pt-6 pb-12 overflow-hidden">
        <!-- Background Ambient Glow -->
        <div class="absolute top-0 right-1/4 w-96 h-96 bg-gaspro-red/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-12 gap-6 items-stretch">
                
                <!-- Main Promo Hero Slider / Banner (8 cols) -->
                <div class="lg:col-span-8 rounded-2xl bg-gradient-to-r from-black via-gaspro-dark to-[#1f0508] border border-gaspro-border p-8 lg:p-12 relative flex flex-col justify-between overflow-hidden shadow-2xl">
                    <!-- Subtle Carbon Fiber / Grid Pattern -->
                    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#C8102E_1px,transparent_1px)] [background-size:16px_16px]"></div>
                    
                    <!-- Decorative Racing Stripe -->
                    <div class="absolute -top-12 -right-12 w-64 h-64 bg-gaspro-red/20 rounded-full blur-2xl"></div>
                    <div class="absolute top-0 right-10 w-2 h-full bg-gaspro-red/40 skew-x-[-20deg]"></div>
                    <div class="absolute top-0 right-16 w-1 h-full bg-gaspro-red/20 skew-x-[-20deg]"></div>

                    <div class="relative z-10 max-w-lg">
                        <span class="inline-flex items-center px-3 py-1 rounded-md text-xs font-extrabold uppercase tracking-widest bg-gaspro-red/20 text-gaspro-red border border-gaspro-red/30 mb-4">
                            ⚡ Performance Series 2026
                        </span>
                        <h1 class="font-heading text-3xl sm:text-5xl font-black text-white uppercase tracking-tight leading-none mb-4">
                            Presisi Tinggi <br>
                            <span class="text-transparent bg-clip-text bg-gradient-to-r from-gaspro-red via-red-500 to-white">
                                Performa Maksimal
                            </span>
                        </h1>
                        <p class="text-gray-400 text-sm sm:text-base leading-relaxed mb-8">
                            Dapatkan suku cadang OEM dan aftermarket kelas balap teruji untuk ketahanan mesin optimal. Garansi keaslian 100% uang kembali.
                        </p>
                        <div class="flex flex-wrap gap-4">
                            <a href="#katalog" class="px-7 py-3.5 rounded-xl bg-gaspro-red hover:bg-gaspro-redLight text-white font-heading font-bold text-xs uppercase tracking-wider transition shadow-lg shadow-gaspro-red/30 flex items-center space-x-2">
                                <span>Beli Sekarang</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                            </a>
                            <a href="#vehicle-filter" class="px-6 py-3.5 rounded-xl bg-gaspro-surface hover:bg-gaspro-border text-gray-200 font-heading font-bold text-xs uppercase tracking-wider border border-gaspro-border transition">
                                Cek Kecocokan Part
                            </a>
                        </div>
                    </div>

                    <!-- Hero Footer Badges -->
                    <div class="relative z-10 mt-10 pt-6 border-t border-gaspro-border/60 flex items-center justify-between text-xs text-gray-400">
                        <div class="flex items-center space-x-2">
                            <span class="w-2 h-2 rounded-full bg-green-500 animate-ping"></span>
                            <span>Ready Stock 14.500+ SKU</span>
                        </div>
                        <div class="font-mono text-gaspro-red font-bold">DISCOUNT UP TO 45% OFF</div>
                    </div>
                </div>

                <!-- Right Side Widget: Quick Vehicle Compatibility Filter (4 cols) -->
                <div id="vehicle-filter" class="lg:col-span-4 rounded-2xl bg-gaspro-dark border border-gaspro-border p-6 flex flex-col justify-between shadow-xl">
                    <div>
                        <div class="flex items-center space-x-2.5 mb-4">
                            <div class="w-8 h-8 rounded-lg bg-gaspro-red/20 text-gaspro-red flex items-center justify-center font-bold">
                                🚗
                            </div>
                            <div>
                                <h3 class="font-heading font-bold text-base text-white uppercase tracking-tight">Pencari Part Kendaraan</h3>
                                <p class="text-[11px] text-gray-400">Hanya tampilkan part yang 100% pas</p>
                            </div>
                        </div>

                        <!-- Form Filter Statis -->
                        <div class="space-y-3">
                            <div>
                                <label class="block text-[11px] font-semibold text-gray-400 uppercase tracking-wider mb-1">Tipe Kendaraan</label>
                                <select class="w-full bg-[#1A1A1A] border border-gaspro-border rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-gaspro-red">
                                    <option>Mobil (Passenger Car)</option>
                                    <option>Motor / Roda Dua</option>
                                    <option>Commercial / SUV 4x4</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-gray-400 uppercase tracking-wider mb-1">Merek Kendaraan</label>
                                <select class="w-full bg-[#1A1A1A] border border-gaspro-border rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-gaspro-red">
                                    <option>Toyota</option>
                                    <option>Honda</option>
                                    <option>Mitsubishi</option>
                                    <option>Suzuki</option>
                                    <option>Daihatsu</option>
                                    <option>Hyundai / Kia</option>
                                    <option>Nissan</option>
                                </select>
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-[11px] font-semibold text-gray-400 uppercase tracking-wider mb-1">Model / Tipe</label>
                                    <select class="w-full bg-[#1A1A1A] border border-gaspro-border rounded-xl px-3 py-2.5 text-xs text-white focus:outline-none focus:border-gaspro-red">
                                        <option>Avanza / Veloz</option>
                                        <option>Innova Zenix</option>
                                        <option>Fortuner VRZ</option>
                                        <option>Yaris Cross</option>
                                        <option>Raize 1.0T</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-gray-400 uppercase tracking-wider mb-1">Tahun Produksi</label>
                                    <select class="w-full bg-[#1A1A1A] border border-gaspro-border rounded-xl px-3 py-2.5 text-xs text-white focus:outline-none focus:border-gaspro-red">
                                        <option>2024 - 2026</option>
                                        <option>2020 - 2023</option>
                                        <option>2016 - 2019</option>
                                        <option>2010 - 2015</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5">
                        <button class="w-full py-3 rounded-xl bg-gaspro-red hover:bg-gaspro-redDark text-white font-heading font-bold text-xs uppercase tracking-wider transition shadow-md shadow-gaspro-red/20 flex items-center justify-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <span>Cari Sparepart Cocok</span>
                        </button>
                        <p class="text-[10px] text-center text-gray-500 mt-2">Jaminan fitment akurat dengan database OEM resmi</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ================================================================= -->
    <!-- 4. VALUE PROPOSITION STRIP                                        -->
    <!-- ================================================================= -->
    <section class="border-y border-gaspro-border bg-[#141414] py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="flex items-center space-x-3.5">
                    <div class="w-12 h-12 rounded-xl bg-gaspro-dark border border-gaspro-border flex items-center justify-center text-gaspro-red shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div>
                        <h4 class="font-heading font-bold text-sm text-white">100% Produk Original</h4>
                        <p class="text-xs text-gray-400 mt-0.5">Garansi distributor resmi</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3.5">
                    <div class="w-12 h-12 rounded-xl bg-gaspro-dark border border-gaspro-border flex items-center justify-center text-gaspro-red shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <div>
                        <h4 class="font-heading font-bold text-sm text-white">Pengiriman Instan</h4>
                        <p class="text-xs text-gray-400 mt-0.5">Kirim instan same-day ready</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3.5">
                    <div class="w-12 h-12 rounded-xl bg-gaspro-dark border border-gaspro-border flex items-center justify-center text-gaspro-red shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    </div>
                    <div>
                        <h4 class="font-heading font-bold text-sm text-white">Jaminan Retur 14 Hari</h4>
                        <p class="text-xs text-gray-400 mt-0.5">Tukar baru bila tidak presisi</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3.5">
                    <div class="w-12 h-12 rounded-xl bg-gaspro-dark border border-gaspro-border flex items-center justify-center text-gaspro-red shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <div>
                        <h4 class="font-heading font-bold text-sm text-white">Bantuan Mekanik</h4>
                        <p class="text-xs text-gray-400 mt-0.5">Konsultasi teknis via WhatsApp</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================================================================= -->
    <!-- 5. KATEGORI UTAMA (FEATURED CATEGORIES)                           -->
    <!-- ================================================================= -->
    <section class="py-14 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-8">
            <div>
                <span class="text-xs font-bold text-gaspro-red uppercase tracking-widest">Kategori Populer</span>
                <h2 class="font-heading text-2xl sm:text-3xl font-black text-white uppercase tracking-tight mt-1">
                    Jelajahi Berdasarkan Bagian
                </h2>
            </div>
            <a href="#" class="text-xs font-bold text-gray-400 hover:text-gaspro-red transition flex items-center space-x-1">
                <span>Lihat Semua (24)</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
            <!-- Cat 1 -->
            <a href="#" class="group p-5 rounded-2xl bg-gaspro-dark border border-gaspro-border hover:border-gaspro-red hover:bg-[#1E1E1E] transition-all flex flex-col items-center text-center">
                <div class="w-14 h-14 rounded-xl bg-gaspro-surface group-hover:bg-gaspro-red/10 group-hover:scale-110 transition-all flex items-center justify-center text-2xl mb-3">
                    🛢️
                </div>
                <h3 class="font-heading font-bold text-xs text-white uppercase tracking-wider group-hover:text-gaspro-red transition">Oli & Pelumas</h3>
                <span class="text-[10px] text-gray-500 mt-1">420+ Produk</span>
            </a>
            <!-- Cat 2 -->
            <a href="#" class="group p-5 rounded-2xl bg-gaspro-dark border border-gaspro-border hover:border-gaspro-red hover:bg-[#1E1E1E] transition-all flex flex-col items-center text-center">
                <div class="w-14 h-14 rounded-xl bg-gaspro-surface group-hover:bg-gaspro-red/10 group-hover:scale-110 transition-all flex items-center justify-center text-2xl mb-3">
                    🛑
                </div>
                <h3 class="font-heading font-bold text-xs text-white uppercase tracking-wider group-hover:text-gaspro-red transition">Sistem Pengereman</h3>
                <span class="text-[10px] text-gray-500 mt-1">680+ Produk</span>
            </a>
            <!-- Cat 3 -->
            <a href="#" class="group p-5 rounded-2xl bg-gaspro-dark border border-gaspro-border hover:border-gaspro-red hover:bg-[#1E1E1E] transition-all flex flex-col items-center text-center">
                <div class="w-14 h-14 rounded-xl bg-gaspro-surface group-hover:bg-gaspro-red/10 group-hover:scale-110 transition-all flex items-center justify-center text-2xl mb-3">
                    ⚙️
                </div>
                <h3 class="font-heading font-bold text-xs text-white uppercase tracking-wider group-hover:text-gaspro-red transition">Komponen Mesin</h3>
                <span class="text-[10px] text-gray-500 mt-1">1.200+ Produk</span>
            </a>
            <!-- Cat 4 -->
            <a href="#" class="group p-5 rounded-2xl bg-gaspro-dark border border-gaspro-border hover:border-gaspro-red hover:bg-[#1E1E1E] transition-all flex flex-col items-center text-center">
                <div class="w-14 h-14 rounded-xl bg-gaspro-surface group-hover:bg-gaspro-red/10 group-hover:scale-110 transition-all flex items-center justify-center text-2xl mb-3">
                    🔋
                </div>
                <h3 class="font-heading font-bold text-xs text-white uppercase tracking-wider group-hover:text-gaspro-red transition">Aki & Busi</h3>
                <span class="text-[10px] text-gray-500 mt-1">310+ Produk</span>
            </a>
            <!-- Cat 5 -->
            <a href="#" class="group p-5 rounded-2xl bg-gaspro-dark border border-gaspro-border hover:border-gaspro-red hover:bg-[#1E1E1E] transition-all flex flex-col items-center text-center">
                <div class="w-14 h-14 rounded-xl bg-gaspro-surface group-hover:bg-gaspro-red/10 group-hover:scale-110 transition-all flex items-center justify-center text-2xl mb-3">
                    🛞
                </div>
                <h3 class="font-heading font-bold text-xs text-white uppercase tracking-wider group-hover:text-gaspro-red transition">Ban & Velg Racing</h3>
                <span class="text-[10px] text-gray-500 mt-1">540+ Produk</span>
            </a>
            <!-- Cat 6 -->
            <a href="#" class="group p-5 rounded-2xl bg-gaspro-dark border border-gaspro-border hover:border-gaspro-red hover:bg-[#1E1E1E] transition-all flex flex-col items-center text-center">
                <div class="w-14 h-14 rounded-xl bg-gaspro-surface group-hover:bg-gaspro-red/10 group-hover:scale-110 transition-all flex items-center justify-center text-2xl mb-3">
                    💡
                </div>
                <h3 class="font-heading font-bold text-xs text-white uppercase tracking-wider group-hover:text-gaspro-red transition">Lampu & LED</h3>
                <span class="text-[10px] text-gray-500 mt-1">290+ Produk</span>
            </a>
        </div>
    </section>

    <!-- ================================================================= -->
    <!-- 6. FLASH SALE COUNTDOWN SECTION                                   -->
    <!-- ================================================================= -->
    <section class="py-12 bg-gradient-to-b from-[#170508] to-gaspro-black border-y border-gaspro-red/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex flex-col md:flex-row items-center justify-between gap-4 mb-8">
                <div class="flex items-center space-x-4">
                    <span class="px-3 py-1 rounded bg-gaspro-red text-white text-xs font-black uppercase tracking-wider animate-pulse">
                        🔥 FLASH DEALS
                    </span>
                    <h2 class="font-heading text-xl sm:text-2xl font-black text-white uppercase">
                        Diskon Kilat Hari Ini
                    </h2>
                </div>
                
                <!-- Countdown Timer Statis -->
                <div class="flex items-center space-x-2 text-xs font-mono font-bold">
                    <span class="text-gray-400">Berakhir Dalam:</span>
                    <div class="flex space-x-1.5">
                        <span class="bg-gaspro-surface border border-gaspro-border px-2.5 py-1 rounded text-white">08</span>
                        <span class="text-gaspro-red font-black self-center">:</span>
                        <span class="bg-gaspro-surface border border-gaspro-border px-2.5 py-1 rounded text-white">42</span>
                        <span class="text-gaspro-red font-black self-center">:</span>
                        <span class="bg-gaspro-surface border border-gaspro-border px-2.5 py-1 rounded text-white">19</span>
                    </div>
                </div>
            </div>

            <!-- Flash Sale Products Grid (4 items) -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                
                <!-- Flash Item 1 -->
                <div class="rounded-2xl bg-gaspro-dark border border-gaspro-border overflow-hidden hover:border-gaspro-red/60 transition group flex flex-col justify-between">
                    <div class="relative bg-[#1C1C1C] p-6 flex items-center justify-center aspect-square">
                        <span class="absolute top-3 left-3 bg-gaspro-red text-white text-[10px] font-black px-2 py-0.5 rounded uppercase tracking-wider">
                            -38%
                        </span>
                        <!-- Placeholder Sparepart Visual -->
                        <div class="w-24 h-24 rounded-full border-4 border-dashed border-gray-700 flex items-center justify-center text-4xl group-hover:scale-105 transition">
                            🛢️
                        </div>
                    </div>
                    <div class="p-4 flex flex-col flex-1 justify-between">
                        <div>
                            <span class="text-[10px] font-bold text-gray-500 uppercase">Motul 300V</span>
                            <h3 class="font-heading font-bold text-xs text-white line-clamp-2 mt-0.5 group-hover:text-gaspro-red transition">
                                Motul 300V Factory Line Road Racing 10W-40 (4L)
                            </h3>
                            <div class="mt-2.5 flex items-baseline space-x-2">
                                <span class="font-heading font-black text-sm text-gaspro-red">Rp 820.000</span>
                                <span class="text-[11px] text-gray-500 line-through">Rp 1.320.000</span>
                            </div>
                        </div>
                        <div class="mt-4">
                            <!-- Stock Progress -->
                            <div class="flex justify-between text-[10px] text-gray-400 mb-1">
                                <span>Terjual 82%</span>
                                <span class="text-gaspro-red font-semibold">Tersisa 4 pcs</span>
                            </div>
                            <div class="w-full h-1.5 bg-gaspro-surface rounded-full overflow-hidden">
                                <div class="h-full bg-gaspro-red w-[82%]"></div>
                            </div>
                            <button class="w-full mt-3 py-2 rounded-lg bg-gaspro-red/20 hover:bg-gaspro-red text-gaspro-red hover:text-white border border-gaspro-red/40 text-xs font-bold uppercase tracking-wider transition">
                                Klaim Promo
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Flash Item 2 -->
                <div class="rounded-2xl bg-gaspro-dark border border-gaspro-border overflow-hidden hover:border-gaspro-red/60 transition group flex flex-col justify-between">
                    <div class="relative bg-[#1C1C1C] p-6 flex items-center justify-center aspect-square">
                        <span class="absolute top-3 left-3 bg-gaspro-red text-white text-[10px] font-black px-2 py-0.5 rounded uppercase tracking-wider">
                            -25%
                        </span>
                        <div class="w-24 h-24 rounded-full border-4 border-dashed border-gray-700 flex items-center justify-center text-4xl group-hover:scale-105 transition">
                            🛑
                        </div>
                    </div>
                    <div class="p-4 flex flex-col flex-1 justify-between">
                        <div>
                            <span class="text-[10px] font-bold text-gray-500 uppercase">Brembo Racing</span>
                            <h3 class="font-heading font-bold text-xs text-white line-clamp-2 mt-0.5 group-hover:text-gaspro-red transition">
                                Brembo High Performance Front Brake Pad Set - Civic FK8
                            </h3>
                            <div class="mt-2.5 flex items-baseline space-x-2">
                                <span class="font-heading font-black text-sm text-gaspro-red">Rp 1.450.000</span>
                                <span class="text-[11px] text-gray-500 line-through">Rp 1.950.000</span>
                            </div>
                        </div>
                        <div class="mt-4">
                            <div class="flex justify-between text-[10px] text-gray-400 mb-1">
                                <span>Terjual 60%</span>
                                <span class="text-gaspro-red font-semibold">Tersisa 6 set</span>
                            </div>
                            <div class="w-full h-1.5 bg-gaspro-surface rounded-full overflow-hidden">
                                <div class="h-full bg-gaspro-red w-[60%]"></div>
                            </div>
                            <button class="w-full mt-3 py-2 rounded-lg bg-gaspro-red/20 hover:bg-gaspro-red text-gaspro-red hover:text-white border border-gaspro-red/40 text-xs font-bold uppercase tracking-wider transition">
                                Klaim Promo
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Flash Item 3 -->
                <div class="rounded-2xl bg-gaspro-dark border border-gaspro-border overflow-hidden hover:border-gaspro-red/60 transition group flex flex-col justify-between">
                    <div class="relative bg-[#1C1C1C] p-6 flex items-center justify-center aspect-square">
                        <span class="absolute top-3 left-3 bg-gaspro-red text-white text-[10px] font-black px-2 py-0.5 rounded uppercase tracking-wider">
                            -45%
                        </span>
                        <div class="w-24 h-24 rounded-full border-4 border-dashed border-gray-700 flex items-center justify-center text-4xl group-hover:scale-105 transition">
                            ⚡
                        </div>
                    </div>
                    <div class="p-4 flex flex-col flex-1 justify-between">
                        <div>
                            <span class="text-[10px] font-bold text-gray-500 uppercase">NGK Laser Iridium</span>
                            <h3 class="font-heading font-bold text-xs text-white line-clamp-2 mt-0.5 group-hover:text-gaspro-red transition">
                                NGK Laser Iridium Spark Plug SILZKR7B11 (Set 4 Pcs)
                            </h3>
                            <div class="mt-2.5 flex items-baseline space-x-2">
                                <span class="font-heading font-black text-sm text-gaspro-red">Rp 480.000</span>
                                <span class="text-[11px] text-gray-500 line-through">Rp 880.000</span>
                            </div>
                        </div>
                        <div class="mt-4">
                            <div class="flex justify-between text-[10px] text-gray-400 mb-1">
                                <span>Terjual 90%</span>
                                <span class="text-gaspro-red font-semibold">Tersisa 2 set</span>
                            </div>
                            <div class="w-full h-1.5 bg-gaspro-surface rounded-full overflow-hidden">
                                <div class="h-full bg-gaspro-red w-[90%]"></div>
                            </div>
                            <button class="w-full mt-3 py-2 rounded-lg bg-gaspro-red/20 hover:bg-gaspro-red text-gaspro-red hover:text-white border border-gaspro-red/40 text-xs font-bold uppercase tracking-wider transition">
                                Klaim Promo
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Flash Item 4 -->
                <div class="rounded-2xl bg-gaspro-dark border border-gaspro-border overflow-hidden hover:border-gaspro-red/60 transition group flex flex-col justify-between">
                    <div class="relative bg-[#1C1C1C] p-6 flex items-center justify-center aspect-square">
                        <span class="absolute top-3 left-3 bg-gaspro-red text-white text-[10px] font-black px-2 py-0.5 rounded uppercase tracking-wider">
                            -20%
                        </span>
                        <div class="w-24 h-24 rounded-full border-4 border-dashed border-gray-700 flex items-center justify-center text-4xl group-hover:scale-105 transition">
                            🌪️
                        </div>
                    </div>
                    <div class="p-4 flex flex-col flex-1 justify-between">
                        <div>
                            <span class="text-[10px] font-bold text-gray-500 uppercase">K&N Filters</span>
                            <h3 class="font-heading font-bold text-xs text-white line-clamp-2 mt-0.5 group-hover:text-gaspro-red transition">
                                K&N High-Flow Drop-In Replacement Air Filter 33-3118
                            </h3>
                            <div class="mt-2.5 flex items-baseline space-x-2">
                                <span class="font-heading font-black text-sm text-gaspro-red">Rp 1.150.000</span>
                                <span class="text-[11px] text-gray-500 line-through">Rp 1.450.000</span>
                            </div>
                        </div>
                        <div class="mt-4">
                            <div class="flex justify-between text-[10px] text-gray-400 mb-1">
                                <span>Terjual 45%</span>
                                <span class="text-gaspro-red font-semibold">Tersisa 8 pcs</span>
                            </div>
                            <div class="w-full h-1.5 bg-gaspro-surface rounded-full overflow-hidden">
                                <div class="h-full bg-gaspro-red w-[45%]"></div>
                            </div>
                            <button class="w-full mt-3 py-2 rounded-lg bg-gaspro-red/20 hover:bg-gaspro-red text-gaspro-red hover:text-white border border-gaspro-red/40 text-xs font-bold uppercase tracking-wider transition">
                                Klaim Promo
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ================================================================= -->
    <!-- 7. MAIN PRODUCT CATALOG WITH FILTER TABS                          -->
    <!-- ================================================================= -->
    <section id="katalog" class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Section Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
            <div>
                <span class="text-xs font-bold text-gaspro-red uppercase tracking-widest">Katalog Resmi Gaspro</span>
                <h2 class="font-heading text-2xl sm:text-3xl font-black text-white uppercase tracking-tight mt-1">
                    Semua Produk & Suku Cadang
                </h2>
            </div>

            <!-- Filter Tabs -->
            <div class="flex items-center space-x-2 overflow-x-auto pb-2 md:pb-0 scrollbar-none text-xs font-bold uppercase tracking-wider">
                <button class="px-4 py-2 rounded-xl bg-gaspro-red text-white shrink-0">Semua</button>
                <button class="px-4 py-2 rounded-xl bg-gaspro-dark hover:bg-gaspro-surface text-gray-300 border border-gaspro-border shrink-0 transition">Paling Laris</button>
                <button class="px-4 py-2 rounded-xl bg-gaspro-dark hover:bg-gaspro-surface text-gray-300 border border-gaspro-border shrink-0 transition">Part Mesin</button>
                <button class="px-4 py-2 rounded-xl bg-gaspro-dark hover:bg-gaspro-surface text-gray-300 border border-gaspro-border shrink-0 transition">Rem & Suspensi</button>
                <button class="px-4 py-2 rounded-xl bg-gaspro-dark hover:bg-gaspro-surface text-gray-300 border border-gaspro-border shrink-0 transition">Oli & Kimia</button>
            </div>
        </div>

        <!-- 8-Card Product Catalog Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
            
            <!-- Card 1 -->
            <div class="rounded-2xl bg-gaspro-dark border border-gaspro-border overflow-hidden hover:border-gaspro-red/50 hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                <div class="relative bg-[#1A1A1A] p-6 aspect-square flex items-center justify-center">
                    <span class="absolute top-3 left-3 bg-gaspro-surface text-gray-300 border border-gaspro-border text-[9px] font-bold px-2 py-0.5 rounded uppercase">
                        OEM SPEC
                    </span>
                    <button class="absolute top-3 right-3 text-gray-500 hover:text-gaspro-red transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </button>
                    <div class="text-5xl group-hover:scale-110 transition-transform">⚙️</div>
                </div>
                <div class="p-4 flex flex-col flex-1 justify-between">
                    <div>
                        <span class="text-[10px] font-bold text-gaspro-red uppercase tracking-wider">Aisin Japan</span>
                        <h3 class="font-heading font-semibold text-xs text-white line-clamp-2 mt-1">
                            Aisin Water Pump Assembly OE Grade - Avanza / Xenia Dual VVT-i
                        </h3>
                        <div class="flex items-center space-x-1 mt-2 text-[11px] text-gray-400">
                            <span class="text-yellow-400">★ 4.9</span>
                            <span>(184 Ulasan)</span>
                            <span class="text-gaspro-border">•</span>
                            <span class="text-green-400 font-semibold">Tersedia</span>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-gaspro-border/70 flex items-center justify-between">
                        <div>
                            <span class="block text-[9px] text-gray-500 uppercase">Harga Resmi</span>
                            <span class="font-heading font-black text-sm text-white">Rp 545.000</span>
                        </div>
                        <button class="p-2.5 rounded-xl bg-gaspro-red hover:bg-gaspro-redDark text-white transition shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="rounded-2xl bg-gaspro-dark border border-gaspro-border overflow-hidden hover:border-gaspro-red/50 hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                <div class="relative bg-[#1A1A1A] p-6 aspect-square flex items-center justify-center">
                    <span class="absolute top-3 left-3 bg-gaspro-red text-white text-[9px] font-bold px-2 py-0.5 rounded uppercase">
                        BEST SELLER
                    </span>
                    <button class="absolute top-3 right-3 text-gray-500 hover:text-gaspro-red transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </button>
                    <div class="text-5xl group-hover:scale-110 transition-transform">🛢️</div>
                </div>
                <div class="p-4 flex flex-col flex-1 justify-between">
                    <div>
                        <span class="text-[10px] font-bold text-gaspro-red uppercase tracking-wider">Shell Lubricants</span>
                        <h3 class="font-heading font-semibold text-xs text-white line-clamp-2 mt-1">
                            Shell Helix Ultra 5W-40 Fully Synthetic Engine Oil (4L)
                        </h3>
                        <div class="flex items-center space-x-1 mt-2 text-[11px] text-gray-400">
                            <span class="text-yellow-400">★ 5.0</span>
                            <span>(1.4k Ulasan)</span>
                            <span class="text-gaspro-border">•</span>
                            <span class="text-green-400 font-semibold">Tersedia</span>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-gaspro-border/70 flex items-center justify-between">
                        <div>
                            <span class="block text-[9px] text-gray-500 uppercase">Harga Resmi</span>
                            <span class="font-heading font-black text-sm text-white">Rp 480.000</span>
                        </div>
                        <button class="p-2.5 rounded-xl bg-gaspro-red hover:bg-gaspro-redDark text-white transition shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="rounded-2xl bg-gaspro-dark border border-gaspro-border overflow-hidden hover:border-gaspro-red/50 hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                <div class="relative bg-[#1A1A1A] p-6 aspect-square flex items-center justify-center">
                    <span class="absolute top-3 left-3 bg-gaspro-surface text-gray-300 border border-gaspro-border text-[9px] font-bold px-2 py-0.5 rounded uppercase">
                        GARANSI 1 THN
                    </span>
                    <button class="absolute top-3 right-3 text-gray-500 hover:text-gaspro-red transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </button>
                    <div class="text-5xl group-hover:scale-110 transition-transform">🔋</div>
                </div>
                <div class="p-4 flex flex-col flex-1 justify-between">
                    <div>
                        <span class="text-[10px] font-bold text-gaspro-red uppercase tracking-wider">GS Astra</span>
                        <h3 class="font-heading font-semibold text-xs text-white line-clamp-2 mt-1">
                            Aki Kering Bebas Perawatan GS Astra Maintenance Free NS40ZL (35Ah)
                        </h3>
                        <div class="flex items-center space-x-1 mt-2 text-[11px] text-gray-400">
                            <span class="text-yellow-400">★ 4.8</span>
                            <span>(520 Ulasan)</span>
                            <span class="text-gaspro-border">•</span>
                            <span class="text-green-400 font-semibold">Tersedia</span>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-gaspro-border/70 flex items-center justify-between">
                        <div>
                            <span class="block text-[9px] text-gray-500 uppercase">Harga Resmi</span>
                            <span class="font-heading font-black text-sm text-white">Rp 765.000</span>
                        </div>
                        <button class="p-2.5 rounded-xl bg-gaspro-red hover:bg-gaspro-redDark text-white transition shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Card 4 -->
            <div class="rounded-2xl bg-gaspro-dark border border-gaspro-border overflow-hidden hover:border-gaspro-red/50 hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                <div class="relative bg-[#1A1A1A] p-6 aspect-square flex items-center justify-center">
                    <span class="absolute top-3 left-3 bg-gaspro-red text-white text-[9px] font-bold px-2 py-0.5 rounded uppercase">
                        RACING
                    </span>
                    <button class="absolute top-3 right-3 text-gray-500 hover:text-gaspro-red transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </button>
                    <div class="text-5xl group-hover:scale-110 transition-transform">🛑</div>
                </div>
                <div class="p-4 flex flex-col flex-1 justify-between">
                    <div>
                        <span class="text-[10px] font-bold text-gaspro-red uppercase tracking-wider">Brembo Brakes</span>
                        <h3 class="font-heading font-semibold text-xs text-white line-clamp-2 mt-1">
                            Brembo Slotted & Drilled Disc Rotor Front Pair - Innova Reborn / Fortuner
                        </h3>
                        <div class="flex items-center space-x-1 mt-2 text-[11px] text-gray-400">
                            <span class="text-yellow-400">★ 4.9</span>
                            <span>(92 Ulasan)</span>
                            <span class="text-gaspro-border">•</span>
                            <span class="text-green-400 font-semibold">Tersedia</span>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-gaspro-border/70 flex items-center justify-between">
                        <div>
                            <span class="block text-[9px] text-gray-500 uppercase">Harga Resmi</span>
                            <span class="font-heading font-black text-sm text-white">Rp 2.850.000</span>
                        </div>
                        <button class="p-2.5 rounded-xl bg-gaspro-red hover:bg-gaspro-redDark text-white transition shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Card 5 -->
            <div class="rounded-2xl bg-gaspro-dark border border-gaspro-border overflow-hidden hover:border-gaspro-red/50 hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                <div class="relative bg-[#1A1A1A] p-6 aspect-square flex items-center justify-center">
                    <span class="absolute top-3 left-3 bg-gaspro-surface text-gray-300 border border-gaspro-border text-[9px] font-bold px-2 py-0.5 rounded uppercase">
                        OE GENUINE
                    </span>
                    <button class="absolute top-3 right-3 text-gray-500 hover:text-gaspro-red transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </button>
                    <div class="text-5xl group-hover:scale-110 transition-transform">🌪️</div>
                </div>
                <div class="p-4 flex flex-col flex-1 justify-between">
                    <div>
                        <span class="text-[10px] font-bold text-gaspro-red uppercase tracking-wider">Denso Japan</span>
                        <h3 class="font-heading font-semibold text-xs text-white line-clamp-2 mt-1">
                            Denso Cabin AC Filter Carbon Anti-Bacterial Clean Air - Universal Toyota
                        </h3>
                        <div class="flex items-center space-x-1 mt-2 text-[11px] text-gray-400">
                            <span class="text-yellow-400">★ 4.8</span>
                            <span>(610 Ulasan)</span>
                            <span class="text-gaspro-border">•</span>
                            <span class="text-green-400 font-semibold">Tersedia</span>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-gaspro-border/70 flex items-center justify-between">
                        <div>
                            <span class="block text-[9px] text-gray-500 uppercase">Harga Resmi</span>
                            <span class="font-heading font-black text-sm text-white">Rp 95.000</span>
                        </div>
                        <button class="p-2.5 rounded-xl bg-gaspro-red hover:bg-gaspro-redDark text-white transition shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Card 6 -->
            <div class="rounded-2xl bg-gaspro-dark border border-gaspro-border overflow-hidden hover:border-gaspro-red/50 hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                <div class="relative bg-[#1A1A1A] p-6 aspect-square flex items-center justify-center">
                    <span class="absolute top-3 left-3 bg-gaspro-red text-white text-[9px] font-bold px-2 py-0.5 rounded uppercase">
                        PROMO BUNDLE
                    </span>
                    <button class="absolute top-3 right-3 text-gray-500 hover:text-gaspro-red transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </button>
                    <div class="text-5xl group-hover:scale-110 transition-transform">🏎️</div>
                </div>
                <div class="p-4 flex flex-col flex-1 justify-between">
                    <div>
                        <span class="text-[10px] font-bold text-gaspro-red uppercase tracking-wider">Tein Suspension</span>
                        <h3 class="font-heading font-semibold text-xs text-white line-clamp-2 mt-1">
                            Tein S-Tech Lowering Sport Springs Set - Honda Civic FE1 2022+
                        </h3>
                        <div class="flex items-center space-x-1 mt-2 text-[11px] text-gray-400">
                            <span class="text-yellow-400">★ 4.9</span>
                            <span>(48 Ulasan)</span>
                            <span class="text-gaspro-border">•</span>
                            <span class="text-green-400 font-semibold">Tersedia</span>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-gaspro-border/70 flex items-center justify-between">
                        <div>
                            <span class="block text-[9px] text-gray-500 uppercase">Harga Resmi</span>
                            <span class="font-heading font-black text-sm text-white">Rp 3.650.000</span>
                        </div>
                        <button class="p-2.5 rounded-xl bg-gaspro-red hover:bg-gaspro-redDark text-white transition shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Card 7 -->
            <div class="rounded-2xl bg-gaspro-dark border border-gaspro-border overflow-hidden hover:border-gaspro-red/50 hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                <div class="relative bg-[#1A1A1A] p-6 aspect-square flex items-center justify-center">
                    <span class="absolute top-3 left-3 bg-gaspro-surface text-gray-300 border border-gaspro-border text-[9px] font-bold px-2 py-0.5 rounded uppercase">
                        ORIGINAL
                    </span>
                    <button class="absolute top-3 right-3 text-gray-500 hover:text-gaspro-red transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </button>
                    <div class="text-5xl group-hover:scale-110 transition-transform">💡</div>
                </div>
                <div class="p-4 flex flex-col flex-1 justify-between">
                    <div>
                        <span class="text-[10px] font-bold text-gaspro-red uppercase tracking-wider">Philips Automotive</span>
                        <h3 class="font-heading font-semibold text-xs text-white line-clamp-2 mt-1">
                            Philips Ultinon Pro9100 LED Headlight Bulb H4 5800K Cool White (Pair)
                        </h3>
                        <div class="flex items-center space-x-1 mt-2 text-[11px] text-gray-400">
                            <span class="text-yellow-400">★ 4.9</span>
                            <span>(320 Ulasan)</span>
                            <span class="text-gaspro-border">•</span>
                            <span class="text-green-400 font-semibold">Tersedia</span>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-gaspro-border/70 flex items-center justify-between">
                        <div>
                            <span class="block text-[9px] text-gray-500 uppercase">Harga Resmi</span>
                            <span class="font-heading font-black text-sm text-white">Rp 1.720.000</span>
                        </div>
                        <button class="p-2.5 rounded-xl bg-gaspro-red hover:bg-gaspro-redDark text-white transition shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Card 8 -->
            <div class="rounded-2xl bg-gaspro-dark border border-gaspro-border overflow-hidden hover:border-gaspro-red/50 hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                <div class="relative bg-[#1A1A1A] p-6 aspect-square flex items-center justify-center">
                    <span class="absolute top-3 left-3 bg-gaspro-surface text-gray-300 border border-gaspro-border text-[9px] font-bold px-2 py-0.5 rounded uppercase">
                        PREMIUM
                    </span>
                    <button class="absolute top-3 right-3 text-gray-500 hover:text-gaspro-red transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </button>
                    <div class="text-5xl group-hover:scale-110 transition-transform">🛞</div>
                </div>
                <div class="p-4 flex flex-col flex-1 justify-between">
                    <div>
                        <span class="text-[10px] font-bold text-gaspro-red uppercase tracking-wider">Michelin</span>
                        <h3 class="font-heading font-semibold text-xs text-white line-clamp-2 mt-1">
                            Michelin Pilot Sport 5 225/45 R18 95Y XL Ban Mobil Performa Tinggi
                        </h3>
                        <div class="flex items-center space-x-1 mt-2 text-[11px] text-gray-400">
                            <span class="text-yellow-400">★ 5.0</span>
                            <span>(89 Ulasan)</span>
                            <span class="text-gaspro-border">•</span>
                            <span class="text-green-400 font-semibold">Tersedia</span>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-gaspro-border/70 flex items-center justify-between">
                        <div>
                            <span class="block text-[9px] text-gray-500 uppercase">Harga Resmi</span>
                            <span class="font-heading font-black text-sm text-white">Rp 2.190.000</span>
                        </div>
                        <button class="p-2.5 rounded-xl bg-gaspro-red hover:bg-gaspro-redDark text-white transition shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4"/></svg>
                        </button>
                    </div>
                </div>
            </div>

        </div>

        <!-- Load More CTA -->
        <div class="mt-12 text-center">
            <button class="px-8 py-3.5 rounded-xl bg-gaspro-dark hover:bg-gaspro-surface border border-gaspro-border hover:border-gaspro-red/60 text-white font-heading font-bold text-xs uppercase tracking-wider transition">
                Muat 16 Produk Lainnya ↓
            </button>
        </div>
    </section>

    <!-- ================================================================= -->
    <!-- 8. PROMO BANNER / MEKANIK INSTALASI                               -->
    <!-- ================================================================= -->
    <section class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-3xl bg-gradient-to-r from-gaspro-redDark via-gaspro-red to-black p-8 sm:p-12 relative overflow-hidden border border-gaspro-red/40 shadow-2xl">
            <div class="relative z-10 max-w-xl">
                <span class="px-3 py-1 rounded bg-black/40 text-white text-[10px] font-bold uppercase tracking-widest border border-white/10">
                    Layanan Bengkel Mitra
                </span>
                <h2 class="font-heading text-2xl sm:text-4xl font-black text-white uppercase tracking-tight mt-3">
                    Beli Part + Pasang di Bengkel Rekanan Gaspro
                </h2>
                <p class="text-white/80 text-xs sm:text-sm mt-3 leading-relaxed">
                    Tidak mau repot pasang sendiri? Pilih opsi pasang di 150+ jaringan bengkel rekanan bersertifikat Gaspro di seluruh kota besar di Indonesia.
                </p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="#" class="px-6 py-3 rounded-xl bg-white text-gaspro-black font-heading font-bold text-xs uppercase tracking-wider hover:bg-gray-200 transition">
                        Cari Bengkel Terdekat
                    </a>
                    <a href="#" class="px-6 py-3 rounded-xl bg-black/40 text-white font-heading font-bold text-xs uppercase tracking-wider border border-white/20 hover:bg-black/60 transition">
                        Daftar Jadi Mitra Bengkel
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ================================================================= -->
    <!-- 9. OFFICIAL BRAND PARTNERS                                        -->
    <!-- ================================================================= -->
    <section class="py-12 border-t border-gaspro-border bg-[#0D0D0D]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-center text-xs font-bold text-gray-500 uppercase tracking-widest mb-6">
                Mitra Resmi Brand Otomotif Terkemuka
            </p>
            <div class="flex flex-wrap justify-center items-center gap-8 md:gap-14 opacity-60 grayscale hover:grayscale-0 transition-all duration-300">
                <span class="font-heading font-black text-xl tracking-tighter text-white">BREMBO</span>
                <span class="font-heading font-black text-xl tracking-tighter text-white">SHELL</span>
                <span class="font-heading font-black text-xl tracking-tighter text-white">MOTUL</span>
                <span class="font-heading font-black text-xl tracking-tighter text-white">DENSO</span>
                <span class="font-heading font-black text-xl tracking-tighter text-white">BOSCH</span>
                <span class="font-heading font-black text-xl tracking-tighter text-white">NGK</span>
                <span class="font-heading font-black text-xl tracking-tighter text-white">MICHELIN</span>
            </div>
        </div>
    </section>

    <!-- ================================================================= -->
    <!-- 10. COMPREHENSIVE FOOTER                                          -->
    <!-- ================================================================= -->
    <footer class="bg-black border-t border-gaspro-border text-gray-400 text-xs">
        
        <!-- Main Footer Links -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-2 md:grid-cols-5 gap-8">
                
                <!-- Col 1: About & Info -->
                <div class="col-span-2">
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="w-8 h-8 bg-gaspro-red rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <span class="font-heading font-black text-xl tracking-tighter text-white">GAS<span class="text-gaspro-red">PRO</span></span>
                    </div>
                    <p class="text-gray-400 text-xs leading-relaxed max-w-sm">
                        Gaspro Automotive adalah e-commerce suku cadang, pelumas, dan aksesori otomotif berstandar OEM & Racing nomor satu di Indonesia.
                    </p>
                    <div class="mt-6 space-y-2 text-xs">
                        <p class="flex items-center space-x-2 text-gray-300">
                            <span class="text-gaspro-red">📍</span>
                            <span>Kawasan Industri Otomotif Pulo Gadung, Jakarta Timur</span>
                        </p>
                        <p class="flex items-center space-x-2 text-gray-300">
                            <span class="text-gaspro-red">✉️</span>
                            <span>support@gaspro-automotive.co.id</span>
                        </p>
                    </div>
                </div>

                <!-- Col 2: Kategori -->
                <div>
                    <h4 class="font-heading font-bold text-white uppercase text-xs tracking-wider mb-4">Kategori Part</h4>
                    <ul class="space-y-2.5">
                        <li><a href="#" class="hover:text-gaspro-red transition">Oli Mesin & Transmisi</a></li>
                        <li><a href="#" class="hover:text-gaspro-red transition">Brake Pad & Rotor</a></li>
                        <li><a href="#" class="hover:text-gaspro-red transition">Spark Plug & Koil</a></li>
                        <li><a href="#" class="hover:text-gaspro-red transition">Filter Udara & Kabin</a></li>
                        <li><a href="#" class="hover:text-gaspro-red transition">Suspensi & Coilover</a></li>
                    </ul>
                </div>

                <!-- Col 3: Layanan Pelanggan -->
                <div>
                    <h4 class="font-heading font-bold text-white uppercase text-xs tracking-wider mb-4">Bantuan & Layanan</h4>
                    <ul class="space-y-2.5">
                        <li><a href="#" class="hover:text-gaspro-red transition">Cek Status Pesanan</a></li>
                        <li><a href="#" class="hover:text-gaspro-red transition">Klaim Garansi Produk</a></li>
                        <li><a href="#" class="hover:text-gaspro-red transition">Kebijakan Pengembalian</a></li>
                        <li><a href="#" class="hover:text-gaspro-red transition">Panduan Fitment Kendaraan</a></li>
                        <li><a href="#" class="hover:text-gaspro-red transition">Hubungi Mekanik Kami</a></li>
                    </ul>
                </div>

                <!-- Col 4: Keamanan & Pembayaran -->
                <div>
                    <h4 class="font-heading font-bold text-white uppercase text-xs tracking-wider mb-4">Metode Pembayaran</h4>
                    <div class="grid grid-cols-3 gap-1.5 text-[10px] text-center font-bold text-gray-300 mb-6">
                        <span class="p-1.5 bg-gaspro-dark border border-gaspro-border rounded">BCA</span>
                        <span class="p-1.5 bg-gaspro-dark border border-gaspro-border rounded">MANDIRI</span>
                        <span class="p-1.5 bg-gaspro-dark border border-gaspro-border rounded">BRI</span>
                        <span class="p-1.5 bg-gaspro-dark border border-gaspro-border rounded">QRIS</span>
                        <span class="p-1.5 bg-gaspro-dark border border-gaspro-border rounded">GOPAY</span>
                        <span class="p-1.5 bg-gaspro-dark border border-gaspro-border rounded">OVO</span>
                    </div>
                    <h4 class="font-heading font-bold text-white uppercase text-xs tracking-wider mb-2">Mitra Ekspedisi</h4>
                    <p class="text-gray-500 text-[11px]">JNE Trucking (JTR), SiCepat Cargo, GoSend Instan, GrabExpress.</p>
                </div>

            </div>
        </div>

        <!-- Copyright -->
        <div class="border-t border-gaspro-border/60 py-6 bg-[#080808]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-3 text-[11px] text-gray-500">
                <p>&copy; 2026 PT GASPRO INDONESIA OTOMOTIF. Hak Cipta Dilindungi.</p>
                <div class="flex space-x-6">
                    <a href="#" class="hover:text-gray-300">Syarat & Ketentuan</a>
                    <a href="#" class="hover:text-gray-300">Kebijakan Privasi</a>
                    <a href="#" class="hover:text-gray-300">Peta Situs</a>
                </div>
            </div>
        </div>

    </footer>

</body>
</html>