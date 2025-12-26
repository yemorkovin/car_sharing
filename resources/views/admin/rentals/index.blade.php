@extends('layouts.app')

@section('title', 'Управление арендами')

@section('content')
<div class="container-fluid py-4">
    <h1 class="mb-4">Управление арендами</h1>
    
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Пользователь</th>
                            <th>Автомобиль</th>
                            <th>Начало</th>
                            <th>Конец</th>
                            <th>Стоимость</th>
                            <th>Статус</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rentals as $rental)
                        <tr>
                            <td>{{ $rental->id }}</td>
                            <td>{{ $rental->user->name }}</td>
                            <td>{{ $rental->car->brand }} {{ $rental->car->model }}</td>
                            <td>{{ $rental->start_date->format('d.m.Y H:i') }}</td>
                            <td>{{ $rental->end_date->format('d.m.Y H:i') }}</td>
                            <td>{{ $rental->total_price }} ₽</td>
                            <td>
                                <span class="badge bg-{{ $rental->status == 'active' ? 'success' : ($rental->status == 'completed' ? 'secondary' : 'danger') }}">
                                    {{ $rental->status == 'active' ? 'Активна' : ($rental->status == 'completed' ? 'Завершена' : 'Отменена') }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.rentals.edit', $rental) }}" class="btn btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.rentals.destroy', $rental) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" 
                                                onclick="return confirm('Удалить эту аренду?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">Нет аренд</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{ $rentals->links() }}
        </div>
    </div>
</div>
@endsection