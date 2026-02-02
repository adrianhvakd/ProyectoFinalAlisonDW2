<?php

namespace App\Policies;

use App\Models\Payment;
use App\Models\User;

class PaymentPolicy
{
    /**
     * Determinar si el usuario puede ver el pago
     */
    public function view(User $user, Payment $payment): bool
    {
        // El usuario propietario puede ver su pago
        if ($user->id === $payment->purchase->user_id) {
            return true;
        }

        // El admin puede ver todos los pagos
        return $user->isAdmin();
    }

    /**
     * Solo admin puede verificar pagos
     */
    public function verify(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Solo admin puede rechazar pagos
     */
    public function reject(User $user): bool
    {
        return $user->isAdmin();
    }
}
