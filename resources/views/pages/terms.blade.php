@extends('layouts.app')

@section('title', 'Syarat & Ketentuan Resmi - PT. Gaspro Indonesia Sejahtera')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-8">

    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-neutral-400">
        <a href="{{ route('home') }}" class="hover:text-[#C8102E] transition">Beranda</a>
        <i class="fa-solid fa-chevron-right text-[10px]"></i>
        <span class="text-neutral-800 dark:text-zinc-300 font-semibold">Syarat & Ketentuan</span>
    </nav>

    <!-- Header Dokumen -->
    <div class="border-b border-gray-200 dark:border-zinc-800 pb-6 space-y-3">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-red-100 dark:bg-red-950/60 text-[#C8102E] text-xs font-bold">
            <i class="fa-solid fa-shield-halved"></i>
            <span>Dokumen Hukum Resmi PT. Gaspro Indonesia Sejahtera</span>
        </div>
        <h1 class="text-2xl sm:text-4xl font-black text-gray-900 dark:text-white font-heading">
            Syarat & Ketentuan Layanan
        </h1>
        <p class="text-xs sm:text-sm text-gray-500 dark:text-zinc-400">
            Terakhir diperbarui: 20 November 2026 • Berlaku efektif bagi seluruh pengguna dan pelanggan Gaspro Automotive Care.
        </p>
    </div>

    <!-- Isi Dokumen -->
    <div class="bg-white dark:bg-[#1A1A1A] rounded-2xl border border-gray-200 dark:border-zinc-800 p-6 sm:p-10 shadow-sm space-y-8 text-sm text-gray-700 dark:text-zinc-300 leading-relaxed">
        
        <!-- Bab 1 -->
        <section class="space-y-3">
            <h2 class="text-base sm:text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                <span class="w-7 h-7 rounded-lg bg-[#C8102E] text-white flex items-center justify-center text-xs font-black">1</span>
                <span>Pendaftaran Akun & Keamanan Data Pengguna</span>
            </h2>
            <div class="pl-9 space-y-2 text-xs sm:text-sm">
                <p>1.1. Pelanggan wajib memberikan data identitas yang akurat, meliputi Nama Lengkap, Alamat Email aktif, Nomor Telepon/WhatsApp yang dapat dihubungi, serta <strong>Alamat Lengkap Rumah/Pengiriman yang valid</strong>.</p>
                <p>1.2. Pelanggan bertanggung jawab penuh atas kerahasiaan kata sandi (password) akun masing-masing. PT. Gaspro Indonesia Sejahtera tidak akan pernah meminta kata sandi Anda melalui media apa pun.</p>
                <p>1.3. Setiap akun bersifat personal dan tidak dapat dialihkan atau dipindahtangankan kepada pihak lain tanpa persetujuan tertulis dari pihak Gaspro.</p>
            </div>
        </section>

        <!-- Bab 2 -->
        <section class="space-y-3">
            <h2 class="text-base sm:text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                <span class="w-7 h-7 rounded-lg bg-[#C8102E] text-white flex items-center justify-center text-xs font-black">2</span>
                <span>Pemesanan & Verifikasi Pembayaran Manual QRIS</span>
            </h2>
            <div class="pl-9 space-y-2 text-xs sm:text-sm">
                <p>2.1. Seluruh transaksi pesanan ritel di platform Gaspro Ecommerce diproses menggunakan metode pembayaran <strong>QRIS Manual</strong> resmi.</p>
                <p>2.2. Setelah memindai kode QRIS dan menyelesaikan transfer, pelanggan wajib mengunggah file bukti transfer/struk pembayaran yang sah dan jelas (format JPG, PNG, atau WEBP) melalui formulir checkout.</p>
                <p>2.3. Tim verifikator admin Gaspro akan melakukan pencocokan mutasi rekening dalam rentang waktu maksimal 1x24 jam kerja. Pesanan akan segera dialihkan ke status <em>"Diproses"</em> setelah pembayaran dinyatakan valid.</p>
                <p>2.4. Bukti transfer yang buram, tidak terbaca, palsu, atau tidak sesuai dengan nominal total pesanan berhak ditolak oleh admin dan pesanan dapat dibatalkan secara sepihak.</p>
            </div>
        </section>

        <!-- Bab 3 -->
        <section class="space-y-3">
            <h2 class="text-base sm:text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                <span class="w-7 h-7 rounded-lg bg-[#C8102E] text-white flex items-center justify-center text-xs font-black">3</span>
                <span>Pengiriman & Ekspedisi Cairan Kimia</span>
            </h2>
            <div class="pl-9 space-y-2 text-xs sm:text-sm">
                <p>3.1. Pengiriman produk cairan (coolant, brake fluid, engine flush, degreaser) mematuhi standar pengemasan cairan kimia industri (kemasan botol segel berlapis bubble wrap tebal dan kardus pelindung khusus).</p>
                <p>3.2. Waktu pengiriman bergantung pada pihak ekspedisi mitra (JNE, J&T, SiCepat, atau kargo khusus untuk drum B2B). Nomor resi resmi akan diperbarui pada halaman Profil Pelanggan.</p>
                <p>3.3. Pelanggan wajib mencantumkan detail alamat rumah, nomor rumah, RT/RW, kelurahan, dan kode pos yang lengkap untuk mencegah kegagalan antar kurir.</p>
            </div>
        </section>

        <!-- Bab 4 -->
        <section class="space-y-3">
            <h2 class="text-base sm:text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                <span class="w-7 h-7 rounded-lg bg-[#C8102E] text-white flex items-center justify-center text-xs font-black">4</span>
                <span>Standar Keamanan Penggunaan Cairan Otomotif</span>
            </h2>
            <div class="pl-9 space-y-2 text-xs sm:text-sm">
                <p>4.1. Produk Gaspro diformulasikan untuk perawatan otomotif profesional. Pelanggan wajib membaca petunjuk penggunaan pada label botol dan tab <em>Panduan Pemakaian</em> di website sebelum aplikasi.</p>
                <p>4.2. <strong>Peringatan Keselamatan:</strong> Jangan membuka tutup radiator atau sistem pendingin saat mesin dalam kondisi panas untuk menghindari semburan uap air bertekanan tinggi.</p>
                <p>4.3. Jauhkan seluruh cairan kimia dari jangkauan anak-anak dan hewan peliharaan. Jika cairan terkena mata atau tertelan, segera bilas dengan air mengalir dan cari bantuan medis.</p>
            </div>
        </section>

        <!-- Bab 5 -->
        <section class="space-y-3">
            <h2 class="text-base sm:text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                <span class="w-7 h-7 rounded-lg bg-[#C8102E] text-white flex items-center justify-center text-xs font-black">5</span>
                <span>Kebijakan Garansi, Retur & Pengembalian Dana</span>
            </h2>
            <div class="pl-9 space-y-2 text-xs sm:text-sm">
                <p>5.1. Kami memberikan garansi penggantian barang baru apabila produk diterima dalam kondisi bocor, pecah, atau rusak akibat kelalaian pengemasan/ekspedisi.</p>
                <p>5.2. Klaim retur wajib menyertakan <strong>video unboxing utuh tanpa jeda</strong> dari awal pembukaan paket maksimal 2x24 jam sejak barang diterima sesuai data tracking ekspedisi.</p>
                <p>5.3. Pengembalian dana (refund) diproses melalui transfer bank resmi dalam waktu 3-5 hari kerja setelah barang retur diterima dan diverifikasi oleh tim gudang kami.</p>
            </div>
        </section>

        <!-- Bab 6 -->
        <section class="space-y-3">
            <h2 class="text-base sm:text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                <span class="w-7 h-7 rounded-lg bg-[#C8102E] text-white flex items-center justify-center text-xs font-black">6</span>
                <span>Privasi & Perlindungan Data Pribadi</span>
            </h2>
            <div class="pl-9 space-y-2 text-xs sm:text-sm">
                <p>6.1. PT. Gaspro Indonesia Sejahtera berkomitmen melindungi data pribadi pelanggan sesuai peraturan perundang-undangan perlindungan data pribadi (UU PDP) yang berlaku di Republik Indonesia.</p>
                <p>6.2. Data Anda hanya digunakan untuk keperluan pemrosesan transaksi, pengiriman paket, pembaruan status pesanan via WhatsApp, serta peningkatan mutu layanan.</p>
            </div>
        </section>

        <!-- Penutup Kontak -->
        <div class="pt-6 border-t border-gray-100 dark:border-zinc-800 text-xs sm:text-sm text-gray-500 dark:text-zinc-400 space-y-2">
            <p>Apabila Anda memiliki pertanyaan, keberatan, atau klarifikasi seputar Syarat &amp; Ketentuan ini, silakan hubungi tim layanan pelanggan kami melalui Telepon / WhatsApp resmi di <a href="https://wa.me/6287713624328" target="_blank" rel="noopener noreferrer" class="font-bold text-[#C8102E] hover:underline">087713624328</a> atau email ke <strong>halo@gaspro.co.id</strong>.</p>
            <p class="text-xs text-gray-500 dark:text-zinc-400">
                <strong>Alamat Perusahaan:</strong> PT. Gaspro Indonesia Sejahtera, Ruko CC, PGA 2 No.27 Blok A1, RT.003/RW.014, Karang Mulya, Kec. Karang Tengah, Kota Tangerang, Banten 15157
            </p>
        </div>
    </div>

    <!-- Tombol Kembali -->
    <div class="text-center pt-2">
        <a href="{{ url()->previous() ?? route('home') }}" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-gray-900 dark:bg-zinc-800 hover:bg-[#C8102E] text-white text-xs font-bold transition">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Halaman Sebelumnya</span>
        </a>
    </div>

</div>
@endsection
