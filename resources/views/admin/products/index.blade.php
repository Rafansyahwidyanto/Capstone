@extends('layouts.admin')

@section('title', 'Katalog & Stok Produk - Admin Gaspro')
@section('header_title', 'Manajemen Katalog & Stok Produk')

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-neutral-900 font-heading">Daftar Produk Gaspro</h2>
            <p class="text-xs text-neutral-500 mt-0.5">Seluruh perubahan harga, nama, stok, dan gambar di sini otomatis sinkron 100% ke etalase toko publik</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="px-4 py-2.5 rounded-xl bg-[#C8102E] hover:bg-[#9B0B22] text-white text-xs font-bold transition flex items-center gap-2 shadow-sm self-start sm:self-auto">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Produk Baru</span>
        </a>
    </div>

    @if (session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-circle-check text-emerald-600 text-sm"></i>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    @endif

    <!-- Products Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3 bg-slate-50">
            <div class="text-xs font-bold text-slate-700">
                Total: <span class="text-[#C8102E] font-black">{{ count($products) }}</span> Varian Produk Terdaftar di MySQL
            </div>
            <a href="{{ route('products.index') }}" target="_blank" class="text-xs font-bold text-[#C8102E] hover:underline flex items-center gap-1">
                <span>Lihat Tampilan di Katalog Publik</span>
                <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-800">
                <thead class="bg-slate-100 text-slate-700 uppercase tracking-wider border-b border-slate-200 font-bold">
                    <tr>
                        <th class="py-3.5 px-6">ID & Produk</th>
                        <th class="py-3.5 px-6">Kategori</th>
                        <th class="py-3.5 px-6">Kemasan & Berat</th>
                        <th class="py-3.5 px-6">Harga Online</th>
                        <th class="py-3.5 px-6">Stok Gudang</th>
                        <th class="py-3.5 px-6">Status</th>
                        <th class="py-3.5 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($products as $p)
                        @php
                            $id = $p->id_produk ?? $p['id_produk'] ?? $p['id'];
                            $name = $p->nama_produk ?? $p['nama_produk'] ?? $p['name'];
                            $slug = $p->slug ?? $p['slug'];
                            $categoryName = $p->category?->nama_kategori ?? ($p['category'] ?? 'Chemical Otomotif');
                            $size = $p->ukuran ?? ($p['size'] ?? 'KLG');
                            $weight = (int) ($p->berat ?? ($p['berat'] ?? 500));
                            $price = (float) ($p->harga ?? $p['price']);
                            $stock = (int) ($p->stok ?? $p['stock']);
                            $isAktif = isset($p->status_aktif) ? $p->status_aktif : (($p['status'] ?? 'Aktif') === 'Aktif');
                            $img = $p->image ?: ($p->gambar ?: 'products/01_AC_Cleaner_250ML.jpg');
                            $cleanImg = ltrim(str_replace('storage/', '', $img), '/');
                        @endphp
                        <tr class="bg-white even:bg-slate-50/60 hover:bg-slate-100 transition">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-xl bg-slate-100 border border-slate-200 p-1 flex items-center justify-center shrink-0 overflow-hidden shadow-sm">
                                        <img src="{{ asset('storage/' . $cleanImg) }}" alt="{{ $name }}" class="w-full h-full object-contain">
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-900 text-sm">{{ $name }}</div>
                                        <div class="text-[10px] text-slate-400">ID: #{{ $id }} • Slug: {{ $slug }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6 font-semibold text-slate-700">
                                <span class="px-2.5 py-1 rounded-full bg-slate-100 border border-slate-200 text-[11px] font-bold text-slate-800">
                                    {{ $categoryName }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-slate-600 font-medium">
                                <span class="px-2 py-0.5 rounded bg-slate-100 border border-slate-200 font-bold text-slate-800 text-[11px]">{{ $size }}</span>
                                <div class="text-[11px] text-slate-500 mt-1">{{ number_format($weight, 0, ',', '.') }} gram</div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-black text-sm text-slate-900">Rp {{ number_format($price, 0, ',', '.') }}</div>
                            </td>
                            <td class="py-4 px-6">
                                @if ($stock > 30)
                                    <span class="font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 rounded-full">{{ number_format($stock, 0, ',', '.') }} unit</span>
                                @elseif ($stock > 0)
                                    <span class="font-bold text-amber-800 bg-amber-50 border border-amber-200 px-2.5 py-0.5 rounded-full">{{ $stock }} unit (Menipis)</span>
                                @else
                                    <span class="font-bold text-red-700 bg-red-50 border border-red-200 px-2.5 py-0.5 rounded-full">Habis</span>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $isAktif ? 'bg-emerald-100 text-emerald-900 border border-emerald-300' : 'bg-slate-200 text-slate-700 border border-slate-300' }}">
                                    {{ $isAktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.products.edit', $id) }}" class="p-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 transition border border-slate-200" title="Edit Data">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk {{ addslashes($name) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 transition border border-red-200" title="Hapus Produk">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                <i class="fa-solid fa-boxes-stacked text-3xl mb-2 block"></i>
                                Belum ada data produk di database MySQL.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
