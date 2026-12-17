<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    /**
     * Usuario de práctica. La contraseña es deliberadamente obvia: cámbiala
     * en cuanto se use fuera de un entorno de pruebas.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'demo@webig.test'],
            [
                'name' => 'Usuario de practica',
                'password' => Hash::make('demo-password'),
                'email_verified_at' => now(),
            ],
        );
    }
}
