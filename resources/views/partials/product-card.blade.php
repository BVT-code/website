<div class="card product-card">
    @if($product->image)
        <img src="{{ asset($product->image) }}" class="card-img-top" alt="{{ $product->name }}">
    @else
        <div class="card-img-top d-flex align-items-center justify-content-center" style="height: 200px; background: linear-gradient(135deg, #e2e8f0, #f1f5f9);">
            <span style="font-size: 3rem;">📦</span>
        </div>
    @endif
    <div class="card-body d-flex flex-column">
        <span class="category-badge mb-2">{{ $product->category->name ?? 'N/A' }}</span>
        <a href="{{ route('products.show', $product->slug) }}" class="product-name">
            {{ Str::limit($product->name, 40) }}
        </a>
        <div class="star-rating my-2">
            @for($i = 1; $i <= 5; $i++)
                @if($i <= round($product->rating))
                    <i class="bi bi-star-fill"></i>
                @else
                    <i class="bi bi-star"></i>
                @endif
            @endfor
            <small class="text-muted ms-1">({{ number_format($product->rating, 1) }})</small>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-auto mb-2">
            <span class="product-price">{{ number_format($product->price, 0, ',', '.') }}đ</span>
            <span class="view-count"><i class="bi bi-eye"></i> {{ $product->view_count }}</span>
        </div>
        <form action="{{ route('cart.add', $product->id) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-cart w-100">
                <i class="bi bi-cart-plus"></i> Thêm vào giỏ
            </button>
        </form>
    </div>
</div>
