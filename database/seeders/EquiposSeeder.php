<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Equipo;
use Carbon\Carbon;

class EquiposSeeder extends Seeder
{
    public function run(): void
    {
        $equipos = [
            // CARDIO
            [
                'nombre' => 'Cinta de Correr Pro 5000',
                'categoria' => 'Cardio',
                'marca' => 'LifeFitness',
                'estado' => 'operativo',
                'fecha_adquisicion' => Carbon::now()->subYears(2),
            ],
            [
                'nombre' => 'Elíptica E3',
                'categoria' => 'Cardio',
                'marca' => 'Technogym',
                'estado' => 'mantenimiento',
                'notas_estado' => 'Ruido en el eje derecho, necesita engrase',
                'fecha_adquisicion' => Carbon::now()->subYears(1),
            ],
            [
                'nombre' => 'Bicicleta Estática C1',
                'categoria' => 'Cardio',
                'marca' => 'Schwinn',
                'estado' => 'operativo',
                'fecha_adquisicion' => Carbon::now()->subMonths(8),
            ],

            // FUERZA (MÁQUINAS)
            [
                'nombre' => 'Prensa de Piernas 45°',
                'categoria' => 'Fuerza (Máquina)',
                'marca' => 'Hammer Strength',
                'estado' => 'operativo',
                'fecha_adquisicion' => Carbon::now()->subYears(3),
            ],
            [
                'nombre' => 'Polea Alta / Jalón Dorsal',
                'categoria' => 'Fuerza (Máquina)',
                'marca' => 'LifeFitness',
                'estado' => 'reparacion',
                'notas_estado' => 'Cable cortado, repuesto solicitado',
                'fecha_adquisicion' => Carbon::now()->subYears(4),
            ],
            [
                'nombre' => 'Máquina de Extensiones (Cuádriceps)',
                'categoria' => 'Fuerza (Máquina)',
                'marca' => 'Matrix',
                'estado' => 'operativo',
                'fecha_adquisicion' => Carbon::now()->subYears(1),
            ],

            // PESO LIBRE
            [
                'nombre' => 'Set de Mancuernas (5-30kg)',
                'categoria' => 'Peso Libre',
                'marca' => 'Ziva',
                'estado' => 'operativo',
                'fecha_adquisicion' => Carbon::now()->subMonths(6),
            ],
            [
                'nombre' => 'Banco Plano Olímpico',
                'categoria' => 'Peso Libre',
                'marca' => 'Rogue',
                'estado' => 'operativo',
                'fecha_adquisicion' => Carbon::now()->subYears(2),
            ],
            [
                'nombre' => 'Jaula de Potencia (Rack)',
                'categoria' => 'Peso Libre',
                'marca' => 'Rogue',
                'estado' => 'operativo',
                'fecha_adquisicion' => Carbon::now()->subYears(2),
            ],
        ];

        foreach ($equipos as $equipo) {
            Equipo::create($equipo);
        }
    }
}