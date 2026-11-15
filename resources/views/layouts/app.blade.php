<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gaspro Automotive Care') - Solusi Perawatan Otomotif Terpercaya</title>
    
    <!-- Dark Mode Pre-render Script -->
    <script>
        if (localStorage.getItem('gaspro_theme') === 'dark' || (!('gaspro_theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Montserrat:wght@700;800;900&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind CSS CDN with Dark Mode Class Strategy -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        gaspro: {
                            red: '#C8102E',
                            darkred: '#9B0B22',
                            black: '#111111',
                            charcoal: '#1A1A1A',
                            gray: '#2B2B2B',
                            lightgray: '#F8F9FA'
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Montserrat', 'Inter', 'sans-serif']
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            transition: background-color 0.2s ease, color 0.2s ease;
        }
        .gaspro-gradient {
            background: linear-gradient(135deg, #111111 0%, #1f1f1f 100%);
        }
        [x-cloak] { display: none !important; }
    </style>
    @stack('styles')
</head>
<body class="bg-[#F8F9FA] dark:bg-[#0D0D0E] text-[#111111] dark:text-neutral-100 min-h-screen flex flex-col antialiased">

    <!-- Top Mini Announcement Bar -->
    <div class="bg-[#111111] text-neutral-300 text-xs py-2 px-4 border-b border-neutral-800">
        <div class="max-w-7xl mx-auto flex flex-wrap justify-between items-center gap-2">
            <div class="flex items-center gap-2">
                <span class="inline-block w-2 h-2 rounded-full bg-[#C8102E] animate-pulse"></span>
                <span>Gaspro Automotive Care • PT. Gaspro Indonesia Sejahtera</span>
            </div>
            
            <div class="flex items-center gap-3 sm:gap-4">
                <!-- Simulasi Status Login Toggle -->
                <button type="button" onclick="GasproStore.toggleAuthSimulation()" class="hover:text-white transition flex items-center gap-1.5 text-[11px] bg-neutral-800/80 hover:bg-neutral-800 px-2 py-0.5 rounded border border-neutral-700" title="Klik untuk simulasi status login">
                    <span id="auth-status-indicator" class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                    <span id="auth-status-text">Simulasi: Belum Login</span>
                </button>

                <a href="{{ route('b2b') }}" class="hover:text-white transition hidden sm:flex items-center gap-1.5">
                    <i class="fa-solid fa-industry text-[11px] text-[#C8102E]"></i>
                    <span>Layanan Maklon B2B</span>
                </a>
                
                <span class="text-neutral-700 hidden sm:inline">|</span>
                
                <!-- Admin Panel Link (Direct to Admin Login) -->
                <a href="{{ route('admin.login') }}" class="text-neutral-400 hover:text-white transition flex items-center gap-1.5 font-medium">
                    <i class="fa-solid fa-lock text-[10px] text-[#C8102E]"></i>
                    <span>Admin Panel ↗</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <header class="bg-white dark:bg-[#161618] border-b border-neutral-200 dark:border-neutral-800 sticky top-0 z-50 shadow-sm transition-colors">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20 gap-3 sm:gap-4">
                
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0 group">
                    <div class="w-10 h-10 rounded-lg bg-[#C8102E] flex items-center justify-center text-white font-black text-xl shadow-md shadow-red-900/30 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-bolt"></i>
                    </div>
                    <div>
                        <span class="block font-black text-2xl tracking-tight text-[#111111] dark:text-white font-heading group-hover:text-[#C8102E] transition-colors">GASPRO</span>
                        <span class="block text-[10px] font-bold tracking-widest text-[#C8102E] uppercase -mt-1">Automotive Care</span>
                    </div>
                </a>

                <!-- Search Bar — tanpa label "Kategori", dengan dropdown rekomendasi -->
                <div class="hidden md:flex flex-1 max-w-md lg:max-w-lg mx-3 sm:mx-6 relative" id="navbar-search-wrapper">
                    <form action="{{ route('products.index') }}" method="GET" class="w-full flex items-center h-10 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 focus-within:border-[#C8102E] focus-within:ring-1 focus-within:ring-[#C8102E] overflow-visible transition" autocomplete="off">
                        <input
                            type="text"
                            id="navbar-search-input"
                            name="search"
                            placeholder="Cari Coolant, Degreaser, Polish..."
                            class="w-full px-4 py-1.5 text-xs bg-transparent outline-none text-neutral-800 dark:text-neutral-100 placeholder-neutral-400 rounded-l-lg"
                            onfocus="showSearchDropdown()"
                            oninput="onSearchInput(this.value)"
                            onkeydown="if(event.key==='Escape')hideSearchDropdown()"
                            autocomplete="off"
                        >
                        <button type="submit" class="h-full px-3.5 bg-[#C8102E] hover:bg-[#9B0B22] text-white transition text-xs shrink-0 flex items-center justify-center cursor-pointer rounded-r-lg">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </form>
                    <!-- Search Dropdown -->
                    <div id="search-dropdown" class="hidden absolute top-11 left-0 right-0 bg-white dark:bg-[#1a1a1c] border border-neutral-200 dark:border-neutral-700 rounded-xl shadow-xl z-50 overflow-hidden max-h-80 overflow-y-auto">
                        <!-- Popular Suggestions (shown when input is empty) -->
                        <div id="search-popular" class="p-3">
                            <p class="text-[10px] font-bold text-neutral-400 uppercase tracking-wider px-2 pb-2">Pencarian Populer</p>
                            <div class="space-y-0.5">
                                @foreach(['Radiator Coolant','Injector Cleaner','Brake Part Cleaner','Carbon Cleaner','Anti Tikus'] as $q)
                                <button type="button" onclick="fillSearch('{{ $q }}')"
                                    class="w-full text-left px-3 py-2 rounded-lg text-xs text-neutral-700 dark:text-neutral-300 hover:bg-neutral-100 dark:hover:bg-neutral-800 flex items-center gap-2 transition">
                                    <i class="fa-solid fa-magnifying-glass text-[10px] text-neutral-400"></i>
                                    {{ $q }}
                                </button>
                                @endforeach
                            </div>
                        </div>
                        <!-- Live Results (shown while typing) -->
                        <div id="search-live-results" class="hidden"></div>
                    </div>
                </div>

                <!-- Navigation Links & User Actions -->
                <div class="flex items-center gap-2 sm:gap-4">
                    
                    <!-- Nav Menu Links -->
                    <nav class="hidden lg:flex items-center gap-6 text-sm font-semibold text-neutral-700 dark:text-neutral-300 mr-2">
                        <a href="{{ route('home') }}" class="hover:text-[#C8102E] dark:hover:text-[#C8102E] transition {{ request()->routeIs('home') ? 'text-[#C8102E] dark:text-[#C8102E] font-bold' : '' }}">Beranda</a>
                        <a href="{{ route('products.index') }}" class="hover:text-[#C8102E] dark:hover:text-[#C8102E] transition {{ request()->routeIs('products.*') ? 'text-[#C8102E] dark:text-[#C8102E] font-bold' : '' }}">Katalog Produk</a>
                        <a href="{{ route('home') }}#product-knowledge" onclick="smoothScrollToProductKnowledge(event)" class="hover:text-[#C8102E] dark:hover:text-[#C8102E] transition">Product Knowledge</a>
                        <a href="{{ route('b2b') }}" class="hover:text-[#C8102E] dark:hover:text-[#C8102E] transition {{ request()->routeIs('b2b') ? 'text-[#C8102E] dark:text-[#C8102E] font-bold' : '' }}">B2B / OEM</a>
                    </nav>

                    <!-- Dark Mode / Light Mode Interactive Toggle Button -->
                    <button type="button" id="theme-toggle-btn" onclick="toggleDarkMode()" title="Ganti Mode Gelap / Terang" class="p-2.5 rounded-full text-neutral-600 dark:text-neutral-300 hover:text-[#C8102E] dark:hover:text-[#C8102E] hover:bg-neutral-100 dark:hover:bg-neutral-800 transition">
                        <i id="theme-icon" class="fa-solid fa-moon text-lg"></i>
                    </button>

                    <!-- Wishlist Icon Button with Dynamic Badge -->
                    <a href="{{ route('wishlist') }}" title="Wishlist / Favorit" class="relative p-2.5 rounded-full text-neutral-700 dark:text-neutral-300 hover:text-[#C8102E] dark:hover:text-[#C8102E] hover:bg-neutral-100 dark:hover:bg-neutral-800 transition {{ request()->routeIs('wishlist') ? 'text-[#C8102E] dark:text-[#C8102E] bg-red-50 dark:bg-red-950/30' : '' }}">
                        <i class="fa-regular fa-heart text-xl"></i>
                        <span class="gaspro-wishlist-badge absolute top-1 right-1 min-w-[18px] h-[18px] px-1 bg-[#C8102E] text-white text-[10px] font-bold rounded-full flex items-center justify-center shadow-sm">2</span>
                    </a>

                    <!-- Cart Icon Button with Dynamic Badge -->
                    <a href="{{ route('cart') }}" title="Keranjang Belanja" class="relative p-2.5 rounded-full text-neutral-700 dark:text-neutral-300 hover:text-[#C8102E] dark:hover:text-[#C8102E] hover:bg-neutral-100 dark:hover:bg-neutral-800 transition {{ request()->routeIs('cart') ? 'text-[#C8102E] dark:text-[#C8102E] bg-red-50 dark:bg-red-950/30' : '' }}">
                        <i class="fa-solid fa-cart-shopping text-xl"></i>
                        <span class="gaspro-cart-badge absolute top-1 right-1 min-w-[18px] h-[18px] px-1 bg-[#C8102E] text-white text-[10px] font-bold rounded-full flex items-center justify-center shadow-sm">3</span>
                    </a>

                    <div class="h-6 w-px bg-neutral-300 dark:bg-neutral-700 hidden sm:block"></div>

                    <!-- User Account / Auth Dynamic UI -->
                    <div id="auth-buttons-container" class="flex items-center gap-2">
                        <!-- Logged In UI (Hidden by default, shown via JS if gaspro_logged_in is true) -->
                        <div id="user-logged-in-box" class="hidden items-center gap-2">
                            <!-- User dropdown -->
                            <div class="relative" id="user-dropdown-wrapper">
                                <button type="button" onclick="toggleUserDropdown()" class="flex items-center gap-2 px-3 py-1.5 rounded-lg border border-neutral-300 dark:border-neutral-700 hover:border-[#C8102E] text-xs font-semibold text-neutral-800 dark:text-neutral-200 transition">
                                    <div class="w-5 h-5 rounded-full bg-[#C8102E] text-white flex items-center justify-center text-[10px] font-bold">R</div>
                                    <span class="hidden md:inline">Rizky P.</span>
                                    <i class="fa-solid fa-chevron-down text-[9px] text-neutral-400"></i>
                                </button>
                                <!-- Dropdown menu -->
                                <div id="user-dropdown-menu" class="hidden absolute right-0 top-10 w-52 bg-white dark:bg-[#1a1a1c] border border-neutral-200 dark:border-neutral-700 rounded-xl shadow-xl z-50 overflow-hidden py-1">
                                    <a href="{{ route('user.profile') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs text-neutral-700 dark:text-neutral-300 hover:bg-neutral-50 dark:hover:bg-neutral-800 transition">
                                        <i class="fa-solid fa-user w-3.5 text-center text-[#C8102E]"></i>
                                        Profil Saya
                                    </a>
                                    <a href="{{ route('wishlist') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs text-neutral-700 dark:text-neutral-300 hover:bg-neutral-50 dark:hover:bg-neutral-800 transition">
                                        <i class="fa-regular fa-heart w-3.5 text-center text-[#C8102E]"></i>
                                        Wishlist Favorit
                                    </a>
                                    <a href="{{ route('cart') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs text-neutral-700 dark:text-neutral-300 hover:bg-neutral-50 dark:hover:bg-neutral-800 transition">
                                        <i class="fa-solid fa-cart-shopping w-3.5 text-center text-[#C8102E]"></i>
                                        Keranjang Belanja
                                    </a>
                                    <!-- Admin panel link (shown when user is admin) -->
                                    <div id="admin-nav-link" class="{{ (Auth::guard('admin')->check() || (Auth::guard('web')->check() && in_array(strtolower(Auth::guard('web')->user()->role ?? ''), ['admin', 'administrator']))) ? '' : 'hidden' }}">
                                        <div class="border-t border-neutral-100 dark:border-neutral-800 my-1"></div>
                                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-bold text-[#C8102E] hover:bg-red-50 dark:hover:bg-red-950/30 transition">
                                            <i class="fa-solid fa-shield-halved w-3.5 text-center"></i>
                                            Dashboard Admin ↗
                                        </a>
                                    </div>
                                    <div class="border-t border-neutral-100 dark:border-neutral-800 my-1"></div>
                                    <button type="button" onclick="GasproStore.setLoggedIn(false); document.getElementById('user-dropdown-menu').classList.add('hidden')" class="w-full flex items-center gap-2.5 px-4 py-2.5 text-xs text-neutral-500 dark:text-neutral-400 hover:bg-neutral-50 dark:hover:bg-neutral-800 transition">
                                        <i class="fa-solid fa-arrow-right-from-bracket w-3.5 text-center"></i>
                                        Keluar / Logout
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Logged Out UI (Shown by default) -->
                        <div id="user-logged-out-box" class="flex items-center gap-2">
                            <a href="{{ route('auth.login') }}" onclick="GasproStore.setLoggedIn(true)" class="px-3.5 py-1.5 rounded-lg bg-[#111111] hover:bg-black text-white text-xs font-semibold transition">
                                Masuk
                            </a>
                            <a href="{{ route('auth.register') }}" class="hidden md:inline-flex px-3.5 py-1.5 rounded-lg bg-[#C8102E] hover:bg-[#9B0B22] text-white text-xs font-semibold transition shadow-sm">
                                Daftar
                            </a>
                        </div>
                    </div>

                </div>

            </div>
        </div>

        <!-- Mobile Sub-Menu -->
        <div class="lg:hidden border-t border-neutral-200 dark:border-neutral-800 bg-neutral-50 dark:bg-[#121214] px-4 py-2.5 flex items-center justify-around text-xs font-semibold text-neutral-700 dark:text-neutral-300">
            <a href="{{ route('home') }}" class="hover:text-[#C8102E] {{ request()->routeIs('home') ? 'text-[#C8102E]' : '' }}">Beranda</a>
            <a href="{{ route('products.index') }}" class="hover:text-[#C8102E] {{ request()->routeIs('products.*') ? 'text-[#C8102E]' : '' }}">Katalog</a>
            <a href="{{ route('b2b') }}" class="hover:text-[#C8102E] {{ request()->routeIs('b2b') ? 'text-[#C8102E]' : '' }}">B2B</a>
            <a href="{{ route('wishlist') }}" class="hover:text-[#C8102E] flex items-center gap-1 {{ request()->routeIs('wishlist') ? 'text-[#C8102E]' : '' }}">
                <span>Favorit</span>
                <span class="gaspro-wishlist-badge text-[10px] bg-[#C8102E] text-white rounded-full px-1.5 py-0.2">2</span>
            </a>
            <a href="{{ route('user.profile') }}" class="hover:text-[#C8102E] {{ request()->routeIs('user.profile') ? 'text-[#C8102E]' : '' }}">Profil</a>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Global Floating Toast Notification -->
    <div id="gaspro-toast" class="fixed bottom-6 right-6 z-50 transform translate-y-24 opacity-0 transition-all duration-300 pointer-events-none max-w-sm">
        <div id="gaspro-toast-card" class="bg-[#111111] text-white p-4 rounded-2xl shadow-2xl border-2 border-[#C8102E] flex items-center gap-3.5">
            <div id="gaspro-toast-icon-box" class="w-9 h-9 rounded-xl bg-[#C8102E] flex items-center justify-center text-white text-base shrink-0">
                <i id="gaspro-toast-icon" class="fa-solid fa-check"></i>
            </div>
            <div>
                <div class="text-xs font-bold text-white uppercase tracking-wider">Gaspro Ecommerce</div>
                <div id="gaspro-toast-msg" class="text-xs text-neutral-300 font-medium mt-0.5">Berhasil ditambahkan ke keranjang!</div>
            </div>
        </div>
    </div>

    <!-- Modal Simulasi Perlindungan Login (Auth Guard Popup) -->
    <div id="login-prompt-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm hidden">
        <div class="bg-white dark:bg-[#1A1A1C] border border-neutral-200 dark:border-neutral-800 rounded-2xl p-6 max-w-md w-full shadow-2xl space-y-4 animate-in fade-in zoom-in duration-200">
            <div class="w-12 h-12 rounded-xl bg-red-100 dark:bg-red-950/40 text-[#C8102E] flex items-center justify-center text-2xl mx-auto">
                <i class="fa-solid fa-lock"></i>
            </div>
            <div class="text-center space-y-1">
                <h3 class="text-lg font-bold text-neutral-900 dark:text-white">Harap Login Terlebih Dahulu</h3>
                <p class="text-xs text-neutral-500 dark:text-neutral-400">
                    Anda perlu masuk ke akun Gaspro untuk menambahkan produk ke keranjang belanja atau menyimpan ke daftar favorit.
                </p>
            </div>
            <div class="flex flex-col gap-2 pt-2">
                <button type="button" onclick="GasproStore.simulateQuickLogin()" class="w-full py-2.5 rounded-xl bg-[#C8102E] hover:bg-[#9B0B22] text-white text-xs font-bold transition flex items-center justify-center gap-2 shadow-sm">
                    <i class="fa-solid fa-right-to-bracket"></i>
                    <span>Masuk Otomatis (Simulasi Demo)</span>
                </button>
                <a href="{{ route('auth.login') }}" class="w-full py-2.5 rounded-xl bg-neutral-900 hover:bg-black text-white text-xs font-bold text-center transition">
                    Buka Halaman Login (/login)
                </a>
                <button type="button" onclick="document.getElementById('login-prompt-modal').classList.add('hidden')" class="w-full py-2 text-neutral-500 hover:text-neutral-700 dark:text-neutral-400 dark:hover:text-neutral-200 text-xs font-semibold transition">
                    Batal
                </button>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-[#111111] text-white pt-14 pb-8 border-t-4 border-[#C8102E] mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8 pb-12 border-b border-neutral-800">
                
                <!-- Col 1: Brand Info -->
                <div class="lg:col-span-2">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-9 h-9 rounded-lg bg-[#C8102E] flex items-center justify-center text-white font-black text-lg">
                            <i class="fa-solid fa-bolt"></i>
                        </div>
                        <div>
                            <span class="block font-black text-2xl tracking-tight text-white font-heading">GASPRO</span>
                            <span class="block text-[10px] font-bold tracking-widest text-[#C8102E] uppercase -mt-1">Automotive Care</span>
                        </div>
                    </div>
                    <p class="text-neutral-400 text-sm leading-relaxed mb-4 max-w-sm">
                        Profil perusahaan: PT. Gaspro Indonesia Sejahtera adalah produsen chemical perawatan otomotif terkemuka dengan formula berteknologi tinggi untuk perlindungan mesin dan radiator.
                    </p>
                    <div class="flex items-center gap-3 text-neutral-400 text-sm">
                        <a href="#" class="w-8 h-8 rounded-full bg-neutral-800 hover:bg-[#C8102E] hover:text-white flex items-center justify-center transition"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="w-8 h-8 rounded-full bg-neutral-800 hover:bg-[#C8102E] hover:text-white flex items-center justify-center transition"><i class="fa-brands fa-whatsapp"></i></a>
                        <a href="#" class="w-8 h-8 rounded-full bg-neutral-800 hover:bg-[#C8102E] hover:text-white flex items-center justify-center transition"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="w-8 h-8 rounded-full bg-neutral-800 hover:bg-[#C8102E] hover:text-white flex items-center justify-center transition"><i class="fa-brands fa-youtube"></i></a>
                    </div>
                </div>

                <!-- Col 2: Navigasi Cepat -->
                <div>
                    <h4 class="text-white font-bold text-sm tracking-wider uppercase mb-4 text-[#C8102E]">Navigasi</h4>
                    <ul class="space-y-2.5 text-sm text-neutral-400">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition flex items-center gap-1.5"><i class="fa-solid fa-chevron-right text-[10px] text-[#C8102E]"></i> Home</a></li>
                        <li><a href="{{ route('products.index') }}" class="hover:text-white transition flex items-center gap-1.5"><i class="fa-solid fa-chevron-right text-[10px] text-[#C8102E]"></i> Products</a></li>
                        <li><a href="{{ route('home') }}#product-knowledge" class="hover:text-white transition flex items-center gap-1.5"><i class="fa-solid fa-chevron-right text-[10px] text-[#C8102E]"></i> Product Knowledge</a></li>
                        <li><a href="{{ route('b2b') }}" class="hover:text-white transition flex items-center gap-1.5"><i class="fa-solid fa-chevron-right text-[10px] text-[#C8102E]"></i> B2B / Private Label</a></li>
                        <li><a href="{{ route('wishlist') }}" class="hover:text-white transition flex items-center gap-1.5"><i class="fa-solid fa-chevron-right text-[10px] text-[#C8102E]"></i> Wishlist</a></li>
                    </ul>
                </div>

                <!-- Col 3: Akun & Keanggotaan -->
                <div>
                    <h4 class="text-white font-bold text-sm tracking-wider uppercase mb-4 text-[#C8102E]">Area Pengguna</h4>
                    <ul class="space-y-2.5 text-sm text-neutral-400">
                        <li><a href="{{ route('user.profile') }}" class="hover:text-white transition flex items-center gap-1.5"><i class="fa-solid fa-chevron-right text-[10px] text-[#C8102E]"></i> Profil Akun Saya</a></li>
                        <li><a href="{{ route('cart') }}" class="hover:text-white transition flex items-center gap-1.5"><i class="fa-solid fa-chevron-right text-[10px] text-[#C8102E]"></i> Keranjang Belanja</a></li>
                        <li><a href="{{ route('auth.login') }}" class="hover:text-white transition flex items-center gap-1.5"><i class="fa-solid fa-chevron-right text-[10px] text-[#C8102E]"></i> Masuk / Sign In</a></li>
                        <li><a href="{{ route('auth.register') }}" class="hover:text-white transition flex items-center gap-1.5"><i class="fa-solid fa-chevron-right text-[10px] text-[#C8102E]"></i> Daftar / Sign Up</a></li>
                        <li><a href="{{ route('admin.login') }}" class="hover:text-white transition flex items-center gap-1.5"><i class="fa-solid fa-lock text-[10px] text-[#C8102E]"></i> Login Admin</a></li>
                    </ul>
                </div>

                <!-- Col 4: Kontak & Pabrik -->
                <div>
                    <h4 class="text-white font-bold text-sm tracking-wider uppercase mb-4 text-[#C8102E]">Kantor & Pabrik</h4>
                    <div class="space-y-3 text-xs text-neutral-400 leading-relaxed">
                        <p class="flex items-start gap-2">
                            <i class="fa-solid fa-location-dot text-[#C8102E] mt-0.5"></i>
                            <span>Kawasan Industri Jababeka, Cikarang, Bekasi, Jawa Barat</span>
                        </p>
                        <p class="flex items-center gap-2">
                            <i class="fa-solid fa-phone text-[#C8102E]"></i>
                            <span>+62 21 8900 1234</span>
                        </p>
                        <p class="flex items-center gap-2">
                            <i class="fa-solid fa-envelope text-[#C8102E]"></i>
                            <span>halo@gaspro.co.id</span>
                        </p>
                        <div class="pt-2">
                            <span class="inline-block px-2.5 py-1 rounded bg-neutral-800 text-[11px] font-semibold text-emerald-400 border border-neutral-700">
                                <i class="fa-solid fa-shield-check"></i> QRIS & BCA Verified
                            </span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Bottom Copyright & Prototype Notice -->
            <div class="pt-6 flex flex-col sm:flex-row justify-between items-center gap-3 text-xs text-neutral-500">
                <p>&copy; {{ date('Y') }} PT. Gaspro Indonesia Sejahtera. Seluruh hak cipta dilindungi undang-undang.</p>
                <div class="flex items-center gap-2 text-neutral-400">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>High-Fidelity Clickable Prototype • Gaspro Automotive UI</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Global Interactivity & State Management Script -->
    <script>
        // Dark Mode Handler
        function updateThemeIcon() {
            const icon = document.getElementById('theme-icon');
            const isDark = document.documentElement.classList.contains('dark');
            if (icon) {
                icon.className = isDark ? 'fa-solid fa-sun text-amber-400 text-lg' : 'fa-solid fa-moon text-neutral-600 text-lg';
            }
        }

        function toggleDarkMode() {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('gaspro_theme', isDark ? 'dark' : 'light');
            updateThemeIcon();
            window.showGasproToast(isDark ? 'Mode Gelap diaktifkan' : 'Mode Terang diaktifkan');
        }

        // Global Gaspro Store
        window.GasproStore = {
            // Default: check if user simulated logged in; default to true or saved state
            isLoggedIn: localStorage.getItem('gaspro_logged_in') === 'true',

            cart: JSON.parse(localStorage.getItem('gaspro_cart')) || [
                { id: 21, name: 'Radiator Coolant 1 Liter (1 Liter)', price: 45000, qty: 2, size: '1 Liter', category: 'Coolant & Fluids', image: '{{ asset('storage/products/21_Radiator-Coolant-1L.jpg') }}', image_icon: 'fa-bottle-droplet' },
                { id: 1, name: 'Carburattor Cleaner (500 ml)', price: 42000, qty: 1, size: '500 ml', category: 'Engine Cleaner', image: '{{ asset('storage/products/01_Carburator-Cleaner.jpg') }}', image_icon: 'fa-spray-can' }
            ],
            wishlist: JSON.parse(localStorage.getItem('gaspro_wishlist')) || [
                { id: 21, name: 'Radiator Coolant 1 Liter (1 Liter)', price: 45000, category: 'Coolant & Fluids', slug: 'radiator-coolant-1-liter', image: '{{ asset('storage/products/21_Radiator-Coolant-1L.jpg') }}', image_icon: 'fa-bottle-droplet' },
                { id: 1, name: 'Carburattor Cleaner (500 ml)', price: 42000, category: 'Engine Cleaner', slug: 'carburattor-cleaner-500ml', image: '{{ asset('storage/products/01_Carburator-Cleaner.jpg') }}', image_icon: 'fa-spray-can' }
            ],

            clearCart() {
                this.cart = [];
                this.save();
            },

            setLoggedIn(status) {
                this.isLoggedIn = !!status;
                localStorage.setItem('gaspro_logged_in', this.isLoggedIn ? 'true' : 'false');
                this.updateAuthUI();
            },

            toggleAuthSimulation() {
                this.setLoggedIn(!this.isLoggedIn);
                window.showGasproToast(this.isLoggedIn ? 'Simulasi: Status Login Aktif (Rizky Pratama)' : 'Simulasi: Status Belum Login (Guest Mode)');
            },

            simulateQuickLogin() {
                this.setLoggedIn(true);
                document.getElementById('login-prompt-modal').classList.add('hidden');
                window.showGasproToast('Berhasil login sebagai Rizky Pratama!');
            },

            checkAuth(actionCallback) {
                if (!this.isLoggedIn) {
                    window.showGasproToast('⚠️ Harap login terlebih dahulu!');
                    const modal = document.getElementById('login-prompt-modal');
                    if (modal) modal.classList.remove('hidden');
                    return false;
                }
                if (actionCallback) actionCallback();
                return true;
            },

            updateAuthUI() {
                const loggedInBox = document.getElementById('user-logged-in-box');
                const loggedOutBox = document.getElementById('user-logged-out-box');
                const ind = document.getElementById('auth-status-indicator');
                const text = document.getElementById('auth-status-text');
                const adminLink = document.getElementById('admin-nav-link');

                if (this.isLoggedIn) {
                    if (loggedInBox) loggedInBox.classList.remove('hidden');
                    if (loggedInBox) loggedInBox.classList.add('flex');
                    if (loggedOutBox) loggedOutBox.classList.add('hidden');
                    if (ind) ind.className = 'w-1.5 h-1.5 rounded-full bg-emerald-400';
                    if (text) text.textContent = 'Simulasi: Sudah Login (Rizky)';
                    // Simulasi: tampilkan link admin jika role admin aktif di localStorage
                    if (adminLink) {
                        const isAdmin = (localStorage.getItem('gaspro_is_admin') === 'true') || {{ (Auth::guard('admin')->check() || (Auth::guard('web')->check() && in_array(strtolower(Auth::guard('web')->user()->role ?? ''), ['admin', 'administrator']))) ? 'true' : 'false' }};
                        adminLink.classList.toggle('hidden', !isAdmin);
                    }
                } else {
                    if (loggedInBox) loggedInBox.classList.add('hidden');
                    if (loggedInBox) loggedInBox.classList.remove('flex');
                    if (loggedOutBox) loggedOutBox.classList.remove('hidden');
                    if (ind) ind.className = 'w-1.5 h-1.5 rounded-full bg-amber-400';
                    if (text) text.textContent = 'Simulasi: Belum Login';
                    if (adminLink) adminLink.classList.add('hidden');
                }
            },

            save() {
                localStorage.setItem('gaspro_cart', JSON.stringify(this.cart));
                localStorage.setItem('gaspro_wishlist', JSON.stringify(this.wishlist));
                this.updateBadges();
            },

            updateBadges() {
                const cartTotal = this.cart.reduce((sum, item) => sum + (parseInt(item.qty) || 1), 0);
                const wishlistTotal = this.wishlist.length;
                document.querySelectorAll('.gaspro-cart-badge').forEach(el => el.textContent = cartTotal);
                document.querySelectorAll('.gaspro-wishlist-badge').forEach(el => el.textContent = wishlistTotal);
            },

            addToCart(item) {
                if (!this.checkAuth()) return false;
                
                const existing = this.cart.find(i => i.id === item.id && (!item.size || i.size === item.size));
                if (existing) {
                    existing.qty = (parseInt(existing.qty) || 1) + (parseInt(item.qty) || 1);
                } else {
                    this.cart.push({ ...item, qty: parseInt(item.qty) || 1 });
                }
                this.save();
                window.showGasproToast(`"${item.name}" berhasil ditambahkan ke keranjang!`);
                return true;
            },

            removeFromCart(index) {
                this.cart.splice(index, 1);
                this.save();
                window.showGasproToast('Item berhasil dihapus dari keranjang.');
            },

            toggleWishlist(item, iconElement) {
                if (!this.checkAuth()) return false;

                const index = this.wishlist.findIndex(i => i.id === item.id);
                if (index > -1) {
                    // Remove from wishlist
                    this.wishlist.splice(index, 1);
                    this.save();
                    if (iconElement) {
                        iconElement.className = 'fa-regular fa-heart';
                        if (iconElement.parentElement) {
                            iconElement.parentElement.classList.remove('text-[#C8102E]');
                            iconElement.parentElement.classList.add('text-neutral-400');
                        }
                    }
                    window.showGasproToast(`"${item.name}" dihapus dari Favorit.`);
                    return false;
                } else {
                    // Add to wishlist
                    this.wishlist.push(item);
                    this.save();
                    if (iconElement) {
                        iconElement.className = 'fa-solid fa-heart text-[#C8102E]';
                        if (iconElement.parentElement) {
                            iconElement.parentElement.classList.add('text-[#C8102E]');
                            iconElement.parentElement.classList.remove('text-neutral-400');
                        }
                    }
                    window.showGasproToast(`"${item.name}" ditambahkan ke Favorit! ❤️`);
                    return true;
                }
            },

            isInWishlist(id) {
                return this.wishlist.some(i => i.id === id);
            },

            addToWishlist(item) {
                return this.toggleWishlist(item);
            },

            removeFromWishlist(id) {
                this.wishlist = this.wishlist.filter(i => i.id !== id);
                this.save();
                window.showGasproToast('Item berhasil dihapus dari Wishlist.');
            },

            moveToCart(wishlistId) {
                if (!this.checkAuth()) return;
                const item = this.wishlist.find(i => i.id === wishlistId);
                if (item) {
                    this.removeFromWishlist(wishlistId);
                    this.addToCart({
                        id: item.id,
                        name: item.name,
                        price: item.price,
                        qty: 1,
                        size: '1 Liter',
                        category: item.category || 'Automotive Care',
                        image: item.image || '',
                        image_icon: item.image_icon || 'fa-bottle-droplet'
                    });
                }
            }
        };

        // Global Toast Notification Helper
        window.showGasproToast = function(message) {
            const toast = document.getElementById('gaspro-toast');
            const msgEl = document.getElementById('gaspro-toast-msg');
            if (toast && msgEl) {
                msgEl.textContent = message;
                toast.classList.remove('translate-y-24', 'opacity-0', 'pointer-events-none');
                toast.classList.add('translate-y-0', 'opacity-100');
                
                clearTimeout(window.toastTimer);
                window.toastTimer = setTimeout(() => {
                    toast.classList.remove('translate-y-0', 'opacity-100');
                    toast.classList.add('translate-y-24', 'opacity-0', 'pointer-events-none');
                }, 3000);
            }
        };

        // ── User Dropdown toggle ──
        function toggleUserDropdown() {
            const menu = document.getElementById('user-dropdown-menu');
            if (menu) menu.classList.toggle('hidden');
        }
        document.addEventListener('click', function(e) {
            const wrapper = document.getElementById('user-dropdown-wrapper');
            const menu = document.getElementById('user-dropdown-menu');
            if (menu && wrapper && !wrapper.contains(e.target)) menu.classList.add('hidden');
        });

        // ── Smooth scroll to #product-knowledge (cross-page aware) ──
        function smoothScrollToProductKnowledge(event) {
            const homeUrl = '{{ route('home') }}';
            const isOnHome = window.location.pathname === new URL(homeUrl).pathname;
            const section = document.getElementById('product-knowledge');
            if (isOnHome && section) {
                event.preventDefault();
                section.scrollIntoView({ behavior: 'smooth', block: 'start' });
                history.pushState(null, '', '#product-knowledge');
            }
            // Else: browser navigates to home#product-knowledge naturally (scroll-smooth on <html> handles it)
        }

        // ── Navbar Search Dropdown ──
        let searchDebounceTimer = null;

        function showSearchDropdown() {
            const dropdown = document.getElementById('search-dropdown');
            const popular  = document.getElementById('search-popular');
            const liveRes  = document.getElementById('search-live-results');
            const input    = document.getElementById('navbar-search-input');
            if (!dropdown) return;
            if (!input.value.trim()) {
                popular.classList.remove('hidden');
                liveRes.classList.add('hidden');
            }
            dropdown.classList.remove('hidden');
        }

        function hideSearchDropdown() {
            setTimeout(() => {
                const dropdown = document.getElementById('search-dropdown');
                if (dropdown) dropdown.classList.add('hidden');
            }, 180);
        }

        function fillSearch(query) {
            const input = document.getElementById('navbar-search-input');
            if (input) {
                input.value = query;
                input.closest('form').submit();
            }
        }

        function onSearchInput(val) {
            const popular = document.getElementById('search-popular');
            const liveRes = document.getElementById('search-live-results');
            if (!val.trim()) {
                if (popular) popular.classList.remove('hidden');
                if (liveRes) { liveRes.classList.add('hidden'); liveRes.innerHTML = ''; }
                return;
            }
            if (popular) popular.classList.add('hidden');
            clearTimeout(searchDebounceTimer);
            searchDebounceTimer = setTimeout(() => fetchSearchSuggestions(val.trim()), 250);
        }

        function fetchSearchSuggestions(query) {
            const liveRes = document.getElementById('search-live-results');
            if (!liveRes) return;
            liveRes.classList.remove('hidden');
            liveRes.innerHTML = '<p class="text-xs text-neutral-400 p-4 text-center"><i class="fa-solid fa-spinner fa-spin mr-1"></i>Mencari...</p>';
            fetch(`/api/search-suggestions?q=${encodeURIComponent(query)}`)
                .then(r => r.json())
                .then(data => {
                    if (!data.products || data.products.length === 0) {
                        liveRes.innerHTML = `<p class="text-xs text-neutral-400 p-4 text-center">Tidak ada produk untuk "<strong>${query}</strong>"</p>`;
                        return;
                    }
                    let html = '<div class="p-2">';
                    html += `<p class="text-[10px] font-bold text-neutral-400 uppercase tracking-wider px-2 pb-1.5">Hasil untuk "${query}"</p>`;
                    data.products.forEach(p => {
                        const img = p.image
                            ? `<img src="${p.image_url}" alt="${p.name}" class="w-9 h-9 object-contain rounded-lg border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 shrink-0">`
                            : `<div class="w-9 h-9 rounded-lg border border-neutral-200 dark:border-neutral-700 bg-neutral-100 dark:bg-neutral-800 flex items-center justify-center shrink-0"><i class="fa-solid fa-bottle-droplet text-[#C8102E] text-sm"></i></div>`;
                        html += `<a href="${p.url}" class="flex items-center gap-3 px-2 py-2 rounded-lg hover:bg-neutral-100 dark:hover:bg-neutral-800 transition">
                            ${img}
                            <div class="min-w-0 flex-1">
                                <div class="text-xs font-semibold text-neutral-800 dark:text-neutral-100 truncate">${p.name}</div>
                                <div class="text-[11px] text-[#C8102E] font-bold">${p.price_formatted}</div>
                            </div>
                            <i class="fa-solid fa-arrow-right text-[10px] text-neutral-400 shrink-0"></i>
                        </a>`;
                    });
                    html += '</div>';
                    liveRes.innerHTML = html;
                })
                .catch(() => {
                    liveRes.innerHTML = '<p class="text-xs text-neutral-400 p-4 text-center">Gagal memuat rekomendasi.</p>';
                });
        }

        // Close dropdown on click outside
        document.addEventListener('click', function(e) {
            const wrapper = document.getElementById('navbar-search-wrapper');
            if (wrapper && !wrapper.contains(e.target)) hideSearchDropdown();
        });

        // Init on DOMContentLoaded
        document.addEventListener('DOMContentLoaded', function() {
            updateThemeIcon();
            window.GasproStore.updateBadges();
            window.GasproStore.updateAuthUI();
        });
    </script>
    @stack('scripts')
</body>
</html>