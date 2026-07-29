<div>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex items-center gap-2">
                <i class="fas fa-calendar-check text-purple-600"></i> Mi Agenda de Clases
            </h2>
            <button wire:click="irAHoy" class="text-xs px-4 py-1.5 bg-white text-purple-600 border border-purple-200 rounded-full hover:bg-purple-50 transition font-bold shadow-sm flex items-center gap-1">
                <i class="fas fa-calendar-day"></i> Hoy
            </button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white shadow-xl sm:rounded-2xl border border-gray-100 overflow-hidden">

                {{-- 1. Header del Calendario (Navegación) --}}
                <div class="px-6 py-6 flex items-center justify-between bg-white border-b border-gray-100">
                    <div class="flex items-center gap-4">
                        <h2 class="text-3xl font-extrabold text-gray-800 capitalize tracking-tight">
                            {{ $mesNombre }} <span class="text-purple-600 font-light">{{ $anio }}</span>
                        </h2>
                        
                        <div class="flex bg-gray-100 rounded-lg p-1 gap-1">
                            <button wire:click="mesAnterior" class="w-8 h-8 flex items-center justify-center rounded-md hover:bg-white hover:shadow-sm text-gray-500 transition">
                                <i class="fas fa-chevron-left text-xs"></i>
                            </button>
                            <button wire:click="mesSiguiente" class="w-8 h-8 flex items-center justify-center rounded-md hover:bg-white hover:shadow-sm text-gray-500 transition">
                                <i class="fas fa-chevron-right text-xs"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Leyenda Rápida (Desktop) --}}
                    <div class="hidden md:flex items-center gap-3 text-xs font-medium text-gray-500">
                        <span class="flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-red-500"></span> Lleno
                        </span>
                        <span class="flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-blue-500"></span> Con alumnos
                        </span>
                        <span class="flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-gray-300"></span> Vacío
                        </span>
                    </div>
                </div>

                {{-- 2. Grid del Calendario --}}
                <div class="p-6 bg-gray-50/30">
                    {{-- Encabezados --}}
                    <div class="grid grid-cols-7 mb-3">
                        @foreach(['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'] as $dia)
                            <div class="text-center text-xs font-bold text-gray-400 uppercase tracking-widest">
                                {{ $dia }}
                            </div>
                        @endforeach
                    </div>

                    <div class="grid grid-cols-7 gap-2 lg:gap-3 auto-rows-fr">
                        
                        {{-- Días Vacíos --}}
                        @for ($i = 0; $i < $diasVaciosInicio; $i++)
                            <div class="min-h-[100px] lg:min-h-[130px] bg-gray-50 rounded-xl border border-dashed border-gray-200 opacity-50"></div>
                        @endfor

                        {{-- Días Reales --}}
                        @for ($dia = 1; $dia <= $diasEnMes; $dia++)
                            @php
                                $esHoy = $dia == $fechaHoy->day && $mesNombre == $fechaHoy->locale('es')->monthName && $anio == $fechaHoy->year;
                                $eventos = $eventosPorDia[$dia] ?? [];
                            @endphp

                            <div class="relative min-h-[100px] lg:min-h-[130px] bg-white rounded-xl border flex flex-col overflow-hidden transition-all duration-200 hover:shadow-lg hover:-translate-y-1 group
                                        {{ $esHoy ? 'border-purple-500 ring-2 ring-purple-100 shadow-md z-10' : 'border-gray-200 hover:border-purple-300' }}">
                                
                                {{-- Número del Día --}}
                                <div class="p-2 flex justify-between items-start">
                                    <span class="text-sm font-bold w-7 h-7 flex items-center justify-center rounded-full transition-colors
                                                 {{ $esHoy ? 'bg-purple-600 text-white shadow-md' : 'text-gray-600 group-hover:bg-purple-50 group-hover:text-purple-600' }}">
                                        {{ $dia }}
                                    </span>
                                    
                                    {{-- Puntos Móvil --}}
                                    @if(count($eventos) > 0)
                                        <div class="flex gap-0.5 lg:hidden mt-1">
                                            @foreach($eventos as $ev)
                                                @php
                                                    $dotColor = match($ev['estado']) {
                                                        'lleno' => 'bg-red-500',
                                                        'casi_lleno' => 'bg-orange-400',
                                                        'con_alumnos' => 'bg-blue-400',
                                                        default => 'bg-gray-300'
                                                    };
                                                @endphp
                                                <div class="w-1.5 h-1.5 rounded-full {{ $dotColor }}"></div>
                                                @if($loop->iteration >= 3) @break @endif
                                            @endforeach
                                        </div>
                                    @endif
                                </div>

                                {{-- Lista de Eventos (Desktop) --}}
                                <div class="flex-1 px-1.5 pb-1.5 space-y-1 hidden lg:flex flex-col">
                                    @foreach($eventos as $evento)
                                        @php
                                            // Estilos según estado de ocupación
                                            $estilo = match($evento['estado']) {
                                                'lleno'        => 'bg-red-50 text-red-700 border-red-200 font-bold',
                                                'casi_lleno'   => 'bg-orange-50 text-orange-700 border-orange-200',
                                                'con_alumnos'  => 'bg-blue-50 text-blue-700 border-blue-200',
                                                default        => 'bg-gray-50 text-gray-500 border-gray-200 border-dashed' // Vacio
                                            };
                                        @endphp

                                        <div class="text-[10px] px-2 py-1 rounded-md border {{ $estilo }} flex flex-col shadow-sm cursor-pointer hover:opacity-80 transition"
                                             title="{{ $evento['titulo'] }} ({{ $evento['ocupados'] }}/{{ $evento['maximo'] }})">
                                            
                                            <div class="flex justify-between items-center">
                                                <div class="flex items-center gap-1 font-bold truncate max-w-[70%]">
                                                    {{ Str::limit($evento['titulo'], 12) }}
                                                </div>
                                                <div class="text-[9px] font-mono opacity-90">
                                                    {{ $evento['ocupados'] }}/{{ $evento['maximo'] }}
                                                </div>
                                            </div>
                                            
                                            <div class="text-[9px] opacity-70 truncate flex items-center gap-1 mt-0.5">
                                                <i class="far fa-clock text-[8px]"></i> {{ $evento['hora'] }}
                                            </div>
                                        </div>
                                    @endforeach
                                    
                                    @if(count($eventos) > 2)
                                        <div class="text-[9px] text-gray-400 text-center font-medium hover:text-purple-600 cursor-pointer">
                                            + {{ count($eventos) - 2 }} más
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endfor
                        
                        {{-- Relleno Final --}}
                        @php
                            $total = $diasVaciosInicio + $diasEnMes;
                            $relleno = ($total % 7 == 0) ? 0 : 7 - ($total % 7);
                        @endphp
                        @for ($i = 0; $i < $relleno; $i++)
                             <div class="min-h-[100px] lg:min-h-[130px] bg-gray-50 rounded-xl border border-dashed border-gray-200 opacity-50"></div>
                        @endfor
                    </div>
                </div>

                {{-- 3. Leyenda Detallada (Footer) --}}
                <div class="bg-white px-8 py-6 border-t border-gray-200">
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wide mb-4">Estado de Ocupación</h3>
                    
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        
                        <div class="flex items-center gap-3 p-2 rounded-lg border border-transparent hover:bg-red-50 hover:border-red-100 transition">
                            <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center text-red-600 shadow-sm">
                                <i class="fas fa-ban text-sm"></i>
                            </div>
                            <div class="leading-tight">
                                <span class="block text-xs font-bold text-gray-800">Clase Llena</span>
                                <span class="block text-[9px] text-gray-500 uppercase">100% Ocupación</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 p-2 rounded-lg border border-transparent hover:bg-orange-50 hover:border-orange-100 transition">
                            <div class="w-8 h-8 rounded-full bg-orange-100 flex items-center justify-center text-orange-600 shadow-sm">
                                <i class="fas fa-exclamation-circle text-sm"></i>
                            </div>
                            <div class="leading-tight">
                                <span class="block text-xs font-bold text-gray-800">Alta Demanda</span>
                                <span class="block text-[9px] text-gray-500 uppercase">> 75% Ocupación</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 p-2 rounded-lg border border-transparent hover:bg-blue-50 hover:border-blue-100 transition">
                            <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 shadow-sm">
                                <i class="fas fa-user-check text-sm"></i>
                            </div>
                            <div class="leading-tight">
                                <span class="block text-xs font-bold text-gray-800">Con Alumnos</span>
                                <span class="block text-[9px] text-gray-500 uppercase">Clase Normal</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 p-2 rounded-lg opacity-70 hover:opacity-100 transition">
                            <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-500 border border-dashed border-gray-300">
                                <i class="fas fa-user text-sm"></i>
                            </div>
                            <div class="leading-tight">
                                <span class="block text-xs font-bold text-gray-600">Vacía</span>
                                <span class="block text-[9px] text-gray-400 uppercase">Sin Reservas</span>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
    
    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 2px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
    </style>
</div>