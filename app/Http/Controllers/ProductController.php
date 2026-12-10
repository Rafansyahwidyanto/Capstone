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
        $query = Product::with('category')->where('status_aktif', true);

        // Search keyword
        $search = $request->input('search');
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        // Category filter
        $category = $request->input('category');
        if (!empty($category)) {
            if (is_array($category)) {
                $query->whereHas('category', fn($q) => $q->whereIn('slug', $category));
            } else {
                $query->whereHas('category', fn($q) => $q->where('slug', $category));
            }
        }

        // Price range
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');
        if (!empty($minPrice)) {
            $cleanMin = (float) str_replace(['.', ',', ' '], '', $minPrice);
            if ($cleanMin > 0) {
                $query->where('harga', '>=', $cleanMin);
            }
        }
        if (!empty($maxPrice)) {
            $cleanMax = (float) str_replace(['.', ',', ' '], '', $maxPrice);
            if ($cleanMax > 0) {
                $query->where('harga', '<=', $cleanMax);
            }
        }

        // Sorting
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
                $query->orderBy('id_produk', 'asc');
                break;
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::all();

        return view('pages.products', compact('products', 'categories'));
    }

    /**
     * Menampilkan Detail Produk.
     */
    public function show($slug = 'radiator-coolant-red-4-ltr-dashoch')
    {
        // Support legacy aliases to official DASHOCH Radiator Coolant Red 4 LTR
        if (in_array($slug, ['super-coolant', 'radiator-coolant-1-liter', 'radiator-coolant-4-liter'], true)) {
            $product = Product::with('category')
                ->whereIn('slug', ['radiator-coolant-red-4-ltr-dashoch'])
                ->first();
        } else {
            $product = Product::with('category')->where('slug', $slug)->first();
        }

        // Fallback to first product if slug not found
        if (!$product) {
            $product = Product::with('category')->first();
        }

        if (!$product) {
            abort(404, 'Produk tidak ditemukan');
        }

        return view('pages.product-detail', compact('slug', 'product'));
    }
}
