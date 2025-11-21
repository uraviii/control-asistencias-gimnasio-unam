<div class="w-full mx-auto p-6 bg-white rounded-xl shadow-xl border-t-4 border-blue-600">
    
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-semibold text-gray-900">Catálogo de Ejercicios</h1>
            <p class="mt-1 text-sm text-gray-500">Administra la biblioteca de ejercicios disponibles.</p>
        </div>
        <button wire:click="create" class="inline-flex items-center gap-x-2 px-5 py-2.5 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
            <i class="fas fa-plus"></i> Nuevo Ejercicio
        </button>
    </div>

    {{-- Buscador --}}
    <div class="mb-4 relative max-w-md">
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <i class="fas fa-search text-gray-400"></i>
        </div>
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Buscar ejercicio..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
    </div>

    <!-- Tabla -->
    <div class="overflow-hidden rounded-lg border border-gray-200 shadow-sm">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase">Grupo Muscular</th>
                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase">Video</th>
                    <th class="py-3 px-4 text-center text-xs font-medium text-gray-500 uppercase">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($ejercicios as $ej)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="py-3 px-4 font-medium text-gray-900">{{ $ej->nombre }}</td>
                        <td class="py-3 px-4">
                            <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-800">
                                {{ $ej->grupo_muscular }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-sm text-blue-600">
                            @if($ej->video_url)
                                <a href="{{ $ej->video_url }}" target="_blank" class="hover:underline flex items-center gap-1">
                                    <i class="fas fa-external-link-alt text-xs"></i> Ver
                                </a>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-center">
                            <button wire:click="edit({{ $ej->id }})" class="text-blue-600 hover:text-blue-900 p-2 mr-1"><i class="fas fa-pen"></i></button>
                            <button onclick="confirmDelete({{ $ej->id }})" class="text-red-600 hover:text-red-900 p-2"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center py-8 text-gray-500">No hay ejercicios registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $ejercicios->links() }}</div>

    {{-- Incluimos el modal separado --}}
    @include('livewire.mod-entrenador.rutinas.modal-ejercicio')

    {{-- Scripts --}}
    <script>
        window.addEventListener('swal', event => { Swal.fire({ title: event.detail.title, icon: event.detail.icon, timer: 1500, showConfirmButton: false }); });
        function confirmDelete(id) {
            Swal.fire({ title: '¿Eliminar?', text: "Esta acción no se puede deshacer.", icon: 'warning', showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Sí, eliminar' })
            .then((result) => { if (result.isConfirmed) { @this.call('delete', id); } });
        }
    </script>
</div>