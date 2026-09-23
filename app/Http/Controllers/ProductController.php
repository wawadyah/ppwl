<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // SOAL 2: Tampilkan 5 produk terbaru
        $produkTerbaru = Product::with('category')->latest()->take(5)->get();

        // Query dasar untuk tabel/katalog
        $query = Product::with('category');

        // SOAL 3: Filter berdasarkan Kategori (ekuivalen penulis)
        if ($request->filled('category_id') && $request->category_id !== 'semua') {
            $query->where('category_id', $request->category_id);
        }

        // SOAL 5: Pencarian Judul/Nama Produk (kata kunci tetap tampil via request)
        if ($request->filled('cari')) {
            $query->where('name', 'like', '%' . $request->cari . '%');
        }

        $products = $query->latest()->get();

        // SOAL 4: Statistik Produk
        $totalProduk    = Product::count();
        $totalHarga     = Product::sum('price');
        $hargaTertinggi = Product::max('price') ?? 0;
        $hargaTerendah  = Product::min('price') ?? 0;

        // Ambil daftar kategori untuk dropdown
        $categories = Category::all();

        return view('products.index', compact(
            'products',
            'produkTerbaru',
            'totalProduk',
            'totalHarga',
            'hargaTertinggi',
            'hargaTerendah',
            'categories'
        ));
    }

    public function show(string $slug)
    {
        $product = Product::with('category')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        // Rekomendasi produk terkait dari kategori yang sama
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->limit(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }
}
