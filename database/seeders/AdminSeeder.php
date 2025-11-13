<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Crear usuario administrador
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@clinica.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Crear usuario doctor de prueba
        User::create([
            'name' => 'Dr. Juan Pérez',
            'email' => 'doctor@clinica.com',
            'password' => Hash::make('doctor123'),
            'role' => 'doctor',
        ]);

        // Crear usuario enfermera de prueba
        User::create([
            'name' => 'Enfermera María López',
            'email' => 'enfermera@clinica.com',
            'password' => Hash::make('enfermera123'),
            'role' => 'enfermera',
        ]);

        // Crear usuario paciente de prueba
        User::create([
            'name' => 'Carlos Gómez',
            'email' => 'paciente@clinica.com',
            'password' => Hash::make('paciente123'),
            'role' => 'paciente',
        ]);
    }
}
