@extends('layouts.app')

@section('title', 'Доступные автомобили')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h1>Доступные автомобили</h1>
        <p class="lead">Выберите автомобиль для аренды</p>
    </div>
</div>

<div class="row">
    @foreach($cars as $car)
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title">{{ $car->brand }} {{ $car->model }}</h5>
                <h6 class="card-subtitle mb-2 text-muted">{{ $car->year }} год, {{ $car->color }}</h6>
                <p class="card-text">
                    <strong>Цена:</strong> {{ $car->price_per_hour }} ₽/час<br>
                    <strong>Номер:</strong> {{ $car->license_plate }}<br>
                    {{ Str::limit($car->description, 100) }}
                </p>
                <div class="mt-3">
                    <span class="badge bg-{{ $car->isAvailable() ? 'success' : 'danger' }}">
                        {{ $car->status === 'available' ? 'Доступен' : 
                          ($car->status === 'rented' ? 'Арендован' : 'На обслуживании') }}
                    </span>
                </div>
            </div>
            <div class="card-footer">
                <a href="{{ route('cars.show', $car) }}" class="btn btn-outline-primary btn-sm">Подробнее</a>
                @if($car->isAvailable() && auth()->check())
                <a href="{{ route('rentals.create', $car) }}" class="btn btn-primary btn-sm">Арендовать</a>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="row mt-4">
    <div class="col">
        {{ $cars->links() }}
    </div>
</div>
@endsection