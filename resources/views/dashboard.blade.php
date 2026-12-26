@extends('layouts.app')

@section('title', 'Tổng quan')

@section('content')
<section class="page-section">
    <div class="page-heading">
        <div><p class="eyebrow">Quản lý bán hàng</p><h1>Tình hình hôm nay</h1><p>Theo dõi tồn kho, đơn hàng và doanh thu của cửa hàng.</p></div>
        <a class="btn btn-primary" href="{{ route('products.create') }}">Thêm sản phẩm</a>
    </div>
    <div class="metric-grid">
        <article class="metric-card metric-primary"><span>Giá trị tồn kho</span><strong>{{ number_format($inventoryValue, 0, ',', '.') }} ₫</strong><small>{{ $productCount }} sản phẩm trong danh mục</small></article>
        <article class="metric-card"><span>Đơn đang xử lý</span><strong>{{ $activeOrderCount }}</strong><small>Cần tiếp tục theo dõi</small></article>
        <article class="metric-card"><span>Sắp hết hàng</span><strong>{{ $lowStockCount }}</strong><small>Tồn kho từ 1 đến 10</small></article>
        <article class="metric-card"><span>Doanh thu hoàn thành</span><strong>{{ number_format($completedRevenue, 0, ',', '.') }} ₫</strong><small>Từ các đơn đã hoàn thành</small></article>
    </div>
    <div class="dashboard-grid">
        <article class="panel">
            <div class="panel-heading"><div><h2>Sản phẩm cần chú ý</h2><p>Danh sách được sắp xếp theo tồn kho.</p></div><a href="{{ route('products.index') }}">Xem tất cả</a></div>
            <div class="attention-list">
                @forelse ($attentionProducts as $product)
                    <a href="{{ route('products.edit', $product) }}"><span class="item-avatar">{{ mb_substr($product->name, 0, 1) }}</span><span><strong>{{ $product->name }}</strong><small>{{ $product->sku }} · {{ $product->category }}</small></span><b>{{ $product->stock }} tồn</b></a>
                @empty
                    <div class="mini-empty">Chưa có sản phẩm.</div>
                @endforelse
            </div>
        </article>
        <article class="panel">
            <div class="panel-heading"><div><h2>Đơn hàng gần đây</h2><p>Cập nhật mới nhất trong hệ thống.</p></div><a href="{{ route('orders.index') }}">Quản lý</a></div>
            <div class="order-list">
                @forelse ($recentOrders as $order)
                    @php($statusClass = match ($order->status) { 'Hoàn thành' => 'status-success', 'Đang xử lý' => 'status-warning', 'Mới' => 'status-info', 'Đang giao' => 'status-primary', default => 'status-muted' })
                    <div><span><strong>{{ $order->order_code }}</strong><small>{{ $order->customer_name }}</small></span><span class="status-badge {{ $statusClass }}">{{ $order->status }}</span></div>
                @empty
                    <div class="mini-empty">Chưa có đơn hàng.</div>
                @endforelse
            </div>
        </article>
    </div>
</section>
@endsection
