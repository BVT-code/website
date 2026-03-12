@extends('layouts.admin')

@section('page-title', 'AI Phân tích hành vi khách hàng')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h4 class="fw-bold mb-0">
            <span style="background: linear-gradient(135deg, #8b5cf6, #6366f1); padding: 8px 12px; border-radius: 12px; color: white; display: inline-block; margin-right: 10px;">
                <i class="bi bi-robot"></i>
            </span>
            Insights & Analytics
        </h4>
        <p class="text-muted mt-2 mb-0">Dữ liệu phân tích chuyên sâu được cung cấp bởi AI</p>
    </div>
    <div class="col-md-4 text-end">
        <button class="btn btn-outline-primary" style="border-radius: 10px;" onclick="window.print()"><i class="bi bi-printer"></i> Báo cáo</button>
    </div>
</div>

<!-- Key Metrics Row -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card card-custom border-0 h-100" style="background: linear-gradient(135deg, #4f46e5, #3730a3); color: white;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1 opacity-75">Tỉ lệ chốt đơn (Conversion Rate)</p>
                        <h2 class="fw-bold mb-0">{{ number_format($completionRate, 1) }}%</h2>
                    </div>
                    <div style="font-size: 2.5rem; opacity: 0.8;"><i class="bi bi-graph-up-arrow"></i></div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card card-custom h-100">
            <div class="card-header bg-white fw-bold py-3"><i class="bi bi-search mt-1 me-2 text-primary"></i> Từ khóa thịnh hành (Trending Search)</div>
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2">
                    @forelse($topKeywords as $index => $kw)
                        <div class="badge bg-light text-dark p-2 px-3 border" style="border-radius: 15px;">
                            <span class="text-muted me-1">#{{ $index + 1 }}</span>
                            <span class="fw-bold">{{ $kw->keyword }}</span>
                            <span class="badge bg-primary rounded-pill ms-2">{{ $kw->count }}</span>
                        </div>
                    @empty
                        <span class="text-muted">Chưa có dữ liệu tìm kiếm.</span>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Detailed Analytics -->
<div class="row g-4">
    <div class="col-md-12">
        <div class="card card-custom">
            <div class="card-header bg-white fw-bold py-3"><i class="bi bi-pie-chart mt-1 me-2 text-primary"></i> Phân tích danh mục bán chạy (Sales by Category)</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead style="background: #f8fafc;">
                        <tr>
                            <th class="ps-4">Xếp hạng</th>
                            <th>Danh mục</th>
                            <th>Số lượng bán ra</th>
                            <th>Doanh thu mang lại</th>
                            <th>Đóng góp</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $totalRev = $topCategories->sum('revenue'); @endphp
                        @forelse($topCategories as $index => $cat)
                        @php $percent = $totalRev > 0 ? ($cat->revenue / $totalRev) * 100 : 0; @endphp
                        <tr>
                            <td class="ps-4 fw-bold text-muted">#{{ $index + 1 }}</td>
                            <td class="fw-bold text-dark">{{ $cat->name }}</td>
                            <td>{{ $cat->total_sold }} sp</td>
                            <td class="fw-bold text-primary">{{ number_format($cat->revenue, 0, ',', '.') }}đ</td>
                            <td style="width: 200px;">
                                <div class="d-flex align-items-center">
                                    <div class="progress flex-grow-1 border" style="height: 10px; border-radius: 5px; margin-right: 10px;">
                                        <div class="progress-bar bg-success" style="width: {{ $percent }}%"></div>
                                    </div>
                                    <small class="fw-bold">{{ number_format($percent, 1) }}%</small>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Chưa có dữ liệu kinh doanh.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Future ML Models Placeholder -->
<div class="row mt-4">
    <div class="col-12">
        <div class="alert alert-info border-0" style="border-radius: 12px; background: rgba(139, 92, 246, 0.1); color: #4c1d95;">
            <i class="bi bi-info-circle-fill me-2"></i> <strong>Machine Learning Pipeline:</strong> Hệ thống đã sẵn sàng dữ liệu cho các mô hình Dự đoán tồn kho (Demand Forecasting) và Cụm khách hàng (Customer Clustering). Sẽ tự động kích hoạt khi đạt đủ 1,000 orders.
        </div>
    </div>
</div>
@endsection
