<?php

namespace App\Livewire\ModEntrenador\Rutinas;

use Livewire\Component;
use App\Models\Rutina;
use App\Models\Ejercicio;
use App\Models\RutinaEjercicio;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class GestionRutinas extends Component
{
    use WithPagination;

    // Propiedades Rutina
    public $rutina_id, $nombre, $descripcion;
    public $is_public = false;
    public $isModalOpen = false;
    public $isEditing = false;

    // Propiedades Detalles
    public $isDetailsModalOpen = false;
    public $selectedRutina = null;
    public $rutinaDetalles = [];
    public $todosLosEjercicios = []; 

    // Formulario detalle
    // IMPORTANTE: Inicializamos en 1 (Lunes)
    public $det_ejercicio_id, $det_series, $det_reps, $det_descanso, $det_dia = 1;

    // Mapa de días para la vista (Traducción)
    public $diasMap = [
        1 => 'Lunes',
        2 => 'Martes',
        3 => 'Miércoles',
        4 => 'Jueves',
        5 => 'Viernes',
        6 => 'Sábado',
        7 => 'Domingo'
    ];

    protected $rules = [
        'nombre' => 'required|min:3',
        'descripcion' => 'nullable|string',
        'is_public' => 'boolean',
    ];

    public function mount()
    {
        $this->todosLosEjercicios = Ejercicio::orderBy('nombre')->get();
    }

    public function render()
    {
        $rutinas = Rutina::where('creado_por', Auth::id())
                    ->withCount('detalles')
                    ->orderBy('created_at', 'desc')
                    ->paginate(10);

        return view('livewire.mod-entrenador.rutinas.gestion-rutinas', [
            'rutinas' => $rutinas
        ])->layout('layouts.app');
    }

    // === CRUD RUTINA BASE ===
    
    public function create() 
    { 
        $this->resetInputFields(); 
        $this->isEditing = false; 
        $this->openModal(); 
    }

    public function openModal() { $this->isModalOpen = true; }
    
    public function closeModal() { $this->isModalOpen = false; $this->resetValidation(); }
    
    private function resetInputFields() { 
        $this->reset(['nombre', 'descripcion', 'rutina_id', 'is_public']); 
    }

    public function edit($id)
    {
        $rutina = Rutina::findOrFail($id);
        $this->rutina_id = $id;
        $this->nombre = $rutina->nombre;
        $this->descripcion = $rutina->descripcion;
        $this->is_public = (bool) $rutina->is_public;
        $this->isEditing = true;
        $this->openModal();
    }

    public function store()
    {
        $this->validate();
        Rutina::updateOrCreate(['id' => $this->rutina_id], [
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'is_public' => $this->is_public,
            'creado_por' => Auth::id()
        ]);
        $this->dispatch('swal', title: $this->rutina_id ? 'Actualizado' : 'Creado', icon: 'success');
        $this->closeModal();
        $this->resetInputFields();
    }

    public function delete($id)
    {
        Rutina::find($id)->delete();
        $this->dispatch('swal', title: 'Eliminado', icon: 'success');
    }

    // === GESTIÓN DE DETALLES ===
    
    public function openDetailsModal($id)
    {
        $this->selectedRutina = Rutina::find($id);
        $this->loadDetalles();
        // Reseteamos formulario, día por defecto 1
        $this->reset(['det_ejercicio_id', 'det_series', 'det_reps', 'det_descanso']);
        $this->det_dia = 1; 
        $this->isDetailsModalOpen = true;
    }

    public function closeDetailsModal()
    {
        $this->isDetailsModalOpen = false;
        $this->selectedRutina = null;
    }

    public function loadDetalles()
    {
        if ($this->selectedRutina) {
            $this->rutinaDetalles = RutinaEjercicio::where('rutina_id', $this->selectedRutina->id)
                                    ->with('ejercicio')
                                    ->orderBy('dia_semana', 'asc') // Orden numérico correcto ahora
                                    ->get();
        }
    }

    public function addEjercicio()
    {
        // Validación actualizada para que det_dia sea entero
        $this->validate([
            'det_ejercicio_id' => 'required|exists:ejercicios,id',
            'det_series' => 'required|string',
            'det_reps' => 'required|string',
            'det_descanso' => 'nullable|string',
            'det_dia' => 'required|integer|min:1|max:7',
        ]);

        $existe = RutinaEjercicio::where('rutina_id', $this->selectedRutina->id)
                                 ->where('ejercicio_id', $this->det_ejercicio_id)
                                 ->where('dia_semana', $this->det_dia)
                                 ->exists();
        
        if ($existe) {
             $this->dispatch('swal', title: 'Advertencia', text: 'Este ejercicio ya está en la rutina ese día.', icon: 'warning');
             return;
        }

        RutinaEjercicio::create([
            'rutina_id' => $this->selectedRutina->id,
            'ejercicio_id' => $this->det_ejercicio_id,
            'series' => $this->det_series,
            'repeticiones' => $this->det_reps,
            'descanso' => $this->det_descanso,
            'dia_semana' => $this->det_dia
        ]);

        $this->loadDetalles();
        // Reseteamos campos excepto el día para facilitar carga masiva
        $this->reset(['det_ejercicio_id', 'det_series', 'det_reps', 'det_descanso']);
    }

    public function removeEjercicio($detalleId)
    {
        RutinaEjercicio::find($detalleId)?->delete();
        $this->loadDetalles();
    }
}