<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\GasproDataStore;
use Illuminate\Http\Request;

class AdminProductController extends Controller
{
    public function index()
    {
        $products = GasproDataStore::getProducts();
        $categories = GasproDataStore::getCategories();
        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = GasproDataStore::getCategories();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'size' => 'nullable|string',
            'status' => 'required|string',
        ]);

        GasproDataStore::saveProduct([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'price' => (float) $validated['price'],
            'original_price' => (float) ($validated['price'] * 1.2),
            'stock' => (int) $validated['stock'],
            'size' => $validated['size'] ?? '1 Liter',
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Produk baru berhasil ditambahkan dan langsung aktif di katalog toko!');
    }

    public function edit($id)
    {
        $product = GasproDataStore::findProduct((int) $id);
        if (!$product) {
            return redirect()->route('admin.products.index')->with('error', 'Produk tidak ditemukan!');
        }
        $categories = GasproDataStore::getCategories();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'size' => 'nullable|string',
            'status' => 'required|string',
        ]);

        GasproDataStore::saveProduct([
            'id' => (int) $id,
            'name' => $validated['name'],
            'category' => $validated['category'],
            'price' => (float) $validated['price'],
            'original_price' => (float) ($validated['price'] * 1.2),
            'stock' => (int) $validated['stock'],
            'size' => $validated['size'] ?? '1 Liter',
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Data produk berhasil diperbarui dan tersinkronisasi ke katalog!');
    }

    public function destroy($id)
    {
        GasproDataStore::deleteProduct((int) $id);
        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus dari katalog toko!');
    }
}
