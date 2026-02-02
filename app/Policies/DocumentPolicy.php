<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;

class DocumentPolicy
{
    /**
     * Determinar si el usuario puede ver el documento
     */
    public function view(User $user, Document $document): bool
    {
        if (!$user->isActive()) {
            return false;
        }

        return $user->hasAccessToDocument($document);
    }

    /**
     * Determinar si el usuario puede descargar el documento
     */
    public function download(User $user, Document $document): bool
    {
        return $this->view($user, $document);
    }

    /**
     * Solo administradores pueden crear documentos
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Solo administradores pueden actualizar documentos
     */
    public function update(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Solo administradores pueden eliminar documentos
     */
    public function delete(User $user): bool
    {
        return $user->isAdmin();
    }
}
