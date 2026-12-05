<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Integrasi 25 Foto Produk GaSPro (Tanpa Rename File) menggunakan updateOrCreate.
     * Tidak menimpa harga produk yang sudah ada di database.
     */
    public function run(): void
    {
        $items = [
            [
                'file'    => '01_Carburator-Cleaner.jpg',
                'name'    => 'GaSPro Carburator Cleaner',
                'keyword' => 'Carburattor',
                'id'      => 1,
            ],
            [
                'file'    => '02_Rubber-Sealent.jpg',
                'name'    => 'GaSPro Rubber Sealant',
                'keyword' => 'Rubber Sealent',
                'id'      => 2,
            ],
            [
                'file'    => '03_Brake-Part-Cleaner.jpg',
                'name'    => 'GaSPro Brake Part Cleaner',
                'keyword' => 'Brake Part Cleaner',
                'id'      => 3,
            ],
            [
                'file'    => '04_Penetrating-Oil-400ml.jpg',
                'name'    => 'GaSPro Penetrating Oil 400ml',
                'keyword' => 'Penetrating Oil 400ml',
                'id'      => 4,
            ],
            [
                'file'    => '05_Catalityc-Cleaner.jpg',
                'name'    => 'GaSPro Catalytic Cleaner',
                'keyword' => 'Catalitiyc Cleaner',
                'id'      => 5,
            ],
            [
                'file'    => '06_All-Purpose-Silicone.jpg',
                'name'    => 'GaSPro All Purpose Silicone',
                'keyword' => 'All Purpose Silicone',
                'id'      => 6,
            ],
            [
                'file'    => '07_Air-Intake-Cleaner-Diesel.jpg',
                'name'    => 'GaSPro Air Intake Cleaner Diesel',
                'keyword' => 'Air Intake Cleaner Diesel',
                'id'      => 7,
            ],
            [
                'file'    => '08_AC-Cleaner.jpg',
                'name'    => 'GaSPro AC Cleaner',
                'keyword' => 'AC Cleaner',
                'id'      => 8,
            ],
            [
                'file'    => '09_Anti-Tikus.jpg',
                'name'    => 'GaSPro Anti Tikus',
                'keyword' => 'Anti Tikus',
                'id'      => 9,
            ],
            [
                'file'    => '10_Super-Engine-Conditioner.jpg',
                'name'    => 'GaSPro Super Engine Conditioner',
                'keyword' => 'Super Engine Conditioner',
                'id'      => 10,
            ],
            [
                'file'    => '11_Injector-Cleaner-Gasoline.jpg',
                'name'    => 'GaSPro Injector Cleaner Gasoline',
                'keyword' => 'Injector Cleaner Gasoline',
                'id'      => 11,
            ],
            [
                'file'    => '12_Water-Remover-Gasoline.jpg',
                'name'    => 'GaSPro Water Remover Gasoline',
                'keyword' => 'Water Remover Gasoline',
                'id'      => 12,
            ],
            [
                'file'    => '13_Injector-Cleaner-Diesel.jpg',
                'name'    => 'GaSPro Injector Cleaner Diesel',
                'keyword' => 'Injector Cleaner Diesel',
                'id'      => 13,
            ],
            [
                'file'    => '14_Engine-Flush.jpg',
                'name'    => 'GaSPro Engine Flush',
                'keyword' => 'Engine Flush',
                'id'      => 14,
            ],
            [
                'file'    => '15_Water-Remover-Diesel.jpg',
                'name'    => 'GaSPro Water Remover Diesel',
                'keyword' => 'Water Remover Diesel',
                'id'      => 15,
            ],
            [
                'file'    => '16_Spray-Grease.jpg',
                'name'    => 'GaSPro Spray Grease',
                'keyword' => 'Spray Grease',
                'id'      => 16,
            ],
            [
                'file'    => '17_Penetrating-Oil-150ml.jpg',
                'name'    => 'GaSPro Penetrating Oil 150ml',
                'keyword' => 'Penetrating Oil 150ml',
                'id'      => 17,
            ],
            [
                'file'    => '18_Brake-Fluid-DOT4.jpg',
                'name'    => 'GaSPro Brake Fluid DOT 4',
                'keyword' => 'Brake Fluid DOT4',
                'id'      => 18,
            ],
            [
                'file'    => '19_Carbon-Cleaner.jpg',
                'name'    => 'GaSPro Carbon Cleaner',
                'keyword' => 'Carbon Cleaner',
                'id'      => 19,
            ],
            [
                'file'    => '20_Wiper-Fluid.jpg',
                'name'    => 'GaSPro Wiper Fluid',
                'keyword' => 'Wiper Fluid',
                'id'      => 20,
            ],
            [
                'file'    => '21_Radiator-Coolant-1L.jpg',
                'name'    => 'GaSPro Radiator Coolant 1L',
                'keyword' => 'Radiator Coolant 1 Liter',
                'id'      => 21,
            ],
            [
                'file'    => '22_Radiator-Coolant-4L.jpg',
                'name'    => 'GaSPro Radiator Coolant 4L',
                'keyword' => 'Radiator Coolant 4 Liter',
                'id'      => 22,
            ],
            [
                'file'    => '23_Brake-Caliper-Grease.jpg',
                'name'    => 'GaSPro Brake Caliper Grease',
                'keyword' => 'Brake Caliper Grease',
                'id'      => 23,
            ],
            [
                'file'    => '24_Air-Accu.jpg',
                'name'    => 'GaSPro Air Accu',
                'keyword' => 'Air Accu',
                'id'      => 24,
            ],
            [
                'file'    => '25_Frista-Cabin-Cleaner.jpg',
                'name'    => 'GaSPro Frista Cabin Cleaner',
                'keyword' => 'Frista Cabin Cleaner',
                'id'      => 25,
            ],
        ];

        foreach ($items as $item) {
            $imagePath = 'products/' . $item['file'];

            // Cari produk berdasarkan id atau nama
            $product = Product::find($item['id']);
            if (!$product) {
                $product = Product::where('nama_produk', 'LIKE', '%' . $item['keyword'] . '%')->first();
            }

            if ($product) {
                // updateOrCreate agar kolom image dan gambar terisi tanpa menimpa harga yang ada
                Product::updateOrCreate(
                    ['id_produk' => $product->id_produk],
                    [
                        'image'  => $imagePath,
                        'gambar' => $imagePath,
                    ]
                );
            }
        }
    }
}
