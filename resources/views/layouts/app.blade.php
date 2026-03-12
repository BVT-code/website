<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mini E-Commerce') - Shop Online</title>
    <meta name="description" content="@yield('description', 'Website bán hàng trực tuyến - Mini E-Commerce')">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #3730a3;
            --secondary: #06b6d4;
            --accent: #f59e0b;
            --bg-dark: #0f172a;
            --bg-card: #1e293b;
            --text-light: #e2e8f0;
        }
        * { font-family: 'Inter', sans-serif; }
        body { background: #f8fafc; }

        /* Navbar */
        .navbar-custom {
            background: linear-gradient(135deg, var(--bg-dark) 0%, #1a1a2e 100%);
            box-shadow: 0 2px 20px rgba(0,0,0,0.3);
            padding: 0.8rem 0;
        }
        .navbar-custom .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            background: linear-gradient(135deg, var(--secondary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .navbar-custom .nav-link {
            color: var(--text-light) !important;
            font-weight: 500;
            transition: all 0.3s;
            padding: 0.5rem 1rem !important;
            border-radius: 8px;
            margin: 0 2px;
        }
        .navbar-custom .nav-link:hover {
            background: rgba(255,255,255,0.1);
            color: var(--secondary) !important;
        }
        .cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--accent);
            color: #000;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 0.7rem;
            font-weight: 700;
        }
        .search-box {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 25px;
            overflow: hidden;
        }
        .search-box input {
            background: transparent !important;
            border: none !important;
            color: #fff !important;
            padding: 8px 16px;
        }
        .search-box input::placeholder { color: rgba(255,255,255,0.5); }
        .search-box button {
            background: var(--secondary);
            border: none;
            color: #fff;
            padding: 8px 16px;
            border-radius: 0 25px 25px 0;
        }

        /* Product Cards */
        .product-card {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            height: 100%;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.15);
        }
        .product-card .card-img-top {
            height: 200px;
            object-fit: cover;
        }
        .product-card .card-body { padding: 1.2rem; }
        .product-card .product-price {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--primary);
        }
        .product-card .product-name {
            font-weight: 600;
            color: #1e293b;
            text-decoration: none;
        }
        .product-card .product-name:hover { color: var(--primary); }

        /* Rating Stars */
        .star-rating { color: var(--accent); }
        .star-rating .bi-star-fill { margin-right: 1px; }

        /* View Count */
        .view-count {
            color: #94a3b8;
            font-size: 0.85rem;
        }

        /* Buttons */
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            border-radius: 10px;
            padding: 10px 24px;
            font-weight: 600;
            color: #fff;
            transition: all 0.3s;
        }
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(79, 70, 229, 0.4);
            color: #fff;
        }
        .btn-ai {
            background: linear-gradient(135deg, #8b5cf6, #6366f1);
            border: none;
            border-radius: 10px;
            padding: 10px 24px;
            font-weight: 600;
            color: #fff;
            transition: all 0.3s;
        }
        .btn-ai:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(139, 92, 246, 0.4);
            color: #fff;
        }
        .btn-ai i { margin-right: 6px; }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, var(--bg-dark) 0%, #1a1a2e 50%, #16213e 100%);
            padding: 4rem 0;
            color: #fff;
            position: relative;
            overflow: hidden;
        }
        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(79,70,229,0.2) 0%, transparent 70%);
            border-radius: 50%;
        }
        .hero-section h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        .hero-section p { color: #94a3b8; font-size: 1.1rem; }

        /* Section Headers */
        .section-title {
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }
        .section-subtitle {
            color: #64748b;
            margin-bottom: 2rem;
        }

        /* Footer */
        .footer {
            background: var(--bg-dark);
            color: var(--text-light);
            padding: 3rem 0 1.5rem;
            margin-top: 4rem;
        }
        .footer a { color: var(--text-light); text-decoration: none; }
        .footer a:hover { color: var(--secondary); }

        /* Category Badge */
        .category-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            background: rgba(79, 70, 229, 0.1);
            color: var(--primary);
        }

        /* Alert */
        .alert { border-radius: 12px; border: none; }

        /* Add to Cart Button */
        .btn-cart {
            background: linear-gradient(135deg, var(--secondary), #0891b2);
            border: none;
            color: #fff;
            border-radius: 8px;
            padding: 6px 16px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.3s;
        }
        .btn-cart:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(6,182,212,0.4);
            color: #fff;
        }

        /* Pagination */
        .pagination .page-link {
            border-radius: 8px;
            margin: 0 3px;
            border: none;
            color: var(--primary);
        }
        .pagination .page-item.active .page-link {
            background: var(--primary);
            color: #fff;
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="bi bi-shop"></i> MiniShop
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" style="border-color: rgba(255,255,255,0.3);">
                <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}"><i class="bi bi-house-door"></i> Trang chủ</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}"><i class="bi bi-grid"></i> Sản phẩm</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Admin</a></li>
                </ul>
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item me-3">
                        <form class="d-flex search-box" action="{{ route('search') }}" method="GET">
                            <input type="text" name="q" class="form-control" placeholder="Tìm kiếm sản phẩm..." value="{{ request('q') }}" style="width: 200px;">
                            <button type="submit"><i class="bi bi-search"></i></button>
                        </form>
                    </li>
                    <li class="nav-item me-3">
                        <a href="{{ route('cart.index') }}" class="nav-link position-relative" style="color: #fff !important;">
                            <i class="bi bi-cart3 fs-5"></i>
                            @php $cartCount = count(session('cart', [])); @endphp
                            @if($cartCount > 0)
                                <span class="cart-badge">{{ $cartCount }}</span>
                            @endif
                        </a>
                    </li>
                    @guest
                        <li class="nav-item"><a href="{{ route('login') }}" class="nav-link btn btn-outline-light btn-sm mx-1" style="border-radius: 20px;">Đăng nhập</a></li>
                        <li class="nav-item"><a href="{{ route('register') }}" class="nav-link btn btn-primary-custom btn-sm mx-1" style="padding: 5px 15px; border-radius: 20px;">Đăng ký</a></li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" style="display: flex; align-items: center; gap: 8px;">
                                <div style="width: 30px; height: 30px; background: var(--secondary); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 14px;">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <span class="d-none d-lg-inline">{{ explode(' ', Auth::user()->name)[0] }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow" style="border-radius: 12px; border: none; overflow: hidden;">
                                <li><a class="dropdown-item py-2" href="{{ route('profile.index') }}"><i class="bi bi-person me-2"></i> Trang cá nhân</a></li>
                                <li><a class="dropdown-item py-2" href="{{ route('profile.orders') }}"><i class="bi bi-box-seam me-2"></i> Đơn hàng của tôi</a></li>
                                @if(Auth::user()->isAdmin())
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item py-2 text-primary fw-bold" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i> Admin Panel</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item py-2 text-danger"><i class="bi bi-box-arrow-right me-2"></i> Đăng xuất</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    <div class="container mt-3">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <!-- Content -->
    @yield('content')

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <h5 style="background: linear-gradient(135deg, var(--secondary), var(--accent)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 700;">
                        <i class="bi bi-shop" style="-webkit-text-fill-color: var(--secondary);"></i> MiniShop
                    </h5>
                    <p class="text-muted">Website bán hàng trực tuyến với công nghệ AI tiên tiến.</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h6>Liên kết nhanh</h6>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}">Trang chủ</a></li>
                        <li><a href="{{ route('products.index') }}">Sản phẩm</a></li>
                        <li><a href="{{ route('cart.index') }}">Giỏ hàng</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-3">
                    <h6>Liên hệ</h6>
                    <p class="text-muted mb-1"><i class="bi bi-envelope"></i> contact@minishop.vn</p>
                    <p class="text-muted mb-1"><i class="bi bi-telephone"></i> 0123-456-789</p>
                    <p class="text-muted"><i class="bi bi-geo-alt"></i> TP. Hồ Chí Minh, Việt Nam</p>
                </div>
            </div>
            <hr style="border-color: rgba(255,255,255,0.1);">
            <p class="text-center text-muted mb-0">&copy; {{ date('Y') }} MiniShop - Mini E-Commerce Project | Laravel MVC</p>
        </div>
    </footer>

    <!-- AI Modal -->
    <div class="modal fade" id="aiModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 16px; border: none;">
                <div class="modal-header" style="background: linear-gradient(135deg, #8b5cf6, #6366f1); border-radius: 16px 16px 0 0; border: none;">
                    <h5 class="modal-title text-white"><i class="bi bi-robot"></i> AI Feature</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">🤖</div>
                    <h5 id="aiModalTitle">Tính năng AI</h5>
                    <p class="text-muted" id="aiModalBody">Tính năng AI đang được phát triển. Hệ thống đã sẵn sàng thu thập dữ liệu (search_history, view_count, rating) để phục vụ cho việc tích hợp AI trong tương lai.</p>
                    <div class="mt-3 p-3 rounded" style="background: #f1f5f9;">
                        <small class="text-muted">
                            <i class="bi bi-database"></i> Dữ liệu đang được thu thập: <br>
                            <strong>search_history</strong> • <strong>view_count</strong> • <strong>rating</strong>
                        </small>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 8px;">Đóng</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showAiModal(title, body) {
            document.getElementById('aiModalTitle').textContent = title;
            if (body) document.getElementById('aiModalBody').textContent = body;
            new bootstrap.Modal(document.getElementById('aiModal')).show();
        }
    </script>
    @stack('scripts')
</body>
</html>
