<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\SearchHistory;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_categories' => Category::count(),
            'total_products' => Product::count(),
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'total_revenue' => Order::where('status', 'completed')->sum('total_price'),
            'top_products' => Product::orderBy('view_count', 'desc')->take(5)->get(),
            'recent_orders' => Order::latest()->take(5)->get(),
            'top_searches' => SearchHistory::select('keyword')
                ->selectRaw('COUNT(*) as count')
                ->groupBy('keyword')
                ->orderByDesc('count')
                ->take(10)
                ->get(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
