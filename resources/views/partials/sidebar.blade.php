<div class="w-full h-full bg-slate-900 shadow-lg text-slate-200 flex flex-col overflow-y-auto">
    <div class="p-5 flex items-center gap-x-3 border-b border-slate-700">
        <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold">
            U
        </div>
        <h2 class="text-xl font-bold text-white">Panel de Control</h2>
    </div>

    <nav class="flex-1 p-4">
        <ul class="space-y-2">
            
            <li>
                <a href="{{ route('dashboard') }}" 
                   class="flex items-center gap-x-3 p-3 rounded-lg transition
                          {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-700' }}">
                    <i class="fas fa-home w-5 text-center"></i> 
                    <span>Dashboard</span>
                </a>
            </li>

            <li>
                <a href="{{ route('users.user-table') }}" 
                   class="flex items-center gap-x-3 p-3 rounded-lg transition
                          {{ request()->routeIs('users.user-table') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-700' }}">
                    <i class="fas fa-user w-5 text-center"></i> 
                    <span>Usuarios</span>
                </a>
            </li>

            <li>
                <a href="{{ route('estudiantes.estudiantes-lista') }}" 
                   class="flex items-center gap-x-3 p-3 rounded-lg transition
                          {{ request()->routeIs('estudiantes.estudiantes-lista') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-700' }}">
                    <i class="fas fa-user-graduate w-5 text-center"></i> 
                    <span>Estudiantes</span>
                </a>
            </li>

            <li>
                <a href="{{ route('asistencias.asistencias-lista') }}" 
                   class="flex items-center gap-x-3 p-3 rounded-lg transition
                            {{ request()->routeIs('asistencias.asistencias-lista') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-700' }}">
                    <i class="fas fa-file-signature w-5 text-center"></i> 
                    <span>Lista de Asistencias</span>
                </a>
            </li>

            {{-- <li x-data="{ open: {{ request()->routeIs('asistencias.*') ? 'true' : 'false' }} }">
                <button @click="open = !open" 
                        class="flex items-center justify-between w-full p-3 rounded-lg transition
                               {{ request()->routeIs('asistencias.*') ? 'bg-slate-700 font-semibold' : 'hover:bg-slate-700' }}">
                    <div class="flex items-center gap-x-3">
                        <i class="fas fa-file-signature w-5 text-center"></i> 
                        <span>Asistencias</span>
                    </div>
                    <i class="fas fa-chevron-down w-4 h-4 transition-transform" 
                       :class="{ 'rotate-180': open }"></i>
                </button>

                <ul x-show="open" x-transition 
                    class="pl-6 space-y-1 border-l border-slate-600 ml-5 mt-1">
                    
                    <li>
                        <a href="{{ route('asistencias.asistencias-lista') }}" 
                           class="block p-2 rounded-lg text-sm
                                  {{ request()->routeIs('asistencias.asistencias-lista') ? 'text-blue-400 font-bold' : 'hover:text-white' }}">
                            Listas de Asistencias
                        </a>
                    </li>
                    </ul>
            </li> --}}

            <li>
                <a href="{{ route('reportes.reportes-asistencias') }}" 
                   class="flex items-center gap-x-3 p-3 rounded-lg transition
                          {{ request()->routeIs('reportes.reportes-asistencias') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-700' }}">
                    <i class="fas fa-chart-bar w-5 text-center"></i> 
                    <span>Reportes</span>
                </a>
            </li>
        </ul>
    </nav>
</div>