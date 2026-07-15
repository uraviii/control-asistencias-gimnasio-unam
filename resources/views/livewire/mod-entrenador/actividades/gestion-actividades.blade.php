<div class="w-full mx-auto p-6 bg-white rounded-xl shadow-xl border-t-4 border-blue-600">
    
    {{-- Header y Botón --}}
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-semibold text-gray-900">Gestión de Actividades</h1>
            <p class="mt-1 text-sm text-gray-500">Crea y administra las clases grupales del gimnasio.</p>
        </div>
        <button wire:click="create" class="inline-flex items-center gap-x-2 px-5 py-2.5 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
            <i class="fas fa-plus"></i> Nueva Actividad
        </button>
    </div>

    {{-- Tabla Principal --}}
    <div class="overflow-hidden rounded-lg border border-gray-200 shadow-sm">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase">Lugar</th>
                    <th class="py-3 px-4 text-center text-xs font-medium text-gray-500 uppercase">Cupo Máx</th>
                    <th class="py-3 px-4 text-center text-xs font-medium text-gray-500 uppercase">Partic.</th>
                    <th class="py-3 px-4 text-center text-xs font-medium text-gray-500 uppercase">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($actividades as $act)
                    <tr class="hover:bg-gray-50 transition duration-150">
                        <td class="py-3 px-4">
                            <span class="font-medium text-gray-900 block">{{ $act->nombre }}</span>
                            <span class="text-xs text-gray-500 truncate block max-w-xs">{{ $act->descripcion }}</span>
                        </td>
                        <td class="py-3 px-4 text-sm text-gray-700">{{ $act->lugar ?? 'N/A' }}</td>
                        <td class="py-3 px-4 text-center">
                            <span class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-800">
                                {{ $act->cupo_maximo }} personas
                            </span>
                        </td>
                        <td class="py-3 px-4 text-center">
                            <span class="font-bold text-gray-700">{{ $act->reservas_count }}</span>
                        </td>
                        <td class="py-3 px-4 text-center">
                            <button wire:click="openParticipantsModal({{ $act->id }})" 
                                    class="text-teal-600 hover:text-teal-900 p-2 rounded hover:bg-teal-100 transition mr-1" 
                                    title="Ver Lista de Participantes">
                                <i class="fas fa-users"></i>
                            </button>
                            {{-- Botón Horarios --}}
                            <button wire:click="openScheduleModal({{ $act->id }})" 
                                    class="text-purple-600 hover:text-purple-900 p-2 rounded hover:bg-purple-100 transition mr-1" 
                                    title="Gestionar Horarios">
                                <i class="fas fa-clock"></i>
                            </button>

                            {{-- Botón Editar --}}
                            <button wire:click="edit({{ $act->id }})" class="text-blue-600 hover:text-blue-900 p-2 rounded hover:bg-blue-100 transition mr-1">
                                <i class="fas fa-pen"></i>
                            </button>

                            {{-- Botón Eliminar --}}
                            <button onclick="confirmDelete({{ $act->id }})" class="text-red-600 hover:text-red-900 p-2 rounded hover:bg-red-100 transition">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center py-12 text-gray-500">No has creado actividades aún.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $actividades->links() }}</div>

    {{-- =======================================================
         INCLUDES: Cargamos los modales separados para limpieza
         ======================================================= --}}
    
    {{-- Modal Pequeño (Crear/Editar Actividad) --}}
    @include('livewire.mod-entrenador.actividades.modal-actividades')

    {{-- Modal Grande (Gestión de Horarios) --}}
    @include('livewire.mod-entrenador.actividades.modal-horarios')
    @include('livewire.mod-entrenador.actividades.modal-participantes')

    
    {{-- Scripts --}}
    <script>
        window.addEventListener('swal', event => {
             Swal.fire({ title: event.detail.title, icon: event.detail.icon, timer: 1500, showConfirmButton: false });
        });

        function confirmDelete(id) {
            Swal.fire({
                title: '¿Eliminar actividad?', text: "Se borrarán también sus horarios.", icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#d33', cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar'
            }).then((result) => {
                if (result.isConfirmed) { @this.call('delete', id); }
            })
        }
    </script>
</div>