<?php

namespace App\Livewire\ModEntrenador\Equipos;

use Livewire\Component;
use App\Models\Equipo;
use Livewire\WithPagination;
use Carbon\Carbon;

class GestionEquipos extends Component
{
    use WithPagination;

    public $search = '';
    public $filtroEstado = ''; // Para filtrar por operativo/dañado
    
    // Propiedades del Modal
    public $equipo_id, $nombre, $categoria, $marca, $estado, $notas_estado;
    public $isModalOpen = false;
    public $isEditing = false;

    protected $rules = [
        'nombre' => 'required|min:3',
        'categoria' => 'required',
        'estado' => 'required|in:operativo,mantenimiento,reparacion',
        'notas_estado' => 'nullable|string|max:255'
    ];

    public function render()
    {
        $equipos = Equipo::query()
            ->when($this->search, function($q) {
                $q->where('nombre', 'like', '%'.$this->search.'%')
                  ->orWhere('marca', 'like', '%'.$this->search.'%');
            })
            ->when($this->filtroEstado, function($q) {
                $q->where('estado', $this->filtroEstado);
            })
            ->orderByRaw("FIELD(estado, 'reparacion', 'mantenimiento', 'operativo')") // Prioridad a los rotos
            ->orderBy('nombre')
            ->paginate(10);

        // Contadores para el dashboard rápido arriba
        $total = Equipo::count();
        $operativos = Equipo::where('estado', 'operativo')->count();
        $atencion = Equipo::whereIn('estado', ['mantenimiento', 'reparacion'])->count();

        return view('livewire.mod-entrenador.equipos.gestion-equipos', [
            'equipos' => $equipos,
            'stats' => compact('total', 'operativos', 'atencion')
        ])->layout('layouts.app');
    }

    // --- Acciones Rápidas ---

    public function reportarFallo($id)
    {
        $equipo = Equipo::find($id);
        $equipo->update(['estado' => 'reparacion']);
        $this->dispatch('swal', title: 'Reportado como averiado', icon: 'warning');
    }

    public function marcarMantenimiento($id)
    {
        $equipo = Equipo::find($id);
        $equipo->update([
            'estado' => 'operativo', 
            'ultimo_mantenimiento' => Carbon::now(),
            'notas_estado' => null // Limpiamos notas viejas
        ]);
        $this->dispatch('swal', title: 'Mantenimiento registrado', text: 'El equipo está operativo de nuevo.', icon: 'success');
    }

    // --- CRUD Básico ---

    public function create()
    {
        $this->resetInputFields();
        $this->isEditing = false;
        $this->estado = 'operativo'; // Default
        $this->isModalOpen = true;
    }

    public function edit($id)
    {
        $equipo = Equipo::findOrFail($id);
        $this->equipo_id = $id;
        $this->nombre = $equipo->nombre;
        $this->categoria = $equipo->categoria;
        $this->marca = $equipo->marca;
        $this->estado = $equipo->estado;
        $this->notas_estado = $equipo->notas_estado;
        
        $this->isEditing = true;
        $this->isModalOpen = true;
    }

    public function store()
    {
        $this->validate();
        Equipo::updateOrCreate(['id' => $this->equipo_id], [
            'nombre' => $this->nombre,
            'categoria' => $this->categoria,
            'marca' => $this->marca,
            'estado' => $this->estado,
            'notas_estado' => $this->notas_estado,
            // Si es nuevo, ponemos fecha de adquisición hoy si no se especifica
            'fecha_adquisicion' => $this->equipo_id ? null : Carbon::now() 
        ]);

        $this->dispatch('swal', title: 'Equipo guardado', icon: 'success');
        $this->closeModal();
        $this->resetInputFields();
    }

    public function delete($id)
    {
        Equipo::find($id)->delete();
        $this->dispatch('swal', title: 'Equipo eliminado', icon: 'success');
    }

    public function closeModal() { $this->isModalOpen = false; $this->resetValidation(); }
    private function resetInputFields() { $this->reset(['nombre', 'categoria', 'marca', 'estado', 'notas_estado', 'equipo_id']); }
}