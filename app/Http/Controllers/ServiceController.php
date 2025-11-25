<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Product;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::where('is_active', true)
            ->orderBy('order')
            ->get();

        $softwarePackages = Product::where('category', 'software')
            ->where('is_active', true)
            ->orderBy('order')
            ->get();

        return view('services', compact('services', 'softwarePackages'));
    }
}
