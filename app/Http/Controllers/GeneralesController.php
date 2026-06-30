<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RelacionAlumnoRepresentante;
use Illuminate\Validation\ValidationException;
use App\Models\Parentesco;
use App\Models\Estudiante;
use App\Models\GradoEstudiante;
use App\Models\HistorialGradoEstudiante;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GeneralesController extends Controller
{
    // ====================================================================
    // Verificar si un estudiante ya tiene representante (AJAX)
    // ====================================================================
    public function verificarRepresentante(Request $request) {
        $cedulaEstudiante = $request->post("cedula_estudiante");
        $existeRelacion = RelacionAlumnoRepresentante::where("cedula_estudiante", $cedulaEstudiante)->exists();
        return response()->json(["status" => $existeRelacion]);
    }

    // ====================================================================
    // Cambiar representante (actualizar relación existente)
    // ====================================================================
    public function procesarCambiarRepresentante(Request $request) {
        try {
            $cedula_estudiante = $request->post("cedula_estudiante");
            $cedula_representante = $request->post("cedula_representante");
            $id_parentesco = $request->post("id_parentesco");

            $relacion = RelacionAlumnoRepresentante::where("cedula_estudiante", $cedula_estudiante)->first();
            DB::beginTransaction();
            $relacion->cedula_representante = $cedula_representante;
            $relacion->id_parentesco = $id_parentesco;
            $relacion->save();
            DB::commit();

            return response()->json([
                'status' => 'success',
                'mensaje' => 'El nuevo representante ha sido asignado correctamente.'
            ]);
        } catch (ValidationException $error) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'errors' => $error->errors(),
                'mensaje' => 'Errores de validación'
            ], 422);
        } catch (\Exception $error) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'mensaje' => 'Ha ocurrido un error inesperado. Contacte al administrador.'
            ], 500);
        }
    }

    // ====================================================================
    // ASIGNAR REPRESENTANTE – VERSIÓN CORREGIDA (SOLUCIÓN DEFINITIVA)
    // - Evita las validaciones automáticas del modelo para prevenir error 500
    // - Usa DB::table() en lugar de RelacionAlumnoRepresentante::create()
    // - Mensajes claros y búsqueda flexible de representante
    // ====================================================================
    public function procesarAsignarRepresentante(Request $request)
    {
        try {
            // Recibir y limpiar cédulas
            $cedula_representante = trim($request->cedula_representante);
            $cedula_estudiante = trim($request->cedula_estudiante);
            $id_parentesco = $request->id_parentesco;

            // Validar campos vacíos
            if (empty($cedula_representante) || empty($cedula_estudiante) || empty($id_parentesco)) {
                return response()->json([
                    'status' => 'error',
                    'mensaje' => 'Todos los campos son obligatorios.'
                ], 422);
            }

            // ==============================================================
            // Verificar existencia del estudiante
            // ==============================================================
            $estudiante = Estudiante::where('cedula', $cedula_estudiante)->first();
            if (!$estudiante) {
                return response()->json([
                    'status' => 'error',
                    'mensaje' => "El estudiante con cédula $cedula_estudiante no existe."
                ], 422);
            }

            // ==============================================================
            // Verificar existencia del representante (búsqueda flexible)
            // ==============================================================
            $representante = \App\Models\Representante::where('cedula', $cedula_representante)->first();
            if (!$representante) {
                // Intentar buscar solo el número (sin la letra V- o E-)
                $soloNumero = preg_replace('/[^0-9]/', '', $cedula_representante);
                $representante = \App\Models\Representante::where('cedula', 'LIKE', "%$soloNumero%")->first();
            }
            if (!$representante) {
                return response()->json([
                    'status' => 'error',
                    'mensaje' => "El representante con cédula $cedula_representante no existe."
                ], 422);
            }

            // ==============================================================
            // Verificar parentesco
            // ==============================================================
            $parentesco = Parentesco::where('id_parentesco', $id_parentesco)->first();
            if (!$parentesco) {
                return response()->json([
                    'status' => 'error',
                    'mensaje' => 'El parentesco seleccionado no es válido.'
                ], 422);
            }

            // ==============================================================
            // Verificar si el estudiante ya tiene representante (para mensaje claro)
            // ==============================================================
            $existeRelacion = RelacionAlumnoRepresentante::where('cedula_estudiante', $estudiante->cedula)->exists();
            if ($existeRelacion) {
                return response()->json([
                    'status' => 'error',
                    'mensaje' => "El estudiante ya tiene un representante asignado. Use la opción 'Cambiar representante' si desea modificarlo."
                ], 422);
            }

            // ==============================================================
            // Insertar relación usando DB::table (evita validaciones automáticas)
            // ==============================================================
            DB::table('relacion_alumno_representante')->insert([
                'cedula_estudiante'    => $estudiante->cedula,
                'cedula_representante' => $representante->cedula,
                'id_parentesco'        => $id_parentesco,
            ]);

            return response()->json([
                'status' => 'success',
                'mensaje' => 'Representante asignado exitosamente.'
            ]);

        } catch (\Exception $error) {
            // Capturar cualquier error inesperado y devolverlo para depurar
            return response()->json([
                'status' => 'error',
                'mensaje' => 'Error interno: ' . $error->getMessage(),
                'linea'   => $error->getLine(),
                'archivo' => $error->getFile()
            ], 500);
        }
    }

    // ====================================================================
    // Mostrar el formulario de asignar representante
    // ====================================================================
    public function asignarRepresentante(Request $request) {
        $scripts = asset("js/generales.js");
        $seccion = "generales";
        $vistaActiva = "asignar_representante";
        $cedula_representante = $request->get("cedula_representante", "");
        $cedula_estudiante = $request->get("cedula_estudiante", "");
        $parentescos = Parentesco::all();
        return view("generales.asignar_representante", compact("scripts", "seccion", "vistaActiva", "cedula_representante", "cedula_estudiante", "parentescos"));
    }

    // ====================================================================
    // Terminar año escolar – vista
    // ====================================================================
    public function terminarAnio() {
        $scripts = asset("js/generales.js");
        $seccion = "generales";
        $vistaActiva = "terminar_anio";
        $anioActual = Carbon::now()->year;
        $anioAnterior = Carbon::now()->subYear()->year;
        return view("generales.terminar_anio", compact("scripts", "seccion", "vistaActiva", "anioActual", "anioAnterior"));
    }

    // ====================================================================
    // Procesar finalización de año escolar
    // ====================================================================
    public function procesarTerminarAnio(Request $request) {
        try {
            $estudiantesGrados = GradoEstudiante::count();
            if ($estudiantesGrados == 0) {
                return response()->json([
                    'status' => 'error',
                    'mensaje' => 'No hay estudiantes con grados asignados. No se puede finalizar el año escolar.'
                ]);
            }
            $anioAnterior = Carbon::now()->subYear()->year;
            $anioActual = Carbon::now()->year;
            DB::beginTransaction();
            DB::table('historial_grados_estudiantes')
                ->insertUsing(['cedula', 'grado', 'seccion', 'año_inicio', 'año_fin'], function ($query) use ($anioAnterior, $anioActual) {
                    $query->select('e.cedula', 'g.grado', 'g.seccion', DB::raw("'$anioAnterior' as año_inicio"), DB::raw("'$anioActual' as año_fin"))
                        ->from('estudiantes as e')
                        ->join('grado_estudiante as g', 'e.cedula', '=', 'g.cedula')
                        ->where('e.activo', 1);
                });
            Estudiante::where("activo", 1)->update(["activo" => 0]);
            GradoEstudiante::query()->delete();
            DB::commit();
            return response()->json([
                'status' => 'success',
                'mensaje' => 'Año Escolar Finalizado con Éxito',
                'usuario' => "estudiante"
            ]);
        } catch (ValidationException $error) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'errors' => $error->errors(),
                'mensaje' => 'Errores de validación'
            ], 422);
        } catch (\Exception $error) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'mensaje' => 'Ha ocurrido un error inesperado. Contacte al administrador.'
            ], 500);
        }
    }

    // ====================================================================
    // Asignar grado masivo – vista
    // ====================================================================
    public function asignarGrado(Request $request) {
        $scripts = asset('js/generales.js');
        $seccion = 'generales';
        $vistaActiva = 'asignar_grado';
        $grados = GradoEstudiante::obtenerGrados();
        $secciones = GradoEstudiante::obtenerSecciones();
        $grado_seleccionado = $request->input('grado');
        $seccion_seleccionada = $request->input('seccion');
        if ($grado_seleccionado && $seccion_seleccionada) {
            $anioActual = now()->year;
            $gradoPrevio = $grado_seleccionado - 1;
            $sub = HistorialGradoEstudiante::selectRaw('MAX(id) AS max_id')
                ->where('grado', $gradoPrevio)
                ->where('año_fin', $anioActual)
                ->groupBy('cedula');
            $estudiantes = HistorialGradoEstudiante::joinSub($sub, 't', function ($join) {
                    $join->on('historial_grados_estudiantes.id', '=', 't.max_id');
                })
                ->join('estudiantes', 'historial_grados_estudiantes.cedula', '=', 'estudiantes.cedula')
                ->where('estudiantes.activo', 0)
                ->select('historial_grados_estudiantes.*', 'estudiantes.nombres', 'estudiantes.apellidos')
                ->get();
            return view('generales.asignar_grado_masivo', compact('scripts', 'seccion', 'vistaActiva', 'estudiantes', 'grado_seleccionado', 'grados', 'secciones', 'seccion_seleccionada'));
        }
        return view('generales.asignar_grado_masivo', compact('scripts', 'seccion', 'vistaActiva', 'grados', 'secciones'));
    }

    // ====================================================================
    // Procesar asignación masiva de grados
    // ====================================================================
    public function procesarAsignarGrado(Request $request) {
        $cedula_estudiantes = $request->post("estudiantes");
        $grado = $request->post("grado_seleccionado");
        $seccion = $request->post("seccion_seleccionada");
        try {
            DB::beginTransaction();
            foreach ($cedula_estudiantes as $cedula) {
                GradoEstudiante::create([
                    'cedula' => $cedula,
                    'grado' => $grado,
                    'seccion' => $seccion,
                    'escolaridad' => 'Regular',
                ]);
                Estudiante::where("cedula", $cedula)->update(["activo" => 1]);
            }
            DB::commit();
            return response()->json([
                'status' => 'success',
                'mensaje' => "Estudiantes asignados a $grado grado '$seccion'",
                'usuario' => "estudiante"
            ]);
        } catch (ValidationException $error) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'errors' => $error->errors(),
                'mensaje' => 'Errores de validación'
            ], 422);
        } catch (\Exception $error) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'mensaje' => 'Ha ocurrido un error inesperado. Contacte al administrador.'
            ], 500);
        }
    }
}