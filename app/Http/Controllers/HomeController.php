<?php

namespace App\Http\Controllers;

use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::available()
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        return view('customer.home', compact('products'));
    }
}