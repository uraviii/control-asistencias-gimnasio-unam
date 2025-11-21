<div class="w-full mx-auto p-6 bg-white rounded-xl shadow-xl border-t-4 border-green-600">
    
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-semibold text-gray-900">Asignación de Rutinas</h1>
            <p class="mt-1 text-sm text-gray-500">Asigna planes de entrenamiento a los estudiantes.</p>
        </div>
        <button wire:click="openModal" class="inline-flex items-center gap-x-2 px-5 py-2.5 bg-green-600 text-white rounded-lg shadow hover:bg-green-700 transition">
            <i class="fas fa-user-plus"></i> Asignar Rutina
        </button>
    </div>

    <!-- Buscador de la Tabla -->
    <div class="mb-4 max-w-md relative">
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <i class="fas fa-search text-gray-400"></i>
        </div>
        <input type="text" wire:model.live.debounce.300ms="searchAsignacion" placeholder="Buscar estudiante con rutina..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500">
    </div>

    <!-- Tabla de Asignaciones Activas -->
    <div class="overflow-hidden rounded-lg border border-gray-200 shadow-sm">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase">Estudiante</th>
                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase">Rutina Asignada</th>
                    <th class="py-3 px-4 text-center text-xs font-medium text-gray-500 uppercase">Fecha Inicio</th>
                    <th class="py-3 px-4 text-center text-xs font-medium text-gray-500 uppercase">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($asignaciones as $asig)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-3">
                                <div class="h-8 w-8 rounded-full bg-green-100 text-green-700 flex items-center justify-center text-xs font-bold">
                                    {{ $asig->estudiante->initials }}
                                </div>
                                <div>
                                    <div class="font-medium text-gray-900">{{ $asig->estudiante->nombre }} {{ $asig->estudiante->apellido }}</div>
                                    <div class="text-xs text-gray-500">{{ $asig->estudiante->codigo_estudiante }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 px-4">
                            <span class="font-semibold text-gray-800">{{ $asig->rutina->nombre }}</span>
                            <span class="block text-xs text-gray-500">x {{ $asig->rutina->detalles()->count() }} ejercicios</span>
                        </td>
                        <td class="py-3 px-4 text-center text-sm text-gray-600">
                            {{ $asig->fecha_inicio->format('d/m/Y') }}
                            <br><span class="text-xs text-gray-400">{{ $asig->fecha_inicio->diffForHumans() }}</span>
                        </td>
                        <td class="py-3 px-4 text-center">
                            <button wire:click="desasignar({{ $asig->id }})" 
                                    wire:confirm="¿Finalizar esta rutina para el estudiante?"
                                    class="text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 px-3 py-1 rounded text-xs font-medium transition">
                                Finalizar
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center py-10 text-gray-500">No hay rutinas asignadas activas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $asignaciones->links() }}</div>

    <!-- Modal de Asignación -->
    @if($isModalOpen)
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 z-50 flex items-center justify-center p-4 transition-opacity">
            <div class="bg-white p-6 rounded-xl shadow-2xl w-full max-w-lg transform transition-all scale-100">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold text-gray-800">Nueva Asignación</h2>
                    <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
                </div>

                <div class="space-y-4">
                    <!-- 1. Buscador de Estudiante -->
                    <div class="relative">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Buscar Estudiante</label>
                        <input type="text" wire:model.live.debounce.300ms="searchEstudiante" 
                               placeholder="Escribe nombre o DNI..." 
                               class="w-full border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500">
                        
                        <!-- Resultados desplegables -->
                        @if(strlen($searchEstudiante) >= 3)
                            <div class="absolute z-10 w-full bg-white border border-gray-200 rounded-lg shadow-lg mt-1 max-h-48 overflow-y-auto">
                                @forelse($estudiantesEncontrados as $est)
                                    <div wire:click="selectEstudiante({{ $est->id }}, '{{ $est->nombre }} {{ $est->apellido }}')" 
                                         class="px-4 py-2 hover:bg-green-50 cursor-pointer flex justify-between items-center">
                                        <div>
                                            <div class="font-medium text-sm">{{ $est->nombre }} {{ $est->apellido }}</div>
                                            <div class="text-xs text-gray-500">{{ $est->codigo_estudiante }}</div>
                                        </div>
                                        @if($selectedEstudianteId == $est->id)
                                            <i class="fas fa-check text-green-600"></i>
                                        @endif
                                    </div>
                                @empty
                                    <div class="px-4 py-2 text-sm text-gray-500">No se encontraron estudiantes.</div>
                                @endforelse
                            </div>
                        @endif
                        @error('selectedEstudianteId') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- 2. Selector de Rutina -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Seleccionar Rutina</label>
                        <select wire:model="selectedRutinaId" class="w-full border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500">
                            <option value="">-- Elige una rutina --</option>
                            @foreach($rutinas as $rut)
                                <option value="{{ $rut->id }}">{{ $rut->nombre }}</option>
                            @endforeach
                        </select>
                        @error('selectedRutinaId') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- 3. Fecha Inicio -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Fecha de Inicio</label>
                        <input type="date" wire:model="fecha_inicio" class="w-full border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500">
                    </div>

                    <!-- Botón Guardar -->
                    <div class="flex justify-end pt-4">
                        <button wire:click="asignar" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 shadow font-medium">
                            Confirmar Asignación
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <script>
        window.addEventListener('swal', event => { Swal.fire({ title: event.detail.title, icon: event.detail.icon, timer: 1500, showConfirmButton: false }); });
    </script>
</div>