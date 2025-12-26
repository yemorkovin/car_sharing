<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CarFactory extends Factory
{
    public function definition(): array
    {
        // Установите локаль для Faker
        $this->faker = \Faker\Factory::create('ru_RU');
        
        $brands = ['Toyota', 'Hyundai', 'Kia', 'Lada', 'Skoda', 'Renault', 'Ford'];
        $models = ['Camry', 'Solaris', 'Rio', 'Vesta', 'Octavia', 'Logan', 'Focus'];
        $colors = ['Белый', 'Черный', 'Серый', 'Синий', 'Красный', 'Зеленый'];
        $statuses = ['available', 'rented', 'maintenance'];

        // Генерируем русский номер без проблемных символов
        $letters = ['А', 'В', 'Е', 'К', 'М', 'Н', 'О', 'Р', 'С', 'Т', 'У', 'Х'];
        $letter1 = $this->faker->randomElement($letters);
        $letter2 = $this->faker->randomElement($letters);
        $letter3 = $this->faker->randomElement($letters);
        
        $licensePlate = $letter1 . 
                       $this->faker->numberBetween(100, 999) . 
                       $letter2 . $letter3 . 
                       $this->faker->numberBetween(10, 99);

        return [
            'brand' => $this->faker->randomElement($brands),
            'model' => $this->faker->randomElement($models),
            'license_plate' => $licensePlate,
            'color' => $this->faker->randomElement($colors),
            'year' => $this->faker->numberBetween(2018, 2024),
            'price_per_hour' => $this->faker->numberBetween(300, 1000),
            'status' => $this->faker->randomElement($statuses),
            'description' => $this->faker->sentence(10, true), // true для корректной кодировки
            'image' => null,
        ];
    }
}