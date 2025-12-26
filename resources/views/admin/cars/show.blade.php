@extends('layouts.app')

@section('title', 'Просмотр автомобиля')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Просмотр автомобиля</h1>
        <div class="btn-group">
            <a href="{{ route('admin.cars.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Назад
            </a>
            <a href="{{ route('admin.cars.edit', $car) }}" class="btn btn-primary">
                <i class="bi bi-pencil"></i> Редактировать
            </a>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Основная информация</h5>
                    <table class="table">
                        <tr>
                            <th width="30%">ID:</th>
                            <td>{{ $car->id }}</td>
                        </tr>
                        <tr>
                            <th>Марка:</th>
                            <td>{{ $car->brand }}</td>
                        </tr>
                        <tr>
                            <th>Модель:</th>
                            <td>{{ $car->model }}</td>
                        </tr>
                        <tr>
                            <th>Госномер:</th>
                            <td>{{ $car->license_plate }}</td>
                        </tr>
                        <tr>
                            <th>Цвет:</th>
                            <td>{{ $car->color }}</td>
                        </tr>
                        <tr>
                            <th>Год выпуска:</th>
                            <td>{{ $car->year }}</td>
                        </tr>
                        <tr>
                            <th>Цена за час:</th>
                            <td>{{ $car->price_per_hour }} ₽</td>
                        </tr>
                        <tr>
                            <th>Статус:</th>
                            <td>
                                <span class="badge bg-{{ $car->status == 'available' ? 'success' : ($car->status == 'rented' ? 'warning' : 'danger') }}">
                                    {{ $car->status == 'available' ? 'Доступен' : ($car->status == 'rented' ? 'Арендован' : 'На ремонте') }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Создан:</th>
                            <td>{{ $car->created_at->format('d.m.Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Обновлен:</th>
                            <td>{{ $car->updated_at->format('d.m.Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
            
            @if($car->description)
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Описание</h5>
                    <p>{{ $car->description }}</p>
                </div>
            </div>
            @endif
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">Изображение</h5>
                    @if($car->image)
                        <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->brand }}" class="img-fluid rounded">
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-car-front" style="font-size: 4rem;"></i>
                            <p class="mt-2">Изображение отсутствует</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection