@extends('layouts.admin')

@section('title', 'Kategori Produk - Admin Gaspro')
@section('header_title', 'Manajemen Kategori Produk')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900 font-heading">Kategori Produk Gaspro</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola klasifikasi lini chemical otomotif yang tampil pada filter katalog toko</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Form Tambah Kategori (Left 4 cols) -->
        <div class="lg:col-span-4">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
                <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-plus text-[#C8102E]"></i>
                    <span>Tambah Kategori Baru</span>
                </h3>

                <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="space-y-1">
                        <label for="name" class="text-xs font-bold text-slate-700">Nama Kategori *</label>
                        <input type="text" id="name" name="name" required placeholder="Contoh: Brake & Clutch Fluid" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-slate-900 text-sm outline-none focus:border-[#C8102E] focus:ring-1 focus:ring-[#C8102E] placeholder-slate-400">
                    </div>

                    <button type="submit" class="w-full py-2.5 rounded-xl bg-[#C8102E] hover:bg-[#9B0B22] text-white text-xs font-bold transition shadow-sm flex items-center justify-center gap-2 cursor-pointer active:scale-95">
                        <i class="fa-solid fa-plus"></i>
                        <span>Tambahkan Kategori</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Tabel Daftar Kategori (Right 8 cols) -->
        <div class="lg:col-span-8">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-800">
                        <thead class="bg-slate-100 text-slate-700 uppercase tracking-wider border-b border-slate-200 font-bold">
                            <tr>
                                <th class="py-3.5 px-6">ID</th>
                                <th class="py-3.5 px-6">Nama Kategori</th>
                                <th class="py-3.5 px-6">Slug URL</th>
                                <th class="py-3.5 px-6 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($categories as $cat)
                                <tr class="bg-white even:bg-slate-50/60 hover:bg-slate-100 transition">
                                    <td class="py-4 px-6 font-bold text-slate-400">
                                        #{{ $cat->id_kategori }}
                                    </td>
                                    <td class="py-4 px-6 font-bold text-slate-900 text-sm">
                                        {{ $cat->nama_kategori }}
                                        @if($cat->products_count > 0)
                                            <span class="ml-1 text-[11px] text-slate-500 font-semibold">({{ $cat->products_count }} produk)</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-6 text-slate-600 font-mono text-[11px]">
                                        /products?category={{ $cat->slug }}
                                    </td>
                                    <td class="py-4 px-6 text-center">
                                        <form action="{{ route('admin.categories.destroy', $cat->id_kategori) }}" method="POST" onsubmit="return confirm('Hapus kategori {{ addslashes($cat->nama_kategori) }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 transition cursor-pointer" title="Hapus Kategori">
                                                <i class="fa-regular fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-12 text-center text-slate-400">Belum ada kategori terdaftar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
