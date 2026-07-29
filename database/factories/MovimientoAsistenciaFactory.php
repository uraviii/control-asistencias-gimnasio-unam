<?php

namespace Database\Factories;

use App\Models\Estudiante;
use App\Models\MovimientoAsistencia;
use App\Models\Semestre;
use Illuminate\Database\Eloquent\Factories\Factory;

class MovimientoAsistenciaFactory extends Factory
{
    protected $model = MovimientoAsistencia::class;

    public function definition(): array
    {
        return [
            'estudiante_id' => Estudiante::factory(),
            'fecha_hora' => now(),
            // Valor fijo, no aleatorio: la columna es un ENUM y las pruebas
            // deben ser deterministas.
            'tipo' => 'entrada',
            'semestre_id' => Semestre::factory(),
        ];
    }

    public function entrada(): static
    {
        return $this->state(fn () => ['tipo' => 'entrada']);
    }

    public function salida(): static
    {
        return $this->state(fn () => ['tipo' => 'salida']);
    }

    public function enFecha(string $fechaHora): static
    {
        return $this->state(fn () => ['fecha_hora' => $fechaHora]);
    }
}