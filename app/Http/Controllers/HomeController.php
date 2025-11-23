<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $services = Service::where('is_active', true)
            ->orderBy('order')
            ->limit(8)
            ->get();

        $products = Product::where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('order')
            ->limit(4)
            ->get();

        return view('home', compact('services', 'products'));
    }
}
