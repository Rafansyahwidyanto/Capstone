<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class GasproSeeder extends Seeder
{
    public function run(): void
    {
        // Disable FK checks sementara agar truncate aman
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // ─── 1. ADMINS ──────────────────────────────────────────────────────────
        DB::table('admins')->truncate();
        DB::table('admins')->insert([
            [
                'nama'     => 'Super Admin Gaspro',
                'username' => 'admin',
                'password' => Hash::make('admin123'),
            ],
        ]);
        $adminId = DB::table('admins')->value('id_admin');

        // ─── 2. CATEGORIES ──────────────────────────────────────────────────────
        DB::table('categories')->truncate();
        DB::table('categories')->insert([
            ['nama_kategori' => 'Engine Cleaner',    'slug' => 'engine-cleaner'],
            ['nama_kategori' => 'Brake & Lubricant', 'slug' => 'brake-lubricant'],
            ['nama_kategori' => 'Coolant & Fluids',  'slug' => 'coolant-fluids'],
            ['nama_kategori' => 'Car Care & Polish', 'slug' => 'car-care-polish'],
            ['nama_kategori' => 'Fuel Treatment',    'slug' => 'fuel-treatment'],
        ]);
        $catIds = DB::table('categories')->pluck('id_kategori', 'slug');

        // ─── 3. OFFICIAL 25 GASPRO PRODUCTS ─────────────────────────────────────
        DB::table('products')->truncate();
        DB::table('products')->insert([
            // 1. Carburattor Cleaner (500 ml)
            [
                'id_kategori'        => $catIds['engine-cleaner'],
                'nama_produk'        => 'Carburattor Cleaner (500 ml)',
                'slug'               => 'carburattor-cleaner-500ml',
                'ukuran'             => '500 ml',
                'harga'              => 42000.00,
                'stok'               => 150,
                'gambar'             => null,
                'deskripsi'          => 'Membersihkan karburator, injeksi, dan throttle body dari kerak karbon; cepat kering tanpa memengaruhi sensor mesin.',
                'spesifikasi'        => json_encode([
                    'Volume'         => '500 ml',
                    'Aplikasi'       => 'Karburator, Injeksi & Throttle Body',
                    'Formula'        => 'Fast Drying & Sensor Safe',
                    'Manfaat'        => 'Menghilangkan kerak karbon seketika',
                ]),
                'panduan_penggunaan' => 'Semprotkan langsung ke bagian karburator atau throttle body saat mesin mati atau menyala stasioner. Biarkan formula meresap dan menguap.',
                'status_aktif'       => 1,
            ],

            // 2. Rubber Sealent Black (500 ml)
            [
                'id_kategori'        => $catIds['car-care-polish'],
                'nama_produk'        => 'Rubber Sealent Black (500 ml)',
                'slug'               => 'rubber-sealent-black-500ml',
                'ukuran'             => '500 ml',
                'harga'              => 55000.00,
                'stok'               => 120,
                'gambar'             => null,
                'deskripsi'          => 'Solusi cepat mengatasi kebocoran pada mesin maupun atap rumah.',
                'spesifikasi'        => json_encode([
                    'Volume'         => '500 ml',
                    'Warna'          => 'Hitam (Black)',
                    'Ketahanan'      => 'Tahan Panas, Kedap Air & Fleksibel',
                ]),
                'panduan_penggunaan' => 'Bersihkan permukaan dari kotoran dan minyak. Semprotkan secara merata pada area yang bocor dan biarkan mengering sempurna selama 15-30 menit.',
                'status_aktif'       => 1,
            ],

            // 3. Brake Part Cleaner (500 ml)
            [
                'id_kategori'        => $catIds['brake-lubricant'],
                'nama_produk'        => 'Brake Part Cleaner (500 ml)',
                'slug'               => 'brake-part-cleaner-500ml',
                'ukuran'             => '500 ml',
                'harga'              => 48000.00,
                'stok'               => 200,
                'gambar'             => null,
                'deskripsi'          => 'Membersihkan rem kendaraan dari debu dan gemuk untuk memaksimalkan fungsi pengereman.',
                'spesifikasi'        => json_encode([
                    'Volume'         => '500 ml',
                    'Fungsi'         => 'Degreaser Kampas & Piringan Cakram',
                    'Residu'         => 'Bebas Residu (Zero Residue)',
                ]),
                'panduan_penggunaan' => 'Semprotkan secara merata pada cakram, tromol, dan kaliper rem hingga kotoran dan debu luntur. Biarkan mengering alami.',
                'status_aktif'       => 1,
            ],

            // 4. Penetrating Oil 400ml (400 ml)
            [
                'id_kategori'        => $catIds['brake-lubricant'],
                'nama_produk'        => 'Penetrating Oil 400ml (400 ml)',
                'slug'               => 'penetrating-oil-400ml',
                'ukuran'             => '400 ml',
                'harga'              => 45000.00,
                'stok'               => 300,
                'gambar'             => null,
                'deskripsi'          => 'Pelumas anti karat untuk menghilangkan lemak/kotoran pada permukaan metal serta melindungi logam dari korosi.',
                'spesifikasi'        => json_encode([
                    'Volume'         => '400 ml',
                    'Fitur'          => 'Anti Rust & Fast Penetration Action',
                    'Kompatibilitas' => 'Semua Permukaan Logam & Engsel',
                ]),
                'panduan_penggunaan' => 'Semprotkan pada bagian logam berkarat atau mekanisme yang macet. Diamkan 3-5 menit agar cairan meresap sebelum dibuka atau digerakkan.',
                'status_aktif'       => 1,
            ],

            // 5. Catalitiyc Cleaner (250 ml)
            [
                'id_kategori'        => $catIds['engine-cleaner'],
                'nama_produk'        => 'Catalitiyc Cleaner (250 ml)',
                'slug'               => 'catalitiyc-cleaner-250ml',
                'ukuran'             => '250 ml',
                'harga'              => 75000.00,
                'stok'               => 90,
                'gambar'             => null,
                'deskripsi'          => 'Membersihkan catalytic converter agar tarikan mesin lebih enteng dan mengembalikan tenaga serta torsi.',
                'spesifikasi'        => json_encode([
                    'Volume'         => '250 ml',
                    'Fungsi'         => 'Pembersih Sistem Emisi & Knalpot',
                    'Manfaat'        => 'Mengembalikan Torsi & Menurunkan Emisi',
                ]),
                'panduan_penggunaan' => 'Tuangkan ke dalam tangki bensin saat bahan bakar tersisa sekitar 1/4 - 1/2 tangki, lalu kendarai dengan kecepatan bervariasi.',
                'status_aktif'       => 1,
            ],

            // 6. All Purpose Silicone (400 ml)
            [
                'id_kategori'        => $catIds['car-care-polish'],
                'nama_produk'        => 'All Purpose Silicone (400 ml)',
                'slug'               => 'all-purpose-silicone-400ml',
                'ukuran'             => '400 ml',
                'harga'              => 48000.00,
                'stok'               => 160,
                'gambar'             => null,
                'deskripsi'          => 'Membersihkan dan meremajakan permukaan interior, kain, dan karpet secara menyeluruh.',
                'spesifikasi'        => json_encode([
                    'Volume'         => '400 ml',
                    'Bahan'          => 'Silicone Emulsion Premium',
                    'Efek'           => 'Kilau Natural & Pelindung UV Interior',
                ]),
                'panduan_penggunaan' => 'Semprotkan tipis pada permukaan dashboard, trim pintu, atau karet jendela. Ratakan menggunakan kain microfiber kering.',
                'status_aktif'       => 1,
            ],

            // 7. Air Intake Cleaner Diesel (300 ml)
            [
                'id_kategori'        => $catIds['engine-cleaner'],
                'nama_produk'        => 'Air Intake Cleaner Diesel (300 ml)',
                'slug'               => 'air-intake-cleaner-diesel-300ml',
                'ukuran'             => '300 ml',
                'harga'              => 58000.00,
                'stok'               => 110,
                'gambar'             => null,
                'deskripsi'          => 'Menghilangkan endapan berminyak pada air intake diesel tanpa bongkar mesin untuk memulihkan tenaga dan efisiensi BBM.',
                'spesifikasi'        => json_encode([
                    'Volume'         => '300 ml',
                    'Aplikasi'       => 'Sistem Intake Mesin Diesel',
                    'Hasil'          => 'Memulihkan Tenaga & Efisiensi Bahan Bakar',
                ]),
                'panduan_penggunaan' => 'Semprotkan bertahap ke dalam saluran intake udara saat mesin menyala pada putaran RPM sedang (sekitar 1.500 - 2.000 RPM).',
                'status_aktif'       => 1,
            ],

            // 8. AC Cleaner (250 ml)
            [
                'id_kategori'        => $catIds['car-care-polish'],
                'nama_produk'        => 'AC Cleaner (250 ml)',
                'slug'               => 'ac-cleaner-250ml',
                'ukuran'             => '250 ml',
                'harga'              => 38000.00,
                'stok'               => 240,
                'gambar'             => null,
                'deskripsi'          => 'Pembersih AC kendaraan dan rumah yang membunuh bakteri, menghilangkan bau, dan menyegarkan udara.',
                'spesifikasi'        => json_encode([
                    'Volume'         => '250 ml',
                    'Aroma'          => 'Fresh Lemon Breeze',
                    'Khasiat'        => 'Anti Bakteri, Anti Jamur & Deodorizer',
                ]),
                'panduan_penggunaan' => 'Matikan AC kendaraan, semprotkan selang aplikator ke kisi-kisi ventilasi AC. Diamkan 10 menit, lalu nyalakan AC pada kecepatan kipas maksimum.',
                'status_aktif'       => 1,
            ],

            // 9. Anti Tikus (300 ml)
            [
                'id_kategori'        => $catIds['car-care-polish'],
                'nama_produk'        => 'Anti Tikus (300 ml)',
                'slug'               => 'anti-tikus-300ml',
                'ukuran'             => '300 ml',
                'harga'              => 52000.00,
                'stok'               => 180,
                'gambar'             => null,
                'deskripsi'          => 'Mengusir tikus pada kendaraan dan rumah dengan efek panas pada telapak kaki tikus serta menghilangkan jejaknya.',
                'spesifikasi'        => json_encode([
                    'Volume'         => '300 ml',
                    'Formula'        => 'Natural Repellent & Heat Effect',
                    'Daya Tahan'     => 'Hingga 1 Bulan Perlindungan',
                ]),
                'panduan_penggunaan' => 'Bersihkan area ruang mesin dari kotoran, semprotkan secara merata pada kabel dan sudut ruang mesin saat mesin dingin.',
                'status_aktif'       => 1,
            ],

            // 10. Super Engine Conditioner (300 ml)
            [
                'id_kategori'        => $catIds['engine-cleaner'],
                'nama_produk'        => 'Super Engine Conditioner (300 ml)',
                'slug'               => 'super-engine-conditioner-300ml',
                'ukuran'             => '300 ml',
                'harga'              => 65000.00,
                'stok'               => 140,
                'gambar'             => null,
                'deskripsi'          => 'Merontokkan kerak karbon sisa pembakaran agar pembakaran lebih sempurna dan performa mesin kembali optimal.',
                'spesifikasi'        => json_encode([
                    'Volume'         => '300 ml',
                    'Bentuk'         => 'Foam Busa Aktif',
                    'Target'         => 'Ruang Bakar, Klep & Piston',
                ]),
                'panduan_penggunaan' => 'Semprotkan via lubang busi atau saluran intake, diamkan 10-15 menit agar busa merontokkan kerak karbon, kemudian nyalakan mesin.',
                'status_aktif'       => 1,
            ],

            // 11. Injector Cleaner Gasoline (250 ml)
            [
                'id_kategori'        => $catIds['fuel-treatment'],
                'nama_produk'        => 'Injector Cleaner Gasoline (250 ml)',
                'slug'               => 'injector-cleaner-gasoline-250ml',
                'ukuran'             => '250 ml',
                'harga'              => 45000.00,
                'stok'               => 260,
                'gambar'             => null,
                'deskripsi'          => 'Membersihkan kerak karbon pada injektor mesin bensin, meningkatkan tenaga, dan mengurangi emisi gas.',
                'spesifikasi'        => json_encode([
                    'Volume'         => '250 ml',
                    'Kompatibilitas' => 'Semua Mesin Bensin (EFI/GDI/Karburator)',
                    'Rasio'          => '1 Botol untuk 40-50 Liter Bensin',
                ]),
                'panduan_penggunaan' => 'Tuangkan 1 botol ke dalam tangki bensin sesaat sebelum pengisian bahan bakar penuh di SPBU.',
                'status_aktif'       => 1,
            ],

            // 12. Water Remover Gasoline (200 ml)
            [
                'id_kategori'        => $catIds['fuel-treatment'],
                'nama_produk'        => 'Water Remover Gasoline (200 ml)',
                'slug'               => 'water-remover-gasoline-200ml',
                'ukuran'             => '200 ml',
                'harga'              => 35000.00,
                'stok'               => 150,
                'gambar'             => null,
                'deskripsi'          => 'Menghilangkan kadar air di dalam tangki BBM bensin untuk mencegah karat.',
                'spesifikasi'        => json_encode([
                    'Volume'         => '200 ml',
                    'Aksi'           => 'Water Absorber & Anti Condensation',
                    'Manfaat'        => 'Mencegah Karat Tangki & Brebet',
                ]),
                'panduan_penggunaan' => 'Tuangkan seluruh isi botol ke dalam tangki bahan bakar bensin minimal setiap 5.000 KM atau saat musim hujan.',
                'status_aktif'       => 1,
            ],

            // 13. Injector Cleaner Diesel (250 ml)
            [
                'id_kategori'        => $catIds['fuel-treatment'],
                'nama_produk'        => 'Injector Cleaner Diesel (250 ml)',
                'slug'               => 'injector-cleaner-diesel-250ml',
                'ukuran'             => '250 ml',
                'harga'              => 48000.00,
                'stok'               => 220,
                'gambar'             => null,
                'deskripsi'          => 'Merontokkan kerak karbon pada sistem injeksi diesel untuk pembakaran lebih sempurna.',
                'spesifikasi'        => json_encode([
                    'Volume'         => '250 ml',
                    'Mesin'          => 'Diesel Common Rail & Konvensional',
                    'Fungsi'         => 'Membersihkan Nozzle & Cegah Asap Pekat',
                ]),
                'panduan_penggunaan' => 'Tuang 1 botol ke dalam tangki solar saat pengisian penuh. Gunakan secara teratur setiap 5.000 KM.',
                'status_aktif'       => 1,
            ],

            // 14. Engine Flush (250 ml)
            [
                'id_kategori'        => $catIds['engine-cleaner'],
                'nama_produk'        => 'Engine Flush (250 ml)',
                'slug'               => 'engine-flush-250ml',
                'ukuran'             => '250 ml',
                'harga'              => 42000.00,
                'stok'               => 310,
                'gambar'             => null,
                'deskripsi'          => 'Menetralisir asam penyebab karat pada oli dan merontokkan deposit di ruang mesin.',
                'spesifikasi'        => json_encode([
                    'Volume'         => '250 ml',
                    'Waktu Reaksi'   => '10-15 Menit',
                    'Kompatibel'     => 'Semua Tipe Oli Mesin Bensin & Diesel',
                ]),
                'panduan_penggunaan' => 'Tuangkan ke dalam oli mesin lama sebelum kuras oli. Hidupkan mesin stasioner selama 10-15 menit, lalu buang oli lama dan ganti filter oli.',
                'status_aktif'       => 1,
            ],

            // 15. Water Remover Diesel (200 ml)
            [
                'id_kategori'        => $catIds['fuel-treatment'],
                'nama_produk'        => 'Water Remover Diesel (200 ml)',
                'slug'               => 'water-remover-diesel-200ml',
                'ukuran'             => '200 ml',
                'harga'              => 38000.00,
                'stok'               => 140,
                'gambar'             => null,
                'deskripsi'          => 'Menghilangkan kadar dan endapan air dari solar di tangki BBM untuk mencegah kondensasi dan melindungi mesin.',
                'spesifikasi'        => json_encode([
                    'Volume'         => '200 ml',
                    'Teknologi'      => 'Demulsifier Solar & Bio Solar B35',
                    'Perlindungan'   => 'Melindungi Pompa Injeksi dari Korosi',
                ]),
                'panduan_penggunaan' => 'Tuangkan ke tangki bahan bakar diesel untuk mengikat molekul air agar terbakar aman di ruang mesin.',
                'status_aktif'       => 1,
            ],

            // 16. Spray Grease (150 ml)
            [
                'id_kategori'        => $catIds['brake-lubricant'],
                'nama_produk'        => 'Spray Grease (150 ml)',
                'slug'               => 'spray-grease-150ml',
                'ukuran'             => '150 ml',
                'harga'              => 32000.00,
                'stok'               => 190,
                'gambar'             => null,
                'deskripsi'          => 'Pelumas serbaguna berdaya resap tinggi yang tahan air dan melindungi part dari korosi.',
                'spesifikasi'        => json_encode([
                    'Volume'         => '150 ml',
                    'Tipe'           => 'Lithium Complex Spray Grease',
                    'Ketahanan'      => 'Waterproof & High Pressure Load',
                ]),
                'panduan_penggunaan' => 'Kocok kaleng sebelum pakai. Semprotkan pada engsel pintu, rantai, gir, dan komponen mekanikal bergerak lainnya.',
                'status_aktif'       => 1,
            ],

            // 17. Penetrating Oil 150ml (150 ml)
            [
                'id_kategori'        => $catIds['brake-lubricant'],
                'nama_produk'        => 'Penetrating Oil 150ml (150 ml)',
                'slug'               => 'penetrating-oil-150ml',
                'ukuran'             => '150 ml',
                'harga'              => 28000.00,
                'stok'               => 210,
                'gambar'             => null,
                'deskripsi'          => 'Pelumas efektif untuk melepas baut dan mur yang macet serta mengubah karat menjadi cairan.',
                'spesifikasi'        => json_encode([
                    'Volume'         => '150 ml',
                    'Kemasan'        => 'Handy Portable Can',
                    'Keunggulan'     => 'Daya Penetrasi Kilat & Anti Karat',
                ]),
                'panduan_penggunaan' => 'Semprotkan langsung ke ulir baut atau mur yang berkarat atau macet. Tunggu 2-3 menit lalu putar perlahan.',
                'status_aktif'       => 1,
            ],

            // 18. Brake Fluid DOT4
            [
                'id_kategori'        => $catIds['brake-lubricant'],
                'nama_produk'        => 'Brake Fluid DOT4',
                'slug'               => 'brake-fluid-dot4',
                'ukuran'             => '300 ml',
                'harga'              => 40000.00,
                'stok'               => 280,
                'gambar'             => null,
                'deskripsi'          => 'Cairan rem dan kopling untuk pengereman ekstrem agar komponen lebih awet.',
                'spesifikasi'        => json_encode([
                    'Volume'         => '300 ml',
                    'Standar'        => 'FMVSS 116 DOT 4 & SAE J1704',
                    'Titik Didih'    => 'Min 230°C (Dry Boiling Point)',
                ]),
                'panduan_penggunaan' => 'Kuras dan isi cairan rem pada master rem kendaraan sesuai petunjuk buku manual servis berkala pabrikan.',
                'status_aktif'       => 1,
            ],

            // 19. Carbon Cleaner (250 ml)
            [
                'id_kategori'        => $catIds['engine-cleaner'],
                'nama_produk'        => 'Carbon Cleaner (250 ml)',
                'slug'               => 'carbon-cleaner-250ml',
                'ukuran'             => '250 ml',
                'harga'              => 60000.00,
                'stok'               => 175,
                'gambar'             => null,
                'deskripsi'          => 'Menghilangkan kerak karbon membandel pada ruang bakar agar tenaga mesin maksimal.',
                'spesifikasi'        => json_encode([
                    'Volume'         => '250 ml',
                    'Formula'        => 'Heavy Duty Carbon Dissolver',
                    'Hasil'          => 'Membersihkan Kepala Piston & Ring',
                ]),
                'panduan_penggunaan' => 'Masukkan cairan lewat lubang busi ke ruang bakar dalam keadaan mesin hangat. Diamkan 15 menit, lalu sedot cairan sisa sebelum pasang busi kembali.',
                'status_aktif'       => 1,
            ],

            // 20. Wiper Fluid (1 Liter)
            [
                'id_kategori'        => $catIds['coolant-fluids'],
                'nama_produk'        => 'Wiper Fluid (1 Liter)',
                'slug'               => 'wiper-fluid-1-liter',
                'ukuran'             => '1 Liter',
                'harga'              => 25000.00,
                'stok'               => 350,
                'gambar'             => null,
                'deskripsi'          => 'Pembersih kaca kendaraan dari kotoran dan endapan lemak asap agar bebas pandang serta membuat air hujan mudah mengalir.',
                'spesifikasi'        => json_encode([
                    'Volume'         => '1 Liter',
                    'Formula'        => 'Efek Daun Talas & Anti Jamur Kaca',
                    'Tipe'           => 'Siap Pakai (Ready to Use)',
                ]),
                'panduan_penggunaan' => 'Tuangkan langsung ke dalam tabung reservoir air wiper mobil tanpa perlu diencerkan air sumur.',
                'status_aktif'       => 1,
            ],

            // 21. Radiator Coolant 1 Liter (1 Liter)
            [
                'id_kategori'        => $catIds['coolant-fluids'],
                'nama_produk'        => 'Radiator Coolant 1 Liter (1 Liter)',
                'slug'               => 'radiator-coolant-1-liter',
                'ukuran'             => '1 Liter',
                'harga'              => 45000.00,
                'stok'               => 500,
                'gambar'             => null,
                'deskripsi'          => 'Cairan pendingin mesin dengan formula Anti Rust, Anti Boil, Anti Foam, dan Direct Cool (DCF).',
                'spesifikasi'        => json_encode([
                    'Volume'         => '1 Liter',
                    'Warna'          => 'Fluorescent Red / Green',
                    'Titik Didih'    => '115°C @ 15 psi',
                    'Teknologi'      => 'Direct Cool Formula (DCF)',
                    'Masa Pakai'     => '50.000 KM / 2 Tahun',
                ]),
                'panduan_penggunaan' => 'Pastikan mesin dingin. Kuras cairan lama. Tuangkan langsung ke radiator dan tangki cadangan (reservoir) sampai batas MAX.',
                'status_aktif'       => 1,
            ],

            // 22. Radiator Coolant 4 Liter (4 Liter)
            [
                'id_kategori'        => $catIds['coolant-fluids'],
                'nama_produk'        => 'Radiator Coolant 4 Liter (4 Liter)',
                'slug'               => 'radiator-coolant-4-liter',
                'ukuran'             => '4 Liter',
                'harga'              => 165000.00,
                'stok'               => 180,
                'gambar'             => null,
                'deskripsi'          => 'Cairan pendingin mesin kemasan galon 4L dengan formula DCF untuk negara tropis.',
                'spesifikasi'        => json_encode([
                    'Volume'         => '4 Liter (Galon)',
                    'Formula'        => 'DCF Tropical Climate Ready',
                    'Manfaat'        => 'Hemat untuk Pengisian Total Radiator Mobil',
                ]),
                'panduan_penggunaan' => 'Sangat cocok untuk pengisian total sistem pendingin mobil keluarga atau armada niaga. Siap pakai tanpa campur air.',
                'status_aktif'       => 1,
            ],

            // 23. Brake Caliper Grease (50 gr)
            [
                'id_kategori'        => $catIds['brake-lubricant'],
                'nama_produk'        => 'Brake Caliper Grease (50 gr)',
                'slug'               => 'brake-caliper-grease-50gr',
                'ukuran'             => '50 gr',
                'harga'              => 25000.00,
                'stok'               => 220,
                'gambar'             => null,
                'deskripsi'          => 'Pelumas khusus untuk caliper dan sistem rem cakram kendaraan berteknologi tinggi.',
                'spesifikasi'        => json_encode([
                    'Berat'          => '50 gr',
                    'Bahan'          => 'Synthetic High Temperature Silicone',
                    'Suhu Kerja'     => 'Tahan Suhu Ekstrem Hingga 260°C',
                ]),
                'panduan_penggunaan' => 'Oleskan tipis pada pin kaliper, backing plate kampas rem, dan hardware rem saat servis berkala. Hindari terkena permukaan gesek kampas/cakram.',
                'status_aktif'       => 1,
            ],

            // 24. Air Accu Demineralized Water
            [
                'id_kategori'        => $catIds['coolant-fluids'],
                'nama_produk'        => 'Air Accu Demineralized Water',
                'slug'               => 'air-accu-demineralized-water',
                'ukuran'             => '1 Liter',
                'harga'              => 15000.00,
                'stok'               => 400,
                'gambar'             => null,
                'deskripsi'          => 'Air demineralisasi untuk aki basah yang menjaga kondisi pelat sel tanpa memengaruhi kandungan elektrolit.',
                'spesifikasi'        => json_encode([
                    'Volume'         => '1 Liter',
                    'Tipe'           => 'Air Demineralisasi Murni (Tutup Biru)',
                    'Mineral'        => '0 ppm (Bebas Mineral Logam Berat)',
                ]),
                'panduan_penggunaan' => 'Tambahkan ke tiap sel aki basah hingga mencapai batas UPPER LEVEL secara berkala setiap bulan.',
                'status_aktif'       => 1,
            ],

            // 25. Frista Cabin Cleaner (150 ml)
            [
                'id_kategori'        => $catIds['car-care-polish'],
                'nama_produk'        => 'Frista Cabin Cleaner (150 ml)',
                'slug'               => 'frista-cabin-cleaner-150ml',
                'ukuran'             => '150 ml',
                'harga'              => 35000.00,
                'stok'               => 200,
                'gambar'             => null,
                'deskripsi'          => 'Penyegar dan pengharum udara kabin kendaraan/ruangan yang menetralisir udara serta membunuh kuman dan bakteri.',
                'spesifikasi'        => json_encode([
                    'Volume'         => '150 ml',
                    'Sistem'         => 'Total Release Fogging Spray',
                    'Aroma'          => 'Fresh Pine & Refreshing Mint',
                ]),
                'panduan_penggunaan' => 'Hidupkan mesin dan AC pada mode resirkulasi kabin kecepatan maksimal. Tekan katup botol hingga mengunci di tengah kabin. Tutup semua pintu selama 10 menit.',
                'status_aktif'       => 1,
            ],
        ]);

        // ─── 4. CUSTOMERS ───────────────────────────────────────────────────────
        DB::table('customers')->truncate();
        DB::table('customers')->insert([
            [
                'nama'    => 'Rizky Pratama',
                'email'   => 'rizky.pratama@example.com',
                'password'=> Hash::make('password123'),
                'no_telp' => '081234567890',
                'alamat'  => 'Jl. Raya Pajajaran No. 12, Baranangsiang, Kec. Bogor Timur, Kota Bogor, Jawa Barat 16143',
            ],
            [
                'nama'    => 'Siti Rahayu',
                'email'   => 'siti.rahayu@example.com',
                'password'=> Hash::make('password123'),
                'no_telp' => '085678901234',
                'alamat'  => 'Jl. Merdeka No. 5, Bandung, Jawa Barat 40111',
            ],
        ]);
        $customerId = DB::table('customers')->value('id_customer');

        // ─── 5. BANNERS ─────────────────────────────────────────────────────────
        DB::table('banners')->truncate();
        DB::table('banners')->insert([
            [
                'id_admin'     => $adminId,
                'judul_banner' => 'Promo Spesial GaSPro – Formulasi Chemical Otomotif Terpercaya',
                'gambar_url'   => '/img/banner-promo-1.jpg',
                'status_aktif' => 1,
            ],
            [
                'id_admin'     => $adminId,
                'judul_banner' => '18 Produk Resmi DASHOCH PT. Gaspro Indonesia Sejahtera Siap Kirim',
                'gambar_url'   => '/img/banner-launch.jpg',
                'status_aktif' => 1,
            ],
        ]);

        // ─── 6. ARTICLES ────────────────────────────────────────────────────────
        DB::table('articles')->truncate();
        DB::table('articles')->insert([
            [
                'id_admin'   => $adminId,
                'judul'      => 'Kenapa Radiator Coolant Harus Diganti Setiap 2 Tahun?',
                'slug'       => 'kenapa-radiator-coolant-harus-diganti',
                'konten'     => '<p>Cairan radiator bekerja keras menjaga suhu mesin agar tetap optimal. Seiring waktu, formula aditif di dalamnya akan terdegradasi dan tidak mampu lagi mencegah korosi pada komponen logam sistem pendingin.</p>',
                'gambar'     => null,
                'tgl_terbit' => now(),
            ],
            [
                'id_admin'   => $adminId,
                'judul'      => 'Tips Perawatan Ruang Bakar dan Injektor Mobil Berkala',
                'slug'       => 'tips-perawatan-ruang-bakar-injektor',
                'konten'     => '<p>Kotoran dan kerak karbon yang menumpuk di injektor serta ruang bakar dapat menurunkan tenaga dan membuat konsumsi BBM boros. Gunakan Injector Cleaner dan Carbon Cleaner secara rutin.</p>',
                'gambar'     => null,
                'tgl_terbit' => now(),
            ],
        ]);

        // ─── 7. ORDERS (sample data) ─────────────────────────────────────────────
        DB::table('payments')->truncate();
        DB::table('order_details')->truncate();
        DB::table('orders')->truncate();

        $orderId = DB::table('orders')->insertGetId([
            'id_customer'       => $customerId,
            'tgl_order'         => now(),
            'alamat_pengiriman' => 'Jl. Raya Pajajaran No. 12, Baranangsiang, Kota Bogor, Jawa Barat 16143',
            'kurir_pengiriman'  => 'JNE',
            'biaya_pengiriman'  => 15000.00,
            'no_resi'           => null,
            'total_harga'       => 160000.00,
            'status_pesanan'    => 'Menunggu Pembayaran',
        ]);

        // Order details – 2 produk sample
        $firstTwoProducts = DB::table('products')->limit(2)->get();
        foreach ($firstTwoProducts as $p) {
            DB::table('order_details')->insert([
                'id_order'    => $orderId,
                'id_produk'   => $p->id_produk,
                'qty'         => 1,
                'harga_satuan'=> $p->harga,
                'subtotal'    => $p->harga,
            ]);
        }

        // Payment record
        DB::table('payments')->insert([
            'id_order'             => $orderId,
            'id_admin'             => null,
            'metode_pembayaran'    => 'QRIS',
            'jumlah_bayar'         => 160000.00,
            'bukti_pembayaran'     => null,
            'status_pembayaran'    => 'Menunggu Verifikasi',
            'catatan_verifikasi'   => null,
            'tgl_upload'           => null,
            'tgl_verifikasi'       => null,
        ]);

        // Re-enable FK checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        if ($this->command) {
            $this->command->info('');
            $this->command->info('✅ Gaspro database seeded successfully with 18 official DASHOCH products!');
            $this->command->info('   → ' . DB::table('categories')->count() . ' kategori produk');
            $this->command->info('   → ' . DB::table('products')->count() . ' produk resmi');
            $this->command->info('   → ' . DB::table('customers')->count() . ' customer');
            $this->command->info('   → Admin login: admin / admin123');
        }
    }
}
