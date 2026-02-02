<?php

namespace App\Livewire\Admin;

use App\Models\Purchase;
use Livewire\Component;
use Livewire\WithPagination;

class PurchaseManagement extends Component
{
    use WithPagination;

    public $search = '';
    public $status_filter = '';

    /**
     * Obtener estados disponibles
     */
    public function getStatuses()
    {
        return [
            Purchase::STATUS_PENDING => 'Pendiente',
            Purchase::STATUS_APPROVED => 'Aprobada',
            Purchase::STATUS_REJECTED => 'Rechazada',
        ];
    }

    /**
     * Aprobar compra
     */
    public function approvePurchase(Purchase $purchase)
    {
        $purchase->update(['status' => Purchase::STATUS_APPROVED]);
        session()->flash('success', 'Compra aprobada.');
    }

    /**
     * Rechazar compra
     */
    public function rejectPurchase(Purchase $purchase)
    {
        $purchase->update(['status' => Purchase::STATUS_REJECTED]);
        session()->flash('warning', 'Compra rechazada.');
    }

    /**
     * Renderizar componente
     */
    public function render()
    {
        $purchases = Purchase::with(['user', 'document'])
            ->when($this->search, function ($query) {
                return $query->whereHas('user', function ($q) {
                    $q->where('name', 'like', "%{$this->search}%")
                      ->orWhere('email', 'like', "%{$this->search}%");
                })->orWhereHas('document', function ($q) {
                    $q->where('title', 'like', "%{$this->search}%");
                });
            })
            ->when($this->status_filter, function ($query) {
                return $query->where('status', $this->status_filter);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('livewire.admin.purchase-management', [
            'purchases' => $purchases,
            'statuses' => $this->getStatuses(),
        ]);
    }
}
