<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Ejecuta los seeders de la aplicación.
     */
    public function run(): void
    {
        $this->call([
            SemestreSeeder::class,
            EscuelaSeeder::class,
            RolesSeeder::class,
            EquiposSeeder::class,
            EstudiantesSeeder::class,
            EjerciciosSeeder::class,
        ]);

        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'admin',
                'password' => Hash::make('admin'),
                'role_id' => 1,
                'is_active' => 1,
            ]
        );
    }
}