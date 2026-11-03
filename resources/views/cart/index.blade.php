<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja & Pembayaran - Gaspro Automotive</title>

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

    <!-- Alpine.js untuk interaktivitas kuantitas, kurir, dan kupon -->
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
                            <option>Cooling System</option>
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
                    <a href="{{ url('/produk/super-coolant') }}" class="px-4 py-2.5 text-gray-400 hover:text-white transition flex items-center space-x-1">
                        <span>⚡ Super Coolant</span>
                    </a>
                    <a href="{{ url('/cart') }}" class="px-4 py-2.5 text-white border-b-2 border-gaspro-red transition">
                        Keranjang Belanja
                    </a>
                    <a href="#" class="px-4 py-2.5 text-gray-400 hover:text-white transition">B2B / Private Label</a>
                    <a href="#" class="px-4 py-2.5 text-gray-400 hover:text-white transition">About Us</a>
                </div>
                <a href="#" class="text-xs font-medium text-gray-400 hover:text-white transition">Admin ↗</a>
            </div>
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
                <span class="text-[#F4F4F5] font-semibold">Keranjang Belanja & Pembayaran</span>
            </nav>
        </div>
    </div>

    <!-- ================================================================= -->
    <!-- 4. CART & CHECKOUT MAIN CONTENT                                   -->
    <!-- ================================================================= -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12" x-data="{
        shippingCost: 18000,
        shippingCourier: 'JNE',
        couponCode: '',
        discount: 0,
        couponApplied: false,
        paymentMethod: 'bca',
        items: [
            {
                id: 1,
                name: 'Gaspro Care Formula Coolant 1L',
                category: 'Cooling System',
                price: 45000,
                qty: 2,
                icon: '🧪'
            },
            {
                id: 2,
                name: 'Gaspro Carburetor Cleaner 400ml',
                category: 'Engine Care',
                price: 35000,
                qty: 1,
                icon: '🛢️'
            }
        ],
        get subtotal() {
            return this.items.reduce((total, item) => total + (item.price * item.qty), 0);
        },
        get grandTotal() {
            return Math.max(0, this.subtotal + this.shippingCost - this.discount);
        },
        applyCoupon() {
            if (this.couponCode.toUpperCase() === 'GASPRO10') {
                this.discount = Math.round(this.subtotal * 0.10);
                this.couponApplied = true;
            } else {
                alert('Kode kupon tidak valid. Coba: GASPRO10');
            }
        },
        removeItem(index) {
            this.items.splice(index, 1);
        }
    }">

        <!-- Page Title -->
        <div class="mb-8">
            <h1 class="font-heading text-2xl sm:text-3xl font-black text-white uppercase tracking-tight">
                Keranjang Belanja
            </h1>
            <p class="text-xs sm:text-sm text-gray-400 mt-1">
                Periksa item pesanan dan pilih opsi pengiriman serta pembayaran sesuai kebutuhan Anda.
            </p>
        </div>

        <!-- 12-Column Checkout Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- LEFT COLUMN: CART TABLE & OPTIONS (8 Cols) -->
            <div class="lg:col-span-8 space-y-6">
                
                <!-- STEP 1: TABEL ITEM BELANJAAN -->
                <div class="rounded-2xl bg-[#151517] border border-gaspro-border overflow-hidden shadow-xl">
                    <div class="p-4 sm:p-5 border-b border-gaspro-border bg-[#18181B] flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-7 h-7 rounded-full bg-gaspro-red text-white flex items-center justify-center font-heading font-bold text-xs">
                                1
                            </div>
                            <h2 class="font-heading font-bold text-sm sm:text-base text-white uppercase tracking-tight">
                                Item Belanja (<span x-text="items.length"></span>)
                            </h2>
                        </div>
                        <a href="{{ url('/') }}" class="text-xs text-gaspro-red hover:underline font-semibold">
                            + Tambah Produk Lain
                        </a>
                    </div>

                    <div class="divide-y divide-gaspro-border">
                        <template x-for="(item, index) in items" :key="item.id">
                            <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-[#18181C] transition">
                                
                                <!-- Product Visual & Name -->
                                <div class="flex items-center space-x-4">
                                    <div class="w-16 h-16 rounded-xl bg-[#1D1D20] border border-gaspro-border flex items-center justify-center text-3xl shrink-0">
                                        <span x-text="item.icon"></span>
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-bold text-gaspro-red uppercase" x-text="item.category"></span>
                                        <h3 class="font-heading font-bold text-xs sm:text-sm text-white line-clamp-1" x-text="item.name"></h3>
                                        <span class="text-xs font-mono text-gray-400 block mt-1" x-text="'Rp ' + item.price.toLocaleString('id-ID') + ' / botol'"></span>
                                    </div>
                                </div>

                                <!-- Counter & Subtotal -->
                                <div class="flex items-center justify-between sm:justify-end space-x-5 pt-2 sm:pt-0 border-t sm:border-t-0 border-gaspro-border/50">
                                    
                                    <!-- Plus Minus Controls -->
                                    <div class="flex items-center border border-gaspro-border rounded-lg overflow-hidden bg-[#18181B]">
                                        <button @click="item.qty = Math.max(1, item.qty - 1)" class="px-2.5 py-1 text-gray-300 hover:bg-gaspro-surface hover:text-white transition font-bold text-sm">
                                            -
                                        </button>
                                        <span class="w-10 text-center text-xs font-bold text-white select-none" x-text="item.qty"></span>
                                        <button @click="item.qty++" class="px-2.5 py-1 text-gray-300 hover:bg-gaspro-surface hover:text-white transition font-bold text-sm">
                                            +
                                        </button>
                                    </div>

                                    <!-- Price Line Total -->
                                    <div class="text-right min-w-[95px]">
                                        <span class="font-heading font-bold text-sm text-[#F4F4F5] block" x-text="'Rp ' + (item.price * item.qty).toLocaleString('id-ID')"></span>
                                    </div>

                                    <!-- Delete Item -->
                                    <button @click="removeItem(index)" class="p-2 text-gray-500 hover:text-gaspro-red transition" title="Hapus Produk">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>

                            </div>
                        </template>

                        <!-- Empty Cart Message -->
                        <div x-show="items.length === 0" class="p-12 text-center" x-cloak>
                            <span class="text-4xl block mb-2">🛒</span>
                            <h4 class="font-heading font-bold text-white text-base">Keranjang Anda Kosong</h4>
                            <p class="text-xs text-gray-400 mt-1 mb-4">Belum ada suku cadang otomotif yang dimasukkan.</p>
                            <a href="{{ url('/') }}" class="inline-block px-5 py-2.5 rounded-lg bg-gaspro-red text-white font-heading font-bold text-xs uppercase tracking-wider">
                                Belanja Suku Cadang Sekarang
                            </a>
                        </div>
                    </div>
                </div>

                <!-- STEP 2: PILIHAN JASA PENGIRIMAN -->
                <div class="rounded-2xl bg-[#151517] border border-gaspro-border overflow-hidden shadow-xl">
                    <div class="p-4 sm:p-5 border-b border-gaspro-border bg-[#18181B] flex items-center space-x-3">
                        <div class="w-7 h-7 rounded-full bg-gaspro-red text-white flex items-center justify-center font-heading font-bold text-xs">
                            2
                        </div>
                        <h2 class="font-heading font-bold text-sm sm:text-base text-white uppercase tracking-tight">
                            Pilihan Ekspedisi & Pengiriman
                        </h2>
                    </div>

                    <div class="p-5 grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <!-- JNE -->
                        <label :class="shippingCourier === 'JNE' ? 'border-gaspro-red bg-[#1D1D20] ring-1 ring-gaspro-red' : 'border-gaspro-border bg-[#18181B] hover:border-gray-500'"
                               class="p-4 rounded-xl border cursor-pointer flex flex-col justify-between transition">
                            <div class="flex items-center justify-between mb-2">
                                <input type="radio" name="courier" value="JNE" x-model="shippingCourier" @change="shippingCost = 18000" class="text-gaspro-red focus:ring-gaspro-red">
                                <span class="font-heading font-black text-sm text-white">JNE</span>
                            </div>
                            <div>
                                <span class="text-[11px] text-gray-400 block">REG • 2-3 Hari Kerja</span>
                                <span class="font-heading font-bold text-sm text-white mt-1 block">Rp 18.000</span>
                            </div>
                        </label>

                        <!-- SiCepat -->
                        <label :class="shippingCourier === 'SiCepat' ? 'border-gaspro-red bg-[#1D1D20] ring-1 ring-gaspro-red' : 'border-gaspro-border bg-[#18181B] hover:border-gray-500'"
                               class="p-4 rounded-xl border cursor-pointer flex flex-col justify-between transition">
                            <div class="flex items-center justify-between mb-2">
                                <input type="radio" name="courier" value="SiCepat" x-model="shippingCourier" @change="shippingCost = 21000" class="text-gaspro-red focus:ring-gaspro-red">
                                <span class="font-heading font-black text-sm text-white">SiCepat</span>
                            </div>
                            <div>
                                <span class="text-[11px] text-gray-400 block">BEST • 1-2 Hari Kerja</span>
                                <span class="font-heading font-bold text-sm text-white mt-1 block">Rp 21.000</span>
                            </div>
                        </label>

                        <!-- GoSend -->
                        <label :class="shippingCourier === 'GoSend' ? 'border-gaspro-red bg-[#1D1D20] ring-1 ring-gaspro-red' : 'border-gaspro-border bg-[#18181B] hover:border-gray-500'"
                               class="p-4 rounded-xl border cursor-pointer flex flex-col justify-between transition">
                            <div class="flex items-center justify-between mb-2">
                                <input type="radio" name="courier" value="GoSend" x-model="shippingCourier" @change="shippingCost = 32000" class="text-gaspro-red focus:ring-gaspro-red">
                                <span class="font-heading font-black text-sm text-white">GoSend</span>
                            </div>
                            <div>
                                <span class="text-[11px] text-gray-400 block">Instant • Sampai Hari Ini</span>
                                <span class="font-heading font-bold text-sm text-white mt-1 block">Rp 32.000</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- STEP 3: METODE PEMBAYARAN -->
                <div class="rounded-2xl bg-[#151517] border border-gaspro-border overflow-hidden shadow-xl">
                    <div class="p-4 sm:p-5 border-b border-gaspro-border bg-[#18181B] flex items-center space-x-3">
                        <div class="w-7 h-7 rounded-full bg-gaspro-red text-white flex items-center justify-center font-heading font-bold text-xs">
                            3
                        </div>
                        <h2 class="font-heading font-bold text-sm sm:text-base text-white uppercase tracking-tight">
                            Metode Pembayaran
                        </h2>
                    </div>

                    <div class="p-5 space-y-3">
                        <!-- VA Bank -->
                        <div class="border border-gaspro-border rounded-xl overflow-hidden bg-[#18181B]">
                            <label class="p-4 flex items-center space-x-3 cursor-pointer">
                                <input type="radio" name="payment_type" value="va" checked class="text-gaspro-red focus:ring-gaspro-red">
                                <span class="font-heading font-bold text-xs sm:text-sm text-white">Virtual Account / Transfer Bank</span>
                            </label>
                            <div class="p-4 pt-0 flex flex-wrap gap-2 border-t border-gaspro-border/60 bg-[#1D1D20]">
                                <button type="button" @click="paymentMethod = 'bca'"
                                        :class="paymentMethod === 'bca' ? 'border-gaspro-red text-white ring-1 ring-gaspro-red' : 'border-gaspro-border text-gray-400'"
                                        class="px-4 py-2 rounded-lg bg-[#151517] border text-xs font-bold transition">
                                    BCA Virtual Account
                                </button>
                                <button type="button" @click="paymentMethod = 'mandiri'"
                                        :class="paymentMethod === 'mandiri' ? 'border-gaspro-red text-white ring-1 ring-gaspro-red' : 'border-gaspro-border text-gray-400'"
                                        class="px-4 py-2 rounded-lg bg-[#151517] border text-xs font-bold transition">
                                    Mandiri Livin'
                                </button>
                                <button type="button" @click="paymentMethod = 'bni'"
                                        :class="paymentMethod === 'bni' ? 'border-gaspro-red text-white ring-1 ring-gaspro-red' : 'border-gaspro-border text-gray-400'"
                                        class="px-4 py-2 rounded-lg bg-[#151517] border text-xs font-bold transition">
                                    BNI Mobile
                                </button>
                            </div>
                        </div>

                        <!-- QRIS -->
                        <label class="p-4 border border-gaspro-border rounded-xl bg-[#18181B] flex items-center justify-between cursor-pointer hover:border-gray-500 transition">
                            <div class="flex items-center space-x-3">
                                <input type="radio" name="payment_type" value="qris" class="text-gaspro-red focus:ring-gaspro-red">
                                <span class="font-heading font-bold text-xs sm:text-sm text-white">QRIS & E-Wallet (GoPay, OVO, ShopeePay)</span>
                            </div>
                            <span class="text-xs text-gray-400">Instan</span>
                        </label>

                        <!-- Kartu Kredit -->
                        <label class="p-4 border border-gaspro-border rounded-xl bg-[#18181B] flex items-center justify-between cursor-pointer hover:border-gray-500 transition">
                            <div class="flex items-center space-x-3">
                                <input type="radio" name="payment_type" value="cc" class="text-gaspro-red focus:ring-gaspro-red">
                                <span class="font-heading font-bold text-xs sm:text-sm text-white">Kartu Kredit / Debit Online (Visa, Mastercard)</span>
                            </div>
                            <span class="text-xs text-gray-400">3D Secure</span>
                        </label>
                    </div>
                </div>

            </div>

            <!-- RIGHT COLUMN: RINGKASAN PESANAN (STICKY SIDEBAR 4 Cols) -->
            <div class="lg:col-span-4 sticky top-28 space-y-4">
                
                <div class="rounded-2xl bg-[#151517] border border-gaspro-border p-6 shadow-2xl">
                    <h3 class="font-heading font-black text-base text-white uppercase tracking-tight pb-4 border-b border-gaspro-border">
                        Ringkasan Pesanan
                    </h3>

                    <!-- Mini Recap -->
                    <div class="py-4 space-y-2.5 border-b border-gaspro-border text-xs">
                        <template x-for="item in items" :key="item.id">
                            <div class="flex justify-between items-center text-gray-300">
                                <span class="truncate max-w-[200px]" x-text="item.name + ' (' + item.qty + 'x)'"></span>
                                <span class="font-mono text-white font-semibold" x-text="'Rp ' + (item.price * item.qty).toLocaleString('id-ID')"></span>
                            </div>
                        </template>
                    </div>

                    <!-- Kupon Diskon -->
                    <div class="pt-4 pb-2">
                        <label class="text-[11px] font-bold text-gray-400 uppercase tracking-wider block mb-1.5">
                            Kupon Promo Gaspro
                        </label>
                        <div class="flex space-x-2">
                            <input type="text" x-model="couponCode" placeholder="Kode kupon (GASPRO10)"
                                   class="flex-1 bg-[#18181B] border border-gaspro-border rounded-xl px-3 py-2 text-xs text-white placeholder-gray-500 uppercase focus:outline-none focus:border-gaspro-red">
                            <button type="button" @click="applyCoupon"
                                    class="px-4 py-2 rounded-xl bg-gaspro-surface hover:bg-gaspro-red text-white text-xs font-bold transition">
                                Pakai
                            </button>
                        </div>
                        <span class="text-[10px] text-gray-500 block mt-1">Coba gunakan kode promo: <strong>GASPRO10</strong></span>
                    </div>

                    <!-- Rincian Biaya -->
                    <div class="py-4 space-y-2 text-xs border-t border-gaspro-border mt-3">
                        <div class="flex justify-between text-gray-400">
                            <span>Total Harga Produk</span>
                            <span class="font-mono text-white" x-text="'Rp ' + subtotal.toLocaleString('id-ID')"></span>
                        </div>
                        <div class="flex justify-between text-gray-400">
                            <span>Biaya Pengiriman (<span x-text="shippingCourier"></span>)</span>
                            <span class="font-mono text-white" x-text="'Rp ' + shippingCost.toLocaleString('id-ID')"></span>
                        </div>
                        <div x-show="discount > 0" class="flex justify-between text-emerald-400 font-semibold" x-cloak>
                            <span>Diskon Kupon Promo (10%)</span>
                            <span class="font-mono" x-text="'-Rp ' + discount.toLocaleString('id-ID')"></span>
                        </div>
                    </div>

                    <!-- Total Tagihan -->
                    <div class="pt-4 border-t border-gaspro-border flex items-end justify-between">
                        <div>
                            <span class="text-xs text-gray-400 block">Total Tagihan:</span>
                            <span class="font-heading font-black text-2xl sm:text-3xl text-gaspro-red"
                                  x-text="'Rp ' + grandTotal.toLocaleString('id-ID')"></span>
                        </div>
                        <span class="text-[10px] text-gray-500">Termasuk PPN</span>
                    </div>

                    <!-- Checkout Button -->
                    <a href="{{ url('/checkout') }}" class="w-full mt-6 py-4 rounded-xl bg-gaspro-red hover:bg-gaspro-redDark text-white font-heading font-bold text-xs uppercase tracking-wider transition shadow-lg shadow-gaspro-red/30 flex items-center justify-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <span>Lanjut ke Pembayaran</span>
                    </a>

                    <!-- Trust Badges -->
                    <div class="mt-4 pt-4 border-t border-gaspro-border/60 grid grid-cols-2 gap-2 text-[10px] text-gray-400">
                        <div class="flex items-center space-x-1.5 p-2 rounded-lg bg-[#18181B]">
                            <span class="text-sm">🔒</span>
                            <span>Enkripsi 256-bit Aman</span>
                        </div>
                        <div class="flex items-center space-x-1.5 p-2 rounded-lg bg-[#18181B]">
                            <span class="text-sm">🛡️</span>
                            <span>Garansi Resmi Gaspro</span>
                        </div>
                    </div>
                </div>

                <!-- Support -->
                <div class="p-4 rounded-2xl bg-[#151517] border border-gaspro-border text-center text-xs text-gray-400">
                    <span>Butuh bantuan pemesanan? </span>
                    <a href="#" class="text-gaspro-red font-semibold hover:underline">Hubungi CS WhatsApp</a>
                </div>

            </div>

        </div>

    </main>

    <!-- ================================================================= -->
    <!-- 5. FOOTER                                                         -->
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
