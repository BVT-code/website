@extends('layouts.app')

@section('title', $product->name)
@section('description', Str::limit($product->description, 160))

@section('content')
<div class="container py-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index') }}" class="text-decoration-none">Sản phẩm</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="text-decoration-none">{{ $product->category->name }}</a></li>
            <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row g-5">
        <!-- Product Image -->
        <div class="col-lg-5">
            <div class="card product-card">
                @if($product->image)
                    <img src="{{ asset($product->image) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 400px; object-fit: cover;">
                @else
                    <div class="d-flex align-items-center justify-content-center" style="height: 400px; background: linear-gradient(135deg, #e2e8f0, #f1f5f9); border-radius: 16px;">
                        <span style="font-size: 6rem;">📦</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Product Info -->
        <div class="col-lg-7">
            <span class="category-badge mb-3 d-inline-block">{{ $product->category->name }}</span>
            <h1 class="fw-bold mb-3">{{ $product->name }}</h1>

            <!-- Rating -->
            <div class="star-rating mb-3">
                @for($i = 1; $i <= 5; $i++)
                    @if($i <= round($product->rating))
                        <i class="bi bi-star-fill fs-5"></i>
                    @else
                        <i class="bi bi-star fs-5"></i>
                    @endif
                @endfor
                <span class="ms-2 text-muted">({{ number_format($product->rating, 1) }}/5.0)</span>
            </div>

            <!-- Price -->
            <div class="mb-4">
                <span style="font-size: 2rem; font-weight: 700; color: var(--primary);">
                    {{ number_format($product->price, 0, ',', '.') }}đ
                </span>
            </div>

            <!-- Stats -->
            <div class="d-flex gap-4 mb-4">
                <div class="text-center p-3 rounded" style="background: #f1f5f9; min-width: 100px;">
                    <div class="fw-bold" style="color: var(--primary);">{{ $product->view_count }}</div>
                    <small class="text-muted">Lượt xem</small>
                </div>
                <div class="text-center p-3 rounded" style="background: #f1f5f9; min-width: 100px;">
                    <div class="fw-bold" style="color: {{ $product->stock > 0 ? '#10b981' : '#ef4444' }};">{{ $product->stock > 0 ? 'Còn hàng' : 'Hết hàng' }}</div>
                    <small class="text-muted">{{ $product->stock }} sản phẩm</small>
                </div>
            </div>

            <!-- Description -->
            <div class="mb-4">
                <h5 class="fw-bold">Mô tả sản phẩm</h5>
                <p class="text-muted">{{ $product->description ?? 'Chưa có mô tả.' }}</p>
            </div>

            <!-- Add to Cart -->
            <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-flex gap-3 mb-4">
                @csrf
                <div class="input-group" style="width: 130px;">
                    <button type="button" class="btn btn-outline-secondary" onclick="this.parentNode.querySelector('input').stepDown()">-</button>
                    <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="form-control text-center">
                    <button type="button" class="btn btn-outline-secondary" onclick="this.parentNode.querySelector('input').stepUp()">+</button>
                </div>
                <button type="submit" class="btn btn-primary-custom flex-grow-1" {{ $product->stock <= 0 ? 'disabled' : '' }}>
                    <i class="bi bi-cart-plus"></i> Thêm vào giỏ hàng
                </button>
            </form>

            <!-- AI Button -->
            <a href="{{ route('ai.similar', $product->id) }}" class="btn btn-ai w-100 mt-3 d-flex justify-content-center align-items-center">
                <i class="bi bi-robot"></i> Gợi ý sản phẩm tương tự (AI)
            </a>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
    <section class="mt-5">
        <h3 class="section-title">Sản phẩm liên quan</h3>
        <p class="section-subtitle">Trong cùng danh mục {{ $product->category->name }}</p>
        <div class="row g-4">
            @foreach($relatedProducts as $related)
            <div class="col-6 col-md-3">
                @include('partials.product-card', ['product' => $related])
            </div>
            @endforeach
        </div>
    </section>
    @endif
</div>
@endsection
