<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gaspro Automotive Care') - Solusi Perawatan Otomotif Terpercaya</title>

    <!-- Favicon Resmi GaSPro -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon-gaspro.svg') }}?v=2">
    <link rel="icon" type="image/png" sizes="180x180" href="{{ asset('favicon-gaspro.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon-gaspro.png') }}?v=2">
    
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
    <link rel="stylesheet" href="{{ asset('css/gaspro-transitions.css') }}?v=2">
    @stack('styles')
</head>
<body class="bg-[#F8F9FA] dark:bg-[#0D0D0E] text-[#111111] dark:text-neutral-100 min-h-screen flex flex-col antialiased">
    <div id="gaspro-nav-progress" aria-hidden="true"></div>
@php
    $navCustomerId = session('customer_id');
    $navCustomer = $navCustomerId ? \Illuminate\Support\Facades\DB::table('customers')->where('id_customer', $navCustomerId)->first() : null;
    $initialCart = [];
    $initialWishlist = [];

    if ($navCustomer) {
        $userCart = \Illuminate\Support\Facades\DB::table('carts')->where('id_customer', $navCustomer->id_customer)->first();
        if ($userCart) {
            $initialCart = \Illuminate\Support\Facades\DB::table('cart_items as ci')
                ->join('products as p', 'p.id_produk', '=', 'ci.id_produk')
                ->leftJoin('categories as c', 'c.id_kategori', '=', 'p.id_kategori')
                ->where('ci.id_cart', $userCart->id_cart)
                ->select(
                    'p.id_produk as id',
                    'p.nama_produk as name',
                    'p.harga as price',
                    'p.berat as weight',
                    'ci.qty',
                    'ci.size',
                    'c.nama_kategori as category',
                    'p.image',
                    'p.gambar',
                    'p.slug'
                )
                ->get()
                ->map(function ($item) {
                    $rawImg = $item->image ?: ($item->gambar ?: '');
                    $cleanImg = $rawImg ? ltrim(str_replace('storage/', '', $rawImg), '/') : '';
                    return [
                        'id' => (int) $item->id,
                        'name' => $item->name,
                        'price' => (float) $item->price,
                        'weight' => (int) ($item->weight ?? 500),
                        'qty' => (int) $item->qty,
                        'size' => $item->size ?: 'KLG',
                        'category' => $item->category ?: 'Perawatan Otomotif',
                        'image' => $cleanImg ? asset('storage/' . $cleanImg) : '',
                        'image_icon' => 'fa-bottle-droplet',
                    ];
                })->values()->toArray();
        }

        $initialWishlist = \Illuminate\Support\Facades\DB::table('wishlists as w')
            ->join('products as p', 'p.id_produk', '=', 'w.id_produk')
            ->leftJoin('categories as c', 'c.id_kategori', '=', 'p.id_kategori')
            ->where('w.id_customer', $navCustomer->id_customer)
            ->select(
                'p.id_produk as id',
                'p.nama_produk as name',
                'p.harga as price',
                'p.slug',
                'c.nama_kategori as category',
                'p.image',
                'p.gambar'
            )
            ->get()
            ->map(function ($item) {
                $rawImg = $item->image ?: ($item->gambar ?: '');
                $cleanImg = $rawImg ? ltrim(str_replace('storage/', '', $rawImg), '/') : '';
                return [
                    'id' => (int) $item->id,
                    'name' => $item->name,
                    'price' => (float) $item->price,
                    'category' => $item->category ?: 'Perawatan Otomotif',
                    'slug' => $item->slug,
                    'image' => $cleanImg ? asset('storage/' . $cleanImg) : '',
                    'image_icon' => 'fa-bottle-droplet',
                ];
            })->values()->toArray();
    }
@endphp

    <!-- Top Mini Announcement Bar -->
    <div class="bg-[#111111] text-neutral-300 text-xs py-2 px-4 border-b border-neutral-800">
        <div class="max-w-7xl mx-auto flex flex-wrap justify-between items-center gap-2">
            <div class="flex items-center gap-2">
                <span class="inline-block w-2 h-2 rounded-full bg-[#C8102E] animate-pulse"></span>
                <span>Gaspro Automotive Care • PT. Gaspro Indonesia Sejahtera</span>
            </div>
            
            <div class="flex items-center gap-3 sm:gap-4">
                <a href="{{ route('b2b') }}" class="hover:text-white transition flex items-center gap-1.5 text-xs">
                    <i class="fa-solid fa-industry text-[11px] text-[#C8102E]"></i>
                    <span>Layanan Maklon B2B & OEM</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <header class="gaspro-main-navbar bg-white dark:bg-[#161618] border-b border-neutral-200 dark:border-neutral-800 sticky top-0 z-50 shadow-sm transition-colors">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20 gap-3 sm:gap-4">
                
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0 group">
                    <x-gaspro-logo class="w-10 h-10 shrink-0 drop-shadow group-hover:scale-105 transition-transform" />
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
                @php
                    $isHomeActive      = request()->routeIs('home') || request()->is('/');
                    $isCatalogActive   = request()->routeIs('products.*') || request()->is('products', 'products/*', 'produk', 'produk/*');
                    $isKnowledgeActive = request()->routeIs('product-knowledge.*') || request()->is('product-knowledge*');
                    $isB2bActive       = request()->routeIs('b2b*') || request()->is('b2b*');
                    $isWishlistActive  = request()->routeIs('wishlist') || request()->is('wishlist*', 'favorit*');
                    $isCartActive      = request()->routeIs('cart', 'checkout*') || request()->is('cart*', 'keranjang*', 'checkout*');
                    $isProfileActive   = request()->routeIs('user.*') || request()->is('profile*', 'profil*');

                    $desktopActiveClass   = 'text-red-600 dark:text-red-500 font-bold border-b-2 border-red-600 pb-1';
                    $desktopInactiveClass = 'text-neutral-700 dark:text-neutral-300 border-b-2 border-transparent pb-1 hover:text-red-600 dark:hover:text-red-400';

                    $mobileActiveClass    = 'bg-red-50 text-red-600 font-bold border border-red-200 dark:bg-red-950/40 dark:text-red-400 dark:border-red-900/50';
                    $mobileInactiveClass  = 'text-neutral-700 dark:text-neutral-300 border border-transparent hover:text-red-600 dark:hover:text-red-400';
                @endphp
                <div class="flex items-center gap-2 sm:gap-4">
                    
                    <!-- Nav Menu Links -->
                    <nav class="hidden lg:flex items-center gap-6 text-sm font-semibold mr-2">
                        <a id="nav-desktop-home" href="{{ route('home') }}" class="transition {{ $isHomeActive ? $desktopActiveClass : $desktopInactiveClass }}">Beranda</a>
                        <a id="nav-desktop-products" href="{{ route('products.index') }}" class="transition {{ $isCatalogActive ? $desktopActiveClass : $desktopInactiveClass }}">Katalog Produk</a>
                        <a id="nav-desktop-pk" href="{{ route('product-knowledge.index') }}" onclick="smoothScrollToProductKnowledge(event)" class="transition {{ $isKnowledgeActive ? $desktopActiveClass : $desktopInactiveClass }}">Product Knowledge</a>
                        <a id="nav-desktop-b2b" href="{{ route('b2b') }}" class="transition {{ $isB2bActive ? $desktopActiveClass : $desktopInactiveClass }}">B2B / OEM</a>
                    </nav>

                    <!-- Dark Mode / Light Mode Interactive Toggle Button -->
                    <button type="button" id="theme-toggle-btn" onclick="toggleDarkMode()" title="Ganti Mode Gelap / Terang" class="p-2.5 rounded-full text-neutral-600 dark:text-neutral-300 hover:text-[#C8102E] dark:hover:text-[#C8102E] hover:bg-neutral-100 dark:hover:bg-neutral-800 transition">
                        <i id="theme-icon" class="fa-solid fa-moon text-lg"></i>
                    </button>

                    <!-- Wishlist Icon Button with Dynamic Badge -->
                    <a href="{{ route('wishlist') }}" title="Wishlist / Favorit" class="relative p-2.5 rounded-full transition {{ $isWishlistActive ? 'text-red-600 dark:text-red-400 bg-red-50 dark:bg-red-950/40' : 'text-neutral-700 dark:text-neutral-300 hover:text-[#C8102E] dark:hover:text-[#C8102E] hover:bg-neutral-100 dark:hover:bg-neutral-800' }}">
                        <i class="fa-regular fa-heart text-xl"></i>
                        <span class="gaspro-wishlist-badge absolute top-1 right-1 min-w-[18px] h-[18px] px-1 bg-[#C8102E] text-white text-[10px] font-bold rounded-full flex items-center justify-center shadow-sm">{{ count($initialWishlist) }}</span>
                    </a>

                    <!-- Cart Icon Button with Dynamic Badge -->
                    <a href="{{ route('cart') }}" title="Keranjang Belanja" class="relative p-2.5 rounded-full transition {{ $isCartActive ? 'text-red-600 dark:text-red-400 bg-red-50 dark:bg-red-950/40' : 'text-neutral-700 dark:text-neutral-300 hover:text-[#C8102E] dark:hover:text-[#C8102E] hover:bg-neutral-100 dark:hover:bg-neutral-800' }}">
                        <i class="fa-solid fa-cart-shopping text-xl"></i>
                        <span class="gaspro-cart-badge absolute top-1 right-1 min-w-[18px] h-[18px] px-1 bg-[#C8102E] text-white text-[10px] font-bold rounded-full flex items-center justify-center shadow-sm">{{ array_sum(array_column($initialCart, 'qty')) }}</span>
                    </a>

                    <div class="h-6 w-px bg-neutral-300 dark:bg-neutral-700 hidden sm:block"></div>

                    <!-- User Account / Auth Dynamic UI -->
                    <div id="auth-buttons-container" class="flex items-center gap-2">
                        @if ($navCustomer)
                            <!-- User Dropdown (Sudah Login) -->
                            <div class="relative" id="user-dropdown-wrapper">
                                <button type="button" onclick="toggleUserDropdown()" class="flex items-center gap-2 px-3 py-1.5 rounded-lg border border-neutral-300 dark:border-neutral-700 hover:border-[#C8102E] text-xs font-semibold text-neutral-800 dark:text-neutral-200 transition">
                                    <div class="w-6 h-6 rounded-full bg-[#C8102E] text-white flex items-center justify-center text-[10px] font-bold">
                                        {{ strtoupper(substr($navCustomer->nama ?? 'U', 0, 1)) }}
                                    </div>
                                    <span class="hidden md:inline">{{ Str::limit($navCustomer->nama, 15) }}</span>
                                    <i class="fa-solid fa-chevron-down text-[9px] text-neutral-400"></i>
                                </button>
                                <!-- Dropdown menu -->
                                <div id="user-dropdown-menu" class="hidden absolute right-0 top-10 w-52 bg-white dark:bg-[#1a1a1c] border border-neutral-200 dark:border-neutral-700 rounded-xl shadow-xl z-50 overflow-hidden py-1">
                                    <div class="px-4 py-2.5 border-b border-neutral-100 dark:border-neutral-800 bg-neutral-50/50 dark:bg-neutral-900/50">
                                        <p class="text-xs font-bold text-neutral-900 dark:text-white truncate">{{ $navCustomer->nama }}</p>
                                        <p class="text-[10px] text-neutral-400 truncate">{{ $navCustomer->email }}</p>
                                    </div>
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
                                    <div class="border-t border-neutral-100 dark:border-neutral-800 my-1"></div>
                                    <form action="{{ route('auth.logout') }}" method="POST" onsubmit="localStorage.removeItem('gaspro_cart'); localStorage.removeItem('gaspro_wishlist');">
                                        @csrf
                                        <button type="submit" class="w-full text-left flex items-center gap-2.5 px-4 py-2.5 text-xs text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-950/30 transition">
                                            <i class="fa-solid fa-arrow-right-from-bracket w-3.5 text-center"></i>
                                            Keluar / Logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <!-- Belum Login -->
                            <a href="{{ route('auth.login') }}" class="px-3.5 py-1.5 rounded-lg bg-[#111111] hover:bg-black text-white text-xs font-semibold transition">
                                Masuk
                            </a>
                            <a href="{{ route('auth.register') }}" class="hidden md:inline-flex px-3.5 py-1.5 rounded-lg bg-[#C8102E] hover:bg-[#9B0B22] text-white text-xs font-semibold transition shadow-sm">
                                Daftar
                            </a>
                        @endif
                    </div>

                </div>

            </div>
        </div>

        <!-- Mobile Sub-Menu -->
        <div class="lg:hidden border-t border-neutral-200 dark:border-neutral-800 bg-neutral-50 dark:bg-[#121214] px-3 py-2 flex items-center justify-around gap-1 overflow-x-auto text-xs font-semibold">
            <a id="nav-mobile-home" href="{{ route('home') }}" class="px-2.5 py-1 rounded-lg transition whitespace-nowrap shrink-0 {{ $isHomeActive ? $mobileActiveClass : $mobileInactiveClass }}">Beranda</a>
            <a id="nav-mobile-products" href="{{ route('products.index') }}" class="px-2.5 py-1 rounded-lg transition whitespace-nowrap shrink-0 {{ $isCatalogActive ? $mobileActiveClass : $mobileInactiveClass }}">Katalog</a>
            <a id="nav-mobile-pk" href="{{ route('product-knowledge.index') }}" onclick="smoothScrollToProductKnowledge(event)" class="px-2.5 py-1 rounded-lg transition whitespace-nowrap shrink-0 {{ $isKnowledgeActive ? $mobileActiveClass : $mobileInactiveClass }}">Product Knowledge</a>
            <a id="nav-mobile-b2b" href="{{ route('b2b') }}" class="px-2.5 py-1 rounded-lg transition whitespace-nowrap shrink-0 {{ $isB2bActive ? $mobileActiveClass : $mobileInactiveClass }}">B2B</a>
            <a href="{{ route('wishlist') }}" class="px-2.5 py-1 rounded-lg transition whitespace-nowrap shrink-0 flex items-center gap-1 {{ $isWishlistActive ? $mobileActiveClass : $mobileInactiveClass }}">
                <span>Favorit</span>
                <span class="gaspro-wishlist-badge text-[10px] bg-[#C8102E] text-white rounded-full px-1.5 py-0.2">{{ count($initialWishlist) }}</span>
            </a>
            <a href="{{ route('user.profile') }}" class="px-2.5 py-1 rounded-lg transition whitespace-nowrap shrink-0 {{ $isProfileActive ? $mobileActiveClass : $mobileInactiveClass }}">Profil</a>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-1 gaspro-page-content">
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

    <!-- Modal Perlindungan Login (Auth Guard Popup) -->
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
                <a href="{{ route('auth.login') }}" class="w-full py-2.5 rounded-xl bg-[#C8102E] hover:bg-[#9B0B22] text-white text-xs font-bold text-center transition flex items-center justify-center gap-2 shadow-sm">
                    <i class="fa-solid fa-arrow-right-to-bracket"></i>
                    <span>Masuk ke Akun Sekarang</span>
                </a>
                <a href="{{ route('auth.register') }}" class="w-full py-2.5 rounded-xl bg-neutral-900 hover:bg-black text-white text-xs font-bold text-center transition">
                    Daftar Akun Baru (/register)
                </a>
                <button type="button" onclick="event.preventDefault(); event.stopPropagation(); document.getElementById('login-prompt-modal').classList.add('hidden');" class="w-full py-2 text-neutral-500 hover:text-neutral-700 dark:text-neutral-400 dark:hover:text-neutral-200 text-xs font-semibold transition">
                    Batal
                </button>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-[#111111] text-white pt-14 pb-8 border-t-4 border-[#C8102E] mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10 lg:gap-16 pb-12 border-b border-neutral-800">
                
                <!-- Col 1: Brand Info & Profil Perusahaan -->
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <x-gaspro-logo class="w-11 h-11 shrink-0 drop-shadow" />
                        <div>
                            <span class="block font-black text-2xl tracking-tight text-white font-heading">GASPRO</span>
                            <span class="block text-[10px] font-bold tracking-widest text-[#C8102E] uppercase -mt-1">Automotive Care</span>
                        </div>
                    </div>
                    <p class="text-neutral-400 text-sm leading-relaxed max-w-md">
                        Profil perusahaan: PT. Gaspro Indonesia Sejahtera adalah produsen chemical perawatan otomotif terkemuka dengan formula berteknologi tinggi untuk perlindungan mesin dan radiator.
                    </p>
                    <div class="pt-2">
                        <a href="https://wa.me/6287713624328" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2.5 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-sm">
                            <i class="fa-brands fa-whatsapp text-base"></i>
                            <span>Hubungi Kami via WhatsApp (087713624328)</span>
                        </a>
                    </div>
                </div>

                <!-- Col 2: Kontak & Kantor / Pabrik -->
                <div class="space-y-4">
                    <h4 class="text-white font-bold text-sm tracking-wider uppercase text-[#C8102E]">Kantor &amp; Pabrik</h4>
                    <div class="space-y-3 text-xs text-neutral-400 leading-relaxed">
                        <p class="flex items-start gap-2.5">
                            <i class="fa-solid fa-location-dot text-[#C8102E] text-sm mt-0.5 shrink-0"></i>
                            <span>PT. Gaspro Indonesia Sejahtera, Ruko CC, PGA 2 No.27 Blok A1, RT.003/RW.014, Karang Mulya, Kec. Karang Tengah, Kota Tangerang, Banten 15157</span>
                        </p>
                        <p class="flex items-center gap-2.5">
                            <i class="fa-solid fa-phone text-[#C8102E] text-sm shrink-0"></i>
                            <a href="tel:087713624328" class="hover:text-white transition">087713624328</a>
                        </p>
                        <p class="flex items-center gap-2.5">
                            <i class="fa-brands fa-whatsapp text-emerald-500 text-sm shrink-0"></i>
                            <a href="https://wa.me/6287713624328" target="_blank" rel="noopener noreferrer" class="hover:text-white transition">WhatsApp Resmi: 087713624328</a>
                        </p>
                        <p class="flex items-center gap-2.5">
                            <i class="fa-solid fa-envelope text-[#C8102E] text-sm shrink-0"></i>
                            <span>halo@gaspro.co.id</span>
                        </p>
                    </div>
                </div>

            </div>

            <!-- Bottom Copyright & Quick Document Links -->
            <div class="pt-6 flex flex-col sm:flex-row justify-between items-center gap-3 text-xs text-neutral-500">
                <p>&copy; {{ date('Y') }} PT. Gaspro Indonesia Sejahtera. Seluruh hak cipta dilindungi undang-undang.</p>
                <div class="flex items-center gap-3 text-neutral-400">
                    <a href="{{ route('terms') }}" class="hover:text-white transition">Syarat &amp; Ketentuan</a>
                    <span>•</span>
                    <a href="{{ route('b2b') }}" class="hover:text-white transition">Konsultasi B2B / OEM</a>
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
            isLoggedIn: {{ $navCustomer ? 'true' : 'false' }},
            customerId: {{ $navCustomer ? $navCustomer->id_customer : 'null' }},

            cart: @json($initialCart),
            wishlist: @json($initialWishlist),

            clearCart() {
                this.cart = [];
                this.save();
                if (this.isLoggedIn) {
                    fetch("{{ route('cart.clear') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    }).catch(err => console.error('Cart clear error:', err));
                }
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

            save() {
                if (this.isLoggedIn && this.customerId) {
                    localStorage.setItem('gaspro_cart_' + this.customerId, JSON.stringify(this.cart));
                    localStorage.setItem('gaspro_wishlist_' + this.customerId, JSON.stringify(this.wishlist));

                    // Sinkronisasi otomatis ke database MySQL per id_customer
                    fetch("{{ route('cart.sync') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ items: this.cart })
                    }).catch(err => console.error('Cart sync error:', err));

                    fetch("{{ route('wishlist.sync') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ items: this.wishlist })
                    }).catch(err => console.error('Wishlist sync error:', err));
                } else {
                    this.cart = [];
                    this.wishlist = [];
                    localStorage.removeItem('gaspro_cart');
                    localStorage.removeItem('gaspro_wishlist');
                }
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
            },

            /**
             * Tambah ke keranjang + redirect ke /cart.
             * Jika belum login, cukup tampilkan modal & hentikan redirect.
             */
            buyNow(item, event) {
                if (event) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                if (this.addToCart(item)) {
                    window.location.href = "{{ route('cart') }}";
                    return true;
                }
                return false;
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

        // ── Smooth scroll to #product-knowledge & sync home section active highlight ──
        function setHomeNavHighlight(isPkFocused) {
            const deskHome = document.getElementById('nav-desktop-home');
            const deskPk   = document.getElementById('nav-desktop-pk');
            const mobHome  = document.getElementById('nav-mobile-home');
            const mobPk    = document.getElementById('nav-mobile-pk');

            const dActive   = ['text-red-600', 'dark:text-red-500', 'font-bold', 'border-red-600'];
            const dInactive = ['text-neutral-700', 'dark:text-neutral-300', 'border-transparent'];
            const mActive   = ['bg-red-50', 'text-red-600', 'font-bold', 'border-red-200', 'dark:bg-red-950/40', 'dark:text-red-400', 'dark:border-red-900/50'];
            const mInactive = ['text-neutral-700', 'dark:text-neutral-300', 'border-transparent'];

            if (deskHome && deskPk) {
                deskHome.classList.remove(...(isPkFocused ? dActive : dInactive));
                deskHome.classList.add(...(isPkFocused ? dInactive : dActive));
                deskPk.classList.remove(...(isPkFocused ? dInactive : dActive));
                deskPk.classList.add(...(isPkFocused ? dActive : dInactive));
            }
            if (mobHome && mobPk) {
                mobHome.classList.remove(...(isPkFocused ? mActive : mInactive));
                mobHome.classList.add(...(isPkFocused ? mInactive : mActive));
                mobPk.classList.remove(...(isPkFocused ? mInactive : mActive));
                mobPk.classList.add(...(isPkFocused ? mActive : mInactive));
            }
        }

        function smoothScrollToProductKnowledge(event) {
            const homeUrl = '{{ route('home') }}';
            const isOnHome = window.location.pathname === new URL(homeUrl).pathname;
            const section = document.getElementById('product-knowledge');
            if (isOnHome && section) {
                event.preventDefault();
                section.scrollIntoView({ behavior: 'smooth', block: 'start' });
                history.pushState(null, '', '#product-knowledge');
                setHomeNavHighlight(true);
            }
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

            const pkSection = document.getElementById('product-knowledge');
            if (pkSection && 'IntersectionObserver' in window) {
                if (window.location.hash === '#product-knowledge') {
                    setHomeNavHighlight(true);
                }
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        setHomeNavHighlight(entry.isIntersecting);
                    });
                }, { threshold: 0.35 });
                observer.observe(pkSection);
            }
        });
    </script>
    <script src="{{ asset('js/gaspro-transitions.js') }}?v=2" defer></script>
    @stack('scripts')
</body>
</html>