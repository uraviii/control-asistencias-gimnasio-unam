<?php

namespace Database\Factories;

use App\Models\Estudiante;
use App\Models\HorarioActividad;
use App\Models\Reserva;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReservaFactory extends Factory
{
    protected $model = Reserva::class;

    public function definition(): array
    {
        return [
            'estudiante_id' => Estudiante::factory(),
            'horario_actividad_id' => HorarioActividad::factory(),
            'fecha_reserva' => now()->toDateString(),
            'estado' => 'reservado',
        ];
    }

    public function cancelada(): static
    {
        return $this->state(fn () => ['estado' => 'cancelado']);
    }

    public function asistio(): static
    {
        return $this->state(fn () => ['estado' => 'asistio']);
    }
}