<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Tổng quan') | Khoẻ Store</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="app-shell">
    <aside class="sidebar" aria-label="Điều hướng chính">
        <a class="brand" href="{{ route('dashboard') }}"><span class="brand-mark">K</span><span><strong>Khoẻ Store</strong><small>Laravel Edition</small></span></a>
        <nav class="side-nav">
            <a @class(['active' => request()->routeIs('dashboard')]) href="{{ route('dashboard') }}">Tổng quan</a>
            <a @class(['active' => request()->routeIs('categories.*')]) href="{{ route('categories.index') }}">Danh mục</a>
            <a @class(['active' => request()->routeIs('products.*')]) href="{{ route('products.index') }}">Sản phẩm</a>
            <a @class(['active' => request()->routeIs('cart.*')]) href="{{ route('cart.index') }}">Giỏ hàng <b class="cart-count">{{ array_sum(session('cart', [])) }}</b></a>
            <a @class(['active' => request()->routeIs('orders.*')]) href="{{ route('orders.index') }}">Đơn hàng</a>
        </nav>
        <div class="sidebar-note"><strong>SQLite đang hoạt động</strong><small>Dữ liệu được lưu cục bộ</small></div>
        <div class="sidebar-user"><span>QL</span><div><strong>Quản lý cửa hàng</strong><small>admin&#64;khoestore.vn</small></div></div>
    </aside>
    <header class="mobile-header">
        <a href="{{ route('dashboard') }}"><span class="brand-mark">K</span><strong>Khoẻ Store</strong></a>
        <nav aria-label="Điều hướng di động">
            <a href="{{ route('categories.index') }}">Danh mục</a>
            <a href="{{ route('products.index') }}">Sản phẩm</a>
            <a href="{{ route('cart.index') }}">Giỏ ({{ array_sum(session('cart', [])) }})</a>
            <a href="{{ route('orders.index') }}">Đơn hàng</a>
        </nav>
    </header>
    <main class="main-content">
        @if (session('success'))
            <div class="flow-message" role="status">{{ session('success') }}</div>
        @elseif ($errors->any())
            @if (! request()->routeIs('products.create', 'products.edit'))
                <div class="flow-message flow-error" role="alert">{{ $errors->first() }}</div>
            @endif
        @endif
        @yield('content')
    </main>
</div>
</body>
</html>
