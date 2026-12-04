@extends('layouts.app')
@section('content')
<h3 class="mb-3">Панель управления администратора</h3>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-bordered table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>ФИО / Контакты</th>
                    <th>Помещение</th>
                    <th>Дата конференции</th>
                    <th>Оплата</th>
                    <th>Статус заявки</th>
                </tr>
            </thead>
            <tbody>
                @forelse($applications as $app)
                    <tr>
                        <td>{{ $app->id }}</td>
                        <td>
                            <strong>{{ $app->user->fio }}</strong>

                            <small>{{ $app->user->phone }} | {{ $app->user->email }}</small>
                        </td>
                        <td>{{ $app->course_type }}</td>
                        <td>{{ $app->start_date }}</td>
                        <td>{{ $app->payment_method }}</td>
                        <td>
                            <form action="{{ route('admin.updateStatus', $app) }}" method="POST" class="d-flex gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-select form-select-sm">
                                    <option value="Новая" {{ $app->status === 'Новая' ? 'selected' : '' }}>Новая</option>
                                    <option value="Мероприятие назначенно" {{ $app->status === 'Мероприятие назначенно' ? 'selected' : '' }}>Мероприятие назначенно</option>
                                    <option value="Мероприятие завершено" {{ $app->status === 'Мероприятие завершено' ? 'selected' : '' }}>Мероприятие завершено</option>
                                </select>
                                <button class="btn btn-sm btn-primary">Сохранить</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-3 text-muted">Заявок пока нет</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection