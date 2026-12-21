<?php

namespace App\Models;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'password',
        'role',
        'email'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
        ];
    }

    /**
     * Проверяет, что у пользователя одна из переданных ролей.
     * Принимает как enum, так и строки (например, параметры middleware role:admin,author).
     */
    public function hasRole(UserRole|string ...$roles): bool
    {
        if (! $this->role instanceof UserRole) {
            return false;
        }

        foreach ($roles as $role) {
            if ($role instanceof UserRole ? $this->role === $role : $this->role->value === $role) {
                return true;
            }
        }

        return false;
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function isRedactor(): bool
    {
        return $this->role === UserRole::Redactor;
    }

    public function isAuthor(): bool
    {
        return $this->role === UserRole::Author;
    }
}
