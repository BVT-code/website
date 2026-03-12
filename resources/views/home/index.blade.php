@extends('layouts.app')

@section('title', 'Trang chủ')
@section('description', 'MiniShop - Website bán hàng trực tuyến với AI')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1>Mua sắm thông minh<br>với <span style="color: #06b6d4;">MiniShop</span></h1>
                <p class="mb-4">Khám phá hàng ngàn sản phẩm chất lượng. Hệ thống AI sẵn sàng tư vấn sản phẩm phù hợp nhất cho bạn.</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary-custom me-2">
                    <i class="bi bi-grid"></i> Xem sản phẩm
                </a>
                <button class="btn btn-ai" onclick="showAiModal('Tư vấn sản phẩm phù hợp cho tôi (AI)', 'Tính năng AI đang được phát triển. Hệ thống sẽ phân tích lịch sử tìm kiếm và hành vi của bạn để gợi ý sản phẩm phù hợp nhất.')">
                    <i class="bi bi-robot"></i> Tư vấn sản phẩm phù hợp cho tôi (AI)
                </button>
            </div>
            <div class="col-lg-5 text-center mt-4 mt-lg-0">
                <div style="font-size: 8rem;">🛒</div>
            </div>
        </div>
    </div>
</section>

<!-- Categories -->
@if($categories->count() > 0)
<section class="py-5">
    <div class="container">
        <h2 class="section-title">Danh mục sản phẩm</h2>
        <p class="section-subtitle">Chọn danh mục bạn quan tâm</p>
        <div class="row g-3">
            @foreach($categories as $category)
            <div class="col-6 col-md-4 col-lg-2">
                <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="text-decoration-none">
                    <div class="card text-center p-3 product-card">
                        <div style="font-size: 2rem;">📦</div>
                        <h6 class="mt-2 mb-1" style="color: #1e293b; font-weight: 600;">{{ $category->name }}</h6>
                        <small class="text-muted">{{ $category->products_count }} sản phẩm</small>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Featured Products (Top Viewed) -->
@if($featuredProducts->count() > 0)
<section class="py-5" style="background: #f1f5f9;">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="section-title mb-0">🔥 Sản phẩm nổi bật</h2>
                <p class="section-subtitle mb-0">Được xem nhiều nhất</p>
            </div>
        </div>
        <div class="row g-4">
            @foreach($featuredProducts as $product)
            <div class="col-6 col-md-4 col-lg-3">
                @include('partials.product-card', ['product' => $product])
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Latest Products -->
<section class="py-5">
    <div class="container">
        <h2 class="section-title">Sản phẩm mới nhất</h2>
        <p class="section-subtitle">Cập nhật liên tục mỗi ngày</p>
        <div class="row g-4">
            @foreach($latestProducts as $product)
            <div class="col-6 col-md-4 col-lg-3">
                @include('partials.product-card', ['product' => $product])
            </div>
            @endforeach
        </div>
        <div class="d-flex justify-content-center mt-4">
            {{ $latestProducts->links() }}
        </div>
    </div>
</section>
@endsection
