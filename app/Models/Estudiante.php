<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Estudiante extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo_estudiante',
        'dni',
        'nombre',
        'apellido',
        'email',
        'escuela_id',
        'ciclo',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function asistencias()
    {
        return $this->hasMany(Asistencia::class);
    }

    public function movimientos()
    {
        return $this->hasMany(MovimientoAsistencia::class);
    }

    // En app/Models/Estudiante.php
    public function escuela()
    {
        return $this->belongsTo(Escuela::class);
    }

    public function semestres()
    {
        return $this->belongsToMany(Semestre::class, 'inscripciones');
    }

    public function inscripciones() 
    {
        return $this->hasMany(Inscripcion::class);
    }

    public function getInitialsAttribute(): string
    {
        $nombre = explode(' ', $this->nombre, 2);
        $apellido = explode(' ', $this->apellido, 2);
        
        $initials = '';
        
        // Primera letra del primer nombre
        if (isset($nombre[0][0])) {
            $initials .= strtoupper($nombre[0][0]);
        }
        
        // Primera letra del primer apellido
        if (isset($apellido[0][0])) {
            $initials .= strtoupper($apellido[0][0]);
        }

        return $initials ?: '?';
    }

    protected static function booted()
    {
        // 1. Lógica de ACTUALIZACIÓN (Ya la tenías, la mantenemos)
        static::updated(function ($estudiante) {
            if ($estudiante->user && $estudiante->wasChanged(['nombre', 'apellido', 'email'])) {
                $estudiante->user->updateQuietly([
                    'name' => $estudiante->nombre . ' ' . $estudiante->apellido,
                    'email' => $estudiante->email,
                ]);
            }
        });

        // 2. Lógica de ELIMINACIÓN (Estudiante -> User)
        static::deleted(function ($estudiante) {
             if ($estudiante->user) {
                 // Usamos deleteQuietly() para que el usuario se borre 
                 // SIN disparar su evento de vuelta hacia el estudiante.
                 $estudiante->user->deleteQuietly();
             }
        });
    }

}
