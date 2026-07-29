<?php

namespace Database\Factories;

use App\Models\Escuela;
use App\Models\Estudiante;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EstudianteFactory extends Factory
{
    protected $model = Estudiante::class;

    public function definition(): array
    {
        return [
            'codigo_estudiante' => fake()->unique()->numberBetween(20200000, 20299999),
            'dni' => fake()->unique()->numberBetween(10000000, 99999999),
            'nombre' => fake()->firstName(),
            'apellido' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'escuela_id' => Escuela::factory(),
            'ciclo' => fake()->numberBetween(1, 10),
            // Por defecto sin cuenta de acceso: el estudiante existe en el
            // padrón antes de activar su usuario (ver ActivarCuenta).
            'user_id' => null,
        ];
    }

    /**
     * Estudiante con cuenta de login ya activada.
     */
    public function conCuenta(): static
    {
        return $this->state(fn () => [
            'user_id' => User::factory(),
        ]);
    }
}