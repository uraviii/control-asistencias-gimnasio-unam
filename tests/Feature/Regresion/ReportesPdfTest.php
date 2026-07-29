<?php

use App\Livewire\Reportes\ReportesAsistencias;
use App\Models\Escuela;
use App\Models\Estudiante;
use App\Models\MovimientoAsistencia;
use Illuminate\Support\Carbon;
use Livewire\Livewire;

beforeEach(function () {
    $this->ingenieria = Escuela::factory()->create(['escuela' => 'Ingenieria']);
    $this->medicina = Escuela::factory()->create(['escuela' => 'Medicina']);

    $this->estIngenieria = Estudiante::factory()->create(['escuela_id' => $this->ingenieria->id]);
    $this->estMedicina = Estudiante::factory()->create(['escuela_id' => $this->medicina->id]);

    MovimientoAsistencia::factory()->entrada()->create([
        'estudiante_id' => $this->estIngenieria->id,
        'fecha_hora' => Carbon::parse(FECHA_BASE_PRUEBAS),
    ]);

    MovimientoAsistencia::factory()->entrada()->create([
        'estudiante_id' => $this->estMedicina->id,
        'fecha_hora' => Carbon::parse(FECHA_BASE_PRUEBAS)->subDays(5),
    ]);

    $this->actingAs(crearAdmin());
});

test('sin filtros el reporte incluye todos los movimientos', function () {
    $movimientos = Livewire::test(ReportesAsistencias::class)->viewData('movimientos');

    expect($movimientos->total())->toBe(2);
});

test('el reporte filtra por escuela', function () {
    $movimientos = Livewire::test(ReportesAsistencias::class)
        ->set('perEscuela', $this->medicina->id)
        ->viewData('movimientos');

    expect($movimientos->total())->toBe(1);
});

test('el reporte filtra por estudiante', function () {
    $movimientos = Livewire::test(ReportesAsistencias::class)
        ->set('perEstudiante', $this->estIngenieria->id)
        ->viewData('movimientos');

    expect($movimientos->total())->toBe(1);
});

test('el reporte filtra por rango de fechas incluyendo los días extremos', function () {
    $movimientos = Livewire::test(ReportesAsistencias::class)
        ->set('rangoFechas.inicio', Carbon::parse(FECHA_BASE_PRUEBAS)->subDays(5)->toDateString())
        ->set('rangoFechas.fin', Carbon::parse(FECHA_BASE_PRUEBAS)->subDays(5)->toDateString())
        ->viewData('movimientos');

    // El rango de un solo día debe incluir el movimiento de ese día completo.
    expect($movimientos->total())->toBe(1);
});

test('el pdf se genera sin errores', function () {
    Livewire::test(ReportesAsistencias::class)
        ->call('downloadPdf')
        ->assertFileDownloaded();
});

test('el pdf se genera aunque no haya movimientos que reportar', function () {
    MovimientoAsistencia::query()->delete();

    Livewire::test(ReportesAsistencias::class)
        ->call('downloadPdf')
        ->assertFileDownloaded();
});