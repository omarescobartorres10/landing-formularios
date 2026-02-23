<?php

namespace App\Policies;

use App\Models\Declaracion;
use App\Models\User;

class DeclaracionPolicy
{
    /**
     * Ver el detalle de una declaración en el panel admin.
     * Solo admins o delegados del mismo distrito.
     */
    public function view(User $user, Declaracion $declaracion): bool
    {
        return $user->isAdmin()
            || $user->canViewDistrito($declaracion->distrito_fiscal);
    }

    /**
     * Cambiar el estado de una declaración.
     * Solo admins o delegados del mismo distrito.
     */
    public function updateStatus(User $user, Declaracion $declaracion): bool
    {
        return $user->isAdmin()
            || $user->canViewDistrito($declaracion->distrito_fiscal);
    }

    /**
     * Descargar documentos adjuntos de una declaración.
     * Solo admins o delegados del mismo distrito.
     */
    public function download(User $user, Declaracion $declaracion): bool
    {
        return $user->isAdmin()
            || $user->canViewDistrito($declaracion->distrito_fiscal);
    }

    /**
     * Ver correcciones e historial de una declaración.
     */
    public function viewHistory(User $user, Declaracion $declaracion): bool
    {
        return $user->isAdmin()
            || $user->canViewDistrito($declaracion->distrito_fiscal);
    }
}
