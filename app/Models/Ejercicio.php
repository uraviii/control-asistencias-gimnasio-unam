<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ejercicio extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',          // Ej: Press Militar
        'grupo_muscular',  // Ej: Hombros
        'video_url'        // Ej: youtube.com/... (Opcional)
    ];
    
    // Relación inversa (opcional, para saber en qué rutinas se usa)
    public function rutinas()
    {
        return $this->belongsToMany(Rutina::class, 'rutina_ejercicio');
    }
}