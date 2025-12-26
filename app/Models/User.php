<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Проверка ролей
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isManager(): bool
    {
        return $this->role === 'manager' || $this->isAdmin();
    }

    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    /**
     * Получить все аренды пользователя
     */
    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }

    /**
     * Scope для фильтрации по ролям
     */
    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }

    public function scopeManagers($query)
    {
        return $query->whereIn('role', ['admin', 'manager']);
    }

    public function scopeRegularUsers($query)
    {
        return $query->where('role', 'user');
    }
}