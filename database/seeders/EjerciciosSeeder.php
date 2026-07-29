<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EjerciciosSeeder extends Seeder
{
    public function run()
    {
        $ejercicios = [
            [
                'nombre' => 'Sentadilla con barra',
                'grupo_muscular' => 'Piernas',
                'video_url' => 'https://youtu.be/aclHkVaku9U',
            ],
            [
                'nombre' => 'Press banca',
                'grupo_muscular' => 'Pectoral',
                'video_url' => 'https://youtu.be/rT7DgCr-3pg',
            ],
            [
                'nombre' => 'Peso muerto',
                'grupo_muscular' => 'Espalda baja',
                'video_url' => 'https://youtu.be/op9kVnSso6Q',
            ],
            [
                'nombre' => 'Dominadas',
                'grupo_muscular' => 'Espalda',
                'video_url' => 'https://youtu.be/eGo4IYlbE5g',
            ],
            [
                'nombre' => 'Remo con barra',
                'grupo_muscular' => 'Espalda',
                'video_url' => 'https://youtu.be/vT2GjY_Umpw',
            ],
            [
                'nombre' => 'Press militar',
                'grupo_muscular' => 'Hombros',
                'video_url' => 'https://youtu.be/B-aVuyhvLHU',
            ],
            [
                'nombre' => 'Curl de bíceps con mancuernas',
                'grupo_muscular' => 'Bíceps',
                'video_url' => 'https://youtu.be/av7-8igSXTs',
            ],
            [
                'nombre' => 'Extensión de tríceps en polea',
                'grupo_muscular' => 'Tríceps',
                'video_url' => 'https://youtu.be/2-LAMcpzODU',
            ],
            [
                'nombre' => 'Elevaciones laterales',
                'grupo_muscular' => 'Hombros',
                'video_url' => 'https://youtu.be/3VcKaXpzqRo',
            ],
            [
                'nombre' => 'Prensa de piernas',
                'grupo_muscular' => 'Piernas',
                'video_url' => 'https://youtu.be/IZxyjW7MPJQ',
            ],
        ];

        DB::table('ejercicios')->insert($ejercicios);
    }
}
