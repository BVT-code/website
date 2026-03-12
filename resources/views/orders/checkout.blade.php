@extends('layouts.app')

@section('title', 'Thanh toán')

@section('content')
<div class="container py-5">
    <h2 class="section-title"><i class="bi bi-credit-card"></i> Thanh toán</h2>
    <p class="section-subtitle">Nhập thông tin để hoàn tất đơn hàng</p>

    <div class="row g-4">
        <!-- Form -->
        <div class="col-lg-7">
            <div class="card product-card p-4">
                <h5 class="fw-bold mb-3">Thông tin khách hàng</h5>
                <form action="{{ route('order.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Họ và tên <span class="text-danger">*</span></label>
                        <input type="text" name="customer_name" class="form-control @error('customer_name') is-invalid @enderror" value="{{ old('customer_name', $user->name ?? '') }}" required style="border-radius: 10px;">
                        @error('customer_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email <span class="text-danger">*</span></label>
                        <input type="email" name="customer_email" class="form-control @error('customer_email') is-invalid @enderror" value="{{ old('customer_email', $user->email ?? '') }}" required style="border-radius: 10px;">
                        @error('customer_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Số điện thoại</label>
                        <input type="text" name="customer_phone" class="form-control @error('customer_phone') is-invalid @enderror" value="{{ old('customer_phone', $user->phone ?? '') }}" style="border-radius: 10px;">
                        @error('customer_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Địa chỉ giao hàng</label>
                        <textarea name="customer_address" class="form-control @error('customer_address') is-invalid @enderror" rows="3" style="border-radius: 10px;">{{ old('customer_address', $user->address ?? '') }}</textarea>
                        @error('customer_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-primary-custom w-100 py-3">
                        <i class="bi bi-check-circle"></i> Đặt hàng ({{ number_format($total, 0, ',', '.') }}đ)
                    </button>
                </form>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="col-lg-5">
            <div class="card product-card p-4">
                <h5 class="fw-bold mb-3">Đơn hàng của bạn</h5>
                @foreach($cartItems as $item)
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <div class="d-flex align-items-center">
                        @if($item['product']->image)
                            <img src="{{ asset($item['product']->image) }}" alt="{{ $item['product']->name }}" style="width: 45px; height: 45px; object-fit: cover; border-radius: 8px;" class="me-2">
                        @else
                            <div class="me-2 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; background: #f1f5f9; border-radius: 8px; font-size: 1.2rem;">📦</div>
                        @endif
                        <div>
                            <small class="fw-bold">{{ Str::limit($item['product']->name, 25) }}</small>
                            <br><small class="text-muted">x{{ $item['quantity'] }}</small>
                        </div>
                    </div>
                    <span class="fw-bold" style="color: var(--primary);">{{ number_format($item['subtotal'], 0, ',', '.') }}đ</span>
                </div>
                @endforeach
                <div class="d-flex justify-content-between mt-3 pt-2">
                    <span class="fs-5 fw-bold">Tổng cộng</span>
                    <span class="fs-5 fw-bold" style="color: var(--primary);">{{ number_format($total, 0, ',', '.') }}đ</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
