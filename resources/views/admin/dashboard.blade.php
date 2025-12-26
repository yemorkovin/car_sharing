@extends('layouts.app')

@section('title', 'Админ-панель')

@section('content')
<div class="container-fluid py-4">
    <h1 class="mb-4">Админ-панель</h1>
    
    <!-- Статистика -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Пользователи</h5>
                    <h2 class="card-text">{{ $stats['users'] }}</h2>
                    <a href="{{ route('admin.users.index') }}" class="text-white">Управление →</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Автомобили</h5>
                    <h2 class="card-text">{{ $stats['cars'] }}</h2>
                    <a href="{{ route('admin.cars.index') }}" class="text-white">Управление →</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">Доступно</h5>
                    <h2 class="card-text">{{ $stats['available_cars'] }}</h2>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title">Аренд</h5>
                    <h2 class="card-text">{{ $stats['total_rentals'] }}</h2>
                    <a href="{{ route('admin.rentals.index') }}" class="text-white">Управление →</a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Последние аренды -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Последние аренды</h5>
                </div>
                <div class="card-body">
                    @if($recentRentals->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Пользователь</th>
                                        <th>Автомобиль</th>
                                        <th>Статус</th>
                                        <th>Действия</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentRentals as $rental)
                                    <tr>
                                        <td>{{ $rental->user->name }}</td>
                                        <td>{{ $rental->car->brand }} {{ $rental->car->model }}</td>
                                        <td>
                                            <span class="badge bg-{{ $rental->status == 'active' ? 'success' : ($rental->status == 'completed' ? 'secondary' : 'danger') }}">
                                                {{ $rental->status == 'active' ? 'Активна' : ($rental->status == 'completed' ? 'Завершена' : 'Отменена') }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.rentals.edit', $rental) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted">Нет аренд</p>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Последние автомобили -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Последние автомобили</h5>
                </div>
                <div class="card-body">
                    @if($recentCars->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Марка</th>
                                        <th>Модель</th>
                                        <th>Цена/час</th>
                                        <th>Статус</th>
                                        <th>Действия</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentCars as $car)
                                    <tr>
                                        <td>{{ $car->brand }}</td>
                                        <td>{{ $car->model }}</td>
                                        <td>{{ $car->price_per_hour }} ₽</td>
                                        <td>
                                            <span class="badge bg-{{ $car->status == 'available' ? 'success' : ($car->status == 'rented' ? 'warning' : 'danger') }}">
                                                {{ $car->status == 'available' ? 'Доступен' : ($car->status == 'rented' ? 'Арендован' : 'На ремонте') }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.cars.edit', $car) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted">Нет автомобилей</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection