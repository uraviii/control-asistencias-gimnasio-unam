<div class="w-full mx-auto p-6 bg-white rounded-xl shadow-xl border-t-4 border-blue-600">
    
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-semibold text-gray-900">Gestión de Rutinas</h1>
            <p class="mt-1 text-sm text-gray-500">Crea planes de entrenamiento combinando ejercicios.</p>
        </div>
        <button wire:click="create" class="inline-flex items-center gap-x-2 px-5 py-2.5 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
            <i class="fas fa-plus"></i> Nueva Rutina
        </button>
    </div>

    <div class="overflow-hidden rounded-lg border border-gray-200 shadow-sm">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase">Nombre Rutina</th>
                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase">Descripción</th>
                    <th class="py-3 px-4 text-center text-xs font-medium text-gray-500 uppercase">Ejercicios</th>
                    <th class="py-3 px-4 text-center text-xs font-medium text-gray-500 uppercase">Tipo</th>
                    <th class="py-3 px-4 text-center text-xs font-medium text-gray-500 uppercase">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($rutinas as $rut)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="py-3 px-4 font-medium text-gray-900">{{ $rut->nombre }}</td>
                        <td class="py-3 px-4 text-sm text-gray-500 max-w-xs truncate">{{ $rut->descripcion }}</td>
                        <td class="py-3 px-4 text-center">
                            <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800">
                                {{ $rut->detalles_count }} ejercicios
                            </span>
                        </td>
                        <td class="py-3 px-4">
                            <div class="flex items-center">
                                @if($rut->is_public)
                                    <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800 border border-blue-200">
                                        <i class="fas fa-globe-americas mr-1"></i> Pública
                                    </span>
                                @else
                                    <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-600 border border-gray-200">
                                        <i class="fas fa-lock mr-1"></i> Privada
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td class="py-3 px-4 text-center">
                            {{-- Botón Gestionar Ejercicios (La Pesita) --}}
                            <button wire:click="openDetailsModal({{ $rut->id }})" 
                                    class="text-green-600 hover:text-green-900 p-2 rounded hover:bg-green-100 transition mr-1" 
                                    title="Agregar Ejercicios">
                                <i class="fas fa-dumbbell"></i>
                            </button>

                            <button wire:click="edit({{ $rut->id }})" class="text-blue-600 hover:text-blue-900 p-2 rounded hover:bg-blue-100 transition mr-1">
                                <i class="fas fa-pen"></i>
                            </button>
                            <button onclick="confirmDelete({{ $rut->id }})" class="text-red-600 hover:text-red-900 p-2 rounded hover:bg-red-100 transition">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center py-10 text-gray-500">No hay rutinas creadas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $rutinas->links() }}</div>

    @include('livewire.mod-entrenador.rutinas.modal-rutina')
    @include('livewire.mod-entrenador.rutinas.modal-detalles-rutina')

    <script>
        window.addEventListener('swal', event => { Swal.fire({ title: event.detail.title, icon: event.detail.icon, timer: 1500, showConfirmButton: false }); });
        function confirmDelete(id) {
            Swal.fire({ title: '¿Eliminar?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Sí' })
            .then((result) => { if (result.isConfirmed) { @this.call('delete', id); } });
        }
    </script>
</div>