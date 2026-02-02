<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Document;
use App\Models\Purchase;
use App\Models\Payment;
use App\Models\DocumentAccess;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::where('role', User::ROLE_USER)->get();
        $documents = Document::all();

        if ($users->count() < 2 || $documents->count() < 8) {
            return; // No hay suficientes datos
        }

        // Para cada usuario, crear pagos para diferentes documentos
        $docIndex = 5; // Comenzar desde documento 5
        
        foreach ($users->take(3) as $index => $user) {
            if ($docIndex >= $documents->count()) {
                break;
            }

            // Crear pago verificado para este usuario
            $document = $documents[$docIndex];
            
            $purchase = Purchase::create([
                'user_id' => $user->id,
                'document_id' => $document->id,
                'price' => $document->price,
                'status' => Purchase::STATUS_APPROVED,
                'purchased_at' => now()->subDays($index),
            ]);

            // Crear pago verificado
            $payment = Payment::create([
                'purchase_id' => $purchase->id,
                'amount' => $document->price,
                'status' => Payment::STATUS_VERIFIED,
                'receipt_path' => 'receipts/verified_' . $purchase->id . '.png',
                'verified_at' => now()->subDays($index),
                'verified_by' => 1, // Admin ID
            ]);

            // Crear acceso al documento
            DocumentAccess::create([
                'user_id' => $user->id,
                'document_id' => $document->id,
                'purchase_id' => $purchase->id,
                'is_active' => true,
            ]);

            $docIndex++;
        }
    }
}
