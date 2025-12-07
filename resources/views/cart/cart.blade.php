@extends('templates.header')

@section('title', 'Корзина')

@section('content')
    <h1>Корзина</h1>

    @if(empty($cart))
        <div class="alert alert-info">
            <p>Ваша корзина пуста</p>
            <a href="{{ route('index') }}" class="btn btn-primary">Перейти к покупкам</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Товар</th>
                        <th>Цена</th>
                        <th>Количество</th>
                        <th>Сумма</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td>{{ $product->product_name }}</td>
                            <td>{{ $product->price }} руб.</td>
                            <td>
                                <form action="{{ route('cart.update', $product->id) }}" method="POST" class="d-flex align-items-center">
                                    @csrf
                                    <input type="number" name="quantity" value="{{ $cart[$product->id] }}"
                                        min="1" class="form-control me-2" style="width: 80px;">
                                    <button type="submit" class="btn btn-sm btn-outline-primary">Обновить</button>
                                </form>
                            </td>
                            <td>{{ $product->price * $cart[$product->id] }} руб.</td>
                            <td>
                                <form action="{{ route('cart.delete', $product->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-end"><strong>Итого:</strong></td>
                        <td colspan="2"><strong>{{ $total }} руб.</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    @endif
@endsection
