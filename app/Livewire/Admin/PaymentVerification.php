<?php

namespace App\Livewire\Admin;

use App\Models\AuditLog;
use App\Models\Payment;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class PaymentVerification extends Component
{
    use WithPagination, WithFileUploads;

    public $search = '';
    public $status = 'pending';

    /**
     * Verificar pago
     */
    public function verifyPayment(Payment $payment)
    {
        $payment->verify(auth()->user());

        // Crear entrada en auditoría
        AuditLog::record(
            AuditLog::ACTION_PAYMENT_VERIFY,
            'Payment',
            $payment->id,
            ['status' => 'verified'],
            null,
            auth()->id()
        );

        session()->flash('success', 'Payment verified successfully.');
    }

    /**
     * Rechazar pago
     */
    public function rejectPayment(Payment $payment)
    {
        $payment->reject(auth()->user());

        AuditLog::record(
            AuditLog::ACTION_PAYMENT_VERIFY,
            'Payment',
            $payment->id,
            ['status' => 'rejected'],
            null,
            auth()->id()
        );

        session()->flash('warning', 'Payment rejected.');
    }

    /**
     * Renderizar componente
     */
    public function render()
    {
        $payments = Payment::query()
            ->when($this->status !== 'all', function ($query) {
                return $query->where('status', $this->status);
            })
            ->when($this->search, function ($query) {
                return $query->whereHas('purchase', function ($q) {
                    $q->whereHas('user', function ($u) {
                        $u->where('name', 'like', "%{$this->search}%")
                          ->orWhere('email', 'like', "%{$this->search}%");
                    });
                });
            })
            ->with(['purchase.user', 'purchase.document'])
            ->orderBy('created_at', 'desc')
            ->paginate();

        return view('livewire.admin.payment-verification', [
            'payments' => $payments,
        ]);
    }
}
