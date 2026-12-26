@extends('layouts.app')

@section('title', 'Sản phẩm')

@section('content')
<section class="page-section">
    <div class="page-heading"><div><p class="eyebrow">Danh mục</p><h1>Quản lý sản phẩm</h1><p>Tìm kiếm và kiểm soát tồn kho trong cơ sở dữ liệu.</p></div><a class="btn btn-primary" href="{{ route('products.create') }}">Thêm sản phẩm</a></div>
    <form class="filter-panel catalog-toolbar panel" method="GET" action="{{ route('products.index') }}">
        <label><span>Tìm kiếm</span><input class="form-control" name="search" value="{{ request('search') }}" placeholder="Tên hoặc mã SKU"></label>
        <label><span>Danh mục</span><select class="form-select" name="category"><option value="">Tất cả danh mục</option>@foreach ($categories as $category)<option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>@endforeach</select></label>
        <label><span>Khả dụng</span><select class="form-select" name="availability">
            <option value="">Tất cả</option>
            <option value="in" @selected(request('availability') === 'in')>Có thể mua</option>
            <option value="out" @selected(request('availability') === 'out')>Hết hàng / Ngừng bán</option>
        </select></label>
        <label><span>Sắp xếp</span><select class="form-select" name="sort">
            <option value="">Mới thêm</option>
            <option value="price-asc" @selected(request('sort') === 'price-asc')>Giá tăng dần</option>
            <option value="price-desc" @selected(request('sort') === 'price-desc')>Giá giảm dần</option>
            <option value="name" @selected(request('sort') === 'name')>Tên A-Z</option>
        </select></label>
        <div class="flow-actions">
            <button class="btn btn-outline-primary" type="submit">Lọc dữ liệu</button>
            @if (request()->hasAny(['search', 'category', 'availability', 'sort']))
                <a class="clear-filter" href="{{ route('products.index') }}">Xóa lọc</a>
            @endif
        </div>
    </form>
    <div class="table-panel panel">
        @if ($products->count())
            <div class="table-responsive"><table class="table align-middle adaptive-table"><thead><tr><th>Sản phẩm</th><th>Danh mục</th><th class="text-end">Giá bán</th><th class="text-end">Tồn kho</th><th>Trạng thái</th><th class="text-end">Thao tác</th></tr></thead><tbody>
                @foreach ($products as $product)
                    @php($statusClass = match ($product->status) { 'Đang bán' => 'status-success', 'Sắp hết' => 'status-warning', default => 'status-muted' })
                    <tr>
                        <td><div class="product-cell">
                            <span class="item-avatar">{{ mb_substr($product->name, 0, 1) }}</span>
                            <span><a class="table-action name-action" href="{{ route('products.show', $product) }}">{{ $product->name }}</a><small>{{ $product->sku }}</small></span>
                        </div></td>
                        <td data-label="Danh mục">{{ $product->category }}</td>
                        <td class="text-end fw-semibold" data-label="Giá bán">{{ number_format($product->price, 0, ',', '.') }} ₫</td>
                        <td class="text-end fw-bold" data-label="Tồn kho">{{ $product->stock }}</td>
                        <td data-label="Trạng thái"><span class="status-badge {{ $statusClass }}">{{ $product->status }}</span></td>
                        <td class="text-end row-actions">
                            <form class="d-inline" method="POST" action="{{ route('cart.store', $product) }}">
                                @csrf
                                <button class="table-action" type="submit" @disabled(! $product->availableForSale())>Thêm vào giỏ</button>
                            </form>
                            <a class="table-action" href="{{ route('products.edit', $product) }}">Sửa</a>
                            <form class="d-inline" method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Xóa sản phẩm này?')">
                                @csrf
                                @method('DELETE')
                                <button class="table-action danger" type="submit">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody></table></div>
            <div class="pagination-wrap">{{ $products->links() }}</div>
        @else
            <div class="empty-state"><strong>Không tìm thấy sản phẩm</strong><p>Hãy thay đổi từ khóa hoặc tạo sản phẩm mới.</p><a class="btn btn-outline-primary" href="{{ route('products.create') }}">Tạo sản phẩm</a></div>
        @endif
    </div>
</section>
@endsection
