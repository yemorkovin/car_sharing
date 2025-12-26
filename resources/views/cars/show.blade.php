@extends('layouts.app')

@section('title', $car->brand . ' ' . $car->model)

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h2>{{ $car->brand }} {{ $car->model }}</h2>
                <div class="row mt-4">
                    <div class="col-md-6">
                        <p><strong>Год выпуска:</strong> {{ $car->year }}</p>
                        <p><strong>Цвет:</strong> {{ $car->color }}</p>
                        <p><strong>Госномер:</strong> {{ $car->license_plate }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Цена за час:</strong> {{ $car->price_per_hour }} ₽</p>
                        <p><strong>Статус:</strong> 
                            <span class="badge bg-{{ $car->isAvailable() ? 'success' : 'danger' }}">
                                {{ $car->status === 'available' ? 'Доступен' : 
                                  ($car->status === 'rented' ? 'Арендован' : 'На обслуживании') }}
                            </span>
                        </p>
                    </div>
                </div>
                <hr>
                <h5>Описание</h5>
                <p>{{ $car->description }}</p>
            </div>
            <div class="card-footer">
                <a href="{{ route('cars.index') }}" class="btn btn-secondary">Назад</a>
                @if($car->isAvailable() && auth()->check())
                <a href="{{ route('rentals.create', $car) }}" class="btn btn-primary">Арендовать</a>
                @endif
                @guest
                <div class="alert alert-info mt-3">
                    Для аренды автомобиля необходимо <a href="{{ route('login') }}">войти</a> или 
                    <a href="{{ route('register') }}">зарегистрироваться</a>
                </div>
                @endguest
            </div>
        </div>
    </div>
</div>
@endsection