@extends('layouts.app')

@section('title', 'Sản phẩm')

@section('content')
<div class="container py-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-3 mb-4">
            <div class="card product-card p-3">
                <h5 class="fw-bold mb-3"><i class="bi bi-funnel"></i> Bộ lọc</h5>

                <!-- Categories -->
                <h6 class="fw-bold text-muted mb-2">Danh mục</h6>
                <div class="list-group list-group-flush mb-3">
                    <a href="{{ route('products.index') }}" class="list-group-item list-group-item-action {{ !request('category') ? 'active' : '' }}" style="border-radius: 8px; border: none;">
                        Tất cả sản phẩm
                    </a>
                    @foreach($categories as $category)
                    <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="list-group-item list-group-item-action {{ request('category') == $category->slug ? 'active' : '' }}" style="border-radius: 8px; border: none;">
                        {{ $category->name }} <span class="badge bg-secondary float-end">{{ $category->products_count }}</span>
                    </a>
                    @endforeach
                </div>

                <!-- Sort -->
                <h6 class="fw-bold text-muted mb-2">Sắp xếp</h6>
                <div class="list-group list-group-flush">
                    <a href="{{ route('products.index', array_merge(request()->query(), ['sort' => 'newest'])) }}" class="list-group-item list-group-item-action {{ request('sort') == 'newest' ? 'active' : '' }}" style="border-radius: 8px; border: none;">Mới nhất</a>
                    <a href="{{ route('products.index', array_merge(request()->query(), ['sort' => 'price_asc'])) }}" class="list-group-item list-group-item-action {{ request('sort') == 'price_asc' ? 'active' : '' }}" style="border-radius: 8px; border: none;">Giá thấp → cao</a>
                    <a href="{{ route('products.index', array_merge(request()->query(), ['sort' => 'price_desc'])) }}" class="list-group-item list-group-item-action {{ request('sort') == 'price_desc' ? 'active' : '' }}" style="border-radius: 8px; border: none;">Giá cao → thấp</a>
                    <a href="{{ route('products.index', array_merge(request()->query(), ['sort' => 'popular'])) }}" class="list-group-item list-group-item-action {{ request('sort') == 'popular' ? 'active' : '' }}" style="border-radius: 8px; border: none;">Xem nhiều nhất</a>
                    <a href="{{ route('products.index', array_merge(request()->query(), ['sort' => 'rating'])) }}" class="list-group-item list-group-item-action {{ request('sort') == 'rating' ? 'active' : '' }}" style="border-radius: 8px; border: none;">Đánh giá cao</a>
                </div>

                <!-- AI Button -->
                <div class="mt-4">
                    <button class="btn btn-ai w-100" onclick="showAiModal('Tư vấn sản phẩm phù hợp cho tôi (AI)', 'Tính năng AI sẽ phân tích hành vi mua sắm và gợi ý sản phẩm phù hợp nhất cho bạn.')">
                        <i class="bi bi-robot"></i> Tư vấn sản phẩm (AI)
                    </button>
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="section-title mb-0">
                    @if(request('category'))
                        Danh mục: {{ $categories->firstWhere('slug', request('category'))->name ?? 'Tất cả' }}
                    @else
                        Tất cả sản phẩm
                    @endif
                </h2>
                <span class="text-muted">{{ $products->total() }} sản phẩm</span>
            </div>

            @if($products->count() > 0)
                <div class="row g-4">
                    @foreach($products as $product)
                    <div class="col-6 col-md-4">
                        @include('partials.product-card', ['product' => $product])
                    </div>
                    @endforeach
                </div>
                <div class="d-flex justify-content-center mt-4">
                    {{ $products->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <div style="font-size: 4rem;">🔍</div>
                    <h5 class="mt-3">Không tìm thấy sản phẩm nào</h5>
                    <p class="text-muted">Hãy thử bộ lọc khác hoặc xem tất cả sản phẩm</p>
                    <a href="{{ route('products.index') }}" class="btn btn-primary-custom">Xem tất cả</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
