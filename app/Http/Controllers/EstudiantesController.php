<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use App\Models\Genero;
use App\Models\GradoEstudiante;
use App\Models\HistorialGradoEstudiante;
use App\Models\Nacionalidad;
use App\Models\Talla;

use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;


class EstudiantesController extends Controller
{
    public function index (Request $request) {

        $vistaActiva = "listarEstudiantes";
        $seccion = "estudiantes";

        $ordenarPor = $request->get('ordenarPor', 'cedula');
        $ordenDireccion = $request->get('ordenDireccion', 'asc');
        
        $estudiantes = Estudiante::orderBy($ordenarPor, $ordenDireccion)->paginate(7);
        
        return view('estudiantes.listar_estudiantes', compact('vistaActiva', 'seccion', 'estudiantes', 'ordenarPor', 'ordenDireccion'));
    }


    public function create () {

        $scripts = asset("js/estudiantes.js");
        $vistaActiva="crearEstudiante";
        $seccion = "estudiantes";

        $generos = Genero::all();
        $nacionalidades = Nacionalidad::all();
        $grados = GradoEstudiante::obtenerGrados();
        $secciones = GradoEstudiante::obtenerSecciones();

        return view("estudiantes.crear_estudiante", compact("scripts", "vistaActiva", "seccion", "generos", "nacionalidades", "grados", "secciones"));
    }


    public function store (Request $request) {
        try {

            $dataEstudiante = $request->only([
                'nombres',
                'apellidos',
                'cedula',
                'id_genero',
                'fecha_nacimiento',
                'lugar_nacimiento',
                'id_nacionalidad',
                'activo',
            ]);

            $dataGrado = $request -> only([
                "cedula",
                "grado",
                "seccion",
                "escolaridad",
            ]);

            $dataTallas = $request -> only([
                "cedula",
                "camisa",
                "pantalon",
                "zapatos",
            ]);

            DB::beginTransaction(); // Empezamos inserciones en la bd
            $estudianteRegistro = Estudiante::create($dataEstudiante);
            $gradoRegistro = GradoEstudiante::create($dataGrado);
            $tallaRegistro = Talla::create($dataTallas);
            DB::commit(); // inserciones terminadas

            return response()->json([
                'status' => 'success',
                'mensaje' => 'Estudiante registrado con éxito.',
                'usuario' => "estudiante"
            ]);
            
            
        // Errores de validacion
        } catch (ValidationException $error) {
            DB::rollBack(); //Revertimos inserciones en la bd
            return mensajeErrorModelo($error);

        // Cualquier otro tipo de error
        } catch (\Exception $error)  {
            DB::rollBack(); // Revertimos inserciones en la bd
            return mensajeErrorInesperado($error);
        }
    }


    public function search (Request $request) {

        // Primero intenta obtener la cédula desde la solicitud, luego desde la sesión
        $cedula = $request->get("cedula");

        if ($cedula) {

            $estudiante = Estudiante::where("cedula", $cedula)->first();

            // Si se encuentra un estudiante con la cédula redirigimos a la pagina de edición
            if ($estudiante) {
                return redirect()->route("estudiantes.edit", ["cedula" => $cedula]);
            } else {
                return redirect()->route("estudiantes.search")->with("error", "No existe ningún estudiante con la cédula {$cedula}");
            }
            
        }

        // Si no se proporciona cédula o cualquier otro caso, retorna la vista por defecto
        $seccion = "estudiantes";
        $vistaActiva = "buscarEstudiante";
        
        return view("estudiantes.buscar_estudiante", compact("seccion", "vistaActiva"));
    }


    public function edit ($cedula) {
        $dataEstudiante = Estudiante::where("cedula", $cedula) -> first(); // Devuelve null si no encuentra

        if ($dataEstudiante == null) {
            return redirect()->route("estudiantes.search")->with("error", "No existe ningún estudiante con la cédula {$cedula}");
        }

        $scripts = asset("js/estudiantes.js");
        $seccion = "estudiantes";
        $vistaActiva = "buscarEstudiante";

        $estudiante = Estudiante::where("cedula", $cedula) -> first();
        
        $representante = DB::table('relacion_alumno_representante')
        ->join('representantes', 'relacion_alumno_representante.cedula_representante', '=', 'representantes.cedula')
        ->join('parentescos', 'relacion_alumno_representante.id_parentesco', '=', 'parentescos.id_parentesco')
        ->where('relacion_alumno_representante.cedula_estudiante', $cedula)
        ->select(
            'representantes.nombres',
            'representantes.apellidos',
            'representantes.cedula',
            'representantes.cedula',
            'representantes.id_nacionalidad',
            'representantes.id_genero',
            'parentescos.parentesco',
        )
        ->first(); // obtenemos un solo registro

        $gradoEstudiante = GradoEstudiante::where("cedula", $cedula) -> first();

        $historicoEstudiante = HistorialGradoEstudiante::where("cedula", $cedula)->get();

        $estudianteTallas = Talla::where("cedula", $cedula)->first();

        $nacionalidades = Nacionalidad::all();
        $generos = Genero::all();
        $grados = GradoEstudiante::obtenerGrados();
        $secciones = GradoEstudiante::obtenerSecciones();

        return view("estudiantes.editar_estudiante", compact("seccion", "vistaActiva", "scripts", "estudiante", "representante", "gradoEstudiante", "historicoEstudiante", "estudianteTallas", "nacionalidades", "generos", "grados", "secciones"));
    }


    public function actualizarInformacionPersonal (Request $request) {

        try {

            $id_estudiante = $request->post("id_estudiante");

            $dataEstudiante = $request->only([
                'cedula',
                'id_nacionalidad',
                'nombres',
                'apellidos',
                'id_genero',
                'fecha_nacimiento',
                'lugar_nacimiento',
            ]);

            $estudiante = Estudiante::where('id_estudiante', $id_estudiante)->first();
            $estudiante->fill($dataEstudiante);
            $estudiante->save();

            return response()->json([
                'status' => 'success',
                'mensaje' => 'Información Actualizada con Éxito'
            ]);

        // Errores de validacion
        } catch (ValidationException $error) {
            DB::rollBack(); //Revertimos inserciones en la bd
            return mensajeErrorModelo($error);

        // Cualquier otro tipo de error
        } catch (\Exception $error)  {
            DB::rollBack(); // Revertimos inserciones en la bd
            return mensajeErrorInesperado($error);
        }
    }

    public function actualizarDataEstudio (Request $request) {

        try {
            $cedula = $request->post("cedula");

            $dataGrado = $request->only([
                "grado",
                "seccion",
                "escolaridad",
            ]);

            $estudiante = GradoEstudiante::where('cedula', $cedula)->first();
            $estudiante->fill($dataGrado);
            $estudiante->save();

            return response()->json([
                'status' => 'success',
                'mensaje' => 'Data de Estudio Actualizada Exitosamente'
            ]);

        // Errores de validacion
        } catch (ValidationException $error) {
            DB::rollBack(); //Revertimos inserciones en la bd
            return mensajeErrorModelo($error);

        // Cualquier otro tipo de error
        } catch (\Exception $error)  {
            DB::rollBack(); // Revertimos inserciones en la bd
            return mensajeErrorInesperado($error);
        }
    }


    public function asignarGrado (Request $request) {

        try {

            $dataGrado = $request -> only([
                "cedula",
                "grado",
                "seccion",
                "escolaridad",
            ]);

            DB::beginTransaction();

            $gradoRegistro = GradoEstudiante::create($dataGrado);
            $estudiante = Estudiante::where("cedula", $dataGrado["cedula"])->first();
            $estudiante->activo = 1;
            $estudiante->save();
            DB::commit();

            return response()->json([
                'status' => 'success',
                'mensaje' => 'Asignación de Grado Exitosa'
            ]);
            

        // Errores de validacion
        } catch (ValidationException $error) {
            DB::rollBack(); //Revertimos inserciones en la bd
            return mensajeErrorModelo($error);

        // Cualquier otro tipo de error
        } catch (\Exception $error)  {
            DB::rollBack(); // Revertimos inserciones en la bd
            return mensajeErrorInesperado($error);
        }


    }


    public function actualizarInformacionAdicional (Request $request) {

        try {

            $cedula = $request->post("cedula");
            
            $dataTallas = $request -> only([
                "camisa",
                "pantalon",
                "zapatos",
            ]);
            
            DB::beginTransaction(); // Empezamos inserciones en la bd

            $talla = Talla::where('cedula', $cedula)->first();
            $talla->fill($dataTallas);
            $talla->save();


            DB::commit(); // inserciones terminadas

            return response()->json([
                'status' => 'success',
                'mensaje' => 'Información Actualizada con Éxito'
            ]);
            
            
            // Errores de validacion
            } catch (ValidationException $error) {
                DB::rollBack(); //Revertimos inserciones en la bd
                return mensajeErrorModelo($error);

            // Cualquier otro tipo de error
            } catch (\Exception $error)  {
                DB::rollBack(); // Revertimos inserciones en la bd
                return mensajeErrorInesperado($error);
            }
    }
    

    public function desincorporar(Request $request) {
        // Funcion que se encarga de desincorporar un estudiante a nivel de estudio actual, eliminandolo de la tabla grado_estudiante, actualizando su estado a 0 y crer un registro en la tabla historial_grados_estudiantes
        
        try {

            $cedula = $request->post("cedula");
            $gradoAntiguo = $request->post("grado");
            $seccionAntiguo = $request->post("seccion");

            // Obtener año actual y siguiente para crear el registro historico del estudiante
            $añoAnterior = Carbon::now()->subYear()->year;
            $añoActual = Carbon::now()->year;


            // Empezamos cambios en la base de datos
            DB::beginTransaction();

            $estudianteGrado = GradoEstudiante::where("cedula", $cedula)->first();
            $estudianteGrado->delete();

            $estudianteInactivo = Estudiante::where("cedula", $cedula)->first();
            $estudianteInactivo->activo = 0;
            $estudianteInactivo->save();

            $estudianteRegistroHistorico = HistorialGradoEstudiante::create([
                'cedula' => $cedula,
                'año_inicio' => $añoAnterior,
                'año_fin' => $añoActual,
                'grado' => $gradoAntiguo,
                'seccion' => $seccionAntiguo
            ]);

            // Finalizamos cambios en la bd
            DB::commit();

            return response()->json([
                'status' => 'success',
                'mensaje' => 'Información Actualizada con Éxito'
            ]);

        // Errores de validacion
        } catch (ValidationException $error) {
            DB::rollBack();
            return mensajeErrorModelo($error);

        // Cualquier otro tipo de error
        } catch (\Exception $error)  {
            DB::rollBack();
            return mensajeErrorInesperado($error);
        }

    }


    public function seccion ($seccion, $subseccion = null) {
        return view("estudiante/subseccion", compact("seccion", "subseccion"));
    }
}
