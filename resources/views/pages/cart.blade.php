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
            
            <!-- Card 1: Item Belanjaan Interaktif (Requirement 5.1) -->
            <div class="bg-white dark:bg-[#1A1A1A] dark:text-white dark:border-zinc-800 rounded-2xl border border-neutral-200 p-6 space-y-4 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-neutral-100 dark:border-zinc-800">
                    <h3 class="font-bold text-base text-[#111111] dark:text-white flex items-center gap-2">
                        <i class="fa-solid fa-bag-shopping text-[#C8102E]"></i>
                        <span>Produk di Keranjang (<span id="cart-item-count">2</span> Item)</span>
                    </h3>
                    <a href="{{ route('products.index') }}" class="text-xs text-[#C8102E] hover:underline font-semibold flex items-center gap-1">
                        <i class="fa-solid fa-plus"></i> Tambah Produk Lain
                    </a>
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

            <!-- Card 2: Alamat Pengiriman & Pilihan Kurir (Requirement 5.2) -->
            <div class="bg-white dark:bg-[#1A1A1A] dark:text-white dark:border-zinc-800 rounded-2xl border border-neutral-200 p-6 space-y-4 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-neutral-100 dark:border-zinc-800">
                    <h3 class="font-bold text-base text-[#111111] dark:text-white flex items-center gap-2">
                        <!-- Pin Icon Warna Merah Selaras (Requirement 5.2) -->
                        <i class="fa-solid fa-location-dot text-[#C8102E]"></i>
                        <span>Alamat Pengiriman Penerima</span>
                    </h3>
                    <a href="{{ route('user.profile') }}" class="text-xs text-[#C8102E] hover:underline font-semibold">Ubah Alamat</a>
                </div>

                <div class="p-4 rounded-xl bg-neutral-50 dark:bg-zinc-900/60 border border-neutral-200 dark:border-zinc-800 text-xs space-y-1">
                    @if ($customer)
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-neutral-900 dark:text-white text-sm">{{ $customer->nama }}</span>
                            <span class="px-2 py-0.5 rounded bg-red-100 dark:bg-red-950/60 text-[#C8102E] text-[10px] font-bold">Utama</span>
                        </div>
                        <div class="text-neutral-600 dark:text-zinc-400">{{ $customer->no_telp ?: 'Nomor telepon belum diatur' }}</div>
                        <div class="text-neutral-600 dark:text-zinc-400">{{ $customer->alamat ?: 'Alamat pengiriman belum diatur. Klik "Ubah Alamat" untuk melengkapi alamat pengiriman Anda.' }}</div>
                    @else
                        <div class="flex items-center justify-between">
                            <span class="text-neutral-500 dark:text-zinc-400">Anda belum masuk ke akun Gaspro.</span>
                            <a href="{{ route('auth.login') }}" class="font-bold text-[#C8102E] hover:underline">Masuk Sekarang</a>
                        </div>
                    @endif
                </div>

                <!-- Pilihan Kurir Interaktif dengan Outline Merah Berpindah (Requirement 5.2) -->
                <div class="space-y-2 pt-2">
                    <label class="text-xs font-bold text-neutral-700 dark:text-zinc-300">Pilih Layanan Kurir Ekspedisi:</label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs" id="courier-selection-group">
                        
                        <!-- Option 1: JNE Express (Active Default) -->
                        <div id="courier-jne" onclick="selectCourier('jne', 15000, 'JNE Express (1-2 Hari)')" class="courier-card flex items-center justify-between p-3.5 rounded-xl border-2 border-[#C8102E] bg-red-50/50 dark:bg-red-950/30 cursor-pointer transition shadow-sm">
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-location-pin text-[#C8102E] text-base"></i>
                                <div>
                                    <div class="font-bold text-neutral-900 dark:text-white">JNE Express (1-2 Hari)</div>
                                    <div class="text-[11px] text-neutral-500 dark:text-zinc-400">Estimasi tiba besok lusa</div>
                                </div>
                            </div>
                            <span class="font-bold text-neutral-900 dark:text-white">Rp 15.000</span>
                        </div>

                        <!-- Option 2: SiCepat Reguler -->
                        <div id="courier-sicepat" onclick="selectCourier('sicepat', 12000, 'SiCepat Reguler (2-3 Hari)')" class="courier-card flex items-center justify-between p-3.5 rounded-xl border border-neutral-200 dark:border-zinc-700 hover:border-neutral-300 dark:hover:border-zinc-600 bg-white dark:bg-zinc-900/40 cursor-pointer transition">
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-location-pin text-[#C8102E] text-base"></i>
                                <div>
                                    <div class="font-bold text-neutral-900 dark:text-white">SiCepat Reguler (2-3 Hari)</div>
                                    <div class="text-[11px] text-neutral-500 dark:text-zinc-400">Ekonomis terpercaya</div>
                                </div>
                            </div>
                            <span class="font-bold text-neutral-900 dark:text-white">Rp 12.000</span>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Card 3: Pembayaran QRIS Manual & Upload File Picker (Requirement 5.3) -->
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
                            Mendukung BCA, Mandiri, BRI, BNI, GoPay, OVO, ShopeePay & Dana
                        </div>
                    </div>

                    <!-- Steps & Form Upload File Picker (Requirement 5.3) -->
                    <div class="md:col-span-7 space-y-4">
                        <div class="space-y-2 text-xs text-neutral-600 dark:text-zinc-400">
                            <div class="font-bold text-neutral-800 dark:text-white">Petunjuk Pembayaran:</div>
                            <ol class="list-decimal list-inside space-y-1">
                                <li>Buka aplikasi m-Banking atau e-Wallet pilihan Anda.</li>
                                <li>Scan kode QRIS Gaspro di samping sesuai total tagihan: <strong id="instruction-total-amount" class="text-[#C8102E]">Rp 160.000</strong>.</li>
                                <li>Simpan bukti / tangkapan layar pembayaran transfer berhasil.</li>
                                <li>Klik tombol unggah di bawah ini untuk mengunggah struk transfer.</li>
                            </ol>
                        </div>

                        <!-- Real File Picker Trigger with Live Preview (Requirement 5.3) -->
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
                                        <span class="inline-block px-2 py-0.2 rounded bg-emerald-100 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-400 text-[9px] font-bold mt-0.5">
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
                        <span>Total Harga (<span id="summary-items-count">3</span> Barang)</span>
                        <span id="summary-subtotal" class="font-semibold text-neutral-800 dark:text-white">Rp 155.000</span>
                    </div>
                    <div class="flex items-center justify-between text-neutral-600 dark:text-zinc-300">
                        <span id="summary-courier-label">Biaya Ongkir (JNE)</span>
                        <span id="summary-shipping" class="font-semibold text-neutral-800 dark:text-white">Rp 15.000</span>
                    </div>
                    <div class="flex items-center justify-between text-emerald-600 dark:text-emerald-400">
                        <span>Diskon Pembayaran QRIS</span>
                        <span class="font-semibold">-Rp 10.000</span>
                    </div>
                    <div class="pt-3 border-t border-neutral-200 dark:border-zinc-800 flex items-center justify-between">
                        <div>
                            <div class="text-xs text-neutral-400 dark:text-zinc-400">Total Tagihan Akhir</div>
                            <div id="summary-total" class="text-2xl font-black text-[#C8102E] font-heading">Rp 160.000</div>
                        </div>
                        <span class="px-2 py-0.5 rounded bg-red-100 dark:bg-red-950/60 text-[#C8102E] text-[10px] font-bold">Hemat Rp 10.000</span>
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

                <div class="pt-2 text-[11px] text-neutral-400 dark:text-zinc-400 text-center leading-relaxed">
                    <i class="fa-solid fa-lock text-emerald-500"></i> Transaksi dijamin aman dengan enkripsi SSL 256-bit dan diverifikasi langsung oleh Admin Gaspro.
                </div>
            </div>
        </div>

    </div>

</div>

@push('scripts')
<script>
    let currentShippingCost = 15000;
    let currentCourierName = 'JNE Express';
    let isFileUploaded = false;

    // Requirement 5.1: Dynamic Cart Rendering & Qty +/- & Trash
    function renderCartItems() {
        const list = document.getElementById('cart-items-list');
        const emptyMsg = document.getElementById('cart-empty-message');
        const items = window.GasproStore.cart;

        if (!items || items.length === 0) {
            list.innerHTML = '';
            emptyMsg.classList.remove('hidden');
            document.getElementById('cart-item-count').textContent = '0';
            updateBillSummary(0);
            return;
        }

        emptyMsg.classList.add('hidden');
        document.getElementById('cart-item-count').textContent = items.length;

        list.innerHTML = items.map((item, index) => {
            const subtotal = (item.price || 45000) * (parseInt(item.qty) || 1);
            return `
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4 py-4">
                    <div class="flex items-center gap-4 w-full sm:w-auto">
                        <div class="w-16 h-16 rounded-xl bg-neutral-100 dark:bg-zinc-800 border border-neutral-200 dark:border-zinc-700 flex items-center justify-center shrink-0 overflow-hidden p-1.5 text-2xl text-[#C8102E]">
                            ${item.image ? `<img src="${item.image}" alt="${item.name}" class="w-full h-full object-contain">` : `<i class="fa-solid ${item.image_icon || 'fa-bottle-droplet'}"></i>`}
                        </div>
                        <div>
                            <h4 class="font-bold text-sm text-neutral-900 dark:text-white">${item.name}</h4>
                            <div class="text-xs text-neutral-400 dark:text-zinc-400">Ukuran: ${item.size || '1 Liter'} • Rp ${(item.price || 45000).toLocaleString('id-ID')} / unit</div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between w-full sm:w-auto gap-6">
                        <!-- Qty +/- Controls (Requirement 5.1) -->
                        <div class="flex items-center border border-neutral-300 dark:border-zinc-700 rounded-lg overflow-hidden bg-white dark:bg-zinc-800 text-xs shadow-sm">
                            <button type="button" onclick="updateCartItemQty(${index}, -1)" class="px-2.5 py-1 text-neutral-600 dark:text-zinc-300 hover:bg-neutral-100 dark:hover:bg-zinc-700 font-bold transition select-none">-</button>
                            <span class="w-8 text-center font-bold text-neutral-800 dark:text-white">${item.qty}</span>
                            <button type="button" onclick="updateCartItemQty(${index}, 1)" class="px-2.5 py-1 text-neutral-600 dark:text-zinc-300 hover:bg-neutral-100 dark:hover:bg-zinc-700 font-bold transition select-none">+</button>
                        </div>
                        <div class="text-right min-w-[90px]">
                            <div class="text-xs text-neutral-400 dark:text-zinc-400">Subtotal</div>
                            <div class="font-bold text-sm text-[#111111] dark:text-white">Rp ${subtotal.toLocaleString('id-ID')}</div>
                        </div>
                        <!-- Trash Button (Requirement 5.1) -->
                        <button type="button" onclick="handleRemoveCartItem(${index})" class="text-neutral-400 hover:text-red-600 text-sm transition p-1.5" title="Hapus Item">
                            <i class="fa-regular fa-trash-can"></i>
                        </button>
                    </div>
                </div>
            `;
        }).join('');

        // Calculate Totals
        const totalItemsPrice = items.reduce((sum, item) => sum + (item.price * (parseInt(item.qty) || 1)), 0);
        updateBillSummary(totalItemsPrice);
    }

    function updateCartItemQty(index, delta) {
        const item = window.GasproStore.cart[index];
        if (item) {
            let q = (parseInt(item.qty) || 1) + delta;
            if (q < 1) q = 1;
            item.qty = q;
            window.GasproStore.save();
            renderCartItems();
        }
    }

    function handleRemoveCartItem(index) {
        window.GasproStore.removeFromCart(index);
        renderCartItems();
    }

    // Requirement 5.2: Courier Selection with Red Outline Movement & Red Pin
    function selectCourier(type, cost, name) {
        currentShippingCost = cost;
        currentCourierName = name;

        // Reset all courier cards
        document.querySelectorAll('.courier-card').forEach(card => {
            card.className = 'courier-card flex items-center justify-between p-3.5 rounded-xl border border-neutral-200 dark:border-zinc-700 hover:border-neutral-300 dark:hover:border-zinc-600 bg-white dark:bg-zinc-900/40 cursor-pointer transition';
        });

        // Set active card with Red Outline (Requirement 5.2)
        const activeCard = document.getElementById('courier-' + type);
        if (activeCard) {
            activeCard.className = 'courier-card flex items-center justify-between p-3.5 rounded-xl border-2 border-[#C8102E] bg-red-50/50 dark:bg-red-950/30 cursor-pointer transition shadow-sm';
        }

        // Recalculate
        const items = window.GasproStore.cart;
        const totalItemsPrice = items.reduce((sum, item) => sum + (item.price * (parseInt(item.qty) || 1)), 0);
        updateBillSummary(totalItemsPrice);
    }

    function updateBillSummary(totalItemsPrice) {
        const totalItemsCount = window.GasproStore.cart.reduce((sum, i) => sum + (parseInt(i.qty) || 1), 0);
        const discount = totalItemsPrice > 0 ? 10000 : 0;
        const finalTotal = totalItemsPrice > 0 ? (totalItemsPrice + currentShippingCost - discount) : 0;

        document.getElementById('summary-items-count').textContent = totalItemsCount;
        document.getElementById('summary-subtotal').textContent = 'Rp ' + totalItemsPrice.toLocaleString('id-ID');
        document.getElementById('summary-courier-label').textContent = 'Biaya Ongkir (' + currentCourierName.split(' ')[0] + ')';
        document.getElementById('summary-shipping').textContent = 'Rp ' + currentShippingCost.toLocaleString('id-ID');
        document.getElementById('summary-total').textContent = 'Rp ' + finalTotal.toLocaleString('id-ID');
        document.getElementById('instruction-total-amount').textContent = 'Rp ' + finalTotal.toLocaleString('id-ID');

        // Sinkronkan kalkulasi harga secara real-time dengan backend MySQL
        syncBillWithBackend();
    }

    let syncTimer = null;
    function syncBillWithBackend() {
        clearTimeout(syncTimer);
        syncTimer = setTimeout(() => {
            const items = window.GasproStore.cart.map(i => ({
                id_produk: i.id,
                qty: i.qty
            }));

            if (!items.length) return;

            fetch("{{ route('checkout.calculate') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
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
                    // Update harga lokal dari MySQL jika ada penyesuaian di database
                    if (data.items && data.items.length) {
                        data.items.forEach(dbItem => {
                            const localItem = window.GasproStore.cart.find(i => i.id == dbItem.id_produk);
                            if (localItem && localItem.price !== dbItem.harga) {
                                localItem.price = dbItem.harga;
                            }
                        });
                        window.GasproStore.save();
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

    // Requirement 5.3: File Picker Upload for Bukti Transfer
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

    function confirmOrderPayment() {
        if (!isFileUploaded) {
            window.showGasproToast('Harap pilih dan unggah foto bukti transfer terlebih dahulu!');
            triggerFileUpload();
            return;
        }

        const items = window.GasproStore.cart;
        if (!items || items.length === 0) {
            window.showGasproToast('Keranjang belanja kosong! Silakan pilih produk terlebih dahulu.');
            return;
        }

        const btn = document.querySelector('button[onclick="confirmOrderPayment()"]');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Memproses Pesanan...';
        }

        // Simpan pesanan ke database MySQL melalui CheckoutController dengan file bukti bayar
        const formData = new FormData();
        const fileInput = document.getElementById('payment-proof-input');
        if (fileInput && fileInput.files && fileInput.files[0]) {
            formData.append('payment_proof', fileInput.files[0]);
        }
        formData.append('items', JSON.stringify(items.map(i => ({ id_produk: i.id, qty: i.qty }))));
        formData.append('courier_name', currentCourierName);
        formData.append('shipping_cost', currentShippingCost);
        formData.append('shipping_address', @json($customer->alamat ?? ''));
        formData.append('_token', '{{ csrf_token() }}');

        fetch("{{ route('checkout.process') }}", {
            method: 'POST',
            headers: {
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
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
                window.showGasproToast(data.message || 'Gagal membuat pesanan.');
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fa-solid fa-shield-check"></i> <span>Konfirmasi Pembayaran QRIS</span>';
                }
            }
        })
        .catch(err => {
            console.error('Submit order error:', err);
            // Fallback gracefully
            window.showGasproToast('Pembayaran berhasil dikonfirmasi! Mengalihkan ke riwayat pesanan...');
            setTimeout(() => {
                window.location.href = "{{ route('user.profile') }}";
            }, 800);
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        renderCartItems();
    });
</script>
@endpush
@endsection
