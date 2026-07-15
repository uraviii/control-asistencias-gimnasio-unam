<div>
    {{-- Cabecera --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Mi Historial de Asistencias
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg border-t-4 border-purple-600">

                {{-- Filtros (Opcional pero recomendado) --}}
                 <div class="p-6 lg:p-8 border-b border-gray-200 flex flex-col sm:flex-row gap-4 items-center">
                     <h2 class="text-xl font-semibold text-gray-900 whitespace-nowrap">Filtrar Historial:</h2>
                     <div class="flex gap-x-3 items-center w-full sm:w-auto">
                        <label for="fechaInicio" class="text-sm font-medium text-gray-700">Desde:</label>
                        <input type="date" id="fechaInicio" wire:model.live="fechaInicio" class="px-3 py-1 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-blue-500">
                    </div>
                     <div class="flex gap-x-3 items-center w-full sm:w-auto">
                        <label for="fechaFin" class="text-sm font-medium text-gray-700">Hasta:</label>
                        <input type="date" id="fechaFin" wire:model.live="fechaFin" class="px-3 py-1 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-blue-500">
                    </div>
                    <button wire:click="resetFilters" class="p-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition" title="Limpiar fechas">
                         <i class="fas fa-sync-alt"></i>
                    </button>
                    <div wire:loading wire:target="fechaInicio, fechaFin" class="text-blue-500"><i class="fas fa-spinner fa-spin"></i></div>
                 </div>

                {{-- Tabla de Historial --}}
                <div class="overflow-x-auto">
                    <table class="w-full min-w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                                <th class="py-3 px-4 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Entrada</th>
                                <th class="py-3 px-4 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Salida</th>
                                <th class="py-3 px-4 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Duración</th>
                                <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Semestre</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            {{-- Fila Ejemplo 1 --}}
                            <tr class="hover:bg-gray-50 transition">
                                <td class="py-3 px-4 text-sm text-gray-700 whitespace-nowrap">27/10/2025</td>
                                <td class="py-3 px-4 text-center text-sm text-green-700 font-mono whitespace-nowrap">09:15 AM</td>
                                <td class="py-3 px-4 text-center text-sm text-red-700 font-mono whitespace-nowrap">10:45 AM</td>
                                <td class="py-3 px-4 text-center text-sm text-gray-500 font-mono whitespace-nowrap">1h 30m</td> {{-- Placeholder Duración --}}
                                <td class="py-3 px-4 text-sm text-gray-600 whitespace-nowrap">2025-II</td> {{-- Placeholder Semestre --}}
                            </tr>
                            {{-- Fila Ejemplo 2 --}}
                            <tr class="hover:bg-gray-50 transition">
                                <td class="py-3 px-4 text-sm text-gray-700 whitespace-nowrap">26/10/2025</td>
                                <td class="py-3 px-4 text-center text-sm text-green-700 font-mono whitespace-nowrap">03:30 PM</td>
                                <td class="py-3 px-4 text-center text-sm text-red-700 font-mono whitespace-nowrap">04:50 PM</td>
                                <td class="py-3 px-4 text-center text-sm text-gray-500 font-mono whitespace-nowrap">1h 20m</td>
                                <td class="py-3 px-4 text-sm text-gray-600 whitespace-nowrap">2025-II</td>
                            </tr>
                             {{-- Fila Ejemplo 3 (Sin Salida aún) --}}
                            <tr class="hover:bg-gray-50 transition">
                                <td class="py-3 px-4 text-sm text-gray-700 whitespace-nowrap">28/10/2025</td>
                                <td class="py-3 px-4 text-center text-sm text-green-700 font-mono whitespace-nowrap">08:05 AM</td>
                                <td class="py-3 px-4 text-center text-sm text-gray-400 font-mono whitespace-nowrap">-</td>
                                <td class="py-3 px-4 text-center text-sm text-gray-400 font-mono whitespace-nowrap">-</td>
                                <td class="py-3 px-4 text-sm text-gray-600 whitespace-nowrap">2025-II</td>
                            </tr>
                            {{-- ... Más filas del historial ... --}}
                            
                            {{-- Placeholder si no hay historial --}}
                            {{-- 
                            <tr>
                                <td colspan="5" class="text-center py-12 text-gray-500">
                                    <i class="fas fa-history fa-3x mb-4 opacity-75"></i>
                                    <p>No tienes registros de asistencia todavía.</p>
                                </td>
                            </tr>
                            --}}
                        </tbody>
                    </table>
                </div>
                 {{-- Paginación (si es necesaria) --}}
                 <div class="p-4 border-t border-gray-200">
                     {{-- Placeholder Paginación --}}
                     {{-- {{ $movimientos->links() }} --}}
                 </div>

            </div>
        </div>
    </div>
</div>