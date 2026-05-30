<div class="w-full h-full bg-slate-900 shadow-lg text-slate-200 flex flex-col overflow-y-auto">
    <div class="p-5 flex items-center gap-x-3 border-b border-slate-700">
        <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold">
            U </div>
        <h2 class="text-xl font-bold text-white">Panel de Control</h2>
    </div>

    <nav class="flex-1 p-4">
        <ul class="space-y-2">

            <li>
                <a href="{{ Auth::user()->esEstudiante() ? route('portal.dashboard') : route('dashboard') }}"
                   class="flex items-center gap-x-3 p-3 rounded-lg transition
                          {{ request()->routeIs('dashboard', 'portal.dashboard') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-700' }}">
                    <i class="fas fa-home w-5 text-center"></i>
                    <span>Inicio</span>
                </a>
            </li>

            @if(Auth::user()->esAdmin())
                <li>
                    <a href="{{ route('users.user-table') }}"
                       class="flex items-center gap-x-3 p-3 rounded-lg transition
                              {{ request()->routeIs('users.user-table') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-700' }}">
                        <i class="fas fa-user-shield w-5 text-center"></i>
                        <span>Usuarios</span>
                    </a>
                </li>
                <li>
                    {{-- Usando TU nombre de ruta original --}}
                    <a href="{{ route('estudiantes.estudiantes-lista') }}"
                       class="flex items-center gap-x-3 p-3 rounded-lg transition
                              {{ request()->routeIs('estudiantes.estudiantes-lista') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-700' }}">
                        <i class="fas fa-user-graduate w-5 text-center"></i>
                        <span>Estudiantes</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('reportes.reportes-asistencias') }}"
                       class="flex items-center gap-x-3 p-3 rounded-lg transition
                              {{ request()->routeIs('reportes.reportes-asistencias') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-700' }}">
                        <i class="fas fa-chart-bar w-5 text-center"></i>
                        <span>Reportes</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('entrenador.equipos') }}"
                    class="flex items-center gap-x-3 p-3 rounded-lg transition {{ request()->routeIs('entrenador.equipos') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-700' }}">
                        <i class="fas fa-tools w-5 text-center"></i>
                        <span>Inventario Equipos</span>
                    </a>
                </li>
            @endif

            @if(Auth::user()->esEntrenador())
                <li>
                    <a href="{{ route('entrenador.calendario') }}" 
                    class="flex items-center gap-x-3 p-3 rounded-lg transition {{ request()->routeIs('entrenador.calendario') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-700' }}">
                        <i class="fas fa-calendar-alt w-5 text-center"></i> 
                        <span>Mi Agenda</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('inscripciones.lista-inscripciones') }}"
                       class="flex items-center gap-x-3 p-3 rounded-lg transition
                              {{ request()->routeIs('inscripciones.lista-inscripciones') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-700' }}">
                        <i class="fas fa-clipboard-list w-5 text-center"></i>
                        <span>Inscripciones</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('asistencias.asistencias-lista') }}"
                       class="flex items-center gap-x-3 p-3 rounded-lg transition
                              {{ request()->routeIs('asistencias.asistencias-lista') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-700' }}">
                        <i class="fas fa-file-signature w-5 text-center"></i>
                        <span>Lista Asistencias</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('entrenador.actividades') }}" 
                    class="flex items-center gap-x-3 p-3 rounded-lg transition {{ request()->routeIs('entrenador.actividades') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-700' }}">
                        <i class="fas fa-calendar-plus w-5 text-center"></i> 
                        <span>Actividades</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('entrenador.ejercicios') }}"
                    class="flex items-center gap-x-3 p-3 rounded-lg transition {{ request()->routeIs('entrenador.ejercicios') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-700' }}">
                        <i class="fas fa-weight-hanging w-5 text-center"></i>
                        <span>Catálogo Ejercicios</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('entrenador.rutinas') }}"
                    class="flex items-center gap-x-3 p-3 rounded-lg transition {{ request()->routeIs('entrenador.rutinas') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-700' }}">
                        <i class="fas fa-dumbbell w-5 text-center"></i>
                        <span>Gestión Rutinas</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('entrenador.asignar_rutinas') }}" 
                    class="flex items-center gap-x-3 p-3 rounded-lg transition {{ request()->routeIs('entrenador.asignar_rutinas') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-700' }}">
                        <i class="fas fa-user-check w-5 text-center"></i>
                        <span>Asignar Rutinas</span>
                    </a>
                </li>
            @endif

            @if(Auth::user()->esEstudiante())
                <li>
                     <a href="{{ route('portal.mi-calendario') }}" class="flex items-center gap-x-3 p-3 rounded-lg transition hover:bg-slate-700
                            {{ request()->routeIs('portal.mi-calendario') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-700' }}">
                          <i class="fas fa-calendar w-5 text-center"></i>
                          <span>Mi Calendario</span>
                     </a>
                </li>
                <li>
                     <a href="{{ route('portal.mis-reservas') }}" class="flex items-center gap-x-3 p-3 rounded-lg transition hover:bg-slate-700
                            {{ request()->routeIs('portal.mis-reservas') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-700' }}">
                          <i class="fas fa-calendar-check w-5 text-center"></i>
                          <span>Mis Reservas</span>
                     </a>
                </li>
                 <li>
                     <a href="{{ route('portal.mis-rutinas') }}" class="flex items-center gap-x-3 p-3 rounded-lg transition hover:bg-slate-700
                            {{ request()->routeIs('portal.mis-rutinas') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-700' }}">
                          <i class="fas fa-dumbbell w-5 text-center"></i>
                          <span>Mi Rutina</span>
                     </a>
                </li>
                <li>
                     <a href="{{ route('portal.mi-historial') }}" class="flex items-center gap-x-3 p-3 rounded-lg transition hover:bg-slate-700
                            {{ request()->routeIs('portal.mi-historial') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-700' }}">
                          <i class="fas fa-history w-5 text-center"></i>
                          <span>Mi Historial</span>
                     </a>
                </li>
            @endif

            {{-- <li>
                 <a href="{{ route('profile') }}"
                    class="flex items-center gap-x-3 p-3 rounded-lg transition
                           {{ request()->routeIs('profile') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-700' }}">
                     <i class="fas fa-user-circle w-5 text-center"></i>
                     <span>Mi Perfil</span>
                 </a>
            </li>

            <li class="mt-auto"> 
                 <form method="POST" action="{{ route('logout') }}" class="w-full">
                     @csrf
                     <button type="submit"
                             class="flex items-center gap-x-3 p-3 rounded-lg transition hover:bg-red-800 hover:text-white w-full text-left text-red-400">
                         <i class="fas fa-sign-out-alt w-5 text-center"></i>
                         <span>Cerrar Sesión</span>
                     </button>
                 </form>
            </li> --}}

        </ul>
    </nav>
</div>