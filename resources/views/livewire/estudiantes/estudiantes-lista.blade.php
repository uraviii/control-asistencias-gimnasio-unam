<div class="w-full mx-auto p-6 bg-white rounded-xl shadow-xl border-t-4 border-blue-600">
    
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-semibold text-gray-900">Gestión de Estudiantes</h1>
            <p class="mt-1 text-sm text-gray-500">Administra, busca y filtra los estudiantes.</p>
        </div>
        <div>
            <button wire:click="dispatch('showModalEstudiante')" class="inline-flex items-center gap-x-2 px-5 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg shadow-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-300 transform hover:scale-105">
                <i class="fas fa-user-graduate"></i>
                <span class="font-medium">Agregar Estudiante</span>
            </button>
        </div>
    </div>
    
    <div class="mb-4 flex justify-between items-center gap-4">
        <div class="relative w-full max-w-md">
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
        
        <div class="flex items-center gap-x-3">
            <div wire:loading wire:target="search, perEscuela, perPage" class="text-blue-600">
                <i class="fas fa-spinner fa-spin text-lg"></i>
            </div>

            <select
                wire:model.live="perEscuela"
                class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
                <option value="">Todas las escuelas</option>
                @foreach($escuelas as $escuela)
                    <option value="{{ $escuela->id }}">{{ $escuela->escuela }}</option>
                @endforeach
            </select>

            <select
                wire:model.live="perPage"
                class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
            </select>
        </div>
    </div>

    <div wire:key="estudiantes-table" class="overflow-hidden rounded-lg border border-gray-200 shadow-sm transition-opacity duration-300" wire:loading.class="opacity-50">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estudiante</th>
                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Código</th>
                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">DNI</th>
                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Escuela</th>
                    <th class="py-3 px-4 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Ciclo</th>
                    <th class="py-3 px-4 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200"> 
                @forelse ($estudiantes as $estudiante)
                    <tr wire:key="estudiante-{{ $estudiante->id }}" class="odd:bg-white even:bg-gray-50 hover:bg-blue-50 transition duration-150">
                        
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-x-3">
                                <div class="flex-shrink-0 w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-semibold text-sm">
                                    {{-- 
                                      Si NO editaste el Modelo, usa este @php:
                                      @php
                                        $nombre = explode(' ', $estudiante->nombre, 2);
                                        $apellido = explode(' ', $estudiante->apellido, 2);
                                        $initials = strtoupper( ($nombre[0][0] ?? '') . ($apellido[0][0] ?? '?') );
                                      @endphp
                                      {{ $initials }}
                                    --}}

                                    {{-- Si SÍ editaste el Modelo, usa esto (más limpio): --}}
                                    {{ $estudiante->initials }}
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $estudiante->nombre }} {{ $estudiante->apellido }}</div>
                                    <div class="text-xs text-gray-500">{{ $estudiante->email }}</div>
                                </div>
                            </div>
                        </td>
                        
                        <td class="py-3 px-4 text-sm text-gray-700 font-mono">{{ $estudiante->codigo_estudiante }}</td>
                        <td class="py-3 px-4 text-sm text-gray-700 font-mono">{{ $estudiante->dni }}</td>
                        
                        <td class="py-3 px-4 text-sm text-gray-700">
                            {{ $estudiante->escuela->escuela ?? 'Sin Escuela' }}
                        </td>
                        
                        <td class="py-3 px-4 text-center">
                            <span class="inline-flex items-center rounded-full bg-gray-100 px-3 py-0.5 text-xs font-medium text-gray-800">
                                {{ $estudiante->ciclo }} Ciclo
                            </span>
                        </td>
                        
                        <td class="py-3 px-4">
                            <div class="flex justify-center items-center gap-x-2">
                                <button wire:click="dispatch('edit', { id: {{ $estudiante->id }} })"
                                        class="p-2 text-blue-600 hover:text-blue-900 rounded-md hover:bg-blue-100 transition duration-150" title="Editar">
                                    <i class="fas fa-pen w-4 h-4"></i>
                                </button>

                                <button onclick="confirmDelete({{ $estudiante->id }})"
                                        class="p-2 text-red-600 hover:text-red-900 rounded-md hover:bg-red-100 transition duration-150" title="Eliminar">
                                    <i class="fas fa-trash w-4 h-4"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="text-center py-12 text-gray-500">
                                <i class="fas fa-ghost fa-3x mb-4 opacity-75"></i>
                                <h3 class="text-lg font-medium text-gray-700">¡Uy! No hay nada aquí.</h3>
                                <p class="text-sm">No se encontraron estudiantes que coincidan con tu búsqueda.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-8">
        {{ $estudiantes->links() }}
    </div>

    {{-- Incluir el modal --}}
    @livewire('estudiantes.estudiantes-form')

    {{-- 
      MEJORA (CLAVE): 
      - Reemplaza el 'confirm()' feo por un modal de SweetAlert2.
    --}}
    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: '¿Estás seguro?',
                text: "¡No podrás revertir esto!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, ¡bórralo!',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Llama al método de Livewire para eliminar
                    @this.call('deleteRow', id);
                    
                    Swal.fire(
                        '¡Borrado!',
                        'El estudiante ha sido eliminado.',
                        'success'
                    )
                }
            })
        }

        window.addEventListener('swal', event => {
            Swal.fire({
                title: event.detail.title,
                icon: event.detail.icon,
                timer: 2000,
                showConfirmButton: false
            });
        });
    </script> 
</div>