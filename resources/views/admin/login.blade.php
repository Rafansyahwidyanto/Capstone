<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator - Gaspro Automotive Care</title>

    <!-- Favicon Resmi GaSPro -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon-gaspro.svg') }}?v=2">
    <link rel="icon" type="image/png" sizes="180x180" href="{{ asset('favicon-gaspro.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon-gaspro.png') }}?v=2">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Montserrat:wght@700;800&display=swap" rel="stylesheet">
    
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
                            charcoal: '#1A1A1A'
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
</head>
<body class="bg-slate-900 text-white min-h-screen flex items-center justify-center p-4 antialiased">

    <div class="max-w-md w-full space-y-8 bg-slate-950 p-8 sm:p-10 rounded-3xl border border-slate-800 shadow-2xl relative overflow-hidden">
        
        <!-- Decorative Red Glow -->
        <div class="absolute -top-12 -right-12 w-48 h-48 bg-[#C8102E]/20 rounded-full blur-3xl pointer-events-none"></div>

        <!-- Header Brand -->
        <div class="text-center space-y-3 relative z-10">
            <div class="inline-flex items-center justify-center">
                <x-gaspro-logo class="w-16 h-16 drop-shadow-xl" />
            </div>
            <div>
                <h1 class="text-2xl font-black tracking-tight text-white font-heading">
                    GASPRO ADMIN
                </h1>
                <p class="text-xs text-slate-400 mt-1">
                    Panel Manajemen Verifikasi Pembayaran & Toko
                </p>
            </div>
        </div>

        <!-- Session Flash Alerts -->
        @if (session('success'))
            <div class="p-3.5 rounded-xl bg-emerald-950/60 border border-emerald-800/80 text-emerald-200 text-xs font-semibold flex items-center gap-2">
                <i class="fa-solid fa-circle-check text-emerald-400 text-sm shrink-0"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="p-3.5 rounded-xl bg-red-950/60 border border-red-800/80 text-red-200 text-xs font-semibold flex items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation text-red-400 text-sm shrink-0"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="p-3.5 rounded-xl bg-red-950/60 border border-red-800/80 text-red-200 text-xs font-semibold space-y-1">
                @foreach ($errors->all() as $err)
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-circle-exclamation text-red-400 text-xs shrink-0"></i>
                        <span>{{ $err }}</span>
                    </div>
                @endforeach
            </div>
        @endif

        @if (session('info'))
            <div class="p-3.5 rounded-xl bg-blue-950/60 border border-blue-800/80 text-blue-200 text-xs font-semibold flex items-center gap-2">
                <i class="fa-solid fa-circle-info text-blue-400 text-sm shrink-0"></i>
                <span>{{ session('info') }}</span>
            </div>
        @endif

        <!-- Form Login Admin (Input Kosong saat pertama dibuka) -->
        <form action="{{ route('admin.login.post') }}" method="POST" autocomplete="off" class="space-y-4 relative z-10">
            @csrf
            
            <div class="space-y-1">
                <label for="username" class="text-xs font-bold text-slate-300">Username Admin</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500 text-sm">
                        <i class="fa-solid fa-user-shield"></i>
                    </span>
                    <input type="text"
                           id="username"
                           name="username"
                           value="{{ old('username') }}"
                           required
                           autocomplete="off"
                           placeholder="Masukkan username admin"
                           class="w-full pl-10 pr-3.5 py-3 rounded-xl border border-slate-700 bg-slate-900 text-white placeholder-slate-500 text-sm outline-none focus:border-[#C8102E] focus:ring-1 focus:ring-[#C8102E]">
                </div>
            </div>

            <div class="space-y-1">
                <label for="password" class="text-xs font-bold text-slate-300">Kata Sandi</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500 text-sm">
                        <i class="fa-solid fa-key"></i>
                    </span>
                    <input type="password"
                           id="password"
                           name="password"
                           value=""
                           required
                           autocomplete="new-password"
                           placeholder="Masukkan kata sandi admin"
                           class="w-full pl-10 pr-3.5 py-3 rounded-xl border border-slate-700 bg-slate-900 text-white placeholder-slate-500 text-sm outline-none focus:border-[#C8102E] focus:ring-1 focus:ring-[#C8102E]">
                </div>
                <div class="mt-2 flex justify-end">
                    <a href="{{ route('admin.forgot-password') }}" class="text-xs text-red-400 hover:text-red-300 font-semibold hover:underline transition">
                        Lupa Password?
                    </a>
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full py-3.5 rounded-xl bg-[#C8102E] hover:bg-[#9B0B22] text-white font-bold text-sm transition shadow-lg shadow-red-900/50 flex items-center justify-center gap-2 cursor-pointer active:scale-95">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>Masuk ke Panel Dashboard</span>
                </button>
            </div>
        </form>

        <!-- Register & Back Link -->
        <div class="pt-4 border-t border-slate-800 text-center relative z-10 space-y-3">
            <p class="text-xs text-slate-500">
                Belum punya akun admin?
                <a href="{{ route('admin.register') }}" class="text-[#C8102E] hover:text-red-400 font-semibold transition-colors ml-1">
                    Daftar Akun Karyawan Gaspro
                </a>
            </p>
            <a href="{{ route('home') }}" class="text-slate-500 hover:text-white transition flex items-center justify-center gap-1.5 text-xs font-medium">
                <i class="fa-solid fa-arrow-left text-[10px]"></i>
                <span>Kembali ke Website Publik Gaspro</span>
            </a>
        </div>

    </div>

</body>
</html>
