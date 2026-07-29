<?php

namespace App\Livewire\ModEstudiante\Calendario;

use Livewire\Component;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Models\Reserva;
use App\Models\AsignacionRutina;
use App\Models\Rutina;

class MiCalendario extends Component
{
    public $fechaActual;

    public function mount() { $this->fechaActual = Carbon::now(); }
    public function mesAnterior() { $this->fechaActual->subMonth(); }
    public function mesSiguiente() { $this->fechaActual->addMonth(); }
    public function irAHoy() { $this->fechaActual = Carbon::now(); }

    public function render()
    {
        $estudiante = Auth::user()->estudiante;
        
        $inicioMes = $this->fechaActual->copy()->startOfMonth();
        $finMes = $this->fechaActual->copy()->endOfMonth();
        $diasVaciosInicio = $inicioMes->dayOfWeekIso - 1; 

        $eventosPorDia = [];

        // 1. RESERVAS (Sin cambios)
        $reservas = Reserva::with('horario.actividad')
            ->where('estudiante_id', $estudiante->id)
            ->whereBetween('fecha_reserva', [$inicioMes, $finMes])
            ->where('estado', '!=', 'cancelado')
            ->get();

        foreach ($reservas as $reserva) {
            $dia = $reserva->fecha_reserva->day;
            $nombre = $reserva->horario->actividad->nombre ?? 'Clase';
            // Lógica simple de categorías para color
            $cat = match(true) {
                str_contains(strtolower($nombre), 'yoga') || str_contains(strtolower($nombre), 'pilates') => 'relax',
                str_contains(strtolower($nombre), 'zumba') || str_contains(strtolower($nombre), 'spin') => 'cardio',
                default => 'fuerza_clase'
            };

            $eventosPorDia[$dia][] = [
                'tipo' => 'reserva',
                'categoria' => $cat,
                'titulo' => $nombre,
                'subtitulo' => $reserva->horario->hora_inicio->format('H:i'),
                'icono' => 'fa-calendar-check'
            ];
        }

        // 2. RUTINA (CORREGIDO)
        $asignacion = AsignacionRutina::with(['rutina.detalles.ejercicio'])
            ->where('estudiante_id', $estudiante->id)
            ->where('activa', true)
            ->first();

        $rutina = $asignacion ? $asignacion->rutina : Rutina::with(['detalles.ejercicio'])->where('is_public', true)->latest()->first();
        $esPublica = !$asignacion;

        if ($rutina) {
            // Agrupamos por día de semana (1, 2, 3, 4, 5...)
            $diasDeRutina = $rutina->detalles->groupBy('dia_semana');

            foreach ($diasDeRutina as $diaNum => $detalles) {
                // CORRECCIÓN: Usamos el número directamente.
                // Si en la BD guardaste '4', $diaNum será 4 (Jueves).
                $diaSemanaObjetivo = (int) $diaNum; 

                // Resumen de ejercicios (Ej: "Hombro")
                $enfoque = $detalles->pluck('ejercicio.grupo_muscular')->unique()->implode(', ');
                $totalEjercicios = $detalles->count();

                // Iteramos sobre el mes para pintar los Jueves (4), Viernes (5), etc.
                $curr = $inicioMes->copy();
                while ($curr->lte($finMes)) {
                    if ($curr->dayOfWeekIso == $diaSemanaObjetivo) {
                        $eventosPorDia[$curr->day][] = [
                            'tipo' => 'rutina',
                            'categoria' => $esPublica ? 'rutina_publica' : 'rutina_privada',
                            'titulo' => 'Rutina', 
                            'subtitulo' => $enfoque ?: $totalEjercicios . ' Ejercicios', // Muestra grupo muscular o cantidad
                            'icono' => 'fa-dumbbell'
                        ];
                    }
                    $curr->addDay();
                }
            }
        }

        return view('livewire.mod-estudiante.calendario.mi-calendario', [
            'mesNombre' => $inicioMes->locale('es')->monthName,
            'anio' => $inicioMes->year,
            'diasEnMes' => $inicioMes->daysInMonth,
            'diasVaciosInicio' => $diasVaciosInicio,
            'eventosPorDia' => $eventosPorDia,
            'fechaHoy' => Carbon::now()
        ])->layout('layouts.app');
    }
}