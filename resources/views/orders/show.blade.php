@extends('layouts.app')

@section('title', $order->order_code)

@section('content')
<section class="page-section narrow-page" aria-labelledby="order-title">
    <div class="page-heading">
        <div><p class="eyebrow">{{ $order->status }}</p><h1 id="order-title">Đơn {{ $order->order_code }}</h1><p>{{ $order->customer_name }} · {{ $order->customer_phone }}</p></div>
        <a class="btn btn-outline-primary" href="{{ route('orders.index') }}">Về đơn hàng</a>
    </div>
    <div class="panel table-panel">
        @if ($order->items->isNotEmpty())
            <div class="table-responsive">
                <table class="table align-middle order-items">
                    <thead><tr><th>Sản phẩm</th><th class="text-end">Đơn giá</th><th class="text-end">Số lượng</th></tr></thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            <tr>
                                <td><strong>{{ $item->name }}</strong><small class="cell-subtitle">{{ $item->sku }}</small></td>
                                <td class="text-end">{{ number_format($item->unit_price, 0, ',', '.') }} ₫</td>
                                <td class="text-end">{{ $item->quantity }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="p-3 mb-0">Đơn mẫu này không có chi tiết từng sản phẩm.</p>
        @endif
        <div class="cart-total p-3"><span>Tổng tiền</span><strong>{{ number_format($order->total, 0, ',', '.') }} ₫</strong></div>
    </div>
</section>
@endsection
