<div class="w-full mx-auto p-6 bg-white rounded-xl shadow-xl border-t-4 border-blue-600">
    
    {{-- Header y Resumen --}}
    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-semibold text-gray-900">Inventario de Equipos</h1>
            <p class="mt-1 text-sm text-gray-500">Gestión del estado y mantenimiento de máquinas.</p>
        </div>
        
        {{-- Tarjetas de Resumen --}}
        <div class="flex gap-4">
            <div class="bg-green-50 border border-green-200 px-4 py-2 rounded-lg text-center">
                <span class="block text-xl font-bold text-green-700">{{ $stats['operativos'] }}</span>
                <span class="text-xs text-green-600 uppercase font-bold">Operativos</span>
            </div>
            <div class="bg-red-50 border border-red-200 px-4 py-2 rounded-lg text-center">
                <span class="block text-xl font-bold text-red-700">{{ $stats['atencion'] }}</span>
                <span class="text-xs text-red-600 uppercase font-bold">En Revisión</span>
            </div>
        </div>

        <button wire:click="create" class="inline-flex items-center gap-x-2 px-5 py-2.5 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
            <i class="fas fa-plus"></i> Agregar Equipo
        </button>
    </div>

    {{-- Filtros --}}
    <div class="mb-6 flex gap-4">
        <div class="relative w-full max-w-md">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400"><i class="fas fa-search"></i></div>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Buscar máquina..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500">
        </div>
        <select wire:model.live="filtroEstado" class="border-gray-300 rounded-lg text-sm">
            <option value="">Todos los estados</option>
            <option value="operativo">Operativos</option>
            <option value="reparacion">En Reparación</option>
        </select>
    </div>

    {{-- Tabla de Equipos --}}
    <div class="overflow-hidden rounded-lg border border-gray-200 shadow-sm">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase">Equipo</th>
                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase">Categoría</th>
                    <th class="py-3 px-4 text-center text-xs font-medium text-gray-500 uppercase">Estado</th>
                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase">Último Mant.</th>
                    <th class="py-3 px-4 text-center text-xs font-medium text-gray-500 uppercase">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($equipos as $eq)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="py-3 px-4">
                            <span class="font-medium text-gray-900 block">{{ $eq->nombre }}</span>
                            @if($eq->marca) <span class="text-xs text-gray-500">{{ $eq->marca }}</span> @endif
                        </td>
                        <td class="py-3 px-4 text-sm text-gray-700">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">
                                {{ $eq->categoria }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-center">
                            @if($eq->estado == 'operativo')
                                <span class="inline-flex items-center gap-1 rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800">
                                    <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span> Operativo
                                </span>
                            @elseif($eq->estado == 'mantenimiento')
                                <span class="inline-flex items-center gap-1 rounded-full bg-yellow-100 px-2.5 py-0.5 text-xs font-medium text-yellow-800">
                                    <span class="w-2 h-2 bg-yellow-500 rounded-full"></span> Mantenimiento
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-medium text-red-800">
                                    <span class="w-2 h-2 bg-red-500 rounded-full"></span> Averiado
                                </span>
                                @if($eq->notas_estado)
                                    <div class="text-xs text-red-600 mt-1 max-w-[150px] truncate mx-auto" title="{{ $eq->notas_estado }}">
                                        "{{ $eq->notas_estado }}"
                                    </div>
                                @endif
                            @endif
                        </td>
                        <td class="py-3 px-4 text-sm text-gray-600">
                            {{ $eq->ultimo_mantenimiento ? $eq->ultimo_mantenimiento->format('d/m/Y') : '-' }}
                        </td>
                        <td class="py-3 px-4 text-center">
                            <div class="flex justify-center gap-2">
                                {{-- Acciones Rápidas --}}
                                @if($eq->estado == 'operativo')
                                    <button wire:click="reportarFallo({{ $eq->id }})" class="text-red-500 hover:text-red-700 bg-red-50 p-2 rounded hover:bg-red-100 transition" title="Reportar Fallo">
                                        <i class="fas fa-wrench"></i>
                                    </button>
                                @else
                                    <button wire:click="marcarMantenimiento({{ $eq->id }})" class="text-green-600 hover:text-green-800 bg-green-50 p-2 rounded hover:bg-green-100 transition" title="Registrar Mantenimiento (Arreglado)">
                                        <i class="fas fa-check-double"></i>
                                    </button>
                                @endif

                                <button wire:click="edit({{ $eq->id }})" class="text-blue-600 hover:text-blue-900 p-2"><i class="fas fa-pen"></i></button>
                                <button onclick="confirmDelete({{ $eq->id }})" class="text-gray-400 hover:text-red-600 p-2"><i class="fas fa-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-10 text-gray-500">No hay equipos registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $equipos->links() }}</div>

    {{-- Modal Crear/Editar (Integrado aquí para simplicidad, puedes separarlo si gustas) --}}
    @if($isModalOpen)
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 z-50 flex items-center justify-center p-4">
            <div class="bg-white p-6 rounded-xl shadow-2xl w-full max-w-md">
                <h2 class="text-xl font-bold mb-4">{{ $isEditing ? 'Editar' : 'Registrar' }} Equipo</h2>
                <form wire:submit.prevent="store" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium">Nombre</label>
                        <input type="text" wire:model="nombre" class="w-full border-gray-300 rounded-lg">
                        @error('nombre') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium">Categoría</label>
                            <select wire:model="categoria" class="w-full border-gray-300 rounded-lg">
                                <option value="">Seleccionar...</option>
                                <option value="Cardio">Cardio</option>
                                <option value="Fuerza (Máquina)">Fuerza (Máquina)</option>
                                <option value="Peso Libre">Peso Libre</option>
                                <option value="Accesorio">Accesorio</option>
                            </select>
                            @error('categoria') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium">Marca</label>
                            <input type="text" wire:model="marca" class="w-full border-gray-300 rounded-lg">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Estado Actual</label>
                        <select wire:model="estado" class="w-full border-gray-300 rounded-lg">
                            <option value="operativo">Operativo 🟢</option>
                            <option value="mantenimiento">Necesita Mantenimiento 🟡</option>
                            <option value="reparacion">Averiado / Fuera de Servicio 🔴</option>
                        </select>
                    </div>
                    @if($estado != 'operativo')
                        <div>
                            <label class="block text-sm font-medium text-red-600">Motivo / Falla</label>
                            <textarea wire:model="notas_estado" class="w-full border-red-300 rounded-lg focus:ring-red-500" placeholder="Describe el problema..."></textarea>
                        </div>
                    @endif
                    
                    <div class="flex justify-end gap-2 mt-6">
                        <button type="button" wire:click="closeModal" class="px-4 py-2 bg-gray-200 rounded-lg">Cancelar</button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <script>
        window.addEventListener('swal', event => { Swal.fire({ title: event.detail.title, text: event.detail.text, icon: event.detail.icon, timer: 1500, showConfirmButton: false }); });
        function confirmDelete(id) {
            Swal.fire({ title: '¿Eliminar?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Sí' })
            .then((result) => { if (result.isConfirmed) { @this.call('delete', id); } });
        }
    </script>
</div>