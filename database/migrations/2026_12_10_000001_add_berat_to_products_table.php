<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('products', 'berat')) {
            Schema::table('products', function (Blueprint $table) {
                $table->unsignedInteger('berat')->default(500)->after('ukuran');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('products', 'berat')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('berat');
            });
        }
    }
};
