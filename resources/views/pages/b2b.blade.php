@extends('layouts.app')

@section('title', 'Layanan Maklon & B2B Private Label - Gaspro Automotive')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-12">

    <!-- Hero B2B Section -->
    <div class="bg-[#111111] text-white rounded-3xl p-8 sm:p-14 border border-neutral-800 relative overflow-hidden shadow-2xl">
        <div class="absolute -right-20 -bottom-20 w-96 h-96 bg-[#C8102E]/20 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-3xl space-y-6 relative z-10">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-neutral-800 text-xs font-bold text-[#C8102E] border border-neutral-700 uppercase tracking-wider">
                <i class="fa-solid fa-industry"></i> Solusi Manufaktur B2B & OEM
            </span>

            <h1 class="text-3xl sm:text-5xl font-black font-heading tracking-tight leading-tight">
                Ciptakan Merek Chemical Otomotif <span class="text-[#C8102E]">Anda Sendiri</span>
            </h1>

            <p class="text-neutral-400 text-base sm:text-lg leading-relaxed">
                PT. Gaspro Indonesia Sejahtera menyediakan fasilitas pabrikasi berkapasitas tinggi untuk maklon produk perawatan otomotif. Kami menangani seluruh tahapan mulai dari riset formula laboratorium, desain label, legalitas, hingga pengemasan akhir.
            </p>

            <div class="flex flex-wrap items-center gap-4 pt-2">
                <a href="#form-b2b" class="px-6 py-3.5 rounded-xl bg-[#C8102E] hover:bg-[#9B0B22] text-white font-bold text-sm transition shadow-lg shadow-red-900/40 flex items-center gap-2">
                    <i class="fa-solid fa-file-signature"></i>
                    <span>Ajukan Penawaran Maklon</span>
                </a>
                <a href="{{ route('products.index') }}" class="px-6 py-3.5 rounded-xl bg-neutral-800 hover:bg-neutral-700 text-white font-bold text-sm transition border border-neutral-700 flex items-center gap-2">
                    <i class="fa-solid fa-boxes-stacked"></i>
                    <span>Lihat Contoh Produk Kami</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Keunggulan Maklon Gaspro -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white dark:bg-[#1A1A1A] dark:text-white dark:border-zinc-800 rounded-2xl border border-neutral-200 p-8 space-y-4 hover:border-[#C8102E] transition">
            <div class="w-12 h-12 rounded-xl bg-red-50 dark:bg-red-950/60 text-[#C8102E] flex items-center justify-center text-2xl font-bold">
                <i class="fa-solid fa-flask-vial"></i>
            </div>
            <h3 class="text-lg font-bold text-neutral-900 dark:text-white">Formulasi Kustom Teruji</h3>
            <p class="text-sm text-neutral-500 dark:text-zinc-400 leading-relaxed">
                Formula dapat disesuaikan dengan spesifikasi warna, aroma, konsentrasi, dan target harga yang Anda inginkan dengan uji laboratorium bersertifikat.
            </p>
        </div>

        <div class="bg-white dark:bg-[#1A1A1A] dark:text-white dark:border-zinc-800 rounded-2xl border border-neutral-200 p-8 space-y-4 hover:border-[#C8102E] transition">
            <div class="w-12 h-12 rounded-xl bg-red-50 dark:bg-red-950/60 text-[#C8102E] flex items-center justify-center text-2xl font-bold">
                <i class="fa-solid fa-box-open"></i>
            </div>
            <h3 class="text-lg font-bold text-neutral-900 dark:text-white">Fleksibilitas MOQ Rendah</h3>
            <p class="text-sm text-neutral-500 dark:text-zinc-400 leading-relaxed">
                Kami mendukung perkembangan brand lokal dan UMKM otomotif dengan kuantitas pemesanan minimum (MOQ) yang fleksibel dan bersahabat.
            </p>
        </div>

        <div class="bg-white dark:bg-[#1A1A1A] dark:text-white dark:border-zinc-800 rounded-2xl border border-neutral-200 p-8 space-y-4 hover:border-[#C8102E] transition">
            <div class="w-12 h-12 rounded-xl bg-red-50 dark:bg-red-950/60 text-[#C8102E] flex items-center justify-center text-2xl font-bold">
                <i class="fa-solid fa-certificate"></i>
            </div>
            <h3 class="text-lg font-bold text-neutral-900 dark:text-white">Bantuan Izin & Kemasan</h3>
            <p class="text-sm text-neutral-500 dark:text-zinc-400 leading-relaxed">
                Bantuan penyediaan botol khusus, cetak label tahan air kimia, hingga panduan regulasi MSDS (Material Safety Data Sheet) resmi.
            </p>
        </div>
    </div>

    <!-- 4 Langkah Alur Kerjasama -->
    <div class="bg-white dark:bg-[#1A1A1A] dark:text-white dark:border-zinc-800 rounded-2xl border border-neutral-200 p-8 sm:p-12 space-y-8">
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <span class="text-xs font-bold text-[#C8102E] uppercase tracking-wider">Prosedur Mudah & Transparan</span>
            <h2 class="text-2xl sm:text-3xl font-black text-[#111111] dark:text-white font-heading">Alur Kerjasama Maklon</h2>
            <p class="text-sm text-neutral-500 dark:text-zinc-400">Dari konsep hingga produk jadi siap edar di pasaran</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="p-6 rounded-xl bg-neutral-50 dark:bg-zinc-900/60 border border-neutral-200 dark:border-zinc-800 text-center space-y-3">
                <div class="w-10 h-10 rounded-full bg-[#111111] dark:bg-zinc-800 text-white font-bold flex items-center justify-center mx-auto text-sm">1</div>
                <h4 class="font-bold text-sm text-neutral-900 dark:text-white">Konsultasi Kebutuhan</h4>
                <p class="text-xs text-neutral-500 dark:text-zinc-400 leading-relaxed">Diskusi jenis chemical, volume, dan target segmen pasar merek Anda.</p>
            </div>
            <div class="p-6 rounded-xl bg-neutral-50 dark:bg-zinc-900/60 border border-neutral-200 dark:border-zinc-800 text-center space-y-3">
                <div class="w-10 h-10 rounded-full bg-[#C8102E] text-white font-bold flex items-center justify-center mx-auto text-sm">2</div>
                <h4 class="font-bold text-sm text-neutral-900 dark:text-white">Pembuatan Sampel Lab</h4>
                <p class="text-xs text-neutral-500 dark:text-zinc-400 leading-relaxed">Penyusunan prototipe sampel untuk uji efektivitas dan persetujuan kualitas.</p>
            </div>
            <div class="p-6 rounded-xl bg-neutral-50 dark:bg-zinc-900/60 border border-neutral-200 dark:border-zinc-800 text-center space-y-3">
                <div class="w-10 h-10 rounded-full bg-[#111111] dark:bg-zinc-800 text-white font-bold flex items-center justify-center mx-auto text-sm">3</div>
                <h4 class="font-bold text-sm text-neutral-900 dark:text-white">Desain & Kemasan</h4>
                <p class="text-xs text-neutral-500 dark:text-zinc-400 leading-relaxed">Pemilihan bentuk botol, tutup pengaman, dan pencetakan stiker label brand Anda.</p>
            </div>
            <div class="p-6 rounded-xl bg-neutral-50 dark:bg-zinc-900/60 border border-neutral-200 dark:border-zinc-800 text-center space-y-3">
                <div class="w-10 h-10 rounded-full bg-[#C8102E] text-white font-bold flex items-center justify-center mx-auto text-sm">4</div>
                <h4 class="font-bold text-sm text-neutral-900 dark:text-white">Produksi & Pengiriman</h4>
                <p class="text-xs text-neutral-500 dark:text-zinc-400 leading-relaxed">Pabrikasi massal dengan quality control ketat dan pengiriman ke gudang Anda.</p>
            </div>
        </div>
    </div>

    <!-- Form Konsultasi B2B -->
    <div id="form-b2b" class="bg-white dark:bg-[#1A1A1A] dark:text-white dark:border-zinc-800 rounded-2xl border border-neutral-200 p-8 sm:p-12 shadow-sm scroll-mt-24">
        <div class="max-w-2xl mx-auto space-y-6">
            <div class="text-center space-y-2">
                <h3 class="text-2xl font-black text-[#111111] dark:text-white font-heading">Formulir Konsultasi Maklon B2B</h3>
                <p class="text-xs sm:text-sm text-neutral-500 dark:text-zinc-400">Isi data di bawah ini, tim account executive kami akan menghubungi Anda dalam waktu 1x24 jam kerja.</p>
            </div>

            <!-- Flash Alerts -->
            @if (session('success'))
                <div class="p-4 rounded-2xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-300 dark:border-emerald-700/60 text-emerald-800 dark:text-emerald-300 text-xs font-semibold flex items-center gap-3 shadow-sm">
                    <i class="fa-solid fa-circle-check text-emerald-600 dark:text-emerald-400 text-base shrink-0"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="p-4 rounded-2xl bg-red-50 dark:bg-red-950/40 border border-red-300 dark:border-red-700/60 text-red-800 dark:text-red-300 text-xs font-semibold flex items-center gap-3 shadow-sm">
                    <i class="fa-solid fa-triangle-exclamation text-[#C8102E] text-base shrink-0"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 rounded-2xl bg-red-50 dark:bg-red-950/40 border border-red-300 dark:border-red-700/60 text-red-800 dark:text-red-300 text-xs font-semibold space-y-1 shadow-sm">
                    @foreach ($errors->all() as $err)
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-circle-exclamation text-[#C8102E] text-xs shrink-0"></i>
                            <span>{{ $err }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Proteksi Status Autentikasi Pelanggan -->
            @if (!$customer)
                <div class="p-5 rounded-2xl bg-amber-50 dark:bg-amber-950/40 border-2 border-amber-300 dark:border-amber-700/60 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="flex items-center gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-amber-100 dark:bg-amber-900/60 text-amber-700 dark:text-amber-300 flex items-center justify-center text-lg shrink-0">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-amber-900 dark:text-amber-200">Perhatian: Login Akun Diperlukan</h4>
                            <p class="text-xs text-amber-800 dark:text-amber-300 mt-0.5">Silakan login ke akun Anda terlebih dahulu sebelum mengirim form B2B / OEM agar pengajuan tercatat atas nama akun Anda.</p>
                        </div>
                    </div>
                    <a href="{{ route('auth.login') }}" class="px-5 py-2.5 rounded-xl bg-[#C8102E] hover:bg-[#9B0B22] text-white font-bold text-xs shrink-0 transition shadow-sm flex items-center gap-2">
                        <i class="fa-solid fa-arrow-right-to-bracket"></i>
                        <span>Masuk Sekarang</span>
                    </a>
                </div>
            @else
                <div class="p-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-300 dark:border-emerald-700/60 flex items-center gap-3 text-xs text-emerald-800 dark:text-emerald-300">
                    <i class="fa-solid fa-circle-check text-emerald-600 dark:text-emerald-400 text-base shrink-0"></i>
                    <div>
                        Terautentikasi sebagai <strong>{{ $customer->nama }}</strong> ({{ $customer->email }}). Pengajuan konsultasi ini akan otomatis terhubung ke riwayat akun Anda.
                    </div>
                </div>
            @endif

            <form action="{{ route('b2b.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-neutral-700 dark:text-zinc-300">Nama Perusahaan / Brand <span class="text-[#C8102E]">*</span></label>
                        <input type="text"
                               name="nama_perusahaan"
                               value="{{ old('nama_perusahaan') }}"
                               placeholder="PT. / CV. / Toko Anda"
                               {{ !$customer ? 'disabled' : 'required' }}
                               class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white text-sm outline-none focus:border-[#C8102E] {{ !$customer ? 'opacity-60 cursor-not-allowed bg-neutral-100' : '' }}">
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-neutral-700 dark:text-zinc-300">Nama Penanggung Jawab (PIC) <span class="text-[#C8102E]">*</span></label>
                        <input type="text"
                               name="nama_pic"
                               value="{{ old('nama_pic', $customer->nama ?? '') }}"
                               placeholder="Nama Lengkap Anda"
                               {{ !$customer ? 'disabled' : 'required' }}
                               class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white text-sm outline-none focus:border-[#C8102E] {{ !$customer ? 'opacity-60 cursor-not-allowed bg-neutral-100' : '' }}">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-neutral-700 dark:text-zinc-300">Nomor WhatsApp Aktif <span class="text-[#C8102E]">*</span></label>
                        <input type="tel"
                               name="no_wa"
                               value="{{ old('no_wa', $customer->no_telp ?? '') }}"
                               placeholder="0812-xxxx-xxxx"
                               {{ !$customer ? 'disabled' : 'required' }}
                               class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white text-sm outline-none focus:border-[#C8102E] {{ !$customer ? 'opacity-60 cursor-not-allowed bg-neutral-100' : '' }}">
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-neutral-700 dark:text-zinc-300">Kategori Produk yang Diinginkan <span class="text-[#C8102E]">*</span></label>
                        <select name="kategori_produk"
                                {{ !$customer ? 'disabled' : 'required' }}
                                class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 dark:border-zinc-700 bg-white dark:bg-zinc-900 dark:text-white text-sm outline-none focus:border-[#C8102E] {{ !$customer ? 'opacity-60 cursor-not-allowed bg-neutral-100' : '' }}">
                            <option value="">Pilih Kategori Produk...</option>
                            <option value="Radiator Coolant (Merah / Hijau / Biru)" {{ old('kategori_produk') == 'Radiator Coolant (Merah / Hijau / Biru)' ? 'selected' : '' }}>Radiator Coolant (Merah / Hijau / Biru)</option>
                            <option value="Engine Cleaner & Degreaser" {{ old('kategori_produk') == 'Engine Cleaner & Degreaser' ? 'selected' : '' }}>Engine Cleaner & Degreaser</option>
                            <option value="Car Wash & Wax Shampoo" {{ old('kategori_produk') == 'Car Wash & Wax Shampoo' ? 'selected' : '' }}>Car Wash & Wax Shampoo</option>
                            <option value="Nano Ceramic Coating / Paint Protection" {{ old('kategori_produk') == 'Nano Ceramic Coating / Paint Protection' ? 'selected' : '' }}>Nano Ceramic Coating / Paint Protection</option>
                            <option value="Lainnya / Formula Spesifik" {{ old('kategori_produk') == 'Lainnya / Formula Spesifik' ? 'selected' : '' }}>Lainnya / Formula Spesifik</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="text-xs font-bold text-neutral-700 dark:text-zinc-300">Estimasi Kebutuhan / Volume Order</label>
                    <input type="text"
                           name="estimasi_volume"
                           value="{{ old('estimasi_volume') }}"
                           placeholder="Contoh: 1.000 botol / bulan atau 10 Drum 200L"
                           {{ !$customer ? 'disabled' : '' }}
                           class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white text-sm outline-none focus:border-[#C8102E] {{ !$customer ? 'opacity-60 cursor-not-allowed bg-neutral-100' : '' }}">
                </div>

                <div class="space-y-1">
                    <label class="text-xs font-bold text-neutral-700 dark:text-zinc-300">Catatan Khusus atau Spesifikasi</label>
                    <textarea name="catatan"
                              rows="3"
                              placeholder="Jelaskan kebutuhan formula khusus atau kriteria yang Anda cari..."
                              {{ !$customer ? 'disabled' : '' }}
                              class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white text-sm outline-none focus:border-[#C8102E] {{ !$customer ? 'opacity-60 cursor-not-allowed bg-neutral-100' : '' }}">{{ old('catatan') }}</textarea>
                </div>

                <div class="pt-2">
                    @if (!$customer)
                        <button type="button"
                                disabled
                                class="w-full py-3.5 rounded-xl bg-neutral-300 dark:bg-zinc-800 text-neutral-500 dark:text-zinc-500 font-bold text-sm cursor-not-allowed flex items-center justify-center gap-2">
                            <i class="fa-solid fa-lock"></i>
                            <span>Login Diperlukan untuk Mengirim Formulir B2B</span>
                        </button>
                    @else
                        <button type="submit"
                                class="w-full py-3.5 rounded-xl bg-[#C8102E] hover:bg-[#9B0B22] text-white font-bold text-sm transition shadow-lg shadow-red-900/30 flex items-center justify-center gap-2 cursor-pointer active:scale-98">
                            <i class="fa-solid fa-paper-plane"></i>
                            <span>Kirim Permintaan Konsultasi</span>
                        </button>
                    @endif
                </div>
            </form>

            <!-- Info Kontak Langsung & Alamat Resmi Perusahaan -->
            <div class="mt-6 pt-6 border-t border-neutral-200 dark:border-zinc-800 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-xs">
                <div class="space-y-1 text-neutral-600 dark:text-zinc-400">
                    <div class="font-bold text-neutral-900 dark:text-white flex items-center gap-1.5">
                        <i class="fa-solid fa-building text-[#C8102E]"></i>
                        <span>Kantor &amp; Kontak Resmi B2B / OEM</span>
                    </div>
                    <p>PT. Gaspro Indonesia Sejahtera, Ruko CC, PGA 2 No.27 Blok A1, RT.003/RW.014, Karang Mulya, Kec. Karang Tengah, Kota Tangerang, Banten 15157</p>
                    <p>Telepon / WhatsApp: <strong class="text-neutral-900 dark:text-white">087713624328</strong></p>
                </div>
                <a href="https://wa.me/6287713624328" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition shadow-sm shrink-0">
                    <i class="fa-brands fa-whatsapp text-base"></i>
                    <span>Chat WhatsApp B2B (087713624328)</span>
                </a>
            </div>
        </div>
    </div>

</div>
@endsection
