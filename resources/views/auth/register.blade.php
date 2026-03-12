@extends('layouts.app')

@section('title', 'Đăng ký')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card product-card p-4">
                <div class="text-center mb-4">
                    <div style="font-size: 3rem;">📝</div>
                    <h3 class="fw-bold mt-2">Đăng ký tài khoản</h3>
                    <p class="text-muted">Tạo tài khoản để mua hàng và theo dõi đơn hàng</p>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger" style="border-radius: 12px;">
                        @foreach($errors->all() as $error)
                            <div><i class="bi bi-exclamation-circle"></i> {{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('register') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Họ và tên <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text" style="border-radius: 10px 0 0 10px;"><i class="bi bi-person"></i></span>
                            <input type="text" name="name" class="form-control" placeholder="Nguyễn Văn A" value="{{ old('name') }}" required style="border-radius: 0 10px 10px 0;">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text" style="border-radius: 10px 0 0 10px;"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" class="form-control" placeholder="your@email.com" value="{{ old('email') }}" required style="border-radius: 0 10px 10px 0;">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Mật khẩu <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text" style="border-radius: 10px 0 0 10px;"><i class="bi bi-lock"></i></span>
                                <input type="password" name="password" class="form-control" placeholder="Tối thiểu 6 ký tự" required style="border-radius: 0 10px 10px 0;">
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Xác nhận mật khẩu <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text" style="border-radius: 10px 0 0 10px;"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" name="password_confirmation" class="form-control" placeholder="Nhập lại mật khẩu" required style="border-radius: 0 10px 10px 0;">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Số điện thoại</label>
                        <div class="input-group">
                            <span class="input-group-text" style="border-radius: 10px 0 0 10px;"><i class="bi bi-telephone"></i></span>
                            <input type="text" name="phone" class="form-control" placeholder="0123-456-789" value="{{ old('phone') }}" style="border-radius: 0 10px 10px 0;">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Địa chỉ</label>
                        <div class="input-group">
                            <span class="input-group-text" style="border-radius: 10px 0 0 10px;"><i class="bi bi-geo-alt"></i></span>
                            <textarea name="address" class="form-control" placeholder="Địa chỉ giao hàng mặc định" rows="2" style="border-radius: 0 10px 10px 0;">{{ old('address') }}</textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary-custom w-100 py-2">
                        <i class="bi bi-person-plus"></i> Đăng ký
                    </button>
                </form>

                <div class="text-center mt-4">
                    <p class="text-muted">Đã có tài khoản? <a href="{{ route('login') }}" class="text-decoration-none fw-bold" style="color: var(--primary);">Đăng nhập</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
