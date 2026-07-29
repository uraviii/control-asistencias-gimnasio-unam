<?php

use App\Models\User;
use App\Models\Estudiante;
use App\Models\Escuela;
use App\Models\Role;

beforeEach(function () {
    Role::firstOrCreate(['id' => 1], ['nombre' => 'Administrador', 'descripcion' => 'Admin']);
    Role::firstOrCreate(['id' => 2], ['nombre' => 'Entrenador', 'descripcion' => 'Entrenador']);
    Role::firstOrCreate(['id' => 3], ['nombre' => 'Estudiante', 'descripcion' => 'Estudiante']);
});

test('helpers esAdmin, esEntrenador y esEstudiante verifican el rol correctamente', function () {
    $admin = User::factory()->create(['role_id' => 1]);
    $entrenador = User::factory()->create(['role_id' => 2]);
    $estudiante = User::factory()->create(['role_id' => 3]);

    expect($admin->esAdmin())->toBeTrue();
    expect($admin->esEntrenador())->toBeFalse();
    expect($admin->esEstudiante())->toBeFalse();

    expect($entrenador->esEntrenador())->toBeTrue();
    expect($entrenador->esAdmin())->toBeFalse();

    expect($estudiante->esEstudiante())->toBeTrue();
    expect($estudiante->esAdmin())->toBeFalse();
});

test('getInitialsAttribute genera las iniciales correctamente', function () {
    $user1 = new User(['name' => 'Juan Pérez']);
    expect($user1->initials)->toBe('JP');

    $user2 = new User(['name' => 'Carlos']);
    expect($user2->initials)->toBe('CA');

    $user3 = new User(['name' => 'María Del Carmen']);
    expect($user3->initials)->toBe('MD');
});

test('al actualizar nombre o correo del User se actualiza silenciosamente el Estudiante vinculado', function () {
    $escuela = Escuela::create(['escuela' => 'Sistemas']);
    $user = User::factory()->create([
        'name' => 'Juan Pérez',
        'email' => 'original@unam.edu.pe',
        'role_id' => 3,
    ]);

    $estudiante = Estudiante::create([
        'codigo_estudiante' => '20230001',
        'dni' => '12345678',
        'nombre' => 'Juan',
        'apellido' => 'Pérez',
        'email' => 'original@unam.edu.pe',
        'escuela_id' => $escuela->id,
        'ciclo' => 5,
        'user_id' => $user->id,
    ]);

    // Actualizamos el User
    $user->update([
        'name' => 'Mario Rossi',
        'email' => 'nuevo.correo@unam.edu.pe',
    ]);

    $estudianteActualizado = $estudiante->fresh();
    expect($estudianteActualizado->nombre)->toBe('Mario');
    expect($estudianteActualizado->apellido)->toBe('Rossi');
    expect($estudianteActualizado->email)->toBe('nuevo.correo@unam.edu.pe');
});

test('al eliminar un User se elimina en silencio el registro de Estudiante asociado', function () {
    $escuela = Escuela::create(['escuela' => 'Derecho']);
    $user = User::factory()->create([
        'name' => 'Elena Torres',
        'email' => 'elena@unam.edu.pe',
        'role_id' => 3,
    ]);

    $estudiante = Estudiante::create([
        'codigo_estudiante' => '20230002',
        'dni' => '87654321',
        'nombre' => 'Elena',
        'apellido' => 'Torres',
        'email' => 'elena@unam.edu.pe',
        'escuela_id' => $escuela->id,
        'ciclo' => 2,
        'user_id' => $user->id,
    ]);

    // Eager load de la relación estudiante
    $user->load('estudiante');
    $user->delete();

    $this->assertDatabaseMissing('users', ['id' => $user->id]);
    $this->assertDatabaseMissing('estudiantes', ['id' => $estudiante->id]);
});
