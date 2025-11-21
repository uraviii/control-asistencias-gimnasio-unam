<?php

namespace App\Livewire\ModEstudiante\Rutinas;

use Livewire\Component;
use App\Models\AsignacionRutina;
use App\Models\Rutina;
use Illuminate\Support\Facades\Auth;

class MisRutinas extends Component
{
    public $diasMap = [
        1 => 'Lunes',
        2 => 'Martes',
        3 => 'Miércoles',
        4 => 'Jueves',
        5 => 'Viernes',
        6 => 'Sábado',
        7 => 'Domingo'
    ];
    
    public function render()
    {
        $estudiante = Auth::user()->estudiante;

        // Buscar la asignación activa para este estudiante
        $asignacion = AsignacionRutina::with([
                        'rutina.detalles.ejercicio', // Cargar ejercicios anidados
                        'entrenador' // Cargar quién la asignó
                    ])
                    ->where('estudiante_id', $estudiante->id)
                    ->where('activa', true)
                    ->latest()
                    ->first();

        $rutinasPublicas = Rutina::where('is_public', true)
                    ->with('detalles.ejercicio')
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('livewire.mod-estudiante.rutinas.mis-rutinas', [
            'asignacion' => $asignacion,
            'rutinasPublicas' => $rutinasPublicas // <--- Pasamos la variable a la vista
        ])->layout('layouts.app');
    }
}