<?php

namespace App\Http\Controllers;

// Imports necesarios para las consultas
use App\Models\Asistencia;
use App\Models\Estudiante;
use App\Models\Escuela;
use App\Models\MovimientoAsistencia;
use App\Models\SemestreElegido;
use App\Models\Semestre; // ¡Asegúrate de importar Semestre!
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // === 1. DATOS PARA LAS TARJETAS (KPI Kards) ===

        $totalEstudiantes = Estudiante::count();
        $ultimoSemestre = SemestreElegido::latest()->first();
        
        // CORRECCIÓN: Contamos estudiantes únicos
        $totalAsistencias = MovimientoAsistencia::whereDate('fecha_hora', Carbon::today())
                                ->distinct('estudiante_id')
                                ->count('estudiante_id');

        $subqueryHoy = DB::table('movimientos_asistencia')
            ->select(
                'estudiante_id', 'fecha_hora', 'tipo',
                DB::raw('LEAD(fecha_hora) OVER (PARTITION BY estudiante_id, DATE(fecha_hora) ORDER BY fecha_hora) as hora_siguiente'),
                DB::raw('LEAD(tipo) OVER (PARTITION BY estudiante_id, DATE(fecha_hora) ORDER BY fecha_hora) as tipo_siguiente')
            )
            ->whereDate('fecha_hora', Carbon::today());

        $segundosPromedioHoy = DB::table(DB::raw("({$subqueryHoy->toSql()}) as m"))
            ->mergeBindings($subqueryHoy)
            ->where('m.tipo', 'entrada')
            ->where('m.tipo_siguiente', 'salida')
            ->avg(DB::raw('TIMESTAMPDIFF(SECOND, m.fecha_hora, m.hora_siguiente)'));

        $estanciaPromedioHoy = ($segundosPromedioHoy > 0) ? gmdate('H\h i\m', $segundosPromedioHoy) : '0h 0m';


        // === 2. DATOS PARA LOS GRÁFICOS ===

        // Gráfico 1: Asistencias (Últimos 7 Días) - ¡CORREGIDO!
        $asistenciasData = MovimientoAsistencia::where('tipo', 'entrada')
            ->whereBetween('fecha_hora', [Carbon::today()->subDays(6), Carbon::today()->endOfDay()])
            ->select(
                DB::raw('DATE(fecha_hora) as fecha'),
                DB::raw('COUNT(DISTINCT estudiante_id) as total') // Contamos IDs únicos
            )
            ->groupBy('fecha')
            ->orderBy('fecha', 'asc')
            ->get()
            ->pluck('total', 'fecha');

        $labels7Dias = []; $data7Dias = [];
        for ($i = 6; $i >= 0; $i--) {
            $fecha = Carbon::today()->subDays($i)->format('Y-m-d');
            $labels7Dias[] = Carbon::today()->subDays($i)->format('M d');
            $data7Dias[] = $asistenciasData->get($fecha, 0);
        }
        $asistenciasPorDia = ['labels' => $labels7Dias, 'data' => $data7Dias];


        // Gráfico 2: "Estancia Promedio por Escuela" - ¡AQUÍ ESTÁ LA CORRECCIÓN!
        $subqueryEstancia = DB::table('movimientos_asistencia')
            ->select(
                'estudiante_id', 'fecha_hora', 'tipo',
                DB::raw('LEAD(fecha_hora) OVER (PARTITION BY estudiante_id, DATE(fecha_hora) ORDER BY fecha_hora) as hora_siguiente'),
                DB::raw('LEAD(tipo) OVER (PARTITION BY estudiante_id, DATE(fecha_hora) ORDER BY fecha_hora) as tipo_siguiente')
            );

        $estanciaData = DB::table(DB::raw("({$subqueryEstancia->toSql()}) as m"))
            ->mergeBindings($subqueryEstancia)
            ->join('estudiantes as e', 'm.estudiante_id', '=', 'e.id')
            ->join('escuelas as esc', 'e.escuela_id', '=', 'esc.id') // 1. Unimos con la tabla 'escuelas'
            ->where('m.tipo', 'entrada')
            ->where('m.tipo_siguiente', 'salida')
            ->select(
                'esc.escuela', // 2. Seleccionamos el NOMBRE de la escuela
                DB::raw('AVG(TIMESTAMPDIFF(MINUTE, m.fecha_hora, m.hora_siguiente)) as minutos_promedio')
            )
            ->groupBy('esc.escuela') // 3. Agrupamos por el NOMBRE
            ->orderBy('minutos_promedio', 'desc')
            ->get();

        $estanciaPorEscuela = [
            'labels' => $estanciaData->pluck('escuela'), // 4. Usamos 'escuela' para el label
            'data'   => $estanciaData->pluck('minutos_promedio')->map(fn($val) => round($val)),
        ];


        // Gráfico 3: "Estudiantes por Escuela" - ¡TAMBIÉN CORREGIDO!
        $escuelaData = Estudiante::join('escuelas', 'estudiantes.escuela_id', '=', 'escuelas.id') // 1. Unimos con 'escuelas'
            ->select('escuelas.escuela', DB::raw('count(*) as total')) // 2. Seleccionamos el NOMBRE
            ->groupBy('escuelas.escuela') // 3. Agrupamos por el NOMBRE
            ->orderBy('total', 'desc')
            ->get();
            
        $estudiantesPorEscuela = [
            'labels' => $escuelaData->pluck('escuela'), // 4. Usamos 'escuela' para el label
            'data'   => $escuelaData->pluck('total'),
        ];


        // Gráfico 4: Estudiantes por Ciclo (Este estaba bien)
        $cicloData = Estudiante::select('ciclo', DB::raw('count(*) as total'))
            ->groupBy('ciclo')
            ->orderBy('ciclo')
            ->get();

        $romanMap = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'];
        
        $cicloLabels = $cicloData->pluck('ciclo')->map(function ($cicloNum) use ($romanMap) {
            return 'Ciclo ' . ($romanMap[$cicloNum] ?? $cicloNum);
        });

        $estudiantesPorCiclo = [
            'labels' => $cicloLabels,
            'data'   => $cicloData->pluck('total'),
        ];


        // Gráfico 5: Entradas vs Salidas (Hoy) (Este estaba bien)
        $movimientosHoy = MovimientoAsistencia::whereDate('fecha_hora', Carbon::today())
            ->select('tipo', DB::raw('count(*) as total'))
            ->groupBy('tipo')
            ->pluck('total', 'tipo'); 

        $entradasSalidasHoy = [
            'entradas' => $movimientosHoy->get('entrada', 0),
            'salidas'  => $movimientosHoy->get('salida', 0),
        ];


        // === 3. DATOS PARA EL FEED DE ACTIVIDAD ===
        $asistencias = MovimientoAsistencia::with('estudiante')
            ->latest('fecha_hora') 
            ->take(10)
            ->get();

        // === 4. ENVIAR TODO A LA VISTA ===
        return view('dashboard', [
            // Kards
            'totalEstudiantes'    => $totalEstudiantes,
            'totalAsistencias'    => $totalAsistencias,
            'ultimoSemestre'      => $ultimoSemestre,
            'estanciaPromedioHoy' => $estanciaPromedioHoy,

            // Gráficos
            'asistenciasPorDia'     => $asistenciasPorDia,
            'estanciaPorEscuela'    => $estanciaPorEscuela,
            'estudiantesPorEscuela' => $estudiantesPorEscuela,
            'estudiantesPorCiclo'   => $estudiantesPorCiclo,
            'entradasSalidasHoy'    => $entradasSalidasHoy,

            // Feed
            'asistencias'         => $asistencias,
        ]);
    }
}