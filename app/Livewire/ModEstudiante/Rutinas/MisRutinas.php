<?php

namespace App\Livewire\ModEstudiante\Rutinas;

use Livewire\Component;
use App\Models\AsignacionRutina;
use App\Models\Rutina;
use App\Models\Semestre;        // Agregado
use App\Models\SemestreElegido; // Agregado
use App\Models\Inscripcion;     // Agregado
use Illuminate\Support\Facades\Auth;

class MisRutinas extends Component
{
    public $diasMap = [ 1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 4 => 'Jueves', 5 => 'Viernes', 6 => 'Sábado', 7 => 'Domingo' ];
    
    public function render()
    {
        $estudiante = Auth::user()->estudiante;

        // --- 1. VALIDACIÓN DE INSCRIPCIÓN ---
        $estaInscrito = false;
        $semestreActualNombre = SemestreElegido::latest()->value('semestre_elegido');
        
        if ($estudiante && $semestreActualNombre) {
            $semestreActual = Semestre::where('semestre', $semestreActualNombre)->first();
            if ($semestreActual) {
                $estaInscrito = Inscripcion::where('estudiante_id', $estudiante->id)
                    ->where('semestre_id', $semestreActual->id)
                    ->where('estado', 'inscrito')
                    ->exists();
            }
        }

        if (!$estaInscrito) {
            return view('livewire.mod-estudiante.rutinas.mis-rutinas', [
                'asignacion' => null,
                'rutinasPublicas' => [],
                'estaInscrito' => false
            ])->layout('layouts.app');
        }

        // --- 2. CARGA DE CONTENIDO ---

        $asignacion = AsignacionRutina::with(['rutina.detalles.ejercicio', 'entrenador'])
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
            'rutinasPublicas' => $rutinasPublicas,
            'estaInscrito' => true
        ])->layout('layouts.app');
    }
}