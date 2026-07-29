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

test('getInitialsAttribute de Estudiante combina la primera letra del nombre y del apellido', function () {
    $estudiante = new Estudiante([
        'nombre' => 'Roberto',
        'apellido' => 'Gómez',
    ]);

    expect($estudiante->initials)->toBe('RG');
});

test('al actualizar el Estudiante se actualiza silenciosamente el nombre y correo del User vinculado', function () {
    $escuela = Escuela::create(['escuela' => 'Arquitectura']);
    $user = User::factory()->create([
        'name' => 'Roberto Gómez',
        'email' => 'roberto.gomez@unam.edu.pe',
        'role_id' => 3,
    ]);

    $estudiante = Estudiante::create([
        'codigo_estudiante' => '20230003',
        'dni' => '11223344',
        'nombre' => 'Roberto',
        'apellido' => 'Gómez',
        'email' => 'roberto.gomez@unam.edu.pe',
        'escuela_id' => $escuela->id,
        'ciclo' => 4,
        'user_id' => $user->id,
    ]);

    $estudiante->update([
        'nombre' => 'Robert',
        'apellido' => 'Gómez Bolaños',
        'email' => 'robert.gomez@unam.edu.pe',
    ]);

    $userActualizado = $user->fresh();
    expect($userActualizado->name)->toBe('Robert Gómez Bolaños');
    expect($userActualizado->email)->toBe('robert.gomez@unam.edu.pe');
});

test('al eliminar un Estudiante se borra silenciosamente el User vinculado', function () {
    $escuela = Escuela::create(['escuela' => 'Medicina']);
    $user = User::factory()->create([
        'name' => 'Lucía Méndez',
        'email' => 'lucia@unam.edu.pe',
        'role_id' => 3,
    ]);

    $estudiante = Estudiante::create([
        'codigo_estudiante' => '20230004',
        'dni' => '55667788',
        'nombre' => 'Lucía',
        'apellido' => 'Méndez',
        'email' => 'lucia@unam.edu.pe',
        'escuela_id' => $escuela->id,
        'ciclo' => 6,
        'user_id' => $user->id,
    ]);

    $estudiante->delete();

    $this->assertDatabaseMissing('estudiantes', ['id' => $estudiante->id]);
    $this->assertDatabaseMissing('users', ['id' => $user->id]);
});

test('un estudiante pertenece a una escuela correctamente', function () {
    $escuela = Escuela::create(['escuela' => 'Educación']);
    $estudiante = Estudiante::create([
        'codigo_estudiante' => '20230005',
        'dni' => '99887766',
        'nombre' => 'Andrés',
        'apellido' => 'Castro',
        'email' => 'andres@unam.edu.pe',
        'escuela_id' => $escuela->id,
        'ciclo' => 2,
    ]);

    expect($estudiante->escuela->escuela)->toBe('Educación');
});
