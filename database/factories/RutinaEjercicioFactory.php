<?php

namespace Database\Factories;

use App\Models\Ejercicio;
use App\Models\Rutina;
use App\Models\RutinaEjercicio;
use Illuminate\Database\Eloquent\Factories\Factory;

class RutinaEjercicioFactory extends Factory
{
    protected $model = RutinaEjercicio::class;

    public function definition(): array
    {
        return [
            'rutina_id' => Rutina::factory(),
            'ejercicio_id' => Ejercicio::factory(),
            'dia_semana' => 1,
            'series' => '4',
            'repeticiones' => '10-12',
            'descanso' => '90 seg',
        ];
    }
}