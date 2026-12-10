@extends('layouts.app')

@section('title', 'Product Knowledge - Panduan 18 Produk DASHOCH GaSPro')

@push('styles')
<style>
    .pk-tab-btn {
        background-color: #ffffff;
        border-color: #e2e8f0;
        color: #334155;
    }
    .pk-tab-btn:hover:not(.pk-tab-active) {
        border-color: #fca5a5;
        color: #dc2626;
    }
    .pk-tab-btn.pk-tab-active,
    .pk-tab-btn.pk-tab-active:hover {
        background-color: #dc2626;
        border-color: #dc2626;
        color: #ffffff;
    }
    .pk-tab-btn.pk-tab-active i {
        color: #ffffff;
    }
    html.dark .pk-tab-btn:not(.pk-tab-active) {
        background-color: #18181b;
        border-color: #3f3f46;
        color: #d4d4d8;
    }
    html.dark .pk-tab-btn:hover:not(.pk-tab-active) {
        border-color: #f87171;
        color: #f87171;
    }
</style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-14">

    {{-- ── Header ── --}}
    <div class="text-center space-y-4">
        <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-900/50 text-xs font-bold text-[#C8102E] uppercase tracking-widest">
            <i class="fa-solid fa-book-open"></i> Product Knowledge • 18 Produk Resmi DASHOCH
        </span>
        <h1 class="text-3xl sm:text-4xl font-black text-gray-900 dark:text-white font-heading tracking-tight">
            Panduan Lengkap Produk <span class="text-[#C8102E]">DASHOCH</span>
        </h1>
        <p class="text-gray-500 dark:text-gray-400 max-w-2xl mx-auto text-sm sm:text-base leading-relaxed">
            Panduan aplikasi teknis, keselamatan kerja, penyimpanan, dan tabel kompatibilitas kendaraan untuk seluruh jajaran 18 produk chemical otomotif resmi merek DASHOCH dari PT. Gaspro Indonesia Sejahtera.
        </p>
    </div>

    {{-- ── Tab Navigation ── --}}
    <div class="flex flex-wrap gap-2 justify-center border-b border-gray-200 dark:border-zinc-800 pb-4" role="tablist" aria-label="Kategori Product Knowledge">
        @foreach([
            ['id' => 'bahan-bakar',    'icon' => 'fa-gas-pump',        'label' => 'Mesin, Bahan Bakar & Sistem Injektor'],
            ['id' => 'pengereman',     'icon' => 'fa-circle-stop',     'label' => 'Pengereman & Pelumasan'],
            ['id' => 'radiator',       'icon' => 'fa-temperature-high', 'label' => 'Pendingin & Radiator'],
            ['id' => 'bodi-kabin',     'icon' => 'fa-pump-soap',       'label' => 'Bodi, Ban, Kaca & AC Kabin'],
            ['id' => 'keselamatan',    'icon' => 'fa-shield-halved',   'label' => 'Keselamatan & Penyimpanan'],
            ['id' => 'kompatibilitas', 'icon' => 'fa-car',             'label' => 'Tabel 18 Produk'],
        ] as $tab)
        <button type="button"
            role="tab"
            data-pk-tab="{{ $tab['id'] }}"
            aria-selected="{{ $loop->first ? 'true' : 'false' }}"
            onclick="switchPKTab('{{ $tab['id'] }}', this)"
            class="pk-tab-btn {{ $loop->first ? 'pk-tab-active bg-red-600 text-white border-red-600 font-semibold shadow-sm' : 'bg-white text-slate-700 border-slate-200 hover:border-red-300 hover:text-red-600 font-medium dark:bg-zinc-900 dark:text-zinc-300 dark:border-zinc-700' }} flex items-center gap-2 px-4 py-2 rounded-full text-xs border transition cursor-pointer">
            <i class="fa-solid {{ $tab['icon'] }}"></i>
            <span>{{ $tab['label'] }}</span>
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
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white">Mesin, Bahan Bakar &amp; Sistem Injektor (DASHOCH)</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Panduan perawatan ruang bakar, saluran pelumasan oli, throttle body, hingga sistem bahan bakar bensin &amp; diesel.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach([
                    ['num'=>'1','title'=>'Carburator Cleaner (Throttle) 500 ML','steps'=>['Lepaskan filter udara menuju throttle body atau karburator','Semprotkan ke kupu-kupu throttle & venturi saat mesin mati','Bersihkan endapan varnish dan karbon dengan kain bersih','Pasang kembali selang hisap sebelum menghidupkan mesin'],'freq'=>'Setiap 10.000 km atau saat idle terasa tidak stabil'],
                    ['num'=>'2','title'=>'Fuel Injector Cleaner (Gasoline & Diesel) 250 ML','steps'=>['Pilih varian Gasoline untuk bensin atau Diesel untuk solar','Tuangkan 1 kaleng (250 ML) ke tangki sesaat sebelum isi BBM penuh','Efektif membersihkan nosel injektor untuk takaran 40–60 L BBM','Menjaga pola pengabutan presisi dan efisiensi konsumsi BBM'],'freq'=>'Rutin setiap 5.000 km atau 3 bulan sekali'],
                    ['num'=>'3','title'=>'Carbon Cleaner 250 ML & Catalytic Liquid 250 ML','steps'=>['Carbon Cleaner (BTL): tuangkan ke ruang bakar lewat lubang busi saat mesin hangat lalu vakum','Catalytic Liquid (KLG): campurkan ke BBM atau alat infus bengkel untuk melarutkan jelaga catalytic & sensor O2','Meluruhkan kerak keras piston, katup, dan gas buang'],'freq'=>'Setiap 15.000–20.000 km atau saat tune-up berkala'],
                    ['num'=>'4','title'=>'Engine Flush 250 ML, Diesel Purging 250 ML & Water Remover Diesel 200 ML','steps'=>['Engine Flush: tuang ke oli lama sebelum ganti oli, jalankan idle 10 menit lalu kuras','Diesel Purging: gunakan lewat mesin purging bengkel untuk injektor & pompa diesel','Water Remover Diesel: tuang ke tangki solar untuk mengikat uap air kondensasi'],'freq'=>'Engine Flush tiap ganti oli; Diesel Purging tiap servis berkala'],
                ] as $item)
                <div class="bg-gray-50 dark:bg-zinc-900 rounded-xl border border-gray-200 dark:border-zinc-800 p-5 space-y-3 flex flex-col justify-between">
                    <div class="space-y-3">
                        <h3 class="font-bold text-gray-900 dark:text-white flex items-start gap-2 text-sm">
                            <span class="w-6 h-6 rounded-full bg-[#C8102E] text-white text-[10px] font-black flex items-center justify-center shrink-0 mt-0.5">{{ $item['num'] }}</span>
                            <span>{{ $item['title'] }}</span>
                        </h3>
                        <div class="space-y-2 text-xs text-gray-600 dark:text-gray-400">
                            @foreach($item['steps'] as $step)
                            <div class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-emerald-500 mt-0.5 shrink-0"></i><span>{{ $step }}</span></div>
                            @endforeach
                        </div>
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
         TAB 2: SISTEM PENGEREMAN & PELUMASAN
    ══════════════════════════════════════════════════════════════════════════ --}}
    <section id="pk-pengereman" class="pk-tab-section hidden space-y-8">
        <div class="bg-white dark:bg-[#141414] rounded-2xl border border-gray-200 dark:border-zinc-800 p-6 sm:p-8 shadow-sm">
            <div class="flex items-start gap-4 mb-6">
                <div class="w-12 h-12 rounded-xl bg-red-50 dark:bg-red-950/40 text-[#C8102E] flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-circle-stop"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white">Sistem Pengereman, Anti-Karat &amp; Pelumasan (DASHOCH)</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Panduan pembersihan rem cakram/tromol, pelepasan baut macet, penghilang karat, dan gemuk pelindung.</p>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach([
                    ['num'=>'1','title'=>'Brake Part Cleaner 500 ML - DASHOCH','steps'=>['Semprotkan langsung ke piringan cakram, kampas, dan kaliper rem dalam keadaan dingin','Melarutkan debu kampas, minyak rem, oli, dan gemuk tanpa residu','Hindari menyemprot ke permukaan ban maupun bodi cat','Cepat menguap agar pengereman tetap pakem & tidak berdecit']],
                    ['num'=>'2','title'=>'Penetrating Oil 150 ML - DASHOCH','steps'=>['Kocok kaleng lalu arahkan selang semprot ke mur, baut macet, atau engsel berkarat','Diamkan 2–5 menit agar formula meresap ke celah ulir mikro','Memudahkan pembukaan baut tanpa merusak kepala ulir']],
                    ['num'=>'3','title'=>'Spray Grease 150 ML - DASHOCH','steps'=>['Bersihkan sisa debu dan pelumas lama dari engsel atau rel geser','Semprotkan tipis merata ke engsel pintu, rel jok, kap mesin, atau rantai/gear','Gemuk semprot berdaya lekat tinggi, tahan air dan panas gesekan']],
                    ['num'=>'4','title'=>'Rust Remover 250 ML - DASHOCH','steps'=>['Bersihkan lumpur kasar pada area besi atau velg berkarat','Oleskan atau rendam komponen besi ke cairan Rust Remover (BTL)','Diamkan 5–10 menit, sikat ringan, lalu bilas dan lap kering']],
                ] as $item)
                <div class="bg-gray-50 dark:bg-zinc-900 rounded-xl border border-gray-200 dark:border-zinc-800 p-5 space-y-3">
                    <h3 class="font-bold text-gray-900 dark:text-white text-sm flex items-start gap-2">
                        <span class="w-6 h-6 rounded-full bg-[#C8102E] text-white text-[10px] font-black flex items-center justify-center shrink-0 mt-0.5">{{ $item['num'] }}</span>
                        <span>{{ $item['title'] }}</span>
                    </h3>
                    <div class="space-y-2 text-xs text-gray-600 dark:text-gray-400">
                        @foreach($item['steps'] as $step)
                        <div class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-emerald-500 mt-0.5 shrink-0"></i><span>{{ $step }}</span></div>
                        @endforeach
                    </div>
                </div>
                @endforeach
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
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white">Sistem Pendingin &amp; Radiator (DASHOCH)</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Panduan pemakaian Radiator Coolant Red 4 LTR (GL) dan menjaga sirkulasi pendinginan bebas korosi.</p>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-gray-50 dark:bg-zinc-900 rounded-xl border border-gray-200 dark:border-zinc-800 p-5 space-y-3">
                    <h3 class="font-bold text-gray-900 dark:text-white text-sm flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-[#C8102E] text-white text-[10px] font-black flex items-center justify-center">1</span>
                        Radiator Coolant Red 4 LTR - DASHOCH (Siap Pakai)
                    </h3>
                    <div class="space-y-2 text-xs text-gray-600 dark:text-gray-400">
                        <div class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i><span>Pastikan mesin dalam keadaan <strong class="text-gray-800 dark:text-gray-200">dingin total</strong> sebelum membuka tutup radiator</span></div>
                        <div class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i><span>Tuangkan langsung kemasan galon 4 LTR (GL) ke radiator &amp; reservoir — <strong class="text-gray-800 dark:text-gray-200">siap pakai tanpa dicampur air</strong></span></div>
                        <div class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i><span>Kemasan ekonomis 4 Liter cocok untuk penggantian total (kuras) sistem radiator mobil &amp; kendaraan niaga</span></div>
                        <div class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i><span>Nyalakan mesin 5 menit setelah pengisian, lalu pastikan level tetap di batas MAX</span></div>
                    </div>
                    <div class="pt-2 border-t border-gray-200 dark:border-zinc-700">
                        <span class="text-[11px] font-bold text-[#C8102E]">Interval ganti:</span>
                        <span class="text-[11px] text-gray-500 dark:text-gray-400"> Setiap 40.000 km atau 2 tahun</span>
                    </div>
                </div>
                <div class="bg-gray-50 dark:bg-zinc-900 rounded-xl border border-gray-200 dark:border-zinc-800 p-5 space-y-3">
                    <h3 class="font-bold text-gray-900 dark:text-white text-sm flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-[#C8102E] text-white text-[10px] font-black flex items-center justify-center">2</span>
                        Tips Pencegahan Overheating &amp; Korosi
                    </h3>
                    <div class="space-y-2 text-xs text-gray-600 dark:text-gray-400">
                        <div class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i><span>Jangan mencampur coolant berbeda formula atau menambahkan air keran yang mengandung mineral pengakibatkan kerak</span></div>
                        <div class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i><span>Periksa tutup radiator (cap seal), selang atas-bawah, dan kerja kipas radiator secara berkala</span></div>
                        <div class="flex items-start gap-2"><i class="fa-solid fa-triangle-exclamation text-amber-500 mt-0.5"></i><span><strong class="text-amber-600 dark:text-amber-400">Kuras total</strong> jika coolant lama sudah keruh atau berubah warna kecokelatan sebelum mengisi Coolant Red baru</span></div>
                    </div>
                    <div class="pt-2 border-t border-gray-200 dark:border-zinc-700">
                        <span class="text-[11px] font-bold text-[#C8102E]">Berat Pengiriman:</span>
                        <span class="text-[11px] text-gray-500 dark:text-gray-400"> 4.200 gram (1 Galon 4 LTR)</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ══════════════════════════════════════════════════════════════════════════
         TAB 4: BODI, BAN, KACA & AC KABIN
    ══════════════════════════════════════════════════════════════════════════ --}}
    <section id="pk-bodi-kabin" class="pk-tab-section hidden space-y-8">
        <div class="bg-white dark:bg-[#141414] rounded-2xl border border-gray-200 dark:border-zinc-800 p-6 sm:p-8 shadow-sm">
            <div class="flex items-start gap-4 mb-6">
                <div class="w-12 h-12 rounded-xl bg-purple-50 dark:bg-purple-950/40 text-purple-500 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-pump-soap"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white">Perawatan Bodi, Ban, Kaca &amp; AC Kabin (DASHOCH)</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Panduan penggunaan AC Cleaner, Snow Wash, Water Spot Remover, Black to Black, dan Magic Foam / Tire Shine Aerosol.</p>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach([
                    ['num'=>'1','title'=>'AC Cleaner 250 ML - DASHOCH','steps'=>['Matikan mesin & AC, kocok kaleng 15 detik lalu pasang selang ekstensi','Semprotkan ke kisi-kisi saluran udara & evaporator AC mobil','Diamkan 10–15 menit agar kotoran luruh ke pembuangan lalu nyalakan kipas maksimal'],'freq'=>'Setiap 3–6 bulan untuk udara kabin segar & dingin'],
                    ['num'=>'2','title'=>'Snow Wash 400 ML - DASHOCH','steps'=>['Bilas bodi kendaraan dengan air bersih terlebih dahulu','Larutkan Snow Wash pada foam lance atau ember cuci sesuai takaran','Cuci dengan wash mitt lembut dari atap ke bawah lalu bilas dan lap kering'],'freq'=>'Seminggu sekali atau setelah berkendara saat hujan'],
                    ['num'=>'3','title'=>'Water Spot Remover 300 ML - DASHOCH','steps'=>['Aplikasikan pada kaca/bodi di tempat teduh saat permukaan sejuk','Teteskan pada kain mikrofiber bersih dan gosok melingkar per panel kecil','Segera bilas bersih dengan air dan keringkan dengan mikrofiber'],'freq'=>'Saat muncul bercak jamur air / kerak mineral'],
                    ['num'=>'4','title'=>'Black to Black 100 ML - DASHOCH','steps'=>['Pastikan permukaan trim plastik eksterior atau karet bersih dan kering','Tuangkan pada spons aplikator dan ratakan mengikuti serat plastik','Diamkan 5 menit untuk mengembalikan warna hitam pekat natural tahan UV'],'freq'=>'Setiap 1–2 bulan sekali'],
                    ['num'=>'5','title'=>'Magic Foam / Tire Shine Aerosol 400 ML - DASHOCH','steps'=>['Kocok kaleng aerosol sebelum penyemprotan','Semprotkan busa merata pada dinding ban dari jarak 15–20 cm','Diamkan kering alami ±5 menit tanpa perlu dibilas untuk kilau wet-look'],'freq'=>'Setelah mencuci mobil / motor'],
                ] as $item)
                <div class="bg-gray-50 dark:bg-zinc-900 rounded-xl border border-gray-200 dark:border-zinc-800 p-5 space-y-3 flex flex-col justify-between">
                    <div class="space-y-3">
                        <h3 class="font-bold text-gray-900 dark:text-white text-sm flex items-start gap-2">
                            <span class="w-6 h-6 rounded-full bg-[#C8102E] text-white text-[10px] font-black flex items-center justify-center shrink-0 mt-0.5">{{ $item['num'] }}</span>
                            <span>{{ $item['title'] }}</span>
                        </h3>
                        <div class="space-y-2 text-xs text-gray-600 dark:text-gray-400">
                            @foreach($item['steps'] as $step)
                            <div class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-emerald-500 mt-0.5 shrink-0"></i><span>{{ $step }}</span></div>
                            @endforeach
                        </div>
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
                            <th class="py-3.5 px-4 font-bold text-gray-700 dark:text-gray-300 w-1/3">Produk DASHOCH Resmi</th>
                            <th class="py-3.5 px-4 font-bold text-gray-700 dark:text-gray-300 text-center">
                                <i class="fa-solid fa-car text-blue-500 mr-1"></i>Bensin
                            </th>
                            <th class="py-3.5 px-4 font-bold text-gray-700 dark:text-gray-300 text-center">
                                <i class="fa-solid fa-truck text-amber-500 mr-1"></i>Diesel
                            </th>
                            <th class="py-3.5 px-4 font-bold text-gray-700 dark:text-gray-300 text-center">
                                <i class="fa-solid fa-motorcycle text-purple-500 mr-1"></i>Motor
                            </th>
                            <th class="py-3.5 px-4 font-bold text-gray-700 dark:text-gray-300">Catatan Aplikasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-zinc-800">
                        @php
                        $compatTable = [
                            ['name'=>'AC Cleaner 250 ML - DASHOCH','bensin'=>true,'diesel'=>true,'motor'=>false,'note'=>'Evaporator & kisi saluran AC kabin mobil (KLG · 300g)','slug'=>'ac-cleaner-250-ml-dashoch'],
                            ['name'=>'Black to Black 100 ML - DASHOCH','bensin'=>true,'diesel'=>true,'motor'=>true,'note'=>'Trim plastik eksterior & spakbor kusam (KLG · 150g)','slug'=>'black-to-black-100-ml-dashoch'],
                            ['name'=>'Brake Part Cleaner 500 ML - DASHOCH','bensin'=>true,'diesel'=>true,'motor'=>true,'note'=>'Piringan cakram, tromol & kaliper rem (KLG · 550g)','slug'=>'brake-part-cleaner-500-ml-dashoch'],
                            ['name'=>'Catalytic Liquid 250 ML - DASHOCH','bensin'=>true,'diesel'=>true,'motor'=>false,'note'=>'Pembersih catalytic converter & sensor O2 (KLG · 300g)','slug'=>'catalytic-liquid-250-ml-dashoch'],
                            ['name'=>'Carbon Cleaner 250 ML - DASHOCH','bensin'=>true,'diesel'=>true,'motor'=>true,'note'=>'Ruang bakar & kepala piston mesin 4-tak (BTL · 300g)','slug'=>'carbon-cleaner-250-ml-dashoch'],
                            ['name'=>'Diesel Purging 250 ML - DASHOCH','bensin'=>false,'diesel'=>true,'motor'=>false,'note'=>'Khusus purging pompa & nosel injektor diesel (KLG · 300g)','slug'=>'diesel-purging-250-ml-dashoch'],
                            ['name'=>'Engine Flush 250 ML - DASHOCH','bensin'=>true,'diesel'=>true,'motor'=>true,'note'=>'Bilas lumpur & kerak oli sebelum ganti oli (KLG · 300g)','slug'=>'engine-flush-250-ml-dashoch'],
                            ['name'=>'Fuel Injector Cleaner Diesel 250 ML - DASHOCH','bensin'=>false,'diesel'=>true,'motor'=>false,'note'=>'Aditif tangki solar untuk injektor diesel (KLG · 300g)','slug'=>'fuel-injector-cleaner-diesel-250-ml-dashoch'],
                            ['name'=>'Fuel Injector Cleaner Gasoline 250 ML - DASHOCH','bensin'=>true,'diesel'=>false,'motor'=>true,'note'=>'Aditif tangki BBM mesin bensin injeksi (KLG · 300g)','slug'=>'fuel-injector-cleaner-gasoline-250-ml-dashoch'],
                            ['name'=>'Magic Foam / Tire Shine Aerosol 400 ML - DASHOCH','bensin'=>true,'diesel'=>true,'motor'=>true,'note'=>'Busa pembersih & pengkilap dinding ban (KLG · 450g)','slug'=>'magic-foam-tire-shine-aerosol-400-ml-dashoch'],
                            ['name'=>'Penetrating Oil 150 ML - DASHOCH','bensin'=>true,'diesel'=>true,'motor'=>true,'note'=>'Pelumas penetran pembuka baut macet/karat (KLG · 200g)','slug'=>'penetrating-oil-150-ml-dashoch'],
                            ['name'=>'Radiator Coolant Red 4 LTR - DASHOCH','bensin'=>true,'diesel'=>true,'motor'=>true,'note'=>'Cairan radiator siap pakai semua pendingin cair (GL · 4.200g)','slug'=>'radiator-coolant-red-4-ltr-dashoch'],
                            ['name'=>'Rust Remover 250 ML - DASHOCH','bensin'=>true,'diesel'=>true,'motor'=>true,'note'=>'Penghilang karat besi, rangka & perkakas (BTL · 300g)','slug'=>'rust-remover-250-ml-dashoch'],
                            ['name'=>'Snow Wash 400 ML - DASHOCH','bensin'=>true,'diesel'=>true,'motor'=>true,'note'=>'Shampo cuci salju busa lembut pH netral (KLG · 450g)','slug'=>'snow-wash-400-ml-dashoch'],
                            ['name'=>'Spray Grease 150 ML - DASHOCH','bensin'=>true,'diesel'=>true,'motor'=>true,'note'=>'Gemuk semprot engsel pintu, rel & gear (KLG · 200g)','slug'=>'spray-grease-150-ml-dashoch'],
                            ['name'=>'Water Spot Remover 300 ML - DASHOCH','bensin'=>true,'diesel'=>true,'motor'=>true,'note'=>'Penghilang jamur kaca & noda air bodi (BTL · 350g)','slug'=>'water-spot-remover-300-ml-dashoch'],
                            ['name'=>'Carburator Cleaner (Throttle) 500 ML - DASHOCH','bensin'=>true,'diesel'=>false,'motor'=>true,'note'=>'Pembersih throttle body & karburator (KLG · 550g)','slug'=>'carburator-cleaner-throttle-500-ml-dashoch'],
                            ['name'=>'Water Remover Diesel 200 ML - DASHOCH','bensin'=>false,'diesel'=>true,'motor'=>false,'note'=>'Pengikat uap air kondensasi tangki solar (KLG · 250g)','slug'=>'water-remover-diesel-200-ml-dashoch'],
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
                    Produk Resmi DASHOCH di Katalog ({{ $products->count() }} SKU)
                </h3>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-3">
                    @foreach($products->take(18) as $p)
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
                    @if($products->count() > 18)
                    <a href="{{ route('products.index') }}" class="bg-gray-100 dark:bg-zinc-900 border border-dashed border-gray-300 dark:border-zinc-700 rounded-xl p-3 flex flex-col items-center justify-center text-center gap-2 hover:border-[#C8102E] hover:text-[#C8102E] text-gray-500 dark:text-gray-400 transition text-xs font-semibold">
                        <i class="fa-solid fa-plus text-lg"></i>
                        {{ $products->count() - 18 }} produk lainnya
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
const PK_ACTIVE_CLASSES = ['pk-tab-active', 'bg-red-600', 'text-white', 'border-red-600', 'font-semibold', 'shadow-sm'];
const PK_INACTIVE_CLASSES = ['bg-white', 'text-slate-700', 'border-slate-200', 'hover:border-red-300', 'hover:text-red-600', 'font-medium', 'dark:bg-zinc-900', 'dark:text-zinc-300', 'dark:border-zinc-700'];

function switchPKTab(id, btn) {
    const targetBtn = btn || document.querySelector(`.pk-tab-btn[data-pk-tab="${id}"]`);
    document.querySelectorAll('.pk-tab-section').forEach(s => s.classList.add('hidden'));

    document.querySelectorAll('.pk-tab-btn').forEach(b => {
        b.classList.remove(...PK_ACTIVE_CLASSES);
        b.classList.add(...PK_INACTIVE_CLASSES);
        b.setAttribute('aria-selected', 'false');
    });

    const section = document.getElementById('pk-' + id);
    if (section) section.classList.remove('hidden');

    if (targetBtn) {
        targetBtn.classList.remove(...PK_INACTIVE_CLASSES);
        targetBtn.classList.add(...PK_ACTIVE_CLASSES);
        targetBtn.setAttribute('aria-selected', 'true');
    }

    if (history.replaceState) {
        history.replaceState(null, '', '#' + id);
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const hashId = (window.location.hash || '').replace('#', '').replace(/^pk-/, '');
    if (hashId && document.getElementById('pk-' + hashId)) {
        switchPKTab(hashId);
    } else {
        switchPKTab('bahan-bakar');
    }
});
</script>
@endpush
@endsection
