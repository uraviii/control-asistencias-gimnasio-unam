@if($isParticipantsModalOpen)
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 z-50 flex items-center justify-center p-4 transition-opacity">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-3xl overflow-hidden transform transition-all scale-100 max-h-[90vh] flex flex-col">
            
            {{-- Header --}}
            <div class="bg-blue-600 p-4 flex justify-between items-center shrink-0">
                <h2 class="text-xl font-bold text-white flex items-center gap-2">
                    <i class="fas fa-users"></i> Participantes: {{ $selectedActividad->nombre }}
                </h2>
                <button wire:click="closeParticipantsModal" class="text-white hover:text-gray-200 text-2xl">&times;</button>
            </div>

            {{-- Body (Scrollable) --}}
            <div class="p-6 overflow-y-auto">
                
                @if($selectedActividad->horarios->isEmpty())
                    <div class="text-center text-gray-500 py-4">
                        No hay horarios definidos para esta actividad.
                    </div>
                @else
                    <div class="space-y-6">
                        @foreach($selectedActividad->horarios as $horario)
                            <div class="border border-gray-200 rounded-lg overflow-hidden">
                                {{-- Cabecera del Horario --}}
                                <div class="bg-gray-100 p-3 flex justify-between items-center border-b border-gray-200">
                                    <div class="font-bold text-gray-700 flex items-center gap-2">
                                        @php $dias = [1=>'Lunes', 2=>'Martes', 3=>'Miércoles', 4=>'Jueves', 5=>'Viernes', 6=>'Sábado', 7=>'Domingo']; @endphp
                                        <span class="bg-white px-2 py-1 rounded text-xs border shadow-sm">{{ $dias[$horario->dia_semana] }}</span>
                                        <span>{{ \Carbon\Carbon::parse($horario->hora_inicio)->format('H:i') }} - {{ \Carbon\Carbon::parse($horario->hora_fin)->format('H:i') }}</span>
                                    </div>
                                    <div class="text-sm text-gray-600">
                                        Inscritos: <strong>{{ $horario->reservas->count() }}</strong> / {{ $selectedActividad->cupo_maximo }}
                                    </div>
                                </div>

                                {{-- Lista de Alumnos --}}
                                <div class="bg-white">
                                    @if($horario->reservas->isEmpty())
                                        <p class="p-4 text-sm text-gray-400 italic text-center">No hay reservas para este horario.</p>
                                    @else
                                        <table class="w-full text-sm">
                                            <thead class="bg-gray-50 text-gray-500">
                                                <tr>
                                                    <th class="py-2 px-4 text-left">Estudiante</th>
                                                    <th class="py-2 px-4 text-left">DNI / Código</th>
                                                    <th class="py-2 px-4 text-center">Estado</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-gray-100">
                                                @foreach($horario->reservas as $reserva)
                                                    <tr class="hover:bg-blue-50">
                                                        <td class="py-2 px-4 font-medium text-gray-800">
                                                            {{ $reserva->estudiante->nombre }} {{ $reserva->estudiante->apellido }}
                                                        </td>
                                                        <td class="py-2 px-4 text-gray-500 font-mono text-xs">
                                                            {{ $reserva->estudiante->dni }} <br>
                                                            <span class="text-gray-400">{{ $reserva->estudiante->codigo_estudiante }}</span>
                                                        </td>
                                                        <td class="py-2 px-4 text-center">
                                                            <span class="px-2 py-0.5 rounded-full text-[10px] bg-green-100 text-green-800 font-bold uppercase">
                                                                {{ $reserva->estado }}
                                                            </span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

            </div>

            {{-- Footer --}}
            <div class="bg-gray-50 p-4 border-t border-gray-200 text-right shrink-0">
                <button wire:click="closeParticipantsModal" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">Cerrar</button>
            </div>
        </div>
    </div>
@endif