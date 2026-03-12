@extends('layouts.admin')

@section('page-title', 'Quản lý danh mục')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0">Danh sách danh mục</h5>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary" style="border-radius: 10px;">
        <i class="bi bi-plus-lg"></i> Thêm danh mục
    </a>
</div>

<div class="card card-custom">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead style="background: #f8fafc;">
                <tr>
                    <th class="ps-4">ID</th>
                    <th>Tên danh mục</th>
                    <th>Slug</th>
                    <th>Số sản phẩm</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                <tr>
                    <td class="ps-4">{{ $category->id }}</td>
                    <td class="fw-bold">{{ $category->name }}</td>
                    <td><code>{{ $category->slug }}</code></td>
                    <td><span class="badge bg-info">{{ $category->products_count }}</span></td>
                    <td>
                        @if($category->status == 'active')
                            <span class="badge bg-success">Hiển thị</span>
                        @else
                            <span class="badge bg-secondary">Ẩn</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-primary" style="border-radius: 6px;"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa danh mục này?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" style="border-radius: 6px;"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Chưa có danh mục nào</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $categories->links() }}</div>
@endsection
