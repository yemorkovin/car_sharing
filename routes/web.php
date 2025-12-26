<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin;




// Главная страница
Route::get('/', [HomeController::class, 'index'])->name('home');

// Публичные маршруты
Route::get('/cars', [CarController::class, 'index'])->name('cars.index');
Route::get('/cars/{car}', [CarController::class, 'show'])->name('cars.show');

// Информационные страницы
Route::view('/about', 'about')->name('about');
Route::view('/terms', 'terms')->name('terms');
Route::view('/contacts', 'contacts')->name('contacts');

// Маршруты аутентификации
require __DIR__ . '/auth.php';

// Защищенные маршруты (только для авторизованных пользователей)
Route::middleware(['auth'])->group(function () {
    
    // Профиль пользователя
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Аренды
    Route::get('/rentals', [RentalController::class, 'index'])->name('rentals.index');
    Route::get('/cars/{car}/rent', [RentalController::class, 'create'])->name('rentals.create');
    Route::post('/cars/{car}/rent', [RentalController::class, 'store'])->name('rentals.store');
});

// Админ-панель
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');
    
    // Управление автомобилями
    Route::resource('/cars', Admin\CarController::class);
    
    // Управление арендами
    Route::resource('/rentals', Admin\RentalController::class)->except(['create', 'store']);
    
    // Управление пользователями
    Route::resource('/users', Admin\UserController::class);
});

// Тестовые маршруты (для проверки)
Route::get('/test', function () {
    return 'Тестовая страница работает!';
});

// Запасной маршрут для 404
Route::fallback(function () {
    return view('errors.404');
});