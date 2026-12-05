@extends('layouts.app')

@section('title', 'Keranjang & Pembayaran - Gaspro Automotive')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8" id="cart-app">

    <!-- Stepper Navigation -->
    <div class="bg-white dark:bg-[#1A1A1A] dark:border-zinc-800 rounded-xl border border-neutral-200 p-4 sm:p-6 shadow-sm">
        <div class="flex items-center justify-between max-w-3xl mx-auto text-xs sm:text-sm font-bold">
            <div class="flex items-center gap-2 text-[#C8102E]">
                <span class="w-7 h-7 rounded-full bg-[#C8102E] text-white flex items-center justify-center text-xs">1</span>
                <span>Keranjang</span>
            </div>
            <div class="flex-1 h-0.5 bg-[#C8102E] mx-4"></div>
            <div class="flex items-center gap-2 text-[#C8102E]">
                <span class="w-7 h-7 rounded-full bg-[#C8102E] text-white flex items-center justify-center text-xs">2</span>
                <span>Pengiriman</span>
            </div>
            <div class="flex-1 h-0.5 bg-[#C8102E] mx-4"></div>
            <div class="flex items-center gap-2 text-[#C8102E]">
                <span class="w-7 h-7 rounded-full bg-[#C8102E] text-white flex items-center justify-center text-xs">3</span>
                <span>QRIS Manual</span>
            </div>
        </div>
    </div>

    <!-- Main Cart & Checkout Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Left Column: Item List & Shipping & Payment -->
        <div class="lg:col-span-8 space-y-6">
            
            <!-- Card 1: Item Belanjaan Interaktif -->
            <div class="bg-white dark:bg-[#1A1A1A] dark:text-white dark:border-zinc-800 rounded-2xl border border-neutral-200 p-6 space-y-4 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-neutral-100 dark:border-zinc-800">
                    <h3 class="font-bold text-base text-[#111111] dark:text-white flex items-center gap-2">
                        <i class="fa-solid fa-bag-shopping text-[#C8102E]"></i>
                        <span>Produk di Keranjang (<span id="cart-item-count">0</span> Item)</span>
                    </h3>
                    <div class="flex items-center gap-3">
                        <span id="cart-weight-badge" class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-neutral-100 dark:bg-zinc-800 text-[11px] font-semibold text-neutral-700 dark:text-zinc-300 border border-neutral-200 dark:border-zinc-700">
                            <i class="fa-solid fa-weight-hanging text-[#C8102E] text-[10px]"></i>
                            <span id="cart-weight-label">0 gram</span>
                        </span>
                        <a href="{{ route('products.index') }}" class="text-xs text-[#C8102E] hover:underline font-semibold flex items-center gap-1">
                            <i class="fa-solid fa-plus"></i> Tambah Produk Lain
                        </a>
                    </div>
                </div>

                <!-- Dynamic Item List Container -->
                <div id="cart-items-list" class="divide-y divide-neutral-100 dark:divide-zinc-800">
                    <!-- Rendered by renderCartItems() -->
                </div>

                <!-- Empty Cart State -->
                <div id="cart-empty-message" class="hidden py-8 text-center space-y-3">
                    <i class="fa-solid fa-cart-shopping text-4xl text-neutral-300 dark:text-zinc-600"></i>
                    <p class="text-sm text-neutral-500 dark:text-zinc-400">Keranjang belanja Anda kosong.</p>
                    <a href="{{ route('products.index') }}" class="inline-block px-4 py-2 bg-[#C8102E] text-white text-xs font-bold rounded-lg hover:bg-[#9B0B22] transition">
                        Buka Katalog Produk
                    </a>
                </div>
            </div>

            <!-- Card 2: Alamat Pengiriman & Pilihan Kurir (Integrasi RajaOngkir) -->
            @php
                $defaultDestId = trim((string) ($customer->destination_id ?? ''));
                $defaultDestLabel = trim((string) ($customer->destination_label ?? ''));
                $hasDefaultDest = $defaultDestId !== '' && $defaultDestLabel !== '';
                if (!$hasDefaultDest) {
                    $defaultDestId = '';
                    $defaultDestLabel = '';
                }
            @endphp
            <div id="shipping-section" class="bg-white dark:bg-[#1A1A1A] dark:text-white dark:border-zinc-800 rounded-2xl border border-neutral-200 p-6 space-y-5 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-neutral-100 dark:border-zinc-800">
                    <h3 class="font-bold text-base text-[#111111] dark:text-white flex items-center gap-2">
                        <i class="fa-solid fa-location-dot text-[#C8102E]"></i>
                        <span>Alamat Pengiriman &amp; Ekspedisi</span>
                    </h3>
                    <a href="{{ route('user.profile') }}" class="text-xs text-[#C8102E] hover:underline font-semibold">Edit Profil</a>
                </div>

                <!-- Info Penerima -->
                <div class="p-4 rounded-xl bg-neutral-50 dark:bg-zinc-900/70 border border-neutral-200 dark:border-zinc-800 text-xs space-y-3">
                    @if ($customer)
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-neutral-900 dark:text-white text-sm">{{ $customer->nama }}</span>
                                <span class="px-2 py-0.5 rounded bg-red-100 dark:bg-red-950/70 text-[#C8102E] dark:text-red-400 text-[10px] font-bold">Penerima</span>
                                @if ($hasDefaultDest || !empty($customer->alamat))
                                    <span class="px-2 py-0.5 rounded bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 text-[10px] font-bold">
                                        <i class="fa-solid fa-house-circle-check mr-0.5"></i> Default Profil
                                    </span>
                                @endif
                            </div>
                            <span class="text-neutral-600 dark:text-zinc-300 font-medium">
                                <i class="fa-solid fa-phone text-[10px] text-[#C8102E] mr-1"></i>
                                {{ $customer->no_telp ?: 'Nomor telepon belum diatur' }}
                            </span>
                        </div>
                        <div class="space-y-1">
                            <label for="shipping-address-input" class="block text-[11px] font-bold text-neutral-700 dark:text-zinc-300">
                                Detail Alamat Lengkap Penerima (Jalan, No. Rumah, RT/RW, Patokan) <span class="text-[#C8102E]">*</span>
                            </label>
                            <textarea
                                id="shipping-address-input"
                                name="shipping_address"
                                rows="2"
                                placeholder="Masukkan alamat lengkap penerima..."
                                class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 dark:border-zinc-700 bg-white dark:bg-zinc-950 text-neutral-900 dark:text-white placeholder-neutral-400 dark:placeholder-zinc-500 text-xs focus:outline-none focus:border-[#C8102E] focus:ring-1 focus:ring-[#C8102E] transition"
                            >{{ $customer->alamat ?? '' }}</textarea>
                        </div>
                    @else
                        <div class="flex items-center justify-between">
                            <span class="text-neutral-500 dark:text-zinc-400">Anda belum masuk ke akun Gaspro.</span>
                            <a href="{{ route('auth.login') }}" class="font-bold text-[#C8102E] hover:underline">Masuk Sekarang</a>
                        </div>
                    @endif
                </div>

                <!-- Step 2A: Cari Kota / Kecamatan Tujuan (RajaOngkir Autocomplete) -->
                <div class="space-y-2 relative" id="destination-search-wrapper">
                    <input type="hidden" id="checkout-destination-id" name="destination_id" value="{{ $defaultDestId }}">
                    <input type="hidden" id="checkout-destination-label" name="destination_label" value="{{ $defaultDestLabel }}">

                    <div class="flex items-center justify-between gap-2">
                        <label for="destination-search-input" class="text-xs font-bold text-neutral-800 dark:text-zinc-200 flex items-center gap-1.5">
                            <i class="fa-solid fa-map-location-dot text-[#C8102E]"></i>
                            <span>Kota / Kecamatan Tujuan Pengiriman <span class="text-[#C8102E]">*</span></span>
                        </label>
                        <span class="text-[11px] text-neutral-500 dark:text-zinc-400">
                            Dikirim dari: <strong class="text-neutral-700 dark:text-zinc-200">Karang Tengah, Tangerang (15157)</strong>
                        </span>
                    </div>

                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-neutral-400 dark:text-zinc-500 text-sm pointer-events-none">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </span>
                        <input
                            type="text"
                            id="destination-search-input"
                            value="{{ $defaultDestLabel }}"
                            autocomplete="off"
                            placeholder="Ketik kecamatan, kota, atau kode pos tujuan (contoh: Gambir / Bekasi / 15157)..."
                            oninput="onDestinationInput(this.value)"
                            onfocus="onDestinationFocus()"
                            class="w-full pl-10 pr-10 py-3 rounded-xl border border-neutral-300 dark:border-zinc-700 bg-neutral-50 dark:bg-zinc-900 text-neutral-900 dark:text-white placeholder-neutral-400 dark:placeholder-zinc-500 text-xs sm:text-sm outline-none focus:border-[#C8102E] focus:ring-2 focus:ring-[#C8102E]/20 transition"
                        >
                        <button
                            type="button"
                            id="destination-clear-btn"
                            onclick="clearSelectedDestination()"
                            title="Hapus pilihan tujuan"
                            class="{{ $hasDefaultDest ? '' : 'hidden' }} absolute inset-y-0 right-0 pr-3.5 flex items-center text-neutral-400 hover:text-[#C8102E] transition cursor-pointer"
                        >
                            <i class="fa-solid fa-circle-xmark text-base"></i>
                        </button>
                    </div>

                    <!-- Autocomplete Dropdown Results -->
                    <div
                        id="destination-dropdown"
                        class="hidden absolute left-0 right-0 top-full mt-1.5 bg-white dark:bg-zinc-900 border border-neutral-200 dark:border-zinc-700 rounded-xl shadow-2xl z-40 max-h-72 overflow-y-auto divide-y divide-neutral-100 dark:divide-zinc-800"
                    >
                        <!-- Populated via AJAX /shipping/destinations -->
                    </div>

                    <!-- Badge Tujuan Terpilih -->
                    <div
                        id="selected-destination-badge"
                        class="{{ $hasDefaultDest ? '' : 'hidden' }} p-3 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800/60 flex items-center justify-between gap-3 text-xs"
                    >
                        <div class="flex items-start gap-2.5 min-w-0">
                            <i class="fa-solid fa-circle-check text-emerald-600 dark:text-emerald-400 text-sm mt-0.5 shrink-0"></i>
                            <div class="min-w-0">
                                <div class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-400">TUJUAN PENGIRIMAN TERPILIH</div>
                                <div id="selected-destination-text" class="font-bold text-neutral-900 dark:text-white truncate">{{ $defaultDestLabel }}</div>
                            </div>
                        </div>
                        <button
                            type="button"
                            onclick="clearSelectedDestination()"
                            class="text-[11px] font-bold text-[#C8102E] dark:text-red-400 hover:underline shrink-0 cursor-pointer"
                        >
                            Ganti Tujuan
                        </button>
                    </div>
                </div>

                @if ($customer)
                    <!-- Opsi Simpan Alamat Ini sebagai Default Profil -->
                    <div>
                        <label for="save-default-address-checkbox" class="flex items-start gap-2.5 p-3 rounded-xl bg-neutral-50 dark:bg-zinc-900/60 border border-neutral-200 dark:border-zinc-800 hover:border-[#C8102E]/40 transition cursor-pointer select-none text-xs">
                            <input
                                type="checkbox"
                                id="save-default-address-checkbox"
                                name="save_as_default_address"
                                value="1"
                                class="mt-0.5 rounded text-[#C8102E] focus:ring-[#C8102E] border-neutral-300 dark:border-zinc-600 cursor-pointer"
                            >
                            <div>
                                <span class="font-semibold text-neutral-800 dark:text-zinc-200">
                                    Simpan perubahan alamat ini sebagai alamat default di profil saya
                                </span>
                                <span class="block text-[11px] text-neutral-500 dark:text-zinc-400 mt-0.5">
                                    Centang opsi ini bila Anda ingin memperbarui alamat &amp; kota tujuan utama pada profil akun untuk pesanan berikutnya.
                                </span>
                            </div>
                        </label>
                    </div>
                @endif

                <!-- Step 2B: Pilih Kurir Ekspedisi -->
                <div class="space-y-2.5 pt-1">
                    <div class="flex items-center justify-between">
                        <label class="text-xs font-bold text-neutral-800 dark:text-zinc-200 flex items-center gap-1.5">
                            <i class="fa-solid fa-truck-fast text-[#C8102E]"></i>
                            <span>Pilih Kurir Ekspedisi <span class="text-[#C8102E]">*</span></span>
                        </label>
                        <span class="text-[11px] text-neutral-500 dark:text-zinc-400">
                            Berat paket: <strong id="shipping-weight-display" class="text-neutral-800 dark:text-zinc-200">500 gram</strong>
                        </span>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-2.5 text-xs" id="courier-brand-group">
                        @foreach([
                            ['code' => 'jne', 'label' => 'JNE', 'sub' => 'Jalur Nugraha'],
                            ['code' => 'jnt', 'label' => 'J&T', 'sub' => 'J&T Express'],
                            ['code' => 'sicepat', 'label' => 'SiCepat', 'sub' => 'SiCepat Ekspres'],
                            ['code' => 'pos', 'label' => 'POS', 'sub' => 'POS Indonesia'],
                            ['code' => 'tiki', 'label' => 'TIKI', 'sub' => 'Titipan Kilat'],
                            ['code' => 'anteraja', 'label' => 'AnterAja', 'sub' => 'AnterAja'],
                        ] as $c)
                        <button
                            type="button"
                            id="brand-btn-{{ $c['code'] }}"
                            onclick="selectCourierBrand('{{ $c['code'] }}')"
                            class="courier-brand-btn flex flex-col items-center justify-center p-3 rounded-xl border border-neutral-200 dark:border-zinc-700 bg-white dark:bg-zinc-900/70 hover:border-[#C8102E] text-neutral-900 dark:text-white cursor-pointer transition text-center group"
                        >
                            <span class="font-black text-sm tracking-tight">{{ $c['label'] }}</span>
                            <span class="text-[10px] text-neutral-500 dark:text-zinc-400 mt-0.5 line-clamp-1">{{ $c['sub'] }}</span>
                        </button>
                        @endforeach
                    </div>
                </div>

                <!-- Step 2C: Pilih Layanan / Tarif Pengiriman (Hasil Kalkulasi RajaOngkir) -->
                <div class="space-y-2.5 pt-1">
                    <label class="text-xs font-bold text-neutral-800 dark:text-zinc-200 flex items-center gap-1.5">
                        <i class="fa-solid fa-box text-[#C8102E]"></i>
                        <span>Pilih Layanan Pengiriman &amp; Tarif <span class="text-[#C8102E]">*</span></span>
                    </label>

                    <!-- State Prompt (Sebelum memilih tujuan & kurir) -->
                    <div id="shipping-services-placeholder" class="p-4 rounded-xl border border-dashed border-neutral-300 dark:border-zinc-700 bg-neutral-50 dark:bg-zinc-900/40 text-xs text-neutral-600 dark:text-zinc-400 flex items-center gap-2.5">
                        <i class="fa-solid fa-circle-info text-[#C8102E] text-sm shrink-0"></i>
                        <span id="shipping-services-placeholder-text">
                            @if ($hasDefaultDest)
                                Kota / Kecamatan tujuan default Anda sudah terisi. Silakan langsung pilih <strong>Kurir Ekspedisi</strong> di atas untuk melihat daftar tarif ongkos kirim real-time.
                            @else
                                Silakan cari &amp; pilih <strong>Kota / Kecamatan Tujuan</strong> lalu pilih <strong>Kurir Ekspedisi</strong> di atas untuk melihat daftar tarif ongkos kirim real-time.
                            @endif
                        </span>
                    </div>

                    <!-- Loading State -->
                    <div id="shipping-services-loading" class="hidden p-5 rounded-xl border border-neutral-200 dark:border-zinc-800 bg-neutral-50 dark:bg-zinc-900/60 text-xs text-neutral-600 dark:text-zinc-300 flex items-center justify-center gap-2.5">
                        <i class="fa-solid fa-spinner fa-spin text-[#C8102E] text-base"></i>
                        <span class="font-semibold">Menghitung tarif ongkos kirim dari RajaOngkir...</span>
                    </div>

                    <!-- Error / Empty State -->
                    <div id="shipping-services-error" class="hidden p-4 rounded-xl border border-amber-300 dark:border-amber-800/60 bg-amber-50 dark:bg-amber-950/30 text-xs text-amber-800 dark:text-amber-300 flex items-center gap-2.5">
                        <i class="fa-solid fa-triangle-exclamation text-amber-600 dark:text-amber-400 text-sm shrink-0"></i>
                        <span id="shipping-services-error-text">Layanan ekspedisi tidak tersedia untuk rute ini. Silakan pilih kurir lain.</span>
                    </div>

                    <!-- Dynamic Services List -->
                    <div id="shipping-services-list" class="hidden grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                        <!-- Rendered dynamically via calculateShippingCost() -->
                    </div>
                </div>
            </div>

            <!-- Card 3: Pembayaran QRIS Manual & Upload File Picker -->
            <div class="bg-white dark:bg-[#1A1A1A] dark:text-white dark:border-zinc-800 rounded-2xl border border-neutral-200 p-6 space-y-6 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-neutral-100 dark:border-zinc-800">
                    <h3 class="font-bold text-base text-[#111111] dark:text-white flex items-center gap-2">
                        <i class="fa-solid fa-qrcode text-[#C8102E]"></i>
                        <span>Pembayaran QRIS Gaspro (Verifikasi Manual)</span>
                    </h3>
                    <span class="px-2.5 py-0.5 rounded bg-emerald-100 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-400 text-[10px] font-bold">
                        Bebas Biaya Admin
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                    
                    <!-- Barcode Box Mockup -->
                    <div class="md:col-span-5 flex flex-col items-center p-4 bg-neutral-900 text-white rounded-2xl border border-neutral-800 text-center">
                        <div class="text-xs font-bold tracking-widest text-[#C8102E] uppercase mb-1">GASPRO AUTOMOTIVE CARE</div>
                        <div class="text-[10px] text-neutral-400 mb-3">NMID: ID1020261107981</div>
                        
                        <!-- Visual QR Canvas Mockup -->
                        <div class="bg-white p-3 rounded-xl shadow-inner flex flex-col items-center justify-center w-48 h-48 border border-neutral-200">
                            <div class="w-full h-full border-4 border-dashed border-neutral-800 rounded-lg flex flex-col items-center justify-center p-2 text-center text-neutral-800">
                                <i class="fa-solid fa-qrcode text-7xl text-[#111111]"></i>
                                <span class="text-[9px] font-black tracking-wider uppercase mt-1">SCAN QRIS GASPRO</span>
                            </div>
                        </div>

                        <div class="mt-3 text-[11px] text-neutral-400">
                            Mendukung BCA, Mandiri, BRI, BNI, GoPay, OVO, ShopeePay &amp; Dana
                        </div>
                    </div>

                    <!-- Steps & Form Upload File Picker -->
                    <div class="md:col-span-7 space-y-4">
                        <div class="space-y-2 text-xs text-neutral-600 dark:text-zinc-400">
                            <div class="font-bold text-neutral-800 dark:text-white">Petunjuk Pembayaran:</div>
                            <ol class="list-decimal list-inside space-y-1">
                                <li>Pilih kota tujuan pengiriman &amp; layanan kurir terlebih dahulu.</li>
                                <li>Buka aplikasi m-Banking atau e-Wallet pilihan Anda.</li>
                                <li>Scan kode QRIS Gaspro di samping sesuai total tagihan: <strong id="instruction-total-amount" class="text-[#C8102E]">Rp 0</strong>.</li>
                                <li>Simpan bukti / tangkapan layar transfer lalu unggah di bawah ini.</li>
                            </ol>
                        </div>

                        <!-- Real File Picker Trigger with Live Preview -->
                        <div id="upload-dropzone" onclick="triggerFileUpload()" class="p-5 rounded-xl border-2 border-dashed border-neutral-300 dark:border-zinc-700 hover:border-[#C8102E] transition text-center bg-neutral-50 dark:bg-zinc-900/40 cursor-pointer group">
                            
                            <!-- Hidden Native File Input -->
                            <input type="file" id="payment-proof-input" accept="image/*,.pdf" onchange="handleFileSelected(event)" class="hidden">
                            
                            <!-- Placeholder View -->
                            <div id="upload-placeholder" class="space-y-1">
                                <div class="w-10 h-10 rounded-full bg-red-50 dark:bg-red-950/60 text-[#C8102E] flex items-center justify-center mx-auto text-lg group-hover:scale-110 transition-transform">
                                    <i class="fa-solid fa-cloud-arrow-up"></i>
                                </div>
                                <div class="text-xs font-bold text-neutral-800 dark:text-zinc-200">Klik di Sini untuk Mengunggah Bukti Transfer</div>
                                <div class="text-[10px] text-neutral-400 dark:text-zinc-400">Format JPG, PNG, atau PDF (Maksimum 5MB)</div>
                            </div>

                            <!-- Live Image Preview (Appears when file is selected) -->
                            <div id="upload-preview" class="hidden flex items-center justify-between gap-4 p-2 bg-white dark:bg-zinc-900 rounded-lg border border-neutral-200 dark:border-zinc-700">
                                <div class="flex items-center gap-3">
                                    <img id="preview-thumbnail" src="" alt="Bukti Transfer" class="w-12 h-12 object-cover rounded-md border border-neutral-200 dark:border-zinc-700">
                                    <div class="text-left">
                                        <div id="preview-filename" class="text-xs font-bold text-neutral-900 dark:text-white truncate max-w-[180px]">struk-transfer.jpg</div>
                                        <div id="preview-filesize" class="text-[10px] text-neutral-400 dark:text-zinc-400">240 KB</div>
                                        <span class="inline-block px-2 py-0.5 rounded bg-emerald-100 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-400 text-[9px] font-bold mt-0.5">
                                            <i class="fa-solid fa-check"></i> Siap Diverifikasi Admin
                                        </span>
                                    </div>
                                </div>
                                <button type="button" onclick="event.stopPropagation(); clearUploadedFile()" class="p-2 text-neutral-400 hover:text-red-600 transition" title="Ganti File">
                                    <i class="fa-solid fa-rotate-right"></i>
                                </button>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

        </div>

        <!-- Right Column: Ringkasan Tagihan Real-Time & Tombol Konfirmasi -->
        <div class="lg:col-span-4">
            <div class="bg-white dark:bg-[#1A1A1A] dark:text-white dark:border-zinc-800 rounded-2xl border border-neutral-200 p-6 space-y-6 shadow-sm sticky top-28">
                <h3 class="font-bold text-base text-[#111111] dark:text-white pb-3 border-b border-neutral-100 dark:border-zinc-800">
                    Ringkasan Tagihan
                </h3>

                <div class="space-y-3 text-sm">
                    <div class="flex items-center justify-between text-neutral-600 dark:text-zinc-300">
                        <span>Total Harga (<span id="summary-items-count">0</span> Barang)</span>
                        <span id="summary-subtotal" class="font-semibold text-neutral-800 dark:text-white">Rp 0</span>
                    </div>
                    <div class="flex items-center justify-between text-neutral-600 dark:text-zinc-300">
                        <span>Total Berat Paket</span>
                        <span id="summary-weight" class="font-semibold text-neutral-800 dark:text-white">0 gram</span>
                    </div>
                    <div class="flex items-start justify-between gap-2 text-neutral-600 dark:text-zinc-300">
                        <div>
                            <span id="summary-courier-label" class="block">Biaya Ongkir</span>
                            <span id="summary-destination-sub" class="text-[11px] text-neutral-400 dark:text-zinc-500 block">Belum memilih layanan</span>
                        </div>
                        <span id="summary-shipping" class="font-semibold text-neutral-800 dark:text-white shrink-0">Rp 0</span>
                    </div>
                    <div class="pt-3 border-t border-neutral-200 dark:border-zinc-800 flex items-center justify-between">
                        <div>
                            <div class="text-xs text-neutral-400 dark:text-zinc-400">Total Tagihan Akhir</div>
                            <div id="summary-total" class="text-2xl font-black text-[#C8102E] font-heading">Rp 0</div>
                        </div>
                    </div>
                </div>

                <!-- Action Button -->
                <div class="space-y-3 pt-2">
                    <button type="button" onclick="confirmOrderPayment()" class="w-full py-4 rounded-xl bg-[#C8102E] hover:bg-[#9B0B22] text-white font-bold text-sm transition shadow-lg shadow-red-900/30 flex items-center justify-center gap-2 cursor-pointer active:scale-95">
                        <i class="fa-solid fa-shield-check"></i>
                        <span>Konfirmasi Pembayaran QRIS</span>
                    </button>
                    
                    <a href="{{ route('products.index') }}" class="w-full py-2.5 rounded-xl border border-neutral-300 dark:border-zinc-700 hover:border-neutral-400 dark:hover:border-zinc-600 text-neutral-700 dark:text-zinc-300 font-semibold text-xs transition flex items-center justify-center gap-1.5">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Kembali Belanja di Katalog</span>
                    </a>
                </div>

                <div class="pt-2 text-[11px] text-neutral-400 dark:text-zinc-400 text-center leading-relaxed space-y-1">
                    <div>
                        <i class="fa-solid fa-lock text-emerald-500"></i> Transaksi dijamin aman dan diverifikasi langsung oleh Admin Gaspro.
                    </div>
                    <div>
                        Butuh bantuan? <a href="https://wa.me/6287713624328" target="_blank" rel="noopener noreferrer" class="text-emerald-600 dark:text-emerald-400 font-bold hover:underline">WhatsApp Admin (087713624328)</a>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

@push('scripts')
<script>
    // State Pengiriman RajaOngkir (otomatis terisi dari alamat default profil jika tersedia)
    let selectedDestinationId = @json($hasDefaultDest ? $defaultDestId : null);
    let selectedDestinationLabel = @json($hasDefaultDest ? $defaultDestLabel : '');
    let selectedCourierCode = '';
    let selectedCourierService = '';
    let selectedCourierEtd = '';
    let currentShippingCost = 0;
    let currentTotalWeight = 500;
    let isFileUploaded = false;

    let destSearchTimer = null;
    let availableServices = [];

    function syncDestinationState(destId, destLabel) {
        selectedDestinationId = destId ? String(destId) : null;
        selectedDestinationLabel = destLabel ? String(destLabel) : '';

        const hiddenId = document.getElementById('checkout-destination-id');
        const hiddenLabel = document.getElementById('checkout-destination-label');
        if (hiddenId) hiddenId.value = selectedDestinationId || '';
        if (hiddenLabel) hiddenLabel.value = selectedDestinationLabel;

        const placeholderText = document.getElementById('shipping-services-placeholder-text');
        if (placeholderText) {
            placeholderText.innerHTML = selectedDestinationId
                ? 'Kota / Kecamatan tujuan default Anda sudah terisi. Silakan langsung pilih <strong>Kurir Ekspedisi</strong> di atas untuk melihat daftar tarif ongkos kirim real-time.'
                : 'Silakan cari &amp; pilih <strong>Kota / Kecamatan Tujuan</strong> lalu pilih <strong>Kurir Ekspedisi</strong> di atas untuk melihat daftar tarif ongkos kirim real-time.';
        }
    }

    function escapeHtml(str) {
        if (str === null || str === undefined) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    // 1. Render Keranjang Belanja & Hitung Berat Paket
    function renderCartItems() {
        const list = document.getElementById('cart-items-list');
        const emptyMsg = document.getElementById('cart-empty-message');
        const items = window.GasproStore.cart || [];

        if (!items || items.length === 0) {
            list.innerHTML = '';
            emptyMsg.classList.remove('hidden');
            document.getElementById('cart-item-count').textContent = '0';
            currentTotalWeight = 500;
            updateWeightDisplay(0);
            updateBillSummary(0);
            return;
        }

        emptyMsg.classList.add('hidden');
        document.getElementById('cart-item-count').textContent = items.length;

        list.innerHTML = items.map((item, index) => {
            const qty = parseInt(item.qty) || 1;
            const unitWeight = (parseInt(item.weight) > 0) ? parseInt(item.weight) : 500;
            const subtotal = (item.price || 45000) * qty;
            return `
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4 py-4">
                    <div class="flex items-center gap-4 w-full sm:w-auto">
                        <div class="w-16 h-16 rounded-xl bg-neutral-100 dark:bg-zinc-800 border border-neutral-200 dark:border-zinc-700 flex items-center justify-center shrink-0 overflow-hidden p-1.5 text-2xl text-[#C8102E]">
                            ${item.image ? `<img src="${escapeHtml(item.image)}" alt="${escapeHtml(item.name)}" class="w-full h-full object-contain">` : `<i class="fa-solid ${escapeHtml(item.image_icon || 'fa-bottle-droplet')}"></i>`}
                        </div>
                        <div>
                            <h4 class="font-bold text-sm text-neutral-900 dark:text-white">${escapeHtml(item.name)}</h4>
                            <div class="text-xs text-neutral-500 dark:text-zinc-400">
                                Ukuran: ${escapeHtml(item.size || '1 Liter')} • ${(unitWeight).toLocaleString('id-ID')} gr/unit • Rp ${(item.price || 45000).toLocaleString('id-ID')}
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between w-full sm:w-auto gap-6">
                        <div class="flex items-center border border-neutral-300 dark:border-zinc-700 rounded-lg overflow-hidden bg-white dark:bg-zinc-800 text-xs shadow-sm">
                            <button type="button" onclick="updateCartItemQty(${index}, -1)" class="px-2.5 py-1 text-neutral-600 dark:text-zinc-300 hover:bg-neutral-100 dark:hover:bg-zinc-700 font-bold transition select-none">-</button>
                            <span class="w-8 text-center font-bold text-neutral-800 dark:text-white">${qty}</span>
                            <button type="button" onclick="updateCartItemQty(${index}, 1)" class="px-2.5 py-1 text-neutral-600 dark:text-zinc-300 hover:bg-neutral-100 dark:hover:bg-zinc-700 font-bold transition select-none">+</button>
                        </div>
                        <div class="text-right min-w-[90px]">
                            <div class="text-xs text-neutral-400 dark:text-zinc-400">Subtotal</div>
                            <div class="font-bold text-sm text-[#111111] dark:text-white">Rp ${subtotal.toLocaleString('id-ID')}</div>
                        </div>
                        <button type="button" onclick="handleRemoveCartItem(${index})" class="text-neutral-400 hover:text-red-600 text-sm transition p-1.5" title="Hapus Item">
                            <i class="fa-regular fa-trash-can"></i>
                        </button>
                    </div>
                </div>
            `;
        }).join('');

        const totalQty = items.reduce((sum, item) => sum + (parseInt(item.qty) || 1), 0);
        const estimatedWeight = items.reduce((sum, item) => sum + (((parseInt(item.weight) > 0) ? parseInt(item.weight) : 500) * (parseInt(item.qty) || 1)), 0);
        currentTotalWeight = Math.max(100, estimatedWeight);
        updateWeightDisplay(estimatedWeight);

        const totalItemsPrice = items.reduce((sum, item) => sum + (item.price * (parseInt(item.qty) || 1)), 0);
        updateBillSummary(totalItemsPrice);
    }

    function updateWeightDisplay(grams) {
        const formatted = grams > 0
            ? (grams >= 1000 ? `${grams.toLocaleString('id-ID')} gram (${(grams / 1000).toFixed(1).replace(/\.0$/, '')} kg)` : `${grams.toLocaleString('id-ID')} gram`)
            : '0 gram';
        const badgeEl = document.getElementById('cart-weight-label');
        const shipEl = document.getElementById('shipping-weight-display');
        const sumEl = document.getElementById('summary-weight');
        if (badgeEl) badgeEl.textContent = formatted;
        if (shipEl) shipEl.textContent = grams > 0 ? formatted : '500 gram (min)';
        if (sumEl) sumEl.textContent = formatted;
    }

    function updateCartItemQty(index, delta) {
        const item = window.GasproStore.cart[index];
        if (item) {
            let q = (parseInt(item.qty) || 1) + delta;
            if (q < 1) q = 1;
            item.qty = q;
            window.GasproStore.save();
            renderCartItems();

            // Jika tujuan & kurir sudah dipilih, hitung ulang ongkos kirim sesuai berat terbaru
            if (selectedDestinationId && selectedCourierCode) {
                fetchShippingCost();
            }
        }
    }

    function handleRemoveCartItem(index) {
        window.GasproStore.removeFromCart(index);
        renderCartItems();

        if (selectedDestinationId && selectedCourierCode && window.GasproStore.cart.length > 0) {
            fetchShippingCost();
        } else if (window.GasproStore.cart.length === 0) {
            resetSelectedService();
        }
    }

    // 2. Autocomplete Tujuan Pengiriman (RajaOngkir)
    function onDestinationInput(val) {
        const keyword = val.trim();
        const dropdown = document.getElementById('destination-dropdown');
        const clearBtn = document.getElementById('destination-clear-btn');

        if (keyword.length > 0) {
            clearBtn.classList.remove('hidden');
        } else {
            clearBtn.classList.add('hidden');
        }

        // Jika user mengetik ulang setelah memilih tujuan, reset tujuan & ongkir lama
        if (selectedDestinationId && keyword !== selectedDestinationLabel) {
            syncDestinationState(null, '');
            document.getElementById('selected-destination-badge').classList.add('hidden');
            resetSelectedService();
        }

        if (keyword.length < 2) {
            dropdown.classList.add('hidden');
            dropdown.innerHTML = '';
            return;
        }

        clearTimeout(destSearchTimer);
        destSearchTimer = setTimeout(() => {
            searchDestinations(keyword);
        }, 320);
    }

    function onDestinationFocus() {
        const dropdown = document.getElementById('destination-dropdown');
        if (dropdown && dropdown.innerHTML.trim() !== '' && !selectedDestinationId) {
            dropdown.classList.remove('hidden');
        }
    }

    function searchDestinations(keyword) {
        const dropdown = document.getElementById('destination-dropdown');
        dropdown.classList.remove('hidden');
        dropdown.innerHTML = `
            <div class="p-4 text-xs text-neutral-500 dark:text-zinc-400 flex items-center justify-center gap-2">
                <i class="fa-solid fa-spinner fa-spin text-[#C8102E]"></i>
                <span>Mencari kecamatan / kota "${escapeHtml(keyword)}"...</span>
            </div>
        `;

        fetch(`{{ route('shipping.destinations') }}?q=${encodeURIComponent(keyword)}`, {
            headers: { 'Accept': 'application/json' }
        })
        .then(res => res.json())
        .then(json => {
            const list = json.data || [];
            if (!list.length) {
                dropdown.innerHTML = `
                    <div class="p-4 text-xs text-neutral-500 dark:text-zinc-400 text-center">
                        Lokasi "<strong>${escapeHtml(keyword)}</strong>" tidak ditemukan. Coba ketik nama kecamatan, kota, atau kode pos 5 digit.
                    </div>
                `;
                return;
            }

            dropdown.innerHTML = list.map((item, idx) => `
                <button
                    type="button"
                    data-dest-idx="${idx}"
                    class="w-full text-left px-4 py-3 hover:bg-red-50 dark:hover:bg-red-950/40 transition flex items-start justify-between gap-3 cursor-pointer"
                    onclick='chooseDestination(${JSON.stringify(item).replace(/'/g, "&#39;")})'
                >
                    <div class="min-w-0">
                        <div class="text-xs font-bold text-neutral-900 dark:text-white truncate">
                            ${escapeHtml(item.subdistrict_name ? item.subdistrict_name + ', ' : '')}${escapeHtml(item.district_name)}
                        </div>
                        <div class="text-[11px] text-neutral-500 dark:text-zinc-400 truncate mt-0.5">
                            ${escapeHtml(item.city_name)}, ${escapeHtml(item.province_name)}
                        </div>
                    </div>
                    ${item.zip_code ? `<span class="px-2 py-0.5 rounded bg-neutral-100 dark:bg-zinc-800 text-neutral-700 dark:text-zinc-300 font-mono text-[10px] font-bold shrink-0">${escapeHtml(item.zip_code)}</span>` : ''}
                </button>
            `).join('');
        })
        .catch(() => {
            dropdown.innerHTML = `
                <div class="p-4 text-xs text-red-600 dark:text-red-400 text-center">
                    Gagal memuat daftar wilayah pengiriman. Silakan periksa koneksi internet.
                </div>
            `;
        });
    }

    function chooseDestination(item) {
        const destLabel = item.label || [item.subdistrict_name, item.district_name, item.city_name, item.province_name, item.zip_code].filter(Boolean).join(', ');
        syncDestinationState(item.id, destLabel);

        const input = document.getElementById('destination-search-input');
        input.value = selectedDestinationLabel;

        document.getElementById('destination-clear-btn').classList.remove('hidden');
        document.getElementById('destination-dropdown').classList.add('hidden');

        document.getElementById('selected-destination-text').textContent = selectedDestinationLabel;
        document.getElementById('selected-destination-badge').classList.remove('hidden');

        resetSelectedService();

        // Jika kurir sudah dipilih sebelumnya, langsung kalkulasi ongkir
        if (selectedCourierCode) {
            fetchShippingCost();
        }
    }

    function clearSelectedDestination() {
        syncDestinationState(null, '');
        const input = document.getElementById('destination-search-input');
        input.value = '';
        input.focus();
        document.getElementById('destination-clear-btn').classList.add('hidden');
        document.getElementById('destination-dropdown').classList.add('hidden');
        document.getElementById('selected-destination-badge').classList.add('hidden');
        resetSelectedService();
    }

    // Tutup dropdown autocomplete saat klik di luar
    document.addEventListener('click', function(e) {
        const wrapper = document.getElementById('destination-search-wrapper');
        const dropdown = document.getElementById('destination-dropdown');
        if (wrapper && dropdown && !wrapper.contains(e.target)) {
            dropdown.classList.add('hidden');
        }
    });

    // 3. Pilihan Kurir & Kalkulasi Tarif Ongkir (POST /shipping/cost)
    function selectCourierBrand(code) {
        selectedCourierCode = code;

        // Reset tampilan semua tombol brand kurir
        document.querySelectorAll('.courier-brand-btn').forEach(btn => {
            btn.className = 'courier-brand-btn flex flex-col items-center justify-center p-3 rounded-xl border border-neutral-200 dark:border-zinc-700 bg-white dark:bg-zinc-900/70 hover:border-[#C8102E] text-neutral-900 dark:text-white cursor-pointer transition text-center group';
        });

        const activeBtn = document.getElementById('brand-btn-' + code);
        if (activeBtn) {
            activeBtn.className = 'courier-brand-btn flex flex-col items-center justify-center p-3 rounded-xl border-2 border-[#C8102E] bg-red-50/70 dark:bg-red-950/40 text-[#C8102E] dark:text-white cursor-pointer transition text-center shadow-sm';
        }

        resetSelectedService();

        if (!selectedDestinationId) {
            window.showGasproToast('Pilih Kota / Kecamatan tujuan pengiriman terlebih dahulu!');
            document.getElementById('destination-search-input').focus();
            return;
        }

        fetchShippingCost();
    }

    function resetSelectedService() {
        selectedCourierService = '';
        selectedCourierEtd = '';
        currentShippingCost = 0;
        availableServices = [];

        document.getElementById('shipping-services-list').classList.add('hidden');
        document.getElementById('shipping-services-list').innerHTML = '';
        document.getElementById('shipping-services-error').classList.add('hidden');
        document.getElementById('shipping-services-loading').classList.add('hidden');

        if (!selectedDestinationId || !selectedCourierCode) {
            document.getElementById('shipping-services-placeholder').classList.remove('hidden');
        }

        const totalItemsPrice = (window.GasproStore.cart || []).reduce((sum, item) => sum + (item.price * (parseInt(item.qty) || 1)), 0);
        updateBillSummary(totalItemsPrice);
    }

    function fetchShippingCost() {
        if (!selectedDestinationId || !selectedCourierCode) return;

        const placeholderEl = document.getElementById('shipping-services-placeholder');
        const loadingEl = document.getElementById('shipping-services-loading');
        const errorEl = document.getElementById('shipping-services-error');
        const listEl = document.getElementById('shipping-services-list');

        placeholderEl.classList.add('hidden');
        errorEl.classList.add('hidden');
        listEl.classList.add('hidden');
        loadingEl.classList.remove('hidden');

        const cartItems = (window.GasproStore.cart || []).map(i => ({
            id_produk: i.id,
            qty: i.qty
        }));

        fetch("{{ route('shipping.cost') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                destination_id: selectedDestinationId,
                courier: selectedCourierCode,
                items: cartItems
            })
        })
        .then(res => res.json())
        .then(data => {
            loadingEl.classList.add('hidden');

            if (data.weight) {
                currentTotalWeight = data.weight;
                updateWeightDisplay(data.weight);
            }

            if (!data.success || !data.services || data.services.length === 0) {
                document.getElementById('shipping-services-error-text').textContent = data.message || 'Tidak ada paket layanan tersedia untuk rute & kurir ini. Coba pilih kurir ekspedisi lainnya.';
                errorEl.classList.remove('hidden');
                return;
            }

            availableServices = data.services;
            listEl.innerHTML = availableServices.map((svc, idx) => {
                const descClean = (svc.description && !/^\d+$/.test(String(svc.description).trim()) && svc.description.toLowerCase() !== svc.service.toLowerCase())
                    ? svc.description
                    : '';
                return `
                    <div
                        id="service-card-${idx}"
                        onclick="chooseShippingService(${idx})"
                        class="shipping-service-card flex items-center justify-between gap-3 p-3.5 rounded-xl border border-neutral-200 dark:border-zinc-700 hover:border-[#C8102E]/70 bg-white dark:bg-zinc-900/70 cursor-pointer transition"
                    >
                        <div class="flex items-start gap-2.5 min-w-0">
                            <i class="fa-solid fa-truck text-[#C8102E] text-sm mt-0.5 shrink-0"></i>
                            <div class="min-w-0">
                                <div class="font-bold text-neutral-900 dark:text-white truncate">
                                    ${escapeHtml(svc.service)}
                                </div>
                                ${descClean ? `<div class="text-[11px] text-neutral-500 dark:text-zinc-400 truncate">${escapeHtml(descClean)}</div>` : ''}
                                <div class="text-[11px] text-emerald-700 dark:text-emerald-400 font-semibold mt-0.5">
                                    <i class="fa-regular fa-clock text-[10px] mr-0.5"></i> Estimasi: ${escapeHtml(svc.etd || '2-4 Hari')}
                                </div>
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="font-black text-neutral-900 dark:text-white text-sm">Rp ${Number(svc.cost).toLocaleString('id-ID')}</span>
                        </div>
                    </div>
                `;
            }).join('');

            listEl.classList.remove('hidden');

            // Otomatis pilih paket pertama agar pengalaman lebih cepat (user tetap bebas ganti)
            if (availableServices.length > 0) {
                chooseShippingService(0);
            }
        })
        .catch(() => {
            loadingEl.classList.add('hidden');
            document.getElementById('shipping-services-error-text').textContent = 'Terjadi gangguan jaringan saat mengambil tarif ongkos kirim. Silakan coba lagi.';
            errorEl.classList.remove('hidden');
        });
    }

    function chooseShippingService(index) {
        const svc = availableServices[index];
        if (!svc) return;

        selectedCourierService = svc.service;
        selectedCourierEtd = svc.etd || '';
        currentShippingCost = Number(svc.cost) || 0;

        // Update UI active card
        document.querySelectorAll('.shipping-service-card').forEach(card => {
            card.className = 'shipping-service-card flex items-center justify-between gap-3 p-3.5 rounded-xl border border-neutral-200 dark:border-zinc-700 hover:border-[#C8102E]/70 bg-white dark:bg-zinc-900/70 cursor-pointer transition';
        });

        const activeCard = document.getElementById('service-card-' + index);
        if (activeCard) {
            activeCard.className = 'shipping-service-card flex items-center justify-between gap-3 p-3.5 rounded-xl border-2 border-[#C8102E] bg-red-50/70 dark:bg-red-950/40 cursor-pointer transition shadow-sm';
        }

        const totalItemsPrice = (window.GasproStore.cart || []).reduce((sum, item) => sum + (item.price * (parseInt(item.qty) || 1)), 0);
        updateBillSummary(totalItemsPrice);
    }

    // 4. Ringkasan Tagihan Real-Time
    function updateBillSummary(totalItemsPrice) {
        const items = window.GasproStore.cart || [];
        const totalItemsCount = items.reduce((sum, i) => sum + (parseInt(i.qty) || 1), 0);
        const shippingToCharge = totalItemsPrice > 0 ? currentShippingCost : 0;
        const finalTotal = totalItemsPrice > 0 ? (totalItemsPrice + shippingToCharge) : 0;

        document.getElementById('summary-items-count').textContent = totalItemsCount;
        document.getElementById('summary-subtotal').textContent = 'Rp ' + totalItemsPrice.toLocaleString('id-ID');

        if (selectedCourierCode && selectedCourierService) {
            const brandDisplay = selectedCourierCode === 'jnt' ? 'J&T' : selectedCourierCode.toUpperCase();
            document.getElementById('summary-courier-label').textContent = `Biaya Ongkir (${brandDisplay} - ${selectedCourierService})`;
            document.getElementById('summary-destination-sub').textContent = selectedCourierEtd ? `Est. ${selectedCourierEtd}` : selectedDestinationLabel;
        } else {
            document.getElementById('summary-courier-label').textContent = 'Biaya Ongkir';
            document.getElementById('summary-destination-sub').textContent = selectedDestinationId ? 'Pilih layanan pengiriman' : 'Belum memilih tujuan & layanan';
        }

        document.getElementById('summary-shipping').textContent = 'Rp ' + shippingToCharge.toLocaleString('id-ID');
        document.getElementById('summary-total').textContent = 'Rp ' + finalTotal.toLocaleString('id-ID');
        document.getElementById('instruction-total-amount').textContent = 'Rp ' + finalTotal.toLocaleString('id-ID');

        syncBillWithBackend();
    }

    let syncTimer = null;
    function syncBillWithBackend() {
        clearTimeout(syncTimer);
        syncTimer = setTimeout(() => {
            const items = (window.GasproStore.cart || []).map(i => ({
                id_produk: i.id,
                qty: i.qty
            }));

            if (!items.length) return;

            fetch("{{ route('checkout.calculate') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    items: items,
                    shipping_cost: currentShippingCost
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    if (data.items && data.items.length) {
                        data.items.forEach(dbItem => {
                            const localItem = window.GasproStore.cart.find(i => i.id == dbItem.id_produk);
                            if (localItem) {
                                localItem.price = dbItem.harga;
                                if (dbItem.weight) localItem.weight = dbItem.weight;
                            }
                        });
                        window.GasproStore.save();
                    }
                    if (typeof data.total_weight === 'number' && data.total_weight > 0) {
                        currentTotalWeight = data.total_weight;
                        updateWeightDisplay(data.total_weight);
                    }
                    document.getElementById('summary-subtotal').textContent = 'Rp ' + data.subtotal.toLocaleString('id-ID');
                    document.getElementById('summary-shipping').textContent = 'Rp ' + data.shipping_cost.toLocaleString('id-ID');
                    document.getElementById('summary-total').textContent = 'Rp ' + data.grand_total.toLocaleString('id-ID');
                    document.getElementById('instruction-total-amount').textContent = 'Rp ' + data.grand_total.toLocaleString('id-ID');
                }
            })
            .catch(err => console.log('Calculate sync error:', err));
        }, 300);
    }

    // 5. File Picker Upload for Bukti Transfer
    function triggerFileUpload() {
        document.getElementById('payment-proof-input').click();
    }

    function handleFileSelected(event) {
        const file = event.target.files[0];
        if (!file) return;

        isFileUploaded = true;
        const placeholder = document.getElementById('upload-placeholder');
        const preview = document.getElementById('upload-preview');
        const filenameEl = document.getElementById('preview-filename');
        const filesizeEl = document.getElementById('preview-filesize');
        const thumbEl = document.getElementById('preview-thumbnail');

        filenameEl.textContent = file.name;
        filesizeEl.textContent = (file.size / 1024).toFixed(1) + ' KB';

        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                thumbEl.src = e.target.result;
            };
            reader.readAsDataURL(file);
        } else {
            thumbEl.src = 'https://placehold.co/100x100/111111/white?text=PDF';
        }

        placeholder.classList.add('hidden');
        preview.classList.remove('hidden');
        window.showGasproToast('Bukti transfer berhasil dipilih!');
    }

    function clearUploadedFile() {
        document.getElementById('payment-proof-input').value = '';
        isFileUploaded = false;
        document.getElementById('upload-preview').classList.add('hidden');
        document.getElementById('upload-placeholder').classList.remove('hidden');
    }

    // 6. Submit Checkout Order
    function confirmOrderPayment() {
        const items = window.GasproStore.cart || [];
        if (!items || items.length === 0) {
            window.showGasproToast('Keranjang belanja kosong! Silakan pilih produk terlebih dahulu.');
            return;
        }

        const addrInput = document.getElementById('shipping-address-input');
        const shippingAddress = addrInput ? addrInput.value.trim() : '';
        if (!shippingAddress) {
            window.showGasproToast('Harap isi detail alamat lengkap penerima terlebih dahulu!');
            if (addrInput) {
                addrInput.focus();
                addrInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            return;
        }

        const hiddenDestId = document.getElementById('checkout-destination-id')?.value?.trim() || '';
        const hiddenDestLabel = document.getElementById('checkout-destination-label')?.value?.trim() || '';
        const finalDestinationId = selectedDestinationId || hiddenDestId;
        const finalDestinationLabel = selectedDestinationLabel || hiddenDestLabel;

        if (!finalDestinationId || !finalDestinationLabel) {
            window.showGasproToast('Harap cari & pilih Kota / Kecamatan tujuan pengiriman terlebih dahulu!');
            const destInput = document.getElementById('destination-search-input');
            if (destInput) {
                destInput.focus();
                destInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            return;
        }

        if (!selectedCourierCode || !selectedCourierService) {
            window.showGasproToast('Harap pilih kurir & layanan pengiriman terlebih dahulu!');
            document.getElementById('shipping-section').scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }

        if (!isFileUploaded) {
            window.showGasproToast('Harap pilih dan unggah foto bukti transfer terlebih dahulu!');
            triggerFileUpload();
            return;
        }

        const btn = document.querySelector('button[onclick="confirmOrderPayment()"]');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Memproses Pesanan...';
        }

        const saveDefaultCheckbox = document.getElementById('save-default-address-checkbox');
        const saveAsDefault = saveDefaultCheckbox && saveDefaultCheckbox.checked ? '1' : '0';

        const formData = new FormData();
        const fileInput = document.getElementById('payment-proof-input');
        if (fileInput && fileInput.files && fileInput.files[0]) {
            formData.append('payment_proof', fileInput.files[0]);
        }
        formData.append('items', JSON.stringify(items.map(i => ({ id_produk: i.id, qty: i.qty }))));
        formData.append('destination_id', finalDestinationId);
        formData.append('destination_label', finalDestinationLabel);
        formData.append('courier', selectedCourierCode);
        formData.append('courier_service', selectedCourierService);
        formData.append('etd', selectedCourierEtd);
        formData.append('shipping_cost', currentShippingCost);
        formData.append('shipping_address', shippingAddress);
        formData.append('save_as_default_address', saveAsDefault);
        formData.append('_token', '{{ csrf_token() }}');

        fetch("{{ route('checkout.process') }}", {
            method: 'POST',
            headers: {
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(async res => {
            const data = await res.json();
            if (res.ok && data.success) {
                if (window.GasproStore.clearCart) {
                    window.GasproStore.clearCart();
                } else {
                    window.GasproStore.cart = [];
                    window.GasproStore.save();
                }
                window.showGasproToast('Pesanan berhasil dibuat! Mengalihkan ke profil pesanan...');
                setTimeout(() => {
                    window.location.href = data.redirect || "{{ route('user.profile') }}";
                }, 800);
            } else {
                window.showGasproToast(data.message || 'Gagal memproses pesanan. Periksa kembali isian Anda.');
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fa-solid fa-shield-check"></i> <span>Konfirmasi Pembayaran QRIS</span>';
                }
            }
        })
        .catch(err => {
            console.error('Submit order error:', err);
            window.showGasproToast('Terjadi kesalahan saat mengirim pesanan. Silakan coba lagi.');
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa-solid fa-shield-check"></i> <span>Konfirmasi Pembayaran QRIS</span>';
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        renderCartItems();
    });
</script>
@endpush
@endsection
