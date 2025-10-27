<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        Role::create([
            'id' => 1, 
            'nombre' => 'Administrador', 
            'descripcion' => 'Acceso total al sistema'
        ]);

        Role::create([
            'id' => 2, 
            'nombre' => 'Entrenador', 
            'descripcion' => 'Puede gestionar rutinas y clases'
        ]);

        Role::create([
            'id' => 3, 
            'nombre' => 'Estudiante', 
            'descripcion' => 'Acceso al portal de estudiante y reservas'
        ]);
    }
}
