<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class ProductSeeder extends Seeder
{
    /**
     * Salin 18 aset gambar produk resmi DASHOCH dari database/seeders/assets/products
     * ke disk public (storage/app/public/products) jika belum ada.
     */
    public static function syncProductImages(): void
    {
        $assetsDir = database_path('seeders/assets/products');
        if (!File::isDirectory($assetsDir)) {
            return;
        }

        $disk = Storage::disk('public');
        if (!$disk->exists('products')) {
            $disk->makeDirectory('products');
        }

        foreach (File::files($assetsDir) as $file) {
            $destPath = 'products/' . $file->getFilename();
            if (!$disk->exists($destPath)) {
                $disk->put($destPath, File::get($file->getPathname()));
            }
        }
    }

    /**
     * Seeder resmi 18 produk PT. Gaspro Indonesia Sejahtera (merek DASHOCH)
     * menggunakan Harga Online secara idempotent tanpa me-reset akun, pesanan, atau stok aktif.
     */
    public function run(): void
    {
        self::syncProductImages();
        $categories = [
            ['id_kategori' => 1, 'nama_kategori' => 'Engine Cleaner',    'slug' => 'engine-cleaner'],
            ['id_kategori' => 2, 'nama_kategori' => 'Brake & Lubricant', 'slug' => 'brake-lubricant'],
            ['id_kategori' => 3, 'nama_kategori' => 'Coolant & Fluids',  'slug' => 'coolant-fluids'],
            ['id_kategori' => 4, 'nama_kategori' => 'Car Care & Polish', 'slug' => 'car-care-polish'],
            ['id_kategori' => 5, 'nama_kategori' => 'Fuel Treatment',    'slug' => 'fuel-treatment'],
        ];

        $products = [
            [
                'id_produk' => 1,
                'id_kategori' => 4,
                'nama_produk' => 'AC Cleaner 250 ML - DASHOCH',
                'slug' => 'ac-cleaner-250-ml-dashoch',
                'ukuran' => 'KLG',
                'berat' => 300,
                'harga' => 75000,
                'stok' => 50,
                'file' => '01_AC_Cleaner_250ML.jpg',
                'deskripsi' => 'Cairan aerosol pembersih evaporator dan saluran AC mobil formula aktif DASHOCH (250 ML). Efektif mengangkat debu, lendir mikroba, jamur, dan bau apek pada kisi-kisi AC agar hembusan udara kabin kembali segar, higienis, dan dingin optimal.',
                'spesifikasi' => ['Merek' => 'DASHOCH (PT. Gaspro Indonesia Sejahtera)', 'Isi Bersih' => '250 ML', 'Satuan Kemasan' => 'KLG (Kaleng Aerosol)', 'Berat Pengiriman' => '300 gram', 'Aplikasi' => 'Evaporator & Saluran AC Mobil'],
                'panduan_penggunaan' => "1. Matikan mesin dan sistem AC kendaraan.\n2. Kocok kaleng selama 15 detik, pasang selang ekstensi.\n3. Semprotkan ke dalam kisi-kisi kisi saluran udara atau evaporator.\n4. Diamkan 10–15 menit lalu nyalakan kipas AC posisi maksimal dengan jendela terbuka.",
            ],
            [
                'id_produk' => 2,
                'id_kategori' => 4,
                'nama_produk' => 'Black to Black 100 ML - DASHOCH',
                'slug' => 'black-to-black-100-ml-dashoch',
                'ukuran' => 'KLG',
                'berat' => 150,
                'harga' => 35000,
                'stok' => 50,
                'file' => '02_Black_to_Black_100ML.jpg',
                'deskripsi' => 'Penghitam dan pelindung trim plastik eksterior serta bagian berbahan karet atau vinyl yang memudar akibat paparan sinar UV dan hujan. Kemasan praktis 100 ML dengan hasil hitam pekat natural dan efek hidrofobik tahan lama.',
                'spesifikasi' => ['Merek' => 'DASHOCH (PT. Gaspro Indonesia Sejahtera)', 'Isi Bersih' => '100 ML', 'Satuan Kemasan' => 'KLG (Kaleng)', 'Berat Pengiriman' => '150 gram', 'Aplikasi' => 'Trim Plastik, Spakbor & Karet Eksterior'],
                'panduan_penggunaan' => "1. Bersihkan dan keringkan panel trim yang akan dirawat.\n2. Tuang secukupnya ke aplikator spons bersih.\n3. Oleskan merata mengikuti kontur plastik/karet.\n4. Biarkan meresap selama 5 menit lalu lap sisa berlebih dengan kain mikrofiber.",
            ],
            [
                'id_produk' => 3,
                'id_kategori' => 2,
                'nama_produk' => 'Brake Part Cleaner 500 ML - DASHOCH',
                'slug' => 'brake-part-cleaner-500-ml-dashoch',
                'ukuran' => 'KLG',
                'berat' => 550,
                'harga' => 60000,
                'stok' => 50,
                'file' => '03_Brake_Part_Cleaner_500ML.jpg',
                'deskripsi' => 'Pembersih komponen sistem pengereman berkecepatan penguapan tinggi (fast-evaporating) isi 500 ML. Menghilangkan minyak rem, oli, gemuk, dan debu kampas rem dari cakram, kaliper, serta tromol tanpa meninggalkan residu.',
                'spesifikasi' => ['Merek' => 'DASHOCH (PT. Gaspro Indonesia Sejahtera)', 'Isi Bersih' => '500 ML', 'Satuan Kemasan' => 'KLG (Kaleng Aerosol)', 'Berat Pengiriman' => '550 gram', 'Aplikasi' => 'Cakram, Tromol & Kaliper Rem'],
                'panduan_penggunaan' => "1. Semprotkan langsung pada piringan cakram, kampas, atau kaliper rem dalam kondisi dingin.\n2. Biarkan cairan mengalir membawa kotoran dan minyak rem.\n3. Keringkan secara alami selama beberapa detik sebelum perakitan kembali.",
            ],
            [
                'id_produk' => 4,
                'id_kategori' => 1,
                'nama_produk' => 'Catalytic Liquid 250 ML - DASHOCH',
                'slug' => 'catalytic-liquid-250-ml-dashoch',
                'ukuran' => 'KLG',
                'berat' => 300,
                'harga' => 72000,
                'stok' => 50,
                'file' => '04_Catalytic_Liquid_250ML.jpg',
                'deskripsi' => 'Cairan pembersih catalytic converter dan sistem gas buang DASHOCH (250 ML) dengan formula pelarut endapan jelaga dan residu pembakaran pada sensor oksigen serta honeycomb catalytic tanpa perlu pembongkaran knalpot.',
                'spesifikasi' => ['Merek' => 'DASHOCH (PT. Gaspro Indonesia Sejahtera)', 'Isi Bersih' => '250 ML', 'Satuan Kemasan' => 'KLG (Kaleng)', 'Berat Pengiriman' => '300 gram', 'Aplikasi' => 'Catalytic Converter & Sensor Gas Buang'],
                'panduan_penggunaan' => "1. Tuangkan ke tangki bahan bakar sebelum pengisian BBM penuh, atau gunakan alat infus khusus bengkel.\n2. Jalankan kendaraan pada putaran normal selama 15–20 menit agar aliran pembersih bekerja optimal pada sistem buang.",
            ],
            [
                'id_produk' => 5,
                'id_kategori' => 1,
                'nama_produk' => 'Carbon Cleaner 250 ML - DASHOCH',
                'slug' => 'carbon-cleaner-250-ml-dashoch',
                'ukuran' => 'BTL',
                'berat' => 300,
                'harga' => 35000,
                'stok' => 50,
                'file' => '05_Carbon_Cleaner_250ML.jpg',
                'deskripsi' => 'Cairan carbon cleaner kemasan botol 250 ML untuk melunakkan dan melarutkan kerak karbon membandel pada kepala piston, katup, dan ruang bakar mesin sehingga kompresi, respons akselerasi, dan efisiensi bahan bakar kembali optimal.',
                'spesifikasi' => ['Merek' => 'DASHOCH (PT. Gaspro Indonesia Sejahtera)', 'Isi Bersih' => '250 ML', 'Satuan Kemasan' => 'BTL (Botol)', 'Berat Pengiriman' => '300 gram', 'Aplikasi' => 'Ruang Bakar & Kepala Piston'],
                'panduan_penggunaan' => "1. Lepas busi pada kondisi mesin hangat.\n2. Tuangkan Carbon Cleaner secukupnya ke tiap lubang silinder.\n3. Diamkan 10–15 menit agar kerak terurai, lalu sedot sisa cairan hingga bersih menggunakan alat vakum sebelum memasang busi kembali.",
            ],
            [
                'id_produk' => 6,
                'id_kategori' => 5,
                'nama_produk' => 'Diesel Purging 250 ML - DASHOCH',
                'slug' => 'diesel-purging-250-ml-dashoch',
                'ukuran' => 'KLG',
                'berat' => 300,
                'harga' => 75000,
                'stok' => 50,
                'file' => '06_Diesel_Purging_250ML.jpg',
                'deskripsi' => 'Cairan pembersih intensif jalur bahan bakar mesin diesel DASHOCH (250 ML) untuk melarutkan deposit gum, varnish, dan karbon pada pompa injeksi serta nosel injektor common-rail maupun konvensional guna mengurangi asap hitam dan getaran mesin.',
                'spesifikasi' => ['Merek' => 'DASHOCH (PT. Gaspro Indonesia Sejahtera)', 'Isi Bersih' => '250 ML', 'Satuan Kemasan' => 'KLG (Kaleng)', 'Berat Pengiriman' => '300 gram', 'Aplikasi' => 'Injektor & Pompa Bahan Bakar Diesel'],
                'panduan_penggunaan' => "1. Hubungkan selang supply dan return bahan bakar mesin diesel ke tabung alat purging.\n2. Nyalakan mesin dalam kondisi idle hingga cairan bekerja meluruhkan kerak di ruang bakar & nosel.\n3. Sambungkan kembali saluran BBM standar setelah selesai.",
            ],
            [
                'id_produk' => 7,
                'id_kategori' => 1,
                'nama_produk' => 'Engine Flush 250 ML - DASHOCH',
                'slug' => 'engine-flush-250-ml-dashoch',
                'ukuran' => 'KLG',
                'berat' => 300,
                'harga' => 32000,
                'stok' => 50,
                'file' => '07_Engine_Flush_250ML.jpg',
                'deskripsi' => 'Pembersih interior pelumasan mesin sebelum penggantian oli (250 ML). Melarutkan endapan lumpur oli (sludge), kerak oli teroksidasi, dan kotoran di saluran oli tanpa merusak seal karet atau komponen internal mesin.',
                'spesifikasi' => ['Merek' => 'DASHOCH (PT. Gaspro Indonesia Sejahtera)', 'Isi Bersih' => '250 ML', 'Satuan Kemasan' => 'KLG (Kaleng)', 'Berat Pengiriman' => '300 gram', 'Aplikasi' => 'Karter & Saluran Oli Mesin Bensin/Diesel'],
                'panduan_penggunaan' => "1. Tuangkan seluruh isi kaleng ke lubang pengisian oli lama sesaat sebelum ganti oli.\n2. Nyalakan mesin dalam posisi idle selama 10–15 menit (jangan digas tinggi).\n3. Matikan mesin, kuras oli lama hingga tuntas, ganti filter oli dan isi oli baru.",
            ],
            [
                'id_produk' => 8,
                'id_kategori' => 5,
                'nama_produk' => 'Fuel Injector Cleaner Diesel 250 ML - DASHOCH',
                'slug' => 'fuel-injector-cleaner-diesel-250-ml-dashoch',
                'ukuran' => 'KLG',
                'berat' => 300,
                'harga' => 51300,
                'stok' => 50,
                'file' => '08_Fuel_Injector_Cleaner_Diesel_250ML.jpg',
                'deskripsi' => 'Aditif pembersih injektor bahan bakar diesel 250 ML untuk membersihkan endapan karbon mikro pada lubang nosel injektor diesel, memaksimalkan pola pengabutan solar, dan menjaga performa pembakaran mesin diesel tetap bertenaga.',
                'spesifikasi' => ['Merek' => 'DASHOCH (PT. Gaspro Indonesia Sejahtera)', 'Isi Bersih' => '250 ML', 'Satuan Kemasan' => 'KLG (Kaleng)', 'Berat Pengiriman' => '300 gram', 'Aplikasi' => 'Tangki & Sistem Injeksi Mesin Diesel'],
                'panduan_penggunaan' => "1. Buka tutup tangki bahan bakar diesel.\n2. Tuangkan 1 kaleng (250 ML) sebelum mengisi tangki solar penuh (40–60 liter).\n3. Gunakan berkala setiap 5.000 km untuk menjaga kebersihan nosel injektor.",
            ],
            [
                'id_produk' => 9,
                'id_kategori' => 5,
                'nama_produk' => 'Fuel Injector Cleaner Gasoline 250 ML - DASHOCH',
                'slug' => 'fuel-injector-cleaner-gasoline-250-ml-dashoch',
                'ukuran' => 'KLG',
                'berat' => 300,
                'harga' => 51500,
                'stok' => 50,
                'file' => '09_Fuel_Injector_Cleaner_Gasoline_250ML.jpg',
                'deskripsi' => 'Formula pembersih sistem injeksi bahan bakar mesin bensin (250 ML). Membantu membersihkan kerak pada ujung injektor dan katup hisap sehingga suplai bensin presisi, tarikan mesin halus, dan konsumsi BBM lebih hemat.',
                'spesifikasi' => ['Merek' => 'DASHOCH (PT. Gaspro Indonesia Sejahtera)', 'Isi Bersih' => '250 ML', 'Satuan Kemasan' => 'KLG (Kaleng)', 'Berat Pengiriman' => '300 gram', 'Aplikasi' => 'Tangki & Sistem Injeksi Mesin Bensin'],
                'panduan_penggunaan' => "1. Tuangkan langsung 1 kaleng (250 ML) ke dalam tangki bahan bakar bensin sesaat sebelum pengisian BBM penuh (kapasitas 40–60 liter).\n2. Aman digunakan secara berkala tiap 5.000 km.",
            ],
            [
                'id_produk' => 10,
                'id_kategori' => 4,
                'nama_produk' => 'Magic Foam / Tire Shine Aerosol 400 ML - DASHOCH',
                'slug' => 'magic-foam-tire-shine-aerosol-400-ml-dashoch',
                'ukuran' => 'KLG',
                'berat' => 450,
                'harga' => 70000,
                'stok' => 50,
                'file' => '10_Magic_Foam___Tire_Shine_Aerosol_400ML.jpg',
                'deskripsi' => 'Busa pembersih dan pengkilap dinding ban mobil maupun motor dalam kemasan aerosol 400 ML. Praktis menghilangkan kotoran sekaligus memberikan kilau hitam basah dan lapisan proteksi karet ban agar tidak mudah getas atau retak.',
                'spesifikasi' => ['Merek' => 'DASHOCH (PT. Gaspro Indonesia Sejahtera)', 'Isi Bersih' => '400 ML', 'Satuan Kemasan' => 'KLG (Kaleng Aerosol)', 'Berat Pengiriman' => '450 gram', 'Aplikasi' => 'Dinding Ban & Karet Kendaraan'],
                'panduan_penggunaan' => "1. Kocok kaleng dengan baik sebelum digunakan.\n2. Semprotkan busa secara merata pada permukaan dinding samping ban dengan jarak 15–20 cm.\n3. Diamkan hingga busa pecah dan kering alami selama ±5 menit tanpa perlu dibilas.",
            ],
            [
                'id_produk' => 11,
                'id_kategori' => 2,
                'nama_produk' => 'Penetrating Oil 150 ML - DASHOCH',
                'slug' => 'penetrating-oil-150-ml-dashoch',
                'ukuran' => 'KLG',
                'berat' => 200,
                'harga' => 35000,
                'stok' => 50,
                'file' => '11_Penetrating_Oil_150ML.jpg',
                'deskripsi' => 'Pelumas penetrasi cepat kemasan ringkas 150 ML yang meresap hingga ke celah sempit ulir baut berkarat, engsel, rantai, maupun komponen mekanis macet serta mengusir kelembapan dan melindungi logam dari korosi.',
                'spesifikasi' => ['Merek' => 'DASHOCH (PT. Gaspro Indonesia Sejahtera)', 'Isi Bersih' => '150 ML', 'Satuan Kemasan' => 'KLG (Kaleng Aerosol)', 'Berat Pengiriman' => '200 gram', 'Aplikasi' => 'Baut Berkarat, Engsel & Mekanis Logam'],
                'panduan_penggunaan' => "1. Kocok kaleng dan arahkan nosel ke bagian baut, mur, atau engsel yang macet.\n2. Semprotkan merata dan diamkan 2–5 menit agar formula menembus lapisan karat sebelum melepas baut.",
            ],
            [
                'id_produk' => 12,
                'id_kategori' => 3,
                'nama_produk' => 'Radiator Coolant Red 4 LTR - DASHOCH',
                'slug' => 'radiator-coolant-red-4-ltr-dashoch',
                'ukuran' => 'GL',
                'berat' => 4200,
                'harga' => 85000,
                'stok' => 50,
                'file' => '12_Radiator_Coolant_Red_4LTR.jpg',
                'deskripsi' => 'Cairan pendingin radiator siap pakai berwarna merah dalam kemasan galon ekonomis 4 Liter (GL). Diformulasikan untuk menstabilkan suhu kerja mesin, menaikkan titik didih sistem pendingin, serta mencegah karat dan kerak pada radiator aluminium maupun besi.',
                'spesifikasi' => ['Merek' => 'DASHOCH (PT. Gaspro Indonesia Sejahtera)', 'Isi Bersih' => '4 LTR (4 Liter)', 'Satuan Kemasan' => 'GL (Galon)', 'Berat Pengiriman' => '4.200 gram', 'Aplikasi' => 'Sistem Radiator Mobil, Truk & Alat Berat'],
                'panduan_penggunaan' => "1. Pastikan mesin dan tutup radiator dalam keadaan dingin total.\n2. Kuras cairan radiator lama hingga bersih, lalu tuangkan langsung Radiator Coolant Red 4 LTR tanpa perlu dicampur air biasa.\n3. Periksa ketinggian tangki reservoir setelah mesin dihidupkan beberapa menit.",
            ],
            [
                'id_produk' => 13,
                'id_kategori' => 2,
                'nama_produk' => 'Rust Remover 250 ML - DASHOCH',
                'slug' => 'rust-remover-250-ml-dashoch',
                'ukuran' => 'BTL',
                'berat' => 300,
                'harga' => 48500,
                'stok' => 50,
                'file' => '13_Rust_Remover_250ML.jpg',
                'deskripsi' => 'Cairan peluruh karat kemasan botol 250 ML yang efektif mengangkat noda oksidasi dan karat membandel pada besi, baja, velg, bagian kolong sasis, dan perkakas bengkel secara bersih dan cepat.',
                'spesifikasi' => ['Merek' => 'DASHOCH (PT. Gaspro Indonesia Sejahtera)', 'Isi Bersih' => '250 ML', 'Satuan Kemasan' => 'BTL (Botol)', 'Berat Pengiriman' => '300 gram', 'Aplikasi' => 'Komponen Besi, Baut & Perkakas Berkarat'],
                'panduan_penggunaan' => "1. Bersihkan lumpur/debu kasar pada permukaan logam.\n2. Oleskan atau rendam bagian berkarat dengan Rust Remover.\n3. Diamkan 5–10 menit, sikat ringan, lalu bilas dengan air dan keringkan sebelum dilapisi pelindung.",
            ],
            [
                'id_produk' => 14,
                'id_kategori' => 4,
                'nama_produk' => 'Snow Wash 400 ML - DASHOCH',
                'slug' => 'snow-wash-400-ml-dashoch',
                'ukuran' => 'KLG',
                'berat' => 450,
                'harga' => 50000,
                'stok' => 50,
                'file' => '14_Snow_Wash_400ML.jpg',
                'deskripsi' => 'Konsentrat shampo cuci salju busa tebal kemasan 400 ML berformula pH seimbang yang aman untuk pernis cat mobil/motor. Mengangkat lumpur jalanan dan debu berminyak secara lembut tanpa mengikis lapisan wax atau coating.',
                'spesifikasi' => ['Merek' => 'DASHOCH (PT. Gaspro Indonesia Sejahtera)', 'Isi Bersih' => '400 ML', 'Satuan Kemasan' => 'KLG (Kaleng)', 'Berat Pengiriman' => '450 gram', 'Aplikasi' => 'Bodi Mobil, Motor & Kaca Kendaraan'],
                'panduan_penggunaan' => "1. Bilas bodi kendaraan dengan air bersih untuk menjatuhkan pasir kasar.\n2. Campurkan Snow Wash dengan air sesuai takaran di tabung foam lance atau ember.\n3. Aplikasikan busa dari atas ke bawah, gosok dengan wash mitt lembut, lalu bilas dan keringkan.",
            ],
            [
                'id_produk' => 15,
                'id_kategori' => 2,
                'nama_produk' => 'Spray Grease 150 ML - DASHOCH',
                'slug' => 'spray-grease-150-ml-dashoch',
                'ukuran' => 'KLG',
                'berat' => 200,
                'harga' => 30000,
                'stok' => 50,
                'file' => '15_Spray_Grease_150ML.jpg',
                'deskripsi' => 'Pelumas gemuk semprot berdaya lekat tinggi dalam kemasan 150 ML. Tahan terhadap tekanan gesekan tinggi, percikan air, dan panas berlebih—ideal untuk engsel pintu mobil, rel jok, pengunci kap, serta gear terbuka.',
                'spesifikasi' => ['Merek' => 'DASHOCH (PT. Gaspro Indonesia Sejahtera)', 'Isi Bersih' => '150 ML', 'Satuan Kemasan' => 'KLG (Kaleng Aerosol)', 'Berat Pengiriman' => '200 gram', 'Aplikasi' => 'Engsel Pintu, Rantai, Rel Jok & Gear'],
                'panduan_penggunaan' => "1. Bersihkan debu lama di area engsel/gear.\n2. Kocok kaleng, lalu semprotkan tipis merata ke titik gesek mekanis.\n3. Gerakkan engsel/komponen agar pelumas melapisi permukaan secara sempurna.",
            ],
            [
                'id_produk' => 16,
                'id_kategori' => 4,
                'nama_produk' => 'Water Spot Remover 300 ML - DASHOCH',
                'slug' => 'water-spot-remover-300-ml-dashoch',
                'ukuran' => 'BTL',
                'berat' => 350,
                'harga' => 59250,
                'stok' => 50,
                'file' => '16_Water_Spot_Remover_300ML.jpg',
                'deskripsi' => 'Cairan penghilang jamur kaca dan bercak kerak mineral air (waterspot) isi 300 ML pada bodi cat maupun kaca kendaraan. Mengembalikan kejernihan pandangan saat berkendara malam hari atau hujan tanpa merusak lapisan kaca.',
                'spesifikasi' => ['Merek' => 'DASHOCH (PT. Gaspro Indonesia Sejahtera)', 'Isi Bersih' => '300 ML', 'Satuan Kemasan' => 'BTL (Botol)', 'Berat Pengiriman' => '350 gram', 'Aplikasi' => 'Kaca Mobil & Permukaan Bodi Berjamur Air'],
                'panduan_penggunaan' => "1. Parkir kendaraan di tempat teduh dan pastikan permukaan kaca bersih serta sejuk.\n2. Teteskan pada kain mikrofiber bersih dan gosok per bagian kecil dengan gerakan memutar.\n3. Segera bilas bersih dengan air dan lap kering.",
            ],
            [
                'id_produk' => 17,
                'id_kategori' => 1,
                'nama_produk' => 'Carburator Cleaner (Throttle) 500 ML - DASHOCH',
                'slug' => 'carburator-cleaner-throttle-500-ml-dashoch',
                'ukuran' => 'KLG',
                'berat' => 550,
                'harga' => 54100,
                'stok' => 50,
                'file' => '17_Carburator_Cleaner__Throttle_500ML.jpg',
                'deskripsi' => 'Cairan semprot pembersih karburator dan throttle body bertekanan tinggi kemasan jumbo 500 ML. Efektif menyingkirkan getah varnish, oli bekas, dan endapan karbon di ventilasi butterfly valve agar putaran idle tetap stabil dan respons gas ringan.',
                'spesifikasi' => ['Merek' => 'DASHOCH (PT. Gaspro Indonesia Sejahtera)', 'Isi Bersih' => '500 ML', 'Satuan Kemasan' => 'KLG (Kaleng Aerosol)', 'Berat Pengiriman' => '550 gram', 'Aplikasi' => 'Throttle Body, Karburator & Choke Valve'],
                'panduan_penggunaan' => "1. Lepaskan saluran selang udara menuju throttle body / karburator.\n2. Semprotkan langsung ke bagian kupu-kupu throttle, spuyer, dan dinding saluran hisap.\n3. Bersihkan residu terlarut dengan kain bersih tanpa merusak sensor elektronik.",
            ],
            [
                'id_produk' => 18,
                'id_kategori' => 5,
                'nama_produk' => 'Water Remover Diesel 200 ML - DASHOCH',
                'slug' => 'water-remover-diesel-200-ml-dashoch',
                'ukuran' => 'KLG',
                'berat' => 250,
                'harga' => 50000,
                'stok' => 50,
                'file' => '18_Water_Remover_Diesel_200ML.jpg',
                'deskripsi' => 'Aditif pengikat dan penghilang kandungan air kondensasi pada tangki bahan bakar diesel kemasan 200 ML. Mencegah karat di jalur pompa injeksi solar, menjaga penyalaan mesin tetap mudah, serta meminimalkan risiko tersumbatnya filter solar.',
                'spesifikasi' => ['Merek' => 'DASHOCH (PT. Gaspro Indonesia Sejahtera)', 'Isi Bersih' => '200 ML', 'Satuan Kemasan' => 'KLG (Kaleng)', 'Berat Pengiriman' => '250 gram', 'Aplikasi' => 'Tangki Solar & Filter Bahan Bakar Diesel'],
                'panduan_penggunaan' => "1. Tuangkan 1 kaleng (200 ML) ke dalam tangki bahan bakar diesel sesaat sebelum pengisian penuh.\n2. Ideal dipakai setiap 1–2 bulan atau saat musim hujan untuk mencegah kondensasi air di dalam tangki.",
            ],
        ];

        DB::transaction(function () use ($categories, $products) {
            foreach ($categories as $cat) {
                Category::firstOrCreate(
                    ['id_kategori' => $cat['id_kategori']],
                    [
                        'nama_kategori' => $cat['nama_kategori'],
                        'slug' => $cat['slug'],
                    ]
                );
            }

            // Hanya upgrade/bersihkan produk lama (bawaan 25 item non-DASHOCH), tanpa menghapus produk custom admin
            $legacyIds = DB::table('products')
                ->where('nama_produk', 'not like', '%DASHOCH%')
                ->where('id_produk', '<=', 25)
                ->pluck('id_produk')
                ->all();

            if (!empty($legacyIds)) {
                DB::table('cart_items')->whereIn('id_produk', $legacyIds)->delete();
                DB::table('wishlists')->whereIn('id_produk', $legacyIds)->delete();
            }

            $legacyOver18 = array_values(array_filter($legacyIds, fn ($id) => (int) $id > 18));
            if (!empty($legacyOver18)) {
                DB::table('order_details')->whereIn('id_produk', $legacyOver18)->update(['id_produk' => 12]);
            }

            foreach ($products as $item) {
                $imagePath = 'products/' . $item['file'];
                $payload = [
                    'id_kategori' => $item['id_kategori'],
                    'nama_produk' => $item['nama_produk'],
                    'slug' => $item['slug'],
                    'ukuran' => $item['ukuran'],
                    'berat' => $item['berat'],
                    'harga' => $item['harga'],
                    'stok' => $item['stok'],
                    'gambar' => $imagePath,
                    'image' => $imagePath,
                    'deskripsi' => $item['deskripsi'],
                    'spesifikasi' => $item['spesifikasi'],
                    'panduan_penggunaan' => $item['panduan_penggunaan'],
                    'status_aktif' => true,
                ];

                $existing = Product::find($item['id_produk']);
                if (!$existing) {
                    Product::create(array_merge(['id_produk' => $item['id_produk']], $payload));
                } elseif (!str_contains((string) $existing->nama_produk, 'DASHOCH')) {
                    $existing->update($payload);
                }
            }

            if (!empty($legacyOver18)) {
                Product::whereIn('id_produk', $legacyOver18)->delete();
            }
        });

        // Pastikan ID berikutnya dimulai dari 19 saat belum ada produk tambahan
        try {
            if ((int) Product::max('id_produk') <= 18) {
                DB::statement('ALTER TABLE products AUTO_INCREMENT = 19');
            }
        } catch (\Throwable $e) {
            // Abaikan jika driver bukan MySQL
        }

        if ($this->command) {
            $this->command->info('✅ Katalog produk resmi DASHOCH terverifikasi idempotent (' . Product::count() . ' produk).');
        }
    }
}
