@extends('layouts.app')

@section('title', 'Daftar Akun Baru - Gaspro Automotive Care')

@section('content')
<div class="min-h-[75vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-white dark:bg-[#1A1A1A] p-8 sm:p-10 rounded-3xl border border-gray-200 dark:border-zinc-800 shadow-xl">
        
        <!-- Header & Logo -->
        <div class="text-center space-y-3">
            <div class="inline-flex items-center justify-center">
                <x-gaspro-logo class="w-16 h-16 drop-shadow-lg" />
            </div>
            <h2 class="text-2xl sm:text-3xl font-black text-gray-900 dark:text-white font-heading tracking-tight">
                Daftar Akun Gaspro
            </h2>
            <p class="text-xs sm:text-sm text-gray-600 dark:text-zinc-400">
                Nikmati kemudahan transaksi, pelacakan ekspedisi, dan voucher belanja
            </p>
        </div>

        <!-- Session Flash Alerts -->
        @if (session('error'))
            <div class="p-3.5 rounded-xl bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-900/50 text-red-700 dark:text-red-300 text-xs font-semibold flex items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation text-[#C8102E] text-sm shrink-0"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="p-3.5 rounded-xl bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-900/50 text-red-700 dark:text-red-300 text-xs font-semibold space-y-1">
                @foreach ($errors->all() as $err)
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-circle-exclamation text-[#C8102E] text-xs shrink-0"></i>
                        <span>{{ $err }}</span>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Form Register Pelanggan (Input Kosong saat pertama dibuka) -->
        <form action="{{ route('auth.register.post') }}" method="POST" autocomplete="off" class="space-y-4">
            @csrf
            
            <div class="space-y-1">
                <label for="nama" class="text-xs font-bold text-gray-700 dark:text-zinc-300">Nama Lengkap</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400 text-sm">
                        <i class="fa-regular fa-user"></i>
                    </span>
                    <input type="text"
                           id="nama"
                           name="nama"
                           value="{{ old('nama') }}"
                           required
                           autocomplete="off"
                           placeholder="Nama Lengkap Anda"
                           class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-gray-300 dark:border-zinc-700 text-sm outline-none focus:border-[#C8102E] focus:ring-1 focus:ring-[#C8102E] bg-gray-50/50 dark:bg-zinc-900 text-gray-900 dark:text-white placeholder-gray-400">
                </div>
            </div>

            <div class="space-y-1">
                <label for="email" class="text-xs font-bold text-gray-700 dark:text-zinc-300">Alamat Email Aktif</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400 text-sm">
                        <i class="fa-regular fa-envelope"></i>
                    </span>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autocomplete="off"
                           placeholder="nama@email.com"
                           class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-gray-300 dark:border-zinc-700 text-sm outline-none focus:border-[#C8102E] focus:ring-1 focus:ring-[#C8102E] bg-gray-50/50 dark:bg-zinc-900 text-gray-900 dark:text-white placeholder-gray-400">
                </div>
            </div>

            <div class="space-y-1">
                <label for="no_telp" class="text-xs font-bold text-gray-700 dark:text-zinc-300">Nomor WhatsApp / Telepon</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400 text-sm">
                        <i class="fa-solid fa-phone"></i>
                    </span>
                    <input type="tel"
                           id="no_telp"
                           name="no_telp"
                           value="{{ old('no_telp') }}"
                           required
                           autocomplete="off"
                           placeholder="0812xxxxxxxx"
                           class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-gray-300 dark:border-zinc-700 text-sm outline-none focus:border-[#C8102E] focus:ring-1 focus:ring-[#C8102E] bg-gray-50/50 dark:bg-zinc-900 text-gray-900 dark:text-white placeholder-gray-400">
                </div>
            </div>

            <x-destination-autocomplete
                prefix="register-dest"
                label="Kota / Kecamatan Tujuan Pengiriman (Opsional)"
                :destinationId="old('destination_id', '')"
                :destinationLabel="old('destination_label', '')"
                placeholder="Ketik kecamatan, kota, atau kode pos (contoh: Karang Tengah / 15157)..."
                helperText="Jika dipilih, kota tujuan default Anda akan langsung terisi saat Checkout."
            />

            <div class="space-y-1">
                <label for="alamat" class="text-xs font-bold text-gray-700 dark:text-zinc-300">
                    Alamat Lengkap / Alamat Rumah <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <textarea id="alamat"
                              name="alamat"
                              rows="2"
                              required
                              autocomplete="street-address"
                              placeholder="Nama jalan, nomor rumah, RT/RW, patokan rumah..."
                              class="w-full px-3.5 py-2 rounded-xl border border-gray-300 dark:border-zinc-700 text-sm outline-none focus:border-[#C8102E] focus:ring-1 focus:ring-[#C8102E] bg-gray-50/50 dark:bg-zinc-900 text-gray-900 dark:text-white placeholder-gray-400 leading-relaxed">{{ old('alamat') }}</textarea>
                </div>
                <p class="text-[11px] text-gray-500 dark:text-zinc-400">
                    Alamat ini akan digunakan secara otomatis saat checkout pengiriman barang.
                </p>
            </div>

            <div class="space-y-1">
                <label for="password" class="text-xs font-bold text-gray-700 dark:text-zinc-300">Kata Sandi</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400 text-sm">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input type="password"
                           id="password"
                           name="password"
                           value=""
                           required
                           autocomplete="new-password"
                           placeholder="Minimal 8 karakter"
                           class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-gray-300 dark:border-zinc-700 text-sm outline-none focus:border-[#C8102E] focus:ring-1 focus:ring-[#C8102E] bg-gray-50/50 dark:bg-zinc-900 text-gray-900 dark:text-white placeholder-gray-400">
                </div>
            </div>

            <div class="pt-2 text-xs">
                <label class="flex items-start gap-2 text-gray-600 dark:text-zinc-400 cursor-pointer select-none">
                    <input type="checkbox" id="agree-terms" required class="rounded text-[#C8102E] focus:ring-[#C8102E] mt-0.5">
                    <span>
                        Saya menyetujui 
                        <button type="button" onclick="openTermsModal(event)" class="text-[#C8102E] underline font-semibold hover:text-[#9B0B22]">
                            Syarat &amp; Ketentuan
                        </button> 
                        serta Kebijakan Privasi Gaspro.
                    </span>
                </label>
            </div>

            <button type="submit" class="w-full py-3.5 rounded-xl bg-[#C8102E] hover:bg-[#9B0B22] text-white font-bold text-sm transition shadow-lg shadow-red-900/40 flex items-center justify-center gap-2 cursor-pointer active:scale-95">
                <i class="fa-solid fa-user-plus"></i>
                <span>Buat Akun Sekarang</span>
            </button>
        </form>

        <!-- Footer Links -->
        <div class="pt-4 border-t border-gray-100 dark:border-zinc-800 text-center space-y-3 text-xs">
            <p class="text-gray-500 dark:text-zinc-400">
                Sudah memiliki akun terdaftar?
                <a href="{{ route('auth.login') }}" class="font-bold text-[#C8102E] hover:underline ml-1">Masuk di Sini</a>
            </p>
            <p>
                <a href="{{ route('home') }}" class="text-gray-400 hover:text-gray-700 dark:hover:text-zinc-300 transition">
                    ← Kembali ke Halaman Utama
                </a>
            </p>
        </div>

    </div>
</div>

<!-- Modal Popup Syarat & Ketentuan Resmi PT. Gaspro Indonesia Sejahtera -->
<div id="terms-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm hidden" aria-modal="true" role="dialog">
    <div class="bg-white dark:bg-[#1A1A1A] border border-gray-200 dark:border-zinc-800 rounded-3xl max-w-2xl w-full max-h-[85vh] flex flex-col shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-200">
        
        <!-- Modal Header -->
        <div class="p-5 sm:p-6 border-b border-gray-100 dark:border-zinc-800 flex items-center justify-between shrink-0 bg-gray-50/50 dark:bg-zinc-900/50">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-red-100 dark:bg-red-950/60 text-[#C8102E] flex items-center justify-center text-lg shrink-0">
                    <i class="fa-solid fa-file-shield"></i>
                </div>
                <div>
                    <h3 class="text-base sm:text-lg font-bold text-gray-900 dark:text-white font-heading">
                        Syarat &amp; Ketentuan Layanan
                    </h3>
                    <p class="text-xs text-gray-500 dark:text-zinc-400">PT. Gaspro Indonesia Sejahtera</p>
                </div>
            </div>
            <button type="button" onclick="closeTermsModal()" class="w-8 h-8 rounded-lg hover:bg-gray-200 dark:hover:bg-zinc-800 text-gray-400 hover:text-gray-700 dark:hover:text-zinc-200 flex items-center justify-center transition">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>
        </div>

        <!-- Modal Body (Scrollable) -->
        <div class="p-6 overflow-y-auto space-y-6 text-xs sm:text-sm text-gray-600 dark:text-zinc-300 leading-relaxed">
            
            <div class="p-3.5 rounded-xl bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-900/50 text-[#C8102E] text-xs font-semibold flex items-center gap-2">
                <i class="fa-solid fa-circle-info text-base shrink-0"></i>
                <span>Harap baca dengan seksama sebelum menyetujui dan mendaftarkan akun di platform Gaspro.</span>
            </div>

            <!-- Bab 1 -->
            <div class="space-y-1.5">
                <h4 class="font-bold text-gray-900 dark:text-white flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-[#C8102E] text-white flex items-center justify-center text-[10px] font-bold">1</span>
                    Pendaftaran Akun &amp; Keakuratan Data
                </h4>
                <p class="pl-7">
                    Pelanggan wajib mengisi data asli dan valid, termasuk Nama Lengkap, Nomor WhatsApp, Email aktif, dan <strong>Alamat Rumah Lengkap</strong>. Alamat ini akan digunakan secara otomatis oleh sistem untuk pengiriman produk dan pencetakan label kurir.
                </p>
            </div>

            <!-- Bab 2 -->
            <div class="space-y-1.5">
                <h4 class="font-bold text-gray-900 dark:text-white flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-[#C8102E] text-white flex items-center justify-center text-[10px] font-bold">2</span>
                    Pemesanan &amp; Verifikasi Pembayaran QRIS Manual
                </h4>
                <p class="pl-7">
                    Pembayaran pesanan dilakukan melalui transfer <strong>QRIS Manual resmi</strong>. Pelanggan wajib mengunggah file bukti transfer/struk yang valid. Tim admin Gaspro berhak memverifikasi mutasi rekening dan menolak pesanan jika bukti transfer tidak sesuai atau terindikasi manipulasi.
                </p>
            </div>

            <!-- Bab 3 -->
            <div class="space-y-1.5">
                <h4 class="font-bold text-gray-900 dark:text-white flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-[#C8102E] text-white flex items-center justify-center text-[10px] font-bold">3</span>
                    Standar Pengemasan &amp; Pengiriman Bahan Kimia
                </h4>
                <p class="pl-7">
                    Semua produk cairan kimia otomotif Gaspro dikemas sesuai standar keselamatan industri cairan. Estimasi pengiriman mengikuti jadwal operasional mitra kurir resmi (JNE/J&amp;T/SiCepat).
                </p>
            </div>

            <!-- Bab 4 -->
            <div class="space-y-1.5">
                <h4 class="font-bold text-gray-900 dark:text-white flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-[#C8102E] text-white flex items-center justify-center text-[10px] font-bold">4</span>
                    Keamanan Penggunaan Cairan Otomotif
                </h4>
                <p class="pl-7">
                    Cairan kimia khusus otomotif harus digunakan sesuai instruksi petunjuk pada label kemasan. Dilarang membuka tutup sistem pendingin kendaraan saat suhu mesin panas. Jauhkan dari jangkauan anak-anak.
                </p>
            </div>

            <!-- Bab 5 -->
            <div class="space-y-1.5">
                <h4 class="font-bold text-gray-900 dark:text-white flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-[#C8102E] text-white flex items-center justify-center text-[10px] font-bold">5</span>
                    Garansi, Retur &amp; Kebijakan Pengembalian Dana
                </h4>
                <p class="pl-7">
                    Klaim retur produk bocor atau rusak saat diterima wajib menyertakan bukti <strong>video unboxing utuh tanpa jeda</strong> dalam waktu maksimal 2x24 jam sejak paket dinyatakan terkirim oleh kurir.
                </p>
            </div>

            <!-- Bab 6 -->
            <div class="space-y-1.5">
                <h4 class="font-bold text-gray-900 dark:text-white flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-[#C8102E] text-white flex items-center justify-center text-[10px] font-bold">6</span>
                    Kebijakan Privasi Data Pribadi
                </h4>
                <p class="pl-7">
                    PT. Gaspro Indonesia Sejahtera menjamin kerahasiaan data pribadi Anda dan tidak akan membagikan data kepada pihak ketiga di luar kebutuhan pemrosesan transaksi dan ekspedisi.
                </p>
            </div>

            <div class="p-3.5 rounded-xl bg-gray-50 dark:bg-zinc-900 border border-gray-200 dark:border-zinc-800 text-xs text-gray-600 dark:text-zinc-400 space-y-1">
                <p><strong>Kantor Resmi:</strong> PT. Gaspro Indonesia Sejahtera, Ruko CC, PGA 2 No.27 Blok A1, RT.003/RW.014, Karang Mulya, Kec. Karang Tengah, Kota Tangerang, Banten 15157</p>
                <p><strong>Telepon / WhatsApp:</strong> <a href="https://wa.me/6287713624328" target="_blank" rel="noopener noreferrer" class="text-[#C8102E] font-bold hover:underline">087713624328</a></p>
            </div>

            <div class="text-center pt-2">
                <a href="{{ route('terms') }}" target="_blank" class="text-xs font-semibold text-[#C8102E] hover:underline inline-flex items-center gap-1">
                    <span>Buka dokumen lengkap di tab baru</span>
                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                </a>
            </div>

        </div>

        <!-- Modal Footer -->
        <div class="p-5 border-t border-gray-100 dark:border-zinc-800 bg-gray-50/50 dark:bg-zinc-900/50 flex flex-col sm:flex-row items-center justify-between gap-3 shrink-0">
            <span class="text-xs text-gray-500 dark:text-zinc-400 text-center sm:text-left">
                Klik tombol di samping untuk menyetujui ketentuan ini.
            </span>
            <div class="flex items-center gap-2 w-full sm:w-auto">
                <button type="button" onclick="closeTermsModal()" class="flex-1 sm:flex-none px-4 py-2.5 rounded-xl border border-gray-300 dark:border-zinc-700 hover:bg-gray-100 dark:hover:bg-zinc-800 text-xs font-semibold text-gray-700 dark:text-zinc-300 transition">
                    Tutup
                </button>
                <button type="button" onclick="acceptTermsAndClose()" class="flex-1 sm:flex-none px-5 py-2.5 rounded-xl bg-[#C8102E] hover:bg-[#9B0B22] text-white text-xs font-bold transition flex items-center justify-center gap-2 shadow-sm">
                    <i class="fa-solid fa-check"></i>
                    <span>Saya Mengerti / Setuju</span>
                </button>
            </div>
        </div>

    </div>
</div>

@push('scripts')
<script>
    function openTermsModal(e) {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }
        const modal = document.getElementById('terms-modal');
        if (modal) modal.classList.remove('hidden');
    }

    function closeTermsModal(e) {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }
        const modal = document.getElementById('terms-modal');
        if (modal) modal.classList.add('hidden');
    }

    function acceptTermsAndClose() {
        const checkbox = document.getElementById('agree-terms');
        if (checkbox) checkbox.checked = true;
        closeTermsModal();
    }
</script>
@endpush
@endsection
