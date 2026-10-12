<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    // Menampilkan semua produk
    public function index()
    {
        $products = Product::all();

        return view('page.produk', compact('products'));
    }

    // Menampilkan detail satu produk berdasarkan ID
    public function show($id)
    {
        $product = Product::findOrFail($id);

        return view('page.produk-detail', compact('product'));
    }
}
