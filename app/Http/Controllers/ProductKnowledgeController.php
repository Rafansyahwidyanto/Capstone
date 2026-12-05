<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductKnowledgeController extends Controller
{
    /**
     * Menampilkan halaman panduan lengkap Product Knowledge Gaspro.
     * Memuat produk dari MySQL untuk tabel kecocokan kendaraan.
     */
    public function index()
    {
        // Ambil semua produk aktif beserta kategorinya, untuk tabel kompatibilitas
        $products = DB::table('products as p')
            ->leftJoin('categories as c', 'c.id_kategori', '=', 'p.id_kategori')
            ->where('p.status_aktif', 1)
            ->select(
                'p.id_produk',
                'p.nama_produk',
                'p.slug',
                'p.harga',
                'p.image',
                'p.gambar',
                'p.ukuran',
                'c.nama_kategori',
                'c.slug as cat_slug'
            )
            ->orderBy('c.id_kategori')
            ->orderBy('p.nama_produk')
            ->get()
            ->map(function ($p) {
                $rawImg = $p->image ?: ($p->gambar ?: null);
                return [
                    'id'         => $p->id_produk,
                    'name'       => $p->nama_produk,
                    'slug'       => $p->slug,
                    'price'      => (int) $p->harga,
                    'size'       => $p->ukuran,
                    'category'   => $p->nama_kategori ?? 'Umum',
                    'cat_slug'   => $p->cat_slug ?? 'umum',
                    'image_url'  => $rawImg ? asset('storage/' . ltrim(str_replace('storage/', '', $rawImg), '/')) : null,
                    'detail_url' => route('products.show', $p->slug),
                ];
            });

        // Kelompokkan berdasarkan kategori
        $byCategory = $products->groupBy('category');

        return view('pages.product-knowledge', compact('products', 'byCategory'));
    }
}
