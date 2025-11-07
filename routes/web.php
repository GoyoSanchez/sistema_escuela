<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\RolUsuario;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EstudiantesController;
use App\Http\Controllers\RepresentantesController;
use App\Http\Controllers\GeneralesController;
use App\Http\Controllers\ReportesController;
use App\Http\Controllers\SeguridadController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Middleware\EnsureSecurityAccess;
use App\Http\Middleware\LogRouteAccess;

////////// Rutas de autenticacion ///////////
Route::get('/login', [AuthController::class, "login"])
    ->name("auth.login");

Route::post('/login', [AuthController::class, "procesarLogin"])
    ->name("auth.procesar_login");


Route::get('/login/completar-configuracion', [AuthController::class, 'completarConfiguracion'])
    ->name('auth.completar_configuracion');

Route::post('/login/completar-configuracion', [AuthController::class, 'procesarConfiguracion'])
    ->name('auth.procesar_configuracion');


Route::post('/logout', [AuthController::class, "logout"])
    ->name("auth.logout");
////////// Fin Rutas de autenticacion //////////



//////////////////////////////////////////////////////////////////////////////
//////////////////// Inicio Rutas para recuperación de contraseña ////////////////
//////////////////////////////////////////////////////////////////////////////

Route::get('/forgot-password', [PasswordResetController::class, 'showResetForm'])->name('forgot-password');
Route::post('/api/get-security-questions', [PasswordResetController::class, 'getSecurityQuestions']);
Route::post('/api/verify-security-answers', [PasswordResetController::class, 'verifySecurityAnswers']);
Route::post('/api/reset-password', [PasswordResetController::class, 'resetPassword']);

//////////////////////////////////////////////////////////////////////////////
//////////////////// Fin Rutas para recuperación de contraseña ////////////////
//////////////////////////////////////////////////////////////////////////////




Route::redirect('/', '/inicio'); // Redirigir la raíz al inicio

Route::get('/inicio', HomeController::class)
    ->name("home")
    ->middleware(['auth', LogRouteAccess::class]);




//////////////////////////////////////////////////////////////////////////////
//////////////////// Rutas Estudiantes //////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////

Route::get('/estudiantes', [EstudiantesController::class, 'index'])
    ->name("estudiantes.index")
    ->middleware(['auth', LogRouteAccess::class]);

Route::get('/estudiantes/crear', [EstudiantesController::class, "create"])
    ->name("estudiantes.create")
    ->middleware(['auth', LogRouteAccess::class]);

Route::post('/estudiantes', [EstudiantesController::class, 'store'])
    ->name("estudiantes.store")
    ->middleware('auth');

Route::get("/estudiantes/editar", [EstudiantesController::class, "search"])
    ->name("estudiantes.search")
    ->middleware(['auth', LogRouteAccess::class]);

Route::get("/estudiantes/editar/{cedula}", [EstudiantesController::class, "edit"])
    ->name("estudiantes.edit")
    ->middleware(['auth', LogRouteAccess::class]);

Route::put('/estudiantes/actualizar/informacion-adicional', [EstudiantesController::class, "actualizarInformacionAdicional"])
    ->name("estudiantes.actualizar_info_adicional")
    ->middleware('auth');

Route::put('/estudiantes/actualizar/informacion-personal', [EstudiantesController::class, "actualizarInformacionPersonal"])
    ->name("estudiantes.actualizar_info_personal")
    ->middleware('auth');

Route::put('/estudiantes/actualizar/informacion-estudio', [EstudiantesController::class, "actualizarDataEstudio"])
    ->name("estudiantes.actualizar_info_estudio")
    ->middleware('auth');

Route::post('/estudiantes/actualizar/asignar-grado', [EstudiantesController::class, "asignarGrado"])
    ->name("estudiantes.asignar-grado")
    ->middleware('auth');

Route::delete('/estudiantes/actualizar/desincorporar', [EstudiantesController::class, "desincorporar"])
    ->name("estudiantes.desincorporar")
    ->middleware('auth');
////////////// Fin Rutas Estudiantes /////////////


////////// Rutas Representantes //////////
Route::get('/representantes', [RepresentantesController::class, 'index'])
    ->name("representantes.index")
    ->middleware(['auth', LogRouteAccess::class]);

Route::get('/representantes/crear', [RepresentantesController::class, "create"])
    ->name("representantes.create")
    ->middleware('auth', LogRouteAccess::class);

Route::post('/representantes', [RepresentantesController::class, 'store'])
    ->name("representantes.store")
    ->middleware('auth');

Route::get("/representantes/editar", [RepresentantesController::class, "search"])
    ->name("representantes.search")
    ->middleware(['auth', LogRouteAccess::class]);

Route::get("/representantes/editar/{cedula}", [RepresentantesController::class, "edit"])
    ->name("representantes.edit")
    ->middleware(['auth', LogRouteAccess::class]);

Route::put('/representantes/actualizar/informacion-personal', [RepresentantesController::class, "actualizarInformacionPersonal"])
    ->name("representantes.actualizar_info_personal")
    ->middleware('auth');

Route::put('/representantes/actualizar/informacion-adicional', [RepresentantesController::class, "actualizarInformacionAdicional"])
    ->name("representantes.actualizar_info_adicional")
    ->middleware('auth');
////////// Fin Rutas Representantes //////////


////////// Rutas Reportes //////////
Route::get('/reportes/estudiantes', [ReportesController::class, 'estudiantes'])
    ->name("reportes.estudiantes")
    ->middleware(['auth', LogRouteAccess::class]);

Route::get('/reportes/estudiantes/generar', [ReportesController::class, 'genReporteEstudiantes'])
    ->name("reportes.estudiantes_generar")
    ->middleware(['auth', LogRouteAccess::class]);

Route::get('/reportes/estudiantes/generar_historico', [ReportesController::class, 'genReporteEstudiantes'])
    ->name("reportes.estudiantes_generar")
    ->middleware(['auth', LogRouteAccess::class]);


Route::get('/reportes/representantes', [ReportesController::class, 'representantes'])
    ->name("reportes.representantes")
    ->middleware(['auth', LogRouteAccess::class]);

Route::get('/reportes/representantes/generar', [ReportesController::class, 'genReporterepresentantes'])
    ->name("reportes.representantes_generar")
    ->middleware(['auth', LogRouteAccess::class]);
////////// Fin Rutas Reportes //////////


////////// Rutas Opciones Generales //////////
Route::post('/generales/verificar_representante', [GeneralesController::class, "verificarRepresentante"])
    ->name("generales.verificar_representante")
    ->middleware('auth');

Route::get("/generales/asignar_representante", [GeneralesController::class, "asignarRepresentante"])
    ->name("generales.asignar_representante")
    ->middleware(['auth', LogRouteAccess::class]);

Route::post('/generales/asignar_representante', [GeneralesController::class, "procesarAsignarRepresentante"])
    ->name("generales.crear_relacion")
    ->middleware('auth');

Route::put('/generales/cambiarRepresentante', [GeneralesController::class, "procesarCambiarRepresentante"])
    ->name("generales.cambiar_representante")
    ->middleware('auth');

Route::get("/generales/terminar_año", [GeneralesController::class, "terminarAnio"])
    ->name("generales.terminar_anio")
    ->middleware(["auth", RolUsuario::class, LogRouteAccess::class]);

Route::post('/generales/terminar_año', [GeneralesController::class, "procesarTerminarAnio"])
    ->name("generales.procesar_terminar_año")
    ->middleware(["auth", RolUsuario::class]);

Route::get("/generales/asignar_grado", [GeneralesController::class, "asignarGrado"])
    ->name("generales.asignar_grado")
    ->middleware(['auth', LogRouteAccess::class]);

Route::post('/generales/asignar_grado', [GeneralesController::class, "procesarAsignarGrado"])
    ->name("generales.procesar_asignar_grado")
    ->middleware('auth');
////////// Fin Rutas Opciones Generales //////////




////////// Rutas Seguridad //////////

// Vista Gestionar Cuenta
Route::get('/seguridad/gestionar_cuenta', [SeguridadController::class, 'AutentificarUsuario'])
    ->name("seguridad.gestionar_cuenta")
    ->middleware(['auth', LogRouteAccess::class]);

// Validar contraseña mediante AJAX
Route::post('/seguridad/validar-gestion-cuenta-ajax', [SeguridadController::class, 'validarGestionCuentaAjax'])
    ->name('seguridad.validar_gestion_cuenta_ajax')
    ->middleware('auth');

// Vista Opciones Gestionar Cuenta
Route::get('/seguridad/opciones_gestionar_cuenta', [SeguridadController::class, 'mostrarOpcionesGestionarCuenta'])
    ->name("seguridad.opciones_gestionar_cuenta")
    ->middleware(['auth', LogRouteAccess::class]);

// Vista para cambiar contraseña
Route::get('/seguridad/cambiar-contrasena', [SeguridadController::class, 'mostrarCambiarContrasenaVista'])
    ->name('seguridad.cambiar_contrasena_vista')
    ->middleware(['auth', LogRouteAccess::class]);

// Cambiar contraseña
Route::post('/cambiar-contrasena', [SeguridadController::class, 'cambiarContrasena'])
    ->name('cuenta.cambiar_contrasena');

// Vista para cambiar preguntas de seguridad
Route::get('/seguridad/cambiar-preguntas', [SeguridadController::class,'mostrarActualizarPreguntasSeguridadVista'])
    ->name("seguridad.cambiar_preguntas_vista")
    ->middleware(['auth', LogRouteAccess::class]);

// Actualizar preguntas de seguridad
Route::post('/seguridad/cambiar-preguntas', [SeguridadController::class, 'actualizarPreguntasSeguridad'])
    ->name("seguridad.guardar_preguntas")
    ->middleware('auth');

// Vista para crear usuario
Route::get('/seguridad/crear_usuario', [SeguridadController::class, 'crearUsuario'])
    ->name("seguridad.crear_usuario")
    ->middleware(["auth", RolUsuario::class, LogRouteAccess::class]);

// Vista para listar usuarios
Route::get('/seguridad/usuarios', [SeguridadController::class, 'listarUsuarios'])
    ->name('seguridad.usuarios.index')
    ->middleware(['auth', RolUsuario::class]);

//  Crear usuario
Route::post('/seguridad/crear_usuario', [SeguridadController::class, 'procesarCrearUsuario'])
    ->name("seguridad.procesar_crear_usuario")
    ->middleware(["auth", RolUsuario::class]);

// Vista para buscar usuario
Route::get('/seguridad/buscar_usuarios', [SeguridadController::class, 'buscarUsuario'])
    ->name("seguridad.buscar_usuario")
    ->middleware(["auth", RolUsuario::class, LogRouteAccess::class]);

// Vista para restaurar sistema
Route::get('/seguridad/restaurar_sistema', [SeguridadController::class, 'restaurarSistema'])
    ->name('seguridad.restaurar_sistema')
    ->middleware(['auth', RolUsuario::class, LogRouteAccess::class]);

Route::match(['get', 'post'], '/seguridad/restaurar_sistema/confirmacion', [SeguridadController::class, 'confirmarRestaurarSistema'])
    ->name('seguridad.restaurar_sistema.confirmacion')
    ->middleware(['auth', RolUsuario::class]);


Route::post('/seguridad/restaurar', [SeguridadController::class, 'restaurar'])
    ->name('seguridad.restaurar');

// Vista para Auditoría de Acceso
Route::get('/seguridad/auditoria_de_acceso', [SeguridadController::class, 'mostrarLogsRutas'])
    ->name('seguridad.auditoria_de_acceso')
    ->middleware(['auth', RolUsuario::class, LogRouteAccess::class]);

// Vista para ver datos de usuario
Route::get("/seguridad/editar", [SeguridadController::class, "search"])
    ->name("seguridad.search")
    ->middleware(['auth', LogRouteAccess::class]);

Route::get("/seguridad/editar/{cedula}", [SeguridadController::class, "edit"])
    ->name("seguridad.edit")
    ->middleware(['auth', LogRouteAccess::class]);

Route::post('/seguridad/desactivar_usuario/{cedula}', [SeguridadController::class, 'desactivarUsuario'])
    ->name('seguridad.desactivar_usuario')
    ->middleware('auth');

Route::post('/seguridad/activar_usuario/{cedula}', [SeguridadController::class, 'activarUsuario'])
    ->name('seguridad.activar_usuario')
    ->middleware('auth');

Route::post('/seguridad/reiniciar_contrasena/{cedula}', [SeguridadController::class, 'reiniciarContrasena'])
    ->name('seguridad.reiniciar_contrasena')
    ->middleware('auth');

Route::put('/seguridad/actualizar/usuario', [SeguridadController::class, 'actualizarUsuario'])->name('seguridad.actualizar_usuario')->middleware('auth');

////////// Fin Rutas Seguridad //////////



Route::fallback(function () {
    return redirect()
        ->route('home')
        ->with('alert', [
            'type' => 'error',
            'title' => 'Página no encontrada',
            'message' => 'La dirección a la que intentaste acceder no existe.',
        ]);
});
