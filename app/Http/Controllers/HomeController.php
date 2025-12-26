<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        
        $featuredCars = Car::where('status', 'available')
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();
            
        return view('home', compact('featuredCars'));
    }
}