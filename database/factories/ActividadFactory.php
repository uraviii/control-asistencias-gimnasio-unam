<?php

namespace Database\Factories;

use App\Models\Actividad;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ActividadFactory extends Factory
{
    protected $model = Actividad::class;

    public function definition(): array
    {
        return [
            'nombre' => fake()->randomElement(['Zumba', 'Spinning', 'Yoga', 'Crossfit']),
            'descripcion' => fake()->sentence(),
            'entrenador_id' => User::factory(),
            'cupo_maximo' => 20,
            'lugar' => 'Sala '.fake()->numberBetween(1, 3),
            'is_active' => true,
        ];
    }

    public function inactiva(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }

    public function conCupo(int $cupo): static
    {
        return $this->state(fn () => ['cupo_maximo' => $cupo]);
    }
}