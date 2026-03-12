@extends('layouts.app')

@section('title', 'Sản phẩm tương tự - ' . $currentProduct->name)

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12 text-center">
            <div style="font-size: 4rem; display: inline-block; background: linear-gradient(135deg, #8b5cf6, #6366f1); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                <i class="bi bi-magic"></i>
            </div>
            <h2 class="fw-bold mt-3">Gợi ý sản phẩm tương tự</h2>
            <p class="text-muted fs-5">Dựa trên sản phẩm đang xem: <strong>{{ Str::limit($currentProduct->name, 40) }}</strong></p>
        </div>
    </div>

    <div class="row g-4 justify-content-center mb-5">
        <div class="col-md-4">
            <div class="card border-0" style="border-radius: 20px; box-shadow: 0 10px 30px rgba(139, 92, 246, 0.2); overflow: hidden; transform: scale(1.05); z-index: 10;">
                <div class="position-absolute top-0 end-0 p-2 z-3">
                    <span class="badge bg-primary rounded-pill">Sản phẩm hiện tại</span>
                </div>
                @if($currentProduct->image)
                    <img src="{{ asset($currentProduct->image) }}" class="card-img-top" style="height: 250px; object-fit: cover;">
                @else
                    <div style="height: 250px; background: #f1f5f9; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                        <span style="font-size: 3rem;">📦</span>
                        <span class="text-muted mt-2">No Image</span>
                    </div>
                @endif
                <div class="card-body text-center">
                    <h5 class="fw-bold mb-1">{{ Str::limit($currentProduct->name, 35) }}</h5>
                    <div class="text-primary fw-bold fs-5 mb-2">{{ number_format($currentProduct->price, 0, ',', '.') }}đ</div>
                    <a href="{{ route('products.show', $currentProduct->slug) }}" class="btn btn-outline-primary btn-sm rounded-pill px-4">Xem lại</a>
                </div>
            </div>
        </div>
    </div>

    <h4 class="fw-bold mb-4 text-center">Các lựa chọn thay thế tốt nhất</h4>
    <div class="row g-4">
        @forelse($similarProducts as $product)
            <div class="col-md-3 col-sm-6">
                <!-- Use existing product card partial -->
                @include('partials.product-card', ['product' => $product])
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-x-circle text-muted" style="font-size: 3rem;"></i>
                <h5 class="mt-3 text-muted">Không tìm thấy sản phẩm tương tự nào</h5>
            </div>
        @endforelse
    </div>
</div>
@endsection
