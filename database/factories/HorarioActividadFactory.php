<?php

namespace Database\Factories;

use App\Models\Actividad;
use App\Models\HorarioActividad;
use Illuminate\Database\Eloquent\Factories\Factory;

class HorarioActividadFactory extends Factory
{
    protected $model = HorarioActividad::class;

    public function definition(): array
    {
        return [
            'actividad_id' => Actividad::factory(),
            'dia_semana' => 1, // 1 = Lunes
            'hora_inicio' => '08:00:00',
            'hora_fin' => '09:00:00',
        ];
    }
}