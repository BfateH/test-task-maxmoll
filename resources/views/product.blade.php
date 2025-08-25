@extends('layouts.app')

@section('title', $product->name)
@section('description', 'Описание страницы из базы можно тянуть при желании')
@section('keywords', 'из базы можно тянуть при желании')

@section('content')
    <h1>{{ $product->name }}</h1>
    <div class="product-item d-flex align-items-center mb-4">
        <div class="mb-2 mr-4 product-image">
            <img class="img-fluid" src="{{ $product->image }}" alt="photo">
        </div>

        <div class="align-self-start">
            <div class="font-weight-bold product-title mb-2">{{ $product->name }} р.</div>
            <div class="font-weight-bold mb-2">{{ $product->price }} р.</div>
            <span class="btn btn-success" data-toggle="modal" data-target="#successModal">В корзину</span>
        </div>
    </div>
    <div>
        {{ $product->description }}
    </div>


    <style>
        .product-item {
            max-width: 100%;
        }

        .product-item div {
            width: 50%;
        }

        @media (max-width: 492px) {
            .product-item {
                flex-direction: column;
            }

            .product-item div {
                width: 100%;
            }
        }
    </style>
@endsection
