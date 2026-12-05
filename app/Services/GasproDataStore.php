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
                    ['id' => 1, 'name' => 'Engine Cleaner', 'slug' => 'engine-cleaner', 'product_count' => 6],
                    ['id' => 2, 'name' => 'Brake & Lubricant', 'slug' => 'brake-lubricant', 'product_count' => 6],
                    ['id' => 3, 'name' => 'Coolant & Fluids', 'slug' => 'coolant-fluids', 'product_count' => 4],
                    ['id' => 4, 'name' => 'Car Care & Polish', 'slug' => 'car-care-polish', 'product_count' => 5],
                    ['id' => 5, 'name' => 'Fuel Treatment', 'slug' => 'fuel-treatment', 'product_count' => 4],
                ],
                'products' => [
                    ['id' => 1, 'name' => 'Carburattor Cleaner (500 ml)', 'slug' => 'carburattor-cleaner-500ml', 'category' => 'Engine Cleaner', 'price' => 42000, 'original_price' => 50000, 'stock' => 150, 'size' => '500 ml', 'status' => 'Aktif', 'rating' => 4.9, 'reviews_count' => 184, 'image_icon' => 'fa-spray-can', 'is_best_seller' => true],
                    ['id' => 2, 'name' => 'Rubber Sealent Black (500 ml)', 'slug' => 'rubber-sealent-black-500ml', 'category' => 'Car Care & Polish', 'price' => 55000, 'original_price' => 65000, 'stock' => 120, 'size' => '500 ml', 'status' => 'Aktif', 'rating' => 4.8, 'reviews_count' => 92, 'image_icon' => 'fa-shield-halved', 'is_best_seller' => false],
                    ['id' => 3, 'name' => 'Brake Part Cleaner (500 ml)', 'slug' => 'brake-part-cleaner-500ml', 'category' => 'Brake & Lubricant', 'price' => 48000, 'original_price' => 58000, 'stock' => 200, 'size' => '500 ml', 'status' => 'Aktif', 'rating' => 4.9, 'reviews_count' => 142, 'image_icon' => 'fa-compact-disc', 'is_best_seller' => false],
                    ['id' => 4, 'name' => 'Penetrating Oil 400ml (400 ml)', 'slug' => 'penetrating-oil-400ml', 'category' => 'Brake & Lubricant', 'price' => 45000, 'original_price' => 55000, 'stock' => 300, 'size' => '400 ml', 'status' => 'Aktif', 'rating' => 4.9, 'reviews_count' => 210, 'image_icon' => 'fa-oil-can', 'is_best_seller' => true],
                    ['id' => 5, 'name' => 'Catalitiyc Cleaner (250 ml)', 'slug' => 'catalitiyc-cleaner-250ml', 'category' => 'Engine Cleaner', 'price' => 75000, 'original_price' => 90000, 'stock' => 90, 'size' => '250 ml', 'status' => 'Aktif', 'rating' => 4.8, 'reviews_count' => 76, 'image_icon' => 'fa-gauge-high', 'is_best_seller' => false],
                    ['id' => 6, 'name' => 'All Purpose Silicone (400 ml)', 'slug' => 'all-purpose-silicone-400ml', 'category' => 'Car Care & Polish', 'price' => 48000, 'original_price' => 58000, 'stock' => 160, 'size' => '400 ml', 'status' => 'Aktif', 'rating' => 4.9, 'reviews_count' => 118, 'image_icon' => 'fa-spray-can-sparkles', 'is_best_seller' => false],
                    ['id' => 7, 'name' => 'Air Intake Cleaner Diesel (300 ml)', 'slug' => 'air-intake-cleaner-diesel-300ml', 'category' => 'Engine Cleaner', 'price' => 58000, 'original_price' => 70000, 'stock' => 110, 'size' => '300 ml', 'status' => 'Aktif', 'rating' => 4.8, 'reviews_count' => 85, 'image_icon' => 'fa-wind', 'is_best_seller' => false],
                    ['id' => 8, 'name' => 'AC Cleaner (250 ml)', 'slug' => 'ac-cleaner-250ml', 'category' => 'Car Care & Polish', 'price' => 38000, 'original_price' => 46000, 'stock' => 240, 'size' => '250 ml', 'status' => 'Aktif', 'rating' => 5.0, 'reviews_count' => 195, 'image_icon' => 'fa-snowflake', 'is_best_seller' => true],
                    ['id' => 9, 'name' => 'Anti Tikus (300 ml)', 'slug' => 'anti-tikus-300ml', 'category' => 'Car Care & Polish', 'price' => 52000, 'original_price' => 62000, 'stock' => 180, 'size' => '300 ml', 'status' => 'Aktif', 'rating' => 4.9, 'reviews_count' => 164, 'image_icon' => 'fa-shield-cat', 'is_best_seller' => false],
                    ['id' => 10, 'name' => 'Super Engine Conditioner (300 ml)', 'slug' => 'super-engine-conditioner-300ml', 'category' => 'Engine Cleaner', 'price' => 65000, 'original_price' => 78000, 'stock' => 140, 'size' => '300 ml', 'status' => 'Aktif', 'rating' => 4.9, 'reviews_count' => 134, 'image_icon' => 'fa-fire-flame-curved', 'is_best_seller' => false],
                    ['id' => 11, 'name' => 'Injector Cleaner Gasoline (250 ml)', 'slug' => 'injector-cleaner-gasoline-250ml', 'category' => 'Fuel Treatment', 'price' => 45000, 'original_price' => 55000, 'stock' => 260, 'size' => '250 ml', 'status' => 'Aktif', 'rating' => 5.0, 'reviews_count' => 218, 'image_icon' => 'fa-gas-pump', 'is_best_seller' => true],
                    ['id' => 12, 'name' => 'Water Remover Gasoline (200 ml)', 'slug' => 'water-remover-gasoline-200ml', 'category' => 'Fuel Treatment', 'price' => 35000, 'original_price' => 42000, 'stock' => 150, 'size' => '200 ml', 'status' => 'Aktif', 'rating' => 4.8, 'reviews_count' => 88, 'image_icon' => 'fa-droplet-slash', 'is_best_seller' => false],
                    ['id' => 13, 'name' => 'Injector Cleaner Diesel (250 ml)', 'slug' => 'injector-cleaner-diesel-250ml', 'category' => 'Fuel Treatment', 'price' => 48000, 'original_price' => 58000, 'stock' => 220, 'size' => '250 ml', 'status' => 'Aktif', 'rating' => 4.9, 'reviews_count' => 156, 'image_icon' => 'fa-gas-pump', 'is_best_seller' => false],
                    ['id' => 14, 'name' => 'Engine Flush (250 ml)', 'slug' => 'engine-flush-250ml', 'category' => 'Engine Cleaner', 'price' => 42000, 'original_price' => 50000, 'stock' => 310, 'size' => '250 ml', 'status' => 'Aktif', 'rating' => 4.9, 'reviews_count' => 178, 'image_icon' => 'fa-recycle', 'is_best_seller' => false],
                    ['id' => 15, 'name' => 'Water Remover Diesel (200 ml)', 'slug' => 'water-remover-diesel-200ml', 'category' => 'Fuel Treatment', 'price' => 38000, 'original_price' => 46000, 'stock' => 140, 'size' => '200 ml', 'status' => 'Aktif', 'rating' => 4.8, 'reviews_count' => 94, 'image_icon' => 'fa-droplet-slash', 'is_best_seller' => false],
                    ['id' => 16, 'name' => 'Spray Grease (150 ml)', 'slug' => 'spray-grease-150ml', 'category' => 'Brake & Lubricant', 'price' => 32000, 'original_price' => 39000, 'stock' => 190, 'size' => '150 ml', 'status' => 'Aktif', 'rating' => 4.8, 'reviews_count' => 112, 'image_icon' => 'fa-oil-can', 'is_best_seller' => false],
                    ['id' => 17, 'name' => 'Penetrating Oil 150ml (150 ml)', 'slug' => 'penetrating-oil-150ml', 'category' => 'Brake & Lubricant', 'price' => 28000, 'original_price' => 35000, 'stock' => 210, 'size' => '150 ml', 'status' => 'Aktif', 'rating' => 4.8, 'reviews_count' => 136, 'image_icon' => 'fa-wrench', 'is_best_seller' => false],
                    ['id' => 18, 'name' => 'Brake Fluid DOT4', 'slug' => 'brake-fluid-dot4', 'category' => 'Brake & Lubricant', 'price' => 40000, 'original_price' => 48000, 'stock' => 280, 'size' => '300 ml', 'status' => 'Aktif', 'rating' => 5.0, 'reviews_count' => 182, 'image_icon' => 'fa-bottle-droplet', 'is_best_seller' => false],
                    ['id' => 19, 'name' => 'Carbon Cleaner (250 ml)', 'slug' => 'carbon-cleaner-250ml', 'category' => 'Engine Cleaner', 'price' => 60000, 'original_price' => 72000, 'stock' => 175, 'size' => '250 ml', 'status' => 'Aktif', 'rating' => 4.9, 'reviews_count' => 145, 'image_icon' => 'fa-fire', 'is_best_seller' => false],
                    ['id' => 20, 'name' => 'Wiper Fluid (1 Liter)', 'slug' => 'wiper-fluid-1-liter', 'category' => 'Coolant & Fluids', 'price' => 25000, 'original_price' => 30000, 'stock' => 350, 'size' => '1 Liter', 'status' => 'Aktif', 'rating' => 4.9, 'reviews_count' => 224, 'image_icon' => 'fa-droplet', 'is_best_seller' => false],
                    ['id' => 21, 'name' => 'Radiator Coolant 1 Liter (1 Liter)', 'slug' => 'radiator-coolant-1-liter', 'category' => 'Coolant & Fluids', 'price' => 45000, 'original_price' => 55000, 'stock' => 500, 'size' => '1 Liter', 'status' => 'Aktif', 'rating' => 5.0, 'reviews_count' => 312, 'image_icon' => 'fa-bottle-droplet', 'is_best_seller' => true],
                    ['id' => 22, 'name' => 'Radiator Coolant 4 Liter (4 Liter)', 'slug' => 'radiator-coolant-4-liter', 'category' => 'Coolant & Fluids', 'price' => 165000, 'original_price' => 195000, 'stock' => 180, 'size' => '4 Liter', 'status' => 'Aktif', 'rating' => 5.0, 'reviews_count' => 128, 'image_icon' => 'fa-box-archive', 'is_best_seller' => false],
                    ['id' => 23, 'name' => 'Brake Caliper Grease (50 gr)', 'slug' => 'brake-caliper-grease-50gr', 'category' => 'Brake & Lubricant', 'price' => 25000, 'original_price' => 30000, 'stock' => 220, 'size' => '50 gr', 'status' => 'Aktif', 'rating' => 4.8, 'reviews_count' => 79, 'image_icon' => 'fa-gears', 'is_best_seller' => false],
                    ['id' => 24, 'name' => 'Air Accu Demineralized Water', 'slug' => 'air-accu-demineralized-water', 'category' => 'Coolant & Fluids', 'price' => 15000, 'original_price' => 18000, 'stock' => 400, 'size' => '1 Liter', 'status' => 'Aktif', 'rating' => 4.9, 'reviews_count' => 160, 'image_icon' => 'fa-car-battery', 'is_best_seller' => false],
                    ['id' => 25, 'name' => 'Frista Cabin Cleaner (150 ml)', 'slug' => 'frista-cabin-cleaner-150ml', 'category' => 'Car Care & Polish', 'price' => 35000, 'original_price' => 42000, 'stock' => 200, 'size' => '150 ml', 'status' => 'Aktif', 'rating' => 4.9, 'reviews_count' => 140, 'image_icon' => 'fa-spray-can-sparkles', 'is_best_seller' => false],
                ],
                'orders' => [
                    [
                        'id' => 1,
                        'order_number' => '#GSP-20261107-001',
                        'customer_name' => 'Rizky Pratama',
                        'customer_phone' => '087713624328',
                        'shipping_address' => 'PT. Gaspro Indonesia Sejahtera, Ruko CC, PGA 2 No.27 Blok A1, RT.003/RW.014, Karang Mulya, Kec. Karang Tengah, Kota Tangerang, Banten 15157',
                        'courier' => 'JNE Express',
                        'items_summary' => 'Radiator Coolant 1 Liter (x2), Carburattor Cleaner (x1)',
                        'total_amount' => 132000,
                        'status' => 'Menunggu Verifikasi',
                        'date' => '07 Nov 2026, 11:20 WIB',
                        'payment_proof' => 'struk-transfer-qris.jpg'
                    ],
                ],
                'customers' => [
                    [
                        'id' => 1,
                        'name' => 'Rizky Pratama',
                        'email' => 'rizky.pratama@example.com',
                        'phone' => '087713624328',
                        'address' => 'PT. Gaspro Indonesia Sejahtera, Ruko CC, PGA 2 No.27 Blok A1, RT.003/RW.014, Karang Mulya, Kec. Karang Tengah, Kota Tangerang, Banten 15157',
                        'orders_count' => 8,
                        'total_spend' => 1240000,
                        'tier' => 'Member Gold',
                        'joined_date' => 'Oktober 2026'
                    ],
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
