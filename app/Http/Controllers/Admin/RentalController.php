<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use Illuminate\Http\Request;

class RentalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rentals = Rental::with(['user', 'car'])
            ->latest()
            ->paginate(10);
            
        return view('admin.rentals.index', compact('rentals'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Обычно аренды создаются пользователями, но можно сделать и админом
        return view('admin.rentals.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Логика создания аренды админом
    }

    /**
     * Display the specified resource.
     */
    public function show(Rental $rental)
    {
        $rental->load(['user', 'car']);
        return view('admin.rentals.show', compact('rental'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Rental $rental)
    {
        return view('admin.rentals.edit', compact('rental'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Rental $rental)
    {
        $validated = $request->validate([
            'status' => 'required|in:active,completed,cancelled',
        ]);

        $rental->update($validated);

        // Если аренда завершена или отменена, освобождаем автомобиль
        if (in_array($validated['status'], ['completed', 'cancelled'])) {
            $rental->car()->update(['status' => 'available']);
        }

        return redirect()->route('admin.rentals.index')
            ->with('success', 'Статус аренды обновлен');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Rental $rental)
    {
        // Освобождаем автомобиль перед удалением
        $rental->car()->update(['status' => 'available']);
        
        $rental->delete();

        return redirect()->route('admin.rentals.index')
            ->with('success', 'Аренда удалена');
    }
}