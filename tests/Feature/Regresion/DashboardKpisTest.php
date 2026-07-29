<?php

use App\Models\Escuela;
use App\Models\Estudiante;
use App\Models\MovimientoAsistencia;
use App\Models\SemestreElegido;

/*
|--------------------------------------------------------------------------
| Escenario compartido, con valores calculables a mano
|--------------------------------------------------------------------------
|
| Ingeniería: est1 (ciclo 1, 2h de estancia), est3 (ciclo 3, sin movimientos)
| Medicina:   est2 (ciclo 1, 1h de estancia)
|
| Estos números son los que deben reproducir los KPIs del dashboard.
|
*/
beforeEach(function () {
    SemestreElegido::factory()->create(['semestre_elegido' => '2026-I']);

    $ingenieria = Escuela::factory()->create(['escuela' => 'Ingenieria']);
    $medicina = Escuela::factory()->create(['escuela' => 'Medicina']);

    $est1 = Estudiante::factory()->create(['escuela_id' => $ingenieria->id, 'ciclo' => 1]);
    $est2 = Estudiante::factory()->create(['escuela_id' => $medicina->id, 'ciclo' => 1]);
    Estudiante::factory()->create(['escuela_id' => $ingenieria->id, 'ciclo' => 3]);

    // est1 permanece 2 horas
    MovimientoAsistencia::factory()->entrada()->create([
        'estudiante_id' => $est1->id,
        'fecha_hora' => '2026-01-05 08:00:00',
    ]);
    MovimientoAsistencia::factory()->salida()->create([
        'estudiante_id' => $est1->id,
        'fecha_hora' => '2026-01-05 10:00:00',
    ]);

    // est2 permanece 1 hora
    MovimientoAsistencia::factory()->entrada()->create([
        'estudiante_id' => $est2->id,
        'fecha_hora' => '2026-01-05 09:00:00',
    ]);
    MovimientoAsistencia::factory()->salida()->create([
        'estudiante_id' => $est2->id,
        'fecha_hora' => '2026-01-05 10:00:00',
    ]);
});

test('el total de estudiantes cuenta a todos, con o sin asistencia', function () {
    $this->actingAs(crearAdmin())
        ->get('/dashboard')
        ->assertViewHas('totalEstudiantes', 3);
});

test('las asistencias de hoy cuentan estudiantes únicos, no movimientos', function () {
    // Hay 4 movimientos hoy, pero solo 2 estudiantes distintos asistieron.
    $this->actingAs(crearAdmin())
        ->get('/dashboard')
        ->assertViewHas('totalAsistencias', 2);
});

test('la estancia promedio de hoy se calcula sobre los pares entrada-salida', function () {
    // Promedio de 2h y 1h = 1h 30m
    $this->actingAs(crearAdmin())
        ->get('/dashboard')
        ->assertViewHas('estanciaPromedioHoy', '01h 30m');
});

test('el conteo de entradas y salidas de hoy es correcto', function () {
    $this->actingAs(crearAdmin())
        ->get('/dashboard')
        ->assertViewHas('entradasSalidasHoy', function ($datos) {
            return (int) $datos['entradas'] === 2
                && (int) $datos['salidas'] === 2;
        });
});

test('los estudiantes por escuela se agrupan y ordenan por cantidad', function () {
    $this->actingAs(crearAdmin())
        ->get('/dashboard')
        ->assertViewHas('estudiantesPorEscuela', function ($datos) {
            return $datos['labels']->all() === ['Ingenieria', 'Medicina']
                && $datos['data']->map(fn ($v) => (int) $v)->all() === [2, 1];
        });
});

test('los estudiantes por ciclo se etiquetan en numeración romana', function () {
    $this->actingAs(crearAdmin())
        ->get('/dashboard')
        ->assertViewHas('estudiantesPorCiclo', function ($datos) {
            return $datos['labels']->all() === ['Ciclo I', 'Ciclo III']
                && $datos['data']->map(fn ($v) => (int) $v)->all() === [2, 1];
        });
});

test('la estancia promedio por escuela se expresa en minutos', function () {
    $this->actingAs(crearAdmin())
        ->get('/dashboard')
        ->assertViewHas('estanciaPorEscuela', function ($datos) {
            return $datos['labels']->all() === ['Ingenieria', 'Medicina']
                && $datos['data']->map(fn ($v) => (int) $v)->all() === [120, 60];
        });
});

test('la serie de asistencias abarca siempre siete días', function () {
    $this->actingAs(crearAdmin())
        ->get('/dashboard')
        ->assertViewHas('asistenciasPorDia', function ($datos) {
            $data = array_map('intval', $datos['data']);

            // Siete días, con los 2 estudiantes de hoy en la última posición.
            return count($datos['labels']) === 7
                && count($data) === 7
                && end($data) === 2;
        });
});