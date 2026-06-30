<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GradoEstudiante;
use App\Models\Genero;
use Illuminate\Support\Facades\DB;
use App\Models\Estudiante;
use App\Models\Parentesco;
use Carbon\Carbon;

class ReportesController extends Controller
{
    public function estudiantes() {
        $scripts = asset("js/reportes.js");
        $vistaActiva = "reportesEstudiantes";
        $seccion = "reportes";

        $grados = GradoEstudiante::obtenerGrados();
        $secciones = GradoEstudiante::obtenerSecciones();
        $generos = Genero::all();


        return view('reportes.estudiantes', compact('scripts', 'vistaActiva', 'seccion', 'grados', 'generos', "secciones"));
    }


    public function genReporteEstudiantes(Request $request)
    {

        $tipoReporte = $request->get("tipo_reporte");
        $fechaActual = Carbon::now()->format('d-m-Y');

        if ($tipoReporte == "activos") {


            $data = [
                "genero" => $request->get("genero", "todos"),
                "grado" => $request->get("grado", "todos"),
                "seccion" => $request->get("seccion", "todos"),
                "edad" => $request->get("edad", "todos"),
                "edad_inicio" => $request->get("edad_inicio", "todos"),
                "edad_fin" => $request->get("edad_fin", "todos")
            ];


            $query = DB::table("estudiantes")
                ->join("grado_estudiante", "estudiantes.cedula", "=", "grado_estudiante.cedula")
                ->join("generos", "estudiantes.id_genero", "=", "generos.id_genero")
                ->select(
                    "estudiantes.nombres",
                    "estudiantes.apellidos",
                    "estudiantes.cedula",
                    "grado_estudiante.grado",
                    "grado_estudiante.seccion",
                    "generos.genero",
                    DB::raw('TIMESTAMPDIFF(YEAR, estudiantes.fecha_nacimiento, CURDATE()) as edad'),
                    "estudiantes.fecha_registro"
                )
                ->orderBy("grado_estudiante.grado", "asc")
                ->orderBy("grado_estudiante.seccion", "asc")
                ->orderBy("estudiantes.nombres", "asc");
            if ($data["genero"] !== "todos") {
                $query->where("estudiantes.id_genero", $data["genero"]);
            }
            if ($data["grado"] !== "todos") {
                $query->where("grado_estudiante.grado", $data["grado"]);
            }
            if ($data["seccion"] !== "todos") {
                $query->where("grado_estudiante.seccion", $data["seccion"]);
            }
            if ($data["edad"] !== "todos" && $data["edad_inicio"] !== "todos" && $data["edad_fin"] !== "todos") {
                $query->havingBetween("edad", [$data["edad_inicio"], $data["edad_fin"]]);
            }

            $estudiantes = $query->get();
            $cantidadEstudiantes = $estudiantes->count();

            return view("reportes.estudiantes_generar", compact("estudiantes", "cantidadEstudiantes", "data", "fechaActual"));


        } else if ($tipoReporte == "historico") {
            $data = [
                "genero" => $request->get("genero", "todos"),
                "grado" => $request->get("grado", "todos"),
                "seccion" => $request->get("seccion", "todos"),
                "anio" => $request->get("anio", "todos"),
                "anio_inicio" => $request->get("anio_inicio", "todos"),
                "anio_fin" => $request->get("anio_fin", "todos")
            ];

            
            // Construir la consulta principal
            $query = DB::table('historial_grados_estudiantes')
            ->join('estudiantes', 'historial_grados_estudiantes.cedula', '=', 'estudiantes.cedula');

            // Aplicar filtros en la tabla estudiantes
            if ($data['genero'] !== 'todos') {
                $query->where('estudiantes.id_genero', $data['genero']);
            }

            // Aplicar filtros en la tabla historial_grados_estudiantes
            if ($data['grado'] !== 'todos') {
                $query->where('historial_grados_estudiantes.grado', $data['grado']);
            }
            if ($data['seccion'] !== 'todos') {
                $query->where('historial_grados_estudiantes.seccion', $data['seccion']);
            }
            if ($data['anio'] !== 'todos') {
                $query->where(function ($q) use ($data) {
                    $q->where('historial_grados_estudiantes.año_inicio', '>=', $data['anio_inicio'])
                    ->where('historial_grados_estudiantes.año_fin', '<=', $data['anio_fin']);
                });
            }

            $estudiantes = $query->select('historial_grados_estudiantes.*', 'estudiantes.*')
                ->orderBy('historial_grados_estudiantes.año_inicio', 'asc')
                ->orderBy('historial_grados_estudiantes.grado', 'asc')
                ->get();
            $cantidadEstudiantes = $estudiantes->count();


            return view("reportes.estudiantes_historico", compact("estudiantes", "cantidadEstudiantes", "data", "fechaActual"));
        }
    }


    public function representantes() {
        $scripts = asset("js/reportes.js");
        $vistaActiva = "reportesRepresentantes";
        $seccion = "reportes";

        $grados = GradoEstudiante::obtenerGrados();
        $secciones = GradoEstudiante::obtenerSecciones();
        $generos = Genero::all();
        $parentescos = Parentesco::all();

        return view('reportes.representantes', compact('scripts', 'vistaActiva', 'seccion', 'grados', 'generos', "secciones", "parentescos"));
    }

    public function genReporterepresentantes(Request $request) {

        // Filtros Representantes
        $dataRep = [
            "genero" => $request -> get("rep_genero"),
            "parentesco" => $request -> get("rep_parentesco"),
        ];

        // Filtros Estudiantes
        $dataEst = [
            "genero" => $request -> get("est_genero"),
            "grado" => $request -> get("est_grado"),
            "seccion" => $request -> get("est_seccion"),
        ];

        $fechaActual = Carbon::now()->format('d-m-Y');

        $query = DB::table("relacion_alumno_representante")
            ->join("representantes", "relacion_alumno_representante.cedula_representante", "=", "representantes.cedula")
            ->join("parentescos", "relacion_alumno_representante.id_parentesco", "=", "parentescos.id_parentesco")
            ->join("estudiantes", "relacion_alumno_representante.cedula_estudiante", "=", "estudiantes.cedula")
            ->join("grado_estudiante", "estudiantes.cedula", "=", "grado_estudiante.cedula")
            ->join("generos", "estudiantes.id_genero", "=", "generos.id_genero")
            ->select(
                DB::raw("CONCAT(representantes.nombres, ' ', representantes.apellidos) as rep"),
                "representantes.cedula as cedRep",
                "parentescos.parentesco",
                "representantes.telefono",
                "representantes.correo",
                DB::raw("CONCAT(estudiantes.nombres, ' ', estudiantes.apellidos) as est"),
                "estudiantes.cedula as cedEst",
                "generos.genero as genEst",
                "grado_estudiante.grado as grado",
                "grado_estudiante.seccion as seccion"
            )
            ->where("estudiantes.activo", 1);

        
        // Filtros de representantes
        if ($dataRep["genero"]) {
            $query->where("representantes.id_genero", $dataRep["genero"]);
        };
        if ($dataRep["parentesco"]) {
            $query->where("parentescos.id_parentesco", $dataRep["parentesco"]);
        };

        // Filtros de estudiantes
        if ($dataEst["genero"]) {
            $query->where("estudiantes.id_genero", $dataEst["genero"]);
        };
        if ($dataEst["grado"]) {
            $query->where("grado_estudiante.grado", $dataEst["grado"]);
        };
        if ($dataEst["seccion"]) {
            $query->where("grado_estudiante.seccion", $dataEst["seccion"]);
        };



        $registros = $query->get();
        $cantidadEstudiantes = $registros->count();

        $data = $registros->groupBy("cedRep");
        $cantidadRepresentantes = $data->count();

        $parentescoSeleccionado = null;
        $generoRep = null;
        $generoEst = null;

        if ($dataRep["parentesco"]) {
            $parentescoSeleccionado = Parentesco::where("id_parentesco", $dataRep["parentesco"])->first()->parentesco;
        } else {
            $parentescoSeleccionado = "Todos";
        }

        if ($dataRep["genero"]) {
            $generoRep = Genero::where("id_genero", $dataRep["genero"])->first()->genero;
        } else {
            $generoRep = "Todos";
        }

        if ($dataEst["genero"]) {
            $generoEst = Genero::where("id_genero", $dataEst["genero"])->first()->genero;
        } else {
            $generoEst = "Todos";
        }
        


        return view ("reportes.representantes_generar", compact("data", "fechaActual", "cantidadEstudiantes", "cantidadRepresentantes", "dataRep", "dataEst", "parentescoSeleccionado", "generoRep", "generoEst"));
    }

        /**
     * Muestra el formulario para reporte de estudiantes inactivos
     */
    public function estudiantesInactivos()
    {
        $scripts = asset("js/reportes.js");
        $vistaActiva = "reportesEstudiantesInactivos";
        $seccion = "reportes";

        $grados = GradoEstudiante::obtenerGrados();
        $secciones = GradoEstudiante::obtenerSecciones();
        $generos = Genero::all();

        return view('reportes.estudiantes_inactivos', compact('scripts', 'vistaActiva', 'seccion', 'grados', 'generos', 'secciones'));
    }

    /**
     * Genera el reporte de estudiantes inactivos (activo = 0)
     */
    public function genReporteEstudiantesInactivos(Request $request)
    {
        $fechaActual = Carbon::now()->format('d-m-Y');

        $data = [
            "genero" => $request->get("genero", "todos"),
            "grado"  => $request->get("grado", "todos"),
            "seccion"=> $request->get("seccion", "todos"),
            "edad"   => $request->get("edad", "todos"),
            "edad_inicio" => $request->get("edad_inicio", "todos"),
            "edad_fin"    => $request->get("edad_fin", "todos")
        ];

        $query = DB::table("estudiantes")
            ->leftJoin("grado_estudiante", "estudiantes.cedula", "=", "grado_estudiante.cedula")
            ->join("generos", "estudiantes.id_genero", "=", "generos.id_genero")
            ->select(
                "estudiantes.nombres",
                "estudiantes.apellidos",
                "estudiantes.cedula",
                "grado_estudiante.grado",
                "grado_estudiante.seccion",
                "generos.genero",
                DB::raw('TIMESTAMPDIFF(YEAR, estudiantes.fecha_nacimiento, CURDATE()) as edad'),
                "estudiantes.fecha_registro"
            )
            ->where("estudiantes.activo", 0)
            ->orderBy("estudiantes.apellidos", "asc")
            ->orderBy("estudiantes.nombres", "asc");

        if ($data["genero"] !== "todos") {
            $query->where("estudiantes.id_genero", $data["genero"]);
        }
        if ($data["grado"] !== "todos") {
            $query->where("grado_estudiante.grado", $data["grado"]);
        }
        if ($data["seccion"] !== "todos") {
            $query->where("grado_estudiante.seccion", $data["seccion"]);
        }
        if ($data["edad"] !== "todos" && $data["edad_inicio"] !== "todos" && $data["edad_fin"] !== "todos") {
            $query->havingBetween("edad", [$data["edad_inicio"], $data["edad_fin"]]);
        }

        $estudiantes = $query->get();
        $cantidadEstudiantes = $estudiantes->count();

        return view("reportes.estudiantes_inactivos_generar", compact("estudiantes", "cantidadEstudiantes", "data", "fechaActual"));
    }
/**
 * Muestra formulario para reporte de empleados (Directivos + Administrativos + Docentes)
 */
public function personalEmpleados()
{
    $scripts = asset("js/reportes.js");
    $vistaActiva = "reportesPersonalEmpleados";
    $seccion = "reportes";

    $cargos = ['Directivo', 'Administrativo', 'Docente']; // ← orden jerárquico
    // Comentado departamento (no usado)
    // $departamentos = \App\Models\Personal::select('departamento')->distinct()->pluck('departamento');

    return view('reportes.personal_empleados', compact('scripts', 'vistaActiva', 'seccion', 'cargos'));
}
/**
 * Genera reporte de empleados (Directivos + Administrativos + Docentes)
 */
public function genReportePersonalEmpleados(Request $request)
{
    $fechaActual = Carbon::now()->format('d-m-Y');
    $estado = $request->get('estado', 'todos');
    $cargo = $request->get('cargo', 'todos');
    $departamento = $request->get('departamento', 'todos');
    $edad_rango = $request->get('edad_rango', 'todos');
    $edad_inicio = $request->get('edad_inicio');
    $edad_fin = $request->get('edad_fin');

    $query = \App\Models\Personal::whereIn('cargo', ['Administrativo', 'Docente']);

    if ($estado === 'activos') $query->where('activo', 1);
    elseif ($estado === 'inactivos') $query->where('activo', 0);
    if ($cargo !== 'todos') $query->where('cargo', $cargo);
    if ($departamento !== 'todos') $query->where('departamento', $departamento);
    if ($edad_rango === 'personalizado' && $edad_inicio && $edad_fin) {
        $fechaInicio = Carbon::now()->subYears($edad_fin)->format('Y-m-d');
        $fechaFin = Carbon::now()->subYears($edad_inicio)->format('Y-m-d');
        $query->whereBetween('fecha_nacimiento', [$fechaInicio, $fechaFin]);
    }

    $personal = $query->orderBy('apellidos')->get();
    $cantidad = $personal->count();

    return view('reportes.personal_generar', compact('personal', 'cantidad', 'fechaActual', 'estado', 'cargo', 'departamento', 'edad_rango', 'edad_inicio', 'edad_fin'));
}

/**
 * Muestra formulario para reporte de obreros
 */
public function personalObreros()
{
    $scripts = asset("js/reportes.js");
    $vistaActiva = "reportesPersonalObreros";
    $seccion = "reportes";

    // $departamentos = \App\Models\Personal::where('cargo', 'Obrero')->select('departamento')->distinct()->pluck('departamento'); // COMENTADO

    // return view('reportes.personal_obreros', compact('scripts', 'vistaActiva', 'seccion', 'departamentos'));
    return view('reportes.personal_obreros', compact('scripts', 'vistaActiva', 'seccion'));
}

/**
 * Genera reporte de obreros
 */
public function genReportePersonalObreros(Request $request)
{
    $fechaActual = Carbon::now()->format('d-m-Y');
    $estado = $request->get('estado', 'todos');
    $departamento = $request->get('departamento', 'todos');
    $edad_rango = $request->get('edad_rango', 'todos');
    $edad_inicio = $request->get('edad_inicio');
    $edad_fin = $request->get('edad_fin');

    $query = \App\Models\Personal::where('cargo', 'Obrero');

    if ($estado === 'activos') $query->where('activo', 1);
    elseif ($estado === 'inactivos') $query->where('activo', 0);
    if ($departamento !== 'todos') $query->where('departamento', $departamento);
    if ($edad_rango === 'personalizado' && $edad_inicio && $edad_fin) {
        $fechaInicio = Carbon::now()->subYears($edad_fin)->format('Y-m-d');
        $fechaFin = Carbon::now()->subYears($edad_inicio)->format('Y-m-d');
        $query->whereBetween('fecha_nacimiento', [$fechaInicio, $fechaFin]);
    }

    $personal = $query->orderBy('apellidos')->get();
    $cantidad = $personal->count();

    return view('reportes.personal_generar', compact('personal', 'cantidad', 'fechaActual', 'estado', 'departamento', 'edad_rango', 'edad_inicio', 'edad_fin'));
}
    
}
