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
            ->whereIn('slug', ['radiator-coolant-1-liter', 'super-coolant'])
            ->first() ?? Product::with('category')->first();

        return view('pages.home', compact('featuredProducts', 'categories', 'flagshipProduct'));
    }
}
