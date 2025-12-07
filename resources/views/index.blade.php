@extends('templates.header')

@section('title', 'Каталог товаров')

@section('content')
{{-- @php
    $user = Auth::user()->name ?? 'guest';
    echo $user;
@endphp --}}

<h1>Каталог товаров</h1>

<form method="GET" class="row g-3 mb-4">
    <div class="col-auto">
        <label for="category" class="form-label">Категория:</label>
        <select name="category" id="category" class="form-select">
            <option value="">Все</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-auto">
        <label for="sort" class="form-label">Сортировка:</label>
        <select name="sort" id="sort" class="form-select">
            <option value="">По умолчанию</option>
            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>
                По возрастанию цены
            </option>
            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>
                По убыванию цены
            </option>
        </select>
    </div>

    <div class="col-auto">
        <button type="submit" class="btn btn-primary mt-4">Применить</button>
    </div>
</form>

<div class="row">
    @foreach($products as $product)
        <div class="col-md-4 mb-4">
            <div class="card h-100 text-center">
                @if($product->image)
                    <img src="{{ asset($product->image ?? 'media/no-photo.jpg') }}" class="img-fluid mx-auto d-block" width="200" alt="{{ $product->product_name }}">
                @else
                    <img src="{{ asset('storage/no-photo.jpg') }}" class="img-fluid mx-auto d-block" width="200" alt="{{ $product->product_name }}">
                @endif

                {{-- универсальный вариант с null-слиянием --}}
                {{-- <img src="{{ asset('storage/' . ($product->image ?? 'no-photo.jpg')) }}" width="200" alt="{{ $product->product_name }}"> --}}

                <div class="card-body">
                    <h5 class="card-title">{{ $product->product_name }}</h5>
                    <p class="card-text">{{ $product->description }}</p>
                    <p class="card-text"><strong>{{ $product->price }} руб.</strong></p>
                </div>

                <div class="card-footer">
                    <a href="{{ route('products.show', $product->id) }}" class="btn btn-primary">Подробнее</a>

                    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success">В корзину</button>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>

@endsection