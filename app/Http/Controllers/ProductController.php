<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
        /**
     * Menampilkan daftar semua produk.
     */
    public function index()
    {
        // Ambil semua produk, beserta brand dan category untuk ditampilkan
        $products = Product::with(['brand', 'category'])->paginate(12);

        return view('products.index', compact('products'));
    }

    /**
     * Menampilkan detail produk tertentu.
     */
    public function show(Product $product)
    {
        // Muat brand dan category dari produk
        $product->load(['brand', 'category']);

        return view('products.show', compact('product'));
    }
}
