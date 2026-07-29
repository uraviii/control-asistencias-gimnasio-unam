<?php

namespace Database\Factories;

use App\Models\Rutina;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class RutinaFactory extends Factory
{
    protected $model = Rutina::class;

    public function definition(): array
    {
        return [
            'nombre' => 'Rutina de '.fake()->word(),
            'descripcion' => fake()->sentence(),
            'creado_por' => User::factory(),
            'is_public' => false,
        ];
    }

    public function publica(): static
    {
        return $this->state(fn () => ['is_public' => true]);
    }
}