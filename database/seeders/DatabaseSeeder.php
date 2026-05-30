<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([
            SemestreSeeder::class,
            EscuelaSeeder::class,
            RolesSeeder::class,
            EquiposSeeder::class,
            EstudiantesSeeder::class,
            EjerciciosSeeder::class,
        ]);
        
        User::firstOrCreate(
            ['email' => 'admin@gmail.com'],   // campo para buscar
            [
                'name' => 'admin',
                'password' => Hash::make('admin'),
                'role_id' => 1,
                'is_active' => 1,
            ]
        );
    }
}
