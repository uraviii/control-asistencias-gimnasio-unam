<?php

namespace Database\Factories;

use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * OJO: User::esAdmin()/esEntrenador()/esEstudiante() comparan role_id contra
 * los IDs 1, 2 y 3 hardcodeados. Para pruebas que dependan de esos helpers,
 * usa el RolesSeeder (que fija esos IDs) en vez de este factory.
 */
class RoleFactory extends Factory
{
    protected $model = Role::class;

    public function definition(): array
    {
        return [
            'nombre' => fake()->unique()->word(),
            'descripcion' => fake()->sentence(),
        ];
    }

    public function administrador(): static
    {
        return $this->state(fn () => [
            'nombre' => 'Administrador',
            'descripcion' => 'Acceso total al sistema',
        ]);
    }

    public function entrenador(): static
    {
        return $this->state(fn () => [
            'nombre' => 'Entrenador',
            'descripcion' => 'Puede gestionar rutinas y clases',
        ]);
    }

    public function estudiante(): static
    {
        return $this->state(fn () => [
            'nombre' => 'Estudiante',
            'descripcion' => 'Acceso al portal de estudiante y reservas',
        ]);
    }
}