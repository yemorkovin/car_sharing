@extends('layouts.app')

@section('title', 'Главная')

@section('content')
<div class="jumbotron bg-light p-5 rounded-lg m-3">
    <h1 class="display-4">Добро пожаловать в Каршеринг!</h1>
    <p class="lead">Арендуйте автомобили быстро, просто и выгодно. Более 50 автомобилей по всему городу.</p>
    <hr class="my-4">
    <p>Зарегистрируйтесь и получите доступ к нашему автопарку.</p>
    <div class="mt-4">
        @auth
            <a class="btn btn-primary btn-lg" href="{{ route('cars.index') }}" role="button">Смотреть автомобили</a>
        @else
            <a class="btn btn-primary btn-lg" href="{{ route('register') }}" role="button">Зарегистрироваться</a>
            <a class="btn btn-outline-primary btn-lg" href="{{ route('login') }}" role="button">Войти</a>
        @endauth
    </div>
</div>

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
@endsection