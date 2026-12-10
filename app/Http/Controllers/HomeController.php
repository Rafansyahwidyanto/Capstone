<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    /**
     * Menampilkan Halaman Utama / Beranda Gaspro.
     */
    public function index()
    {
        $featuredProducts = Product::with('category')
            ->where('status_aktif', true)
            ->take(8)
            ->get();

        $categories = Category::all();

        $flagshipProduct = Product::with('category')
            ->whereIn('slug', ['radiator-coolant-red-4-ltr-dashoch', 'ac-cleaner-250-ml-dashoch'])
            ->first() ?? Product::with('category')->where('status_aktif', true)->first();

        return view('pages.home', compact('featuredProducts', 'categories', 'flagshipProduct'));
    }
}
