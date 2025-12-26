<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::count(),
            'cars' => Car::count(),
            'available_cars' => Car::where('status', 'available')->count(),
            'rented_cars' => Car::where('status', 'rented')->count(),
            'active_rentals' => Rental::where('status', 'active')->count(),
            'total_rentals' => Rental::count(),
        ];
        
        $recentRentals = Rental::with(['user', 'car'])
            ->latest()
            ->take(5)
            ->get();
            
        $recentCars = Car::latest()
            ->take(5)
            ->get();
            
        return view('admin.dashboard', compact('stats', 'recentRentals', 'recentCars'));
    }
}