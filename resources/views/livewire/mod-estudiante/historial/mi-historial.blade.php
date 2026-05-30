<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Mi Trayectoria
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            {{-- 1. SECCIÓN DE ESTADÍSTICAS (KPIs) --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                <!-- Tarjeta 1: Visitas Mes -->
                <div class="bg-gradient-to-br from-purple-600 to-purple-700 rounded-xl p-5 text-white shadow-lg flex items-center justify-between relative overflow-hidden">
                    <div class="relative z-10">
                        <span class="text-purple-200 text-xs font-bold uppercase tracking-wider">Este Mes</span>
                        <div class="text-4xl font-extrabold mt-1">{{ $stats['visitas_mes'] }}</div>
                        <span class="text-sm text-purple-100">Entrenamientos</span>
                    </div>
                    <div class="bg-white bg-opacity-20 p-3 rounded-full">
                        <i class="fas fa-calendar-check text-2xl"></i>
                    </div>
                    {{-- Decoración de fondo --}}
                    <i class="fas fa-dumbbell absolute -bottom-4 -left-4 text-6xl text-white opacity-10 transform -rotate-12"></i>
                </div>

                <!-- Tarjeta 2: Racha Semanal -->
                <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-md flex items-center justify-between">
                    <div>
                        <span class="text-gray-400 text-xs font-bold uppercase tracking-wider">Esta Semana</span>
                        <div class="text-3xl font-extrabold text-gray-800 mt-1">{{ $stats['visitas_semana'] }}</div>
                        <span class="text-sm text-green-600 font-medium flex items-center gap-1">
                            <i class="fas fa-fire"></i> Días activos
                        </span>
                    </div>
                    <div class="bg-orange-100 p-3 rounded-full text-orange-500">
                        <i class="fas fa-running text-xl"></i>
                    </div>
                </div>

                <!-- Tarjeta 3: Filtros -->
                <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-md flex flex-col justify-center">
                    <label class="text-xs font-bold text-gray-400 uppercase mb-2">Filtrar Historial</label>
                    <div class="flex gap-2">
                        <select wire:model.live="mesFiltro" class="w-full text-sm border-gray-300 rounded-lg focus:ring-purple-500 focus:border-purple-500">
                            @foreach(range(1, 12) as $m)
                                <option value="{{ $m }}">{{ \Carbon\Carbon::create()->month($m)->locale('es')->monthName }}</option>
                            @endforeach
                        </select>
                        <select wire:model.live="anioFiltro" class="w-24 text-sm border-gray-300 rounded-lg focus:ring-purple-500 focus:border-purple-500">
                            @for($y = date('Y'); $y >= 2023; $y--)
                                <option value="{{ $y }}">{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
            </div>

            {{-- 2. LÍNEA DE TIEMPO (TIMELINE) --}}
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-6 sm:p-10">
                <h3 class="text-lg font-bold text-gray-800 mb-8 flex items-center gap-2">
                    <i class="fas fa-history text-purple-600"></i> Registro de Actividad
                </h3>

                <div class="relative border-l-2 border-gray-200 ml-3 sm:ml-6 space-y-10">
                    
                    @forelse($historialPorDia as $fecha => $movimientos)
                        <div class="relative pl-8 sm:pl-12 group">
                            {{-- Punto en la línea de tiempo --}}
                            <div class="absolute -left-[9px] top-0 w-4 h-4 bg-white border-4 border-purple-600 rounded-full group-hover:scale-125 transition duration-300"></div>

                            {{-- Fecha --}}
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-3">
                                <span class="text-sm font-bold text-gray-400 uppercase tracking-wider">
                                    {{ \Carbon\Carbon::parse($fecha)->locale('es')->isoFormat('dddd D [de] MMMM, YYYY') }}
                                </span>
                                {{-- Cálculo visual de duración (aproximado entre primera entrada y última salida del día) --}}
                                @php
                                    $entrada = $movimientos->where('tipo', 'entrada')->first();
                                    $salida = $movimientos->where('tipo', 'salida')->last();
                                    $duracion = ($entrada && $salida) ? $salida->fecha_hora->diffInMinutes($entrada->fecha_hora) : null;
                                @endphp
                                
                                @if($duracion)
                                    <span class="text-xs font-medium text-purple-600 bg-purple-50 px-2 py-1 rounded-md mt-1 sm:mt-0 w-fit">
                                        <i class="far fa-clock mr-1"></i> {{ intdiv($duracion, 60) }}h {{ $duracion % 60 }}m sesión aprox.
                                    </span>
                                @endif
                            </div>

                            {{-- Tarjeta del Día --}}
                            <div class="bg-gray-50 rounded-xl p-4 hover:bg-white hover:shadow-md border border-transparent hover:border-purple-100 transition duration-300">
                                <div class="space-y-3">
                                    @foreach($movimientos as $mov)
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 rounded-full flex items-center justify-center {{ $mov->tipo == 'entrada' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                                                    <i class="fas {{ $mov->tipo == 'entrada' ? 'fa-sign-in-alt' : 'fa-sign-out-alt' }} text-xs"></i>
                                                </div>
                                                <div>
                                                    <p class="text-sm font-bold text-gray-700 capitalize">
                                                        {{ $mov->tipo }}
                                                    </p>
                                                    <p class="text-xs text-gray-500">
                                                        {{ $mov->semestre_academico ?? 'Gimnasio General' }}
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <span class="text-sm font-mono font-medium text-gray-600">
                                                    {{ $mov->fecha_hora->format('h:i A') }}
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="pl-8 text-gray-400 italic py-4">
                            No hay actividad registrada en este periodo. ¡Es hora de entrenar!
                        </div>
                    @endforelse

                </div>
            </div>

        </div>
    </div>
</div>