<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Product;
use App\Models\Category;

class AdminProductController extends Controller
{
    /**
     * Menampilkan daftar produk langsung dari database MySQL.
     */
    public function index()
    {
        $products = Product::with('category')
            ->orderBy('id_produk', 'desc')
            ->get();

        $categories = Category::all();

        return view('admin.products.index', compact('products', 'categories'));
    }

    /**
     * Menampilkan form tambah produk baru.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    /**
     * Menyimpan produk baru ke tabel MySQL products.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'id_kategori' => 'nullable|exists:categories,id_kategori',
            'category' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'size' => 'nullable|string',
            'status' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'deskripsi' => 'nullable|string',
        ]);

        // Cari atau set id_kategori
        $categoryId = $request->input('id_kategori');
        if (!$categoryId && $request->filled('category')) {
            $cat = Category::where('nama_kategori', $request->input('category'))
                ->orWhere('slug', Str::slug($request->input('category')))
                ->first();
            $categoryId = $cat ? $cat->id_kategori : Category::first()?->id_kategori;
        }
        if (!$categoryId) {
            $categoryId = 1;
        }

        // Upload gambar jika ada
        $imagePath = 'products/01_Carburator-Cleaner.jpg';
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        // Generate unique slug
        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $counter = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $isAktif = in_array(strtolower($validated['status']), ['aktif', '1', 'true']);

        Product::create([
            'nama_produk' => $validated['name'],
            'id_kategori' => $categoryId,
            'slug' => $slug,
            'ukuran' => $validated['size'] ?? '1 Liter',
            'harga' => (float) $validated['price'],
            'stok' => (int) $validated['stock'],
            'gambar' => $imagePath,
            'image' => $imagePath,
            'deskripsi' => $request->input('deskripsi', "Formula khusus Gaspro Automotive Care untuk perawatan komponen kendaraan."),
            'status_aktif' => $isAktif,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Produk baru berhasil disimpan ke database MySQL dan langsung aktif di katalog toko publik!');
    }

    /**
     * Menampilkan form edit produk.
     */
    public function edit($id)
    {
        $product = Product::with('category')->find($id);
        if (!$product) {
            return redirect()->route('admin.products.index')->with('error', 'Produk tidak ditemukan!');
        }

        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Memperbarui produk di tabel MySQL products.
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'id_kategori' => 'nullable|exists:categories,id_kategori',
            'category' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'size' => 'nullable|string',
            'status' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'deskripsi' => 'nullable|string',
        ]);

        // Kategori
        $categoryId = $request->input('id_kategori');
        if (!$categoryId && $request->filled('category')) {
            $cat = Category::where('nama_kategori', $request->input('category'))
                ->orWhere('slug', Str::slug($request->input('category')))
                ->first();
            if ($cat) $categoryId = $cat->id_kategori;
        }
        if (!$categoryId) {
            $categoryId = $product->id_kategori;
        }

        $isAktif = in_array(strtolower($validated['status']), ['aktif', '1', 'true']);

        $updateData = [
            'nama_produk' => $validated['name'],
            'id_kategori' => $categoryId,
            'ukuran' => $validated['size'] ?? $product->ukuran,
            'harga' => (float) $validated['price'],
            'stok' => (int) $validated['stock'],
            'status_aktif' => $isAktif,
        ];

        if ($request->filled('deskripsi')) {
            $updateData['deskripsi'] = $request->input('deskripsi');
        }

        // Upload gambar baru jika ada
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $imagePath = $request->file('image')->store('products', 'public');
            $updateData['gambar'] = $imagePath;
            $updateData['image'] = $imagePath;
        }

        $product->update($updateData);

        return redirect()->route('admin.products.index')->with('success', 'Data produk berhasil diperbarui di database MySQL dan langsung tersinkronisasi ke katalog!');
    }

    /**
     * Menghapus produk dari database MySQL.
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus dari database MySQL!');
    }
}
