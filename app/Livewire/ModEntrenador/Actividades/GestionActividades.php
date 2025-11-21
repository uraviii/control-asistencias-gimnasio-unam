<?php

namespace App\Livewire\ModEntrenador\Actividades;

use Livewire\Component;
use App\Models\Actividad;
use App\Models\HorarioActividad;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class GestionActividades extends Component
{
    use WithPagination;

    // --- Propiedades de Actividad (CRUD Principal) ---
    public $actividad_id;
    public $nombre, $descripcion, $cupo_maximo, $lugar;
    public $isModalOpen = false;
    public $isEditing = false;

    // --- Propiedades de Horarios (Modal Grande) ---
    public $isScheduleModalOpen = false;
    public $selectedActividad = null;
    public $horarios = [];
    
    // Formulario de Horario
    public $h_dia = 1;
    public $h_inicio, $h_fin;

    public $isParticipantsModalOpen = false;
    public $listaParticipantes = [];

    // --- Reglas de Validación (Para Actividad) ---
    protected function rules() 
    {
        return [
            'nombre' => 'required|min:3',
            'descripcion' => 'nullable|string',
            'cupo_maximo' => 'required|integer|min:1',
            'lugar' => 'nullable|string',
        ];
    }

    // ============================================================
    //  LÓGICA CRUD ACTIVIDAD (LAS FUNCIONES QUE FALTABAN)
    // ============================================================

    public function create()
    {
        $this->resetInputFields();
        $this->isEditing = false;
        $this->openModal();
    }

    public function edit($id)
    {
        $actividad = Actividad::findOrFail($id);
        $this->actividad_id = $id;
        $this->nombre = $actividad->nombre;
        $this->descripcion = $actividad->descripcion;
        $this->cupo_maximo = $actividad->cupo_maximo;
        $this->lugar = $actividad->lugar;
    
        $this->isEditing = true;
        $this->openModal();
    }

    public function store()
    {
        $this->validate();

        Actividad::updateOrCreate(['id' => $this->actividad_id], [
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'cupo_maximo' => $this->cupo_maximo,
            'lugar' => $this->lugar,
            'entrenador_id' => Auth::id(),
            'is_active' => true
        ]);

        $this->dispatch('swal', title: $this->actividad_id ? 'Actividad actualizada' : 'Actividad creada', icon: 'success');
        $this->closeModal();
        $this->resetInputFields();
    }

    public function delete($id)
    {
        Actividad::find($id)->delete();
        $this->dispatch('swal', title: 'Actividad eliminada', icon: 'success');
    }

    public function openModal()
    {
        $this->isModalOpen = true;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
        $this->resetValidation(); // Limpia errores de validación al cerrar
    }

    private function resetInputFields()
    {
        $this->reset(['nombre', 'descripcion', 'cupo_maximo', 'lugar', 'actividad_id']);
    }


    // ============================================================
    //  LÓGICA DE HORARIOS (MODAL GRANDE)
    // ============================================================

    public function openScheduleModal($id)
    {
        $this->selectedActividad = Actividad::find($id);
        $this->loadHorarios();
        $this->reset(['h_dia', 'h_inicio', 'h_fin']); 
        $this->isScheduleModalOpen = true;
    }

    public function closeScheduleModal()
    {
        $this->isScheduleModalOpen = false;
        $this->selectedActividad = null;
    }

    public function loadHorarios()
    {
        if ($this->selectedActividad) {
            $this->horarios = HorarioActividad::where('actividad_id', $this->selectedActividad->id)
                                ->orderBy('dia_semana')
                                ->orderBy('hora_inicio')
                                ->get();
        }
    }

    public function saveHorario()
    {
        // Validamos manualmente los campos del horario
        $this->validate([
            'h_dia' => 'required|integer|between:1,7',
            'h_inicio' => 'required',
            'h_fin' => 'required|after:h_inicio',
        ], [
            'h_fin.after' => 'La hora fin debe ser después del inicio.'
        ]);

        HorarioActividad::create([
            'actividad_id' => $this->selectedActividad->id,
            'dia_semana' => $this->h_dia,
            'hora_inicio' => $this->h_inicio,
            'hora_fin' => $this->h_fin,
        ]);

        $this->loadHorarios(); 
        $this->reset(['h_inicio', 'h_fin']); 
    }

    public function deleteHorario($horarioId)
    {
        HorarioActividad::find($horarioId)?->delete();
        $this->loadHorarios();
    }

    public function openParticipantsModal($id)
    {
        // Cargamos la actividad con sus horarios y los estudiantes de cada reserva
        $this->selectedActividad = Actividad::with(['horarios.reservas.estudiante'])->find($id);
        
        $this->isParticipantsModalOpen = true;
    }

    public function closeParticipantsModal()
    {
        $this->isParticipantsModalOpen = false;
        $this->selectedActividad = null;
    }

    public function render()
    {
        $actividades = Actividad::where('entrenador_id', Auth::id())
                        ->withCount('reservas')
                        ->orderBy('created_at', 'desc')
                        ->paginate(10);

        return view('livewire.mod-entrenador.actividades.gestion-actividades', [
            'actividades' => $actividades
        ])->layout('layouts.app');
    }
}