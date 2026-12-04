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
            if (!Schema::hasColumn('orders', 'payment_proof')) {
                $table->string('payment_proof')->nullable()->after('grand_total');
            }
            if (!Schema::hasColumn('orders', 'bukti_pembayaran')) {
                $table->string('bukti_pembayaran')->nullable()->after('payment_proof');
            }
            if (!Schema::hasColumn('orders', 'nominal_transfer')) {
                $table->decimal('nominal_transfer', 12, 2)->nullable()->after('bukti_pembayaran');
            }
            if (!Schema::hasColumn('orders', 'catatan_penolakan')) {
                $table->text('catatan_penolakan')->nullable()->after('nominal_transfer');
            }
            if (!Schema::hasColumn('orders', 'tgl_bayar')) {
                $table->dateTime('tgl_bayar')->nullable()->after('catatan_penolakan');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $cols = ['payment_proof', 'bukti_pembayaran', 'nominal_transfer', 'catatan_penolakan', 'tgl_bayar'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('orders', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
