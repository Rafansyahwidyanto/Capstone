<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Tambah kolom size pada cart_items jika belum ada
        if (Schema::hasTable('cart_items') && !Schema::hasColumn('cart_items', 'size')) {
            Schema::table('cart_items', function (Blueprint $table) {
                $table->string('size', 50)->nullable()->default('1 Liter')->after('qty');
            });
        }

        // 2. Buat tabel wishlists jika belum ada
        if (!Schema::hasTable('wishlists')) {
            Schema::create('wishlists', function (Blueprint $table) {
                $table->id('id_wishlist');
                $table->foreignId('id_customer')->constrained('customers', 'id_customer')->cascadeOnDelete();
                $table->foreignId('id_produk')->constrained('products', 'id_produk')->cascadeOnDelete();
                $table->timestamps();

                $table->unique(['id_customer', 'id_produk'], 'uniq_customer_product_wishlist');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('wishlists')) {
            Schema::dropIfExists('wishlists');
        }

        if (Schema::hasTable('cart_items') && Schema::hasColumn('cart_items', 'size')) {
            Schema::table('cart_items', function (Blueprint $table) {
                $table->dropColumn('size');
            });
        }
    }
};
