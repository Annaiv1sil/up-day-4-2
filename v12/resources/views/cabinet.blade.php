@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Личный кабинет ({{ Auth::user()->fio }})</h3>
    <a href="{{ route('applications.create') }}" class="btn btn-primary">Забронировать помещение</a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-white fw-bold">История ваших заявок</div>
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th>№</th>
                    <th>Вид курса</th>
                    <th>Дата начала</th>
                    <th>Способ оплаты</th>
                    <th>Статус</th>
                </tr>
            </thead>
            <tbody>
                @forelse($applications as $app)
                    <tr>
                        <td>{{ $app->id }}</td>
                        <td>{{ $app->course_type }}</td>
                        <td>{{ $app->start_date }}</td>
                        <td>{{ $app->payment_method }}</td>
                        <td>
                            <span class="badge {{ $app->status === 'Мероприятие завершено' ? 'bg-danger' : 'bg-success' }}">
                                {{ $app->status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-3 text-muted">У вас пока нет заявок</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white fw-bold">Оставить отзыв о полученных услугах</div>
    <div class="card-body">
        <form method="POST" action="{{ route('reviews.store') }}">
            @csrf
            <div class="mb-3">
                <textarea name="content" rows="3" class="form-control" placeholder="Напишите ваши впечатления об обучении..." required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Отправить отзыв</button>
        </form>

        @if($reviews->count())
            <hr>
            <h6>Ваши отзывы:</h6>
            <ul class="list-group">
                @foreach($reviews as $review)
                    <li class="list-group-item">{{ $review->content }} <small class="text-muted">({{ $review->created_at->format('d.m.Y') }})</small></li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
@endsection