<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Inscripcion extends Model
{
    use HasFactory;

    protected $table = 'inscripciones';

    protected $fillable = [
        'estudiante_id',
        'semestre_id',
        'estado',
    ];

    // Relación: Una inscripción pertenece a un Estudiante
    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class);
    }

    // Relación: Una inscripción pertenece a un Semestre
    public function semestre()
    {
        return $this->belongsTo(Semestre::class);
    }
}
