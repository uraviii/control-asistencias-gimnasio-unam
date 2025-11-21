<?php

namespace App\Livewire\Estudiantes;

use Livewire\Component;
use App\Models\Estudiante;
use App\Models\Escuela;
use Livewire\WithPagination;
use Illuminate\Validation\Rule;

class EstudiantesLista extends Component
{
    use WithPagination;

    // --- Propiedades de la Tabla ---
    public $search = '';
    public $perPage = 10;
    public $perEscuela = '';

    // --- Propiedades del Modal (Igual que Actuadores.php) ---
    public $showModal = false; // Controla el AlpineJS
    public $isEditing = false;
    public $estudiante_id;

    // --- Campos del Formulario ---
    public $codigo_estudiante, $dni, $nombre, $apellido, $email, $escuela_id, $ciclo;

    // --- Listas para selects ---
    public $allEscuelas = [];

    public function mount()
    {
        $this->allEscuelas = Escuela::orderBy('escuela')->get(['id', 'escuela']);
    }

    public function render()
    {
        $estudiantes = Estudiante::query()
            ->with('escuela')
            ->when($this->search, function ($q) {
                $q->where('nombre', 'like', '%' . $this->search . '%')
                  ->orWhere('apellido', 'like', '%' . $this->search . '%')
                  ->orWhere('dni', 'like', '%' . $this->search . '%')
                  ->orWhere('codigo_estudiante', 'like', '%' . $this->search . '%');
            })
            ->when($this->perEscuela, fn($q) => $q->where('escuela_id', $this->perEscuela))
            ->orderBy('id', 'desc')
            ->paginate($this->perPage);

        return view('livewire.estudiantes.estudiantes-lista', [
            'estudiantes' => $estudiantes
        ])->layout('layouts.app');
    }

    // --- Métodos del Modal (Lógica idéntica a Actuadores) ---

    public function create()
    {
        $this->resetInputFields();
        $this->isEditing = false;
        $this->showModal = true; // Esto activa el modal en Alpine
    }

    public function edit($id)
    {
        $estudiante = Estudiante::findOrFail($id);

        $this->estudiante_id     = $estudiante->id;
        $this->codigo_estudiante = $estudiante->codigo_estudiante;
        $this->dni               = $estudiante->dni;
        $this->nombre            = $estudiante->nombre;
        $this->apellido          = $estudiante->apellido;
        $this->email             = $estudiante->email;
        $this->escuela_id        = $estudiante->escuela_id;
        $this->ciclo             = $estudiante->ciclo;

        $this->isEditing = true;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate([
            'codigo_estudiante' => ['required', 'digits:10', Rule::unique('estudiantes')->ignore($this->estudiante_id)],
            'dni'               => ['required', 'digits:8', Rule::unique('estudiantes')->ignore($this->estudiante_id)],
            'nombre'            => 'required|string|max:100',
            'apellido'          => 'required|string|max:100',
            'email'             => ['required', 'email', Rule::unique('estudiantes')->ignore($this->estudiante_id)],
            'escuela_id'        => 'required|exists:escuelas,id',
            'ciclo'             => 'required|integer|min:1|max:10',
        ]);

        Estudiante::updateOrCreate(['id' => $this->estudiante_id], [
            'codigo_estudiante' => $this->codigo_estudiante,
            'dni' => $this->dni,
            'nombre' => $this->nombre,
            'apellido' => $this->apellido,
            'email' => $this->email,
            'escuela_id' => $this->escuela_id,
            'ciclo' => $this->ciclo,
        ]);

        $this->showModal = false;
        $this->dispatch('swal', title: $this->isEditing ? 'Actualizado' : 'Creado', icon: 'success');
    }

    public function deleteRow($id)
    {
        Estudiante::find($id)?->delete();
        $this->dispatch('swal', title: 'Eliminado', icon: 'success');
    }

    private function resetInputFields()
    {
        $this->reset(['estudiante_id', 'codigo_estudiante', 'dni', 'nombre', 'apellido', 'email', 'ciclo']);
        $this->resetValidation();
        $this->escuela_id = $this->allEscuelas->first()?->id;
    }
}