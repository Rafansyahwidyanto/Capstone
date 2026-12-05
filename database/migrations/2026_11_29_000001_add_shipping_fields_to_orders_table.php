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
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'courier')) {
                $table->string('courier', 50)->nullable()->after('kurir_pengiriman');
            }
            if (!Schema::hasColumn('orders', 'courier_service')) {
                $table->string('courier_service', 120)->nullable()->after('courier');
            }
            if (!Schema::hasColumn('orders', 'shipping_cost')) {
                $table->decimal('shipping_cost', 12, 2)->default(0)->after('biaya_pengiriman');
            }
            if (!Schema::hasColumn('orders', 'destination_id')) {
                $table->string('destination_id', 50)->nullable()->after('alamat_pengiriman');
            }
            if (!Schema::hasColumn('orders', 'destination_label')) {
                $table->string('destination_label', 255)->nullable()->after('destination_id');
            }
            if (!Schema::hasColumn('orders', 'etd')) {
                $table->string('etd', 80)->nullable()->after('courier_service');
            }
            if (!Schema::hasColumn('orders', 'shipping_weight')) {
                $table->unsignedInteger('shipping_weight')->nullable()->after('etd');
            }
            if (!Schema::hasColumn('orders', 'grand_total')) {
                $table->decimal('grand_total', 12, 2)->nullable()->after('total_harga');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $columns = [
                'courier',
                'courier_service',
                'shipping_cost',
                'destination_id',
                'destination_label',
                'etd',
                'shipping_weight',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('orders', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
