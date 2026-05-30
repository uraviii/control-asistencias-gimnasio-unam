<?php

namespace App\Livewire\ModEntrenador\Calendario;

use Livewire\Component;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Models\HorarioActividad;
use App\Models\Reserva;

class CalendarioEntrenador extends Component
{
    public $fechaActual;

    public function mount() { $this->fechaActual = Carbon::now(); }
    public function mesAnterior() { $this->fechaActual->subMonth(); }
    public function mesSiguiente() { $this->fechaActual->addMonth(); }
    public function irAHoy() { $this->fechaActual = Carbon::now(); }

    public function render()
    {
        $entrenadorId = Auth::id();
        
        $inicioMes = $this->fechaActual->copy()->startOfMonth();
        $finMes = $this->fechaActual->copy()->endOfMonth();
        $diasVaciosInicio = $inicioMes->dayOfWeekIso - 1; 

        // 1. Obtener Horarios de Actividades de ESTE Entrenador
        // Buscamos horarios donde la actividad relacionada tenga entrenador_id = usuario actual
        $horariosBase = HorarioActividad::with('actividad')
            ->whereHas('actividad', function($q) use ($entrenadorId) {
                $q->where('entrenador_id', $entrenadorId)
                  ->where('is_active', true);
            })
            ->get();

        // 2. Proyectar eventos en el mes
        $eventosPorDia = [];

        // Iteramos cada día del mes
        $diaIterador = $inicioMes->copy();
        while ($diaIterador->lte($finMes)) {
            $diaSemanaActual = $diaIterador->dayOfWeekIso; // 1=Lunes, 7=Domingo

            // Buscamos qué horarios coinciden con este día de la semana
            $clasesDelDia = $horariosBase->where('dia_semana', $diaSemanaActual);

            foreach ($clasesDelDia as $horario) {
                // Calcular ocupación para esta fecha específica
                $ocupados = Reserva::where('horario_actividad_id', $horario->id)
                                   ->whereDate('fecha_reserva', $diaIterador->format('Y-m-d'))
                                   ->where('estado', '!=', 'cancelado')
                                   ->count();
                
                $cupoMax = $horario->actividad->cupo_maximo;
                $porcentajeOcupacion = ($cupoMax > 0) ? ($ocupados / $cupoMax) * 100 : 0;

                // Definir estado visual según ocupación
                $estadoVisual = match(true) {
                    $porcentajeOcupacion >= 100 => 'lleno',       // Rojo
                    $porcentajeOcupacion >= 75 => 'casi_lleno',   // Naranja
                    $porcentajeOcupacion > 0 => 'con_alumnos',    // Azul
                    default => 'vacio'                            // Gris
                };

                $eventosPorDia[$diaIterador->day][] = [
                    'id' => $horario->id, // Podría servir para abrir un modal de detalle
                    'titulo' => $horario->actividad->nombre,
                    'hora' => $horario->hora_inicio->format('H:i') . ' - ' . $horario->hora_fin->format('H:i'),
                    'lugar' => $horario->actividad->lugar,
                    'ocupados' => $ocupados,
                    'maximo' => $cupoMax,
                    'estado' => $estadoVisual,
                    'icono' => 'fa-users' // Icono genérico de clase
                ];
            }

            $diaIterador->addDay();
        }

        return view('livewire.mod-entrenador.calendario.calendario-entrenador', [
            'mesNombre' => $inicioMes->locale('es')->monthName,
            'anio' => $inicioMes->year,
            'diasEnMes' => $inicioMes->daysInMonth,
            'diasVaciosInicio' => $diasVaciosInicio,
            'eventosPorDia' => $eventosPorDia,
            'fechaHoy' => Carbon::now()
        ])->layout('layouts.app');
    }
}