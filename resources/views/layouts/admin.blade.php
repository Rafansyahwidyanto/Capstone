<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - Gaspro Automotive Care</title>
    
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
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen flex antialiased">

    <!-- Sidebar Navigation -->
    <aside class="w-64 bg-slate-950 text-white flex flex-col shrink-0 border-r border-slate-800 hidden md:flex">
        
        <!-- Sidebar Brand -->
        <a href="{{ route('admin.dashboard') }}" class="h-20 flex items-center px-6 border-b border-slate-800 gap-3 group">
            <div class="w-10 h-10 rounded-xl bg-[#C8102E] flex items-center justify-center text-white font-black text-xl shadow-md shadow-red-900/40 group-hover:scale-105 transition-transform">
                <i class="fa-solid fa-bolt"></i>
            </div>
            <div>
                <span class="block font-black text-xl tracking-tight text-white font-heading">GASPRO</span>
                <span class="block text-[9px] font-bold tracking-widest text-[#C8102E] uppercase -mt-0.5">Admin Management</span>
            </div>
        </a>

        <!-- Sidebar Navigation Menu -->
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

            <!-- Pesanan Masuk & Verifikasi QRIS -->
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

            <div class="pt-6 px-3 pb-2 text-[10px] font-bold uppercase tracking-wider text-slate-500">Toko Publik</div>

            <a href="{{ route('home') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-300 hover:bg-slate-800 hover:text-white transition">
                <i class="fa-solid fa-store w-5 text-center text-[#C8102E]"></i>
                <span>Kunjungi Toko ↗</span>
            </a>
        </div>

        <!-- Sidebar User Footer -->
        <div class="p-4 border-t border-slate-800 bg-slate-900">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-[#C8102E] flex items-center justify-center font-bold text-white text-sm shadow-sm">
                        AD
                    </div>
                    <div>
                        <div class="text-xs font-bold text-white">{{ Auth::guard('admin')->user()->nama ?? 'Admin Gaspro' }}</div>
                        <div class="text-[10px] text-slate-400">Super Administrator</div>
                    </div>
                </div>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" title="Logout" class="p-2 text-slate-400 hover:text-red-400 transition cursor-pointer">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    </button>
                </form>
            </div>
        </div>

    </aside>

    <!-- Main Admin Container -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        
        <!-- Topbar Header (High Contrast Clean Light Theme) -->
        <header class="h-20 bg-white border-b border-slate-200 px-6 sm:px-8 flex items-center justify-between shrink-0 shadow-sm z-10">
            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" class="md:hidden flex items-center gap-2 text-sm font-bold text-[#C8102E]">
                    <i class="fa-solid fa-bolt"></i> Gaspro
                </a>
                <div>
                    <h1 class="text-xl font-black text-slate-900 hidden sm:block font-heading tracking-tight">
                        @yield('header_title', 'Dashboard Administrator')
                    </h1>
                    <span class="text-xs font-medium text-slate-500 hidden sm:block">PT. Gaspro Indonesia Sejahtera • Sistem Manajemen Pusat</span>
                </div>
            </div>

            <!-- Topbar Quick Links -->
            <div class="flex items-center gap-3 sm:gap-4">
                <!-- Mobile Navigation Links -->
                <div class="flex md:hidden items-center gap-2 text-xs">
                    <a href="{{ route('admin.products.index') }}" class="p-2 rounded bg-slate-100 text-slate-700" title="Produk"><i class="fa-solid fa-boxes-stacked"></i></a>
                    <a href="{{ route('admin.orders.index') }}" class="p-2 rounded bg-slate-100 text-slate-700" title="Pesanan"><i class="fa-solid fa-receipt"></i></a>
                </div>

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
            <div class="mx-6 sm:mx-8 mt-4 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-bold flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-sm text-emerald-600"></i>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900">&times;</button>
            </div>
        @endif

        @if (session('error'))
            <div class="mx-6 sm:mx-8 mt-4 p-4 rounded-xl bg-red-50 border border-red-200 text-red-900 text-xs font-bold flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-triangle-exclamation text-sm text-red-600"></i>
                    <span>{{ session('error') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-900">&times;</button>
            </div>
        @endif

        <!-- Dynamic Admin Content -->
        <main class="flex-1 overflow-y-auto p-6 md:p-8 bg-slate-50">
            @yield('content')
        </main>

    </div>

    @stack('scripts')
</body>
</html>
