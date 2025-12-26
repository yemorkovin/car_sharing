<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Car;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Создаем тестового пользователя
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        // Создаем автомобили
        Car::create([
            'brand' => 'Toyota',
            'model' => 'Camry',
            'license_plate' => 'А123ВС777',
            'color' => 'Белый',
            'year' => 2022,
            'price_per_hour' => 500,
            'status' => 'available',
            'description' => 'Комфортный седан для городских поездок'
        ]);

        Car::create([
            'brand' => 'Hyundai',
            'model' => 'Solaris',
            'license_plate' => 'В456ОР777',
            'color' => 'Серый',
            'year' => 2023,
            'price_per_hour' => 400,
            'status' => 'available',
            'description' => 'Экономичный автомобиль'
        ]);

        Car::create([
            'brand' => 'Kia',
            'model' => 'Rio',
            'license_plate' => 'С789ТУ777',
            'color' => 'Черный',
            'year' => 2021,
            'price_per_hour' => 450,
            'status' => 'rented',
            'description' => 'Надежный хэтчбек'
        ]);

        // Создаем еще несколько автомобилей
        Car::factory(10)->create();
    }
}