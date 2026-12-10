<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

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
                    ['id' => 1, 'name' => 'Engine Cleaner', 'slug' => 'engine-cleaner', 'product_count' => 4],
                    ['id' => 2, 'name' => 'Brake & Lubricant', 'slug' => 'brake-lubricant', 'product_count' => 4],
                    ['id' => 3, 'name' => 'Coolant & Fluids', 'slug' => 'coolant-fluids', 'product_count' => 1],
                    ['id' => 4, 'name' => 'Car Care & Polish', 'slug' => 'car-care-polish', 'product_count' => 5],
                    ['id' => 5, 'name' => 'Fuel Treatment', 'slug' => 'fuel-treatment', 'product_count' => 4],
                ],
                'products' => [
                    ['id' => 1, 'name' => 'AC Cleaner 250 ML - DASHOCH', 'slug' => 'ac-cleaner-250-ml-dashoch', 'category' => 'Car Care & Polish', 'price' => 75000, 'stock' => 50, 'size' => 'KLG', 'weight' => 300, 'image' => 'products/01_AC_Cleaner_250ML.jpg', 'status' => 'Aktif', 'image_icon' => 'fa-snowflake', 'is_best_seller' => true],
                    ['id' => 2, 'name' => 'Black to Black 100 ML - DASHOCH', 'slug' => 'black-to-black-100-ml-dashoch', 'category' => 'Car Care & Polish', 'price' => 35000, 'stock' => 50, 'size' => 'KLG', 'weight' => 150, 'image' => 'products/02_Black_to_Black_100ML.jpg', 'status' => 'Aktif', 'image_icon' => 'fa-shield-halved', 'is_best_seller' => false],
                    ['id' => 3, 'name' => 'Brake Part Cleaner 500 ML - DASHOCH', 'slug' => 'brake-part-cleaner-500-ml-dashoch', 'category' => 'Brake & Lubricant', 'price' => 60000, 'stock' => 50, 'size' => 'KLG', 'weight' => 550, 'image' => 'products/03_Brake_Part_Cleaner_500ML.jpg', 'status' => 'Aktif', 'image_icon' => 'fa-compact-disc', 'is_best_seller' => false],
                    ['id' => 4, 'name' => 'Catalytic Liquid 250 ML - DASHOCH', 'slug' => 'catalytic-liquid-250-ml-dashoch', 'category' => 'Engine Cleaner', 'price' => 72000, 'stock' => 50, 'size' => 'KLG', 'weight' => 300, 'image' => 'products/04_Catalytic_Liquid_250ML.jpg', 'status' => 'Aktif', 'image_icon' => 'fa-gauge-high', 'is_best_seller' => false],
                    ['id' => 5, 'name' => 'Carbon Cleaner 250 ML - DASHOCH', 'slug' => 'carbon-cleaner-250-ml-dashoch', 'category' => 'Engine Cleaner', 'price' => 35000, 'stock' => 50, 'size' => 'BTL', 'weight' => 300, 'image' => 'products/05_Carbon_Cleaner_250ML.jpg', 'status' => 'Aktif', 'image_icon' => 'fa-fire', 'is_best_seller' => false],
                    ['id' => 6, 'name' => 'Diesel Purging 250 ML - DASHOCH', 'slug' => 'diesel-purging-250-ml-dashoch', 'category' => 'Fuel Treatment', 'price' => 75000, 'stock' => 50, 'size' => 'KLG', 'weight' => 300, 'image' => 'products/06_Diesel_Purging_250ML.jpg', 'status' => 'Aktif', 'image_icon' => 'fa-gas-pump', 'is_best_seller' => false],
                    ['id' => 7, 'name' => 'Engine Flush 250 ML - DASHOCH', 'slug' => 'engine-flush-250-ml-dashoch', 'category' => 'Engine Cleaner', 'price' => 32000, 'stock' => 50, 'size' => 'KLG', 'weight' => 300, 'image' => 'products/07_Engine_Flush_250ML.jpg', 'status' => 'Aktif', 'image_icon' => 'fa-recycle', 'is_best_seller' => false],
                    ['id' => 8, 'name' => 'Fuel Injector Cleaner Diesel 250 ML - DASHOCH', 'slug' => 'fuel-injector-cleaner-diesel-250-ml-dashoch', 'category' => 'Fuel Treatment', 'price' => 51300, 'stock' => 50, 'size' => 'KLG', 'weight' => 300, 'image' => 'products/08_Fuel_Injector_Cleaner_Diesel_250ML.jpg', 'status' => 'Aktif', 'image_icon' => 'fa-gas-pump', 'is_best_seller' => false],
                    ['id' => 9, 'name' => 'Fuel Injector Cleaner Gasoline 250 ML - DASHOCH', 'slug' => 'fuel-injector-cleaner-gasoline-250-ml-dashoch', 'category' => 'Fuel Treatment', 'price' => 51500, 'stock' => 50, 'size' => 'KLG', 'weight' => 300, 'image' => 'products/09_Fuel_Injector_Cleaner_Gasoline_250ML.jpg', 'status' => 'Aktif', 'image_icon' => 'fa-gas-pump', 'is_best_seller' => true],
                    ['id' => 10, 'name' => 'Magic Foam / Tire Shine Aerosol 400 ML - DASHOCH', 'slug' => 'magic-foam-tire-shine-aerosol-400-ml-dashoch', 'category' => 'Car Care & Polish', 'price' => 70000, 'stock' => 50, 'size' => 'KLG', 'weight' => 450, 'image' => 'products/10_Magic_Foam___Tire_Shine_Aerosol_400ML.jpg', 'status' => 'Aktif', 'image_icon' => 'fa-spray-can-sparkles', 'is_best_seller' => false],
                    ['id' => 11, 'name' => 'Penetrating Oil 150 ML - DASHOCH', 'slug' => 'penetrating-oil-150-ml-dashoch', 'category' => 'Brake & Lubricant', 'price' => 35000, 'stock' => 50, 'size' => 'KLG', 'weight' => 200, 'image' => 'products/11_Penetrating_Oil_150ML.jpg', 'status' => 'Aktif', 'image_icon' => 'fa-wrench', 'is_best_seller' => false],
                    ['id' => 12, 'name' => 'Radiator Coolant Red 4 LTR - DASHOCH', 'slug' => 'radiator-coolant-red-4-ltr-dashoch', 'category' => 'Coolant & Fluids', 'price' => 85000, 'stock' => 50, 'size' => 'GL', 'weight' => 4200, 'image' => 'products/12_Radiator_Coolant_Red_4LTR.jpg', 'status' => 'Aktif', 'image_icon' => 'fa-bottle-droplet', 'is_best_seller' => true],
                    ['id' => 13, 'name' => 'Rust Remover 250 ML - DASHOCH', 'slug' => 'rust-remover-250-ml-dashoch', 'category' => 'Brake & Lubricant', 'price' => 48500, 'stock' => 50, 'size' => 'BTL', 'weight' => 300, 'image' => 'products/13_Rust_Remover_250ML.jpg', 'status' => 'Aktif', 'image_icon' => 'fa-spray-can', 'is_best_seller' => false],
                    ['id' => 14, 'name' => 'Snow Wash 400 ML - DASHOCH', 'slug' => 'snow-wash-400-ml-dashoch', 'category' => 'Car Care & Polish', 'price' => 50000, 'stock' => 50, 'size' => 'KLG', 'weight' => 450, 'image' => 'products/14_Snow_Wash_400ML.jpg', 'status' => 'Aktif', 'image_icon' => 'fa-droplet', 'is_best_seller' => false],
                    ['id' => 15, 'name' => 'Spray Grease 150 ML - DASHOCH', 'slug' => 'spray-grease-150-ml-dashoch', 'category' => 'Brake & Lubricant', 'price' => 30000, 'stock' => 50, 'size' => 'KLG', 'weight' => 200, 'image' => 'products/15_Spray_Grease_150ML.jpg', 'status' => 'Aktif', 'image_icon' => 'fa-oil-can', 'is_best_seller' => false],
                    ['id' => 16, 'name' => 'Water Spot Remover 300 ML - DASHOCH', 'slug' => 'water-spot-remover-300-ml-dashoch', 'category' => 'Car Care & Polish', 'price' => 59250, 'stock' => 50, 'size' => 'BTL', 'weight' => 350, 'image' => 'products/16_Water_Spot_Remover_300ML.jpg', 'status' => 'Aktif', 'image_icon' => 'fa-spray-can-sparkles', 'is_best_seller' => false],
                    ['id' => 17, 'name' => 'Carburator Cleaner (Throttle) 500 ML - DASHOCH', 'slug' => 'carburator-cleaner-throttle-500-ml-dashoch', 'category' => 'Engine Cleaner', 'price' => 54100, 'stock' => 50, 'size' => 'KLG', 'weight' => 550, 'image' => 'products/17_Carburator_Cleaner__Throttle_500ML.jpg', 'status' => 'Aktif', 'image_icon' => 'fa-spray-can', 'is_best_seller' => true],
                    ['id' => 18, 'name' => 'Water Remover Diesel 200 ML - DASHOCH', 'slug' => 'water-remover-diesel-200-ml-dashoch', 'category' => 'Fuel Treatment', 'price' => 50000, 'stock' => 50, 'size' => 'KLG', 'weight' => 250, 'image' => 'products/18_Water_Remover_Diesel_200ML.jpg', 'status' => 'Aktif', 'image_icon' => 'fa-droplet-slash', 'is_best_seller' => false],
                ],
                'orders' => [
                    [
                        'id' => 1,
                        'order_number' => '#GSP-20261107-001',
                        'customer_name' => 'Rizky Pratama',
                        'customer_phone' => '087713624328',
                        'shipping_address' => 'PT. Gaspro Indonesia Sejahtera, Ruko CC, PGA 2 No.27 Blok A1, RT.003/RW.014, Karang Mulya, Kec. Karang Tengah, Kota Tangerang, Banten 15157',
                        'courier' => 'JNE Express',
                        'items_summary' => 'Radiator Coolant Red 4 LTR - DASHOCH (x1), Carburator Cleaner (Throttle) 500 ML - DASHOCH (x1)',
                        'total_amount' => 139100,
                        'status' => 'Diproses',
                        'date' => '07 Nov 2026, 11:20 WIB',
                        'payment_proof' => null,
                    ],
                ],
                'customers' => [
                    [
                        'id' => 1,
                        'name' => 'Rizky Pratama',
                        'email' => 'rizky.pratama@example.com',
                        'phone' => '087713624328',
                        'address' => 'PT. Gaspro Indonesia Sejahtera, Ruko CC, PGA 2 No.27 Blok A1, RT.003/RW.014, Karang Mulya, Kec. Karang Tengah, Kota Tangerang, Banten 15157',
                        'orders_count' => 1,
                        'total_spend' => 139100,
                        'tier' => 'Member Gold',
                        'joined_date' => 'Oktober 2026',
                    ],
                ],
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
            if ($p['id'] === $id) {
                return $p;
            }
        }
        return null;
    }

    public static function saveProduct(array $productData): void
    {
        $data = static::all();
        if (isset($productData['id']) && $productData['id'] > 0) {
            foreach ($data['products'] as &$p) {
                if ($p['id'] == $productData['id']) {
                    $p = array_merge($p, $productData);
                    break;
                }
            }
        } else {
            $nextId = 1;
            foreach ($data['products'] as $p) {
                if ($p['id'] >= $nextId) {
                    $nextId = $p['id'] + 1;
                }
            }
            $productData['id'] = $nextId;
            $productData['slug'] = $productData['slug'] ?? Str::slug($productData['name']);
            $productData['image_icon'] = $productData['image_icon'] ?? 'fa-bottle-droplet';
            $data['products'][] = $productData;
        }
        static::saveAll($data);
    }

    public static function deleteProduct(int $id): void
    {
        $data = static::all();
        $data['products'] = array_values(array_filter($data['products'], fn ($p) => $p['id'] != $id));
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
            if ($c['id'] >= $nextId) {
                $nextId = $c['id'] + 1;
            }
        }
        $data['categories'][] = [
            'id' => $nextId,
            'name' => $name,
            'slug' => Str::slug($name),
            'product_count' => 0,
        ];
        static::saveAll($data);
    }

    public static function deleteCategory(int $id): void
    {
        $data = static::all();
        $data['categories'] = array_values(array_filter($data['categories'], fn ($c) => $c['id'] != $id));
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
