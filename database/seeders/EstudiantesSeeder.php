<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class EstudiantesSeeder extends Seeder
{
    public function run()
    {
        $estudiantes = [
            ['2021204033', 'ADUVIRE ZAPANA, JACKELIN ROSMERI'],
            ['2021204051', 'ALVAREZ FLORES, FRANK ERIK'],
            ['2020204038', 'ARGOTE HUANCAPAZA, JUAN JULIO'],
            ['2021204008', 'ATENCIO CCALLALLA, MOISES RONALDO'],
            ['2021204005', 'AYALA MAMANI, SAYLI DENILAYDA'],
            ['2021204045', 'CCALLATA ANCCORI, GIOVANNI BIERHOF'],
            ['2020204064', 'CHURA MAMANI, EDWAR ANTONI'],
            ['2021204021', 'CONTRERAS MELENDREZ, LEOPOLDO JAVIER'],
            ['2021204029', 'CORONEL CABRERA, EDWARD JUNIOR'],
            ['2021204019', 'FLORES VASQUEZ, GIANFRANCO ENRIQUE'],
            ['2021204114', 'FLORES VIZCARRA, MIA VERONICA'],
            ['2021204007', 'GUTIERREZ MAMANI, ELIAS DAVID'],
            ['2021204092', 'GUTIERREZ TACO, JEAN PIERRE SEBASTIAN'],
            ['2021204042', 'HUAILLA RAMOS, GUSTAVO'],
            ['2021204010', 'HUAMAN YLLA, JUAN DIEGO'],
            ['2017204033', 'MENDOZA FLORES, LIZANDRO ALDAIR'],
            ['2021204041', 'PAMO LLERENA, JOSE MARIO'],
            ['2020204011', 'PAYE CAHUI, OSCAR FERNANDO'],
            ['2021204016', 'PONGO CALDERÓN, RENÉ FABIO'],
            ['2018204053', 'QUISPE HUALLPA, YURISVIN CELEDONIO'],
            ['2021204047', 'QUISPE MAMANI, CRISTIAN ALEX'],
            ['2021204073', 'RAMOS AROCUTIPA, BRAYAN ERIK'],
            ['2021204040', 'ROMUCHO SULLCAHUAMAN, PAOLA CELESTE'],
            ['2019204006', 'VEGA DAZA, PEDRO ROGGER LUIS'],
            ['2019204039', 'VILCA MAMANI, WALTER SAMUEL'],
            ['2019204012', 'VIZCARRA QUISPE, IVONNE MELISSA'],
        ];

        foreach ($estudiantes as $item) {

            [$codigo, $cadena] = $item;

            // Separar apellido y nombres
            [$apellidos, $nombres] = explode(',', $cadena);

            $apellidos = trim($apellidos);
            $nombres   = trim($nombres);

            // Primer nombre
            $primerNombre = strtolower(Str::ascii(explode(' ', $nombres)[0]));

            // Iniciales de los apellidos
            $apellidosPartes = explode(' ', $apellidos);
            $inicialesApellidos = strtolower(Str::ascii($apellidosPartes[0][0] . ($apellidosPartes[1][0] ?? '')));

            // Email final: primerNombre + inicialesApellidos
            $email = $primerNombre . $inicialesApellidos . '@gmail.com';


            DB::table('estudiantes')->insert([
                'codigo_estudiante' => $codigo,
                'dni'               => rand(70000000, 99999999),
                'nombre'            => $nombres,
                'apellido'          => $apellidos,
                'email'             => $email,
                'escuela_id'        => rand(1, 6),
                'ciclo'             => rand(1, 10),
                'user_id'           => null,
                'created_at'        => now(),
                'updated_at'        => now(),
            ]);
        }
    }
}
