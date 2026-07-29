<?php

namespace App\Livewire\ModEstudiante\Historial;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\MovimientoAsistencia;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class MiHistorial extends Component
{
    use WithPagination;

    public $mesFiltro;
    public $anioFiltro;

    public function mount()
    {
        $this->mesFiltro = Carbon::now()->month;
        $this->anioFiltro = Carbon::now()->year;
    }

    public function render()
    {
        $estudianteId = Auth::user()->estudiante->id;

        // 1. Estadísticas Rápidas (KPIs)
        $totalVisitasMes = MovimientoAsistencia::where('estudiante_id', $estudianteId)
            ->where('tipo', 'entrada')
            ->whereMonth('fecha_hora', Carbon::now()->month)
            ->count();

        // Calculamos racha (simplificado: visitas esta semana)
        $visitasSemana = MovimientoAsistencia::where('estudiante_id', $estudianteId)
            ->where('tipo', 'entrada')
            ->whereBetween('fecha_hora', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
            ->count();

        // 2. Obtener Historial (Filtrado)
        // Obtenemos solo ENTRADAS y buscaremos su salida correspondiente en la vista o query
        // Para simplificar, listamos los movimientos ordenados
        $historial = MovimientoAsistencia::where('estudiante_id', $estudianteId)
            ->whereMonth('fecha_hora', $this->mesFiltro)
            ->whereYear('fecha_hora', $this->anioFiltro)
            ->orderBy('fecha_hora', 'desc')
            ->get()
            ->groupBy(function($date) {
                return Carbon::parse($date->fecha_hora)->format('Y-m-d'); // Agrupar por día
            });

        return view('livewire.mod-estudiante.historial.mi-historial', [
            'historialPorDia' => $historial,
            'stats' => [
                'visitas_mes' => $totalVisitasMes,
                'visitas_semana' => $visitasSemana,
                // 'total_horas' => ... (requiere cálculo complejo de pares entrada/salida)
            ]
        ])->layout('layouts.app');
    }
}