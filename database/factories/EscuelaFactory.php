<?php

namespace Database\Factories;

use App\Models\Escuela;
use Illuminate\Database\Eloquent\Factories\Factory;

class EscuelaFactory extends Factory
{
    protected $model = Escuela::class;

    public function definition(): array
    {
        return [
            'escuela' => 'Escuela de '.fake()->unique()->words(2, true),
        ];
    }
}