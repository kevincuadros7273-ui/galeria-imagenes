<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Crear usuario administrador
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@galeria.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Crear usuario normal
        User::create([
            'name' => 'Usuario Normal',
            'email' => 'usuario@galeria.com', 
            'password' => Hash::make('user123'),
            'role' => 'user',
        ]);
    }
}