<?php

use App\Livewire\Asistencias\AsistenciasRegistro;
use App\Models\Estudiante;
use App\Models\MovimientoAsistencia;
use App\Models\Semestre;
use App\Models\SemestreElegido;
use Illuminate\Support\Carbon;
use Livewire\Livewire;

/**
 * El componente resuelve el semestre en dos pasos: lee el nombre desde la
 * tabla de configuración semestre_elegido y luego busca el registro con ese
 * nombre en la tabla semestres. Ambos deben coincidir.
 */
function configurarSemestreActivo(string $nombre = '2026-I'): Semestre
{
    $semestre = Semestre::factory()->create(['semestre' => $nombre]);
    SemestreElegido::factory()->create(['semestre_elegido' => $nombre]);

    return $semestre;
}

/*
|--------------------------------------------------------------------------
| Comportamiento 1: alternancia entrada / salida
|--------------------------------------------------------------------------
*/

test('el primer registro del día es entrada y los siguientes alternan', function () {
    configurarSemestreActivo();
    Estudiante::factory()->create(['dni' => 12345678]);

    // Primer escaneo del día -> entrada
    Livewire::test(AsistenciasRegistro::class)
        ->set('entrada', '12345678')
        ->call('submit')
        ->assertSet('lastStatus', 'entrada')
        ->assertSet('successMessage', true);

    // Segundo escaneo -> salida
    Livewire::test(AsistenciasRegistro::class)
        ->set('entrada', '12345678')
        ->call('submit')
        ->assertSet('lastStatus', 'salida');

    // Tercer escaneo -> vuelve a entrada
    Livewire::test(AsistenciasRegistro::class)
        ->set('entrada', '12345678')
        ->call('submit')
        ->assertSet('lastStatus', 'entrada');

    expect(MovimientoAsistencia::orderBy('id')->pluck('tipo')->all())
        ->toBe(['entrada', 'salida', 'entrada']);
});

test('una entrada sin salida del día anterior no afecta el primer registro de hoy', function () {
    configurarSemestreActivo();
    $estudiante = Estudiante::factory()->create(['dni' => 12345678]);

    // El estudiante entró ayer y nunca marcó salida.
    MovimientoAsistencia::factory()->entrada()->create([
        'estudiante_id' => $estudiante->id,
        'fecha_hora' => Carbon::now()->subDay(),
    ]);

    // Hoy debe contar como entrada, no como salida: la búsqueda del último
    // movimiento está acotada al día en curso.
    Livewire::test(AsistenciasRegistro::class)
        ->set('entrada', '12345678')
        ->call('submit')
        ->assertSet('lastStatus', 'entrada');
});

/*
|--------------------------------------------------------------------------
| Comportamiento 2: identificador inexistente
|--------------------------------------------------------------------------
*/

test('un identificador inexistente no registra movimiento y notifica el error', function () {
    configurarSemestreActivo();

    Livewire::test(AsistenciasRegistro::class)
        ->set('entrada', '99999999')
        ->call('submit')
        ->assertDispatched('swal')
        ->assertSet('entrada', '')
        ->assertSet('successMessage', false);

    expect(MovimientoAsistencia::count())->toBe(0);
});

test('el identificador es obligatorio', function () {
    configurarSemestreActivo();

    Livewire::test(AsistenciasRegistro::class)
        ->set('entrada', '')
        ->call('submit')
        ->assertHasErrors(['entrada' => 'required']);

    expect(MovimientoAsistencia::count())->toBe(0);
});

/*
|--------------------------------------------------------------------------
| Comportamiento 3: búsqueda por DNI o por código de estudiante
|--------------------------------------------------------------------------
*/

test('encuentra al estudiante por su dni', function () {
    configurarSemestreActivo();
    $estudiante = Estudiante::factory()->create([
        'dni' => 12345678,
        'codigo_estudiante' => 20250001,
    ]);

    Livewire::test(AsistenciasRegistro::class)
        ->set('entrada', '12345678')
        ->call('submit')
        ->assertSet('successMessage', true);

    expect(MovimientoAsistencia::first()->estudiante_id)->toBe($estudiante->id);
});

test('encuentra al estudiante por su código de estudiante', function () {
    configurarSemestreActivo();
    $estudiante = Estudiante::factory()->create([
        'dni' => 12345678,
        'codigo_estudiante' => 20250001,
    ]);

    Livewire::test(AsistenciasRegistro::class)
        ->set('entrada', '20250001')
        ->call('submit')
        ->assertSet('successMessage', true);

    expect(MovimientoAsistencia::first()->estudiante_id)->toBe($estudiante->id);
});

/*
|--------------------------------------------------------------------------
| Comportamiento 4: asociación al semestre activo
|--------------------------------------------------------------------------
*/

test('asocia el movimiento al semestre activo configurado', function () {
    // Semestre antiguo que NO debe usarse.
    Semestre::factory()->create(['semestre' => '2025-II']);

    $semestreActivo = configurarSemestreActivo('2026-I');
    Estudiante::factory()->create(['dni' => 12345678]);

    Livewire::test(AsistenciasRegistro::class)
        ->set('entrada', '12345678')
        ->call('submit');

    expect(MovimientoAsistencia::first()->semestre_id)->toBe($semestreActivo->id);
});

test('registra el movimiento aunque no haya semestre activo configurado', function () {
    // La versión actual del componente ya no emite advertencia cuando falta el
    // semestre: guarda el movimiento con semestre_id nulo y continúa en silencio.
    Estudiante::factory()->create(['dni' => 12345678]);

    Livewire::test(AsistenciasRegistro::class)
        ->set('entrada', '12345678')
        ->call('submit')
        ->assertNotDispatched('swal')
        ->assertSet('successMessage', true);

    expect(MovimientoAsistencia::count())->toBe(1);
    expect(MovimientoAsistencia::first()->semestre_id)->toBeNull();
});

/*
|--------------------------------------------------------------------------
| Prueba de regresión que protege el arreglo: si alguien revierte el ->latest('id'), este test falla
|--------------------------------------------------------------------------
*/

test('la alternancia se mantiene aunque dos marcas caigan en el mismo segundo', function () {
    configurarSemestreActivo();
    Estudiante::factory()->create(['dni' => 12345678]);

    // El reloj está congelado, así que ambas marcas comparten el mismo
    // timestamp exacto. El desempate por id (latest('id')) es lo que impide
    // que la segunda vuelva a registrarse como entrada.
    Livewire::test(AsistenciasRegistro::class)
        ->set('entrada', '12345678')
        ->call('submit')
        ->assertSet('lastStatus', 'entrada');

    Livewire::test(AsistenciasRegistro::class)
        ->set('entrada', '12345678')
        ->call('submit')
        ->assertSet('lastStatus', 'salida');

    expect(MovimientoAsistencia::orderBy('id')->pluck('tipo')->all())
        ->toBe(['entrada', 'salida']);
});