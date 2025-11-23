<?php

namespace App\Http\Controllers;

use App\Models\Page;

class PageController extends Controller
{
    public function about()
    {
        $page = Page::where('slug', 'tentang-kami')->firstOrFail();
        return view('about', compact('page'));
    }
}
