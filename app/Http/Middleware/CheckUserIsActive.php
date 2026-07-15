<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CheckUserIsActive
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Verifica si hay un usuario autenticado Y si su estado 'is_active' es false (o 0)
        if (Auth::check() && !Auth::user()->is_active) {
            
            // Guarda el ID del usuario antes de desloguear (opcional, para logs)
            $userId = Auth::id(); 
            
            // Cierra la sesión del usuario
            Auth::logout();

            // Invalida la sesión actual para prevenir secuestro de sesión
            $request->session()->invalidate();

            // Regenera el token CSRF
            $request->session()->regenerateToken();

            // Guarda un mensaje flash para mostrar en la página de login
            Session::flash('error', 'Tu cuenta ha sido desactivada. Contacta al administrador.');

            // Redirige al usuario a la página de login
            return redirect()->route('login');
        }

        // Si el usuario está activo o no está logueado, permite que la petición continúe
        return $next($request);
    }
}
