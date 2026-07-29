<?php

/*
|--------------------------------------------------------------------------
| Middleware CheckUserIsActive (registrado en el grupo web, bootstrap/app.php)
|--------------------------------------------------------------------------
|
| Permite revocar el acceso de un usuario sin borrar su cuenta: al marcarlo
| como inactivo, su siguiente petición cierra la sesión automáticamente.
|
*/

test('un usuario desactivado es deslogueado al navegar', function () {
    $user = crearAdmin(['is_active' => false]);

    $this->actingAs($user)
        ->get('/dashboard')
        ->assertRedirect(route('login'));

    $this->assertGuest();
});

test('al desactivar la cuenta se informa el motivo en el login', function () {
    $user = crearAdmin(['is_active' => false]);

    $this->actingAs($user)
        ->get('/dashboard')
        ->assertSessionHas('error');
});

test('un usuario activo no es interrumpido', function () {
    $user = crearAdmin(['is_active' => true]);

    $this->actingAs($user)
        ->get('/dashboard')
        ->assertOk();

    $this->assertAuthenticated();
});

test('la desactivación afecta a cualquier rol', function () {
    $estudiante = crearEstudianteConCuenta();
    $estudiante->user->update(['is_active' => false]);

    $this->actingAs($estudiante->user)
        ->get('/portal')
        ->assertRedirect(route('login'));

    $this->assertGuest();
});