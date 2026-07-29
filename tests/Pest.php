<?php

use App\Models\Estudiante;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;

/*
|--------------------------------------------------------------------------
| Fecha base de las pruebas
|--------------------------------------------------------------------------
|
| Toda la lógica de asistencias depende de "hoy" y "ahora": el registro decide
| entrada/salida según el último movimiento DEL DÍA, y el dashboard agrupa por
| fecha. Sin congelar el reloj, las pruebas darían resultados distintos según
| la hora en que se ejecuten y fallarían de forma intermitente cerca de la
| medianoche.
|
| Se eligió un LUNES a propósito, porque los horarios de actividades usan
| dia_semana = 1 (lunes) como valor por defecto.
|
*/
const FECHA_BASE_PRUEBAS = '2026-01-05 08:00:00';

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| El congelamiento del reloj va encadenado a pest(), NO como un beforeEach()
| suelto: un beforeEach() propio dentro de un archivo de pruebas reemplaza al
| global, y los archivos que lo definen se quedarían con el reloj real.
|
*/

pest()->extend(Tests\TestCase::class)
    ->use(RefreshDatabase::class)
    ->beforeEach(function () {
        Carbon::setTestNow(FECHA_BASE_PRUEBAS);
    })
    ->afterEach(function () {
        Carbon::setTestNow();
    })
    ->in('Feature', 'Unit');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Helpers de creación de usuarios
|--------------------------------------------------------------------------
|
| Evitan repetir el emparejamiento usuario-rol en cada prueba. Buscan el rol
| por nombre (sembrado por RolesSeeder) en lugar de fijar el ID a mano.
|
*/

function crearUsuarioConRol(string $nombreRol, array $atributos = []): User
{
    $rol = Role::where('nombre', $nombreRol)->firstOrFail();

    return User::factory()->create(array_merge(['role_id' => $rol->id], $atributos));
}

function crearAdmin(array $atributos = []): User
{
    return crearUsuarioConRol('Administrador', $atributos);
}

function crearEntrenador(array $atributos = []): User
{
    return crearUsuarioConRol('Entrenador', $atributos);
}

function crearUsuarioEstudiante(array $atributos = []): User
{
    return crearUsuarioConRol('Estudiante', $atributos);
}

/**
 * Crea un perfil de Estudiante con su cuenta de acceso ya vinculada.
 */
function crearEstudianteConCuenta(array $atributosEstudiante = []): Estudiante
{
    $user = crearUsuarioEstudiante();

    return Estudiante::factory()->create(
        array_merge(['user_id' => $user->id], $atributosEstudiante)
    );
}