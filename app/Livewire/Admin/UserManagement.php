<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class UserManagement extends Component
{
    use WithPagination;

    public $search = '';

    /**
     * Desactivar usuario
     */
    public function deactivateUser(User $user)
    {
        $user->deactivate();
        session()->flash('warning', 'User deactivated and all access revoked.');
    }

    /**
     * Reactivar usuario
     */
    public function reactivateUser(User $user)
    {
        $user->reactivate();
        session()->flash('success', 'User reactivated.');
    }

    /**
     * Renderizar componente
     */
    public function render()
    {
        $users = User::query()
            ->where('role', User::ROLE_USER)
            ->when($this->search, function ($query) {
                return $query->where('name', 'like', "%{$this->search}%")
                            ->orWhere('email', 'like', "%{$this->search}%");
            })
            ->orderBy('created_at', 'desc')
            ->paginate();

        return view('livewire.admin.user-management', [
            'users' => $users,
        ]);
    }
}
