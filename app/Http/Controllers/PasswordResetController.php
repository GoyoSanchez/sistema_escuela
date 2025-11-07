<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\PreguntaSeguridad;
use App\Models\RespuestaSeguridadUsuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\CambiarContrasenaRequest;
use Illuminate\Validation\ValidationException;

class PasswordResetController extends Controller
{
    public function showResetForm()
    {
        return view('auth.forgot-password');
    }

    public function getSecurityQuestions(Request $request)
    {
        try {
            $request->validate([
                'cedula' => 'required|numeric'
            ]);

            $user = User::where('cedula', $request->cedula)->first();

            if (!$user) {
                return response()->json(['error' => 'Usuario no encontrado'], 404);
            }

            if (!$user->activo) {
                return response()->json(['error' => 'El usuario se encuentra desactivado'], 403);
            }

            // Obtener todas las preguntas de seguridad del usuario
            $userQuestions = RespuestaSeguridadUsuario::where('usuario_cedula', $user->cedula)
                            ->with('pregunta')
                            ->get();

            if ($userQuestions->count() < 2) {
                return response()->json(['error' => 'El usuario no tiene suficientes preguntas de seguridad configuradas'], 400);
            }

            // Seleccionar 2 preguntas aleatorias
            $randomQuestions = $userQuestions->random(2);

            return response()->json([
                'questions' => $randomQuestions->map(function($q) {
                    return [
                        'id' => $q->id,
                        'pregunta' => $q->pregunta->question
                    ];
                })
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al procesar la solicitud'], 500);
        }
    }

    public function verifySecurityAnswers(Request $request)
    {
        try {
            $request->validate([
                'cedula' => 'required|numeric',
                'answers' => 'required|array|min:2'
            ]);

            $user = User::where('cedula', $request->cedula)->first();

            if (!$user) {
                return response()->json(['error' => 'Usuario no encontrado'], 404);
            }

            $correctAnswers = 0;
            foreach ($request->answers as $answer) {
                $question = RespuestaSeguridadUsuario::where('id', $answer['question_id'])
                                         ->where('usuario_cedula', $user->cedula)
                                         ->first();

                if ($question && Hash::check($answer['answer'], $question->respuesta_hash)) {
                    $correctAnswers++;
                }
            }

            // Verificar si todas las respuestas son correctas
            if ($correctAnswers === count($request->answers)) {
                // Generar y almacenar un token temporal para la sesión de reinicio
                $token = bin2hex(random_bytes(32));
                // IMPORTANTE: Se cambió la migración ya que la tabla que trea por defecto Laravel
                // trae por defecto el campo email y no cédula, lo que causaba error. 
                // Solucionado de momento, a menos que se plantee usar el email del usuario en el sistema.
                DB::table('password_reset_tokens')->updateOrInsert(
                    ['cedula' => $request->cedula],
                    [
                        'token' => $token,
                        'created_at' => now()
                    ]
                );

                return response()->json([
                    'success' => true,
                    'token' => $token
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Las respuestas proporcionadas no son correctas'
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al verificar las respuestas'], 500);
        }
    }

    public function resetPassword(CambiarContrasenaRequest $request)
    {
        try {
            // La validación del request (contraseña y cédula) ya fue realizada automáticamente
            // por el FormRequest antes de llegar a este método.
    
            $user = User::where('cedula', $request->cedula)->first();
    
            if (!$user) {
                return response()->json(['error' => 'Usuario no encontrado'], 404);
            }
    
            DB::beginTransaction();
            
            try {
                // Actualizar la contraseña
                $user->password = $request->newPassword;
                $user->save();
    
                // Eliminar el token de reinicio si existe
                DB::table('password_reset_tokens')->where('cedula', $request->cedula)->delete();
                
                DB::commit();
                return response()->json(['status' => 'success', 'message' => '¡La has cambiado exitosamente!']);
            } catch (\Exception $e) {
                DB::rollBack();
                // Este bloque maneja errores inesperados durante la transacción
                throw $e; 
            }
        } catch (ValidationException $e) {
            // Este bloque captura explícitamente los errores de validación
            return response()->json([
                'status' => 'error',
                'message' => 'Error de validación',
                'errors' => $e->errors() // Aquí se obtienen los mensajes de error
            ], 422);
        } catch (\Exception $e) {
            // Este bloque captura cualquier otra excepción inesperada
            // Muestra el mensaje de error real para depurar
            throw $e; 
        } 
    }
} 