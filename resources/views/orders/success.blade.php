@extends('layouts.app')

@section('title', 'Đặt hàng thành công')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card product-card text-center p-5">
                <div style="font-size: 4rem;">✅</div>
                <h2 class="fw-bold mt-3">Đặt hàng thành công!</h2>
                <p class="text-muted">Cảm ơn bạn đã mua hàng tại MiniShop</p>

                <div class="p-4 rounded mb-4" style="background: #f1f5f9;">
                    <div class="row text-start">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Mã đơn hàng:</strong> #{{ $order->id }}</p>
                            <p class="mb-1"><strong>Khách hàng:</strong> {{ $order->customer_name }}</p>
                            <p class="mb-1"><strong>Email:</strong> {{ $order->customer_email }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Trạng thái:</strong> {!! $order->status_badge !!}</p>
                            <p class="mb-1"><strong>Tổng tiền:</strong> <span style="color: var(--primary); font-weight: 700;">{{ number_format($order->total_price, 0, ',', '.') }}đ</span></p>
                            <p class="mb-0"><strong>Ngày đặt:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                </div>

                <h5 class="fw-bold mb-3">Chi tiết đơn hàng</h5>
                <table class="table">
                    <thead><tr><th>Sản phẩm</th><th>Số lượng</th><th>Giá</th><th>Tổng</th></tr></thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td>{{ $item->product->name ?? 'N/A' }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ number_format($item->price, 0, ',', '.') }}đ</td>
                            <td class="fw-bold">{{ number_format($item->subtotal, 0, ',', '.') }}đ</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <a href="{{ route('home') }}" class="btn btn-primary-custom mt-3">
                    <i class="bi bi-house-door"></i> Về trang chủ
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
