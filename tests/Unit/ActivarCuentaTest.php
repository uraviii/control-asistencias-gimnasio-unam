<?php

use App\Livewire\Auth\ActivarCuenta;
use App\Models\Estudiante;
use App\Models\Escuela;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Livewire\Livewire;

beforeEach(function () {
    Role::firstOrCreate(['id' => 1], ['nombre' => 'Administrador', 'descripcion' => 'Admin']);
    Role::firstOrCreate(['id' => 2], ['nombre' => 'Entrenador', 'descripcion' => 'Entrenador']);
    Role::firstOrCreate(['id' => 3], ['nombre' => 'Estudiante', 'descripcion' => 'Estudiante']);
});

test('el componente de activar cuenta renderiza correctamente en el paso 1', function () {
    Livewire::test(ActivarCuenta::class)
        ->assertSet('step', 1)
        ->assertSet('estudiante', null)
        ->assertSet('errorMessage', '');
});

test('verifyStudent requiere identificador y email validos', function () {
    Livewire::test(ActivarCuenta::class)
        ->call('verifyStudent')
        ->assertHasErrors(['identificador' => 'required', 'email' => 'required']);
});

test('verifyStudent muestra mensaje de error si los datos del estudiante no coinciden', function () {
    $escuela = Escuela::create(['escuela' => 'Derecho']);
    Estudiante::create([
        'codigo_estudiante' => '20239999',
        'dni' => '11112222',
        'nombre' => 'Carlos',
        'apellido' => 'Ramos',
        'email' => 'carlos.ramos@unam.edu.pe',
        'escuela_id' => $escuela->id,
        'ciclo' => 1,
    ]);

    Livewire::test(ActivarCuenta::class)
        ->set('identificador', '11112222')
        ->set('email', 'correo.incorrecto@unam.edu.pe')
        ->call('verifyStudent')
        ->assertSet('errorMessage', 'Datos no coinciden. Verifica tu DNI/Código y Correo Institucional.')
        ->assertSet('step', 1)
        ->assertSet('estudiante', null);
});

test('verifyStudent rechaza si la cuenta ya ha sido activada previamente', function () {
    $escuela = Escuela::create(['escuela' => 'Medicina']);
    $user = User::factory()->create([
        'email' => 'ana.torres@unam.edu.pe',
        'role_id' => 3,
    ]);

    $estudiante = Estudiante::create([
        'codigo_estudiante' => '20238888',
        'dni' => '33334444',
        'nombre' => 'Ana',
        'apellido' => 'Torres',
        'email' => 'ana.torres@unam.edu.pe',
        'escuela_id' => $escuela->id,
        'ciclo' => 4,
        'user_id' => $user->id,
    ]);

    Livewire::test(ActivarCuenta::class)
        ->set('identificador', $estudiante->dni)
        ->set('email', $estudiante->email)
        ->call('verifyStudent')
        ->assertSet('errorMessage', 'Esta cuenta ya ha sido activada. Por favor, inicia sesión.')
        ->assertSet('step', 1);
});

test('verifyStudent avanza al paso 2 exitosamente cuando coinciden el DNI y el correo', function () {
    $escuela = Escuela::create(['escuela' => 'Ingeniería Civil']);
    $estudiante = Estudiante::create([
        'codigo_estudiante' => '20241001',
        'dni' => '55556666',
        'nombre' => 'Luis',
        'apellido' => 'Mendoza',
        'email' => 'luis.mendoza@unam.edu.pe',
        'escuela_id' => $escuela->id,
        'ciclo' => 2,
    ]);

    Livewire::test(ActivarCuenta::class)
        ->set('identificador', '55556666')
        ->set('email', 'luis.mendoza@unam.edu.pe')
        ->call('verifyStudent')
        ->assertSet('step', 2)
        ->assertSet('errorMessage', '')
        ->assertSet('estudiante.id', $estudiante->id);
});

test('verifyStudent avanza al paso 2 usando el codigo de estudiante en lugar del DNI', function () {
    $escuela = Escuela::create(['escuela' => 'Agronomía']);
    $estudiante = Estudiante::create([
        'codigo_estudiante' => '20241002',
        'dni' => '77778888',
        'nombre' => 'Sofia',
        'apellido' => 'Lopez',
        'email' => 'sofia.lopez@unam.edu.pe',
        'escuela_id' => $escuela->id,
        'ciclo' => 3,
    ]);

    Livewire::test(ActivarCuenta::class)
        ->set('identificador', '20241002')
        ->set('email', 'sofia.lopez@unam.edu.pe')
        ->call('verifyStudent')
        ->assertSet('step', 2)
        ->assertSet('errorMessage', '')
        ->assertSet('estudiante.id', $estudiante->id);
});

test('createAccount falla si se llama directamente sin verificar el estudiante', function () {
    Livewire::test(ActivarCuenta::class)
        ->call('createAccount')
        ->assertSet('errorMessage', 'Error: Estudiante no verificado.')
        ->assertSet('step', 1);
});

test('createAccount requiere una contraseña de al menos 8 caracteres y confirmada', function () {
    $escuela = Escuela::create(['escuela' => 'Contabilidad']);
    $estudiante = Estudiante::create([
        'codigo_estudiante' => '20241003',
        'dni' => '99990000',
        'nombre' => 'Pedro',
        'apellido' => 'Sánchez',
        'email' => 'pedro.sanchez@unam.edu.pe',
        'escuela_id' => $escuela->id,
        'ciclo' => 1,
    ]);

    Livewire::test(ActivarCuenta::class)
        ->set('identificador', '99990000')
        ->set('email', 'pedro.sanchez@unam.edu.pe')
        ->call('verifyStudent')
        ->set('password', 'short')
        ->set('password_confirmation', 'short')
        ->call('createAccount')
        ->assertHasErrors('password');
});

test('createAccount crea el usuario, vincula el perfil, autentica y redirige al portal', function () {
    $escuela = Escuela::create(['escuela' => 'Sistemas']);
    $estudiante = Estudiante::create([
        'codigo_estudiante' => '20241004',
        'dni' => '12312312',
        'nombre' => 'Gabriela',
        'apellido' => 'Vargas',
        'email' => 'gabriela.vargas@unam.edu.pe',
        'escuela_id' => $escuela->id,
        'ciclo' => 5,
    ]);

    Livewire::test(ActivarCuenta::class)
        ->set('identificador', '12312312')
        ->set('email', 'gabriela.vargas@unam.edu.pe')
        ->call('verifyStudent')
        ->set('password', 'password123')
        ->set('password_confirmation', 'password123')
        ->call('createAccount')
        ->assertRedirect(route('portal.dashboard'));

    $this->assertDatabaseHas('users', [
        'email' => 'gabriela.vargas@unam.edu.pe',
        'name' => 'Gabriela Vargas',
        'role_id' => 3,
        'is_active' => true,
    ]);

    $newUser = User::where('email', 'gabriela.vargas@unam.edu.pe')->first();
    expect($estudiante->fresh()->user_id)->toBe($newUser->id);
    $this->assertAuthenticatedAs($newUser);
});

test('goBack resetea el estado del formulario', function () {
    Livewire::test(ActivarCuenta::class)
        ->set('identificador', '12345')
        ->set('email', 'test@test.com')
        ->set('errorMessage', 'Un error')
        ->call('goBack')
        ->assertSet('identificador', '')
        ->assertSet('email', '')
        ->assertSet('errorMessage', '')
        ->assertSet('step', 1)
        ->assertSet('estudiante', null);
});
