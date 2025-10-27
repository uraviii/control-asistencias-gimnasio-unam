<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Un Usuario (login) pertenece a un Rol.
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Un Usuario (si es estudiante) tiene un perfil de Estudiante.
     */
    public function estudiante()
    {
        return $this->hasOne(Estudiante::class);
    }

    // --- Helpers (Ayudantes) ---
    // (Estos los usaremos en el sidebar y las vistas)

    public function esAdmin(): bool
    {
        return $this->role_id === 1;
    }

    public function esEntrenador(): bool
    {
        return $this->role_id === 2;
    }

    public function esEstudiante(): bool
    {
        return $this->role_id === 3;
    }

    public function getInitialsAttribute(): string
    {
        // Divide el nombre en palabras
        $words = explode(' ', $this->name);
        $initials = '';

        // Obtiene la primera letra de las dos primeras palabras
        if (!empty($words[0])) {
            $initials .= strtoupper(substr($words[0], 0, 1));
        }
        if (isset($words[1]) && !empty($words[1])) {
            $initials .= strtoupper(substr($words[1], 0, 1));
        }

        // Si solo hay una palabra, toma las dos primeras letras
        if (strlen($initials) === 1 && strlen($words[0]) > 1) {
            $initials .= strtoupper(substr($words[0], 1, 1));
        }
        
        // Si no hay nombre, devuelve '?'
        return $initials ?: '?';
    }
}
