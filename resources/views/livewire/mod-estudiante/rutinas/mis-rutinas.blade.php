<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Mi Plan de Entrenamiento
        </h2>
    </x-slot>

    {{-- CONDICIÓN PRINCIPAL DE ACCESO --}}
    @if(!$estaInscrito)

        {{-- PANTALLA DE BLOQUEO (Estilo consistente) --}}
        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl border-l-4 border-red-500 p-10 text-center">
                    <div class="mb-6 inline-flex items-center justify-center w-24 h-24 rounded-full bg-red-50 text-red-500">
                        <i class="fas fa-dumbbell fa-4x"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">Rutinas No Disponibles</h3>
                    <p class="text-gray-600 max-w-lg mx-auto mb-6">
                        Necesitas estar inscrito oficialmente en el gimnasio en el semestre actual para acceder a los planes de entrenamiento.
                    </p>
                    <div class="inline-block px-4 py-2 bg-gray-100 rounded-lg text-sm text-gray-500 font-mono">
                        Estado: No Inscrito / Inactivo
                    </div>
                </div>
            </div>
        </div>

    @else
        {{-- CONTENIDO ORIGINAL --}}
        <div x-data="{ activeTab: 'asignadas' }">
            <div class="py-8">
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

                    {{-- 1. BARRA DE NAVEGACIÓN DE PESTAÑAS --}}
                    <div class="mb-6 border-b border-gray-200">
                        <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                            <button 
                                @click="activeTab = 'asignadas'"
                                :class="activeTab === 'asignadas' 
                                    ? 'border-green-500 text-green-600' 
                                    : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                                class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm flex items-center gap-2 transition-colors duration-200">
                                <i class="fas fa-user-check"></i>
                                Mi Rutina Asignada
                            </button>

                            <button 
                                @click="activeTab = 'publicas'"
                                :class="activeTab === 'publicas' 
                                    ? 'border-indigo-500 text-indigo-600' 
                                    : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                                class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm flex items-center gap-2 transition-colors duration-200">
                                <i class="fas fa-globe-americas"></i>
                                Biblioteca Pública
                                @if($rutinasPublicas->count() > 0)
                                    <span class="bg-indigo-100 text-indigo-600 py-0.5 px-2 rounded-full text-xs ml-1">
                                        {{ $rutinasPublicas->count() }}
                                    </span>
                                @endif
                            </button>
                        </nav>
                    </div>
                    
                    {{-- PESTAÑA 1: RUTINA ASIGNADA --}}
                    <div x-show="activeTab === 'asignadas'" 
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 transform scale-95"
                         x-transition:enter-end="opacity-100 transform scale-100">
                        
                        @if($asignacion)
                            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                                {{-- Resumen Sticky --}}
                                <div class="lg:col-span-1">
                                    <div class="bg-white shadow-xl sm:rounded-xl border-t-4 border-green-600 p-6 sticky top-6">
                                        <div class="flex justify-between items-start mb-4">
                                            <div class="w-12 h-12 rounded-full bg-green-100 text-green-600 flex items-center justify-center text-xl">
                                                <i class="fas fa-dumbbell"></i>
                                            </div>
                                            <span class="bg-green-100 text-green-800 text-xs font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wide">
                                                Activa
                                            </span>
                                        </div>

                                        <h1 class="text-xl font-bold text-gray-900 mb-1">{{ $asignacion->rutina->nombre }}</h1>
                                        <p class="text-sm text-gray-500 mb-6">Asignada el {{ $asignacion->fecha_inicio->format('d M, Y') }}</p>

                                        <div class="space-y-4 border-t border-gray-100 pt-4">
                                            <div>
                                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Entrenador</p>
                                                <div class="flex items-center gap-2 mt-1">
                                                    <div class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center text-xs text-gray-500 font-bold">
                                                        {{ substr($asignacion->entrenador->name, 0, 1) }}
                                                    </div>
                                                    <p class="text-sm font-medium text-gray-700">{{ $asignacion->entrenador->name }}</p>
                                                </div>
                                            </div>
                                            <div>
                                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Instrucciones</p>
                                                <p class="text-sm text-gray-600 leading-relaxed">
                                                    {{ $asignacion->rutina->descripcion ?? 'Sigue el plan al pie de la letra.' }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Detalles Ejercicios --}}
                                <div class="lg:col-span-2 space-y-6">
                                    @php $dias = $asignacion->rutina->detalles->groupBy('dia_semana'); @endphp
                                    @foreach($dias as $dia => $ejercicios)
                                        <div class="bg-white shadow-md sm:rounded-xl overflow-hidden border border-gray-100">
                                            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                                                <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                                                    <i class="far fa-calendar-check text-green-600"></i>
                                                    {{ $diasMap[$dia] ?? 'Día ' . $dia }}
                                                </h3>
                                                <span class="text-xs text-gray-500 font-medium">{{ $ejercicios->count() }} ejercicios</span>
                                            </div>
                                            <div class="divide-y divide-gray-100">
                                                @foreach($ejercicios as $detalle)
                                                    <div class="p-5 hover:bg-green-50/50 transition duration-150 group">
                                                        <div class="flex flex-col sm:flex-row justify-between gap-4">
                                                            <div class="flex-1">
                                                                <div class="flex items-center gap-2 mb-1">
                                                                    <span class="text-xs font-bold text-green-600 bg-green-100 px-2 py-0.5 rounded uppercase">{{ $detalle->ejercicio->grupo_muscular }}</span>
                                                                    @if($detalle->ejercicio->video_url)
                                                                        <a href="{{ $detalle->ejercicio->video_url }}" target="_blank" class="text-gray-400 hover:text-red-600 transition"><i class="fab fa-youtube"></i></a>
                                                                    @endif
                                                                </div>
                                                                <h4 class="text-base font-bold text-gray-900">{{ $detalle->ejercicio->nombre }}</h4>
                                                            </div>
                                                            <div class="flex items-center gap-2 sm:gap-6 text-sm">
                                                                <div class="flex flex-col items-center min-w-[60px]"><span class="text-[10px] text-gray-400 uppercase font-bold">Series</span><div class="font-bold text-gray-800 bg-gray-100 px-3 py-1 rounded-lg mt-1 w-full text-center">{{ $detalle->series }}</div></div>
                                                                <div class="flex flex-col items-center min-w-[60px]"><span class="text-[10px] text-gray-400 uppercase font-bold">Reps</span><div class="font-bold text-gray-800 bg-gray-100 px-3 py-1 rounded-lg mt-1 w-full text-center">{{ $detalle->repeticiones }}</div></div>
                                                                <div class="flex flex-col items-center min-w-[60px]"><span class="text-[10px] text-gray-400 uppercase font-bold">Descanso</span><div class="font-medium text-gray-600 mt-1"><i class="far fa-clock text-xs"></i> {{ $detalle->descanso ?? '-' }}</div></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div class="bg-white shadow-xl sm:rounded-lg p-10 text-center border border-dashed border-gray-300">
                                <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-gray-100 mb-6 text-gray-400"><i class="fas fa-clipboard-list fa-3x"></i></div>
                                <h3 class="text-xl font-bold text-gray-800 mb-2">No tienes una rutina asignada</h3>
                                <p class="text-gray-500">Parece que tu entrenador aún no ha cargado tu plan.</p>
                            </div>
                        @endif
                    </div>

                    {{-- PESTAÑA 2: RUTINAS PÚBLICAS --}}
                    <div x-show="activeTab === 'publicas'" x-cloak
                         x-data="{ selectedPublicId: {{ $rutinasPublicas->first()->id ?? 'null' }} }"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 transform scale-95"
                         x-transition:enter-end="opacity-100 transform scale-100">

                        @if($rutinasPublicas->count() > 0)
                            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                                {{-- PANEL IZQUIERDO --}}
                                <div class="lg:col-span-1">
                                    <div class="bg-white shadow-sm rounded-xl border border-gray-200 overflow-hidden sticky top-6">
                                        <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
                                            <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wide">Rutinas Disponibles</h3>
                                        </div>
                                        <div class="divide-y divide-gray-100 max-h-[80vh] overflow-y-auto">
                                            @foreach($rutinasPublicas as $publica)
                                                <button 
                                                    @click="selectedPublicId = {{ $publica->id }}"
                                                    :class="selectedPublicId === {{ $publica->id }} ? 'bg-indigo-50 border-l-4 border-indigo-600' : 'hover:bg-gray-50 border-l-4 border-transparent'"
                                                    class="w-full text-left px-4 py-4 transition duration-150 focus:outline-none">
                                                    <h4 class="font-bold text-gray-900 text-sm">{{ $publica->nombre }}</h4>
                                                    <p class="text-xs text-gray-500 mt-1 truncate">{{ $publica->descripcion }}</p>
                                                    <div class="mt-2 flex items-center gap-2">
                                                        <span class="text-[10px] bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full">
                                                            {{ $publica->detalles->count() }} ejercicios
                                                        </span>
                                                    </div>
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                {{-- PANEL DERECHO --}}
                                <div class="lg:col-span-3">
                                    @foreach($rutinasPublicas as $publica)
                                        <div x-show="selectedPublicId === {{ $publica->id }}" 
                                             x-transition:enter="transition ease-out duration-300"
                                             x-transition:enter-start="opacity-0 translate-x-4"
                                             x-transition:enter-end="opacity-100 translate-x-0">
                                            
                                            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                                                {{-- Resumen --}}
                                                <div class="lg:col-span-1">
                                                    <div class="bg-white shadow-lg rounded-xl border-t-4 border-indigo-600 p-6">
                                                        <div class="flex justify-between items-start mb-4">
                                                            <div class="w-12 h-12 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center text-xl">
                                                                <i class="fas fa-users"></i>
                                                            </div>
                                                            <span class="bg-indigo-100 text-indigo-800 text-xs font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wide">
                                                                Pública
                                                            </span>
                                                        </div>
                                                        <h1 class="text-xl font-bold text-gray-900 mb-2">{{ $publica->nombre }}</h1>
                                                        <div class="prose prose-sm text-gray-600 mb-4">
                                                            <p>{{ $publica->descripcion ?? 'Sin descripción detallada.' }}</p>
                                                        </div>
                                                        <div class="border-t border-gray-100 pt-4">
                                                            <p class="text-xs text-gray-400 uppercase font-bold">Creado por</p>
                                                            <p class="text-sm font-medium text-gray-800">{{ $publica->entrenador->name ?? 'Entrenador' }}</p>
                                                        </div>
                                                    </div>
                                                </div>

                                                {{-- Ejercicios --}}
                                                <div class="lg:col-span-2 space-y-6">
                                                    @php $diasPub = $publica->detalles->groupBy('dia_semana'); @endphp
                                                    @foreach($diasPub as $dia => $ejercicios)
                                                        <div class="bg-white shadow-md rounded-xl overflow-hidden border border-gray-100">
                                                            <div class="bg-indigo-50 px-6 py-3 border-b border-indigo-100 flex items-center justify-between">
                                                                <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                                                                    <i class="far fa-calendar-check text-green-600"></i>
                                                                    {{ $diasMap[$dia] ?? 'Día ' . $dia }}
                                                                </h3>
                                                            </div>
                                                            <div class="divide-y divide-gray-100">
                                                                @foreach($ejercicios as $detalle)
                                                                    <div class="p-4 hover:bg-indigo-50/30 transition duration-150 group">
                                                                        <div class="flex flex-col sm:flex-row justify-between gap-4">
                                                                            <div class="flex-1">
                                                                                <div class="flex items-center gap-2 mb-1">
                                                                                    <span class="text-[10px] font-bold text-indigo-600 bg-indigo-100 px-2 py-0.5 rounded uppercase">{{ $detalle->ejercicio->grupo_muscular }}</span>
                                                                                    @if($detalle->ejercicio->video_url)
                                                                                        <a href="{{ $detalle->ejercicio->video_url }}" target="_blank" class="text-gray-400 hover:text-red-600"><i class="fab fa-youtube"></i></a>
                                                                                    @endif
                                                                                </div>
                                                                                <h4 class="text-sm font-bold text-gray-900">{{ $detalle->ejercicio->nombre }}</h4>
                                                                            </div>
                                                                            <div class="flex items-center gap-3 text-xs">
                                                                                <div class="bg-gray-50 px-2 py-1 rounded border border-gray-100 text-center min-w-[50px]">
                                                                                    <div class="text-gray-400 text-[9px] uppercase font-bold">Series</div>
                                                                                    <div class="font-bold text-gray-700">{{ $detalle->series }}</div>
                                                                                </div>
                                                                                <div class="bg-gray-50 px-2 py-1 rounded border border-gray-100 text-center min-w-[50px]">
                                                                                    <div class="text-gray-400 text-[9px] uppercase font-bold">Reps</div>
                                                                                    <div class="font-bold text-gray-700">{{ $detalle->repeticiones }}</div>
                                                                                </div>
                                                                                <div class="bg-gray-50 px-2 py-1 rounded border border-gray-100 text-center min-w-[50px]">
                                                                                    <div class="text-gray-400 text-[9px] uppercase font-bold">Desc</div>
                                                                                    <div class="font-bold text-gray-700">{{ $detalle->descanso ?? '-' }}</div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div class="bg-white shadow-xl sm:rounded-lg p-10 text-center border border-dashed border-gray-300">
                                <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-gray-100 mb-6 text-gray-400"><i class="fas fa-clipboard-list fa-3x"></i></div>
                                <h3 class="text-xl font-bold text-gray-800 mb-2">No hay rutinas públicas disponibles en este momento.</h3>
                                <p class="text-gray-500">Parece que tu entrenador aún no ha cargado el plan.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>