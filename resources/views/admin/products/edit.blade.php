@extends('layouts.admin')

@section('title', 'Edit Produk - Admin Gaspro')
@section('header_title', 'Perbarui Data Produk')

@section('content')
<div class="max-w-3xl space-y-6">

    @php
        $id = $product->id_produk ?? $product['id_produk'] ?? $product['id'];
        $name = $product->nama_produk ?? $product['nama_produk'] ?? $product['name'];
        $categoryId = $product->id_kategori ?? ($product['id_kategori'] ?? null);
        $size = $product->ukuran ?? ($product['size'] ?? 'KLG');
        $weight = (int) ($product->berat ?? ($product['berat'] ?? 500));
        $price = (float) ($product->harga ?? $product['price']);
        $stock = (int) ($product->stok ?? $product['stock']);
        $deskripsi = $product->deskripsi ?? ($product['deskripsi'] ?? '');
        $isAktif = isset($product->status_aktif) ? $product->status_aktif : (($product['status'] ?? 'Aktif') === 'Aktif');
        $img = $product->image ?: ($product->gambar ?: 'products/01_AC_Cleaner_250ML.jpg');
        $cleanImg = ltrim(str_replace('storage/', '', $img), '/');
    @endphp

    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-slate-900 font-heading">Edit Produk: {{ $name }}</h2>
            <p class="text-xs text-slate-500 mt-0.5">Perubahan data harga, stok, atau gambar akan langsung terbarui di website toko publik secara real time</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-xs font-bold text-slate-700 hover:bg-slate-50 transition flex items-center gap-1.5 shadow-sm">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Daftar</span>
        </a>
    </div>

    @if ($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs font-semibold space-y-1">
            @foreach ($errors->all() as $error)
                <div>• {{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
        <form action="{{ route('admin.products.update', $id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Foto Kemasan Produk -->
            <div class="space-y-2">
                <label class="text-xs font-bold text-slate-800">Foto Kemasan Produk</label>
                <div class="flex items-center gap-4">
                    <div class="w-20 h-20 rounded-xl bg-slate-100 border border-slate-200 p-1 flex items-center justify-center shrink-0 overflow-hidden shadow-sm">
                        <img id="image-preview" src="{{ asset('storage/' . $cleanImg) }}" alt="{{ $name }}" class="w-full h-full object-contain">
                    </div>
                    <div class="flex-1">
                        <input type="file" id="image" name="image" accept="image/*" onchange="previewProductImage(event)" class="w-full text-xs text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#111111] file:text-white hover:file:bg-[#C8102E] cursor-pointer">
                        <p class="text-[11px] text-slate-500 mt-1">Pilih gambar baru hanya jika ingin mengganti foto saat ini (format JPG/PNG/WEBP, Maks 5MB).</p>
                    </div>
                </div>
            </div>

            <div class="space-y-1">
                <label for="name" class="text-xs font-bold text-slate-800">Nama Produk Lengkap *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $name) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-slate-900 text-sm outline-none focus:border-[#C8102E] focus:ring-1 focus:ring-[#C8102E]">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label for="id_kategori" class="text-xs font-bold text-slate-800">Kategori Produk *</label>
                    <select id="id_kategori" name="id_kategori" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-slate-900 text-sm outline-none focus:border-[#C8102E] bg-white">
                        @foreach ($categories as $cat)
                            @php
                                $cId = $cat->id_kategori ?? $cat['id'];
                                $cName = $cat->nama_kategori ?? $cat['name'];
                            @endphp
                            <option value="{{ $cId }}" {{ $categoryId == $cId ? 'selected' : '' }}>
                                {{ $cName }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-1">
                    <label for="size" class="text-xs font-bold text-slate-800">Satuan Kemasan (KLG / BTL / GL)</label>
                    <input type="text" id="size" name="size" value="{{ old('size', $size) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-slate-900 text-sm outline-none focus:border-[#C8102E]">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="space-y-1">
                    <label for="price" class="text-xs font-bold text-slate-800">Harga Jual Online (Rp) *</label>
                    <input type="number" id="price" name="price" value="{{ old('price', (int)$price) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-slate-900 text-sm outline-none focus:border-[#C8102E]">
                </div>

                <div class="space-y-1">
                    <label for="berat" class="text-xs font-bold text-slate-800">Berat Kemasan (gram) *</label>
                    <input type="number" id="berat" name="berat" value="{{ old('berat', $weight) }}" required min="1" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-slate-900 text-sm outline-none focus:border-[#C8102E]">
                </div>

                <div class="space-y-1">
                    <label for="stock" class="text-xs font-bold text-slate-800">Jumlah Stok Fisik Gudang *</label>
                    <input type="number" id="stock" name="stock" value="{{ old('stock', $stock) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-slate-900 text-sm outline-none focus:border-[#C8102E]">
                </div>
            </div>

            <div class="space-y-1">
                <label for="deskripsi" class="text-xs font-bold text-slate-800">Deskripsi & Keunggulan Produk</label>
                <textarea id="deskripsi" name="deskripsi" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-slate-900 text-sm outline-none focus:border-[#C8102E]">{{ old('deskripsi', $deskripsi) }}</textarea>
            </div>

            <div class="space-y-1">
                <label for="status" class="text-xs font-bold text-slate-800">Status Penjualan *</label>
                <select id="status" name="status" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-slate-900 text-sm outline-none focus:border-[#C8102E] bg-white">
                    <option value="Aktif" {{ $isAktif ? 'selected' : '' }}>Aktif (Tampil di Toko Publik)</option>
                    <option value="Nonaktif" {{ !$isAktif ? 'selected' : '' }}>Nonaktif (Disembunyikan)</option>
                </select>
            </div>

            <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
                <a href="{{ route('admin.products.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold text-slate-700 bg-white hover:bg-slate-50 transition shadow-sm">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#C8102E] hover:bg-[#9B0B22] text-white text-xs font-bold transition shadow-sm flex items-center gap-2 cursor-pointer active:scale-95">
                    <i class="fa-solid fa-save"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>

</div>

@push('scripts')
<script>
function previewProductImage(event) {
    const input = event.target;
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('image-preview').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection
