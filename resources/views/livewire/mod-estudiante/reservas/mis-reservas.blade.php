<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Reservas de Clases Grupales
        </h2>
    </x-slot>

    {{-- CONDICIÓN PRINCIPAL DE ACCESO --}}
    @if(!$estaInscrito)
        
        {{-- PANTALLA DE BLOQUEO --}}
        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl border-l-4 border-red-500 p-10 text-center">
                    <div class="mb-6 inline-flex items-center justify-center w-24 h-24 rounded-full bg-red-50 text-red-500">
                        <i class="fas fa-user-lock fa-4x"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">Actividades No Disponibles</h3>
                    <p class="text-gray-600 max-w-lg mx-auto mb-6">
                        Necesitas estar inscrito oficialmente en el gimnasio en el semestre actual para acceder a las actividades planificadas.
                    </p>
                    <div class="inline-block px-4 py-2 bg-gray-100 rounded-lg text-sm text-gray-500 font-mono">
                        Estado: No Inscrito / Inactivo
                    </div>
                </div>
            </div>
        </div>

    @else
        {{-- CONTENIDO ORIGINAL --}}
        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- COLUMNA 1: MIS RESERVAS --}}
                <div class="lg:col-span-1">
                    <div class="bg-white shadow-lg sm:rounded-xl border-t-4 border-green-500 p-5 h-fit sticky top-6">
                        <h2 class="text-base font-bold text-gray-900 mb-4 flex items-center gap-2">
                            <i class="fas fa-ticket-alt text-green-600"></i> Mis Clases Reservadas
                        </h2>
                        
                        @if($misReservas->count() > 0)
                            <ul class="space-y-3">
                                @foreach($misReservas as $reserva)
                                    <li class="bg-green-50 border border-green-200 rounded-lg p-3 relative overflow-hidden hover:shadow-md transition group">
                                        <div class="absolute top-0 left-0 w-1.5 h-full bg-green-500"></div>
                                        <div class="ml-3">
                                            <div class="flex justify-between items-start">
                                                <span class="font-bold text-gray-800 text-sm">{{ $reserva->horario->actividad->nombre }}</span>
                                                
                                                {{-- BOTÓN MODIFICADO: Usa onclick y SweetAlert --}}
                                                <button type="button" 
                                                        onclick="confirmCancel({{ $reserva->id }})" 
                                                        class="text-gray-400 hover:text-red-500 transition" 
                                                        title="Cancelar reserva">
                                                    <i class="fas fa-times"></i>
                                                </button>

                                            </div>
                                            <div class="text-xs text-gray-600 mt-1 flex items-center gap-1">
                                                <i class="far fa-calendar text-green-600"></i> 
                                                <span class="capitalize">{{ \Carbon\Carbon::parse($reserva->fecha_reserva)->locale('es')->isoFormat('ddd D MMM') }}</span>
                                            </div>
                                            <div class="text-xs text-gray-600 mt-0.5 flex items-center gap-1 font-mono">
                                                <i class="far fa-clock text-green-600"></i> 
                                                {{ \Carbon\Carbon::parse($reserva->horario->hora_inicio)->format('H:i') }}
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <div class="text-center py-8 text-gray-400 bg-gray-50 rounded-lg border border-dashed border-gray-200">
                                <i class="fas fa-calendar-minus fa-2x mb-2 opacity-50"></i>
                                <p class="text-xs">No tienes reservas activas.</p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- COLUMNA 2: CLASES DISPONIBLES --}}
                <div class="lg:col-span-2">
                    <div class="bg-white shadow-lg sm:rounded-xl border-t-4 border-blue-600 p-5 min-h-[500px]" 
                         x-data="{ activeTab: 0 }">

                        <div class="flex justify-between items-center mb-4">
                            <h2 class="text-base font-bold text-gray-900 flex items-center gap-2">
                                <i class="fas fa-calendar-plus text-blue-600"></i> Clases Disponibles
                            </h2>
                            <span class="text-xs text-gray-400">Próximos días</span>
                        </div>

                        {{-- Pestañas de Días --}}
                        <div class="flex space-x-2 overflow-x-auto pb-2 mb-4 border-b border-gray-100 no-scrollbar">
                            @foreach($calendario as $index => $dia)
                                <button @click="activeTab = {{ $index }}"
                                        :class="activeTab === {{ $index }} ? 'bg-blue-600 text-white shadow-md transform scale-105' : 'bg-gray-50 text-gray-600 hover:bg-gray-100 border border-gray-200'"
                                        class="px-4 py-2 rounded-lg text-xs font-bold whitespace-nowrap transition-all flex-shrink-0 flex flex-col items-center min-w-[80px]">
                                    <span class="uppercase text-[10px] opacity-70">{{ \Carbon\Carbon::parse($dia['fecha'])->locale('es')->isoFormat('ddd') }}</span>
                                    <span class="text-sm">{{ \Carbon\Carbon::parse($dia['fecha'])->format('d') }}</span>
                                </button>
                            @endforeach
                        </div>

                        {{-- Contenido de las Pestañas --}}
                        <div class="relative">
                            @foreach($calendario as $index => $dia)
                                <div x-show="activeTab === {{ $index }}"
                                     x-transition:enter="transition ease-out duration-300"
                                     x-transition:enter-start="opacity-0 translate-y-2"
                                     x-transition:enter-end="opacity-100 translate-y-0"
                                     class="space-y-4">
                                    
                                    <div class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">
                                        {{ $dia['dia_nombre'] }}
                                    </div>

                                    @if($dia['clases']->count() > 0)
                                        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-3">
                                            @foreach($dia['clases'] as $clase)
                                                <div class="border border-gray-200 rounded-xl p-3 hover:border-blue-300 hover:shadow-md transition-all duration-200 flex flex-col justify-between h-full relative group {{ $clase->reservado_por_mi ? 'bg-green-50 border-green-200 ring-1 ring-green-400' : 'bg-white' }}">
                                                    <div>
                                                        <div class="flex justify-between items-start mb-1">
                                                            <h4 class="font-bold text-gray-800 text-sm leading-tight line-clamp-1" title="{{ $clase->actividad->nombre }}">
                                                                {{ $clase->actividad->nombre }}
                                                            </h4>
                                                            @if($clase->reservado_por_mi)
                                                                <i class="fas fa-check-circle text-green-500 text-sm" title="Inscrito"></i>
                                                            @endif
                                                        </div>
                                                        <p class="text-[10px] text-gray-500 uppercase font-semibold tracking-wide mb-2">
                                                            {{ $clase->actividad->lugar }}
                                                        </p>
                                                        <div class="flex items-center text-xs text-gray-700 bg-gray-50 rounded px-2 py-1.5 w-fit mb-3 font-mono group-hover:bg-blue-50 transition-colors">
                                                            <i class="far fa-clock mr-1.5 text-blue-500"></i>
                                                            {{ \Carbon\Carbon::parse($clase->hora_inicio)->format('H:i') }} - {{ \Carbon\Carbon::parse($clase->hora_fin)->format('H:i') }}
                                                        </div>
                                                    </div>
                                                    <div class="flex justify-between items-end border-t border-gray-100 pt-3 mt-auto">
                                                        <div class="flex flex-col">
                                                            <span class="text-[10px] text-gray-400 uppercase">Cupos</span>
                                                            <span class="text-sm font-bold {{ $clase->cupos_libres == 0 ? 'text-red-500' : 'text-gray-700' }}">
                                                                {{ $clase->cupos_libres }}<span class="text-gray-400 text-[10px] font-normal">/{{ $clase->actividad->cupo_maximo }}</span>
                                                            </span>
                                                        </div>
                                                        @if(!$clase->reservado_por_mi)
                                                            @if($clase->cupos_libres > 0)
                                                                <button wire:click="reservar({{ $clase->id }}, '{{ $clase->fecha_especifica }}')" 
                                                                        class="px-3 py-1.5 bg-blue-600 text-white text-[11px] font-bold rounded-lg hover:bg-blue-700 active:bg-blue-800 transition shadow-sm hover:shadow">
                                                                    RESERVAR
                                                                </button>
                                                            @else
                                                                <span class="px-3 py-1.5 bg-gray-100 text-gray-400 text-[10px] font-bold rounded-lg cursor-not-allowed border border-gray-200">
                                                                    LLENO
                                                                </span>
                                                            @endif
                                                        @else
                                                            <span class="px-3 py-1.5 bg-green-100 text-green-700 text-[10px] font-bold rounded-lg border border-green-200">
                                                                INSCRITO
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="flex flex-col items-center justify-center py-12 text-gray-400 bg-gray-50 rounded-xl border border-dashed border-gray-200">
                                            <i class="fas fa-mug-hot fa-2x mb-3 opacity-40"></i>
                                            <p class="text-sm font-medium">No hay clases programadas.</p>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <style>
            .no-scrollbar::-webkit-scrollbar { display: none; }
            .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        </style>

        {{-- Scripts para Alertas --}}
        <script>
            // Escucha para mostrar alertas de éxito (Toast)
            window.addEventListener('swal', event => {
                 Swal.fire({
                    title: event.detail.title,
                    text: event.detail.text,
                    icon: event.detail.icon,
                    timer: 2000,
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-end'
                });
            });

            // Función para confirmar cancelación
            function confirmCancel(id) {
                Swal.fire({
                    title: '¿Cancelar reserva?',
                    text: "Liberarás tu cupo para otro estudiante.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Sí, cancelar',
                    cancelButtonText: 'No'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Llama al método Livewire 'cancelar' con el ID
                        @this.call('cancelar', id);
                    }
                })
            }
        </script>
    @endif
</div>