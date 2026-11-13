@extends('layouts.admin')

@section('title', 'Tambah Produk Baru - Admin Gaspro')
@section('header_title', 'Tambah Produk Baru ke Katalog')

@section('content')
<div class="max-w-3xl space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-neutral-900 font-heading">Formulir Tambah Produk</h2>
            <p class="text-xs text-neutral-500 mt-0.5">Produk yang disimpan akan langsung tampil di etalase katalog publik</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="px-3.5 py-2 rounded-lg border border-neutral-300 text-xs font-semibold text-neutral-700 hover:border-neutral-400 transition flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Daftar</span>
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-neutral-200 dark:border-gray-700 p-6 sm:p-8 shadow-sm">
        <form action="{{ route('admin.products.store') }}" method="POST" class="space-y-5">
            @csrf

            <div class="space-y-1">
                <label for="name" class="text-xs font-bold text-neutral-700">Nama Produk Lengkap *</label>
                <input type="text" id="name" name="name" required placeholder="Contoh: Gaspro Radiator Coolant 1L Green Formula" class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 text-sm outline-none focus:border-[#C8102E] focus:ring-1 focus:ring-[#C8102E]">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label for="category" class="text-xs font-bold text-neutral-700">Kategori Produk *</label>
                    <select id="category" name="category" required class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 text-sm outline-none focus:border-[#C8102E] bg-white">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat['name'] }}">{{ $cat['name'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-1">
                    <label for="size" class="text-xs font-bold text-neutral-700">Ukuran Kemasan</label>
                    <input type="text" id="size" name="size" placeholder="1 Liter / 5 Liter / 250ml" value="1 Liter" class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 text-sm outline-none focus:border-[#C8102E]">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label for="price" class="text-xs font-bold text-neutral-700">Harga Jual (Rp) *</label>
                    <input type="number" id="price" name="price" required placeholder="45000" class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 text-sm outline-none focus:border-[#C8102E]">
                </div>

                <div class="space-y-1">
                    <label for="stock" class="text-xs font-bold text-neutral-700">Jumlah Stok Fisik *</label>
                    <input type="number" id="stock" name="stock" required placeholder="500" value="100" class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 text-sm outline-none focus:border-[#C8102E]">
                </div>
            </div>

            <div class="space-y-1">
                <label for="status" class="text-xs font-bold text-neutral-700">Status Penjualan *</label>
                <select id="status" name="status" class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 text-sm outline-none focus:border-[#C8102E] bg-white">
                    <option value="Aktif">Aktif (Tampil di Toko)</option>
                    <option value="Nonaktif">Nonaktif (Disembunyikan)</option>
                </select>
            </div>

            <div class="pt-4 border-t border-neutral-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.products.index') }}" class="px-5 py-2.5 rounded-xl border border-neutral-300 text-xs font-semibold text-neutral-700 hover:bg-neutral-50 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#C8102E] hover:bg-[#9B0B22] text-white text-xs font-bold transition shadow-sm flex items-center gap-2">
                    <i class="fa-solid fa-save"></i>
                    <span>Simpan & Terbitkan Produk</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
