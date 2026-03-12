<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::with('category')
            ->whereHas('category', function ($q) {
                $q->where('status', 'active');
            })
            ->orderBy('view_count', 'desc')
            ->take(8)
            ->get();

        $latestProducts = Product::with('category')
            ->whereHas('category', function ($q) {
                $q->where('status', 'active');
            })
            ->latest()
            ->paginate(12);

        $categories = Category::active()->withCount('products')->get();

        return view('home.index', compact('featuredProducts', 'latestProducts', 'categories'));
    }
}
