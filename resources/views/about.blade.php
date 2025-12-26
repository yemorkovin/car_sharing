@extends('layouts.app')

@section('title', 'О нас')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">О нашем каршеринге</h1>
            
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Наша миссия</h5>
                    <p class="card-text">
                        Мы делаем аренду автомобилей простой, удобной и доступной для каждого. 
                        Наша цель - предоставить вам свободу передвижения без лишних хлопот и затрат.
                    </p>
                </div>
            </div>
            
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Наши преимущества</h5>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            Более 50 автомобилей в парке
                        </li>
                        <li class="list-group-item">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            Круглосуточная поддержка
                        </li>
                        <li class="list-group-item">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            Полная страховка
                        </li>
                        <li class="list-group-item">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            Бесплатная парковка в городе
                        </li>
                        <li class="list-group-item">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            Топливо включено в стоимость
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Как это работает</h5>
                    <div class="row text-center">
                        <div class="col-md-4 mb-3">
                            <div class="bg-light p-4 rounded">
                                <h2 class="text-primary">1</h2>
                                <h5>Регистрация</h5>
                                <p>Зарегистрируйтесь на сайте и подтвердите личность</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="bg-light p-4 rounded">
                                <h2 class="text-primary">2</h2>
                                <h5>Бронирование</h5>
                                <p>Выберите автомобиль и время аренды</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="bg-light p-4 rounded">
                                <h2 class="text-primary">3</h2>
                                <h5>Поездка</h5>
                                <p>Заберите автомобиль и наслаждайтесь поездкой</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Статистика</h5>
                    <div class="row text-center">
                        <div class="col-md-3 mb-3">
                            <h3 class="text-primary">50+</h3>
                            <p>Автомобилей</p>
                        </div>
                        <div class="col-md-3 mb-3">
                            <h3 class="text-primary">1000+</h3>
                            <p>Довольных клиентов</p>
                        </div>
                        <div class="col-md-3 mb-3">
                            <h3 class="text-primary">24/7</h3>
                            <p>Поддержка</p>
                        </div>
                        <div class="col-md-3 mb-3">
                            <h3 class="text-primary">99%</h3>
                            <p>Положительных отзывов</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection