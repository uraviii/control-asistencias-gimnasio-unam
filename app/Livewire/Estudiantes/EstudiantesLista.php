<?php

namespace App\Livewire\Estudiantes;

use Livewire\Component;
use App\Models\Estudiante;
use App\Models\Escuela;
use Livewire\WithPagination;
use Illuminate\Database\Eloquent\Builder;

class EstudiantesLista extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;
    public $perEscuela = ''; // Mantenemos este nombre

    protected $listeners = ['refreshTable' => '$refresh', 'deleteRow' => 'deleteRow'];

    public function render()
    {
        $estudiantes = Estudiante::query()
            ->with('escuela')
            ->when($this->search, function ($query) {
                $query->where('codigo_estudiante', 'like', '%' . $this->search . '%')
                    ->orWhere('dni', 'like', '%' . $this->search . '%')
                    ->orWhere('nombre', 'like', '%' . $this->search . '%')
                    ->orWhere('apellido', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%')
                    ->orWhereHas('escuela', function (Builder $q) {
                        $q->where('escuela', 'like', '%' . $this->search . '%');
                    })
                    ->orWhere('ciclo', 'like', '%' . $this->search . '%');
            })
            ->when($this->perEscuela, function ($query) {
                $query->where('escuela_id', $this->perEscuela);
            })
            ->orderBy('id', 'desc')
            ->paginate($this->perPage);

        // Obtenemos las escuelas únicas que existen en los estudiantes
        $escuelas = Escuela::orderBy('escuela')->get(['id', 'escuela']);;

        return view('livewire.estudiantes.estudiantes-lista', [
            'estudiantes' => $estudiantes,
            'escuelas' => $escuelas
        ])->layout('layouts.app');
    }


    public function deleteRow($id)
    {
        Estudiante::find($id)?->delete();
        $this->dispatch('refreshTable');
        $this->dispatch('swal', title: 'Estudiante eliminado.', icon: 'success');
    }
}