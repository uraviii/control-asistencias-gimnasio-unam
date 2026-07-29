<?php

use App\Livewire\Asistencias\AsistenciasRegistro;
use App\Models\Estudiante;
use App\Models\Escuela;
use App\Models\MovimientoAsistencia;
use App\Models\Semestre;
use App\Models\SemestreElegido;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Livewire\Livewire;

beforeEach(function () {
    // Asegurar roles básicos en la BD para los tests de validación
    Role::firstOrCreate(['id' => 1], ['nombre' => 'Administrador', 'descripcion' => 'Admin']);
    Role::firstOrCreate(['id' => 2], ['nombre' => 'Entrenador', 'descripcion' => 'Entrenador']);
    Role::firstOrCreate(['id' => 3], ['nombre' => 'Estudiante', 'descripcion' => 'Estudiante']);
});

test('el componente de registro de asistencias inicia bloqueado por defecto', function () {
    Livewire::test(AsistenciasRegistro::class)
        ->assertSet('registroBloqueado', true)
        ->assertSet('mostrarModalAdmin', false);
});

test('inicia desbloqueado si existe la marca kiosco_activo en la sesion', function () {
    Session::put('kiosco_activo', true);

    Livewire::test(AsistenciasRegistro::class)
        ->assertSet('registroBloqueado', false);
});

test('solicitarDesbloqueo abre el modal y resetea credenciales', function () {
    Livewire::test(AsistenciasRegistro::class)
        ->set('adminEmail', 'viejo@correo.com')
        ->set('adminPassword', '123456')
        ->call('solicitarDesbloqueo')
        ->assertSet('mostrarModalAdmin', true)
        ->assertSet('adminEmail', '')
        ->assertSet('adminPassword', '');
});

test('verificarCredenciales falla con credenciales incorrectas', function () {
    $user = User::factory()->create([
        'email' => 'entrenador@gym.unam.pe',
        'password' => Hash::make('secret123'),
        'role_id' => 2,
        'is_active' => true,
    ]);

    Livewire::test(AsistenciasRegistro::class)
        ->set('adminEmail', $user->email)
        ->set('adminPassword', 'clave-incorrecta')
        ->call('verificarCredenciales')
        ->assertHasErrors(['adminEmail' => 'Credenciales incorrectas.']);
});

test('verificarCredenciales falla si el usuario es un Estudiante sin permisos', function () {
    $user = User::factory()->create([
        'email' => 'estudiante@gym.unam.pe',
        'password' => Hash::make('secret123'),
        'role_id' => 3,
        'is_active' => true,
    ]);

    Livewire::test(AsistenciasRegistro::class)
        ->set('adminEmail', $user->email)
        ->set('adminPassword', 'secret123')
        ->call('verificarCredenciales')
        ->assertHasErrors(['adminEmail' => 'No tienes permisos de Entrenador.']);
});

test('verificarCredenciales habilita el kiosco si corresponde a un Entrenador', function () {
    $user = User::factory()->create([
        'name' => 'Profesor Carlos',
        'email' => 'entrenador@gym.unam.pe',
        'password' => Hash::make('secret123'),
        'role_id' => 2,
        'is_active' => true,
    ]);

    Livewire::test(AsistenciasRegistro::class)
        ->set('adminEmail', $user->email)
        ->set('adminPassword', 'secret123')
        ->call('verificarCredenciales')
        ->assertSet('registroBloqueado', false)
        ->assertSet('mostrarModalAdmin', false)
        ->assertDispatched('swal');

    expect(session('kiosco_activo'))->toBeTrue();
    expect(session('kiosco_responsable'))->toBe('Profesor Carlos');
});

test('bloquearRegistro bloquea la terminal y borra los datos de la sesion', function () {
    Session::put('kiosco_activo', true);
    Session::put('kiosco_responsable', 'Profesor Carlos');

    Livewire::test(AsistenciasRegistro::class)
        ->call('bloquearRegistro')
        ->assertSet('registroBloqueado', true)
        ->assertDispatched('swal');

    expect(session()->has('kiosco_activo'))->toBeFalse();
    expect(session()->has('kiosco_responsable'))->toBeFalse();
});

test('submit muestra alerta de error si el estudiante no es encontrado', function () {
    Livewire::test(AsistenciasRegistro::class)
        ->set('entrada', 'DNI_INEXISTENTE')
        ->call('submit')
        ->assertDispatched('swal')
        ->assertSet('entrada', '');
});

test('submit registra la entrada correctamente cuando no hay registros previos hoy', function () {
    $escuela = Escuela::create(['escuela' => 'Ingeniería de Sistemas']);
    $estudiante = Estudiante::create([
        'codigo_estudiante' => '20230001',
        'dni' => '76543210',
        'nombre' => 'Juan',
        'apellido' => 'Pérez',
        'email' => 'juan.perez@unam.edu.pe',
        'escuela_id' => $escuela->id,
        'ciclo' => 5,
    ]);

    $semestre = Semestre::create(['semestre' => '2026-I']);
    SemestreElegido::create(['semestre_elegido' => '2026-I']);

    Livewire::test(AsistenciasRegistro::class)
        ->set('entrada', '76543210')
        ->call('submit')
        ->assertSet('successMessage', true)
        ->assertSet('lastStudentName', 'Juan')
        ->assertSet('lastStatus', 'entrada')
        ->assertSet('entrada', '');

    $this->assertDatabaseHas('movimientos_asistencia', [
        'estudiante_id' => $estudiante->id,
        'tipo' => 'entrada',
        'semestre_id' => $semestre->id,
    ]);
});

test('submit registra la salida si el ultimo movimiento de hoy fue entrada', function () {
    $escuela = Escuela::create(['escuela' => 'Medicina']);
    $estudiante = Estudiante::create([
        'codigo_estudiante' => '20230002',
        'dni' => '88888888',
        'nombre' => 'María',
        'apellido' => 'Gómez',
        'email' => 'maria.gomez@unam.edu.pe',
        'escuela_id' => $escuela->id,
        'ciclo' => 3,
    ]);

    $semestre = Semestre::create(['semestre' => '2026-I']);
    SemestreElegido::create(['semestre_elegido' => '2026-I']);

    // Crear un movimiento de entrada previo hoy
    MovimientoAsistencia::create([
        'estudiante_id' => $estudiante->id,
        'fecha_hora' => Carbon::now()->subHours(2),
        'tipo' => 'entrada',
        'semestre_id' => $semestre->id,
    ]);

    Livewire::test(AsistenciasRegistro::class)
        ->set('entrada', '20230002')
        ->call('submit')
        ->assertSet('successMessage', true)
        ->assertSet('lastStudentName', 'María')
        ->assertSet('lastStatus', 'salida');

    $this->assertDatabaseHas('movimientos_asistencia', [
        'estudiante_id' => $estudiante->id,
        'tipo' => 'salida',
        'semestre_id' => $semestre->id,
    ]);
});

test('resetForm limpia la informacion del panel de exito', function () {
    Livewire::test(AsistenciasRegistro::class)
        ->set('successMessage', true)
        ->set('lastStudentName', 'Juan')
        ->set('lastStatus', 'entrada')
        ->set('lastTime', '10:00:00 AM')
        ->call('resetForm')
        ->assertSet('successMessage', false)
        ->assertSet('lastStudentName', '')
        ->assertSet('lastStatus', '')
        ->assertSet('lastTime', '');
});
