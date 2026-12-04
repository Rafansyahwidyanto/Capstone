@extends('layouts.app')

@section('title', 'Product Knowledge - Panduan Lengkap Produk GaSPro')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-14">

    {{-- ── Header ── --}}
    <div class="text-center space-y-4">
        <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-900/50 text-xs font-bold text-[#C8102E] uppercase tracking-widest">
            <i class="fa-solid fa-book-open"></i> Product Knowledge
        </span>
        <h1 class="text-3xl sm:text-4xl font-black text-gray-900 dark:text-white font-heading tracking-tight">
            Panduan Lengkap Produk <span class="text-[#C8102E]">GaSPro</span>
        </h1>
        <p class="text-gray-500 dark:text-gray-400 max-w-2xl mx-auto text-sm sm:text-base leading-relaxed">
            Panduan aplikasi, keselamatan kerja, penyimpanan, dan tabel kompatibilitas kendaraan untuk seluruh lini produk chemical otomotif PT. Gaspro Indonesia Sejahtera.
        </p>
    </div>

    {{-- ── Tab Navigation ── --}}
    <div class="flex flex-wrap gap-2 justify-center border-b border-gray-200 dark:border-zinc-800 pb-4">
        @foreach([
            ['id' => 'bahan-bakar',  'icon' => 'fa-gas-pump',       'label' => 'Bahan Bakar & Injektor'],
            ['id' => 'pengereman',   'icon' => 'fa-circle-stop',    'label' => 'Sistem Pengereman'],
            ['id' => 'radiator',     'icon' => 'fa-temperature-high','label' => 'Pendingin & Radiator'],
            ['id' => 'bodi-kabin',   'icon' => 'fa-pump-soap',      'label' => 'Bodi & Kabin'],
            ['id' => 'keselamatan',  'icon' => 'fa-shield-halved',  'label' => 'Keselamatan & Penyimpanan'],
            ['id' => 'kompatibilitas','icon' => 'fa-car',           'label' => 'Tabel Kendaraan'],
        ] as $tab)
        <button type="button"
            onclick="switchPKTab('{{ $tab['id'] }}', this)"
            class="pk-tab-btn flex items-center gap-2 px-4 py-2 rounded-full text-xs font-semibold transition border {{ $loop->first ? 'bg-[#C8102E] text-white border-[#C8102E]' : 'bg-white dark:bg-zinc-900 text-gray-600 dark:text-gray-400 border-gray-200 dark:border-zinc-700 hover:border-[#C8102E] hover:text-[#C8102E]' }}">
            <i class="fa-solid {{ $tab['icon'] }}"></i>
            {{ $tab['label'] }}
        </button>
        @endforeach
    </div>

    {{-- ══════════════════════════════════════════════════════════════════════════
         TAB 1: BAHAN BAKAR & INJEKTOR
    ══════════════════════════════════════════════════════════════════════════ --}}
    <section id="pk-bahan-bakar" class="pk-tab-section space-y-8">
        <div class="bg-white dark:bg-[#141414] rounded-2xl border border-gray-200 dark:border-zinc-800 p-6 sm:p-8 shadow-sm">
            <div class="flex items-start gap-4 mb-6">
                <div class="w-12 h-12 rounded-xl bg-orange-50 dark:bg-orange-950/40 text-orange-500 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-gas-pump"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white">Sistem Bahan Bakar &amp; Injektor</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Panduan pembersihan karburator, injektor, dan sistem bahan bakar kendaraan.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Carburator Cleaner --}}
                <div class="bg-gray-50 dark:bg-zinc-900 rounded-xl border border-gray-200 dark:border-zinc-800 p-5 space-y-3">
                    <h3 class="font-bold text-gray-900 dark:text-white flex items-center gap-2 text-sm">
                        <span class="w-6 h-6 rounded-full bg-[#C8102E] text-white text-[10px] font-black flex items-center justify-center">1</span>
                        GaSPro Carburator Cleaner
                    </h3>
                    <div class="space-y-2 text-xs text-gray-600 dark:text-gray-400">
                        <div class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i><span>Semprotkan ke karburator / throttle body saat mesin <strong class="text-gray-800 dark:text-gray-200">mati atau idle</strong></span></div>
                        <div class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i><span>Biarkan formula meresap selama <strong class="text-gray-800 dark:text-gray-200">30–60 detik</strong>, lalu nyalakan mesin</span></div>
                        <div class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i><span>Ulangi bila ada karbon tebal yang membandel</span></div>
                        <div class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i><span>Aman untuk sensor O2, MAF, dan catalytic converter</span></div>
                    </div>
                    <div class="pt-2 border-t border-gray-200 dark:border-zinc-700">
                        <span class="text-[11px] font-bold text-[#C8102E]">Frekuensi:</span>
                        <span class="text-[11px] text-gray-500 dark:text-gray-400"> Setiap 10.000 km atau saat mesin terasa kasar</span>
                    </div>
                </div>

                {{-- Injector Cleaner --}}
                <div class="bg-gray-50 dark:bg-zinc-900 rounded-xl border border-gray-200 dark:border-zinc-800 p-5 space-y-3">
                    <h3 class="font-bold text-gray-900 dark:text-white flex items-center gap-2 text-sm">
                        <span class="w-6 h-6 rounded-full bg-[#C8102E] text-white text-[10px] font-black flex items-center justify-center">2</span>
                        GaSPro Injector Cleaner
                    </h3>
                    <div class="space-y-2 text-xs text-gray-600 dark:text-gray-400">
                        <div class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i><span>Tuangkan ke dalam <strong class="text-gray-800 dark:text-gray-200">tangki bahan bakar</strong> saat hampir kosong</span></div>
                        <div class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i><span>Dosis: <strong class="text-gray-800 dark:text-gray-200">1 botol (500 ml)</strong> untuk kapasitas tangki 40–60 liter</span></div>
                        <div class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i><span>Isi BBM penuh setelah menuang produk</span></div>
                        <div class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i><span>Berkendara normal selama minimal 50 km agar formula bekerja</span></div>
                    </div>
                    <div class="pt-2 border-t border-gray-200 dark:border-zinc-700">
                        <span class="text-[11px] font-bold text-[#C8102E]">Frekuensi:</span>
                        <span class="text-[11px] text-gray-500 dark:text-gray-400"> Setiap 5.000–10.000 km atau 3 bulan sekali</span>
                    </div>
                </div>

                {{-- Carbon Cleaner --}}
                <div class="bg-gray-50 dark:bg-zinc-900 rounded-xl border border-gray-200 dark:border-zinc-800 p-5 space-y-3">
                    <h3 class="font-bold text-gray-900 dark:text-white flex items-center gap-2 text-sm">
                        <span class="w-6 h-6 rounded-full bg-[#C8102E] text-white text-[10px] font-black flex items-center justify-center">3</span>
                        GaSPro Carbon Cleaner
                    </h3>
                    <div class="space-y-2 text-xs text-gray-600 dark:text-gray-400">
                        <div class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i><span>Semprotkan ke intake manifold atau port injektor saat mesin berputar idle</span></div>
                        <div class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i><span>Mesin akan bergetar sesaat — ini normal saat karbon terbakar bersih</span></div>
                        <div class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i><span>Jalankan kendaraan 15–20 menit setelah proses</span></div>
                    </div>
                    <div class="pt-2 border-t border-gray-200 dark:border-zinc-700">
                        <span class="text-[11px] font-bold text-[#C8102E]">Frekuensi:</span>
                        <span class="text-[11px] text-gray-500 dark:text-gray-400"> Setiap 20.000 km atau saat akselerasi lemah</span>
                    </div>
                </div>

                {{-- Octane Booster --}}
                <div class="bg-gray-50 dark:bg-zinc-900 rounded-xl border border-gray-200 dark:border-zinc-800 p-5 space-y-3">
                    <h3 class="font-bold text-gray-900 dark:text-white flex items-center gap-2 text-sm">
                        <span class="w-6 h-6 rounded-full bg-[#C8102E] text-white text-[10px] font-black flex items-center justify-center">4</span>
                        GaSPro Octane Booster
                    </h3>
                    <div class="space-y-2 text-xs text-gray-600 dark:text-gray-400">
                        <div class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i><span>Campurkan ke BBM saat mengisi tangki — 1 botol per 40 liter BBM</span></div>
                        <div class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i><span>Meningkatkan nilai oktan BBM dan mencegah knocking/ngelitik</span></div>
                        <div class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i><span><strong class="text-amber-600 dark:text-amber-400">Hanya untuk mesin bensin</strong> — jangan digunakan pada mesin diesel</span></div>
                    </div>
                    <div class="pt-2 border-t border-gray-200 dark:border-zinc-700">
                        <span class="text-[11px] font-bold text-[#C8102E]">Frekuensi:</span>
                        <span class="text-[11px] text-gray-500 dark:text-gray-400"> Setiap isi bensin atau saat terasa ngelitik</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ══════════════════════════════════════════════════════════════════════════
         TAB 2: SISTEM PENGEREMAN
    ══════════════════════════════════════════════════════════════════════════ --}}
    <section id="pk-pengereman" class="pk-tab-section hidden space-y-8">
        <div class="bg-white dark:bg-[#141414] rounded-2xl border border-gray-200 dark:border-zinc-800 p-6 sm:p-8 shadow-sm">
            <div class="flex items-start gap-4 mb-6">
                <div class="w-12 h-12 rounded-xl bg-red-50 dark:bg-red-950/40 text-[#C8102E] flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-circle-stop"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white">Sistem Pengereman</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Panduan pembersihan rem, penggantian minyak rem, dan pelumasan kaliper.</p>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-gray-50 dark:bg-zinc-900 rounded-xl border border-gray-200 dark:border-zinc-800 p-5 space-y-3">
                    <h3 class="font-bold text-gray-900 dark:text-white text-sm flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-[#C8102E] text-white text-[10px] font-black flex items-center justify-center">1</span>
                        GaSPro Brake Part Cleaner
                    </h3>
                    <div class="space-y-2 text-xs text-gray-600 dark:text-gray-400">
                        <div class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i><span>Semprotkan ke cakram rem, kampas, dan kaliper dari jarak <strong class="text-gray-800 dark:text-gray-200">20–30 cm</strong></span></div>
                        <div class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i><span>Bersihkan minyak, lemak, dan debu metalik tanpa meninggalkan residu</span></div>
                        <div class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i><span>Gunakan di area berventilasi baik — hindari percikan ke cat bodi</span></div>
                        <div class="flex items-start gap-2"><i class="fa-solid fa-triangle-exclamation text-amber-500 mt-0.5"></i><span><strong class="text-amber-600 dark:text-amber-400">Jangan semprotkan ke ban</strong> — dapat mengurangi daya cengkram</span></div>
                    </div>
                </div>
                <div class="bg-gray-50 dark:bg-zinc-900 rounded-xl border border-gray-200 dark:border-zinc-800 p-5 space-y-3">
                    <h3 class="font-bold text-gray-900 dark:text-white text-sm flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-[#C8102E] text-white text-[10px] font-black flex items-center justify-center">2</span>
                        GaSPro Brake Fluid (Minyak Rem)
                    </h3>
                    <div class="space-y-2 text-xs text-gray-600 dark:text-gray-400">
                        <div class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i><span>Periksa level minyak rem di reservoir — isi hingga batas <strong class="text-gray-800 dark:text-gray-200">MAX</strong></span></div>
                        <div class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i><span>Gunakan spesifikasi <strong class="text-gray-800 dark:text-gray-200">DOT 3 / DOT 4</strong> sesuai manual kendaraan</span></div>
                        <div class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i><span>Jangan mencampur merek atau spesifikasi DOT yang berbeda</span></div>
                        <div class="flex items-start gap-2"><i class="fa-solid fa-triangle-exclamation text-amber-500 mt-0.5"></i><span><strong class="text-amber-600 dark:text-amber-400">Higroskopis</strong> — tutup segera setelah digunakan, ganti setiap 2 tahun</span></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ══════════════════════════════════════════════════════════════════════════
         TAB 3: PENDINGIN & RADIATOR
    ══════════════════════════════════════════════════════════════════════════ --}}
    <section id="pk-radiator" class="pk-tab-section hidden space-y-8">
        <div class="bg-white dark:bg-[#141414] rounded-2xl border border-gray-200 dark:border-zinc-800 p-6 sm:p-8 shadow-sm">
            <div class="flex items-start gap-4 mb-6">
                <div class="w-12 h-12 rounded-xl bg-blue-50 dark:bg-blue-950/40 text-blue-500 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-temperature-high"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white">Sistem Pendingin &amp; Radiator</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Panduan penggunaan coolant, flush radiator, dan pencegahan overheating.</p>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-gray-50 dark:bg-zinc-900 rounded-xl border border-gray-200 dark:border-zinc-800 p-5 space-y-3">
                    <h3 class="font-bold text-gray-900 dark:text-white text-sm flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-[#C8102E] text-white text-[10px] font-black flex items-center justify-center">1</span>
                        GaSPro Radiator Coolant (Ready-to-Use)
                    </h3>
                    <div class="space-y-2 text-xs text-gray-600 dark:text-gray-400">
                        <div class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i><span>Pastikan mesin <strong class="text-gray-800 dark:text-gray-200">dingin total</strong> sebelum membuka tutup radiator</span></div>
                        <div class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i><span>Tuangkan langsung ke radiator atau reservoir coolant — <strong class="text-gray-800 dark:text-gray-200">tidak perlu dicampur air</strong></span></div>
                        <div class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i><span>Isi hingga batas MAX pada reservoir; pasang tutup radiator dengan kencang</span></div>
                        <div class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i><span>Nyalakan mesin + AC selama 5 menit, periksa kembali level setelah thermostat membuka</span></div>
                        <div class="flex items-start gap-2"><i class="fa-solid fa-triangle-exclamation text-amber-500 mt-0.5"></i><span><strong class="text-amber-600 dark:text-amber-400">Jangan campur</strong> warna coolant berbeda (biru ≠ merah ≠ hijau)</span></div>
                    </div>
                    <div class="pt-2 border-t border-gray-200 dark:border-zinc-700">
                        <span class="text-[11px] font-bold text-[#C8102E]">Interval ganti:</span>
                        <span class="text-[11px] text-gray-500 dark:text-gray-400"> Setiap 40.000 km atau 2 tahun</span>
                    </div>
                </div>
                <div class="bg-gray-50 dark:bg-zinc-900 rounded-xl border border-gray-200 dark:border-zinc-800 p-5 space-y-3">
                    <h3 class="font-bold text-gray-900 dark:text-white text-sm flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-[#C8102E] text-white text-[10px] font-black flex items-center justify-center">2</span>
                        GaSPro Radiator Flush
                    </h3>
                    <div class="space-y-2 text-xs text-gray-600 dark:text-gray-400">
                        <div class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i><span>Kuras coolant lama, tuangkan Radiator Flush + air bersih ke radiator</span></div>
                        <div class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i><span>Nyalakan mesin selama <strong class="text-gray-800 dark:text-gray-200">10–15 menit</strong> pada putaran normal</span></div>
                        <div class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i><span>Kuras kembali, bilas dengan air bersih, kemudian isi Radiator Coolant baru</span></div>
                    </div>
                    <div class="pt-2 border-t border-gray-200 dark:border-zinc-700">
                        <span class="text-[11px] font-bold text-[#C8102E]">Kapan:</span>
                        <span class="text-[11px] text-gray-500 dark:text-gray-400"> Saat coolant berwarna coklat/keruh atau sebelum ganti coolant</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ══════════════════════════════════════════════════════════════════════════
         TAB 4: BODI & KABIN
    ══════════════════════════════════════════════════════════════════════════ --}}
    <section id="pk-bodi-kabin" class="pk-tab-section hidden space-y-8">
        <div class="bg-white dark:bg-[#141414] rounded-2xl border border-gray-200 dark:border-zinc-800 p-6 sm:p-8 shadow-sm">
            <div class="flex items-start gap-4 mb-6">
                <div class="w-12 h-12 rounded-xl bg-purple-50 dark:bg-purple-950/40 text-purple-500 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-pump-soap"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white">Perawatan Bodi &amp; Kabin</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Panduan penggunaan car shampoo, polish, wax, dan pengusir tikus.</p>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach([
                    ['num'=>'1','title'=>'GaSPro Car Shampoo','steps'=>['Basahi seluruh bodi kendaraan dengan air','Campurkan 30–50 ml ke seember air (8–10 liter) dan aduk','Cuci dari atas ke bawah menggunakan sponge atau microfiber','Bilas hingga bersih, keringkan dengan lap chamois'],'freq'=>'Seminggu sekali atau setelah terkena lumpur'],
                    ['num'=>'2','title'=>'GaSPro Car Polish / Wax','steps'=>['Pastikan cat bodi kering dan bebas debu','Oleskan tipis-tipis ke aplikator busa atau microfiber','Gosok dengan gerakan melingkar sampai merata','Diamkan 3–5 menit lalu lap dengan microfiber bersih hingga mengkilap'],'freq'=>'1–2 bulan sekali untuk perlindungan maksimal'],
                    ['num'=>'3','title'=>'GaSPro Anti Tikus / Rodent Repellent','steps'=>['Semprotkan ke area kabel, selang, dan ruang mesin','Fokus pada titik masuk tikus: celah firewall, lubang knalpot saat parkir lama','Semprotkan pula di bawah kendaraan dan kolong pintu','Ulangi setiap 2–4 minggu atau setelah hujan lebat'],'freq'=>'Rutin 2–4 minggu, terutama parkir di area lembab'],
                ] as $item)
                <div class="bg-gray-50 dark:bg-zinc-900 rounded-xl border border-gray-200 dark:border-zinc-800 p-5 space-y-3">
                    <h3 class="font-bold text-gray-900 dark:text-white text-sm flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-[#C8102E] text-white text-[10px] font-black flex items-center justify-center">{{ $item['num'] }}</span>
                        {{ $item['title'] }}
                    </h3>
                    <div class="space-y-2 text-xs text-gray-600 dark:text-gray-400">
                        @foreach($item['steps'] as $step)
                        <div class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i><span>{{ $step }}</span></div>
                        @endforeach
                    </div>
                    <div class="pt-2 border-t border-gray-200 dark:border-zinc-700">
                        <span class="text-[11px] font-bold text-[#C8102E]">Frekuensi:</span>
                        <span class="text-[11px] text-gray-500 dark:text-gray-400"> {{ $item['freq'] }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ══════════════════════════════════════════════════════════════════════════
         TAB 5: KESELAMATAN & PENYIMPANAN
    ══════════════════════════════════════════════════════════════════════════ --}}
    <section id="pk-keselamatan" class="pk-tab-section hidden space-y-8">
        <div class="bg-white dark:bg-[#141414] rounded-2xl border border-gray-200 dark:border-zinc-800 p-6 sm:p-8 shadow-sm">
            <div class="flex items-start gap-4 mb-8">
                <div class="w-12 h-12 rounded-xl bg-red-50 dark:bg-red-950/40 text-[#C8102E] flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white">Panduan Keselamatan &amp; Penyimpanan</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Prosedur keselamatan kerja dan aturan penyimpanan cairan kimia otomotif GaSPro.</p>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <h3 class="font-bold text-gray-800 dark:text-white text-sm border-b border-gray-200 dark:border-zinc-700 pb-2 flex items-center gap-2">
                        <i class="fa-solid fa-hard-hat text-amber-500"></i> APD &amp; Prosedur Kerja
                    </h3>
                    @foreach([
                        ['icon'=>'fa-gloves','color'=>'text-blue-500','text'=>'Gunakan sarung tangan nitril/karet tahan bahan kimia'],
                        ['icon'=>'fa-glasses','color'=>'text-blue-500','text'=>'Pakai kacamata pelindung saat menyemprot produk aerosol'],
                        ['icon'=>'fa-mask-face','color'=>'text-blue-500','text'=>'Gunakan masker N95 untuk pelarut berbasis solvent (Brake Cleaner, Carbon Cleaner)'],
                        ['icon'=>'fa-wind','color'=>'text-emerald-500','text'=>'Pastikan area kerja berventilasi baik — hindari ruang tertutup'],
                        ['icon'=>'fa-fire-flame-curved','color'=>'text-red-500','text'=>'Jauhkan dari api terbuka, percikan listrik, dan rokok'],
                        ['icon'=>'fa-ban','color'=>'text-red-500','text'=>'Jangan minum, makan, atau menyentuh wajah selama bekerja'],
                        ['icon'=>'fa-soap','color'=>'text-emerald-500','text'=>'Cuci tangan dengan sabun segera setelah selesai bekerja'],
                    ] as $rule)
                    <div class="flex items-start gap-3 text-xs text-gray-600 dark:text-gray-400">
                        <i class="fa-solid {{ $rule['icon'] }} {{ $rule['color'] }} mt-0.5 w-4 text-center shrink-0"></i>
                        <span>{{ $rule['text'] }}</span>
                    </div>
                    @endforeach
                </div>
                <div class="space-y-4">
                    <h3 class="font-bold text-gray-800 dark:text-white text-sm border-b border-gray-200 dark:border-zinc-700 pb-2 flex items-center gap-2">
                        <i class="fa-solid fa-box-archive text-amber-500"></i> Penyimpanan &amp; Tanggal Kedaluwarsa
                    </h3>
                    @foreach([
                        ['icon'=>'fa-thermometer-half','color'=>'text-blue-500','text'=>'Simpan di suhu 5–35°C, jauh dari sumber panas dan sinar matahari langsung'],
                        ['icon'=>'fa-droplet-slash','color'=>'text-blue-500','text'=>'Jaga dari kelembapan tinggi — simpan di ruang kering dan berventilasi'],
                        ['icon'=>'fa-lock','color'=>'text-red-500','text'=>'Simpan di tempat terkunci, jauh dari jangkauan anak-anak dan hewan peliharaan'],
                        ['icon'=>'fa-bottle-droplet','color'=>'text-emerald-500','text'=>'Tutup kemasan rapat setelah digunakan untuk menghindari penguapan'],
                        ['icon'=>'fa-calendar-xmark','color'=>'text-amber-500','text'=>'Periksa tanggal produksi dan masa pakai di label — umumnya 3–5 tahun'],
                        ['icon'=>'fa-recycle','color'=>'text-emerald-500','text'=>'Buang kemasan bekas di tempat sampah B3 atau fasilitas daur ulang resmi'],
                    ] as $rule)
                    <div class="flex items-start gap-3 text-xs text-gray-600 dark:text-gray-400">
                        <i class="fa-solid {{ $rule['icon'] }} {{ $rule['color'] }} mt-0.5 w-4 text-center shrink-0"></i>
                        <span>{{ $rule['text'] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Emergency Response --}}
            <div class="mt-8 p-5 rounded-xl bg-red-50 dark:bg-red-950/30 border border-red-200 dark:border-red-900/50">
                <h3 class="font-bold text-red-700 dark:text-red-400 text-sm flex items-center gap-2 mb-3">
                    <i class="fa-solid fa-triangle-exclamation"></i> Tindakan Darurat
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs text-red-700 dark:text-red-300">
                    <div><strong>Kontak kulit:</strong> Bilas dengan air mengalir minimal 15 menit. Lepas pakaian yang terkena.</div>
                    <div><strong>Kontak mata:</strong> Bilas dengan air bersih 15–20 menit, buka kelopak mata. Segera ke dokter.</div>
                    <div><strong>Tertelan:</strong> Jangan dimuntahkan. Minum air putih, segera ke IGD rumah sakit terdekat.</div>
                </div>
            </div>
        </div>
    </section>

    {{-- ══════════════════════════════════════════════════════════════════════════
         TAB 6: TABEL KOMPATIBILITAS KENDARAAN
    ══════════════════════════════════════════════════════════════════════════ --}}
    <section id="pk-kompatibilitas" class="pk-tab-section hidden space-y-8">
        <div class="bg-white dark:bg-[#141414] rounded-2xl border border-gray-200 dark:border-zinc-800 p-6 sm:p-8 shadow-sm">
            <div class="flex items-start gap-4 mb-6">
                <div class="w-12 h-12 rounded-xl bg-gray-100 dark:bg-zinc-800 text-gray-600 dark:text-gray-400 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-car"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white">Tabel Kecocokan Kendaraan</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Panduan produk yang kompatibel berdasarkan jenis kendaraan Anda.</p>
                </div>
            </div>

            <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-zinc-800">
                <table class="w-full text-xs text-left">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-zinc-900 border-b border-gray-200 dark:border-zinc-800">
                            <th class="py-3.5 px-4 font-bold text-gray-700 dark:text-gray-300 w-1/4">Produk GaSPro</th>
                            <th class="py-3.5 px-4 font-bold text-gray-700 dark:text-gray-300 text-center">
                                <i class="fa-solid fa-car text-blue-500 mr-1"></i>Bensin
                            </th>
                            <th class="py-3.5 px-4 font-bold text-gray-700 dark:text-gray-300 text-center">
                                <i class="fa-solid fa-truck text-amber-500 mr-1"></i>Diesel
                            </th>
                            <th class="py-3.5 px-4 font-bold text-gray-700 dark:text-gray-300 text-center">
                                <i class="fa-solid fa-motorcycle text-purple-500 mr-1"></i>Motor
                            </th>
                            <th class="py-3.5 px-4 font-bold text-gray-700 dark:text-gray-300">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-zinc-800">
                        @php
                        $compatTable = [
                            ['name'=>'Radiator Coolant','bensin'=>true,'diesel'=>true,'motor'=>true,'note'=>'Semua kendaraan berpendingin air','slug'=>'radiator-coolant-1-liter'],
                            ['name'=>'Carburator Cleaner','bensin'=>true,'diesel'=>false,'motor'=>true,'note'=>'Khusus mesin bensin berkarbulator','slug'=>'carburattor-cleaner-500ml'],
                            ['name'=>'Injector Cleaner','bensin'=>true,'diesel'=>false,'motor'=>false,'note'=>'Mesin bensin EFI / injeksi','slug'=>'injector-cleaner-500ml'],
                            ['name'=>'Carbon Cleaner','bensin'=>true,'diesel'=>true,'motor'=>true,'note'=>'Semua mesin, kecuali mesin 2-tak'],
                            ['name'=>'Brake Part Cleaner','bensin'=>true,'diesel'=>true,'motor'=>true,'note'=>'Semua kendaraan roda 2–4'],
                            ['name'=>'Brake Fluid DOT 3/4','bensin'=>true,'diesel'=>true,'motor'=>true,'note'=>'Cek spesifikasi manual kendaraan'],
                            ['name'=>'Octane Booster','bensin'=>true,'diesel'=>false,'motor'=>false,'note'=>'Hanya mesin bensin'],
                            ['name'=>'Car Shampoo','bensin'=>true,'diesel'=>true,'motor'=>true,'note'=>'Semua jenis kendaraan'],
                            ['name'=>'Car Polish / Wax','bensin'=>true,'diesel'=>true,'motor'=>false,'note'=>'Roda 4, bodi cat standar'],
                            ['name'=>'Anti Tikus','bensin'=>true,'diesel'=>true,'motor'=>true,'note'=>'Semua kendaraan, terutama parkir lama'],
                            ['name'=>'Radiator Flush','bensin'=>true,'diesel'=>true,'motor'=>false,'note'=>'Roda 4 berpendingin air'],
                            ['name'=>'Rubber Sealant','bensin'=>true,'diesel'=>true,'motor'=>true,'note'=>'Semua jenis seal & gasket karet'],
                        ];
                        @endphp
                        @foreach($compatTable as $i => $row)
                        <tr class="{{ $i % 2 === 0 ? 'bg-white dark:bg-[#141414]' : 'bg-gray-50 dark:bg-zinc-900/50' }} hover:bg-red-50/30 dark:hover:bg-red-950/10 transition">
                            <td class="py-3 px-4">
                                @php
                                    $matchedProduct = $products->firstWhere('slug', $row['slug'] ?? '');
                                @endphp
                                @if($matchedProduct)
                                    <a href="{{ $matchedProduct['detail_url'] }}" class="font-semibold text-gray-900 dark:text-white hover:text-[#C8102E] dark:hover:text-[#C8102E] transition flex items-center gap-1.5">
                                        {{ $row['name'] }}
                                        <i class="fa-solid fa-arrow-up-right-from-square text-[9px] text-gray-400"></i>
                                    </a>
                                @else
                                    <span class="font-semibold text-gray-900 dark:text-white">{{ $row['name'] }}</span>
                                @endif
                            </td>
                            @foreach(['bensin','diesel','motor'] as $veh)
                            <td class="py-3 px-4 text-center">
                                @if($row[$veh])
                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-emerald-100 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 text-xs">
                                        <i class="fa-solid fa-check"></i>
                                    </span>
                                @else
                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-red-100 dark:bg-red-950/40 text-red-500 dark:text-red-400 text-xs">
                                        <i class="fa-solid fa-xmark"></i>
                                    </span>
                                @endif
                            </td>
                            @endforeach
                            <td class="py-3 px-4 text-gray-500 dark:text-gray-400 italic">{{ $row['note'] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Product catalog shortcut --}}
            @if($products->count() > 0)
            <div class="mt-8">
                <h3 class="font-bold text-gray-900 dark:text-white text-sm mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-boxes-stacked text-[#C8102E]"></i>
                    Produk GaSPro di Katalog ({{ $products->count() }} SKU)
                </h3>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3">
                    @foreach($products->take(10) as $p)
                    <a href="{{ $p['detail_url'] }}" class="group bg-gray-50 dark:bg-zinc-900 border border-gray-200 dark:border-zinc-800 rounded-xl p-3 flex flex-col items-center text-center gap-2 hover:border-[#C8102E] transition">
                        @if($p['image_url'])
                            <img src="{{ $p['image_url'] }}" alt="{{ $p['name'] }}" class="w-14 h-14 object-contain rounded-lg">
                        @else
                            <div class="w-14 h-14 rounded-lg bg-gray-100 dark:bg-zinc-800 flex items-center justify-center text-[#C8102E] text-2xl">
                                <i class="fa-solid fa-bottle-droplet"></i>
                            </div>
                        @endif
                        <div class="text-[11px] font-semibold text-gray-800 dark:text-gray-200 group-hover:text-[#C8102E] transition leading-tight line-clamp-2">{{ $p['name'] }}</div>
                        <div class="text-[11px] font-bold text-[#C8102E]">Rp {{ number_format($p['price'], 0, ',', '.') }}</div>
                    </a>
                    @endforeach
                    @if($products->count() > 10)
                    <a href="{{ route('products.index') }}" class="bg-gray-100 dark:bg-zinc-900 border border-dashed border-gray-300 dark:border-zinc-700 rounded-xl p-3 flex flex-col items-center justify-center text-center gap-2 hover:border-[#C8102E] hover:text-[#C8102E] text-gray-500 dark:text-gray-400 transition text-xs font-semibold">
                        <i class="fa-solid fa-plus text-lg"></i>
                        {{ $products->count() - 10 }} produk lainnya
                    </a>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </section>

    {{-- Konsultasi Teknis & Kontak Resmi --}}
    <div class="bg-white dark:bg-[#141414] rounded-2xl border border-gray-200 dark:border-zinc-800 p-6 sm:p-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 shadow-sm">
        <div class="space-y-1 text-xs sm:text-sm text-gray-600 dark:text-gray-400">
            <h3 class="font-bold text-gray-900 dark:text-white text-base flex items-center gap-2">
                <i class="fa-solid fa-headset text-[#C8102E]"></i>
                <span>Konsultasi Teknis Produk GaSPro</span>
            </h3>
            <p>PT. Gaspro Indonesia Sejahtera, Ruko CC, PGA 2 No.27 Blok A1, RT.003/RW.014, Karang Mulya, Kec. Karang Tengah, Kota Tangerang, Banten 15157</p>
            <p>Telepon / WhatsApp Resmi: <strong class="text-gray-900 dark:text-white">087713624328</strong></p>
        </div>
        <a href="https://wa.me/6287713624328" target="_blank" rel="noopener noreferrer"
           class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-sm shrink-0">
            <i class="fa-brands fa-whatsapp text-base"></i>
            <span>Tanya Tim Teknis (087713624328)</span>
        </a>
    </div>

    {{-- Back button --}}
    <div class="text-center">
        <a href="{{ route('home') }}#product-knowledge" class="inline-flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400 hover:text-[#C8102E] dark:hover:text-[#C8102E] transition font-medium">
            <i class="fa-solid fa-arrow-left text-xs"></i>
            Kembali ke Beranda
        </a>
    </div>

</div>

@push('scripts')
<script>
function switchPKTab(id, btn) {
    document.querySelectorAll('.pk-tab-section').forEach(s => s.classList.add('hidden'));
    document.querySelectorAll('.pk-tab-btn').forEach(b => {
        b.className = b.className
            .replace('bg-[#C8102E] text-white border-[#C8102E]', '')
            + ' bg-white dark:bg-zinc-900 text-gray-600 dark:text-gray-400 border-gray-200 dark:border-zinc-700 hover:border-[#C8102E] hover:text-[#C8102E]';
        b.className = b.className.replace(/\s+/g, ' ').trim();
    });
    const section = document.getElementById('pk-' + id);
    if (section) section.classList.remove('hidden');
    btn.className = btn.className
        .replace('bg-white dark:bg-zinc-900 text-gray-600 dark:text-gray-400 border-gray-200 dark:border-zinc-700 hover:border-[#C8102E] hover:text-[#C8102E]', '')
        + ' bg-[#C8102E] text-white border-[#C8102E]';
    btn.className = btn.className.replace(/\s+/g, ' ').trim();
}
</script>
@endpush
@endsection
