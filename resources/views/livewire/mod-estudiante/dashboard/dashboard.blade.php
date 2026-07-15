<div>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 lg:p-8 bg-white border-b border-gray-200">

                    <h1 class="mt-8 text-2xl font-medium text-gray-900">
                        ¡Bienvenido/a al Portal del Gimnasio, {{ $nombreEstudiante }}!
                    </h1>

                    <p class="mt-6 text-gray-500 leading-relaxed">
                        Aquí podrás ver tus rutinas asignadas, reservar clases, consultar tu historial de asistencias y mucho más.
                    </p>
                </div>

                <div class="bg-gray-200 bg-opacity-25 grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8 p-6 lg:p-8">
                    <div>
                        <div class="flex items-center">
                            <i class="fas fa-calendar-check fa-2x text-blue-500"></i>
                            <h2 class="ms-3 text-xl font-semibold text-gray-900">
                                <a href="{{ route('portal.mis-reservas') }}">Mis Reservas</a> <!-- Cambia # por la ruta futura -->
                            </h2>
                        </div>
                        <p class="mt-4 text-gray-500 text-sm leading-relaxed">
                            Consulta y gestiona tus reservas para las clases grupales.
                        </p>
                    </div>

                    <div>
                        <div class="flex items-center">
                            <i class="fas fa-dumbbell fa-2x text-green-500"></i>
                             <h2 class="ms-3 text-xl font-semibold text-gray-900">
                                <a href="{{ route('portal.mis-rutinas') }}">Mi Rutina</a> <!-- Cambia # por la ruta futura -->
                            </h2>
                        </div>
                         <p class="mt-4 text-gray-500 text-sm leading-relaxed">
                            Visualiza la rutina de ejercicios asignada por tu entrenador.
                        </p>
                    </div>
                     <div>
                        <div class="flex items-center">
                            <i class="fas fa-history fa-2x text-purple-500"></i>
                             <h2 class="ms-3 text-xl font-semibold text-gray-900">
                                <a href="{{ route('portal.mi-historial') }}">Mi Historial</a> <!-- Cambia # por la ruta futura -->
                            </h2>
                        </div>
                         <p class="mt-4 text-gray-500 text-sm leading-relaxed">
                            Revisa tu historial de asistencias al gimnasio.
                        </p>
                    </div>
                     <div>
                        <div class="flex items-center">
                            <i class="fas fa-user-circle fa-2x text-yellow-500"></i>
                             <h2 class="ms-3 text-xl font-semibold text-gray-900">
                                <a href="{{ route('profile') }}" wire:navigate>Mi Perfil</a> <!-- Link al perfil de Breeze -->
                            </h2>
                        </div>
                         <p class="mt-4 text-gray-500 text-sm leading-relaxed">
                            Actualiza tu información personal y contraseña.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>