<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsignacionRutina extends Model
{
    use HasFactory;

    protected $table = 'asignacion_rutinas';

    protected $fillable = [
        'estudiante_id',
        'rutina_id',
        'asignado_por', // ID del entrenador
        'fecha_inicio',
        'fecha_fin',    // Opcional
        'activa'        // booleano
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'activa' => 'boolean',
    ];

    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class);
    }

    public function rutina()
    {
        return $this->belongsTo(Rutina::class);
    }

    public function entrenador()
    {
        return $this->belongsTo(User::class, 'asignado_por');
    }
}