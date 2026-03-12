@extends('layouts.admin')

@section('page-title', 'Dashboard')

@section('content')
<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #4f46e5, #6366f1);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-number">{{ $stats['total_products'] }}</div>
                    <div class="stat-label">Sản phẩm</div>
                </div>
                <div class="stat-icon"><i class="bi bi-box-seam"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #06b6d4, #0891b2);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-number">{{ $stats['total_categories'] }}</div>
                    <div class="stat-label">Danh mục</div>
                </div>
                <div class="stat-icon"><i class="bi bi-folder"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-number">{{ $stats['total_orders'] }}</div>
                    <div class="stat-label">Đơn hàng</div>
                </div>
                <div class="stat-icon"><i class="bi bi-receipt"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #10b981, #059669);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-number">{{ number_format($stats['total_revenue'], 0, ',', '.') }}đ</div>
                    <div class="stat-label">Doanh thu</div>
                </div>
                <div class="stat-icon"><i class="bi bi-cash-stack"></i></div>
            </div>
        </div>
    </div>
</div>

<!-- AI Button & Pending Orders -->
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card card-custom">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-robot"></i> AI Analytics</span>
            </div>
            <div class="card-body text-center py-4">
                <div style="font-size: 3rem;">🤖</div>
                <p class="text-muted mb-3">Phân tích hành vi khách hàng bằng AI</p>
                <a href="{{ route('admin.ai.analytics') }}" class="btn btn-ai-admin">
                    <i class="bi bi-robot"></i> Phân tích hành vi khách hàng (AI)
                </a>
                <div class="mt-3 p-3 rounded" style="background: #f8fafc;">
                    <small class="text-muted">
                        Dữ liệu đã thu thập: <strong>search_history</strong> • <strong>view_count</strong> • <strong>rating</strong>
                    </small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card card-custom">
            <div class="card-header"><i class="bi bi-clock-history"></i> Đơn hàng gần đây</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th class="ps-3">ID</th><th>Khách hàng</th><th>Tổng tiền</th><th>Trạng thái</th></tr></thead>
                    <tbody>
                        @forelse($stats['recent_orders'] as $order)
                        <tr>
                            <td class="ps-3">#{{ $order->id }}</td>
                            <td>{{ $order->customer_name }}</td>
                            <td>{{ number_format($order->total_price, 0, ',', '.') }}đ</td>
                            <td>{!! $order->status_badge !!}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">Chưa có đơn hàng</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Top Products & Top Searches -->
<div class="row g-4">
    <div class="col-md-6">
        <div class="card card-custom">
            <div class="card-header"><i class="bi bi-trophy"></i> Top sản phẩm xem nhiều nhất</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th class="ps-3">Sản phẩm</th><th>Lượt xem</th><th>Đánh giá</th></tr></thead>
                    <tbody>
                        @foreach($stats['top_products'] as $product)
                        <tr>
                            <td class="ps-3">{{ $product->name }}</td>
                            <td><i class="bi bi-eye"></i> {{ $product->view_count }}</td>
                            <td>⭐ {{ number_format($product->rating, 1) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card card-custom">
            <div class="card-header"><i class="bi bi-search"></i> Top từ khóa tìm kiếm (AI Data)</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th class="ps-3">Từ khóa</th><th>Số lần tìm</th></tr></thead>
                    <tbody>
                        @forelse($stats['top_searches'] as $search)
                        <tr>
                            <td class="ps-3">{{ $search->keyword }}</td>
                            <td><span class="badge bg-primary">{{ $search->count }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="2" class="text-center text-muted py-3">Chưa có dữ liệu tìm kiếm</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
