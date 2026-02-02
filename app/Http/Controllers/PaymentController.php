<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentAccess;
use App\Models\Payment;
use App\Models\Purchase;
use App\Models\AuditLog;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PaymentController extends Controller
{
    /**
     * Mostrar formulario de pago para un documento
     */
    public function showPaymentForm(Document $document): View | RedirectResponse
    {
        // Verificar si ya compró
        $purchase = Purchase::where('user_id', auth()->id())
            ->where('document_id', $document->id)
            ->first();

        if (!$purchase) {
            return redirect()->route('documents.purchase', $document);
        }

        // Obtener o crear pago
        $payment = $purchase->payment ?? Payment::create([
            'purchase_id' => $purchase->id,
            'amount' => $purchase->price,
            'status' => Payment::STATUS_PENDING,
        ]);

        return view('payments.show', compact('payment', 'document'));
    }

    /**
     * Historial de pagos del usuario
     */
    public function history(): View
    {
        $purchases = auth()->user()
            ->purchases()
            ->with(['document', 'payment'])
            ->orderBy('created_at', 'desc')
            ->paginate();

        return view('payments.history', compact('purchases'));
    }
}
