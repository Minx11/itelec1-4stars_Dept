<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MenuItem;

class PageController extends Controller
{
    public function home()
    {
        $categories = Category::orderBy('id')->get();

        $featured = MenuItem::with('category')
            ->where('is_available', true)
            ->inRandomOrder()
            ->take(3)
            ->get();

        return view('home', compact('categories', 'featured'));
    }

    public function about()
    {
        return view('about');
    }
}
