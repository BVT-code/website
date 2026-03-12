@extends('layouts.app')

@section('title', 'Đơn hàng của tôi')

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
            <h4 class="fw-bold mb-4">Lịch sử đơn hàng</h4>
            
            <div class="card card-custom">
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead style="background: #f8fafc;">
                            <tr>
                                <th class="ps-4">Mã ĐH</th>
                                <th>Ngày đặt</th>
                                <th>Sản phẩm</th>
                                <th>Tổng tiền</th>
                                <th>Trạng thái</th>
                                <th>Chi tiết</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                            <tr>
                                <td class="ps-4 fw-bold">#{{ $order->id }}</td>
                                <td>{{ $order->created_at->format('d/m/Y') }}</td>
                                <td>{{ $order->items->count() }} sp</td>
                                <td class="fw-bold text-primary">{{ number_format($order->total_price, 0, ',', '.') }}đ</td>
                                <td>{!! $order->status_badge !!}</td>
                                <td>
                                    <a href="{{ route('profile.order-detail', $order->id) }}" class="btn btn-sm btn-outline-primary" style="border-radius: 6px;">Xem</a>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">Bạn chưa có đơn hàng nào. <a href="{{ route('products.index') }}" class="text-primary fw-bold">Mua sắm ngay</a></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-4">{{ $orders->links() }}</div>
        </div>
    </div>
</div>
@endsection
