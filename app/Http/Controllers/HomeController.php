<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Testimonial;
use App\Models\Slider;

class HomeController extends Controller
{
    public function index()
    {
        $sliders = Slider::active()->ordered()->get();
        
        $services = Service::where('is_active', true)
            ->orderBy('order')
            ->limit(8)
            ->get();

        $products = Product::where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('order')
            ->limit(4)
            ->get();

        $customers = Customer::active()
            ->ordered()
            ->get();

        $testimonials = Testimonial::active()
            ->ordered()
            ->limit(6)
            ->get();

        return view('home', compact('sliders', 'services', 'products', 'customers', 'testimonials'));
    }
}
