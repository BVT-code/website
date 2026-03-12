<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\SearchHistory;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AiController extends Controller
{
    /**
     * AI Feature 1: Tư vấn sản phẩm phù hợp cho tôi
     * Dựa trên lịch sử tìm kiếm và sản phẩm có lượt xem/đánh giá cao
     */
    public function recommend(Request $request)
    {
        $userId = auth()->id();
        $userIp = $request->ip();

        // 1. Lấy keywords từ lịch sử tìm kiếm
        $query = SearchHistory::select('keyword', DB::raw('count(*) as count'));
        if ($userId) {
            $query->where('user_id', $userId);
        } else {
            $query->where('user_ip', $userIp);
        }
        
        $topKeywords = $query->groupBy('keyword')
            ->orderByDesc('count')
            ->limit(5)
            ->pluck('keyword');

        // 2. Tìm sản phẩm match với keywords
        $recommendedProducts = collect();
        
        if ($topKeywords->isNotEmpty()) {
            $productQuery = Product::with('category')->where('status', 'active');
            
            $productQuery->where(function($q) use ($topKeywords) {
                foreach ($topKeywords as $keyword) {
                    $q->orWhere('name', 'LIKE', "%{$keyword}%")
                      ->orWhere('description', 'LIKE', "%{$keyword}%");
                }
            });

            // Rank by rating and views
            $recommendedProducts = $productQuery->orderByDesc('rating')
                ->orderByDesc('view_count')
                ->limit(8)
                ->get();
        }

        // 3. Fallback: Nếu không có data tìm kiếm, lấy các sản phẩm top trending
        if ($recommendedProducts->isEmpty()) {
            $recommendedProducts = Product::with('category')
                ->where('status', 'active')
                ->orderByDesc('view_count')
                ->orderByDesc('rating')
                ->limit(8)
                ->get();
            $message = 'Gợi ý các sản phẩm đang thịnh hành (Trending)';
        } else {
            $message = 'Gợi ý dựa trên sở thích tìm kiếm của bạn';
        }

        return view('ai.recommend', compact('recommendedProducts', 'message', 'topKeywords'));
    }

    /**
     * AI Feature 2: Gợi ý sản phẩm tương tự
     * Dựa trên category, cùng cấp giá, đánh giá cao
     */
    public function similar($productId)
    {
        $currentProduct = Product::findOrFail($productId);

        // Core AI logic: Cùng danh mục, giá +- 30%, khác sản phẩm hiện tại, ưu tiên rating & view
        $minPrice = $currentProduct->price * 0.7;
        $maxPrice = $currentProduct->price * 1.3;

        $similarProducts = Product::with('category')
            ->where('category_id', $currentProduct->category_id)
            ->where('id', '!=', $currentProduct->id)
            ->whereBetween('price', [$minPrice, $maxPrice])
            ->where('status', 'active')
            ->orderByDesc('rating')
            ->orderByDesc('view_count')
            ->limit(4)
            ->get();

        // Fallback: Nếu không tìm thấy trong khoảng giá, chỉ lấy cùng danh mục
        if ($similarProducts->isEmpty()) {
            $similarProducts = Product::with('category')
                ->where('category_id', $currentProduct->category_id)
                ->where('id', '!=', $currentProduct->id)
                ->where('status', 'active')
                ->orderByDesc('view_count')
                ->limit(4)
                ->get();
        }

        return view('ai.similar', compact('currentProduct', 'similarProducts'));
    }

    /**
     * AI Feature 3: Phân tích hành vi khách hàng (Admin Only)
     */
    public function analytics()
    {
        // 1. Phân tích Keyword Trend
        $topKeywords = SearchHistory::select('keyword', DB::raw('count(*) as count'))
            ->groupBy('keyword')
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        // 2. Chuyển đổi trạng thái đơn hàng (Funnel Analytics)
        $orderStats = Order::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status');

        $totalOrders = $orderStats->sum();
        $completionRate = $totalOrders > 0 ? ($orderStats->get('completed', 0) / $totalOrders) * 100 : 0;

        // 3. Phân tích Category được mua nhiều nhất
        $topCategories = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->select('categories.name', DB::raw('SUM(order_items.quantity) as total_sold'), DB::raw('SUM(order_items.price * order_items.quantity) as revenue'))
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        return view('admin.ai-analytics', compact('topKeywords', 'completionRate', 'topCategories'));
    }
}
