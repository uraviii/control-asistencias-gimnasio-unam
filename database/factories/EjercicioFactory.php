<?php

namespace Database\Factories;

use App\Models\Ejercicio;
use Illuminate\Database\Eloquent\Factories\Factory;

class EjercicioFactory extends Factory
{
    protected $model = Ejercicio::class;

    public function definition(): array
    {
        return [
            'nombre' => fake()->randomElement(['Press de Banca', 'Sentadilla', 'Peso Muerto', 'Press Militar']),
            'grupo_muscular' => fake()->randomElement(['Pecho', 'Pierna', 'Espalda', 'Hombros']),
            'video_url' => null,
        ];
    }
}