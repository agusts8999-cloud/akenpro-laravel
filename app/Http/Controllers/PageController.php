<?php

namespace App\Http\Controllers;

use App\Models\Page;

class PageController extends Controller
{
    public function penawaran()
    {
        return view('penawaran');
    }

    public function show($slug)
    {
        $page = Page::where('slug', $slug)->firstOrFail();
        return view('page', compact('page'));
    }

    public function about()
    {
        $page = Page::where('slug', 'tentang-kami')->firstOrFail();
        return view('about', compact('page'));
    }
}
