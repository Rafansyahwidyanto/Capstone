<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database safely without wiping existing accounts or orders.
     */
    public function run(): void
    {
        if (DB::table('admins')->count() === 0 && DB::table('orders')->count() === 0) {
            $this->call(GasproSeeder::class);
        }

        $this->call(ProductSeeder::class);
    }
}
