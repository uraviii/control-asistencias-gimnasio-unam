<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use App\Models\Estudiante;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;

#[Layout('layouts.guest')]
class ActivarCuenta extends Component
{
    // --- Step 1: Verification ---
    #[Validate('required|string|max:20')]
    public $identificador = ''; // DNI o Código

    #[Validate('required|email')] // Añadimos validación de email
    public $email = '';        // Campo para el correo

    // --- Step 2: Password Creation ---
    #[Validate('required|string|min:8|confirmed')]
    public $password = '';
    public $password_confirmation = '';

    // --- State Management ---
    public $estudiante = null;
    public $errorMessage = '';
    public $step = 1;

    /**
     * Step 1: Verify student identifier AND email.
     */
    public function verifyStudent()
    {
        // Validamos ambos campos del primer paso
        $this->validate([
            'identificador' => 'required|string|max:20',
            'email' => 'required|email'
        ]);
        $this->reset(['estudiante', 'errorMessage', 'password', 'password_confirmation']);

        // Buscamos al estudiante por DNI o Código
        $foundEstudiante = Estudiante::where(function($query) {
                                $query->where('dni', $this->identificador)
                                      ->orWhere('codigo_estudiante', $this->identificador);
                            })
                            // ¡Y TAMBIÉN verificamos que el email coincida!
                            ->where('email', $this->email) 
                            ->first();

        if (!$foundEstudiante) {
            $this->errorMessage = 'Datos no coinciden. Verifica tu DNI/Código y Correo Institucional.';
            return;
        }

        if ($foundEstudiante->user_id) {
            $this->errorMessage = 'Esta cuenta ya ha sido activada. Por favor, inicia sesión.';
            return;
        }

        // Éxito: Guardamos el estudiante y pasamos al siguiente paso
        $this->estudiante = $foundEstudiante;
        $this->step = 2;
    }

    /**
     * Step 2: Create the user account (Auto-filled data).
     */
    public function createAccount()
    {
        if (!$this->estudiante) {
            $this->errorMessage = 'Error: Estudiante no verificado.';
            $this->step = 1;
            return;
        }

        // Solo validamos la contraseña
        $this->validate(['password' => 'required|string|min:8|confirmed']);

        // 1. Crear User (Datos automáticos + contraseña)
        $newUser = User::create([
            'name' => $this->estudiante->nombre . ' ' . $this->estudiante->apellido, // Automático
            'email' => $this->estudiante->email,        // Automático (el verificado)
            'password' => Hash::make($this->password), // Del formulario
            'role_id' => 3,                             // Rol Estudiante
            'is_active' => true,                        // Activo por defecto
        ]);

        // 2. Enlazar User a Estudiante
        $this->estudiante->user_id = $newUser->id;
        $this->estudiante->save();

        // 3. Iniciar sesión
        Auth::login($newUser);

        // 4. Redirigir al portal
        return $this->redirectRoute('portal.dashboard', navigate: true);
    }

    public function goBack() { $this->reset(); }

    public function render() { return view('livewire.auth.activar-cuenta'); }
}