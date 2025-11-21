<div class="w-full mx-auto p-6 bg-white rounded-xl shadow-xl border-t-4 border-blue-600">

    {{-- Cabecera --}}
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-semibold text-gray-900">Gestión de Inscripciones</h1>
            <p class="mt-1 text-sm text-gray-500">
                Semestre actual: <span class="font-bold text-blue-600">{{ $semestreActualNombre }}</span>
            </p>
        </div>
        <button wire:click="openModal" class="inline-flex items-center gap-x-2 px-5 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg shadow-lg hover:scale-105 transition transform">
            <i class="fas fa-plus"></i>
            <span class="font-medium">Inscribir Estudiante</span>
        </button>
    </div>

    {{-- Filtros --}}
    <div class="mb-4 flex flex-col xl:flex-row justify-between items-center gap-4">
        {{-- Buscador --}}
        <div class="relative w-full xl:w-1/3">
            <input type="text" wire:model.live.debounce.300ms="searchTable" placeholder="Buscar inscrito..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"><i class="fas fa-search text-gray-400"></i></div>
        </div>
        
        {{-- Selects --}}
        <div class="flex flex-wrap items-center gap-2 w-full xl:w-auto justify-end">
            {{-- Semestre (Filtro Principal) --}}
            <select wire:model.live="semestreSeleccionadoId" class="px-4 py-2 border rounded-lg bg-blue-50 border-blue-200 text-blue-800 font-medium focus:ring-blue-500">
                <option value="">-- Seleccionar Semestre --</option>
                @foreach($semestres as $semestre)
                    <option value="{{ $semestre->id }}">{{ $semestre->semestre }}</option>
                @endforeach
            </select>

            <select wire:model.live="estadoFilter" class="px-3 py-2 border rounded-lg">
                <option value="">Todos Estados</option>
                <option value="inscrito">Inscrito</option>
                <option value="retirado">Retirado</option>
            </select>

            <select wire:model.live="perEscuela" class="px-3 py-2 border rounded-lg max-w-[150px]">
                <option value="">Todas Escuelas</option>
                @foreach($escuelas as $escuela)
                    <option value="{{ $escuela->id }}">{{ $escuela->escuela }}</option>
                @endforeach
            </select>

            <button wire:click="resetFilters" class="p-2 text-gray-500 hover:bg-gray-100 rounded-lg" title="Limpiar filtros"><i class="fas fa-sync-alt"></i></button>
        </div>
    </div>

    {{-- Tabla --}}
    <div class="overflow-hidden rounded-lg border border-gray-200 shadow-sm" wire:loading.class="opacity-50">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase">Estudiante</th>
                    <th class="py-3 px-4 text-center text-xs font-medium text-gray-500 uppercase">DNI</th>
                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase">Escuela</th>
                    <th class="py-3 px-4 text-center text-xs font-medium text-gray-500 uppercase">Estado</th>
                    <th class="py-3 px-4 text-center text-xs font-medium text-gray-500 uppercase">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($inscripciones as $inscripcion)
                    <tr class="hover:bg-blue-50 transition">
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xs font-bold">
                                    {{ substr($inscripcion->estudiante->nombre, 0, 1) }}{{ substr($inscripcion->estudiante->apellido, 0, 1) }}
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $inscripcion->estudiante->apellido }}, {{ $inscripcion->estudiante->nombre }}</div>
                                    <div class="text-xs text-gray-500">{{ $inscripcion->estudiante->codigo_estudiante }}</div>
                                </div>
                            </div> 
                        </td>
                        <td class="py-3 px-4 text-center text-sm font-mono">{{ $inscripcion->estudiante->dni }}</td>
                        <td class="py-3 px-4 text-sm">{{ $inscripcion->estudiante->escuela->escuela ?? '-' }}</td>
                        <td class="py-3 px-4 text-center">
                            <span class="px-2 py-1 text-xs rounded-full {{ $inscripcion->estado == 'inscrito' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ ucfirst($inscripcion->estado) }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-center">
                            <div class="flex justify-center items-center gap-2">
                                {{-- Botón Toggle Estado --}}
                                <button wire:click="cambiarEstadoInscripcion({{ $inscripcion->id }})" 
                                        class="p-1.5 rounded transition {{ $inscripcion->estado == 'inscrito' ? 'text-yellow-600 hover:bg-yellow-100' : 'text-green-600 hover:bg-green-100' }}" 
                                        title="{{ $inscripcion->estado == 'inscrito' ? 'Retirar' : 'Re-inscribir' }}">
                                    <i class="fas {{ $inscripcion->estado == 'inscrito' ? 'fa-user-slash' : 'fa-user-check' }}"></i>
                                </button>
                                
                                {{-- Botón Eliminar --}}
                                <button onclick="confirmDelete({{ $inscripcion->id }})" class="p-1.5 text-red-600 hover:bg-red-100 rounded transition">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-8 text-gray-500">No hay inscritos en este semestre con estos filtros.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="mt-4">{{ $inscripciones->links() }}</div>

    {{-- EL PARTIAL DEL MODAL --}}
    @include('livewire.inscripciones.modal-inscripcion')

    {{-- Scripts --}}
    <script>
        window.addEventListener('swal', event => {
            const detail = Array.isArray(event.detail) ? event.detail[0] : event.detail;
            Swal.fire({
                title: detail.title || 'Info',
                text: detail.text || '',
                icon: detail.icon || 'info',
                timer: 2000,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
        });

        function confirmDelete(id) {
            Swal.fire({
                title: '¿Eliminar inscripción?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Sí'
            }).then((result) => { if (result.isConfirmed) @this.call('eliminarInscripcion', id); })
        }
    </script> 
</div>