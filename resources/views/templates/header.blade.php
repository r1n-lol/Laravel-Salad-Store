<!DOCTYPE html>
<html>

<head>
    <title>@yield('title') - Магазин салатов</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link href="{{ asset('css/main.css') }}" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="{{ route('index') }}">Магазин салатов</a>
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('index') }}">Каталог</a>
                <a class="nav-link" href="{{ route('cart.index') }}">Корзина</a>
                @auth
                    <span class="navbar-text">{{ Auth::user()->name }}!</span>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                @else
                    <a class="nav-link" href="{{ route('login') }}">Войти</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        @yield('content')
    </div>
</body>

</html>
