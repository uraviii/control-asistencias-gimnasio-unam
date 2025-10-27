<div class="w-full mx-auto p-6 bg-white rounded-xl shadow-xl border-t-4 border-blue-600">

    <div wire:loading wire:target="downloadPdf" class="fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-50 transition-opacity duration-300">
        <div class="bg-white p-8 rounded-lg shadow-xl text-center">
            <div class="animate-spin rounded-full h-12 w-12 border-t-4 border-blue-600 mx-auto"></div>
            <p class="mt-4 text-lg font-medium text-gray-700">Generando PDF</p>
            <p class="text-sm text-gray-500">Por favor espera, esto puede tardar un momento...</p>
        </div>
    </div>

    <div class="flex justify-between items-center mb-6 pb-6 border-b border-gray-200">
        <div>
            <h1 class="text-3xl font-semibold text-gray-900">Reporte de Asistencias</h1>
            <p class="mt-1 text-sm text-gray-500">Filtra, visualiza y exporta el historial de movimientos.</p>
        </div>
        <div class="flex items-center gap-x-3">
            <button wire:click="resetFilters" 
                    class="inline-flex items-center gap-x-2 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg shadow-sm hover:bg-gray-200 transition duration-300 font-medium text-sm">
                <i class="fas fa-sync-alt"></i>
                Resetear Filtros
            </button>
            <button wire:click="downloadPdf" 
                    class="inline-flex items-center gap-x-2 px-5 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg shadow-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-300 transform hover:scale-105 font-medium">
                <i class="fas fa-file-pdf"></i>
                Generar PDF
            </button>
        </div>
    </div>

    <div class="mb-6">
        <div class="flex items-center gap-x-3 mb-4">
            <h3 class="text-xl font-semibold text-gray-800">Filtros del Reporte</h3>
            <div wire:loading.delay wire:target="search, perEstudiante, perEscuela, perSemestre, fechaFiltro, rangoFechas.inicio, rangoFechas.fin, tipoMovimiento" class="text-blue-600">
                <i class="fas fa-spinner fa-spin text-lg"></i>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1 text-gray-600">Búsqueda General</label>
                <div class="absolute inset-y-0 left-0 pl-3 pt-7 flex items-center pointer-events-none">
                    <i class="fas fa-search text-gray-400"></i>
                </div>
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Buscar por nombre, apellido, DNI, código..."
                       class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1 text-gray-600">Estudiante</label>
                <select wire:model.live="perEstudiante" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Todos</option>
                    @foreach($estudiantes as $est)
                        <option value="{{ $est->id }}">{{ $est->nombre }} {{ $est->apellido }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1 text-gray-600">Escuela</label>
                <select wire:model.live="perEscuela" class="w-full ...">
                    <option value="">Todas</option>
                    @foreach($escuelas as $esc)
                        <option value="{{ $esc->id }}">{{ $esc->escuela }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1 text-gray-600">Semestre</label>
                <select wire:model.live="perSemestre" class="w-full ...">
                    <option value="">Todos</option>
                    @foreach($semestres as $sem)
                        <option value="{{ $sem->id }}">{{ $sem->semestre }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1 text-gray-600">Tipo</label>
                <select wire:model.live="tipoMovimiento" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Todos</option>
                    <option value="entrada">Entrada</option>
                    <option value="salida">Salida</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1 text-gray-600">Fecha específica</label>
                <input type="date" wire:model.live="fechaFiltro" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1 text-gray-600">Rango de fechas</label>
                <div class="flex gap-2">
                    <input type="date" wire:model.live="rangoFechas.inicio" 
                           class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <input type="date" wire:model.live="rangoFechas.fin" 
                           class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
        </div>
    </div>

    <div wire:key="reporte-tabla" class="overflow-hidden rounded-lg border border-gray-200 shadow-sm transition-opacity duration-300" 
         wire:loading.class.delay="opacity-50"
         wire:target="search, perEstudiante, perEscuela, perSemestre, fechaFiltro, rangoFechas.inicio, rangoFechas.fin, perPage, resetFilters">
        
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estudiante</th>
                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Semestre</th>
                    <th class="py-3 px-4 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo</th>
                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha y Hora</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200"> 
                @forelse($movimientos as $mov)
                    <tr wire:key="mov-{{ $mov->id }}" class="odd:bg-white even:bg-gray-50 hover:bg-blue-50 transition duration-150">
                        <td class="py-3 px-4 text-sm text-gray-700">{{ $loop->iteration }}</td>
                        
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-x-3">
                                <div class="flex-shrink-0 w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-semibold text-sm">
                                    {{ $mov->estudiante->initials ?? '??' }}
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $mov->estudiante->nombre }} {{ $mov->estudiante->apellido }}</div>
                                    <div class="text-xs text-gray-500">{{ $mov->estudiante->escuela_profesional }}</div>
                                </div>
                            </div>
                        </td>

                        <td class="py-3 px-4 text-sm text-gray-700">
                            {{ $mov->semestre->semestre ?? 'N/A' }}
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

                        <td class="py-3 px-4 text-sm text-gray-700">
                            @if($mov->fecha_hora)
                                <div>{{ $mov->fecha_hora->format('d/m/Y') }}</div>
                                <div class="text-xs text-gray-500">{{ $mov->fecha_hora->format('h:i:s A') }}</div>
                            @else
                                <span class="text-xs text-gray-400">Sin fecha</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="text-center py-12 text-gray-500">
                                <i class="fas fa-ghost fa-3x mb-4 opacity-75"></i>
                                <h3 class="text-lg font-medium text-gray-700">Sin registros</h3>
                                <p class="text-sm">No se encontraron movimientos que coincidan con los filtros aplicados.</p>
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