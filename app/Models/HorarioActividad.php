<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HorarioActividad extends Model
{
    use HasFactory;

    protected $table = 'horarios_actividad';

    // ¡ESTO ES LO QUE FALTABA!
    // Define qué campos se pueden guardar masivamente con ::create() o ::update()
    protected $fillable = [
        'actividad_id',
        'dia_semana', // 1=Lunes, 7=Domingo
        'hora_inicio',
        'hora_fin',
    ];

    protected $casts = [
        'hora_inicio' => 'datetime', 
        'hora_fin' => 'datetime',
    ];

    // Relación: Un horario pertenece a una Actividad
    public function actividad()
    {
        return $this->belongsTo(Actividad::class);
    }

    // Relación: Un horario puede tener muchas Reservas
    public function reservas()
    {
        return $this->hasMany(Reserva::class, 'horario_actividad_id');
    }
}