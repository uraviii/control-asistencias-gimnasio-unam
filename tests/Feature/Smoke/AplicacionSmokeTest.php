<?php

use App\Livewire\Asistencias\AsistenciasRegistro;
use App\Models\Estudiante;
use App\Models\MovimientoAsistencia;
use App\Models\Semestre;
use App\Models\SemestreElegido;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

test('la aplicación usa la base exclusiva de pruebas y mysql responde', function () {
    expect(config('database.default'))
        ->toBe('mysql');

    expect(config('database.connections.mysql.database'))
        ->toBe('control_asistencias_gym_testing');

    $resultado = DB::selectOne('SELECT 1 AS ok');

    expect((int) $resultado->ok)->toBe(1);

    $tablasCriticas = [
        (new User())->getTable(),
        (new Estudiante())->getTable(),
        (new MovimientoAsistencia())->getTable(),
        (new Semestre())->getTable(),
        'sessions',
    ];

    foreach ($tablasCriticas as $tabla) {
        expect(Schema::hasTable($tabla))->toBeTrue();
    }
});

test('las páginas públicas principales cargan correctamente', function () {
    $this->get('/')
        ->assertOk()
        ->assertSeeLivewire(AsistenciasRegistro::class);

    $this->get('/login')
        ->assertOk()
        ->assertSeeVolt('pages.auth.login');
});

test('los usuarios autorizados pueden abrir los módulos principales', function () {
    Semestre::factory()->create([
        'semestre' => '2026-I',
    ]);

    SemestreElegido::factory()->create([
        'semestre_elegido' => '2026-I',
    ]);

    $administrador = User::factory()->create([
        'name' => 'Administrador Smoke',
        'email' => 'admin.smoke@unam.edu.pe',
        'role_id' => 1,
        'is_active' => 1,
    ]);

    $entrenador = User::factory()->create([
        'name' => 'Entrenador Smoke',
        'email' => 'entrenador.smoke@unam.edu.pe',
        'role_id' => 2,
        'is_active' => 1,
    ]);

    // Rutas permitidas para el administrador.
    $this->actingAs($administrador);

    $this->get('/dashboard')->assertOk();
    $this->get('/reportes')->assertOk();

    // La gestión de asistencias corresponde al entrenador.
    $this->actingAs($entrenador);

    $this->get('/asistencias')->assertOk();
});

test('la api de asistencias está disponible y valida las solicitudes', function () {
    $this->postJson('/api/v1/asistencias', [])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['identificador']);
});