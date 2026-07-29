<?php

use App\Livewire\Asistencias\AsistenciasLista;
use App\Models\Estudiante;
use App\Models\MovimientoAsistencia;
use App\Models\Semestre;
use Illuminate\Support\Carbon;
use Livewire\Livewire;

beforeEach(function () {
    $this->semestreActual = Semestre::factory()->create(['semestre' => '2026-I']);
    $this->semestreAnterior = Semestre::factory()->create(['semestre' => '2025-II']);

    $this->juan = Estudiante::factory()->create([
        'nombre' => 'Juan',
        'apellido' => 'Perez',
        'codigo_estudiante' => 20250001,
    ]);

    $this->maria = Estudiante::factory()->create([
        'nombre' => 'Maria',
        'apellido' => 'Lopez',
        'codigo_estudiante' => 20250002,
    ]);

    // Juan: entrada y salida hoy, semestre actual
    MovimientoAsistencia::factory()->entrada()->create([
        'estudiante_id' => $this->juan->id,
        'semestre_id' => $this->semestreActual->id,
        'fecha_hora' => Carbon::parse(FECHA_BASE_PRUEBAS),
    ]);
    MovimientoAsistencia::factory()->salida()->create([
        'estudiante_id' => $this->juan->id,
        'semestre_id' => $this->semestreActual->id,
        'fecha_hora' => Carbon::parse(FECHA_BASE_PRUEBAS)->addHours(2),
    ]);

    // Maria: una entrada hace tres días, semestre anterior
    MovimientoAsistencia::factory()->entrada()->create([
        'estudiante_id' => $this->maria->id,
        'semestre_id' => $this->semestreAnterior->id,
        'fecha_hora' => Carbon::parse(FECHA_BASE_PRUEBAS)->subDays(3),
    ]);

    $this->actingAs(crearEntrenador());
});

test('sin filtros se listan todos los movimientos', function () {
    $movimientos = Livewire::test(AsistenciasLista::class)->viewData('movimientos');

    expect($movimientos->total())->toBe(3);
});

test('filtra por tipo de movimiento', function () {
    $movimientos = Livewire::test(AsistenciasLista::class)
        ->set('tipoMovimiento', 'salida')
        ->viewData('movimientos');

    expect($movimientos->total())->toBe(1);
});

test('filtra por semestre', function () {
    $movimientos = Livewire::test(AsistenciasLista::class)
        ->set('perSemestre', $this->semestreAnterior->id)
        ->viewData('movimientos');

    expect($movimientos->total())->toBe(1);
});

test('filtra desde una fecha de inicio', function () {
    $movimientos = Livewire::test(AsistenciasLista::class)
        ->set('fechaInicio', Carbon::parse(FECHA_BASE_PRUEBAS)->toDateString())
        ->viewData('movimientos');

    // Solo los dos de hoy; el de hace tres días queda fuera.
    expect($movimientos->total())->toBe(2);
});

test('filtra hasta una fecha de fin', function () {
    $movimientos = Livewire::test(AsistenciasLista::class)
        ->set('fechaFin', Carbon::parse(FECHA_BASE_PRUEBAS)->subDay()->toDateString())
        ->viewData('movimientos');

    expect($movimientos->total())->toBe(1);
});

test('busca por nombre del estudiante', function () {
    $movimientos = Livewire::test(AsistenciasLista::class)
        ->set('search', 'Maria')
        ->viewData('movimientos');

    expect($movimientos->total())->toBe(1);
});

test('busca por código de estudiante', function () {
    $movimientos = Livewire::test(AsistenciasLista::class)
        ->set('search', '20250001')
        ->viewData('movimientos');

    expect($movimientos->total())->toBe(2);
});

test('restablecer filtros vuelve a mostrar todo', function () {
    $componente = Livewire::test(AsistenciasLista::class)
        ->set('tipoMovimiento', 'salida')
        ->set('search', 'Maria');

    expect($componente->viewData('movimientos')->total())->toBe(0);

    $componente->call('resetFilters');

    expect($componente->viewData('movimientos')->total())->toBe(3);
});