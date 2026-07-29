<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Actions\Logout; // Asumiendo que esta clase existe en App\Livewire\Actions

// --- Componentes Livewire y Controladores (Usando TUS namespaces exactos) ---
use App\Http\Controllers\DashboardController;
use App\Livewire\Users\UserTable;
use App\Livewire\Asistencias\AsistenciasLista;
use App\Livewire\Estudiantes\EstudiantesLista;
use App\Livewire\Reportes\ReportesAsistencias;
use App\Livewire\Inscripciones\ListaInscripciones;
use App\Livewire\Auth\ActivarCuenta;
use App\Livewire\ModEstudiante\Dashboard\Dashboard as EstudianteDashboard;
use App\Livewire\ModEstudiante\Historial\MiHistorial;
use App\Livewire\ModEstudiante\Reservas\MisReservas;
use App\Livewire\ModEstudiante\Rutinas\MisRutinas;
use App\Livewire\ModEstudiante\Calendario\MiCalendario;
use App\Livewire\ModEntrenador\Actividades\GestionActividades;
use App\Livewire\ModEntrenador\Rutinas\GestionEjercicios;
use App\Livewire\ModEntrenador\Rutinas\GestionRutinas;
use App\Livewire\ModEntrenador\Rutinas\AsignarRutina;
use App\Livewire\ModEntrenador\Equipos\GestionEquipos;
use App\Livewire\ModEntrenador\Calendario\CalendarioEntrenador;

// ===========================================
// RUTAS PÚBLICAS
// ===========================================
// Página de bienvenida/registro kiosk
Route::view('/', 'welcome')->name('home');

// ===========================================
// RUTAS DE AUTENTICACIÓN
// ===========================================
// auth.php define sus propios grupos de middleware ('guest' para login/registro,
// 'auth' para verificación de email y confirmación de contraseña), así que NO
// debe envolverse aquí en 'guest' — eso bloquearía a usuarios ya logueados.
require __DIR__.'/auth.php';

// ===========================================
// RUTAS DE INVITADOS (Solo si NO estás logueado)
// ===========================================
Route::middleware('guest')->group(function () {
    // Activar cuenta de estudiante
    Route::get('/activar-cuenta', ActivarCuenta::class)->name('activar.cuenta');
});

// ... CODIGO RESTANTE ...

// ===========================================
// RUTAS AUTENTICADAS (Requieren Login - Middleware 'auth')
// ===========================================
Route::middleware('auth')->group(function () {

    // --- Rutas Comunes ---
    Route::view('profile', 'profile')->name('profile');
    // La ruta POST '/logout' está definida en auth.php o por Breeze/Jetstream
    Route::post('/logout', Logout::class)->name('logout');

    // --- Rutas para Admin y Entrenador ---
    Route::middleware('role:Administrador,Entrenador')->group(function () {
        // Dashboard principal (Admin/Entrenador)
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    });

    // --- Rutas SOLO para Admin ---
    Route::middleware('role:Administrador')->group(function () {
        // Gestión de Usuarios (Personal) - Usando tu URL original '/table'
        Route::get('/table', UserTable::class)->name('users.user-table');

        // Gestión de Estudiantes - Usando tu nombre de ruta original
        Route::get('/estudiantes', EstudiantesLista::class)->name('estudiantes.estudiantes-lista');

        // Reportes
        Route::get('/reportes', ReportesAsistencias::class)->name('reportes.reportes-asistencias');
        Route::get('/gestion-equipos', GestionEquipos::class)->name('entrenador.equipos');
    });

    // --- Rutas SOLO para Entrenador ---
    Route::middleware('role:Entrenador')->group(function () {
        // Gestión de Inscripciones - Usando tu URL y nombre de ruta original
        Route::get('/lista-inscripciones', ListaInscripciones::class)->name('inscripciones.lista-inscripciones');

        // Lista de Asistencias
        Route::get('/asistencias', AsistenciasLista::class)->name('asistencias.asistencias-lista');
        Route::get('/gestion-actividades', GestionActividades::class)->name('entrenador.actividades');
        Route::get('/gestion-ejercicios', GestionEjercicios::class)->name('entrenador.ejercicios');
        Route::get('/gestion-rutinas', GestionRutinas::class)->name('entrenador.rutinas');
        Route::get('/asignar-rutinas', AsignarRutina::class)->name('entrenador.asignar_rutinas');
        Route::get('/calendario', CalendarioEntrenador::class)->name('entrenador.calendario');
    });

    // --- Rutas SOLO para Estudiantes ---
    Route::middleware('role:Estudiante')->group(function () {
        // Portal del Estudiante
        Route::get('/portal', EstudianteDashboard::class)->name('portal.dashboard');
        // Rutas futuras aquí (Mis Reservas, Mi Rutina, etc.)
        Route::get('/mis-reservas', MisReservas::class)->name('portal.mis-reservas');
        Route::get('/mis-rutinas', MisRutinas::class)->name('portal.mis-rutinas');
        Route::get('/mi-historial', MiHistorial::class)->name('portal.mi-historial');
        Route::get('/mi-calendario', MiCalendario::class)->name('portal.mi-calendario');
    });

}); // Fin del grupo 'auth'