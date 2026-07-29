<?php

use App\Livewire\Asistencias\AsistenciasRegistro;
use App\Models\Estudiante;
use App\Models\MovimientoAsistencia;
use App\Models\Semestre;
use App\Models\SemestreElegido;
use Livewire\Livewire;

beforeEach(function () {
    $this->semestre = Semestre::factory()->create([
        'semestre' => '2026-I',
    ]);

    SemestreElegido::factory()->create([
        'semestre_elegido' => '2026-I',
    ]);

    $this->estudiante = Estudiante::factory()->create([
        'dni' => 87654321,
        'codigo_estudiante' => 20260001,
        'nombre' => 'Franco',
        'apellido' => 'Santi',
    ]);
});

test('el estudiante registra una entrada y posteriormente una salida', function () {
    $tablaMovimientos = (new MovimientoAsistencia())->getTable();

    // Paso 1: comprobar que la página de asistencia funciona.
    $this->get('/')
        ->assertOk()
        ->assertSeeLivewire(AsistenciasRegistro::class);

    // Paso 2: primer escaneo del DNI.
    Livewire::test(AsistenciasRegistro::class)
        ->set('entrada', '87654321')
        ->call('submit')
        ->assertHasNoErrors()
        ->assertSet('lastStatus', 'entrada')
        ->assertSet('successMessage', true);

    // Paso 3: comprobar la entrada directamente en MySQL.
    $this->assertDatabaseHas($tablaMovimientos, [
        'estudiante_id' => $this->estudiante->id,
        'semestre_id' => $this->semestre->id,
        'tipo' => 'entrada',
    ]);

    // Paso 4: segundo escaneo del mismo estudiante.
    Livewire::test(AsistenciasRegistro::class)
        ->set('entrada', '87654321')
        ->call('submit')
        ->assertHasNoErrors()
        ->assertSet('lastStatus', 'salida')
        ->assertSet('successMessage', true);

    // Paso 5: comprobar la salida directamente en MySQL.
    $this->assertDatabaseHas($tablaMovimientos, [
        'estudiante_id' => $this->estudiante->id,
        'semestre_id' => $this->semestre->id,
        'tipo' => 'salida',
    ]);

    // Paso 6: verificar el resultado final y el orden.
    $movimientos = MovimientoAsistencia::query()
        ->where('estudiante_id', $this->estudiante->id)
        ->orderBy('id')
        ->get();

    expect($movimientos->pluck('tipo')->all())
        ->toBe(['entrada', 'salida']);

    expect($movimientos->pluck('semestre_id')->unique()->values()->all())
        ->toBe([$this->semestre->id]);

    $this->assertDatabaseCount($tablaMovimientos, 2);
});