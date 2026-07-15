<x-app-layout>
    <div class="container mx-auto max-w-7xl p-6 bg-gray-100 min-h-screen">
        <h2 class="text-3xl font-semibold text-gray-900 mb-6">Dashboard de Asistencias</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-6 rounded-xl shadow-lg flex items-center justify-between border-t-4 border-blue-500">
                <div>
                    <h3 class="text-sm font-medium text-gray-500 uppercase">Total Estudiantes</h3>
                    <p class="text-3xl font-bold text-gray-900">{{ $totalEstudiantes }}</p>
                </div>
                <div class="flex-shrink-0 w-12 h-12 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center">
                    <i class="fas fa-users fa-lg"></i>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-lg flex items-center justify-between border-t-4 border-green-500">
                <div>
                    <h3 class="text-sm font-medium text-gray-500 uppercase">Asistencias (Hoy)</h3>
                    <p class="text-3xl font-bold text-gray-900">{{ $totalAsistencias }}</p>
                </div>
                <div class="flex-shrink-0 w-12 h-12 bg-green-100 text-green-600 rounded-full flex items-center justify-center">
                    <i class="fas fa-check-circle fa-lg"></i>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-lg flex items-center justify-between border-t-4 border-orange-500">
                <div>
                    <h3 class="text-sm font-medium text-gray-500 uppercase">Estancia Prom. (Hoy)</h3>
                    <p class="text-3xl font-bold text-gray-900">{{ $estanciaPromedioHoy }}</p>
                </div>
                <div class="flex-shrink-0 w-12 h-12 bg-orange-100 text-orange-600 rounded-full flex items-center justify-center">
                    <i class="fas fa-clock fa-lg"></i>
                </div>
            </div>
            
            <div class="bg-white p-6 rounded-xl shadow-lg flex items-center justify-between border-t-4 border-yellow-500">
                <div>
                    <h3 class="text-sm font-medium text-gray-500 uppercase">Semestre Actual</h3>
                    <p class="text-3xl font-bold text-gray-900">{{ $ultimoSemestre->semestre_elegido ?? 'N/A' }}</p>
                </div>
                <div class="flex-shrink-0 w-12 h-12 bg-yellow-100 text-yellow-600 rounded-full flex items-center justify-center">
                    <i class="fas fa-calendar-alt fa-lg"></i>
                </div>
            </div>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <div class="lg:col-span-2 flex flex-col gap-6">

                <div class="bg-white p-6 rounded-xl shadow-lg">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Asistencias (Últimos 7 Días)</h3>
                    <div id="chart-asistencias-linea"></div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-lg">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Estancia Promedio por Escuela (minutos)</h3>
                    <div id="chart-estancia-escuela-barra"></div>
                </div>
                
            </div>
            <div class="lg:col-span-1 flex flex-col gap-6">
                
                <div class="bg-white p-6 rounded-xl shadow-lg">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Estudiantes por Escuela</h3>
                    <div id="chart-escuelas-dona" class="flex justify-center"></div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-lg">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Estudiantes por Ciclo</h3>
                    <div id="chart-ciclos-dona" class="flex justify-center"></div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-lg">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Movimientos de Hoy</h3>
                    <div id="chart-entradas-salidas-barra"></div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-lg">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Actividad Reciente</h3>
                    <ul class="divide-y divide-gray-200 max-h-96 overflow-y-auto">
                        @forelse ($asistencias as $asist) <li wire:key="asist-{{ $asist->id }}" class="py-4 flex items-center gap-x-3">
                                <div class="flex-shrink-0 w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-semibold text-sm">
                                    {{ $asist->estudiante->initials ?? '??' }}
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-900">{{ $asist->estudiante->nombre }} {{ $asist->estudiante->apellido }}</p>
                                    <p class="text-xs text-gray-500">
                                        {{ \Carbon\Carbon::parse($asist->fecha_hora ?? $asist->created_at)->diffForHumans() }}
                                    </p>
                                </div>
                                <div>
                                    @if ($asist->tipo === 'entrada')
                                        <span class="inline-flex items-center gap-x-1.5 rounded-full bg-green-100 px-2 py-0.5 text-xs font-medium text-green-800">
                                            <i class="fas fa-arrow-right-to-bracket"></i> Entrada
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-x-1.5 rounded-full bg-red-100 px-2 py-0.5 text-xs font-medium text-red-800">
                                            <i class="fas fa-arrow-right-from-bracket"></i> Salida
                                        </span>
                                    @endif
                                </div>
                            </li>
                        @empty
                            <li class="py-4 text-center text-gray-500">
                                <i class="fas fa-ghost fa-2x mb-2"></i>
                                <p>No hay actividad reciente.</p>
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>
            </div> </div>


    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // --- 1. Gráfico de Línea: Asistencias por Día ---
            var optionsAsistencias = {
                chart: { type: 'area', height: 350, toolbar: { show: false }, zoom: { enabled: false } },
                series: [{ name: 'Asistencias', data: @json($asistenciasPorDia['data'] ?? [0]) }],
                xaxis: { categories: @json($asistenciasPorDia['labels'] ?? []) },
                dataLabels: { enabled: false },
                stroke: { curve: 'smooth', width: 3 },
                fill: { type: "gradient", gradient: { shadeIntensity: 1, opacityFrom: 0.7, opacityTo: 0.3, stops: [0, 90, 100] }},
                colors: ['#3B82F6'], // Azul
                tooltip: { x: { format: 'dd MMM' } }
            };
            var chartAsistencias = new ApexCharts(document.querySelector("#chart-asistencias-linea"), optionsAsistencias);
            chartAsistencias.render();


            // --- 2. ¡NUEVO! Gráfico de Barras Horizontal: Estancia Promedio por Escuela ---
            var optionsEstanciaEscuela = {
                chart: { type: 'bar', height: 350, toolbar: { show: false } },
                series: [{
                    name: 'Minutos Promedio',
                    data: @json($estanciaPorEscuela['data'] ?? [0])
                }],
                xaxis: {
                    categories: @json($estanciaPorEscuela['labels'] ?? [])
                },
                plotOptions: {
                    bar: {
                        horizontal: true, // ¡La clave!
                        borderRadius: 4,
                        distributed: true, // Un color por barra
                    }
                },
                legend: { show: false },
                tooltip: {
                    y: { formatter: function (val) { return val + " minutos" } }
                }
            };
            var chartEstanciaEscuela = new ApexCharts(document.querySelector("#chart-estancia-escuela-barra"), optionsEstanciaEscuela);
            chartEstanciaEscuela.render();


            // --- 3. Gráfico de Dona: Estudiantes por Escuela ---
            var optionsEscuelas = {
                chart: { type: 'donut', height: 250 }, // Más pequeño para la sidebar
                series: @json($estudiantesPorEscuela['data'] ?? [0]),
                labels: @json($estudiantesPorEscuela['labels'] ?? ['Sin datos']),
                legend: { position: 'bottom' }
            };
            var chartEscuelas = new ApexCharts(document.querySelector("#chart-escuelas-dona"), optionsEscuelas);
            chartEscuelas.render();


            // --- 4. ¡NUEVO! Gráfico de Dona: Estudiantes por Ciclo ---
            var optionsCiclos = {
                chart: { type: 'donut', height: 250 }, // Más pequeño para la sidebar
                series: @json($estudiantesPorCiclo['data'] ?? [0]),
                labels: @json($estudiantesPorCiclo['labels'] ?? ['Sin datos']),
                legend: { position: 'bottom' }
            };
            var chartCiclos = new ApexCharts(document.querySelector("#chart-ciclos-dona"), optionsCiclos);
            chartCiclos.render();


            // --- 5. Gráfico de Barras: Entradas vs Salidas ---
            var optionsEntradasSalidas = {
                chart: { type: 'bar', height: 250, toolbar: { show: false } }, // Más pequeño
                series: [{ name: 'Total', data: [ {{ $entradasSalidasHoy['entradas'] ?? 0 }}, {{ $entradasSalidasHoy['salidas'] ?? 0 }} ] }],
                xaxis: { categories: ['Entradas', 'Salidas'] },
                colors: ['#22C55E', '#EF4444'], // Verde y Rojo
                plotOptions: { bar: { distributed: true, borderRadius: 4, columnWidth: '50%', } },
                legend: { show: false }
            };
            var chartEntradasSalidas = new ApexCharts(document.querySelector("#chart-entradas-salidas-barra"), optionsEntradasSalidas);
            chartEntradasSalidas.render();

        });
    </script>
    @endpush

</x-app-layout>