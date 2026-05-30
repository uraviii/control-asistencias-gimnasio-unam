<div>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex items-center gap-2">
                <i class="far fa-calendar-alt text-indigo-600"></i> Agenda de Entrenamiento
            </h2>
            <button wire:click="irAHoy" class="text-xs px-4 py-1.5 bg-white text-indigo-600 border border-indigo-200 rounded-full hover:bg-indigo-50 transition font-bold shadow-sm flex items-center gap-1">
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
                            {{ $mesNombre }} <span class="text-indigo-600 font-light">{{ $anio }}</span>
                        </h2>
                        
                        {{-- Navegación Rápida --}}
                        <div class="flex bg-gray-100 rounded-lg p-1 gap-1">
                            <button wire:click="mesAnterior" class="w-8 h-8 flex items-center justify-center rounded-md hover:bg-white hover:shadow-sm text-gray-500 transition">
                                <i class="fas fa-chevron-left text-xs"></i>
                            </button>
                            <button wire:click="mesSiguiente" class="w-8 h-8 flex items-center justify-center rounded-md hover:bg-white hover:shadow-sm text-gray-500 transition">
                                <i class="fas fa-chevron-right text-xs"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Leyenda Rápida (Visible en Desktop) --}}
                    <div class="hidden md:flex items-center gap-3 text-xs font-medium">
                        <span class="flex items-center gap-1.5 px-2 py-1 rounded-md bg-indigo-50 text-indigo-700 border border-indigo-100">
                            <i class="fas fa-users"></i> Clase
                        </span>
                        <span class="flex items-center gap-1.5 px-2 py-1 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-100">
                            <i class="fas fa-dumbbell"></i> Rutina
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
                                        {{ $esHoy ? 'border-indigo-500 ring-2 ring-indigo-100 shadow-md z-10' : 'border-gray-200 hover:border-indigo-300' }}">
                                
                                {{-- Número del Día --}}
                                <div class="p-2 flex justify-between items-start">
                                    <span class="text-sm font-bold w-7 h-7 flex items-center justify-center rounded-full transition-colors
                                                 {{ $esHoy ? 'bg-indigo-600 text-white shadow-md' : 'text-gray-600 group-hover:bg-indigo-50 group-hover:text-indigo-600' }}">
                                        {{ $dia }}
                                    </span>
                                    
                                    {{-- Indicador Móvil (Puntos) --}}
                                    @if(count($eventos) > 0)
                                        <div class="flex gap-0.5 lg:hidden mt-1">
                                            @foreach($eventos as $ev)
                                                <div class="w-1.5 h-1.5 rounded-full {{ str_contains($ev['categoria'], 'rutina') ? 'bg-emerald-400' : 'bg-indigo-400' }}"></div>
                                                @if($loop->iteration >= 3) @break @endif
                                            @endforeach
                                        </div>
                                    @endif
                                </div>

                                {{-- Lista de Eventos (Desktop) --}}
                                <div class="flex-1 px-1.5 pb-1.5 space-y-1 hidden lg:flex flex-col">
                                    @foreach($eventos as $evento)
                                        @php
                                            // Configuración Visual por Categoría
                                            $config = match($evento['categoria']) {
                                                'rutina_privada' => [
                                                    'bg' => 'bg-emerald-100', 'text' => 'text-emerald-800', 
                                                    'border' => 'border-emerald-200', 'icon' => 'fa-dumbbell'
                                                ],
                                                'rutina_publica' => [
                                                    'bg' => 'bg-gray-100', 'text' => 'text-gray-600', 
                                                    'border' => 'border-gray-200 border-dashed', 'icon' => 'fa-running'
                                                ],
                                                'cardio' => [
                                                    'bg' => 'bg-orange-100', 'text' => 'text-orange-800', 
                                                    'border' => 'border-orange-200', 'icon' => 'fa-heartbeat'
                                                ],
                                                'relax' => [
                                                    'bg' => 'bg-teal-100', 'text' => 'text-teal-800', 
                                                    'border' => 'border-teal-200', 'icon' => 'fa-spa'
                                                ],
                                                default => [ // Fuerza / Clase General
                                                    'bg' => 'bg-indigo-100', 'text' => 'text-indigo-800', 
                                                    'border' => 'border-indigo-200', 'icon' => 'fa-users'
                                                ]
                                            };
                                        @endphp

                                        <div class="text-[10px] px-2 py-1 rounded-md border {{ $config['bg'] }} {{ $config['text'] }} {{ $config['border'] }} flex flex-col shadow-sm cursor-pointer hover:opacity-80 transition"
                                             title="{{ $evento['titulo'] }}">
                                            
                                            <div class="flex items-center gap-1.5 font-bold truncate">
                                                <i class="fas {{ $config['icon'] }} text-[9px] opacity-70"></i> 
                                                <span>{{ Str::limit($evento['titulo'], 15) }}</span>
                                            </div>
                                            
                                            @if(!empty($evento['subtitulo']))
                                                <div class="text-[9px] opacity-80 truncate pl-3.5 font-medium">
                                                    {{ $evento['subtitulo'] }}
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                    
                                    {{-- Indicador "+ más" --}}
                                    @if(count($eventos) > 2) <!-- Si caben más, ajusta este número -->
                                        <div class="text-[9px] text-gray-400 text-center font-medium hover:text-indigo-600 cursor-pointer">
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
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wide mb-4">Guía de Actividades</h3>
                    
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">
                        
                        <!-- Item: Rutina Asignada -->
                        <div class="flex items-center gap-3 p-2 rounded-lg border border-transparent hover:bg-emerald-50 hover:border-emerald-100 transition">
                            <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600 shadow-sm">
                                <i class="fas fa-dumbbell text-sm"></i>
                            </div>
                            <div class="leading-tight">
                                <span class="block text-xs font-bold text-gray-800">Mi Rutina</span>
                                <span class="block text-[9px] text-gray-500 uppercase">Personalizada</span>
                            </div>
                        </div>

                        <!-- Item: Clases Fuerza -->
                        <div class="flex items-center gap-3 p-2 rounded-lg border border-transparent hover:bg-indigo-50 hover:border-indigo-100 transition">
                            <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 shadow-sm">
                                <i class="fas fa-users text-sm"></i>
                            </div>
                            <div class="leading-tight">
                                <span class="block text-xs font-bold text-gray-800">Clase Grupal</span>
                                <span class="block text-[9px] text-gray-500 uppercase">Fuerza / General</span>
                            </div>
                        </div>

                        <!-- Item: Cardio -->
                        <div class="flex items-center gap-3 p-2 rounded-lg border border-transparent hover:bg-orange-50 hover:border-orange-100 transition">
                            <div class="w-8 h-8 rounded-full bg-orange-100 flex items-center justify-center text-orange-600 shadow-sm">
                                <i class="fas fa-heartbeat text-sm"></i>
                            </div>
                            <div class="leading-tight">
                                <span class="block text-xs font-bold text-gray-800">Cardio</span>
                                <span class="block text-[9px] text-gray-500 uppercase">Zumba, Spin</span>
                            </div>
                        </div>

                        <!-- Item: Relax -->
                        <div class="flex items-center gap-3 p-2 rounded-lg border border-transparent hover:bg-teal-50 hover:border-teal-100 transition">
                            <div class="w-8 h-8 rounded-full bg-teal-100 flex items-center justify-center text-teal-600 shadow-sm">
                                <i class="fas fa-spa text-sm"></i>
                            </div>
                            <div class="leading-tight">
                                <span class="block text-xs font-bold text-gray-800">Mente y Cuerpo</span>
                                <span class="block text-[9px] text-gray-500 uppercase">Yoga, Pilates</span>
                            </div>
                        </div>

                        <!-- Item: Sugerida -->
                        <div class="flex items-center gap-3 p-2 rounded-lg opacity-70">
                            <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-500 border border-dashed border-gray-300">
                                <i class="fas fa-running text-sm"></i>
                            </div>
                            <div class="leading-tight">
                                <span class="block text-xs font-bold text-gray-600">Sugerencia</span>
                                <span class="block text-[9px] text-gray-400 uppercase">Rutina Pública</span>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>