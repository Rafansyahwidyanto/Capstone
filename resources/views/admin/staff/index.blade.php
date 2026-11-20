@extends('layouts.admin')

@section('title', 'Manajemen Staf Admin — GaSPro')

@section('content')
<div class="space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Manajemen Staf Admin</h1>
            <p class="text-sm text-slate-500 mt-1">Kelola seluruh akun karyawan yang memiliki akses panel admin Gaspro.</p>
        </div>
        <button
            onclick="document.getElementById('modalTambah').classList.remove('hidden')"
            class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#C8102E] hover:bg-[#9B0B22] text-white font-semibold text-sm rounded-xl transition-colors shadow-sm"
        >
            <i class="fas fa-user-plus"></i>
            Tambah Admin Baru
        </button>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
    <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl px-4 py-3 text-sm">
        <i class="fas fa-check-circle text-emerald-500 flex-shrink-0"></i>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    @if(session('error'))
    <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-800 rounded-xl px-4 py-3 text-sm">
        <i class="fas fa-exclamation-circle text-red-500 flex-shrink-0"></i>
        <span>{{ session('error') }}</span>
    </div>
    @endif

    {{-- Staff Table --}}
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-base font-semibold text-slate-900 flex items-center gap-2">
                <i class="fas fa-users text-[#C8102E]"></i>
                Daftar Akun Admin ({{ $staffList->count() }} akun)
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200">
                        <th class="text-left px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider w-10">#</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Nama Lengkap</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Username</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="text-center px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($staffList as $index => $staff)
                    <tr class="hover:bg-slate-50 transition-colors {{ $staff->id_admin == $currentAdmin->id_admin ? 'bg-blue-50/40' : '' }}">
                        <td class="px-6 py-4 text-slate-500 font-mono text-xs">{{ $index + 1 }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center text-slate-600 font-bold text-xs flex-shrink-0">
                                    {{ strtoupper(substr($staff->nama, 0, 1)) }}
                                </div>
                                <span class="font-medium text-slate-900">{{ $staff->nama }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-slate-600 font-mono">{{ $staff->username }}</td>
                        <td class="px-6 py-4">
                            @if($staff->id_admin == $currentAdmin->id_admin)
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold">
                                <i class="fas fa-circle-check text-[10px]"></i> Anda (Login)
                            </span>
                            @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-semibold">
                                <i class="fas fa-user text-[10px]"></i> Karyawan
                            </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($staff->id_admin != $currentAdmin->id_admin)
                            <form method="POST" action="{{ route('admin.staff.destroy', $staff->id_admin) }}"
                                onsubmit="return confirm('Hapus akun admin \"{{ $staff->username }}\"? Tindakan ini tidak dapat dibatalkan.')"
                                class="inline"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 hover:text-red-700 border border-red-200 rounded-lg text-xs font-semibold transition-colors"
                                >
                                    <i class="fas fa-trash-can text-[11px]"></i>
                                    Hapus
                                </button>
                            </form>
                            @else
                            <span class="text-xs text-slate-400 italic">Tidak dapat dihapus</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                            <i class="fas fa-users-slash text-3xl mb-3 block"></i>
                            Belum ada akun admin yang terdaftar.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- Modal Tambah Admin Baru --}}
<div id="modalTambah" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="document.getElementById('modalTambah').classList.add('hidden')"></div>

    <!-- Modal Card -->
    <div class="relative z-10 w-full max-w-md bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-200 bg-slate-50">
            <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                <i class="fas fa-user-plus text-[#C8102E]"></i>
                Tambah Admin Karyawan Baru
            </h3>
            <button onclick="document.getElementById('modalTambah').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 transition">
                <i class="fas fa-xmark text-lg"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('admin.staff.store') }}" autocomplete="off" class="p-6 space-y-4">
            @csrf

            {{-- Validation Errors from modal submit --}}
            @if($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-xl p-3">
                <ul class="space-y-1">
                    @foreach($errors->all() as $e)
                    <li class="text-xs text-red-600 flex items-start gap-1.5"><i class="fas fa-circle-exclamation mt-0.5 flex-shrink-0"></i>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- Nama -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                <input name="nama" type="text" required autocomplete="off" value="{{ old('nama') }}"
                    placeholder="Nama lengkap karyawan"
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-[#C8102E] focus:border-transparent transition">
            </div>

            <!-- Username -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Username Admin <span class="text-red-500">*</span></label>
                <input name="username" type="text" required autocomplete="off" value="{{ old('username') }}"
                    placeholder="Username unik untuk login"
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-[#C8102E] focus:border-transparent transition">
            </div>

            <!-- Password -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Kata Sandi <span class="text-red-500">*</span></label>
                <input name="password" type="password" required autocomplete="new-password" value=""
                    placeholder="Minimal 6 karakter" minlength="6"
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-[#C8102E] focus:border-transparent transition">
            </div>

            <!-- Konfirmasi Password -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Kata Sandi <span class="text-red-500">*</span></label>
                <input name="password_confirmation" type="password" required autocomplete="new-password" value=""
                    placeholder="Ulangi kata sandi"
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-[#C8102E] focus:border-transparent transition">
            </div>

            <!-- Actions -->
            <div class="flex gap-3 pt-2">
                <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')"
                    class="flex-1 py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-sm font-medium transition-colors">
                    Batal
                </button>
                <button type="submit"
                    class="flex-1 py-2.5 rounded-xl bg-[#C8102E] hover:bg-[#9B0B22] text-white text-sm font-semibold transition-colors flex items-center justify-center gap-2">
                    <i class="fas fa-user-plus text-xs"></i> Tambahkan
                </button>
            </div>
        </form>
    </div>
</div>

@if($errors->any())
<script>
    // Auto-buka modal jika ada error validasi dari store
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('modalTambah').classList.remove('hidden');
    });
</script>
@endif
@endsection
