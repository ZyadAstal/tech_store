<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>متجر الأجهزة</title>
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>

<body>
    <header>
        <nav class="navbar">
            <a href="{{ route('home') }}" class="brand">متجر الأجهزة</a>
            <div class="nav-links">
                <a href="{{ route('cart.index') }}">السلة ({{ count(session('cart', [])) }})</a>
            </div>
        </nav>
    </header>

    <main class="container">
        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

    <footer>
        <p>© متجرك - جميع الحقوق محفوظة</p>
    </footer>
</body>

</html>
