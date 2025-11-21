<?php

namespace App\Livewire\ModEstudiante\Calendario;

use Livewire\Component;

class MiCalendario extends Component
{
    public function render()
    {
        return view('livewire.mod-estudiante.calendario.mi-calendario')->layout('layouts.app');
    }
}
