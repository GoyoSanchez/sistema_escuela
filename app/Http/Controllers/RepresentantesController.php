<?php

namespace App\Http\Controllers;

use App\Models\Representante;
use App\Models\Genero;
use App\Models\Nacionalidad;
use App\Models\Parentesco;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RepresentantesController extends Controller
{
    public function index (Request $request) {

        $vistaActiva = "verRepresentantes";
        $seccion = "representantes";

        $ordenarPor = $request->get('ordenarPor', 'cedula');
        $ordenDireccion = $request->get('ordenDireccion', 'asc');
        
        $representantes = Representante::orderBy($ordenarPor, $ordenDireccion)->paginate(7);
        
        return view('representantes.listar_representantes', compact('vistaActiva', 'seccion', 'representantes', 'ordenarPor', 'ordenDireccion'));
    }

    public function create () {

        $scripts = asset("js/representantes.js");
        $vistaActiva="crearRepresentante";
        $seccion = "representantes";

        $generos = Genero::all();
        $nacionalidades = Nacionalidad::all();

        return view("representantes/crear_representante", compact("scripts", "vistaActiva", "seccion", "generos", "nacionalidades"));
    }

    public function store (Request $request) {
        try {

            $dataRepresentante = $request->only([
                'nombres',
                'apellidos',
                'cedula',
                'id_genero',
                'fecha_nacimiento',
                'lugar_nacimiento',
                'id_nacionalidad',
                'correo',
                'telefono',
            ]);

            $representanteRegistro = Representante::create($dataRepresentante);

            return response()->json([
                'status' => 'success',
                'mensaje' => 'Representante registrado con éxito.',
                'usuario' => "representante"
            ]);
            
            
        // Errores de validacion
        } catch (ValidationException $error) {
            return mensajeErrorModelo($error);

        // Cualquier otro tipo de error
        } catch (\Exception $error)  {
            return response()->json(["status" => "error", "mensaje" => "Ha ocurrido un error inesperado. Por favor comuniquese con el administrador del sistema $error"]);
        }
    }

    public function search (Request $request) {

        // Primero intenta obtener la cédula desde la solicitud, luego desde la sesión
        $cedula = $request->get("cedula");

        if ($cedula) {

            $representante = Representante::where("cedula", $cedula)->first();

            if ($representante) {
                return redirect()->route("representantes.edit", ["cedula" => $cedula]);
            } else {
                return redirect()->route("representantes.search")->with("error", "No existe ningún representante con la cédula {$cedula}");
            }
            
        }

        // Si no se proporciona cédula o cualquier otro caso, retorna la vista por defecto
        $seccion = "representantes";
        $vistaActiva = "buscarRepresentante";
        
        return view("representantes/buscar_representante", compact("seccion", "vistaActiva"));
    }

    public function edit ($cedula) {
        $dataRepresentante = Representante::where("cedula", $cedula) -> first(); // Devuelve null si no encuentra

        if ($dataRepresentante == null) {
            return redirect()->route("representante.search")->with("error", "No existe ningún representante con la cédula {$cedula}");
        }

        $scripts = asset("js/representantes.js");
        $seccion = "representantes";
        $vistaActiva = "buscarRepresentante";

        $representante = Representante::where("cedula", $cedula)->first();

        $representados = DB::table('relacion_alumno_representante')
        ->join('estudiantes', 'relacion_alumno_representante.cedula_estudiante', '=', 'estudiantes.cedula')
        ->join('parentescos', 'relacion_alumno_representante.id_parentesco', '=', 'parentescos.id_parentesco')
        ->where('relacion_alumno_representante.cedula_representante', $cedula)
        ->select(
            'estudiantes.nombres',
            'estudiantes.apellidos',
            'estudiantes.cedula',
            'estudiantes.cedula',
            'estudiantes.id_nacionalidad',
            'estudiantes.id_genero',
            'estudiantes.activo',
            'parentescos.parentesco',
        )
        ->get();

        $nacionalidades = Nacionalidad::all();
        $generos = Genero::all();
        
        return view("representantes/editar_representante", compact("scripts", "seccion", "vistaActiva", "representante", "representados", "nacionalidades", "generos"));
    }

    public function actualizarInformacionPersonal (Request $request) {

        try {

            $id_representante = $request->post("id_representante");

            $dataRepresentante = $request->only([
                'cedula',
                'id_nacionalidad',
                'nombres',
                'apellidos',
                'id_genero',
                'fecha_nacimiento',
                'lugar_nacimiento',
            ]);

            $representante = Representante::where('id_representante', $id_representante)->first();
            $representante->fill($dataRepresentante);
            $representante->save();

            return response()->json([
                'status' => 'success',
                'mensaje' => 'Información Actualizada con Éxito'
            ]);

        // Errores de validacion
        } catch (ValidationException $error) {
            return mensajeErrorModelo($error);

        // Cualquier otro tipo de error
        } catch (\Exception $error)  {
            return response()->json(["status" => "error", "mensaje" => "Ha ocurrido un error inesperado. Por favor comuniquese con el administrador del sistema $error"]);
        }
    }
    
    public function actualizarInformacionAdicional (Request $request) {

        try {

            $id_representante = $request->post("id_representante");

            $dataRepresentante = $request->only([
                'correo',
                'telefono',
            ]);

            $representante = Representante::where('id_representante', $id_representante)->first();
            $representante->fill($dataRepresentante);
            $representante->save();

            return response()->json([
                'status' => 'success',
                'mensaje' => 'Información Actualizada con Éxito'
            ]);

        // Errores de validación
        } catch (ValidationException $error) {
            return mensajeErrorModelo($error);

        // Cualquier otro tipo de error
        } catch (\Exception $error)  {
            return response()->json(["status" => "error", "mensaje" => "Ha ocurrido un error inesperado. Por favor comuniquese con el administrador del sistema $error"]);
        }
    }

}
