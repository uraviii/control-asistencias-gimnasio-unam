<?php

use App\Models\User;

/*
|--------------------------------------------------------------------------
| Mapa de rutas protegidas por rol (ver routes/web.php)
|--------------------------------------------------------------------------
*/

dataset('rutasSoloAdmin', [
    '/table',
    '/estudiantes',
    '/reportes',
]);

dataset('rutasSoloEntrenador', [
    '/lista-inscripciones',
    '/asistencias',
    '/gestion-actividades',
    '/gestion-ejercicios',
    '/gestion-rutinas',
    '/asignar-rutinas',
]);

dataset('rutasSoloEstudiante', [
    '/portal',
    '/mis-reservas',
    '/mis-rutinas',
    '/mi-historial',
    '/mi-calendario',
]);

dataset('todasLasRutasProtegidas', [
    '/dashboard',
    '/profile',
    '/table',
    '/estudiantes',
    '/reportes',
    '/lista-inscripciones',
    '/asistencias',
    '/gestion-actividades',
    '/gestion-ejercicios',
    '/gestion-rutinas',
    '/asignar-rutinas',
    '/portal',
    '/mis-reservas',
    '/mis-rutinas',
    '/mi-historial',
    '/mi-calendario',
]);

/*
|--------------------------------------------------------------------------
| Accesos denegados (403)
|--------------------------------------------------------------------------
*/

test('un entrenador no accede a las rutas exclusivas del administrador', function (string $ruta) {
    $this->actingAs(crearEntrenador())->get($ruta)->assertForbidden();
})->with('rutasSoloAdmin');

test('un estudiante no accede a las rutas exclusivas del administrador', function (string $ruta) {
    $this->actingAs(crearUsuarioEstudiante())->get($ruta)->assertForbidden();
})->with('rutasSoloAdmin');

test('un administrador no accede a las rutas exclusivas del entrenador', function (string $ruta) {
    $this->actingAs(crearAdmin())->get($ruta)->assertForbidden();
})->with('rutasSoloEntrenador');

test('un estudiante no accede a las rutas exclusivas del entrenador', function (string $ruta) {
    $this->actingAs(crearUsuarioEstudiante())->get($ruta)->assertForbidden();
})->with('rutasSoloEntrenador');

test('un administrador no accede a las rutas exclusivas del estudiante', function (string $ruta) {
    $this->actingAs(crearAdmin())->get($ruta)->assertForbidden();
})->with('rutasSoloEstudiante');

test('un entrenador no accede a las rutas exclusivas del estudiante', function (string $ruta) {
    $this->actingAs(crearEntrenador())->get($ruta)->assertForbidden();
})->with('rutasSoloEstudiante');

test('un usuario sin rol asignado no accede a rutas protegidas por rol', function (string $ruta) {
    // role_id null: el middleware debe rechazarlo, no permitirlo por omisión.
    $this->actingAs(User::factory()->create(['role_id' => null]))
        ->get($ruta)
        ->assertForbidden();
})->with('rutasSoloAdmin');

/*
|--------------------------------------------------------------------------
| Accesos permitidos
|--------------------------------------------------------------------------
*/

test('un administrador accede a sus rutas', function (string $ruta) {
    $this->actingAs(crearAdmin())->get($ruta)->assertOk();
})->with('rutasSoloAdmin');

test('un entrenador accede a sus rutas', function (string $ruta) {
    $this->actingAs(crearEntrenador())->get($ruta)->assertOk();
})->with('rutasSoloEntrenador');

test('un estudiante accede a sus rutas', function (string $ruta) {
    // Las vistas del portal dependen del perfil de Estudiante vinculado.
    $estudiante = crearEstudianteConCuenta();

    $this->actingAs($estudiante->user)->get($ruta)->assertOk();
})->with('rutasSoloEstudiante');

/*
|--------------------------------------------------------------------------
| Dashboard: compartido por administrador y entrenador, vetado al estudiante
|--------------------------------------------------------------------------
*/

test('el administrador accede al dashboard', function () {
    $this->actingAs(crearAdmin())->get('/dashboard')->assertOk();
});

test('el entrenador accede al dashboard', function () {
    $this->actingAs(crearEntrenador())->get('/dashboard')->assertOk();
});

test('el estudiante no accede al dashboard administrativo', function () {
    $this->actingAs(crearUsuarioEstudiante())->get('/dashboard')->assertForbidden();
});

/*
|--------------------------------------------------------------------------
| Invitados
|--------------------------------------------------------------------------
*/

test('un invitado es redirigido al login en toda ruta protegida', function (string $ruta) {
    $this->get($ruta)->assertRedirect(route('login'));
})->with('todasLasRutasProtegidas');