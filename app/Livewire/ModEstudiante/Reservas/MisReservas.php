<?php

namespace App\Livewire\ModEstudiante\Reservas;

use Livewire\Component;
use App\Models\HorarioActividad;
use App\Models\Reserva;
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
        $estudianteId = Auth::user()->estudiante->id;
        
        // A. OBTENER MIS RESERVAS ACTIVAS (Sin cambios)
        $misReservas = Reserva::with(['horario.actividad'])
                        ->where('estudiante_id', $estudianteId)
                        ->whereDate('fecha_reserva', '>=', Carbon::today())
                        ->orderBy('fecha_reserva')
                        ->get();

        // B. GENERAR CALENDARIO (MODIFICADO)
        $calendario = [];
        $hoy = Carbon::today();

        // CAMBIO 1: Aumentar el rango a 7 días (o los que quieras)
        for ($i = 0; $i < 7; $i++) { 
            $fecha = $hoy->copy()->addDays($i);
            $diaSemana = $fecha->dayOfWeekIso; // 1=Lunes, 7=Domingo

            // Buscar horarios
            $horarios = HorarioActividad::with('actividad')
                        ->where('dia_semana', $diaSemana)
                        ->whereHas('actividad', function($q){ $q->where('is_active', true); })
                        ->orderBy('hora_inicio')
                        ->get()
                        ->map(function($horario) use ($fecha, $estudianteId) {
                            // Calcular cupos (Lógica igual)
                            $ocupados = Reserva::where('horario_actividad_id', $horario->id)
                                               ->whereDate('fecha_reserva', $fecha)
                                               ->count();
                            
                            $reservadoPorMi = Reserva::where('horario_actividad_id', $horario->id)
                                               ->whereDate('fecha_reserva', $fecha)
                                               ->where('estudiante_id', $estudianteId)
                                               ->exists();

                            $horario->cupos_libres = $horario->actividad->cupo_maximo - $ocupados;
                            $horario->reservado_por_mi = $reservadoPorMi;
                            $horario->fecha_especifica = $fecha->format('Y-m-d');
                            
                            return $horario;
                        });

            // CAMBIO 2: Quitamos el 'if ($horarios->isNotEmpty())' 
            // Agregamos el día al calendario SIEMPRE, tenga clases o no.
            $calendario[] = [
                'fecha' => $fecha,
                'dia_nombre' => $fecha->locale('es')->isoFormat('dddd D [de] MMMM'),
                'clases' => $horarios // Esto puede estar vacío, y lo manejaremos en el Blade
            ];
        }

        return view('livewire.mod-estudiante.reservas.mis-reservas', [
            'misReservas' => $misReservas,
            'calendario' => $calendario
        ])->layout('layouts.app');
    }
}