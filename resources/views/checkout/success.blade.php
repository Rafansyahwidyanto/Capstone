<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pesanan - Gaspro Automotive</title>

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

    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, h5, h6, .font-heading { font-family: 'Montserrat', sans-serif; }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #111111; }
        ::-webkit-scrollbar-thumb { background: #C8102E; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #A00D25; }
    </style>
</head>
<body class="bg-gaspro-black text-gray-100 antialiased selection:bg-gaspro-red selection:text-white min-h-screen flex flex-col justify-between">

    <!-- ================================================================= -->
    <!-- 1. NAVIGATION BAR (BADGE SET TO 0 BY DEFAULT)                     -->
    <!-- ================================================================= -->
    <nav class="sticky top-0 z-50 bg-gaspro-black/95 backdrop-blur-md border-b border-gaspro-border">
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

                <!-- Right Actions: Wishlist & Cart (Badge Default: 0) -->
                <div class="flex items-center space-x-3">
                    <a href="#" class="relative p-2.5 rounded-lg bg-[#151517] border border-gaspro-border text-gray-300 hover:text-gaspro-red transition" title="Wishlist">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                        <span class="absolute -top-1 -right-1 w-4 h-4 bg-gaspro-red text-white text-[9px] font-bold rounded-full flex items-center justify-center">
                            0
                        </span>
                    </a>

                    <a href="{{ url('/cart') }}" class="relative p-2.5 rounded-lg bg-[#151517] border border-gaspro-border text-gray-300 hover:text-gaspro-red transition" title="Keranjang Belanja">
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
    <!-- 2. ORDER SUCCESS & VERIFICATION STATUS CONTENT                    -->
    <!-- ================================================================= -->
    <main class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16 flex-1 w-full">
        
        <div class="rounded-3xl bg-[#151517] border border-gaspro-border p-6 sm:p-10 shadow-2xl text-center relative overflow-hidden">
            
            <!-- Ambient Top Glow -->
            <div class="absolute -top-20 left-1/2 -translate-x-1/2 w-72 h-72 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>

            <!-- Icon Status (Animated Hourglass / Clock) -->
            <div class="w-20 h-20 mx-auto rounded-3xl bg-amber-500/10 border border-amber-500/30 flex items-center justify-center text-4xl mb-6 relative">
                <span class="animate-bounce">⏳</span>
                <span class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-amber-500 animate-ping"></span>
            </div>

            <!-- Status Badge -->
            <div class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-400 text-xs font-bold uppercase tracking-wider mb-4">
                <span>⚡ Menunggu Verifikasi Manual Pembayaran</span>
            </div>

            <!-- Main Heading -->
            <h1 class="font-heading text-2xl sm:text-3xl font-black text-white uppercase tracking-tight">
                Pesanan Berhasil Dibuat!
            </h1>
            <p class="text-xs sm:text-sm text-gray-400 max-w-md mx-auto mt-2 leading-relaxed">
                Bukti transfer pembayaran QRIS Anda telah berhasil diunggah dan sedang dalam antrean verifikasi tim admin Gaspro.
            </p>

            <!-- Order Number Banner -->
            <div class="my-6 p-4 rounded-2xl bg-[#18181B] border border-gaspro-border max-w-md mx-auto">
                <span class="text-[10px] text-gray-500 uppercase tracking-widest block font-bold">Nomor Pesanan</span>
                <span class="font-mono font-black text-lg sm:text-xl text-gaspro-red tracking-wider">#GSP-20261103-001</span>
            </div>

            <!-- Order Details Summary Table -->
            <div class="max-w-md mx-auto text-left rounded-2xl bg-[#121214] border border-gaspro-border p-5 text-xs space-y-3 mb-8">
                <div class="flex justify-between border-b border-gaspro-border/70 pb-2">
                    <span class="text-gray-400">Waktu Pemesanan</span>
                    <span class="text-white font-medium">03 November 2026, 21:40 WIB</span>
                </div>
                <div class="flex justify-between border-b border-gaspro-border/70 pb-2">
                    <span class="text-gray-400">Metode Pembayaran</span>
                    <span class="text-white font-bold">QRIS Manual (Scan Barcode)</span>
                </div>
                <div class="flex justify-between border-b border-gaspro-border/70 pb-2">
                    <span class="text-gray-400">Layanan Kurir</span>
                    <span class="text-white font-medium">JNE Regular (2-3 Hari)</span>
                </div>
                <div class="flex justify-between border-b border-gaspro-border/70 pb-2">
                    <span class="text-gray-400">Penerima</span>
                    <span class="text-white font-medium">Budi Santoso (0812-3456-7890)</span>
                </div>
                <div class="flex justify-between pt-1 text-sm">
                    <span class="text-gray-300 font-bold">Total Pembayaran</span>
                    <span class="font-heading font-black text-gaspro-red text-base">Rp 143.000</span>
                </div>
            </div>

            <!-- Verification Notice Box -->
            <div class="max-w-md mx-auto p-4 rounded-xl bg-[#18181B] border border-amber-500/20 text-xs text-left flex items-start space-x-3 mb-8">
                <span class="text-xl">ℹ️</span>
                <div class="text-gray-300 leading-relaxed text-[11px]">
                    <p class="font-bold text-white mb-0.5">Estimasi Waktu Verifikasi:</p>
                    <p>Proses pengecekan manual membutuhkan waktu <strong>5 – 15 menit</strong> pada jam operasional (08.00 - 21.00 WIB). Konfirmasi dan nomor resi pengiriman akan dikirimkan otomatis via WhatsApp.</p>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="max-w-md mx-auto flex flex-col sm:flex-row gap-3">
                <a href="{{ url('/') }}"
                   class="flex-1 py-3.5 px-6 rounded-xl bg-gaspro-red hover:bg-gaspro-redDark text-white font-heading font-bold text-xs uppercase tracking-wider transition shadow-lg shadow-gaspro-red/25 flex items-center justify-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Kembali ke Beranda</span>
                </a>

                <a href="{{ url('/cart') }}"
                   class="flex-1 py-3.5 px-6 rounded-xl bg-gaspro-surface hover:bg-[#2A2A2E] text-white border border-gaspro-border font-heading font-bold text-xs uppercase tracking-wider transition flex items-center justify-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    <span>Lihat Pesanan Saya</span>
                </a>
            </div>

            <!-- Help Contact -->
            <div class="mt-8 text-center text-xs text-gray-500">
                <span>Punya pertanyaan mengenai pesanan? </span>
                <a href="https://wa.me/6287713624328" target="_blank" rel="noopener noreferrer" class="text-gaspro-red font-semibold hover:underline">Hubungi Layanan Bantuan WhatsApp (087713624328)</a>
            </div>

        </div>

    </main>

    <!-- ================================================================= -->
    <!-- 3. FOOTER                                                         -->
    <!-- ================================================================= -->
    <footer class="bg-black border-t border-gaspro-border text-gray-400 text-xs py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center gap-3 text-[11px] text-gray-500">
            <p>© 2026 PT. Gaspro Indonesia Sejahtera, Ruko CC, PGA 2 No.27 Blok A1, RT.003/RW.014, Karang Mulya, Kec. Karang Tengah, Kota Tangerang, Banten 15157.</p>
            <div class="flex space-x-4">
                <a href="{{ url('/') }}" class="hover:text-gray-300">Beranda</a>
                <a href="{{ url('/cart') }}" class="hover:text-gray-300">Keranjang</a>
                <a href="{{ url('/checkout') }}" class="hover:text-gray-300">Checkout</a>
            </div>
        </div>
    </footer>

</body>
</html>
