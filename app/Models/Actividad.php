<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Actividad extends Model
{
    use HasFactory;

    protected $table = 'actividades';
    protected $fillable = ['nombre', 'descripcion', 'entrenador_id', 'cupo_maximo', 'lugar', 'is_active'];

    public function entrenador() { return $this->belongsTo(User::class, 'entrenador_id'); }
    public function horarios() { return $this->hasMany(HorarioActividad::class); }

    public function reservas()
    {
        // Una Actividad tiene muchas Reservas A TRAVÉS de HorarioActividad
        return $this->hasManyThrough(Reserva::class, HorarioActividad::class);
    }
}
