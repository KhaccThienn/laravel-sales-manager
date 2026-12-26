@extends('layouts.app')

@section('title', 'Thêm sản phẩm')

@section('content')
<section class="page-section narrow-page">
    <div class="page-heading"><div><p class="eyebrow">Sản phẩm mới</p><h1>Thêm sản phẩm</h1><p>Thông tin sẽ được lưu trực tiếp vào SQLite.</p></div></div>
    <form class="form-panel panel" method="POST" action="{{ route('products.store') }}" novalidate>@csrf @include('products._form')</form>
</section>
@endsection
