@extends('layouts.app')

@section('title', 'Giỏ hàng')

@section('content')
<section class="page-section" aria-labelledby="cart-title">
    <div class="page-heading">
        <div><h1 id="cart-title">Giỏ hàng</h1><p>{{ $count }} sản phẩm trong giỏ</p></div>
        <a class="btn btn-outline-primary" href="{{ route('products.index') }}">Tiếp tục chọn hàng</a>
    </div>
    @if ($lines->isEmpty())
        <div class="panel empty-state">
            <strong>Giỏ hàng đang trống</strong>
            <p>Thêm sản phẩm còn hàng để tạo đơn.</p>
            <a class="btn btn-primary" href="{{ route('products.index') }}">Chọn sản phẩm</a>
        </div>
    @else
        <div class="flow-grid">
            <article class="panel cart-panel">
                @foreach ($lines as $line)
                    @php($product = $line['product'])
                    <div class="cart-line">
                        <div>
                            <strong>{{ $product?->name ?? 'Sản phẩm đã xóa' }}</strong>
                            <small>{{ $product?->sku }} · {{ $product?->stock ?? 0 }} trong kho</small>
                            @if (! $line['available'])
                                <small class="cart-error">Cập nhật số lượng hoặc bỏ sản phẩm này khỏi giỏ.</small>
                            @endif
                        </div>
                        @if ($product?->availableForSale())
                            <form class="quantity-control" method="POST" action="{{ route('cart.update', $product) }}">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="quantity" min="1" max="{{ $product->stock }}" value="{{ $line['quantity'] }}" aria-label="Số lượng {{ $product->name }}" required>
                                <button type="submit" class="btn btn-outline-primary">Cập nhật</button>
                            </form>
                        @else
                            <span>SL {{ $line['quantity'] }}</span>
                        @endif
                        <strong class="line-total">{{ number_format($line['subtotal'] / 100, 0, ',', '.') }} ₫</strong>
                        <form method="POST" action="{{ route('cart.destroy', $line['id']) }}">
                            @csrf
                            @method('DELETE')
                            <button class="table-action danger" type="submit">Bỏ</button>
                        </form>
                    </div>
                @endforeach
            </article>
            <form class="panel flow-form" method="POST" action="{{ route('cart.checkout') }}">
                @csrf
                <h2>Thông tin đặt hàng</h2>
                <label>Khách hàng<input class="form-control" name="customer_name" value="{{ old('customer_name') }}" autocomplete="name" maxlength="100" required></label>
                <label>Số điện thoại<input class="form-control" name="customer_phone" value="{{ old('customer_phone') }}" type="tel" autocomplete="tel" maxlength="16" required></label>
                <div class="cart-total"><span>Tổng tiền</span><strong>{{ number_format($total, 0, ',', '.') }} ₫</strong></div>
                <button type="submit" class="btn btn-primary">Đặt đơn</button>
            </form>
        </div>
    @endif
</section>
@endsection
