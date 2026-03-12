@extends('layouts.admin')

@section('page-title', 'Quản lý đơn hàng')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0">Danh sách đơn hàng</h5>
    <div>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm {{ !request('status') ? 'btn-primary' : 'btn-outline-primary' }}" style="border-radius: 8px;">Tất cả</a>
        <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="btn btn-sm {{ request('status') == 'pending' ? 'btn-warning' : 'btn-outline-warning' }}" style="border-radius: 8px;">Chờ xử lý</a>
        <a href="{{ route('admin.orders.index', ['status' => 'processing']) }}" class="btn btn-sm {{ request('status') == 'processing' ? 'btn-info' : 'btn-outline-info' }}" style="border-radius: 8px;">Đang xử lý</a>
        <a href="{{ route('admin.orders.index', ['status' => 'completed']) }}" class="btn btn-sm {{ request('status') == 'completed' ? 'btn-success' : 'btn-outline-success' }}" style="border-radius: 8px;">Hoàn thành</a>
    </div>
</div>

<div class="card card-custom">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead style="background: #f8fafc;">
                <tr>
                    <th class="ps-4">ID</th>
                    <th>Khách hàng</th>
                    <th>Email</th>
                    <th>Tổng tiền</th>
                    <th>Sản phẩm</th>
                    <th>Trạng thái</th>
                    <th>Ngày đặt</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td class="ps-4 fw-bold">#{{ $order->id }}</td>
                    <td>{{ $order->customer_name }}</td>
                    <td>{{ $order->customer_email }}</td>
                    <td class="fw-bold" style="color: #4f46e5;">{{ number_format($order->total_price, 0, ',', '.') }}đ</td>
                    <td><span class="badge bg-secondary">{{ $order->items->count() }} sp</span></td>
                    <td>{!! $order->status_badge !!}</td>
                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary" style="border-radius: 6px;"><i class="bi bi-eye"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Chưa có đơn hàng nào</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $orders->appends(request()->query())->links() }}</div>
@endsection
