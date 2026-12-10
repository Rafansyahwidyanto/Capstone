<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password Admin - Gaspro Automotive Care</title>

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
        <div class="absolute -bottom-12 -left-12 w-32 h-32 bg-[#C8102E]/10 rounded-full blur-2xl pointer-events-none"></div>

        <!-- Header Brand -->
        <div class="text-center space-y-3 relative z-10">
            <div class="inline-flex items-center justify-center">
                <x-gaspro-logo class="w-16 h-16 drop-shadow-xl" />
            </div>
            <div>
                <h1 class="text-2xl font-black tracking-tight text-white font-heading">
                    RESET PASSWORD ADMIN
                </h1>
                <p class="text-xs text-slate-400 mt-1">
                    Verifikasi identitas karyawan Gaspro
                </p>
            </div>
        </div>

        <!-- Flash Alerts -->
        @if(session('success'))
        <div class="relative z-10 flex items-start gap-3 bg-emerald-900/40 border border-emerald-700/60 rounded-2xl p-4">
            <i class="fas fa-check-circle text-emerald-400 mt-0.5 flex-shrink-0"></i>
            <p class="text-sm text-emerald-300">{{ session('success') }}</p>
        </div>
        @endif

        @if(session('error'))
        <div class="relative z-10 flex items-start gap-3 bg-red-900/40 border border-red-700/60 rounded-2xl p-4">
            <i class="fas fa-exclamation-circle text-red-400 mt-0.5 flex-shrink-0"></i>
            <p class="text-sm text-red-300">{{ session('error') }}</p>
        </div>
        @endif

        @if($errors->any())
        <div class="relative z-10 bg-red-900/30 border border-red-700/60 rounded-2xl p-4">
            <p class="text-sm font-semibold text-red-300 mb-2 flex items-center gap-2">
                <i class="fas fa-triangle-exclamation"></i> Terdapat kesalahan:
            </p>
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                <li class="text-sm text-red-400">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Info Box -->
        <div class="relative z-10 flex items-start gap-3 bg-amber-900/20 border border-amber-700/40 rounded-2xl p-4">
            <i class="fas fa-info-circle text-amber-400 mt-0.5 flex-shrink-0"></i>
            <p class="text-xs text-amber-300 leading-relaxed">
                Kode otorisasi dapat diperoleh dari manajemen <strong>PT. Gaspro Indonesia Sejahtera</strong>.
                Hubungi supervisor atau administrator sistem jika Anda belum memiliki kode ini.
            </p>
        </div>

        <!-- Form -->
        <form method="POST" action="{{ route('admin.forgot-password.post') }}" autocomplete="off" class="space-y-5 relative z-10">
            @csrf

            <!-- Username -->
            <div>
                <label for="username" class="block text-sm font-medium text-slate-300 mb-1.5">
                    <i class="fas fa-user mr-1.5 text-slate-400"></i>Username Admin
                    <span class="text-[#C8102E]"> *</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fas fa-id-badge text-slate-500 text-sm"></i>
                    </div>
                    <input
                        id="username"
                        name="username"
                        type="text"
                        required
                        autocomplete="off"
                        placeholder="Masukkan username admin"
                        value=""
                        class="w-full pl-11 pr-4 py-3 rounded-xl bg-slate-800 border border-slate-700 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-[#C8102E] focus:border-transparent transition text-sm"
                    >
                </div>
            </div>

            <!-- Secret Code -->
            <div>
                <label for="secret_code" class="block text-sm font-medium text-slate-300 mb-1.5">
                    <i class="fas fa-key mr-1.5 text-slate-400"></i>Kode Otorisasi Karyawan
                    <span class="text-[#C8102E]"> *</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fas fa-shield-halved text-slate-500 text-sm"></i>
                    </div>
                    <input
                        id="secret_code"
                        name="secret_code"
                        type="text"
                        required
                        autocomplete="off"
                        placeholder="Kode otorisasi karyawan Gaspro"
                        value=""
                        class="w-full pl-11 pr-4 py-3 rounded-xl bg-slate-800 border border-slate-700 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-[#C8102E] focus:border-transparent transition text-sm"
                    >
                </div>
            </div>

            <!-- Password Baru -->
            <div>
                <label for="password" class="block text-sm font-medium text-slate-300 mb-1.5">
                    <i class="fas fa-lock mr-1.5 text-slate-400"></i>Kata Sandi Baru
                    <span class="text-[#C8102E]"> *</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fas fa-lock text-slate-500 text-sm"></i>
                    </div>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="new-password"
                        placeholder="Kata sandi baru (minimal 6 karakter)"
                        value=""
                        minlength="6"
                        class="w-full pl-11 pr-12 py-3 rounded-xl bg-slate-800 border border-slate-700 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-[#C8102E] focus:border-transparent transition text-sm"
                    >
                    <button
                        type="button"
                        onclick="togglePassword('password', 'eyeBtn1', 'eyeOpen1', 'eyeClose1')"
                        class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-slate-200 focus:outline-none transition"
                        tabindex="-1"
                    >
                        <i id="eyeOpen1" class="fas fa-eye text-sm"></i>
                        <i id="eyeClose1" class="fas fa-eye-slash text-sm hidden"></i>
                    </button>
                </div>
                <p class="mt-1 text-xs text-slate-500">Minimal 6 karakter</p>
            </div>

            <!-- Konfirmasi Password -->
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-slate-300 mb-1.5">
                    <i class="fas fa-lock-open mr-1.5 text-slate-400"></i>Ulangi Kata Sandi Baru
                    <span class="text-[#C8102E]"> *</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fas fa-lock-open text-slate-500 text-sm"></i>
                    </div>
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        required
                        autocomplete="new-password"
                        placeholder="Ulangi kata sandi baru"
                        value=""
                        class="w-full pl-11 pr-12 py-3 rounded-xl bg-slate-800 border border-slate-700 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-[#C8102E] focus:border-transparent transition text-sm"
                    >
                    <button
                        type="button"
                        onclick="togglePassword('password_confirmation', 'eyeBtn2', 'eyeOpen2', 'eyeClose2')"
                        class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-slate-200 focus:outline-none transition"
                        tabindex="-1"
                    >
                        <i id="eyeOpen2" class="fas fa-eye text-sm"></i>
                        <i id="eyeClose2" class="fas fa-eye-slash text-sm hidden"></i>
                    </button>
                </div>
            </div>

            <!-- Submit Button -->
            <button
                type="submit"
                class="w-full flex items-center justify-center gap-2 py-3.5 px-6 rounded-xl bg-[#C8102E] hover:bg-[#9B0B22] active:bg-[#7a0820] text-white font-bold text-sm tracking-wide transition-colors shadow-lg shadow-[#C8102E]/20 focus:outline-none focus:ring-2 focus:ring-[#C8102E] focus:ring-offset-2 focus:ring-offset-slate-950"
            >
                <i class="fas fa-shield-halved"></i>
                Reset Password Admin
            </button>
        </form>

        <!-- Back link -->
        <div class="relative z-10 text-center pt-2 border-t border-slate-800">
            <a href="{{ route('admin.login') }}" class="inline-flex items-center gap-1.5 text-sm text-slate-400 hover:text-white transition-colors">
                <i class="fas fa-arrow-left text-xs"></i>
                Kembali ke Halaman Login Admin
            </a>
        </div>

    </div>

    <script>
    function togglePassword(inputId, btnId, openIconId, closeIconId) {
        const input = document.getElementById(inputId);
        const openIcon = document.getElementById(openIconId);
        const closeIcon = document.getElementById(closeIconId);
        if (!input) return;

        if (input.type === 'password') {
            input.type = 'text';
            if (openIcon) openIcon.classList.add('hidden');
            if (closeIcon) closeIcon.classList.remove('hidden');
        } else {
            input.type = 'password';
            if (openIcon) openIcon.classList.remove('hidden');
            if (closeIcon) closeIcon.classList.add('hidden');
        }
    }
    </script>

</body>
</html>
