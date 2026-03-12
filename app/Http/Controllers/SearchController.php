<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\SearchHistory;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->input('q', '');
        $products = collect();

        if (!empty($keyword)) {
            // Save search history for AI
            SearchHistory::create([
                'keyword' => $keyword,
                'user_ip' => $request->ip(),
                'user_id' => auth()->id(),
            ]);

            $products = Product::with('category')
                ->where('name', 'like', '%' . $keyword . '%')
                ->orWhere('description', 'like', '%' . $keyword . '%')
                ->paginate(12);
        }

        return view('search.index', compact('products', 'keyword'));
    }
}
