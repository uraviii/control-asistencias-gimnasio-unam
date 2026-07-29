<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Volt\Volt;

test('el administrador inicia sesión entra al dashboard y cierra sesión', function () {
    $administrador = User::factory()->create([
        'name' => 'Administrador E2E',
        'email' => 'admin.e2e@unam.edu.pe',
        'password' => Hash::make('password-e2e'),
        'role_id' => 1,
        'is_active' => 1,
    ]);

    // Paso 1: abrir la pantalla de inicio de sesión.
    $this->get('/login')
        ->assertOk()
        ->assertSeeVolt('pages.auth.login');

    // Paso 2: enviar las credenciales.
    Volt::test('pages.auth.login')
        ->set('form.email', 'admin.e2e@unam.edu.pe')
        ->set('form.password', 'password-e2e')
        ->call('login')
        ->assertHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    // Paso 3: comprobar que el usuario quedó autenticado.
    $this->assertAuthenticatedAs($administrador);

    // Paso 4: comprobar que puede entrar al dashboard.
    $this->get('/dashboard')
        ->assertOk()
        ->assertSeeVolt('layout.navigation');

    // Paso 5: cerrar sesión.
    Volt::test('layout.navigation')
        ->call('logout')
        ->assertHasNoErrors()
        ->assertRedirect('/');

    // Paso 6: comprobar que la sesión terminó.
    $this->assertGuest();
});