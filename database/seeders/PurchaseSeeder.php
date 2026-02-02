<?php

namespace Database\Seeders;

use App\Models\Purchase;
use App\Models\User;
use App\Models\Document;
use Illuminate\Database\Seeder;

class PurchaseSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::where('role', User::ROLE_USER)->get();
        $documents = Document::all();

        // Si hay usuarios y documentos, crear algunas compras de prueba
        if ($users->count() >= 2 && $documents->count() >= 5) {
            // Compra 1: Usuario 1 - Documento 1 - Pendiente
            Purchase::create([
                'user_id' => $users[0]->id,
                'document_id' => $documents[0]->id,
                'price' => $documents[0]->price,
                'status' => Purchase::STATUS_PENDING,
                'purchased_at' => now(),
            ]);

            // Compra 2: Usuario 1 - Documento 2 - Aprobada
            Purchase::create([
                'user_id' => $users[0]->id,
                'document_id' => $documents[1]->id,
                'price' => $documents[1]->price,
                'status' => Purchase::STATUS_APPROVED,
                'purchased_at' => now()->subDays(2),
            ]);

            // Compra 3: Usuario 2 - Documento 3 - Pendiente
            Purchase::create([
                'user_id' => $users[1]->id,
                'document_id' => $documents[2]->id,
                'price' => $documents[2]->price,
                'status' => Purchase::STATUS_PENDING,
                'purchased_at' => now()->subDay(),
            ]);

            // Compra 4: Usuario 2 - Documento 4 - Aprobada
            Purchase::create([
                'user_id' => $users[1]->id,
                'document_id' => $documents[3]->id,
                'price' => $documents[3]->price,
                'status' => Purchase::STATUS_APPROVED,
                'purchased_at' => now()->subDays(3),
            ]);

            // Compra 5: Usuario 3 - Documento 5 - Rechazada
            if ($users->count() >= 3) {
                Purchase::create([
                    'user_id' => $users[2]->id,
                    'document_id' => $documents[4]->id,
                    'price' => $documents[4]->price,
                    'status' => Purchase::STATUS_REJECTED,
                    'purchased_at' => now()->subDays(5),
                ]);
            }
        }
    }
}
