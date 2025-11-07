<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\CambiarContrasenaRequest; // Importa el Form Request
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\PreguntaSeguridad;
use App\Models\RespuestaSeguridadUsuario;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login () {

        // Si el usuario esta Autenticado redirigir a la pagina de inicio de lo contrario mostrar el formulario de login
        if (Auth::check()) {
            return redirect()->route("home");

        } else {
            $scripts = asset("js/auth.js");
            return view("auth.login", compact("scripts"));
        }
    }

    public function procesarLogin(Request $request) {
        try {
            $cedula = $request->post("cedula");
            $password = $request->post("password");
    
            // Buscar al usuario por cédula
            $user = User::where('cedula', $cedula)->first();
    
            // Verificar si el usuario existe y si la contraseña es correcta
            if ($user && Hash::check($password, $user->password)) {

                // Comprobar si el usuario está activo
                if (!$user->activo) {
                    return response()->json([
                        'status' => 'error',
                        'mensaje' => 'El usuario se encuentra desactivado. Contacta al administrador del sistema.',
                    ]);
                }
                
                // Verificar si el usuario ha configurado su contraseña
                if ($user->ha_configurado_contraseña == 0) {
                    // Si no ha configurado la contraseña, no permitimos la autenticación
                    session([
                        'first_login' => true,
                        'cedula' => $cedula,
                    ]); // Guarda el estado en la sesión
                    return response()->json([
                        'status' => 'primera_vez',
                    ]);
                }
    
                // Si la contraseña está configurada correctamente, autenticamos al usuario
                Auth::login($user);
    
                return response()->json([
                    'status' => 'success',
                ]);
            }
    
            // Si las credenciales son incorrectas, devolver error
            return response()->json([
                'status' => 'error',
                'mensaje' => 'Usuario o contraseña incorrectos. Intenta de nuevo.',
            ]);
    
        } catch (ValidationException $error) {
            return mensajeErrorModelo($error);
        } catch (\Exception $error) {
            return mensajeErrorInesperado($error);
        }
    }
    

    public function completarConfiguracion () {
        $scripts = asset("js/auth.js");
        $preguntas = PreguntaSeguridad::all();
        return view("auth.completar_configuracion", compact("scripts", "preguntas"));
    }

    public function procesarConfiguracion(CambiarContrasenaRequest $request) {
        try {
            $cedula = $request->session()->get("cedula");
            $newPassword = $request->post('newPassword');
            $pregunta1  = $request->post('pregunta1');
            $respuesta1 = $request->post('respuesta1');
            $pregunta2  = $request->post('pregunta2');
            $respuesta2 = $request->post('respuesta2');
            $pregunta3  = $request->post('pregunta3');
            $respuesta3 = $request->post('respuesta3');

            $user = User::where('cedula', $cedula)->first();

            if (!$user) {
                return response()->json([
                    'status' => 'error',
                    'mensaje' => 'Usuario no encontrado.',
                ]);
            }

            DB::beginTransaction();

            // Actualizar contraseña del usuario
            $user->password = $newPassword;
            $user->ha_configurado_contraseña = 1;
            $user->save();

            // Guardar respuestas de seguridad
            $respuestas = [
                ['pregunta' => $pregunta1, 'respuesta' => $respuesta1],
                ['pregunta' => $pregunta2, 'respuesta' => $respuesta2],
                ['pregunta' => $pregunta3, 'respuesta' => $respuesta3],
            ];

            foreach ($respuestas as $index => $respuesta) {
                RespuestaSeguridadUsuario::create([
                    'usuario_cedula' => $cedula,
                    'pregunta_id' => $respuesta['pregunta'],
                    'respuesta_hash' => Hash::make($respuesta['respuesta']), // Hashea la respuesta
                    'orden' => $index + 1, // Asigna el orden (1, 2, 3)
                ]);
            }

            Auth::login($user);
            DB::commit();

            return response()->json([
                'status' => 'success',
                'titulo' => '¡Genial!',
                'mensaje' => 'Inicio de Sesión Completado con éxito.',
            ]);

        } catch (ValidationException $error) {
            DB::rollBack();
            return mensajeErrorModelo($error);
        } catch (\Exception $error) {
            DB::rollBack();
            return mensajeErrorInesperado($error);
        }
    }

    public function logout(Request $request) {
        Auth::logout(); // Cierra la sesión del usuario
        $request->session()->invalidate(); // Invalida la sesión
        $request->session()->regenerateToken(); // Regenera el token CSRF por seguridad

        return redirect()->route('auth.login'); // Redirige a la página de inicio
    }
    
    
}
