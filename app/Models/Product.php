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
        'berat',
        'harga',
        'stok',
        'gambar',
        'image',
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
            'berat'       => 'integer',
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

    // Accessor & Mutator untuk kompatibilitas properti $product->image
    public function getImageAttribute($value)
    {
        return $value ?? $this->gambar;
    }

    public function setImageAttribute($value)
    {
        $this->attributes['image'] = $value;
        $this->attributes['gambar'] = $value;
    }

    public function setGambarAttribute($value)
    {
        $this->attributes['gambar'] = $value;
        if (!isset($this->attributes['image'])) {
            $this->attributes['image'] = $value;
        }
    }

    // Accessor untuk nama produk sebagai $product->name
    public function getNameAttribute()
    {
        return $this->nama_produk;
    }

    // Accessor untuk harga sebagai $product->price
    public function getPriceAttribute()
    {
        return $this->harga;
    }
}
