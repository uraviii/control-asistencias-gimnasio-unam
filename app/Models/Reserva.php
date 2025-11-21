<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    use HasFactory;

    protected $fillable = [
        'estudiante_id',
        'horario_actividad_id',
        'fecha_reserva',
        'estado' // 'reservado', 'asistio', 'cancelado'
    ];

    protected $casts = [
        'fecha_reserva' => 'date',
    ];

    /**
     * Relación: Una reserva pertenece a un Estudiante.
     */
    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class);
    }

    /**
     * Relación: Una reserva pertenece a un Horario de Actividad específico.
     */
    public function horario()
    {
        return $this->belongsTo(HorarioActividad::class, 'horario_actividad_id');
    }
}