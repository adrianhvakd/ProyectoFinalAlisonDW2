<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Purchase;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\PaymentReceived;

class ReceiptController extends Controller
{
    /**
     * Guardar comprobante de pago
     */
    public function store(Request $request, Purchase $purchase)
    {
        // Validar
        $validated = $request->validate([
            'receipt' => 'required|image|mimes:jpeg,png,gif,jpg|max:5120',
        ], [
            'receipt.required' => 'El comprobante es obligatorio.',
            'receipt.image' => 'El archivo debe ser una imagen.',
            'receipt.mimes' => 'Solo se aceptan JPG, PNG, GIF.',
            'receipt.max' => 'El archivo no puede superar 5MB.',
        ]);

        try {
            // Crear directorio si no existe
            $dir = 'receipts/' . auth()->id();
            if (!Storage::disk('local')->exists($dir)) {
                Storage::disk('local')->makeDirectory($dir, 0755, true);
            }

            // Guardar archivo
            $filename = 'receipt_' . $purchase->id . '_' . time() . '.' . $request->file('receipt')->extension();
            $path = $request->file('receipt')->storeAs($dir, $filename, 'local');

            if (!$path) {
                throw new \Exception('No se pudo guardar el archivo.');
            }

            // Crear o actualizar pago
            $payment = Payment::updateOrCreate(
                ['purchase_id' => $purchase->id],
                [
                    'amount' => $purchase->price,
                    'status' => Payment::STATUS_PENDING,
                    'receipt_path' => $path,
                ]
            );

            // Enviar notificación por correo al admin
            try {
                if (env('ADMIN_EMAIL')) {
                    Mail::to(env('ADMIN_EMAIL'))->send(new PaymentReceived($purchase, $payment));
                }
            } catch (\Exception $e) {
                \Log::error('Error sending admin payment notification: ' . $e->getMessage());
            }

            // Registrar auditoría
            AuditLog::record(
                AuditLog::ACTION_PURCHASE,
                'Purchase',
                $purchase->id,
                ['document' => $purchase->document->title, 'receipt' => $path],
                auth()->id()
            );

            return redirect(route('documents.my'))
                ->with('success', '✓ Comprobante enviado exitosamente. Será revisado por nuestro equipo en las próximas 24-48 horas.');

        } catch (\Exception $e) {
            return back()
                ->with('error', 'Error al procesar el comprobante: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Verificar información de compra desde QR
     */
    public function verify(Purchase $purchase)
    {
        // No requiere autenticación - cualquiera puede escanear el QR
        $document = $purchase->document;
        $payment = $purchase->payment;

        return view('purchase.verify', [
            'purchase' => $purchase,
            'document' => $document,
            'payment' => $payment,
        ]);
    }
}
