<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category; // <-- 1. Import Category
use Illuminate\Http\Request; // <-- 2. Import Request

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->paginate(10);
        return view('products.index', compact('products'));
    }

    /**
     * 3. Tampilkan form untuk membuat produk baru.
     */
    public function create()
    {
        // Ambil semua kategori untuk ditampilkan di dropdown
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    /**
     * 4. Simpan produk yang baru dibuat ke database.
     */
    public function store(Request $request)
    {
        // Validasi input dari form
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'sku' => 'required|string|unique:products,sku',
            'price' => 'required|numeric|min:0',
            'cost' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        // Jika validasi berhasil, buat produk baru
        Product::create($request->all());

        // Arahkan kembali ke halaman daftar produk dengan pesan sukses
        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Perbarui produk di database.
     */
    public function update(Request $request, Product $product)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            // Rule 'unique' harus mengabaikan produk yang sedang diedit
            'sku' => 'required|string|unique:products,sku,' . $product->id,
            'price' => 'required|numeric|min:0',
            'cost' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        // Update data produk
        $product->update($request->all());

        // Arahkan kembali ke halaman daftar produk dengan pesan sukses
        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        // Hapus produk
        $product->delete();

        // Arahkan kembali ke halaman daftar produk dengan pesan sukses
        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil dihapus.');
    }

}