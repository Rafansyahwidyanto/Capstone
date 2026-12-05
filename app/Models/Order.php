<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';

    protected $primaryKey = 'id_order';

    public $timestamps = false;

    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var list<string>
     */
    protected $fillable = [
        'id_customer',
        'tgl_order',
        'alamat_pengiriman',
        'destination_id',
        'destination_label',
        'kurir_pengiriman',
        'courier',
        'courier_service',
        'etd',
        'shipping_weight',
        'biaya_pengiriman',
        'shipping_cost',
        'no_resi',
        'total_harga',
        'grand_total',
        'payment_proof',
        'bukti_pembayaran',
        'nominal_transfer',
        'catatan_penolakan',
        'tgl_bayar',
        'status_pesanan',
        'midtrans_order_id',
        'snap_token',
        'payment_status',
        'payment_type',
        'paid_at',
    ];

    /**
     * Cast atribut tanggal & nominal desimal.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tgl_order' => 'datetime',
            'tgl_bayar' => 'datetime',
            'paid_at' => 'datetime',
            'biaya_pengiriman' => 'decimal:2',
            'shipping_cost' => 'decimal:2',
            'total_harga' => 'decimal:2',
            'grand_total' => 'decimal:2',
            'nominal_transfer' => 'decimal:2',
        ];
    }

    /**
     * Relasi ke pelanggan pemilik pesanan.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'id_customer', 'id_customer');
    }

    /**
     * Format kode metode pembayaran Midtrans agar mudah dibaca pengguna & admin.
     */
    public static function formatPaymentType(?string $paymentType): string
    {
        $type = strtolower(trim((string) $paymentType));

        return match ($type) {
            'qris' => 'QRIS',
            'gopay' => 'GoPay',
            'shopeepay' => 'ShopeePay',
            'bank_transfer' => 'Transfer Bank / VA',
            'echannel' => 'Mandiri Bill Payment',
            'permata' => 'Permata VA',
            'bca_klikpay' => 'BCA KlikPay',
            'cstore' => 'Gerai Retail (Alfamart / Indomaret)',
            'credit_card' => 'Kartu Kredit / Debit',
            'akulaku' => 'Akulaku PayLater',
            'kredivo' => 'Kredivo',
            '' => 'Midtrans Snap',
            default => strtoupper(str_replace('_', ' ', $type)),
        };
    }
}
