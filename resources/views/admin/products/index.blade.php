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
    <div class="bg-white rounded-2xl border border-neutral-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-neutral-100 flex flex-wrap items-center justify-between gap-3 bg-neutral-50/50">
            <div class="text-xs font-bold text-neutral-600">
                Total: <span class="text-[#C8102E] font-black">{{ count($products) }}</span> Varian Produk Terdaftar di MySQL
            </div>
            <a href="{{ route('products.index') }}" target="_blank" class="text-xs font-bold text-[#C8102E] hover:underline flex items-center gap-1">
                <span>Lihat Tampilan di Katalog Publik</span>
                <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-neutral-700">
                <thead class="bg-neutral-50 text-neutral-500 uppercase tracking-wider border-b border-neutral-200 font-bold">
                    <tr>
                        <th class="py-3.5 px-6">ID & Produk</th>
                        <th class="py-3.5 px-6">Kategori</th>
                        <th class="py-3.5 px-6">Ukuran</th>
                        <th class="py-3.5 px-6">Harga Jual</th>
                        <th class="py-3.5 px-6">Stok Gudang</th>
                        <th class="py-3.5 px-6">Status</th>
                        <th class="py-3.5 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100">
                    @forelse ($products as $p)
                        @php
                            $id = $p->id_produk ?? $p['id_produk'] ?? $p['id'];
                            $name = $p->nama_produk ?? $p['nama_produk'] ?? $p['name'];
                            $slug = $p->slug ?? $p['slug'];
                            $categoryName = $p->category?->nama_kategori ?? ($p['category'] ?? 'Chemical Otomotif');
                            $size = $p->ukuran ?? ($p['size'] ?? '1 Liter');
                            $price = (float) ($p->harga ?? $p['price']);
                            $originalPrice = $price * 1.18;
                            $stock = (int) ($p->stok ?? $p['stock']);
                            $isAktif = isset($p->status_aktif) ? $p->status_aktif : (($p['status'] ?? 'Aktif') === 'Aktif');
                            $img = $p->image ?: ($p->gambar ?: 'products/01_Carburator-Cleaner.jpg');
                            $cleanImg = ltrim(str_replace('storage/', '', $img), '/');
                        @endphp
                        <tr class="hover:bg-neutral-50/80 transition">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-xl bg-neutral-100 border border-neutral-200 p-1 flex items-center justify-center shrink-0 overflow-hidden">
                                        <img src="{{ asset('storage/' . $cleanImg) }}" alt="{{ $name }}" class="w-full h-full object-contain">
                                    </div>
                                    <div>
                                        <div class="font-bold text-neutral-900 text-sm">{{ $name }}</div>
                                        <div class="text-[10px] text-neutral-400">ID: #{{ $id }} • Slug: {{ $slug }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6 font-medium text-neutral-700">
                                <span class="px-2.5 py-0.5 rounded-full bg-neutral-100 text-[11px] font-semibold">
                                    {{ $categoryName }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-neutral-500">
                                {{ $size }}
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-black text-sm text-[#111111]">Rp {{ number_format($price, 0, ',', '.') }}</div>
                                <div class="text-[10px] text-neutral-400 line-through">Rp {{ number_format($originalPrice, 0, ',', '.') }}</div>
                            </td>
                            <td class="py-4 px-6">
                                @if ($stock > 30)
                                    <span class="font-bold text-emerald-600">{{ number_format($stock, 0, ',', '.') }} unit</span>
                                @elseif ($stock > 0)
                                    <span class="font-bold text-amber-600">{{ $stock }} unit (Menipis)</span>
                                @else
                                    <span class="font-bold text-red-600">Habis</span>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $isAktif ? 'bg-emerald-100 text-emerald-800' : 'bg-neutral-200 text-neutral-700' }}">
                                    {{ $isAktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.products.edit', $id) }}" class="p-2 rounded-lg bg-neutral-100 hover:bg-neutral-200 text-neutral-700 transition" title="Edit Data">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk {{ addslashes($name) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 transition" title="Hapus Produk">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-neutral-400">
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
