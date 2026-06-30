<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\CambiarContrasenaRequest;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\PreguntaSeguridad;
use App\Models\RespuestaSeguridadUsuario;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function login()
    {
        if (Auth::check()) {
            return redirect()->route("home");
        } else {
            $scripts = asset("js/auth.js");
            return view("auth.login", compact("scripts"));
        }
    }

    public function procesarLogin(Request $request)
    {
        try {
            // Validar cédula con 7-8 dígitos
            $request->validate([
                'cedula'   => 'required|numeric|digits_between:7,8',
                'password' => 'required|string',
            ], [
                'cedula.digits_between' => 'La cédula debe tener 7 u 8 dígitos numéricos.',
            ]);

            $cedula = $request->post("cedula");
            $password = $request->post("password");

            $user = User::where('cedula', $cedula)->first();

            if ($user && Hash::check($password, $user->password)) {
                if (!$user->activo) {
                    return response()->json([
                        'status'  => 'error',
                        'mensaje' => 'El usuario se encuentra desactivado. Contacta al administrador.',
                    ]);
                }

                if ($user->ha_configurado_contraseña == 0) {
                    session([
                        'first_login' => true,
                        'cedula'      => $cedula,
                    ]);
                    return response()->json([
                        'status' => 'primera_vez',
                    ]);
                }

                Auth::login($user);
                return response()->json([
                    'status' => 'success',
                ]);
            }

            return response()->json([
                'status'  => 'error',
                'mensaje' => 'Usuario o contraseña incorrectos. Intenta de nuevo.',
            ]);

        } catch (ValidationException $error) {
            return mensajeErrorModelo($error);
        } catch (\Exception $error) {
            return mensajeErrorInesperado($error);
        }
    }

    public function completarConfiguracion()
    {
        $scripts = asset("js/auth.js");
        $preguntas = PreguntaSeguridad::all();
        return view("auth.completar_configuracion", compact("scripts", "preguntas"));
    }

    public function procesarConfiguracion(CambiarContrasenaRequest $request)
    {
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
                    'status'  => 'error',
                    'mensaje' => 'Usuario no encontrado.',
                ]);
            }

            DB::beginTransaction();

            $user->password = $newPassword;
            $user->ha_configurado_contraseña = 1;
            $user->save();

            $respuestas = [
                ['pregunta' => $pregunta1, 'respuesta' => $respuesta1],
                ['pregunta' => $pregunta2, 'respuesta' => $respuesta2],
                ['pregunta' => $pregunta3, 'respuesta' => $respuesta3],
            ];

            foreach ($respuestas as $index => $respuesta) {
                RespuestaSeguridadUsuario::create([
                    'usuario_cedula' => $cedula,
                    'pregunta_id'    => $respuesta['pregunta'],
                    'respuesta_hash' => Hash::make($respuesta['respuesta']),
                    'orden'          => $index + 1,
                ]);
            }

            Auth::login($user);
            DB::commit();

            return response()->json([
                'status'  => 'success',
                'titulo'  => '¡Genial!',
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

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('auth.login');
    }
}