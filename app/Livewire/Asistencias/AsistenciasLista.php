<?php

namespace App\Livewire\Asistencias;

use Livewire\Component;
use App\Models\MovimientoAsistencia;
use App\Models\Estudiante;
use App\Models\Semestre; // ¡Importante!
use Livewire\WithPagination;
use Illuminate\Database\Eloquent\Builder; // ¡Importante!
use Carbon\Carbon; // ¡Importante!

class AsistenciasLista extends Component
{
    use WithPagination;

    public $perPage = 10;
    public $search = '';
    
    // Propiedades para los nuevos filtros
    public $tipoMovimiento = ''; // 'entrada', 'salida' o ''
    public $perSemestre = '';    // ID del semestre o ''
    public $fechaInicio = '';    // 'YYYY-MM-DD' o ''
    public $fechaFin = '';      // 'YYYY-MM-DD' o ''

    // No necesitas $estudiantes aquí

    public function render()
    {
        $movimientos = MovimientoAsistencia::query()
            // ¡CORREGIDO! Cargamos ambas relaciones
            ->with(['estudiante', 'semestre']) 
            // Búsqueda General
            ->when($this->search, function ($query) {
                $query->where(function($q) { // Agrupamos los OR
                    // Busca en datos del estudiante
                    $q->whereHas('estudiante', function (Builder $sq) {
                        $sq->where('nombre', 'like', '%' . $this->search . '%')
                           ->orWhere('apellido', 'like', '%' . $this->search . '%')
                           ->orWhere('codigo_estudiante', 'like', '%' . $this->search . '%')
                           ->orWhere('dni', 'like', '%' . $this->search . '%');
                    })
                    // Busca en datos del movimiento
                    ->orWhere('tipo', 'like', '%' . $this->search . '%')
                    // Busca en el nombre del semestre relacionado
                    ->orWhereHas('semestre', function (Builder $sq) {
                         $sq->where('semestre', 'like', '%' . $this->search . '%');
                    });
                    // Opcional: Buscar por fecha formateada (menos eficiente)
                    // ->orWhere(DB::raw("DATE_FORMAT(fecha_hora, '%d/%m/%Y')"), 'like', '%'.$this->search.'%');
                });
            })
            // Filtro por Tipo
            ->when($this->tipoMovimiento, function ($query) {
                $query->where('tipo', $this->tipoMovimiento);
            })
            // Filtro por Semestre (ID)
            ->when($this->perSemestre, function ($query) {
                $query->where('semestre_id', $this->perSemestre);
            })
            // Filtro por Fecha de Inicio
            ->when($this->fechaInicio, function ($query) {
                $query->whereDate('fecha_hora', '>=', $this->fechaInicio);
            })
            // Filtro por Fecha de Fin
            ->when($this->fechaFin, function ($query) {
                $query->whereDate('fecha_hora', '<=', $this->fechaFin);
            })
            ->orderByDesc('fecha_hora')
            ->paginate($this->perPage);

        // ¡NUEVO! Obtenemos los semestres para el dropdown de filtro
        $semestres = Semestre::orderBy('semestre', 'desc')->get(['id', 'semestre']);

        return view('livewire.asistencias.asistencias-lista', [
            'movimientos' => $movimientos,
            'semestres' => $semestres // ¡Pasamos los semestres a la vista!
        ])->layout('layouts.app');
    }
    
    // Opcional: Resetear filtros
    public function resetFilters()
    {
        $this->reset(['search', 'tipoMovimiento', 'perSemestre', 'fechaInicio', 'fechaFin', 'perPage']);
        $this->resetPage(); // Vuelve a la página 1
    }
}