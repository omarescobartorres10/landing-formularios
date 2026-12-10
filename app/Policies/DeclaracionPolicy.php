<?php

namespace App\Policies;

use App\Models\Declaracion;
use App\Models\User;

class DeclaracionPolicy
{
    public function view(User $user, Declaracion $declaracion): bool
    {
        return $user->isAdmin() || $user->isDelegado();
    }

    public function updateStatus(User $user, Declaracion $declaracion): bool
    {
        return $user->isAdmin() || $user->isDelegado();
    }

    public function download(User $user, Declaracion $declaracion): bool
    {
        return $user->isAdmin() || $user->isDelegado();
    }

    public function viewHistory(User $user, Declaracion $declaracion): bool
    {
        return $user->isAdmin() || $user->isDelegado();
    }
}