<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table      = 'products';
    protected $primaryKey = 'id_produk';
    public $timestamps = false;

    protected $fillable = [
        'id_kategori',
        'nama_produk',
        'slug',
        'ukuran',
        'harga',
        'stok',
        'gambar',
        'deskripsi',
        'spesifikasi',
        'panduan_penggunaan',
        'status_aktif',
    ];

    protected function casts(): array
    {
        return [
            'harga'       => 'decimal:2',
            'stok'        => 'integer',
            'status_aktif'=> 'boolean',
            'spesifikasi' => 'array',
        ];
    }

    // Relasi ke Category
    public function category()
    {
        return $this->belongsTo(Category::class, 'id_kategori', 'id_kategori');
    }

    // Relasi ke OrderDetails
    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class, 'id_produk', 'id_produk');
    }
}
