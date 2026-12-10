<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'rol',
        'distrito',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return in_array($this->rol, ['admin', 'superadmin']);
    }

    public function isDelegado(): bool
    {
        return $this->rol === 'delegado';
    }

    public function canViewDistrito(?string $distrito): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        if (!$this->isDelegado()) {
            return false;
        }

        if (blank($this->distrito) || blank($distrito)) {
            return false;
        }

        $userDistrito = Str::of($this->distrito)->lower()->ascii()->trim()->value();
        $declaDistrito = Str::of($distrito)->lower()->ascii()->trim()->value();

        return $userDistrito === $declaDistrito;
    }
}