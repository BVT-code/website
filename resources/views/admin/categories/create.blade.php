@extends('layouts.admin')

@section('page-title', 'Thêm danh mục')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-custom">
            <div class="card-header"><i class="bi bi-plus-circle"></i> Thêm danh mục mới</div>
            <div class="card-body p-4">
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tên danh mục <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required style="border-radius: 10px;">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Mô tả</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3" style="border-radius: 10px;">{{ old('description') }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Trạng thái</label>
                        <select name="status" class="form-select" style="border-radius: 10px;">
                            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Hiển thị (Active)</option>
                            <option value="hidden" {{ old('status') == 'hidden' ? 'selected' : '' }}>Ẩn (Hidden)</option>
                        </select>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary" style="border-radius: 10px;"><i class="bi bi-check-lg"></i> Tạo danh mục</button>
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary" style="border-radius: 10px;">Hủy</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
