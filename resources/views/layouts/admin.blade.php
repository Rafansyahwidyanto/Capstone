<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - Gaspro Automotive Care</title>

    <!-- Favicon Resmi GaSPro -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon-gaspro.svg') }}?v=2">
    <link rel="icon" type="image/png" sizes="180x180" href="{{ asset('favicon-gaspro.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon-gaspro.png') }}?v=2">
    
    <!-- Script: Pastikan Admin Panel selalu menggunakan High-Contrast Light Theme -->
    <script>
        document.documentElement.classList.remove('dark');
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Montserrat:wght@700;800;900&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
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
    <link rel="stylesheet" href="{{ asset('css/gaspro-transitions.css') }}?v=2">
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen antialiased">
    <div id="gaspro-nav-progress" aria-hidden="true"></div>

    @php
        $adminUser = Auth::guard('admin')->user();
        $adminName = $adminUser ? $adminUser->nama : 'Admin 1';
        $adminInitials = strtoupper(substr(trim($adminName), 0, 2));
    @endphp

    <!-- Mobile Sidebar Backdrop Overlay -->
    <div id="admin-sidebar-backdrop" onclick="toggleAdminSidebar()" class="fixed inset-0 z-30 bg-black/60 backdrop-blur-xs hidden lg:hidden transition-opacity"></div>

    <!-- Sidebar Navigation (Permanently Pinned on Desktop, Drawer on Mobile) -->
    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-slate-950 text-white flex flex-col h-screen border-r border-slate-800 transition-transform duration-300 ease-in-out -translate-x-full lg:translate-x-0">
        
        <!-- Bagian Atas: Sidebar Brand Logo (shrink-0) -->
        <div class="h-20 flex items-center justify-between px-6 border-b border-slate-800 shrink-0">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group">
                <x-gaspro-logo class="w-10 h-10 shrink-0 drop-shadow group-hover:scale-105 transition-transform" />
                <div>
                    <span class="block font-black text-xl tracking-tight text-white font-heading">GASPRO</span>
                    <span class="block text-[9px] font-bold tracking-widest text-[#C8102E] uppercase -mt-0.5">Admin Management</span>
                </div>
            </a>
            <!-- Mobile Close Button -->
            <button type="button" onclick="toggleAdminSidebar()" class="lg:hidden text-slate-400 hover:text-white p-2 rounded-lg transition" aria-label="Tutup Sidebar">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <!-- Bagian Tengah: Sidebar Navigation Menu (flex-1 overflow-y-auto) -->
        <div class="flex-1 overflow-y-auto py-6 px-4 space-y-1">
            <div class="px-3 pb-2 text-[10px] font-bold uppercase tracking-wider text-slate-500">Menu Utama</div>
            
            <!-- Dashboard -->
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#C8102E] text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-gauge w-5 text-center"></i>
                <span>Dashboard Overview</span>
            </a>

            <!-- Katalog & Stok Produk (CRUD) -->
            <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.products.*') ? 'bg-[#C8102E] text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-boxes-stacked w-5 text-center"></i>
                <span>Katalog & Stok Produk</span>
            </a>

            <!-- Kategori Produk (CRUD) -->
            <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.categories.*') ? 'bg-[#C8102E] text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-tags w-5 text-center"></i>
                <span>Kategori Produk</span>
            </a>

            <!-- Pesanan Masuk & Pembayaran Midtrans -->
            <a href="{{ route('admin.orders.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.orders.*') ? 'bg-[#C8102E] text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-receipt w-5 text-center"></i>
                    <span>Pesanan Masuk</span>
                </div>
                @if(isset($pendingOrdersBadge) && $pendingOrdersBadge > 0)
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30">{{ $pendingOrdersBadge }} Baru</span>
                @endif
            </a>

            <!-- Data Pelanggan -->
            <a href="{{ route('admin.customers.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.customers.*') ? 'bg-[#C8102E] text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-users w-5 text-center"></i>
                <span>Data Pelanggan</span>
            </a>

            <!-- Laporan Pendapatan -->
            <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.reports.*') ? 'bg-[#C8102E] text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-chart-line w-5 text-center"></i>
                <span>Laporan Pendapatan</span>
            </a>

            <!-- Manajemen Staf Admin -->
            <a href="{{ route('admin.staff.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.staff.*') ? 'bg-[#C8102E] text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-users-gear w-5 text-center"></i>
                <span>Manajemen Staf</span>
            </a>

            <div class="pt-6 px-3 pb-2 text-[10px] font-bold uppercase tracking-wider text-slate-500">Toko Publik</div>

            <a href="{{ route('home') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-300 hover:bg-slate-800 hover:text-white transition">
                <i class="fa-solid fa-store w-5 text-center text-[#C8102E]"></i>
                <span>Kunjungi Toko ↗</span>
            </a>
        </div>

        <!-- Bagian Bawah: Kartu Profil Admin & Tombol Logout (mt-auto shrink-0 Pinned to Bottom Left) -->
        <div class="mt-auto shrink-0 p-4 border-t border-slate-800 bg-slate-900">
            <div class="flex items-center justify-between gap-3">
                <a href="{{ route('admin.profile') }}" title="Edit Profil"
                   class="flex items-center gap-3 min-w-0 group flex-1 rounded-xl px-2 py-1.5 hover:bg-slate-800 transition-colors">
                    <div class="w-9 h-9 rounded-full bg-[#C8102E] flex items-center justify-center font-bold text-white text-xs shadow-sm shrink-0 group-hover:ring-2 group-hover:ring-white/20 transition">
                        {{ $adminInitials ?: 'A1' }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="text-xs font-bold text-white truncate group-hover:text-orange-200 transition">{{ $adminName }}</div>
                        <div class="text-[10px] text-slate-400 truncate flex items-center gap-1">
                            Super Administrator
                            <i class="fas fa-pen-to-square text-[9px] opacity-0 group-hover:opacity-100 transition text-slate-400"></i>
                        </div>
                    </div>
                </a>
                <form action="{{ route('admin.logout') }}" method="POST" class="shrink-0">
                    @csrf
                    <button type="submit" title="Logout" class="p-2 text-slate-400 hover:text-red-400 hover:bg-slate-800 rounded-lg transition cursor-pointer">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    </button>
                </form>
            </div>
        </div>

    </aside>

    <!-- Main Admin Container (pl-64 on desktop so content doesn't get covered by fixed sidebar) -->
    <div class="lg:pl-64 flex-1 flex flex-col min-w-0 min-h-screen">
        
        <!-- Topbar Header (High Contrast Clean Light Theme, Sticky to Viewport Top) -->
        <header class="gaspro-main-navbar sticky top-0 z-20 h-20 bg-white border-b border-slate-200 px-4 sm:px-6 lg:px-8 flex items-center justify-between shrink-0 shadow-sm">
            <div class="flex items-center gap-3 sm:gap-4">
                <!-- Mobile Hamburger Button -->
                <button type="button" onclick="toggleAdminSidebar()" class="lg:hidden p-2 rounded-xl text-slate-700 hover:text-slate-900 hover:bg-slate-100 transition" aria-label="Buka Menu Sidebar">
                    <i class="fa-solid fa-bars text-lg"></i>
                </button>
                <div>
                    <h1 class="text-xl font-black text-slate-900 hidden sm:block font-heading tracking-tight">
                        @yield('header_title', 'Dashboard Administrator')
                    </h1>
                    <span class="text-xs font-medium text-slate-500 hidden sm:block">PT. Gaspro Indonesia Sejahtera • Sistem Manajemen Pusat</span>
                    <span class="text-base font-black text-slate-900 sm:hidden font-heading tracking-tight">Gaspro Admin</span>
                </div>
            </div>

            <!-- Topbar Quick Links -->
            <div class="flex items-center gap-3 sm:gap-4">
                <a href="{{ route('home') }}" class="px-3.5 py-2 rounded-xl border border-slate-300 hover:border-[#C8102E] hover:text-[#C8102E] text-xs font-bold text-slate-700 bg-white hover:bg-slate-50 transition flex items-center gap-1.5 shadow-sm">
                    <i class="fa-solid fa-arrow-up-right-from-square text-[#C8102E]"></i>
                    <span class="hidden sm:inline">Lihat Web Publik</span>
                </a>

                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#C8102E] hover:bg-[#9B0B22] text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm cursor-pointer active:scale-95">
                        <i class="fa-solid fa-power-off"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </header>

        <!-- Flash Alert Message -->
        @if (session('success'))
            <div class="mx-4 sm:mx-6 lg:mx-8 mt-4 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-bold flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-sm text-emerald-600"></i>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 cursor-pointer">&times;</button>
            </div>
        @endif

        @if (session('error'))
            <div class="mx-4 sm:mx-6 lg:mx-8 mt-4 p-4 rounded-xl bg-red-50 border border-red-200 text-red-900 text-xs font-bold flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-triangle-exclamation text-sm text-red-600"></i>
                    <span>{{ session('error') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-900 cursor-pointer">&times;</button>
            </div>
        @endif

        <!-- Dynamic Admin Content -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 bg-slate-50 gaspro-page-content">
            @yield('content')
        </main>

    </div>

    <!-- Script Drawer Mobile Toggle -->
    <script>
        function toggleAdminSidebar() {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('admin-sidebar-backdrop');
            if (sidebar && backdrop) {
                const isClosed = sidebar.classList.contains('-translate-x-full');
                if (isClosed) {
                    sidebar.classList.remove('-translate-x-full');
                    sidebar.classList.add('translate-x-0');
                    backdrop.classList.remove('hidden');
                    document.body.classList.add('overflow-hidden', 'lg:overflow-auto');
                } else {
                    sidebar.classList.add('-translate-x-full');
                    sidebar.classList.remove('translate-x-0');
                    backdrop.classList.add('hidden');
                    document.body.classList.remove('overflow-hidden', 'lg:overflow-auto');
                }
            }
        }
    </script>
    <script src="{{ asset('js/gaspro-transitions.js') }}?v=2" defer></script>
    @stack('scripts')
</body>
</html>
