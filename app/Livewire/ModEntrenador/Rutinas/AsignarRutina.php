<?php

namespace App\Livewire\ModEntrenador\Rutinas;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Estudiante;
use App\Models\Rutina;
use App\Models\AsignacionRutina;
use App\Models\Semestre;
use App\Models\SemestreElegido;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AsignarRutina extends Component
{
    use WithPagination;

    // Buscador y Listados
    public $searchEstudiante = '';
    public $searchAsignacion = ''; 
    public $rutinas = [];
    
    // Formulario de Asignación
    public $selectedEstudianteId = null;
    public $selectedRutinaId = '';
    public $fecha_inicio;

    public $isModalOpen = false;
    
    // Propiedad para guardar el ID del semestre actual
    public $currentSemestreId;

    public function mount()
    {
        $this->rutinas = Rutina::orderBy('nombre')->get();
        $this->fecha_inicio = Carbon::today()->format('Y-m-d');

        // Obtener el ID del semestre actual al iniciar
        $semestreNombre = SemestreElegido::latest()->first()?->semestre_elegido;
        $semestre = Semestre::where('semestre', $semestreNombre)->first();
        $this->currentSemestreId = $semestre?->id;
    }

    public function render()
    {
        $estudiantesEncontrados = [];
        
        // Solo buscamos si hay texto y si tenemos un semestre configurado
        if (strlen($this->searchEstudiante) >= 3 && $this->currentSemestreId) {
            
            $estudiantesEncontrados = Estudiante::query()
                // 1. Filtro Académico: Inscrito en semestre actual y estado 'inscrito'
                ->whereHas('inscripciones', function($q) {
                    $q->where('semestre_id', $this->currentSemestreId)
                      ->where('estado', 'inscrito');
                })
                // 2. Filtro de Usuario: Debe tener cuenta Y estar activa
                ->whereHas('user', function($q) {
                    $q->where('is_active', true);
                })
                // 3. Filtro de Búsqueda (Nombre/DNI)
                ->where(function($q) {
                    $q->where('nombre', 'like', '%'.$this->searchEstudiante.'%')
                      ->orWhere('apellido', 'like', '%'.$this->searchEstudiante.'%')
                      ->orWhere('dni', 'like', '%'.$this->searchEstudiante.'%');
                })
                ->take(5)
                ->get();
        }

        // Listar asignaciones activas
        $asignaciones = AsignacionRutina::with(['estudiante', 'rutina'])
            ->where('activa', true)
            ->when($this->searchAsignacion, function($q) {
                $q->whereHas('estudiante', function($sq) {
                    $sq->where('nombre', 'like', '%'.$this->searchAsignacion.'%')
                       ->orWhere('apellido', 'like', '%'.$this->searchAsignacion.'%');
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.mod-entrenador.rutinas.asignar-rutina', [
            'estudiantesEncontrados' => $estudiantesEncontrados,
            'asignaciones' => $asignaciones
        ])->layout('layouts.app');
    }

    // --- Lógica del Formulario ---

    public function selectEstudiante($id, $nombre)
    {
        $this->selectedEstudianteId = $id;
        $this->searchEstudiante = $nombre; 
    }

    public function asignar()
    {
        $this->validate([
            'selectedEstudianteId' => 'required|exists:estudiantes,id',
            'selectedRutinaId' => 'required|exists:rutinas,id',
            'fecha_inicio' => 'required|date',
        ], [
            'selectedEstudianteId.required' => 'Debes buscar y seleccionar un estudiante.',
            'selectedRutinaId.required' => 'Selecciona una rutina.'
        ]);

        // Verificar nuevamente las condiciones antes de guardar (por seguridad)
        $estudiante = Estudiante::find($this->selectedEstudianteId);
        $tieneCuentaActiva = $estudiante->user && $estudiante->user->is_active;
        
        if (!$tieneCuentaActiva) {
             $this->dispatch('swal', title: 'Error', text: 'El estudiante no tiene una cuenta activa.', icon: 'error');
             return;
        }

        // Desactivar rutinas anteriores
        AsignacionRutina::where('estudiante_id', $this->selectedEstudianteId)
                        ->update(['activa' => false]);

        // Crear nueva asignación
        AsignacionRutina::create([
            'estudiante_id' => $this->selectedEstudianteId,
            'rutina_id' => $this->selectedRutinaId,
            'asignado_por' => Auth::id(),
            'fecha_inicio' => $this->fecha_inicio,
            'activa' => true
        ]);

        $this->dispatch('swal', title: 'Rutina asignada correctamente', icon: 'success');
        $this->closeModal();
        $this->reset(['selectedEstudianteId', 'searchEstudiante', 'selectedRutinaId']);
    }

    public function desasignar($id)
    {
        $asignacion = AsignacionRutina::find($id);
        if ($asignacion) {
            $asignacion->update(['activa' => false]);
            $this->dispatch('swal', title: 'Asignación finalizada', icon: 'success');
        }
    }

    public function openModal() { $this->isModalOpen = true; }
    public function closeModal() { $this->isModalOpen = false; }
}