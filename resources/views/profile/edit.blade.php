@extends('layouts.app')

@section('title', 'Cập nhật hồ sơ')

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
                        <a href="{{ route('profile.orders') }}" class="btn btn-light text-start"><i class="bi bi-box-seam me-2"></i> Đơn hàng của tôi</a>
                        <a href="{{ route('profile.edit') }}" class="btn btn-primary-custom text-start"><i class="bi bi-pencil-square me-2"></i> Cập nhật hồ sơ</a>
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
            <h4 class="fw-bold mb-4">Cập nhật hồ sơ</h4>
            
            <div class="card card-custom">
                <div class="card-body p-4">
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label fw-bold">Họ và tên <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required style="border-radius: 10px;">
                            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" class="form-control bg-light" value="{{ $user->email }}" readonly disabled style="border-radius: 10px;">
                            <small class="text-muted">Email không thể thay đổi</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Số điện thoại</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" style="border-radius: 10px;">
                            @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Địa chỉ nhận hàng mặc định</label>
                            <textarea name="address" class="form-control" rows="3" style="border-radius: 10px;">{{ old('address', $user->address) }}</textarea>
                            @error('address') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <button type="submit" class="btn btn-primary-custom px-4 py-2" style="border-radius: 10px;">
                            <i class="bi bi-save"></i> Lưu thay đổi
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
