@extends('layouts.app')

@section('title', 'Tìm kiếm: ' . $keyword)

@section('content')
<div class="container py-5">
    <h2 class="section-title">
        <i class="bi bi-search"></i> Kết quả tìm kiếm
    </h2>
    @if(!empty($keyword))
        <p class="section-subtitle">Tìm kiếm cho: "<strong>{{ $keyword }}</strong>"
            @if($products instanceof \Illuminate\Pagination\LengthAwarePaginator)
                — {{ $products->total() }} kết quả
            @endif
        </p>
    @endif

    <!-- Search Form -->
    <div class="row mb-4">
        <div class="col-lg-8 mx-auto">
            <form action="{{ route('search') }}" method="GET">
                <div class="input-group" style="border-radius: 25px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                    <input type="text" name="q" class="form-control form-control-lg" placeholder="Nhập từ khóa tìm kiếm..." value="{{ $keyword }}" style="border: none; padding: 12px 24px;">
                    <button class="btn btn-primary-custom px-4" type="submit">
                        <i class="bi bi-search"></i> Tìm kiếm
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if($products instanceof \Illuminate\Pagination\LengthAwarePaginator && $products->count() > 0)
        <div class="row g-4">
            @foreach($products as $product)
            <div class="col-6 col-md-4 col-lg-3">
                @include('partials.product-card', ['product' => $product])
            </div>
            @endforeach
        </div>
        <div class="d-flex justify-content-center mt-4">
            {{ $products->appends(['q' => $keyword])->links() }}
        </div>
    @elseif(!empty($keyword))
        <div class="text-center py-5">
            <div style="font-size: 4rem;">🔍</div>
            <h5 class="mt-3">Không tìm thấy sản phẩm nào</h5>
            <p class="text-muted">Hãy thử tìm kiếm với từ khóa khác</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary-custom">Xem tất cả sản phẩm</a>
        </div>
    @else
        <div class="text-center py-5">
            <div style="font-size: 4rem;">💡</div>
            <h5 class="mt-3">Nhập từ khóa để tìm kiếm</h5>
            <p class="text-muted">Lịch sử tìm kiếm sẽ được lưu lại để AI phân tích trong tương lai</p>
        </div>
    @endif
</div>
@endsection
