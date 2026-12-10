<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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
            'size' => 'nullable|string|max:50',
            'berat' => 'nullable|integer|min:1',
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
        $imagePath = 'products/01_AC_Cleaner_250ML.jpg';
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
            'ukuran' => $validated['size'] ?: 'KLG',
            'berat' => (int) ($validated['berat'] ?? 500),
            'harga' => (float) $validated['price'],
            'stok' => (int) $validated['stock'],
            'gambar' => $imagePath,
            'image' => $imagePath,
            'deskripsi' => $request->input('deskripsi') ?: 'Formulasi resmi DASHOCH PT. Gaspro Indonesia Sejahtera untuk perawatan kendaraan.',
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
            'size' => 'nullable|string|max:50',
            'berat' => 'nullable|integer|min:1',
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
            'ukuran' => $validated['size'] ?: $product->ukuran,
            'berat' => (int) ($validated['berat'] ?? $product->berat ?? 500),
            'harga' => (float) $validated['price'],
            'stok' => (int) $validated['stock'],
            'status_aktif' => $isAktif,
        ];

        if ($request->filled('deskripsi')) {
            $updateData['deskripsi'] = $request->input('deskripsi');
        }

        $oldImages = array_unique(array_filter([$product->image, $product->gambar]));

        // Upload gambar baru jika ada dan bersihkan gambar lama bila tidak dipakai produk lain
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $imagePath = $request->file('image')->store('products', 'public');
            $updateData['gambar'] = $imagePath;
            $updateData['image'] = $imagePath;

            $product->update($updateData);

            foreach ($oldImages as $oldImg) {
                if ($oldImg !== $imagePath) {
                    $this->deleteUnusedImage($oldImg, (int) $product->id_produk);
                }
            }
        } else {
            $product->update($updateData);
        }

        return redirect()->route('admin.products.index')->with('success', 'Data produk berhasil diperbarui di database MySQL dan langsung tersinkronisasi ke katalog!');
    }

    /**
     * Menghapus produk beserta gambar lamanya jika tidak direferensikan produk lain.
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $oldImages = array_unique(array_filter([$product->image, $product->gambar]));
        $deletedId = (int) $product->id_produk;

        $product->delete();

        foreach ($oldImages as $oldImg) {
            $this->deleteUnusedImage($oldImg, $deletedId);
        }

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus dari database MySQL!');
    }

    /**
     * Hapus file gambar di disk public secara aman jika sudah tidak dipakai produk lain.
     */
    private function deleteUnusedImage(?string $rawPath, int $excludeProductId): void
    {
        if (!$rawPath) {
            return;
        }

        $clean = ltrim(str_replace('storage/', '', $rawPath), '/');
        if ($clean === '' || !Storage::disk('public')->exists($clean)) {
            return;
        }

        $stillUsed = Product::where('id_produk', '!=', $excludeProductId)
            ->where(function ($q) use ($clean) {
                $q->where('image', $clean)
                    ->orWhere('gambar', $clean)
                    ->orWhere('image', 'storage/' . $clean)
                    ->orWhere('gambar', 'storage/' . $clean);
            })
            ->exists();

        if (!$stillUsed) {
            Storage::disk('public')->delete($clean);
        }
    }
}
