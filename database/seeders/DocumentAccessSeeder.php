<?php

namespace Database\Seeders;

use App\Models\DocumentAccess;
use App\Models\User;
use App\Models\Document;
use Illuminate\Database\Seeder;

class DocumentAccessSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'juan@example.com')->first();
        $document = Document::first();

        if ($user && $document) {
            // Acceso activo al primer documento
            DocumentAccess::create([
                'user_id' => $user->id,
                'document_id' => $document->id,
                'granted_at' => now(),
                'is_active' => true,
            ]);
        }
    }
}
