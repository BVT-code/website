@extends('layouts.admin')

@section('page-title', 'Chi tiết đơn hàng #' . $order->id)

@section('content')
<div class="row g-4">
    <!-- Order Info -->
    <div class="col-lg-8">
        <div class="card card-custom">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-receipt"></i> Đơn hàng #{{ $order->id }}</span>
                {!! $order->status_badge !!}
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="fw-bold">Thông tin khách hàng</h6>
                        <p class="mb-1"><strong>Họ tên:</strong> {{ $order->customer_name }}</p>
                        <p class="mb-1"><strong>Email:</strong> {{ $order->customer_email }}</p>
                        <p class="mb-1"><strong>SĐT:</strong> {{ $order->customer_phone ?? 'N/A' }}</p>
                        <p class="mb-0"><strong>Địa chỉ:</strong> {{ $order->customer_address ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="fw-bold">Thông tin đơn hàng</h6>
                        <p class="mb-1"><strong>Ngày đặt:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                        <p class="mb-1"><strong>Cập nhật:</strong> {{ $order->updated_at->format('d/m/Y H:i') }}</p>
                        <p class="mb-0"><strong>Tổng tiền:</strong> <span class="fw-bold" style="color: #4f46e5; font-size: 1.2rem;">{{ number_format($order->total_price, 0, ',', '.') }}đ</span></p>
                    </div>
                </div>

                <h6 class="fw-bold">Chi tiết sản phẩm</h6>
                <table class="table">
                    <thead><tr><th>Sản phẩm</th><th>Đơn giá</th><th>Số lượng</th><th>Thành tiền</th></tr></thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($item->product && $item->product->image)
                                        <img src="{{ asset($item->product->image) }}" alt="{{ $item->product->name ?? '' }}" style="width: 40px; height: 40px; object-fit: cover; border-radius: 6px;" class="me-2">
                                    @endif
                                    {{ $item->product->name ?? 'Sản phẩm đã bị xóa' }}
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
                            <td colspan="3" class="text-end fw-bold">Tổng cộng:</td>
                            <td class="fw-bold" style="color: #4f46e5; font-size: 1.1rem;">{{ number_format($order->total_price, 0, ',', '.') }}đ</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Status Update -->
    <div class="col-lg-4">
        <div class="card card-custom">
            <div class="card-header"><i class="bi bi-arrow-repeat"></i> Cập nhật trạng thái</div>
            <div class="card-body">
                <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="mb-3">
                        <select name="status" class="form-select" style="border-radius: 10px;">
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>⏳ Chờ xử lý</option>
                            <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>🔄 Đang xử lý</option>
                            <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>✅ Hoàn thành</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100" style="border-radius: 10px;">
                        <i class="bi bi-check-lg"></i> Cập nhật
                    </button>
                </form>
            </div>
        </div>

        <div class="card card-custom mt-4">
            <div class="card-body text-center">
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary w-100" style="border-radius: 10px;">
                    <i class="bi bi-arrow-left"></i> Quay lại danh sách
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
