<?php

namespace App\Livewire\Admin;

use App\Models\AuditLog;
use App\Models\DocumentAccess;
use Livewire\Component;
use Livewire\WithPagination;

class AccessManagement extends Component
{
    use WithPagination;

    public $search = '';
    public $status = 'active';

    /**
     * Revocar acceso a documento
     */
    public function revokeAccess(DocumentAccess $access)
    {
        $access->revoke();

        AuditLog::record(
            AuditLog::ACTION_ACCESS_REVOKE,
            'DocumentAccess',
            $access->id,
            ['revoked' => true],
            null,
            auth()->id()
        );

        session()->flash('warning', 'Document access revoked.');
    }

    /**
     * Renderizar componente
     */
    public function render()
    {
        $accesses = DocumentAccess::query()
            ->when($this->status === 'active', function ($query) {
                return $query->where('is_active', true)
                            ->whereNull('revoked_at');
            })
            ->when($this->status === 'revoked', function ($query) {
                return $query->where('is_active', false)
                            ->orWhereNotNull('revoked_at');
            })
            ->when($this->search, function ($query) {
                return $query->whereHas('user', function ($q) {
                    $q->where('name', 'like', "%{$this->search}%")
                      ->orWhere('email', 'like', "%{$this->search}%");
                });
            })
            ->with(['user', 'document'])
            ->orderBy('granted_at', 'desc')
            ->paginate();

        return view('livewire.admin.access-management', [
            'accesses' => $accesses,
        ]);
    }
}
