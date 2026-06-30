<?php

namespace App\Http\Controllers;

use App\Models\Representante;
use App\Models\Genero;
use App\Models\Parentesco;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RepresentantesController extends Controller
{
    public function index(Request $request)
    {
        $vistaActiva = "verRepresentantes";
        $seccion = "representantes";
        $ordenarPor = $request->get('ordenarPor', 'cedula');
        $ordenDireccion = $request->get('ordenDireccion', 'asc');
        $representantes = Representante::orderBy($ordenarPor, $ordenDireccion)->paginate(7);
        return view('representantes.listar_representantes', compact('vistaActiva', 'seccion', 'representantes', 'ordenarPor', 'ordenDireccion'));
    }

    public function create()
    {
        $scripts = asset("js/representantes.js");
        $vistaActiva = "crearRepresentante";
        $seccion = "representantes";
        $generos = Genero::all();
        return view("representantes.crear_representante", compact("scripts", "vistaActiva", "seccion", "generos"));
    }

    public function store(Request $request)
    {
        $tipo = trim($request->input('tipo_cedula'));
        $numero = preg_replace('/[^0-9]/', '', trim($request->input('numero_cedula')));

        $errors = [];

        if (!in_array($tipo, ['V', 'E'])) {
            $errors['tipo_cedula'] = 'El tipo de cédula debe ser V o E.';
        }
        if (strlen($numero) < 7 || strlen($numero) > 8) {
            $errors['numero_cedula'] = 'El número de cédula debe tener 7 u 8 dígitos numéricos.';
        }

        $cedula = $tipo . '-' . $numero;

        if (Representante::where('cedula', $cedula)->exists()) {
            $errors['cedula'] = 'La cédula ya está registrada.';
        }

        if (empty($request->nombres)) $errors['nombres'] = 'El nombre es obligatorio.';
        if (empty($request->apellidos)) $errors['apellidos'] = 'El apellido es obligatorio.';
        if (empty($request->id_genero)) $errors['id_genero'] = 'Debe seleccionar un género.';
        if (empty($request->fecha_nacimiento)) $errors['fecha_nacimiento'] = 'La fecha de nacimiento es obligatoria.';
        if (empty($request->lugar_nacimiento)) $errors['lugar_nacimiento'] = 'El lugar de nacimiento es obligatorio.';
        if (empty($request->correo)) $errors['correo'] = 'El correo es obligatorio.';
        if (empty($request->telefono)) $errors['telefono'] = 'El teléfono es obligatorio.';

        if (!empty($errors)) {
            return redirect()->back()->withErrors($errors)->withInput();
        }

        // ==================================================
        // FORZAR ASIGNACIÓN DE NACIONALIDAD (V→1, E→2)
        // ==================================================
        $data = [
            'nombres'          => $request->nombres,
            'apellidos'        => $request->apellidos,
            'cedula'           => $cedula,
            'id_genero'        => $request->id_genero,
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'lugar_nacimiento' => $request->lugar_nacimiento,
            'correo'           => $request->correo,
            'telefono'         => $request->telefono,
            'id_nacionalidad'  => ($tipo == 'V') ? 1 : 2,   // ← CLAVE: se asigna aquí
        ];

        Representante::create($data);

        return redirect()->route('representantes.index')->with('success', 'Representante registrado con éxito.');
    }

    public function search(Request $request)
    {
        $cedula = $request->get("cedula");
        if ($cedula) {
            $representante = Representante::where("cedula", $cedula)->first();
            if ($representante) {
                return redirect()->route("representantes.edit", $representante->id_representante);
            } else {
                return redirect()->route("representantes.search")->with("error", "No existe ningún representante con la cédula {$cedula}");
            }
        }
        $seccion = "representantes";
        $vistaActiva = "buscarRepresentante";
        return view("representantes.buscar_representante", compact("seccion", "vistaActiva"));
    }

    public function edit($id)
    {
        $representante = Representante::findOrFail($id);
        $scripts = asset("js/representantes.js");
        $seccion = "representantes";
        $vistaActiva = "buscarRepresentante";
        $representados = DB::table('relacion_alumno_representante')
            ->join('estudiantes', 'relacion_alumno_representante.cedula_estudiante', '=', 'estudiantes.cedula')
            ->join('parentescos', 'relacion_alumno_representante.id_parentesco', '=', 'parentescos.id_parentesco')
            ->where('relacion_alumno_representante.cedula_representante', $representante->cedula)
            ->select('estudiantes.nombres', 'estudiantes.apellidos', 'estudiantes.cedula',
                     'estudiantes.id_nacionalidad', 'estudiantes.id_genero', 'estudiantes.activo', 'parentescos.parentesco')
            ->get();
        $generos = Genero::all();
        return view("representantes.editar_representante", compact("scripts", "seccion", "vistaActiva", "representante", "representados", "generos"));
    }

    public function actualizarInformacionPersonal(Request $request, $id)
    {
        $representante = Representante::find($id);
        if (!$representante) {
            return redirect()->back()->with('error', 'Representante no encontrado.');
        }

        $tipo = trim($request->input('tipo_cedula'));
        $numero = preg_replace('/[^0-9]/', '', trim($request->input('numero_cedula')));

        $errors = [];

        if (!in_array($tipo, ['V', 'E'])) {
            $errors['tipo_cedula'] = 'El tipo de cédula debe ser V o E.';
        }
        if (strlen($numero) < 7 || strlen($numero) > 8) {
            $errors['numero_cedula'] = 'El número de cédula debe tener 7 u 8 dígitos numéricos.';
        }

        $cedula = $tipo . '-' . $numero;

        if (Representante::where('cedula', $cedula)->where('id_representante', '!=', $id)->exists()) {
            $errors['cedula'] = 'La cédula ya está registrada por otro representante.';
        }

        $id_nacionalidad = ($tipo == 'V') ? 1 : 2;

        if (empty($request->nombres)) $errors['nombres'] = 'El nombre es obligatorio.';
        if (empty($request->apellidos)) $errors['apellidos'] = 'El apellido es obligatorio.';
        if (empty($request->id_genero)) $errors['id_genero'] = 'Debe seleccionar un género.';
        if (empty($request->fecha_nacimiento)) $errors['fecha_nacimiento'] = 'La fecha de nacimiento es obligatoria.';
        if (empty($request->lugar_nacimiento)) $errors['lugar_nacimiento'] = 'El lugar de nacimiento es obligatorio.';
        if (empty($request->correo)) $errors['correo'] = 'El correo es obligatorio.';
        if (empty($request->telefono)) $errors['telefono'] = 'El teléfono es obligatorio.';

        if (!empty($errors)) {
            return redirect()->back()->withErrors($errors)->withInput();
        }

        $representante->cedula = $cedula;
        $representante->nombres = $request->nombres;
        $representante->apellidos = $request->apellidos;
        $representante->id_genero = $request->id_genero;
        $representante->id_nacionalidad = $id_nacionalidad;
        $representante->fecha_nacimiento = $request->fecha_nacimiento;
        $representante->lugar_nacimiento = $request->lugar_nacimiento;
        $representante->correo = $request->correo;
        $representante->telefono = $request->telefono;
        $representante->save();

        return redirect()->route('representantes.index')->with('success', 'Representante actualizado correctamente.');
    }

    public function actualizarInformacionAdicional(Request $request)
    {
        $id = $request->input('id_representante');
        $representante = Representante::find($id);
        if (!$representante) {
            return response()->json(['status' => 'error', 'mensaje' => 'Representante no encontrado.'], 404);
        }
        $representante->correo = $request->correo;
        $representante->telefono = $request->telefono;
        $representante->save();

        return response()->json(['status' => 'success', 'mensaje' => 'Información adicional actualizada.']);
    }
}