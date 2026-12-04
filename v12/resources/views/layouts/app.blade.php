<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Конференции.РФ — Бронирование помещений</title>
    <link href="/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            font-size: 16px;
            font-weight: 400;
            background-color: #CED4DA !important;
            color: #343A40;
        }
        h1 { font-size: 36px; font-weight: 700; }
        h2 { font-size: 24px; font-weight: 600; }
        h3 { font-size: 18px; font-weight: 600; }
        small, .form-text, .invalid-feedback {
            font-size: 12px;
            font-weight: 300;
        }
        .navbar-custom {
            background-color: #343A40;
            border-bottom: 3px solid #28A745;
        }
        .navbar-custom .navbar-brand,
        .navbar-custom .navbar-text {
            color: #FFFFFF;
        }
        .card {
            background-color: #FFFFFF;
            border: 1px solid #343A40;
        }
        .card-header {
            background-color: #343A40 !important;
            color: #FFFFFF !important;
            font-weight: 600;
        }
        .btn-primary, .btn-accent {
            background-color: #28A745;
            border-color: #28A745;
            color: #FFFFFF;
        }
        .btn-primary:hover, .btn-accent:hover {
            background-color: #218838;
            border-color: #1e7e34;
            color: #FFFFFF;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-custom mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('cabinet') }}">Конференции.РФ</a>
        <div class="d-flex gap-2 align-items-center">
            @auth
                <a href="{{ route('cabinet') }}" class="btn btn-outline-light btn-sm">Личный кабинет</a>
                <a href="{{ route('applications.create') }}" class="btn btn-accent btn-sm">Забронировать помещение</a>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-light btn-sm">Выйти</button>
                </form>
            @elseif(session('is_admin'))
                <span class="navbar-text me-2">Администратор</span>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-light btn-sm">Выйти</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Вход</a>
                <a href="{{ route('register') }}" class="btn btn-accent btn-sm">Регистрация</a>
            @endauth
        </div>
    </div>
</nav>

<div class="container pb-5">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @yield('content')
</div>

<script src="/js/bootstrap.bundle.min.js"></script>
</body>
</html>