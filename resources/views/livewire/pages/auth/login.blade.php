<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use Illuminate\Support\Facades\Auth;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    public function login(): void
    {
        $this->validate();
        $this->form->authenticate();
        Session::regenerate();

        // Redirección según Rol
        $user = Auth::user();
        $route = ($user && $user->esEstudiante()) ? 'portal.dashboard' : 'dashboard';

        $this->redirectIntended(default: route($route, absolute: false), navigate: true);
    }
}; ?>

<div>
    {{-- 
        1. CAPA DE FONDO (Fixed & Z-0)
        Cambiamos '-z-10' a 'z-0' para que no quede detrás del color del body.
    --}}
    <div class="fixed inset-0 z-0">
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('img/fondo7.png') }}');"></div>
        <div class="absolute inset-0 bg-black/60"></div> {{-- Overlay oscuro --}}
    </div>

    {{-- 
        2. CONTENEDOR PRINCIPAL
        Agregamos 'relative z-10' para asegurar que el formulario flote ENCIMA de la imagen.
    --}}
    <main class="relative z-10 min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">

        {{-- LOGO --}}
        {{-- <div class="mb-8 transition-transform hover:scale-105 duration-300">
            <a href="/" wire:navigate aria-label="Ir al inicio">
                <img src="{{ asset('img/GYM.png') }}" alt="Logo UNAM" class="h-28 w-auto drop-shadow-2xl">
            </a>
        </div> --}}

        {{-- TARJETA DEL FORMULARIO --}}
        <div class="w-full sm:max-w-md px-8 py-10 bg-white/95 backdrop-blur-md shadow-2xl overflow-hidden sm:rounded-2xl border-t-4 border-blue-600">
            
            <h2 class="text-2xl font-bold text-center text-gray-800 mb-8">
                Bienvenido de nuevo
            </h2>

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form wire:submit="login" class="space-y-6">
                
                {{-- Email --}}
                <div>
                    <x-input-label for="email" value="Correo Electrónico" class="text-gray-700 font-bold"/>
                    <x-text-input 
                        wire:model="form.email" 
                        id="email" 
                        type="email" 
                        name="email" 
                        required autofocus autocomplete="username"
                        placeholder="ejemplo@unam.edu.pe"
                        class="block mt-1 w-full px-4 py-3 border-gray-300 rounded-lg shadow-sm 
                               focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition-all 
                               text-gray-900 placeholder-gray-400 font-medium" 
                    />
                    <x-input-error :messages="$errors->get('form.email')" class="mt-2 text-sm text-red-600" />
                </div>

                {{-- Contraseña --}}
                <div>
                    <x-input-label for="password" value="Contraseña" class="text-gray-700 font-bold"/>
                    <x-text-input 
                        wire:model="form.password" 
                        id="password" 
                        type="password" 
                        name="password" 
                        required autocomplete="current-password"
                        placeholder="••••••••"
                        class="block mt-1 w-full px-4 py-3 border-gray-300 rounded-lg shadow-sm 
                               focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition-all 
                               text-gray-900 placeholder-gray-400 font-medium"
                    />
                    <x-input-error :messages="$errors->get('form.password')" class="mt-2 text-sm text-red-600" />
                </div>

                {{-- Recordarme & Olvidé contraseña --}}
                <div class="flex items-center justify-between mt-4">
                    <label for="remember" class="inline-flex items-center cursor-pointer select-none group">
                        <input wire:model="form.remember" id="remember" type="checkbox" 
                               class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500 cursor-pointer group-hover:border-blue-400">
                        <span class="ms-2 text-sm text-gray-600 font-medium group-hover:text-gray-800 transition-colors">Recordarme</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="underline text-sm text-blue-600 hover:text-blue-800 font-semibold transition-colors" 
                           href="{{ route('password.request') }}" wire:navigate>
                            ¿Olvidaste tu contraseña?
                        </a>
                    @endif
                </div>

                {{-- Botón Submit --}}
                <div class="mt-6">
                    <button type="submit" 
                            class="w-full justify-center py-3.5 px-4 
                                   bg-gradient-to-r from-blue-600 to-blue-800 hover:from-blue-700 hover:to-blue-900
                                   text-white font-bold text-lg rounded-xl shadow-lg
                                   focus:outline-none focus:ring-4 focus:ring-blue-300
                                   transition-all duration-300 transform hover:-translate-y-1 hover:shadow-2xl">
                        {{ __('Iniciar Sesión') }}
                    </button>
                </div>
            </form>
        </div>

        {{-- FOOTER --}}
        <footer class="mt-8 text-center text-white/90 drop-shadow-md">
            <p class="text-sm font-medium">&copy; {{ date('Y') }} Sistema Gimnasio UNAM</p>
            <p class="text-xs text-white/60">Todos los derechos reservados</p>
        </footer>

    </main>
</div>