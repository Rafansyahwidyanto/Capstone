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
        Schema::create('orders', function (Blueprint $table) {
            $table->id('id_order');
            $table->foreignId('id_customer')->constrained('customers', 'id_customer')->cascadeOnDelete();
            $table->dateTime('tgl_order');
            $table->text('alamat_pengiriman');
            $table->string('kurir_pengiriman');
            $table->decimal('biaya_pengiriman', 12, 2)->default(0);
            $table->string('no_resi')->nullable();
            $table->decimal('total_harga', 12, 2);
            $table->string('status_pesanan')->default('Menunggu Pembayaran');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
