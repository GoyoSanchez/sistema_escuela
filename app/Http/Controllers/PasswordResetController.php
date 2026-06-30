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
                'cedula' => 'required|numeric|digits_between:7,8',
            ], [
                'cedula.digits_between' => 'La cédula debe tener 7 u 8 dígitos numéricos.',
            ]);

            $user = User::where('cedula', $request->cedula)->first();

            if (!$user) {
                return response()->json(['error' => 'Usuario no encontrado'], 404);
            }

            if (!$user->activo) {
                return response()->json(['error' => 'El usuario se encuentra desactivado'], 403);
            }

            $userQuestions = RespuestaSeguridadUsuario::where('usuario_cedula', $user->cedula)
                            ->with('pregunta')
                            ->get();

            if ($userQuestions->count() < 2) {
                return response()->json(['error' => 'El usuario no tiene suficientes preguntas de seguridad configuradas'], 400);
            }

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
                'cedula'  => 'required|numeric|digits_between:7,8',
                'answers' => 'required|array|min:2'
            ], [
                'cedula.digits_between' => 'La cédula debe tener 7 u 8 dígitos numéricos.',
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

            if ($correctAnswers === count($request->answers)) {
                $token = bin2hex(random_bytes(32));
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
            $user = User::where('cedula', $request->cedula)->first();

            if (!$user) {
                return response()->json(['error' => 'Usuario no encontrado'], 404);
            }

            DB::beginTransaction();
            $user->password = $request->newPassword;
            $user->save();
            DB::table('password_reset_tokens')->where('cedula', $request->cedula)->delete();
            DB::commit();

            return response()->json(['status' => 'success', 'message' => '¡La has cambiado exitosamente!']);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error de validación',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            throw $e;
        }
    }
}