<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipo extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'categoria',
        'marca',
        'estado', // operativo, mantenimiento, reparacion
        'notas_estado',
        'fecha_adquisicion',
        'ultimo_mantenimiento',
        'imagen_url'
    ];

    protected $casts = [
        'fecha_adquisicion' => 'date',
        'ultimo_mantenimiento' => 'date',
    ];
}