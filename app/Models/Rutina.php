<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rutina extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'descripcion', 'creado_por', 'is_public'];

    // Relación con el creador
    public function entrenador()
    {
        return $this->belongsTo(User::class, 'creado_por');
    }

    // Relación con los detalles (pivot)
    public function detalles()
    {
        return $this->hasMany(RutinaEjercicio::class);
    }
    
    // Relación directa con ejercicios (opcional, útil para consultas)
    public function ejercicios()
    {
        return $this->belongsToMany(Ejercicio::class, 'rutina_ejercicio')
                    ->withPivot('series', 'repeticiones', 'descanso', 'dia_semana');
    }
}