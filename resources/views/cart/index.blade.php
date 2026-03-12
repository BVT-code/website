@extends('layouts.app')

@section('title', 'Giỏ hàng')

@section('content')
<div class="container py-5">
    <h2 class="section-title"><i class="bi bi-cart3"></i> Giỏ hàng của bạn</h2>

    @if(count($cartItems) > 0)
        <div class="card product-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead style="background: #f8fafc;">
                            <tr>
                                <th class="ps-4">Sản phẩm</th>
                                <th>Giá</th>
                                <th style="width: 150px;">Số lượng</th>
                                <th>Tổng</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cartItems as $item)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        @if($item['product']->image)
                                            <img src="{{ asset($item['product']->image) }}" alt="{{ $item['product']->name }}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;" class="me-3">
                                        @else
                                            <div class="me-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background: #f1f5f9; border-radius: 8px;">📦</div>
                                        @endif
                                        <div>
                                            <a href="{{ route('products.show', $item['product']->slug) }}" class="fw-bold text-decoration-none text-dark">{{ $item['product']->name }}</a>
                                            <br><small class="text-muted">{{ $item['product']->category->name ?? '' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="align-middle">{{ number_format($item['product']->price, 0, ',', '.') }}đ</td>
                                <td class="align-middle">
                                    <form action="{{ route('cart.update', $item['product']->id) }}" method="POST" class="d-flex">
                                        @csrf
                                        @method('PATCH')
                                        <div class="input-group input-group-sm">
                                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="form-control text-center" style="max-width: 70px;" onchange="this.form.submit()">
                                        </div>
                                    </form>
                                </td>
                                <td class="align-middle fw-bold" style="color: var(--primary);">{{ number_format($item['subtotal'], 0, ',', '.') }}đ</td>
                                <td class="align-middle">
                                    <form action="{{ route('cart.remove', $item['product']->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius: 8px;"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-lg-6 ms-auto">
                <div class="card product-card p-4">
                    <div class="d-flex justify-content-between mb-3">
                        <span class="fw-bold fs-5">Tổng cộng:</span>
                        <span class="fw-bold fs-4" style="color: var(--primary);">{{ number_format($total, 0, ',', '.') }}đ</span>
                    </div>
                    <a href="{{ route('checkout') }}" class="btn btn-primary-custom w-100">
                        <i class="bi bi-credit-card"></i> Tiến hành thanh toán
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary w-100 mt-2" style="border-radius: 10px;">
                        <i class="bi bi-arrow-left"></i> Tiếp tục mua sắm
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-5">
            <div style="font-size: 4rem;">🛒</div>
            <h5 class="mt-3">Giỏ hàng trống</h5>
            <p class="text-muted">Hãy thêm sản phẩm vào giỏ hàng để bắt đầu mua sắm</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary-custom">Xem sản phẩm</a>
        </div>
    @endif
</div>
@endsection
