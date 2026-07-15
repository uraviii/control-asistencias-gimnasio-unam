<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Role extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'descripcion'];

    /**
     * Un Rol puede tener muchos Usuarios.
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }
}
