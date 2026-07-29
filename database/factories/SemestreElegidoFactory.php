<?php

namespace Database\Factories;

use App\Models\SemestreElegido;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Tabla de configuración de una sola fila: define el semestre activo que
 * AsistenciasRegistro asocia a cada movimiento registrado.
 */
class SemestreElegidoFactory extends Factory
{
    protected $model = SemestreElegido::class;

    public function definition(): array
    {
        return [
            'semestre_elegido' => fake()->numerify('20##-I'),
        ];
    }
}