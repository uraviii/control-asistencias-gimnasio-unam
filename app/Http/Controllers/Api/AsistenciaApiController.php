<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Estudiante;
use App\Models\MovimientoAsistencia;
use App\Models\Semestre;
use App\Models\SemestreElegido;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AsistenciaApiController extends Controller
{
    /**
     * Registra un movimiento de asistencia (entrada o salida).
     *
     * Replica la regla del kiosco web: el primer marcaje del día es entrada
     * y a partir de ahí alterna según el último movimiento registrado.
     */
    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'identificador' => ['required', 'string', 'max:20'],
        ]);

        $estudiante = Estudiante::where('dni', $datos['identificador'])
            ->orWhere('codigo_estudiante', $datos['identificador'])
            ->first();

        if (! $estudiante) {
            return response()->json([
                'message' => 'Estudiante no encontrado.',
            ], 404);
        }

        $nombreSemestre = SemestreElegido::latest()->first()?->semestre_elegido;
        $semestre = Semestre::where('semestre', $nombreSemestre)->first();

        $ultimoMovimiento = MovimientoAsistencia::where('estudiante_id', $estudiante->id)
            ->whereDate('fecha_hora', Carbon::today())
            ->latest('fecha_hora')
            ->latest('id')
            ->first();

        $tipo = ($ultimoMovimiento && $ultimoMovimiento->tipo === 'entrada')
            ? 'salida'
            : 'entrada';

        $movimiento = MovimientoAsistencia::create([
            'estudiante_id' => $estudiante->id,
            'fecha_hora' => Carbon::now(),
            'tipo' => $tipo,
            'semestre_id' => $semestre?->id,
        ]);

        return response()->json([
            'data' => [
                'id' => $movimiento->id,
                'tipo' => $movimiento->tipo,
                'fecha_hora' => $movimiento->fecha_hora->toIso8601String(),
                'semestre' => $semestre?->semestre,
                'estudiante' => [
                    'id' => $estudiante->id,
                    'codigo_estudiante' => (string) $estudiante->codigo_estudiante,
                    'nombre' => $estudiante->nombre,
                    'apellido' => $estudiante->apellido,
                ],
            ],
        ], 201);
    }
}