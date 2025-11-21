@if($isScheduleModalOpen)
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 z-50 flex items-center justify-center p-4 transition-opacity">
        {{-- max-w-4xl para hacerlo ancho --}}
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-4xl overflow-hidden transform transition-all scale-100">
            
            {{-- Header Modal --}}
            <div class="bg-purple-600 p-4 flex justify-between items-center">
                <h2 class="text-xl font-bold text-white flex items-center gap-2">
                    <i class="fas fa-clock"></i> Horarios: {{ $selectedActividad->nombre }}
                </h2>
                <button wire:click="closeScheduleModal" class="text-white hover:text-gray-200 text-2xl">&times;</button>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
                
                {{-- Columna Izquierda: Formulario --}}
                <div class="md:col-span-1 bg-gray-50 p-4 rounded-lg border border-gray-200 h-fit">
                    <h3 class="text-sm font-bold text-gray-700 uppercase mb-3">Añadir Horario</h3>
                    <form wire:submit.prevent="saveHorario" class="space-y-3">
                        <div>
                            <label class="text-xs font-medium text-gray-600">Día</label>
                            <select wire:model="h_dia" class="w-full text-sm border-gray-300 rounded-md focus:ring-purple-500">
                                <option value="1">Lunes</option>
                                <option value="2">Martes</option>
                                <option value="3">Miércoles</option>
                                <option value="4">Jueves</option>
                                <option value="5">Viernes</option>
                                <option value="6">Sábado</option>
                                <option value="7">Domingo</option>
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="text-xs font-medium text-gray-600">Inicio</label>
                                <input type="time" wire:model="h_inicio" class="w-full text-sm border-gray-300 rounded-md">
                                @error('h_inicio') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="text-xs font-medium text-gray-600">Fin</label>
                                <input type="time" wire:model="h_fin" class="w-full text-sm border-gray-300 rounded-md">
                                @error('h_fin') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <button type="submit" class="w-full py-2 bg-purple-600 text-white rounded-md text-sm font-bold hover:bg-purple-700 transition">
                            Guardar Horario
                        </button>
                    </form>
                </div>

                {{-- Columna Derecha: Lista de Horarios --}}
                <div class="md:col-span-2">
                    <h3 class="text-sm font-bold text-gray-700 uppercase mb-3">Horarios Actuales</h3>
                    <div class="overflow-hidden rounded-lg border border-gray-200">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-100 text-gray-600">
                                <tr>
                                    <th class="py-2 px-3 text-left">Día</th>
                                    <th class="py-2 px-3 text-center">Hora</th>
                                    <th class="py-2 px-3 text-right">Acción</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($horarios as $h)
                                    <tr class="hover:bg-gray-50">
                                        <td class="py-2 px-3 font-medium">
                                            @php $dias = [1=>'Lunes', 2=>'Martes', 3=>'Miércoles', 4=>'Jueves', 5=>'Viernes', 6=>'Sábado', 7=>'Domingo']; @endphp
                                            {{ $dias[$h->dia_semana] }}
                                        </td>
                                        <td class="py-2 px-3 text-center font-mono text-gray-600">
                                            {{ \Carbon\Carbon::parse($h->hora_inicio)->format('H:i') }} - 
                                            {{ \Carbon\Carbon::parse($h->hora_fin)->format('H:i') }}
                                        </td>
                                        <td class="py-2 px-3 text-right">
                                            <button wire:click="deleteHorario({{ $h->id }})" class="text-red-500 hover:text-red-700">
                                                <i class="fas fa-times-circle"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="py-4 text-center text-gray-400 italic">Sin horarios asignados.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
            
            {{-- Footer Modal --}}
            <div class="bg-gray-50 p-4 border-t border-gray-200 text-right">
                <button wire:click="closeScheduleModal" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">Cerrar</button>
            </div>
        </div>
    </div>
@endif