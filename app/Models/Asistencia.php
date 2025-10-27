<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Asistencia extends Model
{
    use HasFactory;

    protected $fillable = [
        'estudiante_id',
        'fecha_asistencia',
        'hora_entrada',
        'hora_salida',
        'semestre_academico',
    ];

    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class);
    }

    public function getInitialsAttribute(): string
    {
        $nombre = explode(' ', $this->nombre, 2);
        $apellido = explode(' ', $this->apellido, 2);
        $initials = '';
        
        if (isset($nombre[0][0])) {
            $initials .= strtoupper($nombre[0][0]);
        }
        if (isset($apellido[0][0])) {
            $initials .= strtoupper($apellido[0][0]);
        }
        return $initials ?: '?';
    }
}
