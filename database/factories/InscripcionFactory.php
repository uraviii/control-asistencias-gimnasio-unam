<?php

namespace Database\Factories;

use App\Models\Estudiante;
use App\Models\Inscripcion;
use App\Models\Semestre;
use Illuminate\Database\Eloquent\Factories\Factory;

class InscripcionFactory extends Factory
{
    protected $model = Inscripcion::class;

    public function definition(): array
    {
        return [
            'estudiante_id' => Estudiante::factory(),
            'semestre_id' => Semestre::factory(),
            'estado' => 'inscrito',
        ];
    }

    public function retirado(): static
    {
        return $this->state(fn () => ['estado' => 'retirado']);
    }
}