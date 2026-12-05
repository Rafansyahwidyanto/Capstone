<?php

namespace App\Http\Controllers;

use App\Services\GasproDataStore;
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
        $query = Product::query();

        // Search keyword
        $search = $request->input('search');
        $query->when($search, fn($q) => $q->where('name', 'like', "%{$search}%"));

        // Category filter (array)
        $categories = $request->input('category');
        $query->when($categories, fn($q) => $q->whereIn('category_slug', $categories));

        // Price range
        $min = $request->input('min_price');
        $max = $request->input('max_price');
        $query->when($min, fn($q) => $q->where('price', '>=', $min));
        $query->when($max, fn($q) => $q->where('price', '<=', $max));

        // Sorting
        $sort = $request->input('sort');
        $query->when($sort, function($q) use ($sort) {
            switch ($sort) {
                case 'price_asc':
                    $q->orderBy('price', 'asc');
                    break;
                case 'price_desc':
                    $q->orderBy('price', 'desc');
                    break;
                case 'newest':
                    $q->orderBy('created_at', 'desc');
                    break;
                default:
                    $q->orderBy('popularity', 'desc');
            }
        });

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::all(); // adjust if you have a service
        return view('pages.products', compact('products', 'categories'));
    }
    }

    /**
     * Menampilkan Detail Produk.
     */
    public function show($slug = 'super-coolant')
    {
        $products = GasproDataStore::getProducts();
        $product = null;
        foreach ($products as $p) {
            if ($p['slug'] === $slug) {
                $product = $p;
                break;
            }
        }
        if (!$product && count($products) > 0) {
            $product = $products[0];
        }
        return view('pages.product-detail', compact('slug', 'product'));
    }
}
