<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use Illuminate\Support\Facades\Auth;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        // NUEVO
        $user = Auth::user();
        $defaultRouteName = 'dashboard';
        if ($user && $user->esEstudiante()) {
            $defaultRouteName = 'portal.dashboard'; // Ruta para Estudiantes
        }
        // FIN


        $this->redirectIntended(default: route($defaultRouteName, absolute: false), navigate: true);
        
    }
}; ?>

<div class="flex flex-col items-center min-h-screen pt-6 sm:pt-0 bg-gradient-to-br from-blue-100 via-white to-blue-50"> 

    <!-- Logo UNAM -->
    <div class="mb-6">
        <a href="/" wire:navigate>
            <!-- Asegúrate de que la ruta a tu logo sea correcta -->
            <img src="{{ asset('img/UNAM.png') }}" alt="Logo UNAM" class="h-20 w-auto"> 
        </a>
    </div>

    <!-- 
      MEJORA: La Tarjeta del Formulario 
      - Fondo blanco, bordes redondeados, sombra pronunciada.
      - Padding generoso.
    -->
    <div class="w-full sm:max-w-md px-8 py-10 bg-white shadow-xl overflow-hidden sm:rounded-2xl border-t-4 border-blue-600">

        <!-- Título -->
        <h2 class="text-2xl font-bold text-center text-gray-800 mb-8">
            Iniciar Sesión
        </h2>

        <!-- Session Status (sin cambios) -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form wire:submit="login" class="space-y-6">
            <!-- Email Address -->
            <div>
                <x-input-label for="email" value="Correo Electrónico" class="text-gray-700"/>
                <x-text-input wire:model="form.email" id="email" 
                              class="block mt-1 w-full px-4 py-3 border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50" 
                              type="email" name="email" required autofocus autocomplete="username" 
                              placeholder="tu.correo@ejemplo.com"/>
                <x-input-error :messages="$errors->get('form.email')" class="mt-2 text-sm text-red-600" />
            </div>

            <!-- Password -->
            <div>
                <x-input-label for="password" value="Contraseña" class="text-gray-700"/>
                <x-text-input wire:model="form.password" id="password" 
                              class="block mt-1 w-full px-4 py-3 border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                              type="password" name="password" required autocomplete="current-password"
                              placeholder="••••••••"/>
                <x-input-error :messages="$errors->get('form.password')" class="mt-2 text-sm text-red-600" />
            </div>

            <!-- Remember Me & Forgot Password -->
            <div class="flex items-center justify-between mt-4">
                <label for="remember" class="inline-flex items-center">
                    <input wire:model="form.remember" id="remember" type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" name="remember">
                    <span class="ms-2 text-sm text-gray-600">Recordarme</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="underline text-sm text-blue-600 hover:text-blue-800 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500" 
                       href="{{ route('password.request') }}" wire:navigate>
                        ¿Olvidaste tu contraseña?
                    </a>
                @endif
            </div>

            <!-- Botón de Login -->
            <div class="mt-6">
                <!-- 
                  MEJORA: Botón Primario Estilizado 
                  - Usamos el componente x-primary-button pero le añadimos clases
                    para hacerlo más grande, con gradiente y efectos.
                -->
                <x-primary-button class="w-full justify-center py-3 px-4 
                                         bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 
                                         text-white font-semibold rounded-lg shadow-md
                                         focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500
                                         transition duration-300 transform hover:scale-105">
                    {{ __('Log in') }}
                </x-primary-button>
            </div>
            
            <!-- (Opcional) Link a Registro si lo tienes -->
            {{-- <div class="mt-6 text-center">
                <p class="text-sm text-gray-600">
                    ¿No tienes cuenta? 
                    <a href="{{ route('register') }}" wire:navigate class="font-medium text-blue-600 hover:text-blue-500">
                        Regístrate aquí
                    </a>
                </p>
            </div> --}}
            
        </form>
    </div>
</div>