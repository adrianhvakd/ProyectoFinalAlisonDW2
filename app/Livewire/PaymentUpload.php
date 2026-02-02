<?php

namespace App\Livewire;

use App\Models\Payment;
use Livewire\Component;
use Livewire\WithFileUploads;

class PaymentUpload extends Component
{
    use WithFileUploads;

    public Payment $payment;
    public $receipt;

    protected $rules = [
        'receipt' => 'required|image|max:5120',
    ];

    public function mount(Payment $payment)
    {
        $this->payment = $payment;
    }

    /**
     * Subir comprobante de pago
     */
    public function uploadReceipt()
    {
        $this->validate();

        // Guardar el archivo
        $path = $this->receipt->store('payments/' . $this->payment->purchase->user_id, 'local');

        // Actualizar el modelo
        $this->payment->update([
            'receipt_path' => $path,
            'paid_at' => now(),
        ]);

        session()->flash('success', 'Comprobante de pago enviado. Awaiting admin verification.');
        
        $this->reset();
    }

    /**
     * Renderizar componente
     */
    public function render()
    {
        return view('livewire.payment-upload');
    }
}
