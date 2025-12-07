@extends('templates.header')

@section('title', $product->product_name)

@section('content')
{{-- <pre>
@php
    print_r(session('cart'));
@endphp
</pre> --}}

<a href="{{ route('index') }}" class="btn btn-secondary mb-3">Назад в каталог</a>

<div class="row">
    <div class="col-md-6">
        <img src="{{ asset($product->image ?? 'media/no-photo.jpg') }}" class="img-fluid rounded" alt="{{ $product->product_name }}">
    </div>
    <div class="col-md-6">
        <h1>{{ $product->product_name }}</h1>
        <p class="text-muted">Категория: {{ $product->category->name }}</p>
        <p class="lead">{{ $product->price }} py6.</p>
        <p>{{ $product->description }}</p>

        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mt-4">
            @csrf
            <button type="submit" class="btn btn-primary btn-lg">Добавить в корзину</button>
        </form>
    </div>
</div>
@endsection
