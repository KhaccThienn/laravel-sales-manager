@extends('layouts.app')

@section('title', 'Sửa sản phẩm')

@section('content')
<section class="page-section narrow-page">
    <div class="page-heading"><div><p class="eyebrow">{{ $product->sku }}</p><h1>Sửa sản phẩm</h1><p>Cập nhật thông tin và tồn kho hiện tại.</p></div></div>
    <form class="form-panel panel" method="POST" action="{{ route('products.update', $product) }}" novalidate>@csrf @method('PUT') @include('products._form')</form>
</section>
@endsection
