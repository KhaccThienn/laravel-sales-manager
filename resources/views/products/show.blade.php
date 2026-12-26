@extends('layouts.app')

@section('title', $product->name)

@section('content')
<section class="page-section narrow-page" aria-labelledby="product-title">
    <div class="page-heading">
        <div><p class="eyebrow">{{ $product->category }} · {{ $product->sku }}</p><h1 id="product-title">{{ $product->name }}</h1></div>
        <a class="btn btn-outline-primary" href="{{ route('products.index') }}">Về sản phẩm</a>
    </div>
    <article class="panel product-detail">
        <div>
            <h2>{{ number_format($product->price, 0, ',', '.') }} ₫</h2>
            <small>{{ $product->stock }} trong kho · {{ $product->status }}</small>
            <p>{{ $product->description ?: 'Chưa có mô tả.' }}</p>
        </div>
        <div class="flow-actions">
            <form method="POST" action="{{ route('cart.store', $product) }}">
                @csrf
                <button class="btn btn-primary" @disabled(! $product->availableForSale()) type="submit">Thêm vào giỏ</button>
            </form>
            <a class="btn btn-outline-primary" href="{{ route('products.edit', $product) }}">Sửa sản phẩm</a>
        </div>
    </article>
</section>
@endsection
