@extends('layouts.admin')

@section('title', 'Edit Profil Admin — GaSPro')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    {{-- Page Header --}}
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Edit Profil Admin</h1>
        <p class="text-sm text-slate-500 mt-1">Kelola informasi akun dan kata sandi Anda.</p>
    </div>

    {{-- Flash Success --}}
    @if(session('success'))
    <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl px-4 py-3 text-sm">
        <i class="fas fa-check-circle text-emerald-500 flex-shrink-0"></i>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    {{-- ——— Bagian 1: Edit Informasi Profil ——— --}}
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50">
            <h2 class="text-base font-semibold text-slate-900 flex items-center gap-2">
                <i class="fas fa-user-pen text-[#C8102E]"></i>
                Informasi Profil
            </h2>
            <p class="text-xs text-slate-500 mt-0.5">Perbarui nama lengkap dan username akun admin Anda.</p>
        </div>

        <form method="POST" action="{{ route('admin.profile.update') }}" class="p-6 space-y-5">
            @csrf
            @method('PUT')

            {{-- Validation Errors (profile form) --}}
            @if($errors->hasAny(['nama', 'username']))
            <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                <p class="text-sm font-semibold text-red-700 mb-2 flex items-center gap-2">
                    <i class="fas fa-triangle-exclamation"></i> Terdapat kesalahan:
                </p>
                <ul class="list-disc list-inside space-y-1">
                    @error('nama')<li class="text-sm text-red-600">{{ $message }}</li>@enderror
                    @error('username')<li class="text-sm text-red-600">{{ $message }}</li>@enderror
                </ul>
            </div>
            @endif

            <!-- Nama Lengkap -->
            <div>
                <label for="nama" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Nama Lengkap <span class="text-red-500">*</span>
                </label>
                <input
                    id="nama"
                    name="nama"
                    type="text"
                    required
                    value="{{ old('nama', $admin->nama) }}"
                    placeholder="Nama lengkap Anda"
                    class="w-full px-4 py-3 rounded-xl border {{ $errors->has('nama') ? 'border-red-400' : 'border-slate-300' }} text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-[#C8102E] focus:border-transparent transition"
                >
            </div>

            <!-- Username -->
            <div>
                <label for="username" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Username Admin <span class="text-red-500">*</span>
                </label>
                <input
                    id="username"
                    name="username"
                    type="text"
                    required
                    value="{{ old('username', $admin->username) }}"
                    placeholder="Username untuk login"
                    class="w-full px-4 py-3 rounded-xl border {{ $errors->has('username') ? 'border-red-400' : 'border-slate-300' }} text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-[#C8102E] focus:border-transparent transition"
                >
                <p class="mt-1 text-xs text-slate-400">Username harus unik di antara seluruh akun admin.</p>
            </div>

            <div class="pt-2">
                <button
                    type="submit"
                    class="inline-flex items-center gap-2 px-6 py-2.5 bg-[#C8102E] hover:bg-[#9B0B22] text-white font-semibold text-sm rounded-xl transition-colors shadow-sm"
                >
                    <i class="fas fa-floppy-disk"></i>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    {{-- ——— Bagian 2: Ubah Kata Sandi ——— --}}
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50">
            <h2 class="text-base font-semibold text-slate-900 flex items-center gap-2">
                <i class="fas fa-lock text-[#C8102E]"></i>
                Ubah Kata Sandi
            </h2>
            <p class="text-xs text-slate-500 mt-0.5">Verifikasi kata sandi saat ini sebelum membuat yang baru.</p>
        </div>

        <form method="POST" action="{{ route('admin.profile.password') }}" autocomplete="off" class="p-6 space-y-5">
            @csrf
            @method('PUT')

            {{-- Validation Errors (password form) --}}
            @if($errors->hasAny(['current_password', 'password']))
            <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                <p class="text-sm font-semibold text-red-700 mb-2 flex items-center gap-2">
                    <i class="fas fa-triangle-exclamation"></i> Terdapat kesalahan:
                </p>
                <ul class="list-disc list-inside space-y-1">
                    @error('current_password')<li class="text-sm text-red-600">{{ $message }}</li>@enderror
                    @error('password')<li class="text-sm text-red-600">{{ $message }}</li>@enderror
                </ul>
            </div>
            @endif

            <!-- Password Saat Ini -->
            <div>
                <label for="current_password" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Password Saat Ini <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input
                        id="current_password"
                        name="current_password"
                        type="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan password Anda saat ini"
                        value=""
                        class="w-full px-4 py-3 pr-12 rounded-xl border {{ $errors->has('current_password') ? 'border-red-400' : 'border-slate-300' }} text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-[#C8102E] focus:border-transparent transition"
                    >
                    <button type="button" onclick="togglePwd('current_password','cp_o','cp_c')" class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none" tabindex="-1">
                        <i id="cp_o" class="fas fa-eye text-sm"></i><i id="cp_c" class="fas fa-eye-slash text-sm hidden"></i>
                    </button>
                </div>
            </div>

            <!-- Password Baru -->
            <div>
                <label for="new_password" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Password Baru <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input
                        id="new_password"
                        name="password"
                        type="password"
                        required
                        autocomplete="new-password"
                        placeholder="Password baru (minimal 6 karakter)"
                        value=""
                        minlength="6"
                        class="w-full px-4 py-3 pr-12 rounded-xl border {{ $errors->has('password') ? 'border-red-400' : 'border-slate-300' }} text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-[#C8102E] focus:border-transparent transition"
                    >
                    <button type="button" onclick="togglePwd('new_password','np_o','np_c')" class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none" tabindex="-1">
                        <i id="np_o" class="fas fa-eye text-sm"></i><i id="np_c" class="fas fa-eye-slash text-sm hidden"></i>
                    </button>
                </div>
                <p class="mt-1 text-xs text-slate-400">Minimal 6 karakter.</p>
            </div>

            <!-- Konfirmasi Password Baru -->
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Konfirmasi Password Baru <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        required
                        autocomplete="new-password"
                        placeholder="Ulangi password baru"
                        value=""
                        class="w-full px-4 py-3 pr-12 rounded-xl border border-slate-300 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-[#C8102E] focus:border-transparent transition"
                    >
                    <button type="button" onclick="togglePwd('password_confirmation','pc_o','pc_c')" class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none" tabindex="-1">
                        <i id="pc_o" class="fas fa-eye text-sm"></i><i id="pc_c" class="fas fa-eye-slash text-sm hidden"></i>
                    </button>
                </div>
            </div>

            <div class="pt-2">
                <button
                    type="submit"
                    class="inline-flex items-center gap-2 px-6 py-2.5 bg-slate-800 hover:bg-slate-900 text-white font-semibold text-sm rounded-xl transition-colors shadow-sm"
                >
                    <i class="fas fa-key"></i>
                    Perbarui Kata Sandi
                </button>
            </div>
        </form>
    </div>

</div>

@push('scripts')
<script>
function togglePwd(inputId, openId, closeId) {
    const input = document.getElementById(inputId);
    const open  = document.getElementById(openId);
    const close = document.getElementById(closeId);
    if (!input) return;
    if (input.type === 'password') {
        input.type = 'text';
        open.classList.add('hidden');
        close.classList.remove('hidden');
    } else {
        input.type = 'password';
        open.classList.remove('hidden');
        close.classList.add('hidden');
    }
}
</script>
@endpush
@endsection
