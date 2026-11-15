@extends('layouts.app')

@php
    $catSlug = $product->category?->slug ?? 'coolant-fluids';
    $icons = [
        'radiator-coolant' => 'fa-bottle-droplet',
        'coolant-fluids'   => 'fa-bottle-droplet',
        'engine-cleaner'   => 'fa-spray-can',
        'car-care-polish'  => 'fa-pump-soap',
        'fuel-treatment'   => 'fa-gas-pump',
        'brake-lubricant'  => 'fa-oil-can',
    ];
    $mainIcon = $icons[$catSlug] ?? 'fa-bottle-droplet';
    $prodPrice = (int)$product->harga;
    $prodStriked = (int)($product->harga * 1.18);
    $sku = 'GSP-' . strtoupper(substr($catSlug, 0, 3)) . '-' . str_pad($product->id_produk, 3, '0', STR_PAD_LEFT);
@endphp

@section('title', 'Detail Produk - ' . $product->nama_produk)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8" id="product-detail-app">

    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-neutral-400">
        <a href="{{ route('home') }}" class="hover:text-[#C8102E] transition">Beranda</a>
        <i class="fa-solid fa-chevron-right text-[10px]"></i>
        <a href="{{ route('products.index') }}" class="hover:text-[#C8102E] transition">Katalog Produk</a>
        <i class="fa-solid fa-chevron-right text-[10px]"></i>
        <span class="text-neutral-800 dark:text-white font-semibold" id="product-title-crumb">{{ $product->nama_produk }}</span>
    </nav>

    <!-- Product Showcase Section -->
    <div class="bg-white dark:bg-[#1A1A1A] rounded-2xl border border-neutral-200 dark:border-zinc-800 p-6 sm:p-10 shadow-sm">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            
            <!-- Gallery Visual (Left) -->
            <div class="lg:col-span-5 space-y-4">
                <div class="relative bg-neutral-100 dark:bg-zinc-900 rounded-2xl p-8 aspect-square flex items-center justify-center border border-neutral-200 dark:border-zinc-800 overflow-hidden">
                    <span class="absolute top-4 left-4 z-10 bg-[#C8102E] text-white text-xs font-black px-2.5 py-1 rounded">PRODUK RESMI GASPRO</span>
                    <div id="main-product-container" class="w-full h-full flex items-center justify-center">
                        @if ($product->image)
                            <img id="main-product-image" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->nama_produk }}" class="w-full h-full object-contain transition-all duration-300">
                        @else
                            <div id="main-product-icon" class="text-[#C8102E] text-8xl transition-all duration-300">
                                <i class="fa-solid {{ $mainIcon }}"></i>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="grid grid-cols-4 gap-3">
                    <button type="button" onclick="selectGalleryAngle('{{ $product->image ? asset('storage/' . $product->image) : '' }}', '{{ $mainIcon }}', this)" class="gallery-angle-btn bg-red-50 dark:bg-red-950/40 border-2 border-[#C8102E] rounded-xl p-2 aspect-square flex items-center justify-center overflow-hidden transition">
                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->nama_produk }}" class="w-full h-full object-contain">
                        @else
                            <i class="fa-solid {{ $mainIcon }} text-xl text-[#C8102E]"></i>
                        @endif
                    </button>
                    <button type="button" onclick="selectGalleryAngle('', 'shield-halved', this)" class="gallery-angle-btn bg-neutral-100 dark:bg-zinc-900 border border-neutral-200 dark:border-zinc-800 rounded-xl p-3 aspect-square flex items-center justify-center text-neutral-500 dark:text-zinc-400 hover:border-[#C8102E] text-2xl transition">
                        <i class="fa-solid fa-shield-halved"></i>
                    </button>
                    <button type="button" onclick="selectGalleryAngle('', 'temperature-low', this)" class="gallery-angle-btn bg-neutral-100 dark:bg-zinc-900 border border-neutral-200 dark:border-zinc-800 rounded-xl p-3 aspect-square flex items-center justify-center text-neutral-500 dark:text-zinc-400 hover:border-[#C8102E] text-2xl transition">
                        <i class="fa-solid fa-temperature-low"></i>
                    </button>
                    <button type="button" onclick="selectGalleryAngle('', 'vial-circle-check', this)" class="gallery-angle-btn bg-neutral-100 dark:bg-zinc-900 border border-neutral-200 dark:border-zinc-800 rounded-xl p-3 aspect-square flex items-center justify-center text-neutral-500 dark:text-zinc-400 hover:border-[#C8102E] text-2xl transition">
                        <i class="fa-solid fa-vial-circle-check"></i>
                    </button>
                </div>
            </div>

            <!-- Product Info & Actions (Right) -->
            <div class="lg:col-span-7 flex flex-col justify-between space-y-6">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <span id="sku-badge" class="px-2.5 py-0.5 rounded text-[11px] font-bold bg-neutral-100 dark:bg-zinc-800 text-neutral-600 dark:text-zinc-300">SKU: {{ $sku }}</span>
                        <span class="px-2.5 py-0.5 rounded text-[11px] font-bold bg-emerald-100 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-400">
                            <i class="fa-solid fa-check"></i> Stok Tersedia ({{ number_format($product->stok, 0, ',', '.') }} unit)
                        </span>
                    </div>

                    <h1 id="product-name" class="text-2xl sm:text-3xl font-black text-[#111111] dark:text-white font-heading">
                        {{ $product->nama_produk }}
                    </h1>

                    <div class="flex items-center gap-3 mt-3 text-sm">
                        <div class="flex items-center text-amber-500 text-xs">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <span class="font-bold text-neutral-800 dark:text-white">4.9</span>
                        <span class="text-neutral-400">•</span>
                        <span class="text-neutral-500 dark:text-zinc-400 underline cursor-pointer">248 Penilaian</span>
                        <span class="text-neutral-400">•</span>
                        <span class="text-neutral-500 dark:text-zinc-400">Terjual 1.8 rb+</span>
                    </div>

                    <!-- Price Box with Dynamic Update -->
                    <div class="bg-neutral-50 dark:bg-zinc-900 border border-neutral-200 dark:border-zinc-800 rounded-xl p-4 mt-6 flex items-baseline gap-3">
                        <span id="displayed-price" class="text-3xl font-black text-[#C8102E] font-heading">Rp {{ number_format($prodPrice, 0, ',', '.') }}</span>
                        <span id="striked-price" class="text-sm text-neutral-400 line-through">Rp {{ number_format($prodStriked, 0, ',', '.') }}</span>
                        <span id="discount-badge" class="px-2 py-0.5 rounded bg-red-100 dark:bg-red-950/60 text-[#C8102E] text-xs font-bold">Hemat 18%</span>
                    </div>

                    <!-- Pilih Ukuran Interaktif (Requirement 3.1) -->
                    <div class="mt-6 space-y-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-neutral-500 dark:text-zinc-400">Pilihan Ukuran:</label>
                        <div class="flex flex-wrap gap-2.5" id="size-options">
                            <!-- Option 1: Standar (Active by default) -->
                            <button type="button" onclick="selectProductSize('{{ $product->ukuran ?? '1L' }}', {{ $prodPrice }}, {{ $prodStriked }}, '{{ $sku }}', this)" class="size-btn px-4 py-2.5 rounded-xl border-2 border-[#C8102E] bg-red-50 dark:bg-red-950/40 text-[#C8102E] text-xs font-bold transition shadow-sm">
                                <i class="fa-solid fa-circle-check mr-1 text-[11px]"></i> {{ $product->ukuran ?? '1 Liter' }} (Ready)
                            </button>
                            <!-- Option 2: 5 Liter Galon -->
                            <button type="button" onclick="selectProductSize('5L', {{ $prodPrice * 4 }}, {{ (int)($prodPrice * 4.6) }}, 'GSP-GLN-005', this)" class="size-btn px-4 py-2.5 rounded-xl border border-neutral-300 dark:border-zinc-700 bg-white dark:bg-zinc-900 text-neutral-700 dark:text-zinc-300 hover:border-[#C8102E] text-xs font-semibold transition">
                                5 Liter Galon
                            </button>
                            <!-- Option 3: Drum 200L B2B -->
                            <button type="button" onclick="selectProductSize('200L', {{ $prodPrice * 100 }}, {{ (int)($prodPrice * 115) }}, 'GSP-B2B-200', this)" class="size-btn px-4 py-2.5 rounded-xl border border-neutral-300 dark:border-zinc-700 bg-white dark:bg-zinc-900 text-neutral-700 dark:text-zinc-300 hover:border-[#C8102E] text-xs font-semibold transition">
                                Drum 200L (B2B Industri)
                            </button>
                        </div>
                    </div>

                    <!-- Quantity Counter Interaktif (Requirement 3.2) -->
                    <div class="mt-6 flex items-center gap-4">
                        <label class="text-xs font-bold uppercase tracking-wider text-neutral-500 dark:text-zinc-400">Jumlah:</label>
                        <div class="flex items-center border border-neutral-300 dark:border-zinc-700 rounded-lg overflow-hidden bg-white dark:bg-zinc-900 shadow-sm">
                            <button type="button" onclick="changeQuantity(-1)" class="px-3.5 py-2 text-neutral-600 dark:text-zinc-300 hover:bg-neutral-100 dark:hover:bg-zinc-800 font-bold transition select-none">-</button>
                            <input type="text" id="product-quantity-input" value="1" readonly class="w-12 text-center text-sm font-bold text-neutral-800 dark:text-white outline-none select-none bg-white dark:bg-zinc-900">
                            <button type="button" onclick="changeQuantity(1)" class="px-3.5 py-2 text-neutral-600 dark:text-zinc-300 hover:bg-neutral-100 dark:hover:bg-zinc-800 font-bold transition select-none">+</button>
                        </div>
                        <span id="weight-label" class="text-xs text-neutral-400 dark:text-zinc-400">Total estimasi berat: 1.100 gram</span>
                    </div>
                </div>

                <!-- Action CTA Buttons (Requirement 3.3) -->
                <div class="pt-6 border-t border-neutral-200 dark:border-zinc-800 flex flex-wrap items-center gap-4">
                    <!-- Tombol Tambah ke Keranjang (Toast Popup Notification, No Redirect) -->
                    <button type="button" onclick="handleAddToCartClick(event)" class="flex-1 min-w-[200px] py-4 rounded-xl bg-[#C8102E] hover:bg-[#9B0B22] text-white font-bold text-sm transition shadow-lg shadow-red-900/30 flex items-center justify-center gap-2 cursor-pointer active:scale-95">
                        <i class="fa-solid fa-cart-plus text-base"></i>
                        <span>Tambah ke Keranjang</span>
                    </button>

                    <!-- Tombol Beli Sekarang (Direct to Cart) -->
                    <button type="button" onclick="handleBuyNowClick(event)" class="flex-1 min-w-[200px] py-4 rounded-xl bg-[#111111] dark:bg-zinc-800 hover:bg-black dark:hover:bg-zinc-700 text-white font-bold text-sm transition flex items-center justify-center gap-2 cursor-pointer active:scale-95">
                        <i class="fa-solid fa-bolt text-base"></i>
                        <span>Beli Sekarang</span>
                    </button>

                    <!-- Wishlist Icon Toggle -->
                    <button type="button" onclick="handleAddToWishlistClick()" title="Simpan ke Favorit" class="p-4 rounded-xl border border-neutral-300 dark:border-zinc-700 hover:border-[#C8102E] text-neutral-600 dark:text-zinc-300 hover:text-[#C8102E] transition text-lg flex items-center justify-center cursor-pointer active:scale-90">
                        <i class="fa-regular fa-heart"></i>
                    </button>
                </div>
            </div>

        </div>
    </div>

    <!-- Technical Specification & Knowledge Tabs Interaktif (Requirement 3.4) -->
    <div class="bg-white dark:bg-[#1A1A1A] rounded-2xl border border-neutral-200 dark:border-zinc-800 p-6 sm:p-8 space-y-6 shadow-sm">
        <div class="flex border-b border-neutral-200 dark:border-zinc-800 gap-6 text-sm font-bold">
            <button type="button" onclick="switchDetailTab('desc', this)" class="detail-tab-btn pb-3 border-b-2 border-[#C8102E] text-[#C8102E] transition">
                Deskripsi & Keunggulan
            </button>
            <button type="button" onclick="switchDetailTab('spec', this)" class="detail-tab-btn pb-3 border-b-2 border-transparent text-neutral-500 dark:text-zinc-400 hover:text-neutral-800 dark:hover:text-white transition">
                Spesifikasi Teknis
            </button>
            <button type="button" onclick="switchDetailTab('guide', this)" class="detail-tab-btn pb-3 border-b-2 border-transparent text-neutral-500 dark:text-zinc-400 hover:text-neutral-800 dark:hover:text-white transition">
                Panduan Pemakaian
            </button>
        </div>

        <!-- Tab 1: Deskripsi & Keunggulan -->
        <div id="tab-content-desc" class="tab-pane prose max-w-none text-sm text-neutral-600 dark:text-zinc-300 space-y-4 leading-relaxed">
            <p>
                {!! nl2br(e($product->deskripsi ?? 'Formula khusus Gaspro Automotive Care dengan efisiensi pendinginan dan perlindungan tinggi untuk komponen mesin kendaraan.')) !!}
            </p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2 not-prose">
                <div class="p-4 rounded-xl bg-neutral-50 dark:bg-zinc-900 border border-neutral-200 dark:border-zinc-800">
                    <h4 class="font-bold text-neutral-900 dark:text-white text-xs uppercase text-[#C8102E]">Anti-Corrosion Formula</h4>
                    <p class="text-xs text-neutral-500 dark:text-zinc-400 mt-1">Mencegah karat pada pompa, radiator core, dan ruang sirkulasi.</p>
                </div>
                <div class="p-4 rounded-xl bg-neutral-50 dark:bg-zinc-900 border border-neutral-200 dark:border-zinc-800">
                    <h4 class="font-bold text-neutral-900 dark:text-white text-xs uppercase text-[#C8102E]">Ready to Use (Siap Pakai)</h4>
                    <p class="text-xs text-neutral-500 dark:text-zinc-400 mt-1">Presisi tinggi dengan formula siap pakai tanpa perlu campuran air lagi.</p>
                </div>
                <div class="p-4 rounded-xl bg-neutral-50 dark:bg-zinc-900 border border-neutral-200 dark:border-zinc-800">
                    <h4 class="font-bold text-neutral-900 dark:text-white text-xs uppercase text-[#C8102E]">Aman untuk Seal & Karet</h4>
                    <p class="text-xs text-neutral-500 dark:text-zinc-400 mt-1">Formula netral non-asam kuat, tidak mengikis selang dan seal karet kendaraan.</p>
                </div>
            </div>
        </div>

        <!-- Tab 2: Spesifikasi Teknis -->
        <div id="tab-content-spec" class="tab-pane hidden text-sm text-neutral-700 dark:text-zinc-300 space-y-4">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border border-neutral-200 dark:border-zinc-800 rounded-lg overflow-hidden">
                    <tbody class="divide-y divide-neutral-200 dark:divide-zinc-800">
                        @if(is_array($product->spesifikasi) && count($product->spesifikasi) > 0)
                            @foreach($product->spesifikasi as $key => $val)
                            <tr class="{{ $loop->odd ? 'bg-neutral-50 dark:bg-zinc-900/50' : '' }}">
                                <td class="py-3 px-4 font-bold text-neutral-800 dark:text-zinc-200 w-1/3">{{ $key }}</td>
                                <td class="py-3 px-4">{{ $val }}</td>
                            </tr>
                            @endforeach
                        @else
                            <tr class="bg-neutral-50 dark:bg-zinc-900/50">
                                <td class="py-3 px-4 font-bold text-neutral-800 dark:text-zinc-200 w-1/3">Kategori</td>
                                <td class="py-3 px-4">{{ $product->category?->nama_kategori ?? 'Otomotif' }}</td>
                            </tr>
                            <tr>
                                <td class="py-3 px-4 font-bold text-neutral-800 dark:text-zinc-200">Kemasan</td>
                                <td class="py-3 px-4">{{ $product->ukuran ?? '1 Liter' }}</td>
                            </tr>
                            <tr class="bg-neutral-50 dark:bg-zinc-900/50">
                                <td class="py-3 px-4 font-bold text-neutral-800 dark:text-zinc-200">Masa Pakai</td>
                                <td class="py-3 px-4">Hingga 50.000 KM atau 2 Tahun</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tab 3: Panduan Pemakaian -->
        <div id="tab-content-guide" class="tab-pane hidden text-sm text-neutral-700 dark:text-zinc-300 space-y-4 leading-relaxed">
            <div class="space-y-3">
                <div class="flex items-start gap-3 p-3 rounded-xl bg-neutral-50 dark:bg-zinc-900 border border-neutral-200 dark:border-zinc-800">
                    <span class="w-6 h-6 rounded-full bg-[#C8102E] text-white flex items-center justify-center text-xs font-bold shrink-0">1</span>
                    <p class="text-xs">Pastikan kondisi mesin kendaraan mati dan sudah <strong>benar-benar dingin</strong> sebelum membuka saluran atau penutup untuk menghindari risiko uap panas.</p>
                </div>
                <div class="flex items-start gap-3 p-3 rounded-xl bg-neutral-50 dark:bg-zinc-900 border border-neutral-200 dark:border-zinc-800">
                    <span class="w-6 h-6 rounded-full bg-[#C8102E] text-white flex items-center justify-center text-xs font-bold shrink-0">2</span>
                    <p class="text-xs">{{ $product->panduan_penggunaan ?? 'Tuangkan cairan Gaspro sesuai kapasitas rekomendasi pabrikan kendaraan Anda.' }}</p>
                </div>
                <div class="flex items-start gap-3 p-3 rounded-xl bg-neutral-50 dark:bg-zinc-900 border border-neutral-200 dark:border-zinc-800">
                    <span class="w-6 h-6 rounded-full bg-[#C8102E] text-white flex items-center justify-center text-xs font-bold shrink-0">3</span>
                    <p class="text-xs">Tutup kembali penutup hingga rapat dan periksa tidak ada tetesan atau kebocoran di sekitar sambungan tabung.</p>
                </div>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
    let currentProductId = {{ $product->id_produk }};
    let currentProductName = "{{ addslashes($product->nama_produk) }}";
    let currentProductCategory = "{{ addslashes($product->category?->nama_kategori ?? 'Otomotif') }}";
    let currentProductSlug = "{{ $product->slug }}";
    let currentProductIcon = "{{ $mainIcon }}";
    let currentProductImage = "{{ $product->image ? asset('storage/' . $product->image) : '' }}";
    let currentSelectedSize = "{{ $product->ukuran ?? '1 Liter' }}";
    let currentUnitPrice = {{ $prodPrice }};
    let currentQty = 1;

    // Interactive Size Selection (Requirement 3.1)
    function selectProductSize(sizeCode, price, strikedPrice, sku, btnElement) {
        currentUnitPrice = price;
        currentSelectedSize = sizeCode;

        // Update active styling
        document.querySelectorAll('.size-btn').forEach(btn => {
            btn.className = 'size-btn px-4 py-2.5 rounded-xl border border-neutral-300 dark:border-zinc-700 bg-white dark:bg-zinc-900 text-neutral-700 dark:text-zinc-300 hover:border-[#C8102E] text-xs font-semibold transition';
            btn.innerHTML = btn.innerText.replace('✓ ', '');
        });
        btnElement.className = 'size-btn px-4 py-2.5 rounded-xl border-2 border-[#C8102E] bg-red-50 dark:bg-red-950/40 text-[#C8102E] text-xs font-bold transition shadow-sm';
        btnElement.innerHTML = `<i class="fa-solid fa-circle-check mr-1 text-[11px]"></i> ` + btnElement.innerText;

        // Update Price & SKU
        document.getElementById('displayed-price').textContent = 'Rp ' + price.toLocaleString('id-ID');
        document.getElementById('striked-price').textContent = 'Rp ' + strikedPrice.toLocaleString('id-ID');
        document.getElementById('sku-badge').textContent = 'SKU: ' + sku;
        
        // Update weight estimate
        const weights = { '1L': '1.100 gram', '5L': '5.200 gram', '200L': '210 kg' };
        document.getElementById('weight-label').textContent = 'Total estimasi berat: ' + (weights[sizeCode] || (sizeCode + ' unit'));
    }

    // Interactive Quantity Control (Requirement 3.2)
    function changeQuantity(delta) {
        const input = document.getElementById('product-quantity-input');
        let val = parseInt(input.value) || 1;
        val += delta;
        if (val < 1) val = 1;
        input.value = val;
        currentQty = val;
    }

    // Add To Cart without redirect + Toast Notification (Requirement 3.3)
    function handleAddToCartClick(e) {
        if (e) { e.preventDefault(); e.stopPropagation(); }
        const item = {
            id: currentProductId,
            name: currentProductName,
            price: currentUnitPrice,
            qty: currentQty,
            size: currentSelectedSize,
            category: currentProductCategory,
            image: currentProductImage,
            image_icon: currentProductIcon
        };
        return window.GasproStore.addToCart(item);
    }

    function handleBuyNowClick(e) {
        if (e) { e.preventDefault(); e.stopPropagation(); }
        const added = handleAddToCartClick(e);
        if (added) {
            window.location.href = "{{ route('cart') }}";
        }
        return false;
    }

    function handleAddToWishlistClick() {
        const item = {
            id: currentProductId,
            name: currentProductName,
            price: currentUnitPrice,
            category: currentProductCategory,
            slug: currentProductSlug,
            image: currentProductImage,
            image_icon: currentProductIcon
        };
        window.GasproStore.addToWishlist(item);
    }

    // Interactive Tabs (Requirement 3.4)
    function switchDetailTab(tabId, btnElement) {
        document.querySelectorAll('.detail-tab-btn').forEach(btn => {
            btn.className = 'detail-tab-btn pb-3 border-b-2 border-transparent text-neutral-500 dark:text-zinc-400 hover:text-neutral-800 dark:hover:text-white transition';
        });
        btnElement.className = 'detail-tab-btn pb-3 border-b-2 border-[#C8102E] text-[#C8102E] transition';

        document.querySelectorAll('.tab-pane').forEach(pane => pane.classList.add('hidden'));
        const activePane = document.getElementById('tab-content-' + tabId);
        if (activePane) activePane.classList.remove('hidden');
    }

    function selectGalleryAngle(imgUrl, iconName, btnElement) {
        const container = document.getElementById('main-product-container');
        if (imgUrl) {
            container.innerHTML = `<img id="main-product-image" src="${imgUrl}" alt="${currentProductName}" class="w-full h-full object-contain transition-all duration-300">`;
        } else {
            container.innerHTML = `<div id="main-product-icon" class="text-[#C8102E] text-8xl transition-all duration-300"><i class="fa-solid fa-${iconName}"></i></div>`;
        }

        document.querySelectorAll('.gallery-angle-btn').forEach(btn => {
            btn.className = 'gallery-angle-btn bg-neutral-100 dark:bg-zinc-900 border border-neutral-200 dark:border-zinc-800 rounded-xl p-3 aspect-square flex items-center justify-center text-neutral-500 dark:text-zinc-400 hover:border-[#C8102E] text-2xl transition';
        });
        if (btnElement) {
            btnElement.className = 'gallery-angle-btn bg-red-50 dark:bg-red-950/40 border-2 border-[#C8102E] rounded-xl p-2 aspect-square flex items-center justify-center overflow-hidden transition';
        }
    }
</script>
@endpush
@endsection
