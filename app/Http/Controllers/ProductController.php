<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    /**
     * Menampilkan Katalog Semua Produk Gaspro.
     */
    public function index(Request $request)
    {
        $query = Product::query()->where('status_aktif', 1);

        // Search keyword → kolom: nama_produk
        $search = $request->input('search');
        $query->when($search, fn($q) => $q->where('nama_produk', 'like', "%{$search}%"));

        // Category filter → kolom: id_kategori (via relasi slug di tabel categories)
        $categorySlug = $request->input('category');
        $query->when($categorySlug, function ($q) use ($categorySlug) {
            $q->whereHas('category', fn($c) => $c->where('slug', $categorySlug));
        });

        // Price range → kolom: harga
        $min = $request->input('min_price');
        $max = $request->input('max_price');
        $query->when($min, fn($q) => $q->where('harga', '>=', (float) str_replace('.', '', $min)));
        $query->when($max, fn($q) => $q->where('harga', '<=', (float) str_replace('.', '', $max)));

        // Sorting → kolom: nama_produk, harga, id_produk (sebagai pengganti popularity/created_at)
        $sort = $request->input('sort');
        switch ($sort) {
            case 'price_asc':
                $query->orderBy('harga', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('harga', 'desc');
                break;
            case 'newest':
                $query->orderBy('id_produk', 'desc');
                break;
            default:
                $query->orderBy('stok', 'desc'); // produk stok terbanyak = terpopuler
        }

        $products = $query->with('category')->paginate(12)->withQueryString();
        try {
            $categories = Category::all();
        } catch (\Throwable $e) {
            $categories = collect();
        }

        return view('pages.products', compact('products', 'categories'));
    }

    /**
     * Menampilkan Detail Produk dari database.
     */
    public function show($slug = 'super-coolant')
    {
        // Ambil dari database dulu
        $product = Product::where('slug', $slug)
                          ->where('status_aktif', 1)
                          ->with('category')
                          ->first();

        // Fallback: produk pertama jika slug tidak ditemukan
        if (!$product) {
            $product = Product::where('status_aktif', 1)->with('category')->first();
            $slug    = $product?->slug ?? $slug;
        }

        return view('pages.product-detail', compact('slug', 'product'));
    }
}
