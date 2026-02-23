<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)
            ->whereNull('parent_id')
            ->withCount('products')
            ->orderBy('sort_order')
            ->take(8)
            ->get();

        $featuredProducts = Product::where('is_featured', true)
            ->where('is_active', true)
            ->with(['primaryImage', 'category'])
            ->take(8)
            ->get();

        $newArrivals = Product::where('is_active', true)
            ->with(['primaryImage', 'category'])
            ->latest()
            ->take(8)
            ->get();

        return view('home.index', compact('categories', 'featuredProducts', 'newArrivals'));
    }
}
