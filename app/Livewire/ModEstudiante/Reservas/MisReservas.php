<?php

namespace App\Livewire\ModEstudiante\Reservas;

use Livewire\Component;
use App\Models\HorarioActividad;
use App\Models\Reserva;
use App\Models\Semestre;        // Agregado
use App\Models\SemestreElegido; // Agregado
use App\Models\Inscripcion;     // Agregado
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class MisReservas extends Component
{
    public function reservar($horarioId, $fecha)
    {
        $estudiante = Auth::user()->estudiante;
        
        // 1. Verificar si ya tiene reserva para esa clase y fecha
        $existe = Reserva::where('estudiante_id', $estudiante->id)
                         ->where('horario_actividad_id', $horarioId)
                         ->whereDate('fecha_reserva', $fecha)
                         ->exists();

        if ($existe) {
            $this->dispatch('swal', title: 'Ya tienes una reserva', text: 'Ya estás inscrito en esta clase.', icon: 'warning');
            return;
        }

        // 2. Verificar Cupo
        $horario = HorarioActividad::with('actividad')->find($horarioId);
        $reservasActuales = Reserva::where('horario_actividad_id', $horarioId)
                                   ->whereDate('fecha_reserva', $fecha)
                                   ->count();

        if ($reservasActuales >= $horario->actividad->cupo_maximo) {
            $this->dispatch('swal', title: 'Clase Llena', text: 'Lo sentimos, no quedan cupos disponibles.', icon: 'error');
            return;
        }

        // 3. Crear Reserva
        Reserva::create([
            'estudiante_id' => $estudiante->id,
            'horario_actividad_id' => $horarioId,
            'fecha_reserva' => $fecha,
            'estado' => 'reservado'
        ]);

        $this->dispatch('swal', title: '¡Reserva Exitosa!', icon: 'success');
    }

    public function cancelar($reservaId)
    {
        // Solo se puede cancelar una reserva propia: el ID llega desde el
        // cliente y no es confiable por sí solo.
        $reserva = Reserva::where('id', $reservaId)
            ->where('estudiante_id', Auth::user()->estudiante->id)
            ->first();

        if (! $reserva) {
            $this->dispatch('swal', title: 'Reserva no encontrada', icon: 'error');

            return;
        }

        $reserva->delete();
        $this->dispatch('swal', title: 'Reserva cancelada', icon: 'success');
    }

public function render()
    {
        $estudiante = Auth::user()->estudiante;
        
        // --- 1. VALIDACIÓN DE INSCRIPCIÓN ---
        $estaInscrito = false;

        // Obtenemos el nombre del semestre actual configurado en el sistema
        $semestreActualNombre = SemestreElegido::latest()->value('semestre_elegido');
        
        if ($estudiante && $semestreActualNombre) {
            // Buscamos el ID del semestre
            $semestreActual = Semestre::where('semestre', $semestreActualNombre)->first();

            if ($semestreActual) {
                // Verificamos si existe la inscripción con estado 'inscrito'
                $estaInscrito = Inscripcion::where('estudiante_id', $estudiante->id)
                    ->where('semestre_id', $semestreActual->id)
                    ->where('estado', 'inscrito') // <--- CLAVE: Solo 'inscrito'
                    ->exists();
            }
        }

        // Si NO está inscrito, retornamos la vista vacía inmediatamente para proteger datos
        if (!$estaInscrito) {
            return view('livewire.mod-estudiante.reservas.mis-reservas', [
                'misReservas' => [],
                'calendario' => [],
                'estaInscrito' => false // Variable para mostrar alerta en Blade
            ])->layout('layouts.app');
        }

        // --- 2. SI ESTÁ INSCRITO, CARGAMOS TODO EL CONTENIDO ---
        
        // A. MIS RESERVAS
        $misReservas = Reserva::with(['horario.actividad'])
            ->where('estudiante_id', $estudiante->id)
            ->whereDate('fecha_reserva', '>=', Carbon::today())
            ->orderBy('fecha_reserva')
            ->get();

        // B. CALENDARIO
        $calendario = [];
        $hoy = Carbon::today();

        for ($i = 0; $i < 7; $i++) { 
            $fecha = $hoy->copy()->addDays($i);
            $diaSemana = $fecha->dayOfWeekIso;

            $horarios = HorarioActividad::with('actividad')
                ->where('dia_semana', $diaSemana)
                ->whereHas('actividad', fn($q) => $q->where('is_active', true))
                ->orderBy('hora_inicio')
                ->get()
                ->map(function($horario) use ($fecha, $estudiante) {
                    // (Tu lógica de cupos se mantiene igual)
                    $ocupados = Reserva::where('horario_actividad_id', $horario->id)
                        ->whereDate('fecha_reserva', $fecha)->count();
                    
                    $reservadoPorMi = Reserva::where('horario_actividad_id', $horario->id)
                        ->whereDate('fecha_reserva', $fecha)
                        ->where('estudiante_id', $estudiante->id)->exists();

                    $horario->cupos_libres = $horario->actividad->cupo_maximo - $ocupados;
                    $horario->reservado_por_mi = $reservadoPorMi;
                    $horario->fecha_especifica = $fecha->format('Y-m-d');
                    return $horario;
                });

            $calendario[] = [
                'fecha' => $fecha,
                'dia_nombre' => $fecha->locale('es')->isoFormat('dddd D [de] MMMM'),
                'clases' => $horarios
            ];
        }

        return view('livewire.mod-estudiante.reservas.mis-reservas', [
            'misReservas' => $misReservas,
            'calendario' => $calendario,
            'estaInscrito' => true // Confirmamos que puede ver
        ])->layout('layouts.app');
    }
}