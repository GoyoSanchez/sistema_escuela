<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RolUsuario
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        // Si el usuario tiene el rol de administrador (1) permitir el acceso, de lo contrario redirigir al usuario a la página de inicio y mostrar un mensaje de error mediante la sesión
        if (Auth::user()->id_rol == 1) {

            return $next($request);
        } else {
            
            session()->flash('alert', [
                'type' => 'error', // Tipo de alerta
                'title' => 'Acceso denegado', // Título de la alerta
                'message' => 'No tiene permisos para acceder a esa ruta.' // Mensaje de la alerta
            ]);

            // Redirigir al usuario a la página de home
            return redirect()->route("home");
        }
    }
}
