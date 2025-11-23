<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::where('is_active', true)
            ->orderBy('category')
            ->orderBy('order')
            ->get();

        $productsByCategory = $products->groupBy('category');

        return view('products', compact('products', 'productsByCategory'));
    }
}
