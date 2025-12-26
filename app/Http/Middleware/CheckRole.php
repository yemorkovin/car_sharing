<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!$request->user()) {
            return redirect()->route('login')
                ->with('error', 'Для доступа необходимо авторизоваться');
        }

        // Проверяем роль пользователя
        switch ($role) {
            case 'admin':
                if (!$request->user()->isAdmin()) {
                    return redirect()->route('home')
                        ->with('error', 'У вас нет прав администратора');
                }
                break;
                
            case 'manager':
                if (!$request->user()->isManager()) {
                    return redirect()->route('home')
                        ->with('error', 'У вас нет прав менеджера');
                }
                break;
                
            case 'user':
                if (!$request->user()->isUser()) {
                    return redirect()->route('home')
                        ->with('error', 'Доступ только для обычных пользователей');
                }
                break;
        }

        return $next($request);
    }
}