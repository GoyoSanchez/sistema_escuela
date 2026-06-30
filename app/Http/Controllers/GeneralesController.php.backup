<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RelacionAlumnoRepresentante;
use Illuminate\Validation\ValidationException;
use App\Models\Parentesco;
use App\Models\Representante;
use App\Models\Estudiante;
use App\Models\GradoEstudiante;
use App\Models\HistorialGradoEstudiante;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GeneralesController extends Controller
{

    public function verificarRepresentante(Request $request) {

        $cedulaEstudiante = $request->post("cedula_estudiante");

        $existeRelacion = RelacionAlumnoRepresentante::where("cedula_estudiante", $cedulaEstudiante)->exists();

        return response()->json([
            "status" => $existeRelacion // Devuelve True o False a la respuesta JSON
        ]);
    }

    public function procesarCambiarRepresentante (Request $request) {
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
            return mensajeErrorModelo($error);
        } catch (\Exception $error) {
            DB::rollBack();
            return mensajeErrorInesperado($error);
        }
    }

    public function procesarAsignarRepresentante (Request $request) {
        
        try {
            $dataRepresentanteEstudiante = $request -> only([
                "cedula_representante",
                "cedula_estudiante",
                "id_parentesco"
            ]);
            
            $relacionRegistro = RelacionAlumnoRepresentante::create($dataRepresentanteEstudiante);

            return response()->json([
                'status' => 'success',
                'mensaje' => 'Representante asignado exitosamente.'
            ]);

        } catch (ValidationException $error) {
            return mensajeErrorModelo($error);
        } catch (\Exception $error) {
            return mensajeErrorInesperado($error);
        }

    }

    public function asignarRepresentante (Request $request) {
        $scripts = asset("js/generales.js");
        $seccion = "generales";
        $vistaActiva = "asignar_representante";

        $cedula_representante = $request->get("cedula_representante", "");
        $cedula_estudiante = $request->get("cedula_estudiante", "");
        $parentescos = Parentesco::all();

        return view("generales.asignar_representante", compact("scripts", "seccion", "vistaActiva", "cedula_representante", "cedula_estudiante", "parentescos"));
    }

    public function terminarAnio () {
        $scripts = asset("js/generales.js");
        $seccion = "generales";
        $vistaActiva = "terminar_anio";

        $anioActual = Carbon::now()->year; 
        $anioAnterior = Carbon::now()->subYear()->year;

        return view("generales.terminar_anio", compact("scripts", "seccion", "vistaActiva", "anioActual", "anioAnterior"));
    }

    public function procesarTerminarAnio (Request $request) {
        try {

            // Verificar si la tabla grado_estudiante está vacía
            $estudiantesGrados = GradoEstudiante::count();

            if ($estudiantesGrados == 0) {
                return response()->json([
                    'status' => 'error',
                    'mensaje' => 'No hay estudiantes con grados asignados. No se puede finalizar el año escolar.'
                ]);
            }

            $anioAnterior = Carbon::now()->subYear()->year;
            $anioActual = Carbon::now()->year; 

            DB::beginTransaction(); // Empezamos inserciones en la bd 

            $registroHistorial = DB::table('historial_grados_estudiantes')
            ->insertUsing(['cedula', 'grado', 'seccion', 'año_inicio', 'año_fin'], function ($query) use ($anioAnterior, $anioActual) {
                $query->select('e.cedula', 'g.grado','g.seccion', DB::raw("'$anioAnterior' as año_inicio"), DB::raw("'$anioActual' as año_fin"))
                ->from('estudiantes as e')
                ->join('grado_estudiante as g', 'e.cedula', '=', 'g.cedula')
                ->where('e.activo', 1);
            });

            $estudiantesInactivos = Estudiante::where("activo", 1)
                ->update(["activo" => 0]);

            $eliminarRegistros = GradoEstudiante::query()->delete();

            DB::commit();

            return response()->json([
                'status' => 'success',
                'mensaje' => 'Año Escolar Finalizado con Éxito',
                'usuario' => "estudiante"
            ]);
            
            
        // Errores de validacion
        } catch (ValidationException $error) {
            DB::rollBack(); //Revertimos inserciones en la bd
            return mensajeErrorModelo($error);

        // Cualquier otro tipo de error
        } catch (\Exception $error) {
            DB::rollBack(); // Revertimos inserciones en la bd
            return mensajeErrorInesperado($error);
        }
    }


    public function asignarGrado(Request $request)
    {
        $scripts     = asset('js/generales.js');
        $seccion     = 'generales';
        $vistaActiva = 'asignar_grado';
        $grados      = GradoEstudiante::obtenerGrados();
        $secciones   = GradoEstudiante::obtenerSecciones();
    
        $grado_seleccionado   = $request->input('grado');
        $seccion_seleccionada = $request->input('seccion');
    
        if ($grado_seleccionado && $seccion_seleccionada) {
    
            // ───────── parámetros de filtrado ─────────
            $anioActual  = now()->year;              // 2025
            $gradoPrevio = $grado_seleccionado - 1;  // ej. 3° si vas a registrar 4°
    
            /* ① Sub-query: para cada cédula → MAX(id)
               Esto nos da SOLO el último registro de cada estudiante            */
            $sub = HistorialGradoEstudiante::selectRaw('MAX(id) AS max_id')
                ->where('grado',  $gradoPrevio)
                ->where('año_fin', $anioActual)
                ->groupBy('cedula');
    
            /* ② Query final: unimos con el subquery y con la tabla estudiantes  */
            $estudiantes = HistorialGradoEstudiante::joinSub($sub, 't', function ($join) {
                    $join->on('historial_grados_estudiantes.id', '=', 't.max_id');
                })
                ->join(
                    'estudiantes',
                    'historial_grados_estudiantes.cedula',
                    '=',
                    'estudiantes.cedula'
                )
                ->where('estudiantes.activo', 0)   // solo inactivos
                ->select(
                    'historial_grados_estudiantes.*',
                    'estudiantes.nombres',
                    'estudiantes.apellidos'
                )
                ->get();
    
            return view(
                'generales.asignar_grado_masivo',
                compact(
                    'scripts',
                    'seccion',
                    'vistaActiva',
                    'estudiantes',
                    'grado_seleccionado',
                    'grados',
                    'secciones',
                    'seccion_seleccionada'
                )
            );
        }
    
        // rama sin filtros
        return view(
            'generales.asignar_grado_masivo',
            compact('scripts', 'seccion', 'vistaActiva', 'grados', 'secciones')
        );
    }

    public function procesarAsignarGrado (Request $request) {

        $cedula_estudiantes = $request->post("estudiantes");
        $grado = $request->post("grado_seleccionado");
        $seccion = $request->post("seccion_seleccionada");

        try {

            DB::beginTransaction(); // Empezamos inserciones en la bd 

            // Insertar los estudiantes en la tabla grado_estudiante
            foreach ($cedula_estudiantes as $cedula) {
                GradoEstudiante::create([
                    'cedula' => $cedula,
                    'grado' => $grado,
                    'seccion' => $seccion,
                    'escolaridad' => 'Regular',
                ]);

                Estudiante::where("cedula", $cedula) -> update(["activo" => 1]);
            }

            DB::commit();  // Terminamos Inserciones

            return response()->json([
                'status' => 'success',
                'mensaje' => "Estudiantes asignados a $grado grado '$seccion'",
                'usuario' => "estudiante"
            ]);
            
            
        // Errores de validacion
        } catch (ValidationException $error) {
            DB::rollBack(); //Revertimos inserciones en la bd
            return mensajeErrorModelo($error);

        // Cualquier otro tipo de error
        } catch (\Exception $error) {
            DB::rollBack(); // Revertimos inserciones en la bd
            return mensajeErrorInesperado($error);
        }
    }


}
