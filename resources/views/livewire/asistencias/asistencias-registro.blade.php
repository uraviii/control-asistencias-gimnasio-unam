<div class="w-full max-w-lg transition-all duration-300">

    {{-- ========================================================= --}}
    {{-- ESTADO 1: PANTALLA DE BLOQUEO (Kiosco Cerrado)            --}}
    {{-- ========================================================= --}}
    @if($registroBloqueado)
        <div class="bg-white/90 backdrop-blur-md p-10 rounded-3xl shadow-2xl border-t-8 border-blue-600 text-center animate-fade-in-down">
            <div class="mb-8 inline-flex items-center justify-center w-28 h-28 rounded-full bg-blue-50 text-blue-600 shadow-inner">
                <i class="fas fa-lock fa-4x"></i>
            </div>
            
            <h2 class="text-3xl font-bold text-gray-800 mb-3">Terminal Bloqueada</h2>
            <p class="text-gray-500 mb-8 text-lg px-4">
                El registro de asistencia requiere autorización de un entrenador para activarse.
            </p>

            <button wire:click="$set('mostrarModalAdmin', true)" 
                class="w-full py-4 px-6 bg-gradient-to-r from-blue-600 to-blue-800 hover:from-blue-700 hover:to-blue-900 text-white font-bold text-lg rounded-xl shadow-lg transform transition hover:scale-[1.02] focus:outline-none focus:ring-4 focus:ring-blue-300">
                <i class="fas fa-user-shield mr-2"></i> Autorizar Acceso
            </button>
        </div>

    @else
        {{-- ========================================================= --}}
        {{-- ESTADO 2: KIOSCO ABIERTO (Formulario Asistencia)          --}}
        {{-- ========================================================= --}}
        
        <div class="relative" wire:poll.5s="resetForm">
            
            {{-- Botón Flotante para Cerrar el Kiosco --}}
            <div class="absolute -top-16 right-0 z-10 flex flex-col items-end">
                @if(session('kiosco_responsable'))
                    <span class="text-xs text-white/80 font-mono mb-1 mr-2 bg-black/30 px-2 py-0.5 rounded">
                        Responsable: {{ session('kiosco_responsable') }}
                    </span>
                @endif
                <button wire:click="bloquearRegistro" 
                    wire:confirm="¿Seguro que deseas cerrar el registro de asistencias?"
                    class="text-white/90 hover:text-white bg-red-600/80 hover:bg-red-600 hover:shadow-xl px-4 py-2 rounded-full text-sm font-semibold transition-all backdrop-blur-sm flex items-center gap-2 shadow-lg border border-red-400">
                    <i class="fas fa-power-off"></i> Cerrar Terminal
                </button>
            </div>

            {{-- Bloque de Éxito o Formulario --}}
            @if ($successMessage)
                <div class="p-10 bg-white bg-opacity-95 backdrop-blur-md rounded-3xl shadow-2xl border-4 border-green-400 text-center animate-fade-in transform scale-100">
                    
                    <div class="text-center mb-6">
                        <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-green-100 mb-4 animate-bounce">
                            <i class="fas fa-check text-5xl text-green-600"></i>
                        </div>
                    </div>
                    
                    <h2 class="text-3xl font-bold text-gray-800 mb-2">
                        ¡Hola, {{ $lastStudentName }}!
                    </h2>
                    
                    <p class="text-2xl text-gray-600 mb-2">
                        Registro Exitoso:
                        @if($lastStatus == 'entrada')
                            <span class="font-bold text-green-600 bg-green-50 px-2 rounded">ENTRADA</span>
                        @else
                            <span class="font-bold text-red-600 bg-red-50 px-2 rounded">SALIDA</span>
                        @endif
                    </p>
                    
                    <p class="text-lg text-gray-400 font-mono mb-8">
                        {{ $lastTime }}
                    </p>

                    <button wire:click="resetForm" class="text-blue-500 hover:text-blue-700 font-semibold transition flex items-center justify-center gap-2 w-full">
                        Siguiente registro <i class="fas fa-arrow-right"></i>
                    </button>
                </div>

            @else
                <div class="p-10 bg-white bg-opacity-95 backdrop-blur-md rounded-3xl shadow-2xl border border-blue-100">
                    
                    <div class="text-center mb-8">
                        <img src="{{ asset('img/UNAM.png') }}" alt="Logo UNAM" class="h-28 w-auto mx-auto drop-shadow-md mb-4 hover:scale-105 transition duration-500">
                        <h2 class="text-3xl font-bold text-center text-gray-800">Registro de Asistencia</h2>
                        <p class="text-gray-400 text-sm mt-1">Ingresa tu código o DNI para continuar</p>
                    </div>

                    {{-- Formulario --}}
                    <form wire:submit.prevent="submit" class="space-y-6">
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-id-card text-gray-400 group-focus-within:text-blue-500 transition-colors text-xl"></i>
                            </div>
                            <input
                                type="number"
                                id="entrada"
                                wire:model="entrada"
                                placeholder="DNI / Código Estudiante"
                                autocomplete="off"
                                class="w-full pl-12 pr-4 py-4 border-2 border-gray-200 rounded-xl focus:ring-0 focus:border-blue-500 outline-none shadow-sm text-gray-900 bg-gray-50 focus:bg-white text-xl font-bold transition-all placeholder-gray-300"
                                required
                                autofocus />
                        </div>
                        
                        @error('entrada') 
                            <div class="bg-red-50 text-red-500 px-4 py-2 rounded-lg text-sm flex items-center gap-2 animate-pulse">
                                <i class="fas fa-exclamation-triangle"></i> {{ $message }}
                            </div>
                        @enderror

                        <button type="submit"
                                class="w-full py-4 bg-gradient-to-br from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 text-white font-bold text-xl rounded-xl shadow-lg transform transition duration-200 hover:translate-y-[-2px] active:translate-y-[1px] flex items-center justify-center gap-3"
                                wire:loading.attr="disabled"
                                wire:loading.class="opacity-75 cursor-wait">
                            
                            <span wire:loading.remove wire:target="submit"><i class="fas fa-fingerprint"></i> Registrar</span>
                            
                            <div wire:loading wire:target="submit" class="flex items-center gap-2">
                                <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Validando...
                            </div>
                        </button>
                    </form>
                </div>
            @endif
        </div>
    @endif

    {{-- ================================================== --}}
    {{-- MODAL DE AUTENTICACIÓN (Alpine Style)              --}}
    {{-- ================================================== --}}
    
    <div 
        x-data="{ show: @entangle('mostrarModalAdmin') }"
        x-show="show"
        x-on:keydown.escape.window="show = false"
        x-cloak 
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
        style="display: none;" 
    >
        {{-- Fondo oscuro con blur --}}
        <div 
            x-show="show"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" 
            @click="show = false"
        ></div>

        {{-- Contenido del Modal --}}
        <div 
            x-show="show"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="relative bg-white rounded-2xl shadow-2xl w-full max-w-sm overflow-hidden border-t-8 border-blue-600"
        >
            {{-- Header --}}
            <div class="px-6 py-4 border-b flex justify-between items-center bg-gray-50">
                <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-shield-alt text-blue-600"></i> Autorización
                </h3>
                <button @click="show = false" class="text-gray-400 hover:text-red-500 text-2xl leading-none transition">&times;</button>
            </div>

            <div class="p-6">
                <div class="text-center mb-6">
                    <p class="text-sm text-gray-500">
                        Ingresa credenciales de administrador o entrenador para habilitar el registro.
                    </p>
                </div>

                <form wire:submit.prevent="verificarCredenciales">
                    
                    {{-- Input Email --}}
                    <div class="mb-4">
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Correo Electrónico</label>
                        <div class="relative">
                            <input 
                                type="email" 
                                wire:model="adminEmail"
                                placeholder="usuario@unam.edu.pe" 
                                class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                            >
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-gray-400"></i>
                            </div>
                        </div>
                        @error('adminEmail') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    {{-- Input Password --}}
                    <div class="mb-6">
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Contraseña</label>
                        <div class="relative">
                            <input 
                                type="password" 
                                wire:model="adminPassword"
                                placeholder="••••••••" 
                                class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                            >
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                        </div>
                        @error('adminPassword') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    {{-- Botones --}}
                    <div class="flex gap-3">
                        <button type="button" @click="show = false" class="flex-1 px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition text-sm font-semibold">
                            Cancelar
                        </button>
                        <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow-md transition text-sm font-bold flex justify-center items-center gap-2">
                            <span>Acceder</span>
                            <i class="fas fa-arrow-right text-xs"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>