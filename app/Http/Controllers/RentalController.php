<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class RentalController extends Controller
{
    /**
     * Показать список аренд пользователя
     */
    public function index()
    {
        try {
            $rentals = Auth::user()->rentals()
                ->with('car')
                ->orderBy('created_at', 'desc')
                ->get();
                
            return view('rentals.index', compact('rentals'));
            
        } catch (\Exception $e) {
            return redirect()->route('home')
                ->with('error', 'Ошибка при загрузке аренд: ' . $e->getMessage());
        }
    }

    /**
     * Показать форму создания аренды
     */
    public function create(Car $car)
    {
        // Проверка доступности автомобиля
        if (!$car->isAvailable()) {
            return redirect()->route('cars.show', $car)
                ->with('error', 'Этот автомобиль недоступен для аренды. Статус: ' . 
                    ($car->status === 'rented' ? 'арендован' : 'на обслуживании'));
        }
        
        return view('rentals.create', compact('car'));
    }

    /**
     * Сохранить новую аренду
     */
    public function store(Request $request, Car $car)
    {
        // Проверка доступности автомобиля
        if (!$car->isAvailable()) {
            return redirect()->route('cars.show', $car)
                ->with('error', 'Этот автомобиль недоступен для аренды');
        }
        
        // Валидация
        $validator = Validator::make($request->all(), [
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
        ], [
            'start_date.after_or_equal' => 'Дата начала должна быть сегодня или позднее',
            'end_date.after' => 'Дата окончания должна быть позже даты начала',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        try {
            // Расчет стоимости
            $start = new \DateTime($request->start_date);
            $end = new \DateTime($request->end_date);
            $interval = $start->diff($end);
            $hours = $interval->h + ($interval->days * 24);
            $totalPrice = $hours * $car->price_per_hour;
            
            // Создание аренды
            $rental = Rental::create([
                'user_id' => Auth::id(),
                'car_id' => $car->id,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'total_price' => $totalPrice,
                'status' => 'active',
            ]);
            
            // Обновление статуса автомобиля
            $car->update(['status' => 'rented']);
            
            return redirect()->route('rentals.index')
                ->with('success', 'Автомобиль успешно арендован! Стоимость: ' . $totalPrice . ' ₽');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Ошибка при создании аренды: ' . $e->getMessage())
                ->withInput();
        }
    }
}