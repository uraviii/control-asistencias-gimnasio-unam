<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Semestre extends Model
{
    use HasFactory;

    protected $fillable = [
        'semestre',
    ];

    public function estudiantes() {
        return $this->belongsToMany(Estudiante::class, 'inscripciones');
    }
    public function inscripciones() {
        return $this->hasMany(Inscripcion::class);
    }
}
