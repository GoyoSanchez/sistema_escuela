<?php

namespace App\Http\Controllers;

use App\Models\Estado;
use App\Models\Municipio;
use App\Models\Parroquia;
use App\Models\Personal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PersonalController extends Controller
{
    /**
    * Listar personal con filtro por estado (activos, inactivos, todos)
    */
    public function index(Request $request)
    {
        $estado = $request->get('estado', 'activos'); // activos, inactivos, todos

        $query = Personal::query();

        if ($estado === 'activos') {
            $query->where('activo', 1);
        } elseif ($estado === 'inactivos') {
            $query->where('activo', 0);
        }
        // si es 'todos', no se aplica filtro

        $personal = $query->orderBy('apellidos')->paginate(10);
        $personal->appends(['estado' => $estado]);

        $vistaActiva = 'personal.index';
        $seccion = 'personal';

        return view('personal.index', compact('personal', 'estado', 'vistaActiva', 'seccion'));
    }

    /**
    * Listar personal filtrado por cargo (Obrero, Directivo, Administrativo, Docente)
    */
    public function listByCargo(Request $request, $cargo)
    {
        $cargosPermitidos = ['Obrero', 'Directivo', 'Administrativo', 'Docente'];
        if (!in_array($cargo, $cargosPermitidos)) {
            abort(404, 'Cargo no válido');
        }

        $vistaActiva = "personal.index";
        $seccion = "personal";
        $ordenarPor = $request->get('ordenarPor', 'cedula');
        $ordenDireccion = $request->get('ordenDireccion', 'asc');
    
        $estado = $request->get('estado', 'todos');
        $query = Personal::where('cargo', $cargo);
        if ($estado === 'activos') $query->where('activo', 1);
        elseif ($estado === 'inactivos') $query->where('activo', 0);
    
        $personal = $query->orderBy($ordenarPor, $ordenDireccion)->paginate(7);
    
        $tituloFiltro = "Personal - " . $cargo . "s";
        return view('personal.index', compact('personal', 'vistaActiva', 'seccion', 'ordenarPor', 'ordenDireccion', 'tituloFiltro', 'estado'));
    }

    public function create()
    {
        $estados = Estado::orderBy('nombre')->get();
        return view('personal.create', compact('estados'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'tipo_cedula'       => 'required|in:V,E',
                'numero_cedula'     => 'required|numeric|digits_between:7,8',
                'nombres'           => 'required|string|max:100',
                'apellidos'         => 'required|string|max:100',
                'tipo_personal'     => 'required|in:Obrero,Empleado',
                'cargo_empleado'    => 'nullable|required_if:tipo_personal,Empleado|in:Directivo,Administrativo,Docente', // ← MODIFICADO
                'codigo_trabajador' => 'nullable|string|max:50',
                'fecha_ingreso'     => 'nullable|date',
                'foto'              => 'nullable|image|max:2048',
                'id_estado'         => 'nullable|exists:estados,id_estado',
                'id_municipio'      => 'nullable|exists:municipios,id_municipio',
                'id_parroquia'      => 'nullable|exists:parroquias,id',
            ], [
                'numero_cedula.digits_between' => 'El número de cédula debe tener 7 u 8 dígitos numéricos.',
                'tipo_cedula.in'               => 'El tipo de cédula debe ser V o E.',
                'tipo_personal.in'             => 'El tipo de personal debe ser Obrero o Empleado.',
                'cargo_empleado.required_if'   => 'Debe seleccionar un cargo para el empleado.',
                'cargo_empleado.in'            => 'El cargo debe ser Directivo, Administrativo o Docente.', // ← MODIFICADO
                'foto.image'                   => 'El archivo debe ser una imagen.',
                'foto.max'                     => 'La imagen no debe superar los 2 MB.',
            ]);

            $cedula = $request->tipo_cedula . '-' . $request->numero_cedula;

            if (Personal::where('cedula', $cedula)->exists()) {
                throw ValidationException::withMessages(['cedula' => 'La cédula ya está registrada.']);
            }

            if ($request->tipo_personal == 'Obrero') {
                $cargo = 'Obrero';
            } else {
                $cargo = $request->cargo_empleado;
            }

            $data = [
                'cedula'            => $cedula,
                'nombres'           => $request->nombres,
                'apellidos'         => $request->apellidos,
                'cargo'             => $cargo,
                'codigo_trabajador' => $request->codigo_trabajador,
                'fecha_ingreso'     => $request->fecha_ingreso,
                'id_estado'         => $request->id_estado,
                'id_municipio'      => $request->id_municipio,
                'id_parroquia'      => $request->id_parroquia,
            ];

            if ($request->hasFile('foto')) {
                $path = $request->file('foto')->store('fotos_personal', 'public');
                $data['foto'] = $path;
            }

            Personal::create($data);

            return redirect()->route('personal.index')->with('success', 'Personal registrado correctamente.');

        } catch (ValidationException $error) {
            return redirect()->back()->withErrors($error->errors())->withInput();
        } catch (\Exception $error) {
            return redirect()->back()->with('error', 'Ha ocurrido un error inesperado. Contacte al administrador.')->withInput();
        }
    }

    public function edit($id)
    {
        $personal = Personal::findOrFail($id);
        $partes = explode('-', $personal->cedula);
        $tipoCedula = $partes[0] ?? 'V';
        $numeroCedula = $partes[1] ?? '';
        $personal->tipo_cedula = $tipoCedula;
        $personal->numero_cedula = $numeroCedula;

        $estados = Estado::orderBy('nombre')->get();
        $municipios = $personal->id_estado 
            ? Municipio::where('id_estado', $personal->id_estado)->orderBy('nombre')->get() 
            : collect();
        $parroquias = $personal->id_municipio 
            ? Parroquia::where('id_municipio', $personal->id_municipio)->orderBy('nombre')->get() 
            : collect();

        return view('personal.edit', compact('personal', 'estados', 'municipios', 'parroquias'));
    }

    public function ver($id)
    {
        $personal = Personal::findOrFail($id);
        $personal->load(['estado', 'municipio', 'parroquia']);
        $scripts = asset("js/personal.js");
        $seccion = "personal";
        $vistaActiva = "ver_personal";
        return view("personal.ver", compact("personal", "scripts", "seccion", "vistaActiva"));
    }

    public function update(Request $request, $id)
{
    try {
        $personal = Personal::findOrFail($id);

        $validated = $request->validate([
            'tipo_cedula'       => 'required|in:V,E',
            'numero_cedula'     => 'required|numeric|digits_between:7,8',
            'nombres'           => 'required|string|max:100',
            'apellidos'         => 'required|string|max:100',
            'tipo_personal'     => 'required|in:Obrero,Empleado',
            'cargo_empleado'    => 'nullable|required_if:tipo_personal,Empleado|in:Directivo,Administrativo,Docente',
            'codigo_trabajador' => 'nullable|string|max:50',
            'fecha_ingreso'     => 'nullable|date',
            'foto'              => 'nullable|image|max:2048',
            'id_estado'         => 'nullable|exists:estados,id_estado',
            'id_municipio'      => 'nullable|exists:municipios,id_municipio',
            'id_parroquia'      => 'nullable|exists:parroquias,id',
        ], [
            'numero_cedula.digits_between' => 'El número de cédula debe tener 7 u 8 dígitos numéricos.',
            'tipo_cedula.in'               => 'El tipo de cédula debe ser V o E.',
            'tipo_personal.in'             => 'El tipo de personal debe ser Obrero o Empleado.',
            'cargo_empleado.required_if'   => 'Debe seleccionar un cargo para el empleado.',
            'cargo_empleado.in'            => 'El cargo debe ser Directivo, Administrativo o Docente.',
            'foto.image'                   => 'El archivo debe ser una imagen.',
            'foto.max'                     => 'La imagen no debe superar los 2 MB.',
        ]);

        $cedula = $request->tipo_cedula . '-' . $request->numero_cedula;

        if (Personal::where('cedula', $cedula)->where('id', '!=', $id)->exists()) {
            throw ValidationException::withMessages(['cedula' => 'La cédula ya está registrada por otro trabajador.']);
        }

        // ========== LÓGICA CORREGIDA PARA EL CARGO ==========
        if ($request->tipo_personal == 'Obrero') {
            $cargo = 'Obrero';
        } else {
            // Si el campo cargo_empleado está presente y es válido, usarlo; si no, conservar el cargo actual
            $submittedCargo = $request->cargo_empleado;
            if (in_array($submittedCargo, ['Directivo', 'Administrativo', 'Docente'])) {
                $cargo = $submittedCargo;
            } else {
                $cargo = $personal->cargo; // mantener el cargo original (ej. Directivo)
            }
        }

        $data = [
            'cedula'            => $cedula,
            'nombres'           => $request->nombres,
            'apellidos'         => $request->apellidos,
            'cargo'             => $cargo,
            'codigo_trabajador' => $request->codigo_trabajador,
            'fecha_ingreso'     => $request->fecha_ingreso,
            'id_estado'         => $request->id_estado,
            'id_municipio'      => $request->id_municipio,
            'id_parroquia'      => $request->id_parroquia,
        ];

        if ($request->hasFile('foto')) {
            if ($personal->foto) {
                Storage::disk('public')->delete($personal->foto);
            }
            $path = $request->file('foto')->store('fotos_personal', 'public');
            $data['foto'] = $path;
        }

        $personal->update($data);
        return redirect()->route('personal.index')->with('success', 'Personal actualizado correctamente.');

    } catch (ValidationException $error) {
        return redirect()->back()->withErrors($error->errors())->withInput();
    } catch (\Exception $error) {
        return redirect()->back()->with('error', 'Ha ocurrido un error inesperado. Contacte al administrador.')->withInput();
    }
}

    public function destroy($id)
    {
        try {
            $personal = Personal::findOrFail($id);
            if ($personal->foto) {
                Storage::disk('public')->delete($personal->foto);
            }
            $personal->delete();
            return redirect()->route('personal.index')->with('success', 'Personal eliminado correctamente.');
        } catch (\Exception $error) {
            return redirect()->route('personal.index')->with('error', 'Error al eliminar el personal.');
        }
    }

    public function getMunicipios($idEstado)
    {
        $municipios = Municipio::where('id_estado', $idEstado)->orderBy('nombre')->get();
        return response()->json($municipios);
    }

    public function getParroquias($idMunicipio)
    {
        $parroquias = Parroquia::where('id_municipio', $idMunicipio)->orderBy('nombre')->get();
        return response()->json($parroquias);
    }

    /**
    * Cambiar el estado (activo/inactivo) del personal vía AJAX
    */
    public function cambiarEstado(Request $request, $id)
    {
        try {
            $personal = Personal::findOrFail($id);
            $nuevoEstado = $request->has('activo') ? $request->activo : ($personal->activo == 1 ? 0 : 1);
            $personal->activo = $nuevoEstado;
            $personal->save();

            return response()->json([
                'status' => 'success',
                'mensaje' => $nuevoEstado == 1 ? 'Personal activado exitosamente' : 'Personal desactivado exitosamente',
                'nuevo_estado' => $nuevoEstado
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'mensaje' => 'Error al cambiar estado: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Buscar personal por cédula (formato V-12345678 o solo números)
     */
    public function search(Request $request)
    {
        $cedula = trim($request->get('cedula'));

        if ($cedula) {
            $numero = preg_replace('/[^0-9]/', '', $cedula);
            if (strlen($numero) < 7 || strlen($numero) > 8) {
                return redirect()->route('personal.search')
                    ->with('error', 'La cédula debe tener 7 u 8 dígitos numéricos (ej. V-12345678).');
            }
            $cedulaFormateada = 'V-' . $numero;
            $personal = Personal::where('cedula', $cedulaFormateada)->first();
            if ($personal) {
                return redirect()->route('personal.ver', $personal->id);
            } else {
                return redirect()->route('personal.search')
                    ->with('error', 'No existe ningún personal con la cédula ' . $cedulaFormateada);
            }
        }

        $seccion = 'personal';
        $vistaActiva = 'buscarPersonal';
        return view('personal.buscar', compact('seccion', 'vistaActiva'));
    }

    /**
     * Método show requerido por Route::resource pero redirigido a ver
     */
    public function show($id)
    {
        return redirect()->route('personal.ver', $id);
    }
}