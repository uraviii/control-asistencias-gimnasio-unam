<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\EnsureUserHasRole::class,
            // ... otros aliases si los tienes ...
            // 'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class, // (Ya suele estar)
            // 'auth' => \App\Http\Middleware\Authenticate::class, // (Ya suele estar)
        ]);
        // ------------------------------------------

        // --- ¡AÑADE ESTO PARA EL CHECK DE USUARIO ACTIVO! ---
        $middleware->web(append: [
            // Añade el middleware al final del grupo 'web'
            \App\Http\Middleware\CheckUserIsActive::class, 
            // Asegúrate que VerifyCsrfToken, StartSession, etc., ya estén aquí por defecto
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
