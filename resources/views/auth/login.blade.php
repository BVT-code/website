@extends('layouts.app')

@section('title', 'Đăng nhập')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card product-card p-4">
                <div class="text-center mb-4">
                    <div style="font-size: 3rem;">🔐</div>
                    <h3 class="fw-bold mt-2">Đăng nhập</h3>
                    <p class="text-muted">Chào mừng bạn quay trở lại MiniShop</p>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger" style="border-radius: 12px;">
                        @foreach($errors->all() as $error)
                            <div><i class="bi bi-exclamation-circle"></i> {{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email</label>
                        <div class="input-group">
                            <span class="input-group-text" style="border-radius: 10px 0 0 10px;"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" class="form-control" placeholder="your@email.com" value="{{ old('email') }}" required style="border-radius: 0 10px 10px 0;">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Mật khẩu</label>
                        <div class="input-group">
                            <span class="input-group-text" style="border-radius: 10px 0 0 10px;"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required style="border-radius: 0 10px 10px 0;">
                        </div>
                    </div>
                    <div class="mb-4 form-check">
                        <input type="checkbox" name="remember" class="form-check-input" id="remember">
                        <label class="form-check-label" for="remember">Nhớ đăng nhập</label>
                    </div>
                    <button type="submit" class="btn btn-primary-custom w-100 py-2">
                        <i class="bi bi-box-arrow-in-right"></i> Đăng nhập
                    </button>
                </form>

                <div class="text-center mt-4">
                    <p class="text-muted">Chưa có tài khoản? <a href="{{ route('register') }}" class="text-decoration-none fw-bold" style="color: var(--primary);">Đăng ký ngay</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
