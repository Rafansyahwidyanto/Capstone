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
        Schema::create('b2b_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_customer')->nullable()->index();
            $table->string('nama_perusahaan');
            $table->string('nama_pic');
            $table->string('no_wa');
            $table->string('kategori_produk');
            $table->string('estimasi_volume')->nullable();
            $table->text('catatan')->nullable();
            $table->string('status')->default('pending');
            $table->timestamps();

            $table->foreign('id_customer')->references('id_customer')->on('customers')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('b2b_requests');
    }
};
