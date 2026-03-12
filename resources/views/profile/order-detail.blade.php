@extends('layouts.app')

@section('title', 'Chi tiết đơn hàng #' . $order->id)

@section('content')
<div class="container py-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 mb-4">
            <div class="card card-custom h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div style="width: 80px; height: 80px; background: var(--primary); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2rem; margin: 0 auto;">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    </div>
                    <h5 class="fw-bold">{{ auth()->user()->name }}</h5>
                    <div class="d-grid gap-2 mt-4">
                        <a href="{{ route('profile.index') }}" class="btn btn-light text-start"><i class="bi bi-person me-2"></i> Thông tin chung</a>
                        <a href="{{ route('profile.orders') }}" class="btn btn-primary-custom text-start"><i class="bi bi-box-seam me-2"></i> Đơn hàng của tôi</a>
                        <a href="{{ route('profile.edit') }}" class="btn btn-light text-start"><i class="bi bi-pencil-square me-2"></i> Cập nhật hồ sơ</a>
                        <form action="{{ route('logout') }}" method="POST" class="d-grid mt-2">
                            @csrf
                            <button class="btn btn-outline-danger text-start"><i class="bi bi-box-arrow-right me-2"></i> Đăng xuất</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold mb-0">Chi tiết đơn hàng #{{ $order->id }}</h4>
                <a href="{{ route('profile.orders') }}" class="btn btn-outline-secondary" style="border-radius: 10px;"><i class="bi bi-arrow-left"></i> Quay lại</a>
            </div>
            
            <div class="card card-custom mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="fw-bold text-muted">Trạng thái đơn hàng</h6>
                            <div class="mt-2">{!! $order->status_badge !!}</div>
                            <p class="mt-3 mb-1"><strong>Ngày đặt:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <div class="col-md-6 border-start">
                            <h6 class="fw-bold text-muted">Thông tin nhận hàng</h6>
                            <p class="mb-1"><strong>Người nhận:</strong> {{ $order->customer_name }}</p>
                            <p class="mb-1"><strong>Điện thoại:</strong> {{ $order->customer_phone ?? 'N/A' }}</p>
                            <p class="mb-0"><strong>Địa chỉ:</strong> {{ $order->customer_address ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-custom">
                <div class="card-header bg-white fw-bold"><i class="bi bi-bag-check"></i> Sản phẩm đã mua</div>
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <thead style="background: #f8fafc;">
                            <tr>
                                <th class="ps-4">Sản phẩm</th>
                                <th>Đơn giá</th>
                                <th>Số lượng</th>
                                <th>Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        @if($item->product && $item->product->image)
                                            <img src="{{ asset($item->product->image) }}" alt="{{ $item->product->name ?? '' }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;" class="me-3">
                                        @else
                                            <div style="width: 50px; height: 50px; background: #e2e8f0; border-radius: 8px; display: flex; align-items: center; justify-content: center;" class="me-3">📦</div>
                                        @endif
                                        <div>
                                            <a href="{{ route('products.show', $item->product->slug ?? '#') }}" class="text-decoration-none fw-bold text-dark">{{ $item->product->name ?? 'Sản phẩm không còn tồn tại' }}</a>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ number_format($item->price, 0, ',', '.') }}đ</td>
                                <td>{{ $item->quantity }}</td>
                                <td class="fw-bold">{{ number_format($item->subtotal, 0, ',', '.') }}đ</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end fw-bold pt-3">Tổng thanh toán:</td>
                                <td class="fw-bold text-primary fs-5 pt-3">{{ number_format($order->total_price, 0, ',', '.') }}đ</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
