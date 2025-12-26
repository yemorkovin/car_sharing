@extends('layouts.app')

@section('title', 'Мои аренды')

@section('content')
<h1>Мои аренды</h1>

@if($rentals->isEmpty())
<div class="alert alert-info">
    У вас еще нет арендованных автомобилей.
    <a href="{{ route('cars.index') }}" class="alert-link">Посмотреть доступные автомобили</a>
</div>
@else
<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Автомобиль</th>
                <th>Начало аренды</th>
                <th>Конец аренды</th>
                <th>Стоимость</th>
                <th>Статус</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rentals as $rental)
            <tr>
                <td>{{ $rental->car->brand }} {{ $rental->car->model }}</td>
                <td>{{ $rental->start_date->format('d.m.Y H:i') }}</td>
                <td>{{ $rental->end_date->format('d.m.Y H:i') }}</td>
                <td>{{ $rental->total_price }} ₽</td>
                <td>
                    <span class="badge bg-{{ $rental->status === 'active' ? 'primary' : 
                                              ($rental->status === 'completed' ? 'success' : 'secondary') }}">
                        {{ $rental->status === 'active' ? 'Активна' : 
                           ($rental->status === 'completed' ? 'Завершена' : 'Отменена') }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif
@endsection