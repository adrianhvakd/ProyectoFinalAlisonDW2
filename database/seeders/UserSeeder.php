<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Crear admin
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@documents.local',
            'password' => Hash::make('password123'),
            'phone' => '+34 666 666 666',
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        // Crear usuarios de prueba
        User::factory(5)->create([
            'role' => User::ROLE_USER,
            'is_active' => true,
        ]);
    }
}
