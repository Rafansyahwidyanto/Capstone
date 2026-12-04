<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Category;

class AdminCategoryController extends Controller
{
    /**
     * Menampilkan daftar kategori langsung dari tabel categories di MySQL.
     */
    public function index()
    {
        $categories = Category::withCount('products')->orderBy('id_kategori', 'asc')->get();
        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Menyimpan kategori baru ke tabel categories.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
        ]);

        $name = trim($request->input('name'));
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;
        while (Category::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        Category::create([
            'nama_kategori' => $name,
            'slug' => $slug,
        ]);

        return redirect()->route('admin.categories.index')->with('success', "Kategori '{$name}' berhasil ditambahkan ke database MySQL!");
    }

    /**
     * Menghapus kategori dari database MySQL.
     */
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $name = $category->nama_kategori;
        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', "Kategori '{$name}' berhasil dihapus dari database MySQL!");
    }
}
