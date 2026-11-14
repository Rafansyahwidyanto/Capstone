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
            ['nama_kategori' => 'Radiator Coolant',  'slug' => 'radiator-coolant'],
            ['nama_kategori' => 'Engine Cleaner',    'slug' => 'engine-cleaner'],
            ['nama_kategori' => 'Car Care & Polish', 'slug' => 'car-care-polish'],
            ['nama_kategori' => 'Fuel Treatment',    'slug' => 'fuel-treatment'],
        ]);
        $catIds = DB::table('categories')->pluck('id_kategori', 'slug');

        // ─── 3. PRODUCTS ────────────────────────────────────────────────────────
        DB::table('products')->truncate();
        DB::table('products')->insert([
            [
                'id_kategori'        => $catIds['radiator-coolant'],
                'nama_produk'        => 'Gaspro Super Coolant 1L Red Formula',
                'slug'               => 'super-coolant',
                'ukuran'             => '1 Liter',
                'harga'              => 45000.00,
                'stok'               => 1240,
                'gambar'             => null,
                'deskripsi'          => 'Cairan pendingin radiator premium diformulasikan untuk iklim tropis Indonesia dengan teknologi OAT (Organic Acid Technology). Siap pakai, tidak perlu dicampur air. Mencegah overheat hingga 115°C, melindungi dari karat dan korosi pada aluminium, tembaga, dan kuningan.',
                'spesifikasi'        => json_encode([
                    'Warna'          => 'Fluorescent Merah',
                    'Teknologi'      => 'OAT – Silicate-Free',
                    'Titik Didih'    => '115°C @ 15 psi',
                    'Titik Beku'     => '-15°C',
                    'Masa Pakai'     => '50.000 KM / 2 Tahun',
                ]),
                'panduan_penggunaan' => 'Pastikan mesin dingin. Kuras cairan lama. Tuangkan langsung hingga batas MAX. Jalankan mesin 5-10 menit untuk bleeding udara. Pasang tutup radiator rapat.',
                'status_aktif'       => 1,
            ],
            [
                'id_kategori'        => $catIds['radiator-coolant'],
                'nama_produk'        => 'Gaspro Super Coolant 1L Green Formula',
                'slug'               => 'super-coolant-green',
                'ukuran'             => '1 Liter',
                'harga'              => 45000.00,
                'stok'               => 980,
                'gambar'             => null,
                'deskripsi'          => 'Versi hijau dari Super Coolant Gaspro. Kompatibel dengan kendaraan Jepang dan Korea. Formula OAT yang sama dengan perlindungan antikorosi superior.',
                'spesifikasi'        => json_encode(['Warna' => 'Hijau', 'Teknologi' => 'OAT', 'Masa Pakai' => '50.000 KM']),
                'panduan_penggunaan' => 'Sama dengan Red Formula. Tidak boleh dicampur dengan formula merah.',
                'status_aktif'       => 1,
            ],
            [
                'id_kategori'        => $catIds['radiator-coolant'],
                'nama_produk'        => 'Gaspro Super Coolant 5L Galon Red',
                'slug'               => 'super-coolant-5l',
                'ukuran'             => '5 Liter',
                'harga'              => 195000.00,
                'stok'               => 320,
                'gambar'             => null,
                'deskripsi'          => 'Kemasan galon 5 liter untuk bengkel atau pengguna dengan kebutuhan lebih besar. Hemat hingga 13% dibanding membeli satuan.',
                'spesifikasi'        => json_encode(['Volume' => '5 Liter', 'Warna' => 'Merah', 'Teknologi' => 'OAT']),
                'panduan_penggunaan' => 'Gunakan sesuai panduan kemasan 1L. Simpan di tempat sejuk dan kering.',
                'status_aktif'       => 1,
            ],
            [
                'id_kategori'        => $catIds['engine-cleaner'],
                'nama_produk'        => 'Gaspro Engine Degreaser Pro 1L',
                'slug'               => 'engine-degreaser',
                'ukuran'             => '1 Liter',
                'harga'              => 65000.00,
                'stok'               => 540,
                'gambar'             => null,
                'deskripsi'          => 'Pembersih mesin profesional berbasis water-based yang ampuh mengangkat oli gosong, debu jalan, dan kerak karbon tanpa merusak cat atau karet.',
                'spesifikasi'        => json_encode(['Jenis' => 'Water-Based Degreaser', 'Volume' => '1 Liter', 'pH' => 'Netral']),
                'panduan_penggunaan' => 'Semprotkan pada mesin dingin. Diamkan 5-10 menit. Bilas dengan air bertekanan sedang.',
                'status_aktif'       => 1,
            ],
            [
                'id_kategori'        => $catIds['engine-cleaner'],
                'nama_produk'        => 'Gaspro Radiator Flush 500ml',
                'slug'               => 'radiator-flush',
                'ukuran'             => '500ml',
                'harga'              => 35000.00,
                'stok'               => 760,
                'gambar'             => null,
                'deskripsi'          => 'Formula pembersih sistem pendingin yang menghilangkan kerak mineral, karat, dan endapan lumpur dari dalam radiator sebelum penggantian coolant.',
                'spesifikasi'        => json_encode(['Volume' => '500ml', 'Kandungan' => 'Anti-scale & Rust Remover']),
                'panduan_penggunaan' => 'Tuang ke tangki radiator. Jalankan mesin 10-15 menit. Kuras dan isi coolant baru.',
                'status_aktif'       => 1,
            ],
            [
                'id_kategori'        => $catIds['car-care-polish'],
                'nama_produk'        => 'Gaspro Wash & Wax Shampoo 1L',
                'slug'               => 'wash-wax-shampoo',
                'ukuran'             => '1 Liter',
                'harga'              => 38000.00,
                'stok'               => 890,
                'gambar'             => null,
                'deskripsi'          => 'Sampo cuci mobil 2-in-1 dengan formula Carnauba Wax yang membersihkan sekaligus melapisi cat dengan lapisan kilap pelindung UV.',
                'spesifikasi'        => json_encode(['Volume' => '1 Liter', 'Formula' => 'Carnauba Wax pH-Balanced']),
                'panduan_penggunaan' => 'Encerkan 1:20 dengan air. Cuci menggunakan spons microfiber. Bilas bersih.',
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
                'judul_banner' => 'Promo Akhir Tahun – Diskon 20% Radiator Coolant',
                'gambar_url'   => '/img/banner-promo-1.jpg',
                'status_aktif' => 1,
            ],
            [
                'id_admin'     => $adminId,
                'judul_banner' => 'Peluncuran Produk Baru: Engine Degreaser Pro',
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
                'judul'      => '5 Tanda Mesin Mobil Anda Butuh Engine Degreaser Sekarang',
                'slug'       => '5-tanda-mesin-butuh-engine-degreaser',
                'konten'     => '<p>Mesin yang kotor bukan hanya masalah estetika. Kotoran dan kerak oli yang menumpuk dapat menjadi insulator panas yang berbahaya dan menyebabkan mesin bekerja lebih keras.</p>',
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

        // Order details – 2 produk pertama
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

        $this->command->info('');
        $this->command->info('✅ Gaspro database seeded successfully!');
        $this->command->info('   → ' . DB::table('categories')->count() . ' kategori produk');
        $this->command->info('   → ' . DB::table('products')->count() . ' produk');
        $this->command->info('   → ' . DB::table('customers')->count() . ' customer');
        $this->command->info('   → ' . DB::table('orders')->count() . ' order sample');
        $this->command->info('   → Admin login: admin / admin123');
        $this->command->info('   → Customer login: rizky.pratama@example.com / password123');
    }
}
