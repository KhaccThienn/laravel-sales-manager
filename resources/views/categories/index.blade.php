@extends('layouts.app')

@section('title', 'Danh mục')

@section('content')
<section class="page-section" aria-labelledby="categories-title">
    <div class="page-heading">
        <div><h1 id="categories-title">Danh mục sản phẩm</h1><p>Nhóm sản phẩm để dễ tìm và quản lý tồn kho.</p></div>
    </div>
    <div class="flow-grid">
        <div class="category-grid">
            @forelse ($categories as $category)
                <article class="panel category-card">
                    <span class="category-icon" aria-hidden="true">{{ mb_substr($category->name, 0, 1) }}</span>
                    <small>{{ $category->products_count }} sản phẩm</small>
                    <h2>{{ $category->name }}</h2>
                    @if ($category->description)
                        <p>{{ $category->description }}</p>
                    @endif
                    <div class="flow-actions">
                        <a class="btn btn-outline-primary" href="{{ route('products.index', ['category' => $category->name]) }}">Xem sản phẩm</a>
                        <a class="table-action" href="{{ route('categories.edit', $category) }}#category-editor">Sửa</a>
                        <form method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('Xóa danh mục này?')">
                            @csrf
                            @method('DELETE')
                            <button class="table-action danger" type="submit">Xóa</button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="panel empty-state"><strong>Chưa có danh mục</strong><p>Thêm danh mục đầu tiên bằng biểu mẫu.</p></div>
            @endforelse
        </div>
        <form id="category-editor" class="panel flow-form" method="POST" action="{{ $editing ? route('categories.update', $editing) : route('categories.store') }}">
            @csrf
            @if ($editing)
                @method('PATCH')
            @endif
            <h2>{{ $editing ? 'Sửa danh mục' : 'Thêm danh mục' }}</h2>
            <label>Tên danh mục<input class="form-control" name="name" value="{{ old('name', $editing?->name) }}" maxlength="50" required></label>
            <label>Mô tả<textarea class="form-control" name="description" rows="3" maxlength="240">{{ old('description', $editing?->description) }}</textarea></label>
            <div class="flow-actions">
                <button class="btn btn-primary" type="submit">Lưu danh mục</button>
                @if ($editing)
                    <a class="btn btn-outline-primary" href="{{ route('categories.index') }}">Hủy</a>
                @endif
            </div>
        </form>
    </div>
</section>
@endsection
