@if($isDetailsModalOpen)
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 z-50 flex items-center justify-center p-4 transition-opacity">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-5xl overflow-hidden transform transition-all scale-100">
            
            {{-- Header --}}
            <div class="bg-green-600 p-4 flex justify-between items-center">
                <h2 class="text-xl font-bold text-white flex items-center gap-2">
                    <i class="fas fa-dumbbell"></i> Ejercicios: {{ $selectedRutina->nombre }}
                </h2>
                <button wire:click="closeDetailsModal" class="text-white hover:text-gray-200 text-2xl">&times;</button>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
                {{-- Formulario Izquierdo --}}
                <div class="md:col-span-1 bg-gray-50 p-4 rounded-lg border border-gray-200 h-fit">
                    <h3 class="text-sm font-bold text-gray-700 uppercase mb-3">Añadir Ejercicio</h3>
                    <form wire:submit.prevent="addEjercicio" class="space-y-3">
                        
                        {{-- CAMPO DÍA (MODIFICADO PARA NUMEROS) --}}
                        <div>
                            <label class="text-xs font-medium text-gray-600">Día de Entrenamiento</label>
                            <select wire:model="det_dia" class="w-full text-sm border-gray-300 rounded-md focus:ring-purple-500">
                                @foreach($diasMap as $num => $nombreDia)
                                    <option value="{{ $num }}">{{ $nombreDia }}</option>
                                @endforeach
                            </select>
                            @error('det_dia') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="text-xs font-medium text-gray-600">Ejercicio</label>
                            <select wire:model="det_ejercicio_id" class="w-full text-sm border-gray-300 rounded-md focus:ring-green-500 focus:border-green-500">
                                <option value="">-- Seleccionar --</option>
                                @foreach($todosLosEjercicios as $ej)
                                    <option value="{{ $ej->id }}">{{ $ej->nombre }} ({{ $ej->grupo_muscular }})</option>
                                @endforeach
                            </select>
                            @error('det_ejercicio_id') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="text-xs font-medium text-gray-600">Series</label>
                                <input type="text" wire:model="det_series" placeholder="Ej: 4" class="w-full text-sm border-gray-300 rounded-md">
                                @error('det_series') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="text-xs font-medium text-gray-600">Reps</label>
                                <input type="text" wire:model="det_reps" placeholder="Ej: 10-12" class="w-full text-sm border-gray-300 rounded-md">
                                @error('det_reps') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        
                        <div>
                            <label class="text-xs font-medium text-gray-600">Descanso</label>
                            <input type="text" wire:model="det_descanso" placeholder="Ej: 90 seg" class="w-full text-sm border-gray-300 rounded-md">
                        </div>

                        <button type="submit" class="w-full py-2 bg-green-600 text-white rounded-md text-sm font-bold hover:bg-green-700 transition shadow-sm">
                            Añadir a Rutina
                        </button>
                    </form>
                </div>

                {{-- Lista Derecha --}}
                <div class="md:col-span-2">
                    <h3 class="text-sm font-bold text-gray-700 uppercase mb-3">Ejercicios en Rutina</h3>
                    <div class="overflow-hidden rounded-lg border border-gray-200 max-h-[400px] overflow-y-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-100 text-gray-600 sticky top-0 z-10">
                                <tr>
                                    <th class="py-2 px-3 text-left font-semibold w-24">Día</th>
                                    <th class="py-2 px-3 text-left font-semibold">Ejercicio</th>
                                    <th class="py-2 px-3 text-center font-semibold">Detalles</th>
                                    <th class="py-2 px-3 text-right font-semibold"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($rutinaDetalles as $det)
                                    <tr class="hover:bg-gray-50">
                                        {{-- TRADUCCIÓN DEL DÍA USANDO EL ARRAY DEL COMPONENTE --}}
                                        <td class="py-2 px-3 text-gray-800 font-bold align-top pt-3">
                                            <span class="bg-purple-100 text-purple-700 px-2 py-1 rounded text-xs uppercase">
                                                {{ $diasMap[$det->dia_semana] ?? 'Día ' . $det->dia_semana }}
                                            </span>
                                        </td>
                                        <td class="py-2 px-3 align-top pt-3">
                                            <span class="font-medium text-gray-800 block">{{ $det->ejercicio->nombre }}</span>
                                            <span class="text-[10px] text-gray-500 uppercase bg-gray-100 px-1.5 rounded">{{ $det->ejercicio->grupo_muscular }}</span>
                                        </td>
                                        <td class="py-2 px-3 text-center text-xs align-top pt-3">
                                            <div class="font-medium text-gray-900">{{ $det->series }} x {{ $det->repeticiones }}</div>
                                            <div class="text-gray-500">{{ $det->descanso ?? '' }}</div>
                                        </td>
                                        <td class="py-2 px-3 text-right align-top pt-3">
                                            <button wire:click="removeEjercicio({{ $det->id }})" class="text-red-500 hover:text-red-700 p-1 rounded hover:bg-red-50 transition">
                                                <i class="fas fa-times-circle"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="py-8 text-center text-gray-400 italic">
                                        <i class="fas fa-list-ul text-2xl mb-2 opacity-50"></i>
                                        <p>Esta rutina no tiene ejercicios aún.</p>
                                    </td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="bg-gray-50 p-4 border-t border-gray-200 text-right">
                <button wire:click="closeDetailsModal" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition font-medium">Cerrar</button>
            </div>
        </div>
    </div>
@endif