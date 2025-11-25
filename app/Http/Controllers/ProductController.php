<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::where('is_active', true)
            ->orderBy('main_category')
            ->orderBy('order')
            ->get();

        // Group by main category
        $productsByMainCategory = $products->groupBy('main_category');
        
        // Within each main category, group by subcategory
        $groupedProducts = [];
        foreach ($productsByMainCategory as $mainCategory => $items) {
            $groupedProducts[$mainCategory] = $items->groupBy('category');
        }

        return view('products', compact('products', 'groupedProducts'));
    }
}
