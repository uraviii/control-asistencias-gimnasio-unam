<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RutinaEjercicio extends Model
{
    use HasFactory;

    protected $table = 'rutina_ejercicio';

    protected $fillable = [
        'rutina_id',
        'ejercicio_id',
        'dia_semana', // Opcional, por si es una rutina dividida
        'series',
        'repeticiones',
        'descanso'
    ];

    public function ejercicio()
    {
        return $this->belongsTo(Ejercicio::class);
    }
}