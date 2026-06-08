<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    /**
     * Tampilkan semua produk yang tersedia, bisa difilter per kategori.
     */
    public function index()
    {
        $categories = Product::available()
            ->distinct()
            ->pluck('category');

        $products = Product::available()
            ->when(request('category'), fn($q, $cat) => $q->byCategory($cat))
            ->orderBy('category')
            ->orderBy('name')
            ->get()
            ->groupBy('category');

        return view('customer.products.index', compact('products', 'categories'));
    }

    /**
     * Tampilkan detail satu produk.
     */
    public function show(Product $product)
    {
        abort_if(!$product->is_available, 404);

        return view('customer.products.show', compact('product'));
    }
}