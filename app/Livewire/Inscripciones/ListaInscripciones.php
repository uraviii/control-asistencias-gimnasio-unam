<?php

namespace App\Livewire\Inscripciones;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Inscripcion;
use App\Models\Estudiante;
use App\Models\Semestre;
use App\Models\SemestreElegido;
use App\Models\Escuela;
use Illuminate\Database\Eloquent\Builder;

class ListaInscripciones extends Component
{
    use WithPagination;

    // --- Filtros de la Tabla ---
    public $semestreSeleccionadoId;
    public $searchTable = '';
    public $estadoFilter = '';
    public $perEscuela = '';
    public $perPage = 10;

    // --- Propiedades del Modal (Alpine) ---
    public $showModal = false; // Controla la visibilidad
    public $searchModal = '';  // El texto que escribes en el modal

    // --- Datos Maestros ---
    public $semestres = [];
    public $escuelas = [];
    public $semestreActualNombre = '';

    protected $listeners = ['deleteRow' => 'eliminarInscripcion'];

    public function mount()
    {
        $this->semestres = Semestre::orderBy('semestre', 'desc')->get();
        $this->escuelas = Escuela::orderBy('escuela')->get(['id', 'escuela']);
        
        // Configurar semestre actual
        $semestreActual = SemestreElegido::latest()->first();
        $this->semestreActualNombre = $semestreActual?->semestre_elegido ?? 'N/A';
        
        $semestreActualModel = Semestre::where('semestre', $this->semestreActualNombre)->first();
        $this->semestreSeleccionadoId = $semestreActualModel?->id;
    }

    public function render()
    {
        // 1. Query para la Tabla Principal
        $inscripciones = Inscripcion::query()
            ->with(['estudiante.escuela', 'semestre'])
            ->where('semestre_id', $this->semestreSeleccionadoId)
            ->when($this->searchTable, function($q) {
                $q->whereHas('estudiante', function($sq) {
                     $sq->where('nombre', 'like', '%'.$this->searchTable.'%')
                        ->orWhere('apellido', 'like', '%'.$this->searchTable.'%')
                        ->orWhere('dni', 'like', '%'.$this->searchTable.'%')
                        ->orWhereHas('escuela', fn($e) => $e->where('escuela', 'like', '%' . $this->searchTable . '%'));
                 });
            })
            ->when($this->estadoFilter, fn($q) => $q->where('estado', $this->estadoFilter))
            ->when($this->perEscuela, function ($q) {
                $q->whereHas('estudiante', fn($sq) => $sq->where('escuela_id', $this->perEscuela));
            })
            ->orderBy('id', 'desc')
            ->paginate($this->perPage);

        // 2. Query para el Buscador del Modal
        $estudiantesParaInscribir = [];
        
        // Solo buscamos si hay texto y el modal está "lógicamente" activo (aunque Alpine maneje la vista)
        if (strlen($this->searchModal) >= 3) { 
            $estudiantesParaInscribir = Estudiante::query()
                ->where(function($q) {
                    $q->where('nombre', 'like', '%'.$this->searchModal.'%')
                      ->orWhere('apellido', 'like', '%'.$this->searchModal.'%')
                      ->orWhere('dni', 'like', '%'.$this->searchModal.'%');
                })
                // 2. CONDICIÓN NUEVA: Debe tener Usuario y estar Activo
                ->whereHas('user', function ($query) {
                    $query->where('is_active', true); // O 1
                })
                // 3. Excluir los que YA están inscritos en este semestre
                ->whereDoesntHave('inscripciones', function($q) {
                    $q->where('semestre_id', $this->semestreSeleccionadoId);
                })
                ->take(5) // Limitamos resultados
                ->get();
        }

        return view('livewire.inscripciones.lista-inscripciones', [
            'inscripciones' => $inscripciones,
            'estudiantesParaInscribir' => $estudiantesParaInscribir
        ])->layout('layouts.app');
    }

    // --- Lógica del Modal ---

    public function openModal()
    {
        $this->reset('searchModal'); 
        $this->showModal = true; // Abre Alpine
    }

    public function inscribirEstudiante($estudianteId)
    {
        if (!$this->semestreSeleccionadoId) {
            $this->dispatch('swal', title: 'Error', text: 'Seleccione un semestre primero.', icon: 'error');
            return;
        }

        $estudiante = Estudiante::with('user')->find($estudianteId);

        if (!$estudiante || !$estudiante->user || !$estudiante->user->is_active) {
            $this->dispatch('swal', 
                title: 'No permitido', 
                text: 'El estudiante no tiene un usuario activo en el sistema.', 
                icon: 'error'
            );
            return;
        }

        // Validación extra backend (aunque el query ya filtra, es bueno prevenir)
        $existe = Inscripcion::where('estudiante_id', $estudianteId)
            ->where('semestre_id', $this->semestreSeleccionadoId)
            ->exists();

        if ($existe) {
             $this->dispatch('swal', title: 'Advertencia', text: 'El estudiante ya está inscrito.', icon: 'warning');
             return;
        }
        
        Inscripcion::create([
            'estudiante_id' => $estudianteId,
            'semestre_id' => $this->semestreSeleccionadoId,
            'estado' => 'inscrito',
        ]);

        // Éxito
        $this->dispatch('swal', title: 'Inscrito', text: 'Estudiante inscrito correctamente.', icon: 'success');
        
        // Cerramos modal y limpiamos
        $this->searchModal = '';
        $this->showModal = false; 
    }

    // --- Acciones de Tabla ---

    public function cambiarEstadoInscripcion($inscripcionId)
    {
        $inscripcion = Inscripcion::find($inscripcionId);
        if ($inscripcion) {
            // Toggle simple: si es inscrito pasa a retirado, y viceversa
            $nuevoEstado = ($inscripcion->estado === 'inscrito') ? 'retirado' : 'inscrito';
            $inscripcion->update(['estado' => $nuevoEstado]);
            
            $this->dispatch('swal', title: 'Estado actualizado', icon: 'success');
        }
    }

    public function eliminarInscripcion($id)
    {
        Inscripcion::find($id)?->delete();
        $this->dispatch('swal', title: 'Inscripción eliminada', icon: 'success');
    }

    public function resetFilters()
    {
        $this->reset(['searchTable', 'estadoFilter', 'perEscuela', 'perPage']);
        $this->resetPage();
    }
}