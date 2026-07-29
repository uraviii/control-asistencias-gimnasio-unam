<?php

namespace App\Livewire\Asistencias;

use Livewire\Component;
use App\Models\Estudiante;
use App\Models\MovimientoAsistencia;
use App\Models\SemestreElegido;
use App\Models\Semestre;
use Carbon\Carbon;

class AsistenciasRegistro extends Component
{
    public $entrada = '';
    public $successMessage = false;
    public $lastStudentName = '';
    public $lastStatus = ''; // 'entrada' o 'salida'
    public $lastTime = '';

    public function submit()
    {
        $this->validate([
            'entrada' => 'required|string|max:20',
        ]);

        $estudiante = Estudiante::where('dni', $this->entrada)
                                ->orWhere('codigo_estudiante', $this->entrada)
                                ->first();

        if (!$estudiante) {
            // Despacha un evento "toast" de SweetAlert (¡Mejor que session!)
            $this->dispatch('swal', [
                'icon' => 'error',
                'title' => 'Error',
                'text' => 'Estudiante no encontrado. Verifica el DNI o Código.'
            ]);
            $this->entrada = ''; // Limpia el input
            return;
        }

        $semestreNombre = SemestreElegido::latest()->first()?->semestre_elegido;
        $semestreActual = Semestre::where('semestre', $semestreNombre)->first();
        $semestreIdParaGuardar = $semestreActual?->id;

        if (!$semestreIdParaGuardar) {
             // Opcional: Manejar el caso donde el semestre elegido no existe en la tabla semestres
             $this->dispatch('swal', [
                'icon' => 'warning',
                'title' => 'Advertencia',
                'text' => 'El semestre académico actual no está configurado correctamente.'
             ]);
             // Puedes decidir si continuar (guardando null) o detenerte aquí
             // return; 
        }

        // Lógica para determinar si es entrada o salida
        $ultimoMovimiento = MovimientoAsistencia::where('estudiante_id', $estudiante->id)
                            ->whereDate('fecha_hora', Carbon::today())
                            ->latest('fecha_hora')
                            ->latest('id') // desempate: si dos marcas caen en el mismo segundo, gana la más reciente
                            ->first();

        $tipo = 'entrada';
        if ($ultimoMovimiento && $ultimoMovimiento->tipo === 'entrada') {
            $tipo = 'salida';
        }

        $now = Carbon::now();

        MovimientoAsistencia::create([
            'estudiante_id' => $estudiante->id,
            'fecha_hora' => $now,
            'tipo' => $tipo,
            'semestre_id' => $semestreIdParaGuardar,
        ]);

        // MEJORA: Guardamos el estado para mostrar la tarjeta de éxito
        $this->successMessage = true;
        $this->lastStudentName = $estudiante->nombre;
        $this->lastStatus = $tipo;
        $this->lastTime = $now->format('h:i:s A');
        $this->entrada = '';
    }

    /**
     * Resetea el formulario para el siguiente estudiante.
     * Se puede llamar con wire:click o wire:poll.
     */
    public function resetForm()
    {
        $this->successMessage = false;
        $this->lastStudentName = '';
        $this->lastStatus = '';
        $this->lastTime = '';
    }

    public function render()
    {
        return view('livewire.asistencias.asistencias-registro');
    }
}