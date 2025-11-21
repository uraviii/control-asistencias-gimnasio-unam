<div>
    {{-- Cabecera --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Mi Calendario de Actividades 🗓️
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Contenedor principal --}}
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg border-t-4 border-blue-600">

                {{-- Bienvenida --}}
                <div class="p-6 lg:p-8 border-b border-gray-200">
                    <h1 class="text-2xl font-medium text-gray-900">
                        ¡Hola, {{ $nombreEstudiante ?? Auth::user()->name }}!
                    </h1>
                    <p class="mt-2 text-gray-500 leading-relaxed">
                        Este es tu calendario de actividades en el gimnasio. Haz clic en un día para ver los detalles (próximamente).
                    </p>
                </div>

                {{-- Contenedor del Calendario Simulado --}}
                <div class="p-6 lg:p-8">
                    {{-- Controles de Navegación del Mes (Simulados) --}}
                    <div class="flex justify-between items-center mb-4">
                        <button class="px-3 py-1 bg-gray-200 text-gray-600 rounded hover:bg-gray-300 text-sm">&lt; Mes Anterior</button>
                        <h2 class="text-xl font-semibold text-gray-800">
                            Octubre 2025 {{-- Placeholder Mes/Año --}}
                        </h2>
                        <button class="px-3 py-1 bg-gray-200 text-gray-600 rounded hover:bg-gray-300 text-sm">Mes Siguiente &gt;</button>
                    </div>

                    {{-- Grid del Calendario (Simulado con Tailwind) --}}
                    <div class="grid grid-cols-7 gap-px border border-gray-200 bg-gray-200 rounded-lg overflow-hidden">
                        {{-- Encabezados de los Días de la Semana --}}
                        <div class="text-center py-2 bg-gray-100 text-xs font-semibold text-gray-600 uppercase">Dom</div>
                        <div class="text-center py-2 bg-gray-100 text-xs font-semibold text-gray-600 uppercase">Lun</div>
                        <div class="text-center py-2 bg-gray-100 text-xs font-semibold text-gray-600 uppercase">Mar</div>
                        <div class="text-center py-2 bg-gray-100 text-xs font-semibold text-gray-600 uppercase">Mié</div>
                        <div class="text-center py-2 bg-gray-100 text-xs font-semibold text-gray-600 uppercase">Jue</div>
                        <div class="text-center py-2 bg-gray-100 text-xs font-semibold text-gray-600 uppercase">Vie</div>
                        <div class="text-center py-2 bg-gray-100 text-xs font-semibold text-gray-600 uppercase">Sáb</div>

                        {{-- Días del Mes Anterior (Ejemplo) --}}
                        <div class="bg-gray-50 p-2 h-24 text-right text-xs text-gray-400">28</div>
                        <div class="bg-gray-50 p-2 h-24 text-right text-xs text-gray-400">29</div>
                        <div class="bg-gray-50 p-2 h-24 text-right text-xs text-gray-400">30</div>

                        {{-- Días del Mes Actual (Con Actividades Simuladas) --}}
                        <div class="bg-white p-2 h-24 text-right text-sm">1</div>
                        <div class="bg-white p-2 h-24 text-right text-sm relative">
                            <span class="font-semibold">2</span>
                            {{-- Icono Actividad: Rutina --}}
                            <div class="absolute bottom-1 left-1 flex gap-1">
                                <i class="fas fa-dumbbell text-blue-500 text-xs" title="Día de Rutina"></i>
                            </div>
                        </div>
                        <div class="bg-white p-2 h-24 text-right text-sm">3</div>
                        <div class="bg-white p-2 h-24 text-right text-sm relative">
                            <span class="font-semibold">4</span>
                             {{-- Icono Actividad: Reserva + Comunicado --}}
                             <div class="absolute bottom-1 left-1 flex gap-1">
                                <i class="fas fa-calendar-check text-green-500 text-xs" title="Clase Reservada"></i>
                                <i class="fas fa-bullhorn text-yellow-500 text-xs" title="Comunicado"></i>
                            </div>
                        </div>
                        <div class="bg-white p-2 h-24 text-right text-sm">5</div>
                        <div class="bg-white p-2 h-24 text-right text-sm relative">
                            <span class="font-semibold">6</span>
                            {{-- Icono Actividad: Rutina --}}
                            <div class="absolute bottom-1 left-1 flex gap-1">
                                <i class="fas fa-dumbbell text-blue-500 text-xs" title="Día de Rutina"></i>
                            </div>
                        </div>
                        <div class="bg-white p-2 h-24 text-right text-sm">7</div>
                        
                        {{-- ... (Simula el resto de la primera semana) ... --}}

                        <div class="bg-white p-2 h-24 text-right text-sm">8</div>
                        <div class="bg-white p-2 h-24 text-right text-sm relative">
                            <span class="font-semibold">9</span>
                            {{-- Icono Actividad: Evento --}}
                            <div class="absolute bottom-1 left-1 flex gap-1">
                                <i class="fas fa-running text-purple-500 text-xs" title="Evento Especial"></i>
                            </div>
                        </div>
                        <div class="bg-white p-2 h-24 text-right text-sm">10</div>
                         <div class="bg-white p-2 h-24 text-right text-sm relative">
                            <span class="font-semibold">11</span>
                            {{-- Icono Actividad: Rutina + Reserva --}}
                            <div class="absolute bottom-1 left-1 flex gap-1">
                                <i class="fas fa-dumbbell text-blue-500 text-xs" title="Día de Rutina"></i>
                                <i class="fas fa-calendar-check text-green-500 text-xs" title="Clase Reservada"></i>
                            </div>
                        </div>
                         <div class="bg-white p-2 h-24 text-right text-sm">12</div>
                         <div class="bg-white p-2 h-24 text-right text-sm">13</div>
                         {{-- Hoy (Martes 28) - Resaltado --}}
                         <div class="bg-blue-50 p-2 h-24 text-right text-sm relative border-2 border-blue-500">
                            <span class="font-bold text-blue-700">28</span>
                            {{-- Icono Actividad: Rutina --}}
                            <div class="absolute bottom-1 left-1 flex gap-1">
                                <i class="fas fa-dumbbell text-blue-500 text-xs" title="Día de Rutina"></i>
                            </div>
                        </div>
                        {{-- ... (Simula el resto de las semanas) ... --}}
                        
                        {{-- Relleno final (si es necesario) --}}
                         <div class="bg-white p-2 h-24 text-right text-sm">29</div>
                         <div class="bg-white p-2 h-24 text-right text-sm">30</div>
                         <div class="bg-white p-2 h-24 text-right text-sm">31</div>
                         <div class="bg-gray-50 p-2 h-24 text-right text-xs text-gray-400">1</div>
                         <div class="bg-gray-50 p-2 h-24 text-right text-xs text-gray-400">2</div>
                         <div class="bg-gray-50 p-2 h-24 text-right text-xs text-gray-400">3</div>
                         <div class="bg-gray-50 p-2 h-24 text-right text-xs text-gray-400">4</div>

                    </div> {{-- Fin del Grid del Calendario --}}
                </div> {{-- Fin del contenedor del calendario --}}

                {{-- Leyenda de Iconos (igual que antes) --}}
                <div class="p-6 bg-gray-50 border-t border-gray-200 text-sm text-gray-600">
                     <h3 class="font-semibold mb-2 text-gray-700">Leyenda:</h3>
                     <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                         <div class="flex items-center p-2 bg-white rounded border border-gray-200">
                             <i class="fas fa-calendar-check w-5 text-center text-green-500 mr-2"></i> Clase Reservada
                         </div>
                         <div class="flex items-center p-2 bg-white rounded border border-gray-200">
                             <i class="fas fa-dumbbell w-5 text-center text-blue-500 mr-2"></i> Día de Rutina
                         </div>
                          <div class="flex items-center p-2 bg-white rounded border border-gray-200">
                             <i class="fas fa-bullhorn w-5 text-center text-yellow-500 mr-2"></i> Comunicado
                         </div>
                          <div class="flex items-center p-2 bg-white rounded border border-gray-200">
                             <i class="fas fa-running w-5 text-center text-purple-500 mr-2"></i> Evento Especial
                         </div>
                     </div>
                 </div>

            </div> {{-- Fin del contenedor principal --}}
        </div>
    </div>
    
    {{-- NO se incluye el @push('scripts') para FullCalendar --}}
</div>