{{-- ================================================== --}}
{{-- MODAL DE BUSQUEDA E INSCRIPCIÓN (Alpine Style)     --}}
{{-- ================================================== --}}

<div 
    x-data="{ show: @entangle('showModal') }"
    x-show="show"
    x-on:keydown.escape.window="show = false"
    x-transition:enter="ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-50 flex items-center justify-center p-4"
    style="display: none;" 
>
    {{-- Fondo oscuro --}}
    <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" @click="show = false"></div>

    {{-- Contenido del Modal --}}
    <div 
        x-show="show"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        class="relative bg-white rounded-lg shadow-xl w-full max-w-lg overflow-hidden border-t-4 border-green-500"
        @click.outside="show = false"
    >
        {{-- Header --}}
        <div class="px-6 py-4 border-b flex justify-between items-center bg-gray-50">
            <h3 class="text-lg font-bold text-gray-900">Inscribir Estudiante</h3>
            <button @click="show = false" class="text-gray-400 hover:text-gray-600 text-2xl leading-none">&times;</button>
        </div>

        <div class="p-6">
            
            {{-- Input de Búsqueda --}}
            <div class="relative" x-data x-effect="if(show) $nextTick(() => $refs.searchInput.focus())">
                <label class="block text-sm font-medium mb-1 text-gray-700">Buscar alumno (Mín. 3 letras):</label>
                <div class="relative">
                    <input 
                        x-ref="searchInput"
                        type="text" 
                        wire:model.live.debounce.300ms="searchModal"
                        placeholder="Escribe nombre o DNI..." 
                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 shadow-sm"
                    >
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                </div>
            </div>

            {{-- Resultados de Búsqueda --}}
            <div class="mt-4">
                @if(strlen($searchModal) >= 3)
                    <div class="border rounded-lg shadow-inner bg-gray-50 max-h-60 overflow-y-auto">
                        @forelse($estudiantesParaInscribir as $est)
                            <div wire:click="inscribirEstudiante({{ $est->id }})" 
                                 class="px-4 py-3 border-b last:border-b-0 hover:bg-green-50 cursor-pointer flex justify-between items-center transition group">
                                <div>
                                    <p class="font-semibold text-gray-800 group-hover:text-green-700">
                                        {{ $est->apellido }}, {{ $est->nombre }}
                                    </p>
                                    <p class="text-xs text-gray-500">DNI: {{ $est->dni }} | {{ $est->codigo_estudiante }}</p>
                                </div>
                                <button class="text-xs bg-green-600 text-white px-3 py-1 rounded-full hover:bg-green-700 transition shadow-sm">
                                    Seleccionar
                                </button>
                            </div>
                        @empty
                            <div class="p-4 text-center text-gray-500 text-sm">
                                <p>No se encontraron estudiantes o ya están inscritos.</p>
                            </div>
                        @endforelse
                    </div>
                @else
                    <div class="text-center py-6 text-gray-400 text-sm">
                        <i class="fas fa-keyboard mb-2 text-2xl"></i>
                        <p>Escribe para empezar a buscar...</p>
                    </div>
                @endif
            </div>

        </div>

        {{-- Footer --}}
        <div class="bg-gray-50 px-6 py-3 flex justify-end">
            <button @click="show = false" class="px-4 py-2 bg-white border border-gray-300 rounded-md text-gray-700 hover:bg-gray-100 text-sm">
                Cerrar
            </button>
        </div>
    </div>
</div>