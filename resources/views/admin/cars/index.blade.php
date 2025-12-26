@extends('layouts.app')

@section('title', 'Управление автомобилями')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Управление автомобилями</h1>
        <a href="{{ route('admin.cars.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Добавить автомобиль
        </a>
    </div>
    
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Марка</th>
                            <th>Модель</th>
                            <th>Номер</th>
                            <th>Цена/час</th>
                            <th>Статус</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($cars as $car)
                        <tr>
                            <td>{{ $car->id }}</td>
                            <td>{{ $car->brand }}</td>
                            <td>{{ $car->model }}</td>
                            <td>{{ $car->license_plate }}</td>
                            <td>{{ $car->price_per_hour }} ₽</td>
                            <td>
                                <span class="badge bg-{{ $car->status == 'available' ? 'success' : ($car->status == 'rented' ? 'warning' : 'danger') }}">
                                    {{ $car->status == 'available' ? 'Доступен' : ($car->status == 'rented' ? 'Арендован' : 'На ремонте') }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.cars.show', $car) }}" class="btn btn-outline-info">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.cars.edit', $car) }}" class="btn btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.cars.destroy', $car) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" 
                                                onclick="return confirm('Удалить этот автомобиль?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">Нет автомобилей</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{ $cars->links() }}
        </div>
    </div>
</div>
@endsection