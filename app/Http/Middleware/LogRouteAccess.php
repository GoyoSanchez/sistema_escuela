<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\RouteLog;

class LogRouteAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        // Ejecuta la solicitud. El log se hace DESPUÉS de procesar la petición.
        $response = $next($request);

        if (auth()->check()) {

            // Lógica de exclusión para registros repetidos por filtrado en los logs de rutas.
            $auditRouteName = 'seguridad.auditoria_de_acceso'; // Ruta original del módulo

            // Condición de Exclusión:
            $isAuditFilter = (
                $request->isMethod('GET') &&              // 1. Debe ser una petición GET
                $request->routeIs($auditRouteName) &&     // 2. Debe ser la ruta de Auditoría de Acceso
                $request->getQueryString() !== null       // 3. Debe tener parámetros de consulta (filtros)
            );

            if ($isAuditFilter) {
                // Si se detecta una búsqueda con filtros, terminamos el proceso SIN registrar.
                return $response;
            }
            
            // Lógica para registrar los accesos de usuarios a módulos del sistema.
            // 1. Cargar el usuario y la relación 'rol' para acceder al nombre
            $user = auth()->user()->load('rol'); 

            // 2. Obtener el nombre del rol
            // Asume que la relación 'rol' existe y tiene un campo 'name' o 'nombre'
            $roleName = $user->rol->name ?? $user->rol->nombre ?? 'Rol Desconocido'; 
            
            // 3. Obtener el path de la ruta
            
            // Opción 1 (Recomendada): Nombre de la ruta (Ej. 'panel.principal'). Solo si todas las rutas están nombradas.
            // $routeName = $request->route() ? $request->route()->getName() : null;

            // Opción 2 (Fallback): URI o Path (Ej. 'seguridad/gestionar_cuenta').
            $routePath = $routeName ?? $request->path(); 

            RouteLog::create([
                'usuario_cedula' => $user->cedula,
                'user_name'      => $user->name,
                'user_role'      => $roleName, // Guarda el nombre del rol
                'route_path'     => $routePath, // Guarda el nombre de la ruta o la URI
            ]);
        }
        
        return $response;
    }
}
