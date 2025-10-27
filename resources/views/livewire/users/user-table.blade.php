<div class="w-full mx-auto p-6 bg-white rounded-xl shadow-xl border-t-4 border-blue-600">
    
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-semibold text-gray-900">Gestión de Usuarios</h1>
            <p class="mt-1 text-sm text-gray-500">Administra, busca y filtra los usuarios del sistema.</p>
        </div>
        <div>
            <button wire:click="dispatch('showModalUsuario')" class="inline-flex items-center gap-x-2 px-5 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg shadow-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-300 transform hover:scale-105">
                <i class="fas fa-user-plus"></i>
                <span class="font-medium">Agregar Usuario</span>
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
                placeholder="Buscar por nombre, correo, DNI..."
                class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            >
        </div>
        
        <div class="flex items-center gap-x-3">
            <div wire:loading wire:target="search, isActive, perPage" class="text-blue-600">
                <i class="fas fa-spinner fa-spin text-lg"></i>
            </div>

            <select
                wire:model.live="isActive"
                class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
                <option value="">Todos</option>
                <option value="1">Activos</option>
                <option value="0">Inactivos</option>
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

    <div wire:key="usuarios-table" class="overflow-hidden rounded-lg border border-gray-200 shadow-sm transition-opacity duration-300" wire:loading.class="opacity-50">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Usuario</th>
                    <th class="py-3 px-4 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Rol</th>
                    <th class="py-3 px-4 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                    <th class="py-3 px-4 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200"> 
                @forelse ($usuarios as $usuario)
                    <tr wire:key="usuario-{{ $usuario->id }}" class="odd:bg-white even:bg-gray-50 hover:bg-blue-50 transition duration-150">
                        <td class="py-3 px-4 text-sm text-gray-700">
                            {{ $usuario->id }}
                        </td>
                        
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-x-3">
                                <div class="flex-shrink-0 w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-semibold text-sm">
                                    {{ $usuario->initials }}
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $usuario->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $usuario->email }}</div>
                                </div>
                            </div>
                        </td>
                        
                        <td class="py-3 px-4 text-center text-sm text-gray-700">{{ $usuario->role->nombre ?? 'Sin Rol' }}</td>
                        
                        <td class="py-3 px-4 text-center">
                            @if ($usuario->is_active)
                                <span class="inline-flex items-center rounded-full bg-green-100 px-3 py-0.5 text-xs font-medium text-green-800">
                                    Activo
                                </span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-red-100 px-3 py-0.5 text-xs font-medium text-red-800">
                                    Inactivo
                                </span>
                            @endif
                        </td>
                        
                        <td class="py-3 px-4">
                            <div class="flex justify-center items-center gap-x-2">
                                <button wire:click="dispatch('edit', { id: {{ $usuario->id }} })"
                                        class="p-2 text-blue-600 hover:text-blue-900 rounded-md hover:bg-blue-100 transition duration-150" title="Editar">
                                    <i class="fas fa-pen w-4 h-4"></i> </button>

                                <button onclick="confirmDelete({{ $usuario->id }})"
                                        class="p-2 text-red-600 hover:text-red-900 rounded-md hover:bg-red-100 transition duration-150" title="Eliminar">
                                    <i class="fas fa-trash w-4 h-4"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="text-center py-12 text-gray-500">
                                <i class="fas fa-ghost fa-3x mb-4 opacity-75"></i>
                                <h3 class="text-lg font-medium text-gray-700">¡Uy! No hay nada aquí.</h3>
                                <p class="text-sm">No se encontraron usuarios que coincidan con tu búsqueda.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-8">
        {{ $usuarios->links() }}
    </div>

    {{-- Incluir el modal --}}
    @livewire('users.user-form')

    {{-- 
      Script de SweetAlert2 (sin cambios, ya es genial)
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
                    @this.call('deleteRow', id);
                    Swal.fire(
                        '¡Borrado!',
                        'El usuario ha sido eliminado.',
                        'success'
                    )
                }
            })
        }
    </script> 
</div>