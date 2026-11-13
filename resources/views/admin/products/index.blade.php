@extends('layouts.admin')

@section('title', 'Katalog & Stok Produk - Admin Gaspro')
@section('header_title', 'Manajemen Katalog & Stok Produk')

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-neutral-900 font-heading">Daftar Produk Gaspro</h2>
            <p class="text-xs text-neutral-500 mt-0.5">Seluruh perubahan harga, nama, dan stok di sini otomatis sinkron ke etalase toko depan</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="px-4 py-2.5 rounded-xl bg-[#C8102E] hover:bg-[#9B0B22] text-white text-xs font-bold transition flex items-center gap-2 shadow-sm self-start sm:self-auto">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Produk Baru</span>
        </a>
    </div>

    <!-- Products Table Card -->
    <div class="bg-white rounded-2xl border border-neutral-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-neutral-100 flex flex-wrap items-center justify-between gap-3 bg-neutral-50/50">
            <div class="text-xs font-bold text-neutral-600">
                Total: <span class="text-[#C8102E] font-black">{{ count($products) }}</span> Varian Produk Terdaftar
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
                        <th class="py-3.5 px-6">Stok Fisik</th>
                        <th class="py-3.5 px-6">Status</th>
                        <th class="py-3.5 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100">
                    @forelse ($products as $p)
                        <tr class="hover:bg-neutral-50/80 transition">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-red-50 text-[#C8102E] flex items-center justify-center text-lg shrink-0">
                                        <i class="fa-solid {{ $p['image_icon'] ?? 'fa-bottle-droplet' }}"></i>
                                    </div>
                                    <div>
                                        <div class="font-bold text-neutral-900 text-sm">{{ $p['name'] }}</div>
                                        <div class="text-[10px] text-neutral-400">Slug: {{ $p['slug'] }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6 font-medium text-neutral-700">
                                {{ $p['category'] }}
                            </td>
                            <td class="py-4 px-6 text-neutral-500">
                                {{ $p['size'] ?? '1 Liter' }}
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-black text-sm text-[#111111]">Rp {{ number_format($p['price'], 0, ',', '.') }}</div>
                                @if (isset($p['original_price']) && $p['original_price'] > $p['price'])
                                    <div class="text-[10px] text-neutral-400 line-through">Rp {{ number_format($p['original_price'], 0, ',', '.') }}</div>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                @if ($p['stock'] > 50)
                                    <span class="font-bold text-emerald-600">{{ $p['stock'] }} unit</span>
                                @else
                                    <span class="font-bold text-amber-600">{{ $p['stock'] }} unit (Menipis)</span>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ ($p['status'] ?? 'Aktif') === 'Aktif' ? 'bg-emerald-100 text-emerald-800' : 'bg-neutral-200 text-neutral-700' }}">
                                    {{ $p['status'] ?? 'Aktif' }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.products.edit', $p['id']) }}" class="p-2 rounded-lg bg-neutral-100 hover:bg-neutral-200 text-neutral-700 transition" title="Edit Data">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $p['id']) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk {{ $p['name'] }}?')">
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
                            <td colspan="7" class="py-8 text-center text-neutral-400 text-xs">Belum ada data produk. Klik "Tambah Produk Baru" untuk menambahkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
