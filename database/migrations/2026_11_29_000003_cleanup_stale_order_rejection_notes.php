<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Bersihkan sisa catatan penolakan default pada pesanan yang statusnya
     * sudah dikoreksi oleh admin menjadi non-batal.
     */
    public function up(): void
    {
        $defaultReason = 'Bukti transfer QRIS tidak valid atau dana belum masuk ke rekening Gaspro.';

        $affectedOrderIds = DB::table('orders')
            ->whereNotIn('status_pesanan', ['Dibatalkan', 'Batal'])
            ->where('catatan_penolakan', $defaultReason)
            ->pluck('id_order')
            ->toArray();

        if (!empty($affectedOrderIds)) {
            DB::table('orders')
                ->whereIn('id_order', $affectedOrderIds)
                ->update(['catatan_penolakan' => null]);

            DB::table('payments')
                ->whereIn('id_order', $affectedOrderIds)
                ->where('status_pembayaran', 'Ditolak')
                ->update([
                    'status_pembayaran' => 'Terverifikasi',
                    'catatan_verifikasi' => null,
                ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Data cleanup tidak perlu di-rollback.
    }
};
