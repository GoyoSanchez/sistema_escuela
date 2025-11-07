<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSecurityAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        // Verifica si la variable de sesión no existe
        // if (!session('gestionar_cuenta_validado')) {
        //     // Redirige al usuario de vuelta a la página inicial con un mensaje de error
        //     return redirect()->route('seguridad.gestionar_cuenta');
        // }
        session()->forget('gestionar_cuenta_validado');

        // Si la variable de sesión existe, permite el acceso a la siguiente solicitud
        return $next($request);
    }
}
