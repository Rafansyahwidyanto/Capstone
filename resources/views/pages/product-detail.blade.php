@extends('layouts.app')

@section('title', 'Detail Produk - Gaspro Super Coolant 1L')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8" id="product-detail-app">

    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-neutral-400">
        <a href="{{ route('home') }}" class="hover:text-[#C8102E] transition">Beranda</a>
        <i class="fa-solid fa-chevron-right text-[10px]"></i>
        <a href="{{ route('products.index') }}" class="hover:text-[#C8102E] transition">Katalog Produk</a>
        <i class="fa-solid fa-chevron-right text-[10px]"></i>
        <span class="text-neutral-800 font-semibold" id="product-title-crumb">Gaspro Super Coolant</span>
    </nav>

    <!-- Product Showcase Section -->
    <div class="bg-white rounded-2xl border border-neutral-200 p-6 sm:p-10 shadow-sm">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            
            <!-- Gallery Visual (Left) -->
            <div class="lg:col-span-5 space-y-4">
                <div class="relative bg-neutral-100 rounded-2xl p-12 aspect-square flex items-center justify-center border border-neutral-200">
                    <span class="absolute top-4 left-4 bg-[#C8102E] text-white text-xs font-black px-2.5 py-1 rounded">PRODUK RESMI GASPRO</span>
                    <div id="main-product-icon" class="text-[#C8102E] text-8xl transition-all duration-300">
                        <i class="fa-solid fa-bottle-droplet"></i>
                    </div>
                </div>
                <div class="grid grid-cols-4 gap-3">
                    <button type="button" onclick="selectGalleryAngle('bottle-droplet')" class="gallery-angle-btn bg-red-50 border-2 border-[#C8102E] rounded-xl p-3 aspect-square flex items-center justify-center text-[#C8102E] text-2xl transition">
                        <i class="fa-solid fa-bottle-droplet"></i>
                    </button>
                    <button type="button" onclick="selectGalleryAngle('shield-halved')" class="gallery-angle-btn bg-neutral-100 border border-neutral-200 rounded-xl p-3 aspect-square flex items-center justify-center text-neutral-500 hover:border-[#C8102E] text-2xl transition">
                        <i class="fa-solid fa-shield-halved"></i>
                    </button>
                    <button type="button" onclick="selectGalleryAngle('temperature-low')" class="gallery-angle-btn bg-neutral-100 border border-neutral-200 rounded-xl p-3 aspect-square flex items-center justify-center text-neutral-500 hover:border-[#C8102E] text-2xl transition">
                        <i class="fa-solid fa-temperature-low"></i>
                    </button>
                    <button type="button" onclick="selectGalleryAngle('vial-circle-check')" class="gallery-angle-btn bg-neutral-100 border border-neutral-200 rounded-xl p-3 aspect-square flex items-center justify-center text-neutral-500 hover:border-[#C8102E] text-2xl transition">
                        <i class="fa-solid fa-vial-circle-check"></i>
                    </button>
                </div>
            </div>

            <!-- Product Info & Actions (Right) -->
            <div class="lg:col-span-7 flex flex-col justify-between space-y-6">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <span id="sku-badge" class="px-2.5 py-0.5 rounded text-[11px] font-bold bg-neutral-100 text-neutral-600">SKU: GSP-RAD-001</span>
                        <span class="px-2.5 py-0.5 rounded text-[11px] font-bold bg-emerald-100 text-emerald-800">
                            <i class="fa-solid fa-check"></i> Stok Tersedia (1.240 botol)
                        </span>
                    </div>

                    <h1 id="product-name" class="text-2xl sm:text-3xl font-black text-[#111111] font-heading">
                        Gaspro Super Coolant 1L - High Performance Radiator Fluid
                    </h1>

                    <div class="flex items-center gap-3 mt-3 text-sm">
                        <div class="flex items-center text-amber-500 text-xs">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <span class="font-bold text-neutral-800">4.9</span>
                        <span class="text-neutral-400">•</span>
                        <span class="text-neutral-500 underline cursor-pointer">248 Penilaian</span>
                        <span class="text-neutral-400">•</span>
                        <span class="text-neutral-500">Terjual 1.8 rb+</span>
                    </div>

                    <!-- Price Box with Dynamic Update -->
                    <div class="bg-neutral-50 border border-neutral-200 rounded-xl p-4 mt-6 flex items-baseline gap-3">
                        <span id="displayed-price" class="text-3xl font-black text-[#C8102E] font-heading">Rp 45.000</span>
                        <span id="striked-price" class="text-sm text-neutral-400 line-through">Rp 55.000</span>
                        <span id="discount-badge" class="px-2 py-0.5 rounded bg-red-100 text-[#C8102E] text-xs font-bold">Hemat 18%</span>
                    </div>

                    <!-- Pilih Ukuran Interaktif (Requirement 3.1) -->
                    <div class="mt-6 space-y-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-neutral-500">Pilihan Ukuran:</label>
                        <div class="flex flex-wrap gap-2.5" id="size-options">
                            <!-- Option 1: 1 Liter (Active by default) -->
                            <button type="button" onclick="selectProductSize('1L', 45000, 55000, 'GSP-RAD-001', this)" class="size-btn px-4 py-2.5 rounded-xl border-2 border-[#C8102E] bg-red-50 text-[#C8102E] text-xs font-bold transition shadow-sm">
                                <i class="fa-solid fa-circle-check mr-1 text-[11px]"></i> 1 Liter (Ready)
                            </button>
                            <!-- Option 2: 5 Liter Galon -->
                            <button type="button" onclick="selectProductSize('5L', 195000, 225000, 'GSP-RAD-005', this)" class="size-btn px-4 py-2.5 rounded-xl border border-neutral-300 bg-white text-neutral-700 hover:border-[#C8102E] text-xs font-semibold transition">
                                5 Liter Galon
                            </button>
                            <!-- Option 3: Drum 200L B2B -->
                            <button type="button" onclick="selectProductSize('200L', 4800000, 5500000, 'GSP-B2B-200', this)" class="size-btn px-4 py-2.5 rounded-xl border border-neutral-300 bg-white text-neutral-700 hover:border-[#C8102E] text-xs font-semibold transition">
                                Drum 200L (B2B Industri)
                            </button>
                        </div>
                    </div>

                    <!-- Quantity Counter Interaktif (Requirement 3.2) -->
                    <div class="mt-6 flex items-center gap-4">
                        <label class="text-xs font-bold uppercase tracking-wider text-neutral-500">Jumlah:</label>
                        <div class="flex items-center border border-neutral-300 dark:border-gray-700 rounded-lg overflow-hidden bg-white dark:bg-gray-800 shadow-sm">
                            <button type="button" onclick="changeQuantity(-1)" class="px-3.5 py-2 text-neutral-600 hover:bg-neutral-100 font-bold transition select-none">-</button>
                            <input type="text" id="product-quantity-input" value="1" readonly class="w-12 text-center text-sm font-bold text-neutral-800 outline-none select-none bg-white">
                            <button type="button" onclick="changeQuantity(1)" class="px-3.5 py-2 text-neutral-600 hover:bg-neutral-100 font-bold transition select-none">+</button>
                        </div>
                        <span id="weight-label" class="text-xs text-neutral-400">Total estimasi berat: 1.100 gram</span>
                    </div>
                </div>

                <!-- Action CTA Buttons (Requirement 3.3) -->
                <div class="pt-6 border-t border-neutral-200 flex flex-wrap items-center gap-4">
                    <!-- Tombol Tambah ke Keranjang (Toast Popup Notification, No Redirect) -->
                    <button type="button" onclick="handleAddToCartClick()" class="flex-1 min-w-[200px] py-4 rounded-xl bg-[#C8102E] hover:bg-[#9B0B22] text-white font-bold text-sm transition shadow-lg shadow-red-900/30 flex items-center justify-center gap-2 cursor-pointer active:scale-95">
                        <i class="fa-solid fa-cart-plus text-base"></i>
                        <span>Tambah ke Keranjang</span>
                    </button>

                    <!-- Tombol Beli Sekarang (Direct to Cart) -->
                    <button type="button" onclick="handleBuyNowClick()" class="flex-1 min-w-[200px] py-4 rounded-xl bg-[#111111] hover:bg-black text-white font-bold text-sm transition flex items-center justify-center gap-2 cursor-pointer active:scale-95">
                        <i class="fa-solid fa-bolt text-base"></i>
                        <span>Beli Sekarang</span>
                    </button>

                    <!-- Wishlist Icon Toggle -->
                    <button type="button" onclick="handleAddToWishlistClick()" title="Simpan ke Favorit" class="p-4 rounded-xl border border-neutral-300 hover:border-[#C8102E] text-neutral-600 hover:text-[#C8102E] transition text-lg flex items-center justify-center cursor-pointer active:scale-90">
                        <i class="fa-regular fa-heart"></i>
                    </button>
                </div>
            </div>

        </div>
    </div>

    <!-- Technical Specification & Knowledge Tabs Interaktif (Requirement 3.4) -->
    <div class="bg-white rounded-2xl border border-neutral-200 p-6 sm:p-8 space-y-6 shadow-sm">
        <div class="flex border-b border-neutral-200 gap-6 text-sm font-bold">
            <button type="button" onclick="switchDetailTab('desc', this)" class="detail-tab-btn pb-3 border-b-2 border-[#C8102E] text-[#C8102E] transition">
                Deskripsi & Keunggulan
            </button>
            <button type="button" onclick="switchDetailTab('spec', this)" class="detail-tab-btn pb-3 border-b-2 border-transparent text-neutral-500 hover:text-neutral-800 transition">
                Spesifikasi Teknis
            </button>
            <button type="button" onclick="switchDetailTab('guide', this)" class="detail-tab-btn pb-3 border-b-2 border-transparent text-neutral-500 hover:text-neutral-800 transition">
                Panduan Pemakaian
            </button>
        </div>

        <!-- Tab 1: Deskripsi & Keunggulan -->
        <div id="tab-content-desc" class="tab-pane prose max-w-none text-sm text-neutral-600 space-y-4 leading-relaxed">
            <p>
                <strong>Gaspro Super Coolant 1L</strong> diformulasikan secara khusus untuk iklim tropis Indonesia dengan teknologi <em>Organic Acid Technology (OAT)</em>. Mencegah panas berlebih (overheat), menjaga titik didih optimal hingga 115°C pada sistem bertekanan, dan melindungi komponen radiator berbahan aluminium, tembaga, maupun kuningan dari karat dan kerak mineral.
            </p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2 not-prose">
                <div class="p-4 rounded-xl bg-neutral-50 border border-neutral-200">
                    <h4 class="font-bold text-neutral-900 text-xs uppercase text-[#C8102E]">Anti-Corrosion Formula</h4>
                    <p class="text-xs text-neutral-500 mt-1">Mencegah karat pada water pump, radiator core, dan thermostat housing.</p>
                </div>
                <div class="p-4 rounded-xl bg-neutral-50 border border-neutral-200">
                    <h4 class="font-bold text-neutral-900 text-xs uppercase text-[#C8102E]">Ready to Use (Siap Pakai)</h4>
                    <p class="text-xs text-neutral-500 mt-1">Tidak perlu dicampur air lagi. Komposisi air demineralisasi presisi tinggi.</p>
                </div>
                <div class="p-4 rounded-xl bg-neutral-50 border border-neutral-200">
                    <h4 class="font-bold text-neutral-900 text-xs uppercase text-[#C8102E]">Aman untuk Seal & Karet</h4>
                    <p class="text-xs text-neutral-500 mt-1">Formula netral non-asam kuat, tidak mengikis selang dan seal karet radiator.</p>
                </div>
            </div>
        </div>

        <!-- Tab 2: Spesifikasi Teknis -->
        <div id="tab-content-spec" class="tab-pane hidden text-sm text-neutral-700 space-y-4">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border border-neutral-200 rounded-lg overflow-hidden">
                    <tbody class="divide-y divide-neutral-200">
                        <tr class="bg-neutral-50">
                            <td class="py-3 px-4 font-bold text-neutral-800 w-1/3">Warna Cairan</td>
                            <td class="py-3 px-4">Fluorescent Merah (Red Racing)</td>
                        </tr>
                        <tr>
                            <td class="py-3 px-4 font-bold text-neutral-800">Teknologi Aditif</td>
                            <td class="py-3 px-4">Organic Acid Technology (OAT) Silicate-Free & Nitrate-Free</td>
                        </tr>
                        <tr class="bg-neutral-50">
                            <td class="py-3 px-4 font-bold text-neutral-800">Titik Didih (Boiling Point)</td>
                            <td class="py-3 px-4">115°C pada radiator cap 15 psi (1.1 bar)</td>
                        </tr>
                        <tr>
                            <td class="py-3 px-4 font-bold text-neutral-800">Titik Beku (Freezing Point)</td>
                            <td class="py-3 px-4">-15°C</td>
                        </tr>
                        <tr class="bg-neutral-50">
                            <td class="py-3 px-4 font-bold text-neutral-800">Masa Pakai (Drain Interval)</td>
                            <td class="py-3 px-4">Hingga 50.000 KM atau 2 Tahun</td>
                        </tr>
                        <tr>
                            <td class="py-3 px-4 font-bold text-neutral-800">Kompatibilitas Logam</td>
                            <td class="py-3 px-4">Aluminium, Tembaga, Kuningan, Besi Cor, dan Paduan Timah</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tab 3: Panduan Pemakaian -->
        <div id="tab-content-guide" class="tab-pane hidden text-sm text-neutral-700 space-y-4 leading-relaxed">
            <div class="space-y-3">
                <div class="flex items-start gap-3 p-3 rounded-xl bg-neutral-50 border border-neutral-200">
                    <span class="w-6 h-6 rounded-full bg-[#C8102E] text-white flex items-center justify-center text-xs font-bold shrink-0">1</span>
                    <p class="text-xs">Pastikan kondisi mesin kendaraan mati dan radiator sudah <strong>benar-benar dingin</strong> sebelum membuka tutup radiator untuk menghindari semburan uap panas.</p>
                </div>
                <div class="flex items-start gap-3 p-3 rounded-xl bg-neutral-50 border border-neutral-200">
                    <span class="w-6 h-6 rounded-full bg-[#C8102E] text-white flex items-center justify-center text-xs font-bold shrink-0">2</span>
                    <p class="text-xs">Buka kran pembuangan bawah radiator, kuras cairan pendingin lama hingga tuntas. Gunakan <em>Gaspro Radiator Flush</em> jika radiator sebelumnya kotor berkerak.</p>
                </div>
                <div class="flex items-start gap-3 p-3 rounded-xl bg-neutral-50 border border-neutral-200">
                    <span class="w-6 h-6 rounded-full bg-[#C8102E] text-white flex items-center justify-center text-xs font-bold shrink-0">3</span>
                    <p class="text-xs">Tutup kembali kran pembuangan, lalu tuangkan <strong>Gaspro Super Coolant</strong> secara langsung ke dalam radiator dan tangki reservoir (cadangan) hingga batas MAX tanpa menambahkan air.</p>
                </div>
                <div class="flex items-start gap-3 p-3 rounded-xl bg-neutral-50 border border-neutral-200">
                    <span class="w-6 h-6 rounded-full bg-[#C8102E] text-white flex items-center justify-center text-xs font-bold shrink-0">4</span>
                    <p class="text-xs">Nyalakan mesin selama 5-10 menit dengan tutup terbuka untuk mengeluarkan udara (bleeding), kemudian pasang kembali tutup radiator hingga rapat.</p>
                </div>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
    let currentSelectedSize = '1 Liter';
    let currentUnitPrice = 45000;
    let currentQty = 1;

    // Interactive Size Selection (Requirement 3.1)
    function selectProductSize(sizeCode, price, strikedPrice, sku, btnElement) {
        currentUnitPrice = price;
        if (sizeCode === '1L') currentSelectedSize = '1 Liter';
        else if (sizeCode === '5L') currentSelectedSize = '5 Liter Galon';
        else currentSelectedSize = 'Drum 200L B2B';

        // Update active styling
        document.querySelectorAll('.size-btn').forEach(btn => {
            btn.className = 'size-btn px-4 py-2.5 rounded-xl border border-neutral-300 bg-white text-neutral-700 hover:border-[#C8102E] text-xs font-semibold transition';
            btn.innerHTML = btn.innerText.replace('✓ ', '');
        });
        btnElement.className = 'size-btn px-4 py-2.5 rounded-xl border-2 border-[#C8102E] bg-red-50 text-[#C8102E] text-xs font-bold transition shadow-sm';
        btnElement.innerHTML = `<i class="fa-solid fa-circle-check mr-1 text-[11px]"></i> ` + btnElement.innerText;

        // Update Price & SKU
        document.getElementById('displayed-price').textContent = 'Rp ' + price.toLocaleString('id-ID');
        document.getElementById('striked-price').textContent = 'Rp ' + strikedPrice.toLocaleString('id-ID');
        document.getElementById('sku-badge').textContent = 'SKU: ' + sku;
        
        // Update weight estimate
        const weights = { '1L': '1.100 gram', '5L': '5.200 gram', '200L': '210 kg' };
        document.getElementById('weight-label').textContent = 'Total estimasi berat: ' + (weights[sizeCode] || '1.100 gram');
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
    function handleAddToCartClick() {
        const item = {
            id: 1,
            name: 'Gaspro Super Coolant 1L',
            price: currentUnitPrice,
            qty: currentQty,
            size: currentSelectedSize,
            category: 'Radiator Coolant',
            image_icon: 'fa-bottle-droplet'
        };
        window.GasproStore.addToCart(item);
    }

    function handleBuyNowClick() {
        handleAddToCartClick();
        window.location.href = "{{ route('cart') }}";
    }

    function handleAddToWishlistClick() {
        const item = {
            id: 1,
            name: 'Gaspro Super Coolant 1L Red Formula',
            price: currentUnitPrice,
            category: 'Radiator Coolant',
            slug: 'super-coolant',
            image_icon: 'fa-bottle-droplet'
        };
        window.GasproStore.addToWishlist(item);
    }

    // Interactive Tabs (Requirement 3.4)
    function switchDetailTab(tabId, btnElement) {
        document.querySelectorAll('.detail-tab-btn').forEach(btn => {
            btn.className = 'detail-tab-btn pb-3 border-b-2 border-transparent text-neutral-500 hover:text-neutral-800 transition';
        });
        btnElement.className = 'detail-tab-btn pb-3 border-b-2 border-[#C8102E] text-[#C8102E] transition';

        document.querySelectorAll('.tab-pane').forEach(pane => pane.classList.add('hidden'));
        const activePane = document.getElementById('tab-content-' + tabId);
        if (activePane) activePane.classList.remove('hidden');
    }

    function selectGalleryAngle(iconName) {
        document.getElementById('main-product-icon').innerHTML = `<i class="fa-solid fa-${iconName}"></i>`;
        document.querySelectorAll('.gallery-angle-btn').forEach(btn => {
            btn.className = 'gallery-angle-btn bg-neutral-100 border border-neutral-200 rounded-xl p-3 aspect-square flex items-center justify-center text-neutral-500 hover:border-[#C8102E] text-2xl transition';
        });
        event.currentTarget.className = 'gallery-angle-btn bg-red-50 border-2 border-[#C8102E] rounded-xl p-3 aspect-square flex items-center justify-center text-[#C8102E] text-2xl transition';
    }
</script>
@endpush
@endsection
