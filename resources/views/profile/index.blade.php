@extends('layouts.app')

@section('title', 'Trang cá nhân')

@section('content')
<div class="container py-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 mb-4">
            <div class="card card-custom h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div style="width: 80px; height: 80px; background: var(--primary); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2rem; margin: 0 auto;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    </div>
                    <h5 class="fw-bold">{{ $user->name }}</h5>
                    <p class="text-muted small mb-3">{{ $user->email }}</p>
                    <div class="d-grid gap-2">
                        <a href="{{ route('profile.index') }}" class="btn btn-primary-custom text-start"><i class="bi bi-person me-2"></i> Thông tin chung</a>
                        <a href="{{ route('profile.orders') }}" class="btn btn-light text-start"><i class="bi bi-box-seam me-2"></i> Đơn hàng của tôi</a>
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
            <h4 class="fw-bold mb-4">Quản lý tài khoản</h4>
            
            <!-- Stats -->
            <div class="row g-4 mb-4">
                <div class="col-sm-4">
                    <div class="card card-custom h-100 bg-primary text-white">
                        <div class="card-body text-center">
                            <i class="bi bi-cart-check" style="font-size: 2rem;"></i>
                            <h3 class="fw-bold mb-0 mt-2">{{ $totalOrders }}</h3>
                            <p class="mb-0">Tổng đơn hàng</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="card card-custom h-100 bg-info text-white">
                        <div class="card-body text-center">
                            <i class="bi bi-clock-history" style="font-size: 2rem;"></i>
                            <h3 class="fw-bold mb-0 mt-2">{{ $pendingOrders }}</h3>
                            <p class="mb-0">Đơn chờ xử lý</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="card card-custom h-100 bg-success text-white">
                        <div class="card-body text-center">
                            <i class="bi bi-cash-coin" style="font-size: 2rem;"></i>
                            <h4 class="fw-bold mb-0 mt-2">{{ number_format($totalSpent, 0, ',', '.') }}đ</h4>
                            <p class="mb-0">Tổng chi tiêu</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Info Details -->
            <div class="card card-custom">
                <div class="card-header bg-white fw-bold"><i class="bi bi-info-circle"></i> Thông tin chi tiết</div>
                <div class="card-body">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <th width="30%" class="text-muted">Họ và tên:</th>
                            <td class="fw-bold">{{ $user->name }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Email:</th>
                            <td>{{ $user->email }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Số điện thoại:</th>
                            <td>{{ $user->phone ?? 'Chưa cập nhật' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Địa chỉ:</th>
                            <td>{{ $user->address ?? 'Chưa cập nhật' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Ngày tham gia:</th>
                            <td>{{ $user->created_at->format('d/m/Y') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
