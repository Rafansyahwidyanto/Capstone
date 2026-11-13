<?php

namespace App\Services;

use Illuminate\Support\Facades\File;

class GasproDataStore
{
    protected static string $filePath = '';

    protected static function getPath(): string
    {
        if (empty(static::$filePath)) {
            static::$filePath = storage_path('app/gaspro_store.json');
        }
        return static::$filePath;
    }

    public static function init(): array
    {
        $path = static::getPath();
        $dir = dirname($path);
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true, true);
        }

        if (!File::exists($path)) {
            $defaultData = [
                'categories' => [
                    ['id' => 1, 'name' => 'Radiator Coolant', 'slug' => 'radiator-coolant', 'product_count' => 3],
                    ['id' => 2, 'name' => 'Engine Cleaner', 'slug' => 'engine-cleaner', 'product_count' => 1],
                    ['id' => 3, 'name' => 'Car Care & Polish', 'slug' => 'car-care', 'product_count' => 1],
                    ['id' => 4, 'name' => 'Paint Protection', 'slug' => 'paint-protection', 'product_count' => 1],
                ],
                'products' => [
                    [
                        'id' => 1,
                        'name' => 'Gaspro Super Coolant 1L Red Formula',
                        'slug' => 'super-coolant',
                        'category' => 'Radiator Coolant',
                        'price' => 45000,
                        'original_price' => 55000,
                        'stock' => 1240,
                        'size' => '1 Liter',
                        'status' => 'Aktif',
                        'rating' => 4.9,
                        'reviews_count' => 248,
                        'image_icon' => 'fa-bottle-droplet',
                        'is_best_seller' => true
                    ],
                    [
                        'id' => 2,
                        'name' => 'Gaspro Super Coolant 5L Galon',
                        'slug' => 'super-coolant-5l',
                        'category' => 'Radiator Coolant',
                        'price' => 195000,
                        'original_price' => 225000,
                        'stock' => 64,
                        'size' => '5 Liter Galon',
                        'status' => 'Aktif',
                        'rating' => 5.0,
                        'reviews_count' => 64,
                        'image_icon' => 'fa-box-archive',
                        'is_best_seller' => false
                    ],
                    [
                        'id' => 3,
                        'name' => 'Gaspro Engine Degreaser Pro 1L',
                        'slug' => 'engine-degreaser',
                        'category' => 'Engine Cleaner',
                        'price' => 65000,
                        'original_price' => 75000,
                        'stock' => 415,
                        'size' => '1 Liter',
                        'status' => 'Aktif',
                        'rating' => 4.8,
                        'reviews_count' => 112,
                        'image_icon' => 'fa-spray-can',
                        'is_best_seller' => false
                    ],
                    [
                        'id' => 4,
                        'name' => 'Gaspro Wash & Wax Shampoo 1L',
                        'slug' => 'car-shampoo',
                        'category' => 'Car Care & Polish',
                        'price' => 38000,
                        'original_price' => 45000,
                        'stock' => 89,
                        'size' => '1 Liter',
                        'status' => 'Aktif',
                        'rating' => 5.0,
                        'reviews_count' => 89,
                        'image_icon' => 'fa-pump-soap',
                        'is_best_seller' => false
                    ],
                    [
                        'id' => 5,
                        'name' => 'Gaspro Nano Ceramic Quick Coat 250ml',
                        'slug' => 'nano-ceramic',
                        'category' => 'Paint Protection',
                        'price' => 89000,
                        'original_price' => 110000,
                        'stock' => 154,
                        'size' => '250ml',
                        'status' => 'Aktif',
                        'rating' => 4.9,
                        'reviews_count' => 154,
                        'image_icon' => 'fa-wand-magic-sparkles',
                        'is_best_seller' => false
                    ],
                    [
                        'id' => 6,
                        'name' => 'Gaspro Radiator Flush Pro 300ml',
                        'slug' => 'radiator-flush',
                        'category' => 'Radiator Coolant',
                        'price' => 32000,
                        'original_price' => 40000,
                        'stock' => 41,
                        'size' => '300ml',
                        'status' => 'Aktif',
                        'rating' => 4.8,
                        'reviews_count' => 41,
                        'image_icon' => 'fa-filter',
                        'is_best_seller' => false
                    ]
                ],
                'orders' => [
                    [
                        'id' => 1,
                        'order_number' => '#GSP-20261107-001',
                        'customer_name' => 'Rizky Pratama',
                        'customer_phone' => '0812-3456-7890',
                        'shipping_address' => 'Jl. Raya Pajajaran No. 12, Baranangsiang, Kota Bogor',
                        'courier' => 'JNE Express',
                        'items_summary' => 'Super Coolant 1L (x2), Engine Degreaser (x1)',
                        'total_amount' => 160000,
                        'status' => 'Menunggu Verifikasi',
                        'date' => '07 Nov 2026, 11:20 WIB',
                        'payment_proof' => 'struk-transfer-qris.jpg'
                    ],
                    [
                        'id' => 2,
                        'order_number' => '#GSP-20261107-002',
                        'customer_name' => 'Bengkel Sentul Motor',
                        'customer_phone' => '0857-1122-3344',
                        'shipping_address' => 'Jl. Mayor Oking No. 45, Sentul, Bogor',
                        'courier' => 'SiCepat Reguler',
                        'items_summary' => 'Super Coolant 5L Galon (x1)',
                        'total_amount' => 210000,
                        'status' => 'Menunggu Verifikasi',
                        'date' => '07 Nov 2026, 10:45 WIB',
                        'payment_proof' => 'struk-bca-sentul.jpg'
                    ],
                    [
                        'id' => 3,
                        'order_number' => '#GSP-20261025-089',
                        'customer_name' => 'Rizky Pratama',
                        'customer_phone' => '0812-3456-7890',
                        'shipping_address' => 'Jl. Raya Pajajaran No. 12, Baranangsiang, Kota Bogor',
                        'courier' => 'JNE Express',
                        'items_summary' => 'Wash & Wax Shampoo 1L (x1)',
                        'total_amount' => 50000,
                        'status' => 'Selesai',
                        'date' => '25 Okt 2026, 14:10 WIB',
                        'payment_proof' => 'lunas.jpg'
                    ]
                ],
                'customers' => [
                    [
                        'id' => 1,
                        'name' => 'Rizky Pratama',
                        'email' => 'rizky.pratama@example.com',
                        'phone' => '0812-3456-7890',
                        'address' => 'Jl. Raya Pajajaran No. 12, Baranangsiang, Kota Bogor',
                        'orders_count' => 8,
                        'total_spend' => 1240000,
                        'tier' => 'Member Gold',
                        'joined_date' => 'Oktober 2026'
                    ],
                    [
                        'id' => 2,
                        'name' => 'Bengkel Sentul Motor',
                        'email' => 'sentul.motor@gmail.com',
                        'phone' => '0857-1122-3344',
                        'address' => 'Jl. Mayor Oking No. 45, Sentul, Bogor',
                        'orders_count' => 14,
                        'total_spend' => 4850000,
                        'tier' => 'Mitra Bengkel B2B',
                        'joined_date' => 'September 2026'
                    ],
                    [
                        'id' => 3,
                        'name' => 'Hendra Wijaya',
                        'email' => 'hendra.w@yahoo.com',
                        'phone' => '0813-8899-7766',
                        'address' => 'Komp. Galaxy Blok C3 No. 15, Bekasi Barat',
                        'orders_count' => 3,
                        'total_spend' => 280000,
                        'tier' => 'Member Silver',
                        'joined_date' => 'November 2026'
                    ]
                ]
            ];
            File::put($path, json_encode($defaultData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
            return $defaultData;
        }

        $content = File::get($path);
        return json_decode($content, true) ?: [];
    }

    public static function all(): array
    {
        return static::init();
    }

    public static function saveAll(array $data): void
    {
        File::put(static::getPath(), json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
    }

    // Products CRUD
    public static function getProducts(): array
    {
        $data = static::all();
        return $data['products'] ?? [];
    }

    public static function findProduct(int $id): ?array
    {
        $products = static::getProducts();
        foreach ($products as $p) {
            if ($p['id'] === $id) return $p;
        }
        return null;
    }

    public static function saveProduct(array $productData): void
    {
        $data = static::all();
        if (isset($productData['id']) && $productData['id'] > 0) {
            // Update
            foreach ($data['products'] as &$p) {
                if ($p['id'] == $productData['id']) {
                    $p = array_merge($p, $productData);
                    break;
                }
            }
        } else {
            // Insert
            $nextId = 1;
            foreach ($data['products'] as $p) {
                if ($p['id'] >= $nextId) $nextId = $p['id'] + 1;
            }
            $productData['id'] = $nextId;
            $productData['slug'] = $productData['slug'] ?? \Illuminate\Support\Str::slug($productData['name']);
            $productData['rating'] = 5.0;
            $productData['reviews_count'] = 0;
            $productData['image_icon'] = $productData['image_icon'] ?? 'fa-bottle-droplet';
            $data['products'][] = $productData;
        }
        static::saveAll($data);
    }

    public static function deleteProduct(int $id): void
    {
        $data = static::all();
        $data['products'] = array_values(array_filter($data['products'], fn($p) => $p['id'] != $id));
        static::saveAll($data);
    }

    // Categories CRUD
    public static function getCategories(): array
    {
        $data = static::all();
        return $data['categories'] ?? [];
    }

    public static function saveCategory(string $name): void
    {
        $data = static::all();
        $nextId = 1;
        foreach ($data['categories'] as $c) {
            if ($c['id'] >= $nextId) $nextId = $c['id'] + 1;
        }
        $data['categories'][] = [
            'id' => $nextId,
            'name' => $name,
            'slug' => \Illuminate\Support\Str::slug($name),
            'product_count' => 0
        ];
        static::saveAll($data);
    }

    public static function deleteCategory(int $id): void
    {
        $data = static::all();
        $data['categories'] = array_values(array_filter($data['categories'], fn($c) => $c['id'] != $id));
        static::saveAll($data);
    }

    // Orders Management
    public static function getOrders(): array
    {
        $data = static::all();
        return $data['orders'] ?? [];
    }

    public static function updateOrderStatus(int $id, string $status): void
    {
        $data = static::all();
        foreach ($data['orders'] as &$o) {
            if ($o['id'] == $id) {
                $o['status'] = $status;
                break;
            }
        }
        static::saveAll($data);
    }

    // Customers
    public static function getCustomers(): array
    {
        $data = static::all();
        return $data['customers'] ?? [];
    }
}
