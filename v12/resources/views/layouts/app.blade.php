<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Учусь.РФ — Портал онлайн-курсов</title>
    <link href="/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            font-size: 16px;
            font-weight: 400;
            background-color: #ced4da !important;
            color: #212529;
        }
        h1 { font-size: 36px; font-weight: 700; }
        h2 { font-size: 24px; font-weight: 500; }
        h3 { font-size: 18px; font-weight: 500; }
        small, .form-text, .invalid-feedback {
            font-size: 12px;
            font-weight: 300;
        }
        .navbar-custom {
            background-color: #007bff;
            border-bottom: 3px solid #0d47a1;
        }
        .navbar-custom .navbar-brand,
        .navbar-custom .navbar-text {
            color: #ffffff;
        }
        .card {
            background-color: #dee2e6;
            border: 1px solid #0d47a1;
        }
        .card-header {
            background-color: #007bff !important;
            color: #ffffff !important;
            font-weight: 500;
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
            color: #ffffff;
        }
        .btn-primary:hover, .btn-primary:focus {
            background-color: #0d47a1;
            border-color: #0d47a1;
            color: #ffffff;
        }
        .btn-accent {
            background-color: #0d47a1;
            border-color: #0d47a1;
            color: #ffffff;
        }
        .btn-accent:hover {
            background-color: #007bff;
            border-color: #007bff;
            color: #ffffff;
        }
        .table {
            background-color: #ffffff;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-custom mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('cabinet') }}">Учусь.РФ</a>
        <div class="d-flex gap-2 align-items-center">
            @auth
                <a href="{{ route('cabinet') }}" class="btn btn-outline-light btn-sm">Личный кабинет</a>
                <a href="{{ route('applications.create') }}" class="btn btn-accent btn-sm">Подать заявку</a>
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