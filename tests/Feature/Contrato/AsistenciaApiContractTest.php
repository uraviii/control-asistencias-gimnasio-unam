<?php

use App\Models\Estudiante;
use App\Models\Semestre;
use App\Models\SemestreElegido;

/*
|--------------------------------------------------------------------------
| Pruebas de contrato de POST /api/v1/asistencias
|--------------------------------------------------------------------------
|
| Verifican que la API respete el contrato publicado en docs/openapi.yaml:
| códigos de estado, estructura del JSON y tipos de cada campo. Si el código
| se desvía del contrato, el consumidor externo se rompería; estas pruebas
| lo detectan antes.
|
*/

beforeEach(function () {
    Semestre::factory()->create(['semestre' => '2026-I']);
    SemestreElegido::factory()->create(['semestre_elegido' => '2026-I']);

    $this->estudiante = Estudiante::factory()->create([
        'dni' => 12345678,
        'codigo_estudiante' => 20250001,
        'nombre' => 'Juan',
        'apellido' => 'Perez',
    ]);
});

test('responde 201 con la estructura documentada', function () {
    $respuesta = $this->postJson('/api/v1/asistencias', [
        'identificador' => '12345678',
    ]);

    $respuesta
        ->assertCreated()
        ->assertHeader('content-type', 'application/json')
        ->assertJsonStructure([
            'data' => [
                'id',
                'tipo',
                'fecha_hora',
                'semestre',
                'estudiante' => [
                    'id',
                    'codigo_estudiante',
                    'nombre',
                    'apellido',
                ],
            ],
        ]);
});

test('los tipos de cada campo coinciden con el contrato', function () {
    $datos = $this->postJson('/api/v1/asistencias', [
        'identificador' => '12345678',
    ])->json('data');

    expect($datos['id'])->toBeInt()
        ->and($datos['tipo'])->toBeString()
        ->and($datos['fecha_hora'])->toBeString()
        ->and($datos['semestre'])->toBeString()
        ->and($datos['estudiante']['id'])->toBeInt()
        ->and($datos['estudiante']['codigo_estudiante'])->toBeString()
        ->and($datos['estudiante']['nombre'])->toBeString()
        ->and($datos['estudiante']['apellido'])->toBeString();
});

test('el campo tipo solo admite los valores del enum documentado', function () {
    $tipo = $this->postJson('/api/v1/asistencias', [
        'identificador' => '12345678',
    ])->json('data.tipo');

    expect($tipo)->toBeIn(['entrada', 'salida']);
});

test('la fecha se entrega en formato ISO 8601', function () {
    $fecha = $this->postJson('/api/v1/asistencias', [
        'identificador' => '12345678',
    ])->json('data.fecha_hora');

    expect($fecha)->toMatch('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}/');
});

test('acepta tanto el dni como el código de estudiante', function () {
    $this->postJson('/api/v1/asistencias', ['identificador' => '12345678'])
        ->assertCreated();

    $this->postJson('/api/v1/asistencias', ['identificador' => '20250001'])
        ->assertCreated();
});

test('el primer registro del día es entrada y el siguiente salida', function () {
    $primero = $this->postJson('/api/v1/asistencias', ['identificador' => '12345678']);
    $segundo = $this->postJson('/api/v1/asistencias', ['identificador' => '12345678']);

    expect($primero->json('data.tipo'))->toBe('entrada')
        ->and($segundo->json('data.tipo'))->toBe('salida');
});

test('responde 404 con la estructura documentada si el estudiante no existe', function () {
    $this->postJson('/api/v1/asistencias', ['identificador' => '99999999'])
        ->assertNotFound()
        ->assertJsonStructure(['message']);
});

test('responde 422 con la estructura documentada si falta el identificador', function () {
    $this->postJson('/api/v1/asistencias', [])
        ->assertStatus(422)
        ->assertJsonStructure([
            'message',
            'errors' => ['identificador'],
        ]);
});

test('responde 422 si el identificador excede la longitud permitida', function () {
    $this->postJson('/api/v1/asistencias', [
        'identificador' => str_repeat('9', 21),
    ])->assertStatus(422);
});

test('el contrato publicado acompaña a la implementación', function () {
    // El archivo OpenAPI es la fuente de autoridad del contrato: si se pierde,
    // el consumidor externo no tiene referencia contra la cual integrarse.
    expect(file_exists(base_path('docs/openapi.yaml')))->toBeTrue();
});