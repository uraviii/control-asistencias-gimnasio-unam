<div class="w-full mx-auto p-6 bg-white rounded-xl shadow-xl border-t-4 border-blue-600">
    
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-semibold text-gray-900">Lista de Asistencias</h1>
            <p class="mt-1 text-sm text-gray-500">Historial de entradas y salidas de estudiantes.</p>
        </div>
        <div>
            </div>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
        <div class="md:col-span-2 relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fas fa-search text-gray-400"></i>
            </div>
            <input
                type="text"
                wire:model.live.debounce.300ms="search"
                placeholder="Buscar por nombre, apellido, DNI o código..."
                class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            >
        </div>
        
        <select wire:model.live="tipoMovimiento" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">Todos los Tipos</option>
            <option value="entrada">Solo Entradas</option>
            <option value="salida">Solo Salidas</option>
        </select>
        
        <select wire:model.live="perSemestre" class="px-4 py-2 border ...">
            <option value="">Todos los Semestres</option>
            @foreach($semestres as $semestre) 
                <option value="{{ $semestre->id }}">{{ $semestre->semestre }}</option>
            @endforeach
        </select>
    </div>

    <div class="flex justify-between items-center mb-4 gap-4">
        <div class="flex items-center gap-x-2">
            <label for="fechaInicio" class="text-sm font-medium text-gray-700">Desde:</label>
            <input type="date" id="fechaInicio" wire:model.live="fechaInicio" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            
            <label for="fechaFin" class="text-sm font-medium text-gray-700">Hasta:</label>
            <input type="date" id="fechaFin" wire:model.live="fechaFin" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="flex items-center gap-x-3">
            <div wire:loading wire:target="search, tipoMovimiento, perSemestre, fechaInicio, fechaFin, perPage" class="text-blue-600">
                <i class="fas fa-spinner fa-spin text-lg"></i>
            </div>
            <select wire:model.live="perPage" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
            </select>
        </div>
    </div>


    <div wire:key="usuarios-table" class="overflow-hidden rounded-lg border border-gray-200 shadow-sm transition-opacity duration-300" wire:loading.class="opacity-50">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estudiante</th>
                    <th class="py-3 px-4 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo</th>
                    <th class="py-3 px-4 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha y Hora</th>
                    <th class="py-3 px-4 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Semestre</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200"> 
                @forelse($movimientos as $mov)
                    <tr wire:key="movimiento-{{ $mov->id }}" class="odd:bg-white even:bg-gray-50 hover:bg-blue-50 transition duration-150">
                        
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-x-3">
                                <div class="flex-shrink-0 w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-semibold text-sm">
                                    {{-- Asumiendo que Estudiante tiene el accesor 'initials' --}}
                                    {{ $mov->estudiante->initials ?? '??' }}
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $mov->estudiante->nombre }} {{ $mov->estudiante->apellido }}</div>
                                    <div class="text-xs text-gray-500 font-mono">{{ $mov->estudiante->codigo_estudiante }}</div>
                                </div>
                            </div>
                        </td>
                        
                        <td class="py-3 px-4 text-center">
                            @if ($mov->tipo === 'entrada')
                                <span class="inline-flex items-center gap-x-1.5 rounded-full bg-green-100 px-3 py-0.5 text-xs font-medium text-green-800">
                                    <i class="fas fa-arrow-right-to-bracket"></i>
                                    Entrada
                                </span>
                            @else
                                <span class="inline-flex items-center gap-x-1.5 rounded-full bg-red-100 px-3 py-0.5 text-xs font-medium text-red-800">
                                    <i class="fas fa-arrow-right-from-bracket"></i>
                                    Salida
                                </span>
                            @endif
                        </td>

                        <td class="py-3 px-4 text-center text-sm text-gray-700">
                            @if($mov->fecha_hora)
                                <div>{{ \Carbon\Carbon::parse($mov->fecha_hora)->format('d/m/Y') }}</div>
                                <div class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($mov->fecha_hora)->format('h:i:s A') }}</div>
                            @else
                                N/A
                            @endif
                        </td>
                        
                        <td class="py-3 px-4 text-center text-sm text-gray-700">
                            {{ $mov->semestre->semestre ?? 'N/A' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4"> <div class="text-center py-12 text-gray-500">
                                <i class="fas fa-ghost fa-3x mb-4 opacity-75"></i>
                                <h3 class="text-lg font-medium text-gray-700">Sin registros</h3>
                                <p class="text-sm">No se encontraron asistencias que coincidan con los filtros.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-8">
        {{ $movimientos->links() }}
    </div>
</div>