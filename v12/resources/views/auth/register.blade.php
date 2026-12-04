@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">Регистрация в системе «Конференции.РФ»</div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Логин (латиница и цифры, мин. 6 символов)</label>
                        <input type="text" name="login" value="{{ old('login') }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Пароль (мин. 8 символов)</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">ФИО</label>
                        <input type="text" name="fio" value="{{ old('fio') }}" class="form-control" placeholder="Иванов Иван Иванович" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Контактный номер телефона</label>
                        <input type="tel" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="+7 (999) 123-45-67" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">E-mail</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Зарегистрироваться</button>
                </form>
                <div class="mt-3 text-center">
                    Уже зарегистрированы? <a href="{{ route('login') }}">Войти</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection