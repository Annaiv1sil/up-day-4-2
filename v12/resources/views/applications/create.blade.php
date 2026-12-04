@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header fw-bold">Бронирование помещения для конференции</div>
            <div class="card-body">
                <form method="POST" action="{{ route('applications.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Выберите помещение</label>
                        <select name="course_type" class="form-select" required>
                            <option value="Аудитория">Аудитория</option>
                            <option value="Коворкинг">Коворкинг</option>
                            <option value="Кинозал">Кинозал</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Удобная дата начала конференции</label>
                        <input type="date" name="start_date" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Способ оплаты</label>
                        <select name="payment_method" class="form-select" required>
                            <option value="Банковской картой">Банковской картой</option>
                            <option value="Наличными">Наличными</option>
                            <option value="По безналичному расчету">По безналичному расчету</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-accent w-100">Отправить заявку</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection