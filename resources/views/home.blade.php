@extends('layouts.app')

@section('title', 'Главная - Каршеринг')

@section('content')
<div class="jumbotron bg-light p-5 rounded-lg m-3">
    <h1 class="display-4">Добро пожаловать в Каршеринг!</h1>
    <p class="lead">Арендуйте автомобили быстро, просто и выгодно. Более 50 автомобилей по всему городу.</p>
    <hr class="my-4">
    <p>Зарегистрируйтесь и получите доступ к нашему автопарку.</p>
    <div class="mt-4">
        @auth
            <a class="btn btn-primary btn-lg" href="{{ route('cars.index') }}" role="button">Смотреть автомобили</a>
            <a class="btn btn-outline-primary btn-lg" href="{{ route('rentals.index') }}" role="button">Мои аренды</a>
        @else
            <a class="btn btn-primary btn-lg" href="{{ route('register') }}" role="button">Зарегистрироваться</a>
            <a class="btn btn-outline-primary btn-lg" href="{{ route('login') }}" role="button">Войти</a>
            <a class="btn btn-success btn-lg" href="{{ route('cars.index') }}" role="button">Посмотреть автомобили</a>
        @endauth
    </div>
</div>

@if($featuredCars->count() > 0)
<div class="row mt-5">
    <div class="col-12">
        <h2 class="mb-4">Рекомендуемые автомобили</h2>
    </div>
    
    @foreach($featuredCars as $car)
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

<div class="text-center mt-4">
    <a href="{{ route('cars.index') }}" class="btn btn-outline-secondary btn-lg">
        Смотреть все автомобили →
    </a>
</div>
@endif

<div class="row mt-5">
    <div class="col-md-4 mb-4">
        <div class="card text-center h-100">
            <div class="card-body">
                <i class="bi bi-car-front fs-1 text-primary mb-3"></i>
                <h5 class="card-title">Большой выбор</h5>
                <p class="card-text">Автомобили различных классов: от эконом до премиум</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card text-center h-100">
            <div class="card-body">
                <i class="bi bi-clock fs-1 text-primary mb-3"></i>
                <h5 class="card-title">Круглосуточно</h5>
                <p class="card-text">Бронируйте и забирайте автомобиль в любое время суток</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card text-center h-100">
            <div class="card-body">
                <i class="bi bi-credit-card fs-1 text-primary mb-3"></i>
                <h5 class="card-title">Выгодные цены</h5>
                <p class="card-text">Минимальные затраты на аренду автомобиля</p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-5">
    <div class="col-md-4 mb-4">
        <div class="card text-center h-100">
            <div class="card-body">
                <i class="bi bi-shield-check fs-1 text-primary mb-3"></i>
                <h5 class="card-title">Страхование</h5>
                <p class="card-text">Все автомобили застрахованы по ОСАГО и КАСКО</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card text-center h-100">
            <div class="card-body">
                <i class="bi bi-fuel-pump fs-1 text-primary mb-3"></i>
                <h5 class="card-title">Топливо включено</h5>
                <p class="card-text">Не беспокойтесь о заправке - топливо уже включено в стоимость</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card text-center h-100">
            <div class="card-body">
                <i class="bi bi-headset fs-1 text-primary mb-3"></i>
                <h5 class="card-title">Поддержка 24/7</h5>
                <p class="card-text">Круглосуточная служба поддержки всегда на связи</p>
            </div>
        </div>
    </div>
</div>
@endsection