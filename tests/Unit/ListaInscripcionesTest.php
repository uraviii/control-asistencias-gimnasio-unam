<?php

use App\Livewire\Inscripciones\ListaInscripciones;
use App\Models\Estudiante;
use App\Models\Escuela;
use App\Models\Inscripcion;
use App\Models\Semestre;
use App\Models\SemestreElegido;
use App\Models\User;
use App\Models\Role;
use Livewire\Livewire;

beforeEach(function () {
    Role::firstOrCreate(['id' => 1], ['nombre' => 'Administrador', 'descripcion' => 'Admin']);
    Role::firstOrCreate(['id' => 2], ['nombre' => 'Entrenador', 'descripcion' => 'Entrenador']);
    Role::firstOrCreate(['id' => 3], ['nombre' => 'Estudiante', 'descripcion' => 'Estudiante']);
});

test('el componente inicializa correctamente con el semestre activo y catalogos', function () {
    $semestre = Semestre::create(['semestre' => '2026-I']);
    SemestreElegido::create(['semestre_elegido' => '2026-I']);
    $escuela = Escuela::create(['escuela' => 'Sistemas']);

    Livewire::test(ListaInscripciones::class)
        ->assertSet('semestreActualNombre', '2026-I')
        ->assertSet('semestreSeleccionadoId', $semestre->id)
        ->assertCount('escuelas', 1);
});

test('openModal abre la ventana modal y resetea el buscador modal', function () {
    Livewire::test(ListaInscripciones::class)
        ->set('searchModal', 'búsqueda previa')
        ->call('openModal')
        ->assertSet('showModal', true)
        ->assertSet('searchModal', '');
});

test('el buscador del modal requiere al menos 3 caracteres y excluye usuarios inactivos o ya inscritos', function () {
    $semestre = Semestre::create(['semestre' => '2026-I']);
    SemestreElegido::create(['semestre_elegido' => '2026-I']);
    $escuela = Escuela::create(['escuela' => 'Sistemas']);

    // Estudiante 1: Activo y disponible para inscribir
    $user1 = User::factory()->create(['name' => 'Carlos A. Lopez', 'is_active' => true, 'role_id' => 3]);
    $estudiante1 = Estudiante::create([
        'codigo_estudiante' => '20260001',
        'dni' => '10000001',
        'nombre' => 'Carlos A.',
        'apellido' => 'Lopez',
        'email' => $user1->email,
        'escuela_id' => $escuela->id,
        'ciclo' => 1,
        'user_id' => $user1->id,
    ]);

    // Estudiante 2: Inactivo (NO debe aparecer)
    $user2 = User::factory()->create(['name' => 'Carlos B. Perez', 'is_active' => false, 'role_id' => 3]);
    Estudiante::create([
        'codigo_estudiante' => '20260002',
        'dni' => '10000002',
        'nombre' => 'Carlos B.',
        'apellido' => 'Perez',
        'email' => $user2->email,
        'escuela_id' => $escuela->id,
        'ciclo' => 1,
        'user_id' => $user2->id,
    ]);

    // Estudiante 3: Ya inscrito en este semestre (NO debe aparecer)
    $user3 = User::factory()->create(['name' => 'Carlos C. Silva', 'is_active' => true, 'role_id' => 3]);
    $estudiante3 = Estudiante::create([
        'codigo_estudiante' => '20260003',
        'dni' => '10000003',
        'nombre' => 'Carlos C.',
        'apellido' => 'Silva',
        'email' => $user3->email,
        'escuela_id' => $escuela->id,
        'ciclo' => 1,
        'user_id' => $user3->id,
    ]);
    Inscripcion::create([
        'estudiante_id' => $estudiante3->id,
        'semestre_id' => $semestre->id,
        'estado' => 'inscrito',
    ]);

    // Prueba con menos de 3 caracteres -> No busca
    Livewire::test(ListaInscripciones::class)
        ->set('searchModal', 'Ca')
        ->assertViewHas('estudiantesParaInscribir', function ($lista) {
            return count($lista) === 0;
        });

    // Prueba con 3 o más caracteres -> Debe devolver solo a Carlos 1
    Livewire::test(ListaInscripciones::class)
        ->set('searchModal', 'Carlos')
        ->assertViewHas('estudiantesParaInscribir', function ($lista) use ($estudiante1) {
            return count($lista) === 1 && $lista->first()->id === $estudiante1->id;
        });
});

test('inscribirEstudiante muestra alerta de error si no hay semestre seleccionado', function () {
    Livewire::test(ListaInscripciones::class)
        ->set('semestreSeleccionadoId', null)
        ->call('inscribirEstudiante', 1)
        ->assertDispatched('swal');
});

test('inscribirEstudiante rechaza inscribir a un estudiante sin usuario activo', function () {
    $semestre = Semestre::create(['semestre' => '2026-I']);
    $escuela = Escuela::create(['escuela' => 'Medicina']);

    $user = User::factory()->create(['is_active' => false, 'role_id' => 3]);
    $estudiante = Estudiante::create([
        'codigo_estudiante' => '20260005',
        'dni' => '55554444',
        'nombre' => 'Inactivo',
        'apellido' => 'User',
        'email' => $user->email,
        'escuela_id' => $escuela->id,
        'ciclo' => 2,
        'user_id' => $user->id,
    ]);

    Livewire::test(ListaInscripciones::class)
        ->set('semestreSeleccionadoId', $semestre->id)
        ->call('inscribirEstudiante', $estudiante->id)
        ->assertDispatched('swal');

    $this->assertDatabaseMissing('inscripciones', [
        'estudiante_id' => $estudiante->id,
        'semestre_id' => $semestre->id,
    ]);
});

test('inscribirEstudiante advierte si el estudiante ya esta inscrito', function () {
    $semestre = Semestre::create(['semestre' => '2026-I']);
    $escuela = Escuela::create(['escuela' => 'Derecho']);

    $user = User::factory()->create(['is_active' => true, 'role_id' => 3]);
    $estudiante = Estudiante::create([
        'codigo_estudiante' => '20260006',
        'dni' => '66665555',
        'nombre' => 'Juan',
        'apellido' => 'Díaz',
        'email' => $user->email,
        'escuela_id' => $escuela->id,
        'ciclo' => 3,
        'user_id' => $user->id,
    ]);

    Inscripcion::create([
        'estudiante_id' => $estudiante->id,
        'semestre_id' => $semestre->id,
        'estado' => 'inscrito',
    ]);

    Livewire::test(ListaInscripciones::class)
        ->set('semestreSeleccionadoId', $semestre->id)
        ->call('inscribirEstudiante', $estudiante->id)
        ->assertDispatched('swal');
});

test('inscribirEstudiante inscribe exitosamente a un estudiante valido', function () {
    $semestre = Semestre::create(['semestre' => '2026-I']);
    $escuela = Escuela::create(['escuela' => 'Sistemas']);

    $user = User::factory()->create(['is_active' => true, 'role_id' => 3]);
    $estudiante = Estudiante::create([
        'codigo_estudiante' => '20260007',
        'dni' => '77776666',
        'nombre' => 'Fernando',
        'apellido' => 'Ruiz',
        'email' => $user->email,
        'escuela_id' => $escuela->id,
        'ciclo' => 4,
        'user_id' => $user->id,
    ]);

    Livewire::test(ListaInscripciones::class)
        ->set('semestreSeleccionadoId', $semestre->id)
        ->call('inscribirEstudiante', $estudiante->id)
        ->assertDispatched('swal')
        ->assertSet('showModal', false)
        ->assertSet('searchModal', '');

    $this->assertDatabaseHas('inscripciones', [
        'estudiante_id' => $estudiante->id,
        'semestre_id' => $semestre->id,
        'estado' => 'inscrito',
    ]);
});

test('cambiarEstadoInscripcion alterna correctamente entre inscrito y retirado', function () {
    $semestre = Semestre::create(['semestre' => '2026-I']);
    $escuela = Escuela::create(['escuela' => 'Sistemas']);

    $user = User::factory()->create(['is_active' => true, 'role_id' => 3]);
    $estudiante = Estudiante::create([
        'codigo_estudiante' => '20260008',
        'dni' => '88887777',
        'nombre' => 'Valeria',
        'apellido' => 'Morales',
        'email' => $user->email,
        'escuela_id' => $escuela->id,
        'ciclo' => 5,
        'user_id' => $user->id,
    ]);

    $inscripcion = Inscripcion::create([
        'estudiante_id' => $estudiante->id,
        'semestre_id' => $semestre->id,
        'estado' => 'inscrito',
    ]);

    // Cambiar a retirado
    Livewire::test(ListaInscripciones::class)
        ->call('cambiarEstadoInscripcion', $inscripcion->id)
        ->assertDispatched('swal');

    expect($inscripcion->fresh()->estado)->toBe('retirado');

    // Cambiar de vuelta a inscrito
    Livewire::test(ListaInscripciones::class)
        ->call('cambiarEstadoInscripcion', $inscripcion->id)
        ->assertDispatched('swal');

    expect($inscripcion->fresh()->estado)->toBe('inscrito');
});

test('eliminarInscripcion remueve el registro de la base de datos', function () {
    $semestre = Semestre::create(['semestre' => '2026-I']);
    $escuela = Escuela::create(['escuela' => 'Sistemas']);

    $user = User::factory()->create(['is_active' => true, 'role_id' => 3]);
    $estudiante = Estudiante::create([
        'codigo_estudiante' => '20260009',
        'dni' => '99998888',
        'nombre' => 'David',
        'apellido' => 'Vega',
        'email' => $user->email,
        'escuela_id' => $escuela->id,
        'ciclo' => 1,
        'user_id' => $user->id,
    ]);

    $inscripcion = Inscripcion::create([
        'estudiante_id' => $estudiante->id,
        'semestre_id' => $semestre->id,
        'estado' => 'inscrito',
    ]);

    Livewire::test(ListaInscripciones::class)
        ->call('eliminarInscripcion', $inscripcion->id)
        ->assertDispatched('swal');

    $this->assertDatabaseMissing('inscripciones', ['id' => $inscripcion->id]);
});

test('resetFilters restablece los filtros de busqueda a sus valores por defecto', function () {
    Livewire::test(ListaInscripciones::class)
        ->set('searchTable', 'FiltroTexto')
        ->set('estadoFilter', 'inscrito')
        ->set('perEscuela', '1')
        ->call('resetFilters')
        ->assertSet('searchTable', '')
        ->assertSet('estadoFilter', '')
        ->assertSet('perEscuela', '');
});
