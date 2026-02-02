<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Determinar si el admin puede ver el historial del usuario
     */
    public function viewHistory(User $admin, User $user): bool
    {
        return $admin->isAdmin();
    }

    /**
     * Determinar si el admin puede desactivar el usuario
     */
    public function deactivate(User $admin, User $user): bool
    {
        return $admin->isAdmin() && $user->id !== $admin->id;
    }

    /**
     * Determinar si el admin puede reactivar el usuario
     */
    public function reactivate(User $admin, User $user): bool
    {
        return $admin->isAdmin() && $user->id !== $admin->id;
    }

    /**
     * Solo admin puede acceder al panel
     */
    public function accessAdmin(User $user): bool
    {
        return $user->isAdmin();
    }
}
