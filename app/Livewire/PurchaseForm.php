<?php

namespace App\Livewire;

use App\Models\Document;
use App\Models\Purchase;
use App\Models\Payment;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

class PurchaseForm extends Component
{
    use WithFileUploads;

    public Document $document;
    public Purchase $purchase;
    public $qrUrl;

    public function mount(Document $document)
    {
        $this->document = $document;
        $this->purchase = $this->getPurchase();
        $this->ensureQrExists();
    }

    /**
     * Obtener o crear compra pendiente
     */
    private function getPurchase(): Purchase
    {
        return Purchase::firstOrCreate(
            [
                'user_id' => auth()->id(),
                'document_id' => $this->document->id,
            ],
            [
                'price' => $this->document->price,
                'status' => Purchase::STATUS_PENDING,
            ]
        );
    }

    /**
     * Asegura que exista el QR en storage/public y establece `qrUrl`.
     */
    private function ensureQrExists()
    {
        $filename = $this->getQrFilename();
        $filepath = storage_path('app/public/' . $filename);

        if (!Storage::disk('public')->exists($filename)) {
            try {
                // Crear URL verificable
                $qrLink = route('purchase.verify', ['purchase' => $this->purchase->id]);
                
                // Generar QR usando endroid/qr-code
                $qrCode = new QrCode($qrLink);
                $writer = new PngWriter();
                $result = $writer->write($qrCode);
                
                // Guardar archivo
                Storage::disk('public')->put($filename, $result->getString());
            } catch (\Exception $e) {
                // Fallback silencioso si falla
                \Log::error('Error generando QR: ' . $e->getMessage());
            }
        }

        if (Storage::disk('public')->exists($filename)) {
            $this->qrUrl = asset('storage/' . $filename);
        } else {
            $this->qrUrl = null;
        }
    }

    private function getQrFilename()
    {
        return 'qrcodes/purchase_' . $this->purchase->id . '.png';
    }

    /**
     * Renderizar componente
     */
    public function render()
    {
        return view('livewire.purchase-form', [
            'purchase' => $this->purchase,
        ]);
    }
}

