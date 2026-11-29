<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout & Pembayaran QRIS - Gaspro Automotive</title>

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

    <!-- Alpine.js untuk interaktivitas form & preview bukti transfer -->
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
                <span>Gaspro Automotive Care • Pembayaran Aman Terenkripsi QRIS</span>
            </div>
            <div class="hidden md:flex items-center space-x-4">
                <a href="https://wa.me/6287713624328" target="_blank" rel="noopener noreferrer" class="hover:text-white transition">Bantuan Checkout</a>
                <span class="text-gaspro-border">|</span>
                <a href="https://wa.me/6287713624328" target="_blank" rel="noopener noreferrer" class="text-gaspro-red font-semibold hover:underline">📞 087713624328</a>
            </div>
        </div>
    </header>

    <!-- ================================================================= -->
    <!-- 2. NAVIGATION BAR (BADGE SET TO 0 BY DEFAULT)                     -->
    <!-- ================================================================= -->
    <nav x-data="{ mobileOpen: false }" class="sticky top-0 z-50 bg-gaspro-black/95 backdrop-blur-md border-b border-gaspro-border">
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

                <!-- Step Badge -->
                <div class="hidden sm:flex items-center space-x-2 text-xs font-semibold text-gray-400">
                    <span class="text-gaspro-red">1. Keranjang</span>
                    <span>→</span>
                    <span class="px-3 py-1 rounded-full bg-gaspro-red/20 text-gaspro-red border border-gaspro-red/30">
                        2. Checkout & QRIS
                    </span>
                    <span>→</span>
                    <span>3. Selesai</span>
                </div>

                <!-- Right Actions: Wishlist & Cart (Badge Default: 0) -->
                <div class="flex items-center space-x-2 sm:space-x-3">
                    
                    <!-- Wishlist (Badge set to 0) -->
                    <a href="#" class="relative p-2.5 rounded-lg bg-[#151517] border border-gaspro-border text-gray-300 hover:text-gaspro-red hover:border-gaspro-red/50 transition" title="Wishlist">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                        <span class="absolute -top-1 -right-1 w-4 h-4 bg-gaspro-red text-white text-[9px] font-bold rounded-full flex items-center justify-center">
                            0
                        </span>
                    </a>

                    <!-- Keranjang Belanja (Badge set to 0) -->
                    <a href="{{ url('/cart') }}" class="relative p-2.5 rounded-lg bg-[#151517] border border-gaspro-border text-gray-300 hover:text-gaspro-red hover:border-gaspro-red/50 transition" title="Keranjang Belanja">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        <span class="absolute -top-1 -right-1 w-4 h-4 bg-gaspro-red text-white text-[9px] font-bold rounded-full flex items-center justify-center">
                            0
                        </span>
                    </a>
                </div>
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
                <a href="{{ url('/cart') }}" class="hover:text-white transition">Keranjang Belanja</a>
                <span class="text-gaspro-border">•</span>
                <span class="text-[#F4F4F5] font-semibold">Checkout & Pembayaran QRIS</span>
            </nav>
        </div>
    </div>

    <!-- ================================================================= -->
    <!-- 4. CHECKOUT MAIN FORM & QRIS SECTION                              -->
    <!-- ================================================================= -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12" x-data="{
        shippingCost: 18000,
        shippingService: 'reguler',
        imagePreview: null,
        fileName: '',
        
        handleFileUpload(event) {
            const file = event.target.files[0];
            if (file) {
                this.fileName = file.name;
                const reader = new FileReader();
                reader.onload = (e) => {
                    this.imagePreview = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        },

        removeUpload() {
            this.imagePreview = null;
            this.fileName = '';
            document.getElementById('receipt-upload').value = '';
        }
    }">

        <!-- Page Heading -->
        <div class="mb-8">
            <h1 class="font-heading text-2xl sm:text-3xl font-black text-white uppercase tracking-tight">
                Checkout & Pembayaran QRIS
            </h1>
            <p class="text-xs sm:text-sm text-gray-400 mt-1">
                Lengkapi informasi alamat pengiriman dan lakukan transfer via QRIS resmi Gaspro.
            </p>
        </div>

        <!-- Checkout Form Container (Action to Success Page) -->
        <form action="{{ url('/checkout/success') }}" method="GET">
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- LEFT COLUMN: ALAMAT, KURIR, & QRIS (8 Cols) -->
                <div class="lg:col-span-8 space-y-6">
                    
                    <!-- SEKSI 1: FORM ALAMAT PENGIRIMAN -->
                    <div class="rounded-2xl bg-[#151517] border border-gaspro-border overflow-hidden shadow-xl">
                        <div class="p-4 sm:p-5 border-b border-gaspro-border bg-[#18181B] flex items-center space-x-3">
                            <div class="w-7 h-7 rounded-full bg-gaspro-red text-white flex items-center justify-center font-heading font-bold text-xs">
                                1
                            </div>
                            <h2 class="font-heading font-bold text-sm sm:text-base text-white uppercase tracking-tight">
                                Alamat Pengiriman
                            </h2>
                        </div>

                        <div class="p-6 space-y-4">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <!-- Nama Lengkap -->
                                <div>
                                    <label class="block text-xs font-bold text-gray-300 uppercase tracking-wider mb-1.5">
                                        Nama Lengkap <span class="text-gaspro-red">*</span>
                                    </label>
                                    <input type="text" name="name" value="Budi Santoso" required
                                           placeholder="Masukkan nama penerima..."
                                           class="w-full bg-[#18181B] border border-gaspro-border rounded-xl px-4 py-2.5 text-xs sm:text-sm text-white focus:outline-none focus:border-gaspro-red">
                                </div>

                                <!-- Nomor Telepon -->
                                <div>
                                    <label class="block text-xs font-bold text-gray-300 uppercase tracking-wider mb-1.5">
                                        Nomor Telepon / WhatsApp <span class="text-gaspro-red">*</span>
                                    </label>
                                    <input type="tel" name="phone" value="0812-3456-7890" required
                                           placeholder="0812-xxxx-xxxx"
                                           class="w-full bg-[#18181B] border border-gaspro-border rounded-xl px-4 py-2.5 text-xs sm:text-sm text-white focus:outline-none focus:border-gaspro-red">
                                </div>
                            </div>

                            <!-- Alamat Lengkap -->
                            <div>
                                <label class="block text-xs font-bold text-gray-300 uppercase tracking-wider mb-1.5">
                                    Alamat Lengkap <span class="text-gaspro-red">*</span>
                                </label>
                                <textarea name="address" rows="3" required
                                          placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan..."
                                          class="w-full bg-[#18181B] border border-gaspro-border rounded-xl px-4 py-2.5 text-xs sm:text-sm text-white focus:outline-none focus:border-gaspro-red">Jl. Raya Narogong No. 88, RT 03/RW 05, Bantar Gebang</textarea>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <!-- Kota / Kabupaten -->
                                <div>
                                    <label class="block text-xs font-bold text-gray-300 uppercase tracking-wider mb-1.5">
                                        Kota / Kabupaten <span class="text-gaspro-red">*</span>
                                    </label>
                                    <input type="text" name="city" value="Kota Bekasi" required
                                           placeholder="Contoh: Jakarta Timur / Bekasi"
                                           class="w-full bg-[#18181B] border border-gaspro-border rounded-xl px-4 py-2.5 text-xs sm:text-sm text-white focus:outline-none focus:border-gaspro-red">
                                </div>

                                <!-- Kode Pos -->
                                <div>
                                    <label class="block text-xs font-bold text-gray-300 uppercase tracking-wider mb-1.5">
                                        Kode Pos <span class="text-gaspro-red">*</span>
                                    </label>
                                    <input type="text" name="postal_code" value="17151" required
                                           placeholder="17xxx"
                                           class="w-full bg-[#18181B] border border-gaspro-border rounded-xl px-4 py-2.5 text-xs sm:text-sm text-white focus:outline-none focus:border-gaspro-red">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SEKSI 2: PILIHAN LAYANAN PENGIRIMAN -->
                    <div class="rounded-2xl bg-[#151517] border border-gaspro-border overflow-hidden shadow-xl">
                        <div class="p-4 sm:p-5 border-b border-gaspro-border bg-[#18181B] flex items-center space-x-3">
                            <div class="w-7 h-7 rounded-full bg-gaspro-red text-white flex items-center justify-center font-heading font-bold text-xs">
                                2
                            </div>
                            <h2 class="font-heading font-bold text-sm sm:text-base text-white uppercase tracking-tight">
                                Pilihan Layanan Kurir
                            </h2>
                        </div>

                        <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Layanan Reguler -->
                            <label :class="shippingService === 'reguler' ? 'border-gaspro-red bg-[#1D1D20] ring-1 ring-gaspro-red' : 'border-gaspro-border bg-[#18181B] hover:border-gray-500'"
                                   class="p-4 rounded-xl border cursor-pointer flex flex-col justify-between transition">
                                <div class="flex items-center justify-between mb-2">
                                    <div class="flex items-center space-x-2">
                                        <input type="radio" name="courier_service" value="reguler" x-model="shippingService" @change="shippingCost = 18000" class="text-gaspro-red focus:ring-gaspro-red">
                                        <span class="font-heading font-black text-sm text-white">Layanan Reguler (JNE / SiCepat)</span>
                                    </div>
                                    <span class="text-[10px] bg-gaspro-surface px-2 py-0.5 rounded text-gray-300 font-semibold">2-3 Hari</span>
                                </div>
                                <p class="text-[11px] text-gray-400 mt-1">Pengiriman standar aman dengan proteksi bubble wrap ganda.</p>
                                <span class="font-heading font-bold text-sm text-white mt-2 block">Rp 18.000</span>
                            </label>

                            <!-- Layanan Express -->
                            <label :class="shippingService === 'express' ? 'border-gaspro-red bg-[#1D1D20] ring-1 ring-gaspro-red' : 'border-gaspro-border bg-[#18181B] hover:border-gray-500'"
                                   class="p-4 rounded-xl border cursor-pointer flex flex-col justify-between transition">
                                <div class="flex items-center justify-between mb-2">
                                    <div class="flex items-center space-x-2">
                                        <input type="radio" name="courier_service" value="express" x-model="shippingService" @change="shippingCost = 32000" class="text-gaspro-red focus:ring-gaspro-red">
                                        <span class="font-heading font-black text-sm text-white">Layanan Express / Instant</span>
                                    </div>
                                    <span class="text-[10px] bg-gaspro-red/20 text-gaspro-red border border-gaspro-red/30 px-2 py-0.5 rounded font-bold">1 Hari</span>
                                </div>
                                <p class="text-[11px] text-gray-400 mt-1">Prioritas penanganan cepat tiba di hari yang sama atau esok hari.</p>
                                <span class="font-heading font-bold text-sm text-white mt-2 block">Rp 32.000</span>
                            </label>
                        </div>
                    </div>

                    <!-- SEKSI 3: PEMBAYARAN MANUAL QRIS & UPLOAD BUKTI -->
                    <div class="rounded-2xl bg-[#151517] border border-gaspro-border overflow-hidden shadow-xl">
                        <div class="p-4 sm:p-5 border-b border-gaspro-border bg-[#18181B] flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="w-7 h-7 rounded-full bg-gaspro-red text-white flex items-center justify-center font-heading font-bold text-xs">
                                    3
                                </div>
                                <h2 class="font-heading font-bold text-sm sm:text-base text-white uppercase tracking-tight">
                                    Pembayaran Manual QRIS
                                </h2>
                            </div>
                            <span class="px-2.5 py-1 rounded bg-gaspro-red/10 border border-gaspro-red/30 text-gaspro-red text-[10px] font-bold uppercase tracking-wider">
                                Bebas Biaya Layanan
                            </span>
                        </div>

                        <div class="p-6">
                            
                            <!-- Card Tampilan Barcode QRIS Gaspro -->
                            <div class="p-6 rounded-2xl bg-gradient-to-b from-[#1E1E22] to-[#121214] border border-gaspro-border mb-6">
                                <div class="flex flex-col md:flex-row items-center gap-6">
                                    
                                    <!-- Barcode QRIS Placeholder Container -->
                                    <div class="bg-white p-4 rounded-2xl shadow-xl shrink-0 flex flex-col items-center">
                                        <!-- Header Logo QRIS -->
                                        <div class="flex items-center justify-between w-full mb-2 border-b border-gray-200 pb-1">
                                            <span class="font-heading font-black text-black text-xs tracking-tighter">QRIS</span>
                                            <span class="text-[8px] font-bold text-gray-600 uppercase">Standar Pembayaran Nasional</span>
                                        </div>

                                        <!-- QR Code Graphic (SVG High-Res Vector Placeholder) -->
                                        <div class="w-48 h-48 bg-white flex items-center justify-center relative">
                                            <svg class="w-full h-full text-black" viewBox="0 0 100 100" fill="currentColor">
                                                <!-- Outer square 1 -->
                                                <rect x="5" y="5" width="26" height="26" rx="3" fill="#111111"/>
                                                <rect x="9" y="9" width="18" height="18" fill="white"/>
                                                <rect x="13" y="13" width="10" height="10" fill="#111111"/>
                                                
                                                <!-- Outer square 2 -->
                                                <rect x="69" y="5" width="26" height="26" rx="3" fill="#111111"/>
                                                <rect x="73" y="9" width="18" height="18" fill="white"/>
                                                <rect x="77" y="13" width="10" height="10" fill="#111111"/>

                                                <!-- Outer square 3 -->
                                                <rect x="5" y="69" width="26" height="26" rx="3" fill="#111111"/>
                                                <rect x="9" y="73" width="18" height="18" fill="white"/>
                                                <rect x="13" y="77" width="10" height="10" fill="#111111"/>

                                                <!-- Central Brand Badge -->
                                                <rect x="38" y="38" width="24" height="24" rx="4" fill="#C8102E"/>
                                                <text x="50" y="52" fill="white" font-size="7" font-weight="900" font-family="Montserrat" text-anchor="middle">GASPRO</text>

                                                <!-- Random QR Patterns -->
                                                <rect x="36" y="8" width="5" height="5"/>
                                                <rect x="46" y="8" width="5" height="5"/>
                                                <rect x="56" y="8" width="5" height="5"/>
                                                <rect x="36" y="18" width="8" height="4"/>
                                                <rect x="48" y="18" width="12" height="4"/>
                                                <rect x="36" y="27" width="5" height="5"/>
                                                <rect x="50" y="27" width="8" height="4"/>

                                                <rect x="8" y="36" width="5" height="5"/>
                                                <rect x="18" y="36" width="8" height="5"/>
                                                <rect x="8" y="46" width="5" height="8"/>
                                                <rect x="18" y="46" width="6" height="4"/>
                                                <rect x="27" y="42" width="6" height="6"/>

                                                <rect x="8" y="58" width="6" height="5"/>
                                                <rect x="18" y="58" width="4" height="5"/>

                                                <rect x="68" y="36" width="6" height="6"/>
                                                <rect x="78" y="36" width="5" height="5"/>
                                                <rect x="88" y="36" width="6" height="4"/>
                                                <rect x="72" y="46" width="10" height="5"/>
                                                <rect x="86" y="46" width="8" height="6"/>
                                                <rect x="68" y="56" width="6" height="6"/>
                                                <rect x="80" y="56" width="6" height="6"/>

                                                <rect x="36" y="68" width="5" height="6"/>
                                                <rect x="46" y="68" width="6" height="6"/>
                                                <rect x="56" y="68" width="8" height="4"/>
                                                <rect x="36" y="78" width="8" height="6"/>
                                                <rect x="50" y="78" width="6" height="6"/>
                                                <rect x="60" y="78" width="5" height="6"/>
                                                <rect x="38" y="88" width="6" height="6"/>
                                                <rect x="50" y="88" width="8" height="5"/>
                                                <rect x="68" y="68" width="5" height="6"/>
                                                <rect x="78" y="68" width="8" height="5"/>
                                                <rect x="72" y="78" width="6" height="6"/>
                                                <rect x="84" y="78" width="6" height="6"/>
                                                <rect x="72" y="88" width="8" height="5"/>
                                                <rect x="86" y="88" width="6" height="5"/>
                                            </svg>
                                        </div>

                                        <!-- Footer Merchant ID -->
                                        <div class="mt-2 text-center text-black">
                                            <p class="font-heading font-bold text-[11px] tracking-tight">GASPRO INDONESIA OTOMOTIF</p>
                                            <p class="text-[9px] text-gray-500 font-mono">NMID: ID1026001234567</p>
                                        </div>
                                    </div>

                                    <!-- Deskripsi & Info QRIS -->
                                    <div class="flex-1 space-y-3">
                                        <div class="flex items-center space-x-2">
                                            <span class="w-3 h-3 rounded-full bg-emerald-500 animate-pulse"></span>
                                            <span class="text-xs font-bold text-white uppercase tracking-wider">QRIS Dinamis / Statis Siap Scan</span>
                                        </div>
                                        <p class="text-xs text-gray-300 leading-relaxed">
                                            Scan barcode di samping menggunakan aplikasi perbankan m-Banking (BCA, Mandiri, BRI, BNI) atau dompet digital (GoPay, OVO, Dana, ShopeePay, LinkAja).
                                        </p>
                                        <div class="p-3 rounded-xl bg-[#151517] border border-gaspro-border text-xs space-y-1">
                                            <div class="flex justify-between text-gray-400">
                                                <span>Penerima:</span>
                                                <span class="text-white font-semibold">PT Gaspro Indonesia Sejahtera</span>
                                            </div>
                                            <div class="flex justify-between text-gray-400">
                                                <span>Biaya Transaksi:</span>
                                                <span class="text-emerald-400 font-bold">Gratis (Rp 0)</span>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <!-- Langkah-Langkah Pembayaran Scan QRIS -->
                            <div class="mb-6 space-y-3">
                                <h3 class="font-heading font-bold text-xs uppercase tracking-wider text-gray-300">
                                    Petunjuk Pembayaran:
                                </h3>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs text-gray-400">
                                    <div class="p-3 rounded-xl bg-[#18181B] border border-gaspro-border flex items-start space-x-2.5">
                                        <span class="w-5 h-5 rounded-full bg-gaspro-red/20 text-gaspro-red font-bold flex items-center justify-center shrink-0 text-[10px]">1</span>
                                        <span>Buka aplikasi m-Banking atau e-wallet pilihan Anda.</span>
                                    </div>
                                    <div class="p-3 rounded-xl bg-[#18181B] border border-gaspro-border flex items-start space-x-2.5">
                                        <span class="w-5 h-5 rounded-full bg-gaspro-red/20 text-gaspro-red font-bold flex items-center justify-center shrink-0 text-[10px]">2</span>
                                        <span>Pilih menu <strong>Scan QR / Bayar</strong> lalu arahkan ke barcode.</span>
                                    </div>
                                    <div class="p-3 rounded-xl bg-[#18181B] border border-gaspro-border flex items-start space-x-2.5">
                                        <span class="w-5 h-5 rounded-full bg-gaspro-red/20 text-gaspro-red font-bold flex items-center justify-center shrink-0 text-[10px]">3</span>
                                        <span>Ketik nominal tagihan tepat sesuai <strong>Total Tagihan</strong>.</span>
                                    </div>
                                    <div class="p-3 rounded-xl bg-[#18181B] border border-gaspro-border flex items-start space-x-2.5">
                                        <span class="w-5 h-5 rounded-full bg-gaspro-red/20 text-gaspro-red font-bold flex items-center justify-center shrink-0 text-[10px]">4</span>
                                        <span>Simpan tangkapan layar (screenshot) bukti transfer sukses.</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Form Input Upload Bukti Transfer -->
                            <div class="pt-5 border-t border-gaspro-border">
                                <label class="block text-xs font-bold text-gray-300 uppercase tracking-wider mb-2">
                                    Upload Bukti Transfer QRIS <span class="text-gaspro-red">*</span>
                                </label>

                                <div class="border-2 border-dashed border-gaspro-border hover:border-gaspro-red/60 rounded-2xl p-6 text-center bg-[#18181B] transition">
                                    
                                    <!-- Upload Placeholder Button -->
                                    <div x-show="!imagePreview">
                                        <svg class="w-10 h-10 text-gray-500 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <p class="text-xs text-gray-300 font-semibold mb-1">
                                            Klik untuk memilih foto bukti transfer
                                        </p>
                                        <p class="text-[10px] text-gray-500 mb-3">Format JPG, PNG, atau WEBP (Maks. 5 MB)</p>
                                        
                                        <input type="file" id="receipt-upload" accept="image/*" @change="handleFileUpload" class="hidden">
                                        <label for="receipt-upload" class="inline-block px-4 py-2 rounded-xl bg-gaspro-surface hover:bg-gaspro-red text-white text-xs font-bold uppercase tracking-wider cursor-pointer transition">
                                            Pilih Berkas Foto
                                        </label>
                                    </div>

                                    <!-- Upload Image Preview -->
                                    <div x-show="imagePreview" x-cloak class="flex flex-col items-center">
                                        <div class="relative max-w-xs rounded-xl overflow-hidden border border-gaspro-border shadow-lg mb-3">
                                            <img :src="imagePreview" alt="Bukti Transfer Preview" class="w-full h-44 object-cover">
                                            <button type="button" @click="removeUpload" class="absolute top-2 right-2 p-1.5 bg-black/70 hover:bg-gaspro-red text-white rounded-lg transition" title="Hapus foto">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            </button>
                                        </div>
                                        <span class="text-xs text-emerald-400 font-semibold flex items-center space-x-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            <span x-text="fileName"></span>
                                        </span>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>

                </div>

                <!-- RIGHT COLUMN: STICKY ORDER SUMMARY (4 Cols) -->
                <div class="lg:col-span-4 sticky top-28 space-y-4">
                    
                    <div class="rounded-2xl bg-[#151517] border border-gaspro-border p-6 shadow-2xl">
                        
                        <h3 class="font-heading font-black text-base text-white uppercase tracking-tight pb-4 border-b border-gaspro-border">
                            Ringkasan Pesanan
                        </h3>

                        <!-- Item Belanja Mini Recap -->
                        <div class="py-4 space-y-3 border-b border-gaspro-border text-xs">
                            <div class="flex justify-between items-start text-gray-300">
                                <div>
                                    <span class="font-bold text-white block">Gaspro Super Coolant 1L</span>
                                    <span class="text-[11px] text-gray-500">2 botol x Rp 45.000</span>
                                </div>
                                <span class="font-mono text-white font-semibold">Rp 90.000</span>
                            </div>
                            <div class="flex justify-between items-start text-gray-300">
                                <div>
                                    <span class="font-bold text-white block">Gaspro Carburetor Cleaner 400ml</span>
                                    <span class="text-[11px] text-gray-500">1 botol x Rp 35.000</span>
                                </div>
                                <span class="font-mono text-white font-semibold">Rp 35.000</span>
                            </div>
                        </div>

                        <!-- Rincian Biaya -->
                        <div class="py-4 space-y-2.5 text-xs border-b border-gaspro-border">
                            <div class="flex justify-between text-gray-400">
                                <span>Subtotal Produk</span>
                                <span class="font-mono text-white">Rp 125.000</span>
                            </div>
                            <div class="flex justify-between text-gray-400">
                                <span>Biaya Pengiriman (<span x-text="shippingService === 'express' ? 'Express' : 'Reguler'"></span>)</span>
                                <span class="font-mono text-white" x-text="'Rp ' + shippingCost.toLocaleString('id-ID')"></span>
                            </div>
                            <div class="flex justify-between text-gray-400">
                                <span>Metode Pembayaran</span>
                                <span class="font-bold text-gaspro-red">QRIS Manual</span>
                            </div>
                        </div>

                        <!-- Total Tagihan -->
                        <div class="pt-4 flex items-end justify-between">
                            <div>
                                <span class="text-xs text-gray-400 block">Total Tagihan:</span>
                                <span class="font-heading font-black text-2xl sm:text-3xl text-gaspro-red"
                                      x-text="'Rp ' + (125000 + shippingCost).toLocaleString('id-ID')">
                                    Rp 143.000
                                </span>
                            </div>
                            <span class="text-[10px] text-gray-500">Termasuk PPN</span>
                        </div>

                        <!-- Tombol Konfirmasi Pembayaran -->
                        <button type="submit"
                                class="w-full mt-6 py-4 rounded-xl bg-gaspro-red hover:bg-gaspro-redDark text-white font-heading font-bold text-xs uppercase tracking-wider transition shadow-lg shadow-gaspro-red/30 flex items-center justify-center space-x-2 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Konfirmasi Pembayaran</span>
                        </button>

                        <!-- Trust Seal -->
                        <div class="mt-4 pt-4 border-t border-gaspro-border/60 text-center">
                            <p class="text-[10px] text-gray-500">
                                🔒 Pesanan Anda akan segera diverifikasi oleh tim admin setelah bukti pembayaran diunggah.
                            </p>
                        </div>

                    </div>

                    <!-- Bantuan Pembayaran -->
                    <div class="p-4 rounded-2xl bg-[#151517] border border-gaspro-border text-center text-xs text-gray-400">
                        <span>Mengalami kendala scan barcode? </span>
                        <a href="https://wa.me/6287713624328" target="_blank" rel="noopener noreferrer" class="text-gaspro-red font-semibold hover:underline">Chat WhatsApp Admin (087713624328)</a>
                    </div>

                </div>

            </div>

        </form>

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
                <span class="text-gray-500 text-xs ml-2">© 2026 PT. Gaspro Indonesia Sejahtera, Ruko CC, PGA 2 No.27 Blok A1, RT.003/RW.014, Karang Mulya, Kec. Karang Tengah, Kota Tangerang, Banten 15157.</span>
            </div>
            <div class="flex space-x-6 text-xs">
                <a href="{{ url('/') }}" class="hover:text-white">Home</a>
                <a href="{{ url('/cart') }}" class="hover:text-white">Keranjang</a>
                <a href="{{ url('/checkout') }}" class="hover:text-white">Checkout</a>
            </div>
        </div>
    </footer>

</body>
</html>
