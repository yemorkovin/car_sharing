@extends('layouts.app')

@section('title', 'Аренда автомобиля')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4>Аренда: {{ $car->brand }} {{ $car->model }}</h4>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <strong>Цена за час:</strong> {{ $car->price_per_hour }} ₽
                </div>

                <form method="POST" action="{{ route('rentals.store', $car) }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="start_date" class="form-label">Дата и время начала аренды</label>
                        <input type="datetime-local" class="form-control @error('start_date') is-invalid @enderror" 
                               id="start_date" name="start_date" 
                               min="{{ now()->format('Y-m-d\TH:i') }}"
                               value="{{ old('start_date') }}" required>
                        @error('start_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="end_date" class="form-label">Дата и время окончания аренды</label>
                        <input type="datetime-local" class="form-control @error('end_date') is-invalid @enderror" 
                               id="end_date" name="end_date" 
                               min="{{ now()->addHour()->format('Y-m-d\TH:i') }}"
                               value="{{ old('end_date') }}" required>
                        @error('end_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="alert alert-warning" id="price_calculation">
                            Стоимость аренды будет рассчитана после выбора дат
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">Подтвердить аренду</button>
                        <a href="{{ route('cars.show', $car) }}" class="btn btn-secondary">Отмена</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    const priceDiv = document.getElementById('price_calculation');
    const pricePerHour = {{ $car->price_per_hour }};

    function calculatePrice() {
        const startDate = new Date(startDateInput.value);
        const endDate = new Date(endDateInput.value);

        if (startDate && endDate && endDate > startDate) {
            const hours = Math.ceil((endDate - startDate) / (1000 * 60 * 60));
            const totalPrice = hours * pricePerHour;
            priceDiv.innerHTML = `
                <strong>Расчет стоимости:</strong><br>
                Продолжительность: ${hours} час(ов)<br>
                Стоимость за час: ${pricePerHour} ₽<br>
                <strong>Итого: ${totalPrice} ₽</strong>
            `;
            priceDiv.className = 'alert alert-success';
        } else {
            priceDiv.innerHTML = 'Стоимость аренды будет рассчитана после выбора дат';
            priceDiv.className = 'alert alert-warning';
        }
    }

    startDateInput.addEventListener('change', calculatePrice);
    endDateInput.addEventListener('change', calculatePrice);
});
</script>
@endsection