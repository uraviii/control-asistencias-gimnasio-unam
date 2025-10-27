<div wire:poll.5s="resetForm" 
     class="w-full max-w-lg transition-all duration-300">

    @if ($successMessage)
        <div class="p-10 bg-white bg-opacity-95 backdrop-blur-md rounded-3xl shadow-2xl border border-green-300 text-center">
            
            <div class="text-center mb-4">
                <i class="fas fa-check-circle text-8xl text-green-500 animate-pulse"></i>
            </div>
            
            <h2 class="text-3xl font-bold text-gray-800 mb-2">
                ¡Hola, {{ $lastStudentName }}!
            </h2>
            
            <p class="text-xl text-gray-600 mb-1">
                Registraste tu
                @if($lastStatus == 'entrada')
                    <span class="font-semibold text-green-600">ENTRADA</span>
                @else
                    <span class="font-semibold text-red-600">SALIDA</span>
                @endif
            </p>
            
            <p class="text-lg text-gray-500 font-mono">
                a las {{ $lastTime }}
            </p>

            <button wire:click="resetForm" class="mt-6 text-sm text-gray-400 hover:text-gray-600">
                Registrar Siguiente &rarr;
            </button>
        </div>

    @else
        <div class="p-10 bg-white bg-opacity-95 backdrop-blur-md rounded-3xl shadow-2xl border border-blue-200">
            
            <div class="text-center mb-6">
                <img src="{{ asset('img/UNAM.png') }}" alt="Logo UNAM" class="h-20 w-auto mx-auto">
                <h2 class="text-3xl font-bold text-center text-gray-800 mt-4">Registro de Asistencia</h2>
            </div>

            {{-- Formulario --}}
            <form wire:submit.prevent="submit" class="space-y-6">
                @csrf
                <div>
                    <label for="entrada" class="block text-base font-medium text-gray-700 mb-2">DNI o Código del Estudiante</label>
                    <input
                        type="password"
                        id="entrada"
                        wire:model="entrada"
                        placeholder="Ingresa tu código o DNI"
                        autocomplete="off"
                        class="w-full px-5 py-4 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none shadow-sm text-gray-800 bg-white text-lg"
                        required
                        autofocus />
                    @error('entrada') 
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> 
                    @enderror
                </div>

                <button type="submit"
                        class="w-full py-4 bg-gradient-to-r from-blue-600 to-blue-800 hover:from-blue-700 hover:to-blue-900 text-white font-semibold text-lg rounded-xl shadow-lg transform transition duration-200 hover:scale-105
                               flex items-center justify-center"
                        wire:loading.attr="disabled"
                        wire:loading.class="opacity-75 bg-gray-400">
                    
                    <svg wire:loading wire:target="submit" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    
                    <span wire:loading.remove wire:target="submit">Registrar Asistencia</span>
                    <span wire:loading wire:target="submit">Procesando...</span>
                </button>
            </form>
        </div>
    @endif
</div>