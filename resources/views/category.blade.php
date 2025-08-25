@extends('layouts.app')

@section('title', $category->name)
@section('description', 'Описание страницы из базы можно тянуть при желании')
@section('keywords', 'из базы можно тянуть при желании')

@section('content')
    <div>
        <h1>{{ $category->name }}</h1>
        <div class="d-flex align-items-center justify-content-between flex-wrap">
            @foreach($products as $product)
                <div class="product-item flex flex-column justify-content-center align-items-center mb-4">
                    <a href="/catalog/{{ $category->slug }}/{{ $product->slug }}" class="d-block mb-2 product-image"><img class="img-fluid" src="{{ $product->image }}" alt="photo"></a>
                    <a href="/catalog/{{ $category->slug }}/{{ $product->slug }}" class="d-block text-center product-title mb-2">{{ $product->name }}</a>
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="font-weight-bold">{{ $product->price }} р.</div>
                        <span class="btn btn-sm btn-success" data-toggle="modal" data-target="#successModal">В корзину</span>
                    </div>
                </div>
            @endforeach
        </div>

        {{ $products->appends(Request::except('page'))->links() }}
    </div>

@endsection
