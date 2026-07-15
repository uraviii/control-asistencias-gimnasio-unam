<?php

namespace App\Livewire\ModEstudiante\Dashboard; // Verifica el namespace

use Livewire\Component;
use Illuminate\Support\Facades\Auth; // Para verificar el rol

class Dashboard extends Component // Verifica el nombre de la clase
{
    public function mount()
    {
        // Seguridad: Si el usuario logueado NO es estudiante, redirige o muestra error
        if (!Auth::check() || !Auth::user()->esEstudiante()) {
             // Opción 1: Redirigir a su dashboard correspondiente (si lo tienen)
             // if (Auth::user()->esAdmin()) return redirect()->route('dashboard'); 
             // if (Auth::user()->esEntrenador()) return redirect()->route('entrenador.dashboard');
             
             // Opción 2: Mostrar error 403 (Acceso Prohibido)
             abort(403, 'Acceso no autorizado para este rol.');
        }
    }

    public function render()
    {
        // Pasa el nombre del estudiante a la vista
        $estudiante = Auth::user()->estudiante; // Obtenemos el perfil del estudiante logueado

        return view('livewire.mod-estudiante.dashboard.dashboard', [
            'nombreEstudiante' => $estudiante?->nombre ?? 'Estudiante' // Pasamos el nombre
        ])->layout('layouts.app'); // Usa el layout principal con sidebar
    }
}