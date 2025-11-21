<?php

namespace App\Livewire\ModEstudiante\Historial;

use Livewire\Component;

class MiHistorial extends Component
{
    public function render()
    {
        return view('livewire.mod-estudiante.historial.mi-historial')->layout('layouts.app');
    }
}
