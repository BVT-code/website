@extends('layouts.app')

@section('title', 'Tư vấn sản phẩm AI')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12 text-center">
            <div style="font-size: 4rem; display: inline-block; background: linear-gradient(135deg, #8b5cf6, #6366f1); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                <i class="bi bi-robot"></i>
            </div>
            <h2 class="fw-bold mt-3">Trợ lý AI - Gợi ý sản phẩm</h2>
            <p class="text-muted fs-5">{{ $message }}</p>
        </div>
    </div>

    @if($topKeywords->isNotEmpty())
    <div class="row justify-content-center mb-5">
        <div class="col-md-8 text-center">
            <div class="card card-custom border-0 bg-light">
                <div class="card-body">
                    <p class="mb-2 text-muted"><i class="bi bi-search"></i> Từ khóa bạn quan tâm gần đây:</p>
                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        @foreach($topKeywords as $keyword)
                            <span class="badge" style="background: rgba(139, 92, 246, 0.1); color: #8b5cf6; padding: 8px 16px; font-size: 0.9rem; border-radius: 20px;">
                                {{ $keyword }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="row g-4">
        @forelse($recommendedProducts as $product)
            <div class="col-md-3 col-sm-6">
                <!-- Use existing product card partial -->
                @include('partials.product-card', ['product' => $product])
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                <h5 class="mt-3 text-muted">Chưa tìm thấy sản phẩm phù hợp</h5>
            </div>
        @endforelse
    </div>
</div>
@endsection
