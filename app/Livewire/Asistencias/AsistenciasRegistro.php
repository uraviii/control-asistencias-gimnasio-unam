<?php

namespace App\Livewire\Asistencias;

use Livewire\Component;
use App\Models\Estudiante;
use App\Models\MovimientoAsistencia;
use App\Models\SemestreElegido;
use App\Models\Semestre;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AsistenciasRegistro extends Component
{
    // --- VARIABLES ORIGINALES ---
    public $entrada = '';
    public $successMessage = false;
    public $lastStudentName = '';
    public $lastStatus = ''; 
    public $lastTime = '';

    // --- VARIABLES DE SEGURIDAD ---
    public $registroBloqueado = true; 
    public $mostrarModalAdmin = false; // Controla el modal (entangled con Alpine)
    public $adminEmail = '';
    public $adminPassword = '';

    // --- PERSISTENCIA DE ESTADO (NUEVO) ---
    public function mount()
    {
        // Si existe la marca en sesión, iniciamos desbloqueados
        if (session('kiosco_activo', false)) {
            $this->registroBloqueado = false;
        }
    }

    // --- MÉTODOS DE SEGURIDAD ---

    public function solicitarDesbloqueo()
    {
        $this->mostrarModalAdmin = true;
        $this->reset(['adminEmail', 'adminPassword']);
        $this->resetErrorBag();
    }

    public function verificarCredenciales()
    {
        $this->validate([
            'adminEmail' => 'required|email',
            'adminPassword' => 'required',
        ]);

        $credentials = [
            'email' => $this->adminEmail,
            'password' => $this->adminPassword,
            'is_active' => true
        ];

        if (Auth::validate($credentials)) {
            $user = User::where('email', $this->adminEmail)->first();

            if ($user && in_array($user->role_id, [1, 2])) {
                
                // 1. Desbloquear visualmente
                $this->registroBloqueado = false;
                $this->mostrarModalAdmin = false;
                
                // 2. Guardar en sesión para persistir tras F5
                session(['kiosco_activo' => true]);
                session(['kiosco_responsable' => $user->name]);

                $this->reset(['adminEmail', 'adminPassword']);
                
                $this->dispatch('swal', title: 'Terminal Habilitada', icon: 'success', text: 'Responsable: ' . $user->name);
            } else {
                $this->addError('adminEmail', 'No tienes permisos de Entrenador.');
            }
        } else {
            $this->addError('adminEmail', 'Credenciales incorrectas.');
        }
    }

    public function bloquearRegistro()
    {
        // Borramos la sesión y bloqueamos
        session()->forget(['kiosco_activo', 'kiosco_responsable']);
        $this->registroBloqueado = true;
        $this->dispatch('swal', title: 'Terminal Bloqueada', icon: 'info');
    }

    // --- MÉTODOS DE ASISTENCIA (IGUAL QUE ANTES) ---

    public function submit()
    {
        $this->validate(['entrada' => 'required|string|max:20']);

        $estudiante = Estudiante::where('dni', $this->entrada)
                                ->orWhere('codigo_estudiante', $this->entrada)
                                ->first();

        if (!$estudiante) {
            $this->dispatch('swal', ['icon' => 'error', 'title' => 'Error', 'text' => 'Estudiante no encontrado.']);
            $this->entrada = '';
            return;
        }

        $semestreNombre = SemestreElegido::latest()->first()?->semestre_elegido;
        $semestreActual = Semestre::where('semestre', $semestreNombre)->first();
        
        // Si no hay semestre, usamos null o lanzamos error según prefieras
        $semestreId = $semestreActual?->id; 

        $ultimoMovimiento = MovimientoAsistencia::where('estudiante_id', $estudiante->id)
                                    ->whereDate('fecha_hora', Carbon::today())
                                    ->latest('fecha_hora')
                                    ->latest('id') // desempate: si dos marcas caen en el mismo segundo, gana la más reciente
                                    ->first();

        $tipo = ($ultimoMovimiento && $ultimoMovimiento->tipo === 'entrada') ? 'salida' : 'entrada';
        $now = Carbon::now();

        MovimientoAsistencia::create([
            'estudiante_id' => $estudiante->id,
            'fecha_hora' => $now,
            'tipo' => $tipo,
            'semestre_id' => $semestreId,
        ]);

        $this->successMessage = true;
        $this->lastStudentName = $estudiante->nombre;
        $this->lastStatus = $tipo;
        $this->lastTime = $now->format('h:i:s A');
        $this->entrada = '';
    }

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