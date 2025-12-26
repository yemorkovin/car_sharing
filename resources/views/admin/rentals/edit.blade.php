@extends('layouts.app')

@section('title', 'Редактировать аренду')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Редактировать аренду</h1>
        <a href="{{ route('admin.rentals.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Назад
        </a>
    </div>
    
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.rentals.update', $rental) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Пользователь</label>
                        <input type="text" class="form-control" value="{{ $rental->user->name }}" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Автомобиль</label>
                        <input type="text" class="form-control" value="{{ $rental->car->brand }} {{ $rental->car->model }}" readonly>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Начало аренды</label>
                        <input type="text" class="form-control" value="{{ $rental->start_date->format('d.m.Y H:i') }}" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Конец аренды</label>
                        <input type="text" class="form-control" value="{{ $rental->end_date->format('d.m.Y H:i') }}" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Стоимость</label>
                        <input type="text" class="form-control" value="{{ $rental->total_price }} ₽" readonly>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="status" class="form-label">Статус аренды *</label>
                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                        <option value="active" {{ old('status', $rental->status) == 'active' ? 'selected' : '' }}>Активна</option>
                        <option value="completed" {{ old('status', $rental->status) == 'completed' ? 'selected' : '' }}>Завершена</option>
                        <option value="cancelled" {{ old('status', $rental->status) == 'cancelled' ? 'selected' : '' }}>Отменена</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">При завершении или отмене аренды автомобиль станет доступным</div>
                </div>
                
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Сохранить изменения
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection