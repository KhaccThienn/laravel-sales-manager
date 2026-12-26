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
            <a @class(['active' => request()->routeIs('dashboard')]) href="{{ route('dashboard') }}"><span>01</span>Tổng quan</a>
            <a @class(['active' => request()->routeIs('products.*')]) href="{{ route('products.index') }}"><span>02</span>Sản phẩm</a>
            <a @class(['active' => request()->routeIs('orders.*')]) href="{{ route('orders.index') }}"><span>03</span>Đơn hàng</a>
        </nav>
        <div class="sidebar-note"><strong>SQLite đang hoạt động</strong><small>Dữ liệu được lưu cục bộ</small></div>
        <div class="sidebar-user"><span>QL</span><div><strong>Quản lý cửa hàng</strong><small>admin&#64;khoestore.vn</small></div></div>
    </aside>
    <header class="mobile-header">
        <a href="{{ route('dashboard') }}"><span class="brand-mark">K</span><strong>Khoẻ Store</strong></a>
        <nav><a href="{{ route('products.index') }}">Sản phẩm</a><a href="{{ route('orders.index') }}">Đơn hàng</a></nav>
    </header>
    <main class="main-content">
        @if (session('success'))
            <div class="flash-message" role="status">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
</div>
</body>
</html>
