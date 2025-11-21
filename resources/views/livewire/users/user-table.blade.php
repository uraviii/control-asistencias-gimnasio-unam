<div class="w-full mx-auto p-6 bg-white rounded-xl shadow-xl border-t-4 border-blue-600">
    
    {{-- Cabecera --}}
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-semibold text-gray-900">Gestión de Usuarios</h1>
            <p class="mt-1 text-sm text-gray-500">Administra el acceso al sistema.</p>
        </div>
        <button wire:click="create" class="px-5 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg shadow-lg hover:scale-105 transition transform">
            <i class="fas fa-user-plus mr-2"></i> Agregar Usuario
        </button>
    </div>
    
    {{-- Filtros --}}
    <div class="mb-4 flex flex-col sm:flex-row justify-between items-center gap-4">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Buscar usuario..." class="w-full max-w-md px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
        
        <div class="flex gap-2 w-full sm:w-auto">
            <select wire:model.live="filterRole" class="border rounded-lg px-3 py-2 w-full sm:w-auto">
                <option value="">Todos los Roles</option>
                @foreach($allRoles as $rol)
                    <option value="{{ $rol->id }}">{{ $rol->nombre }}</option>
                @endforeach
            </select>

            <select wire:model.live="filterActive" class="border rounded-lg px-3 py-2 w-full sm:w-auto">
                <option value="">Todos los Estados</option>
                <option value="1">Activos</option>
                <option value="0">Inactivos</option>
            </select>
            
            <select wire:model.live="perPage" class="border rounded-lg px-3 py-2">
                <option value="10">10</option>
                <option value="25">25</option>
            </select>
        </div>
    </div>

    {{-- Tabla --}}
    <div class="overflow-hidden rounded-lg border border-gray-200 shadow-sm">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase">Usuario</th>
                    <th class="py-3 px-4 text-center text-xs font-medium text-gray-500 uppercase">Rol</th>
                    <th class="py-3 px-4 text-center text-xs font-medium text-gray-500 uppercase">Estado</th>
                    <th class="py-3 px-4 text-center text-xs font-medium text-gray-500 uppercase">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200"> 
                @forelse ($usuarios as $usuario)
                    <tr class="hover:bg-blue-50 transition">
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xs">
                                    {{ substr($usuario->name, 0, 2) }}
                                </div>
                                <div>
                                    <div class="font-medium text-gray-900">{{ $usuario->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $usuario->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 px-4 text-center text-sm">{{ $usuario->role->nombre ?? '-' }}</td>
                        <td class="py-3 px-4 text-center">
                            <span class="px-2 py-1 text-xs rounded-full {{ $usuario->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $usuario->is_active ? 'Activo' : 'Inactivo' }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-center">
                            @if($usuario->role_id != 1) {{-- Proteger Admin Principal --}}
                                <button wire:click="edit({{ $usuario->id }})" class="text-blue-600 hover:text-blue-900 mx-1"><i class="fas fa-pen"></i></button>
                                <button onclick="confirmDelete({{ $usuario->id }})" class="text-red-600 hover:text-red-900 mx-1"><i class="fas fa-trash"></i></button>
                            @else
                                <span class="text-gray-400 text-xs italic">Protegido</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center py-8 text-gray-500">No hay usuarios encontrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $usuarios->links() }}</div>

    {{-- MODAL PARTIAL --}}
    @include('livewire.users.user-form')

    {{-- SweetAlert --}}
    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: '¿Eliminar usuario?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Sí'
            }).then((result) => { if (result.isConfirmed) @this.call('deleteRow', id); })
        }
        window.addEventListener('swal', event => {
            Swal.fire({ title: event.detail.title, icon: event.detail.icon, timer: 2000, showConfirmButton: false, toast: true, position: 'top-end' });
        });
    </script> 
</div>