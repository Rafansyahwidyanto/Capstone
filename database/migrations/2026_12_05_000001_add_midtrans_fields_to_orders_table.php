<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan kolom integrasi Midtrans pada tabel orders & sinkronkan data historis.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'midtrans_order_id')) {
                $table->string('midtrans_order_id', 120)->nullable()->unique()->after('status_pesanan');
            }
            if (!Schema::hasColumn('orders', 'snap_token')) {
                $table->string('snap_token', 255)->nullable()->after('midtrans_order_id');
            }
            if (!Schema::hasColumn('orders', 'payment_status')) {
                $table->string('payment_status', 30)->default('pending')->after('snap_token');
            }
            if (!Schema::hasColumn('orders', 'payment_type')) {
                $table->string('payment_type', 60)->nullable()->after('payment_status');
            }
            if (!Schema::hasColumn('orders', 'paid_at')) {
                $table->timestamp('paid_at')->nullable()->after('payment_type');
            }
        });

        // Sinkronkan status pembayaran data pesanan historis sebelum integrasi Midtrans
        DB::table('orders')
            ->whereNull('midtrans_order_id')
            ->whereIn('status_pesanan', ['Diproses', 'Dikirim', 'Selesai'])
            ->update([
                'payment_status' => 'paid',
                'payment_type' => 'qris',
                'paid_at' => DB::raw('COALESCE(tgl_bayar, tgl_order)'),
            ]);

        DB::table('orders')
            ->whereNull('midtrans_order_id')
            ->whereIn('status_pesanan', ['Dibatalkan', 'Batal'])
            ->update([
                'payment_status' => 'failed',
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            foreach (['paid_at', 'payment_type', 'payment_status', 'snap_token', 'midtrans_order_id'] as $col) {
                if (Schema::hasColumn('orders', $col)) {
                    if ($col === 'midtrans_order_id') {
                        $table->dropUnique(['midtrans_order_id']);
                    }
                    $table->dropColumn($col);
                }
            }
        });
    }
};
