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
    <div id="form-b2b" class="bg-white dark:bg-[#1A1A1A] dark:text-white dark:border-zinc-800 rounded-2xl border border-neutral-200 p-8 sm:p-12 shadow-sm">
        <div class="max-w-2xl mx-auto space-y-6">
            <div class="text-center space-y-2">
                <h3 class="text-2xl font-black text-[#111111] dark:text-white font-heading">Formulir Konsultasi Maklon B2B</h3>
                <p class="text-xs sm:text-sm text-neutral-500 dark:text-zinc-400">Isi data di bawah ini, tim account executive kami akan menghubungi Anda dalam waktu 1x24 jam kerja.</p>
            </div>

            <form action="{{ route('home') }}" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-neutral-700 dark:text-zinc-300">Nama Perusahaan / Brand</label>
                        <input type="text" placeholder="PT. / CV. / Toko Anda" class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white text-sm outline-none focus:border-[#C8102E]">
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-neutral-700 dark:text-zinc-300">Nama Penanggung Jawab (PIC)</label>
                        <input type="text" placeholder="Nama Lengkap Anda" class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white text-sm outline-none focus:border-[#C8102E]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-neutral-700 dark:text-zinc-300">Nomor WhatsApp Aktif</label>
                        <input type="tel" placeholder="0812-xxxx-xxxx" class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white text-sm outline-none focus:border-[#C8102E]">
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-neutral-700 dark:text-zinc-300">Kategori Produk yang Diinginkan</label>
                        <select class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 dark:border-zinc-700 bg-white dark:bg-zinc-900 dark:text-white text-sm outline-none focus:border-[#C8102E]">
                            <option>Radiator Coolant (Merah / Hijau / Biru)</option>
                            <option>Engine Cleaner & Degreaser</option>
                            <option>Car Wash & Wax Shampoo</option>
                            <option>Nano Ceramic Coating / Paint Protection</option>
                            <option>Lainnya / Formula Spesifik</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="text-xs font-bold text-neutral-700 dark:text-zinc-300">Estimasi Kebutuhan / Volume Order</label>
                    <input type="text" placeholder="Contoh: 1.000 botol / bulan atau 10 Drum 200L" class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white text-sm outline-none focus:border-[#C8102E]">
                </div>

                <div class="space-y-1">
                    <label class="text-xs font-bold text-neutral-700 dark:text-zinc-300">Catatan Khusus atau Spesifikasi</label>
                    <textarea rows="3" placeholder="Jelaskan kebutuhan formula khusus atau kriteria yang Anda cari..." class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white text-sm outline-none focus:border-[#C8102E]"></textarea>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-3.5 rounded-xl bg-[#C8102E] hover:bg-[#9B0B22] text-white font-bold text-sm transition shadow-lg shadow-red-900/30 flex items-center justify-center gap-2">
                        <i class="fa-solid fa-paper-plane"></i>
                        <span>Kirim Permintaan Konsultasi</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
