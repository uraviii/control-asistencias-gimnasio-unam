<?php

namespace Tests;

use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Siembra los roles antes de correr las pruebas.
     *
     * Es necesario porque el control de acceso depende de dos cosas que deben
     * coincidir: EnsureUserHasRole compara el NOMBRE del rol, mientras que
     * User::esAdmin()/esEntrenador()/esEstudiante() comparan el ID (1, 2, 3)
     * hardcodeado. RolesSeeder garantiza ambas.
     *
     * Solo se siembran roles (no DatabaseSeeder completo) para que escuelas y
     * semestres preexistentes no alteren las aserciones numéricas de las
     * pruebas de reportes.
     */
    protected bool $seed = true;

    protected string $seeder = RolesSeeder::class;
}