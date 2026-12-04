@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">Формирование заявки на обучение</div>
            <div class="card-body">
                <form method="POST" action="{{ route('applications.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Выберите вид курса</label>
                        <select name="course_type" class="form-select" required>
                            <option value="Курсы повышения квалификации">Курсы повышения квалификации</option>
                            <option value="Курсы переподготовки">Курсы переподготовки</option>
                            <option value="Курсы по охране труда">Курсы по охране труда</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Удобная дата начала обучения</label>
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

                    <button type="submit" class="btn btn-primary w-100">Отправить заявку</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection