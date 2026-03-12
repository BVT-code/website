@extends('layouts.admin')

@section('page-title', 'Quản lý sản phẩm')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0">Danh sách sản phẩm</h5>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary" style="border-radius: 10px;">
        <i class="bi bi-plus-lg"></i> Thêm sản phẩm
    </a>
</div>

<!-- Filter -->
<div class="card card-custom mb-4">
    <div class="card-body py-3">
        <form action="{{ route('admin.products.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-bold">Danh mục</label>
                <select name="category_id" class="form-select" style="border-radius: 10px;">
                    <option value="">Tất cả danh mục</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Tìm kiếm</label>
                <input type="text" name="search" class="form-control" placeholder="Tên sản phẩm..." value="{{ request('search') }}" style="border-radius: 10px;">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary" style="border-radius: 10px;"><i class="bi bi-funnel"></i> Lọc</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary" style="border-radius: 10px;">Xóa lọc</a>
            </div>
        </form>
    </div>
</div>

<div class="card card-custom">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead style="background: #f8fafc;">
                <tr>
                    <th class="ps-4">ID</th>
                    <th>Hình ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th>Danh mục</th>
                    <th>Giá</th>
                    <th>Tồn kho</th>
                    <th>Lượt xem</th>
                    <th>Đánh giá</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td class="ps-4">{{ $product->id }}</td>
                    <td>
                        @if($product->image)
                            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                        @else
                            <div style="width: 50px; height: 50px; background: #f1f5f9; border-radius: 8px; display: flex; align-items: center; justify-content: center;">📦</div>
                        @endif
                    </td>
                    <td class="fw-bold">{{ Str::limit($product->name, 30) }}</td>
                    <td><span class="badge bg-info">{{ $product->category->name ?? 'N/A' }}</span></td>
                    <td>{{ number_format($product->price, 0, ',', '.') }}đ</td>
                    <td>{{ $product->stock }}</td>
                    <td><i class="bi bi-eye"></i> {{ $product->view_count }}</td>
                    <td>⭐ {{ number_format($product->rating, 1) }}</td>
                    <td>
                        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-primary" style="border-radius: 6px;"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" style="border-radius: 6px;"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center text-muted py-4">Chưa có sản phẩm nào</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $products->appends(request()->query())->links() }}</div>
@endsection
