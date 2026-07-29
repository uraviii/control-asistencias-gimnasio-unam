<?php

namespace Database\Factories;

use App\Models\AsignacionRutina;
use App\Models\Estudiante;
use App\Models\Rutina;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AsignacionRutinaFactory extends Factory
{
    protected $model = AsignacionRutina::class;

    public function definition(): array
    {
        return [
            'estudiante_id' => Estudiante::factory(),
            'rutina_id' => Rutina::factory(),
            'asignado_por' => User::factory(),
            'fecha_inicio' => now()->toDateString(),
            'fecha_fin' => null,
            'activa' => true,
        ];
    }

    public function inactiva(): static
    {
        return $this->state(fn () => ['activa' => false]);
    }
}