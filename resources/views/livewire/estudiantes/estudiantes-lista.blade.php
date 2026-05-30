<div class="w-full mx-auto p-6 bg-white rounded-xl shadow-xl border-t-4 border-blue-600">
    
    {{-- Header y Botón Agregar --}}
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-semibold text-gray-900">Gestión de Estudiantes</h1>
        {{-- <button wire:click="create" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg shadow-lg hover:bg-blue-700 transition transform hover:scale-105">
            <i class="fas fa-plus mr-2"></i> Agregar Estudiante
        </button> --}}
    </div>
    
    {{-- Buscador y Filtros --}}
    <div class="mb-4 flex justify-between items-center gap-4">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Buscar..." class="w-full max-w-md px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
        
        <div class="flex gap-2">
            <select wire:model.live="perEscuela" class="border rounded-lg px-3 py-2">
                <option value="">Todas las escuelas</option>
                @foreach($allEscuelas as $esc)
                    <option value="{{ $esc->id }}">{{ $esc->escuela }}</option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- Tabla --}}
    <div class="overflow-hidden rounded-lg border border-gray-200">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase">Estudiante</th>
                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase">Código / DNI</th>
                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase">Escuela</th>
                    <th class="py-3 px-4 text-center text-xs font-medium text-gray-500 uppercase">Ciclo</th>
                    <th class="py-3 px-4 text-center text-xs font-medium text-gray-500 uppercase">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200"> 
                @forelse ($estudiantes as $estudiante)
                    <tr class="hover:bg-blue-50 transition">
                        <td class="py-3 px-4">
                            <div class="font-medium text-gray-900">{{ $estudiante->nombre }} {{ $estudiante->apellido }}</div>
                            <div class="text-xs text-gray-500">{{ $estudiante->email }}</div>
                        </td>
                        <td class="py-3 px-4 text-sm text-gray-700">
                            <div>{{ $estudiante->codigo_estudiante }}</div>
                            <div class="text-xs text-gray-500">DNI: {{ $estudiante->dni }}</div>
                        </td>
                        <td class="py-3 px-4 text-sm">{{ $estudiante->escuela->escuela ?? '-' }}</td>
                        <td class="py-3 px-4 text-center"><span class="bg-gray-100 rounded-full px-2 py-1 text-xs">{{ $estudiante->ciclo }}</span></td>
                        <td class="py-3 px-4 text-center">
                            <button wire:click="edit({{ $estudiante->id }})" class="text-blue-600 hover:text-blue-900 mx-1"><i class="fas fa-pen"></i></button>
                            <button onclick="confirmDelete({{ $estudiante->id }})" class="text-red-600 hover:text-red-900 mx-1"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-8 text-gray-500">No hay estudiantes.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $estudiantes->links() }}</div>

    {{-- ¡AQUÍ ESTÁ LA UNIFICACIÓN TIPO LÓGICA 1! --}}
    @include('livewire.estudiantes.estudiantes-form')

    {{-- Scripts (SweetAlert) --}}
    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: '¿Eliminar?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Sí'
            }).then((result) => { if (result.isConfirmed) @this.call('deleteRow', id); })
        }
        window.addEventListener('swal', event => {
            Swal.fire({ title: event.detail.title, icon: event.detail.icon, timer: 2000, showConfirmButton: false, toast: true, position: 'top-end' });
        });
    </script> 
</div>