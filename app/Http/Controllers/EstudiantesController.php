<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use App\Models\Genero;
use App\Models\GradoEstudiante;
use App\Models\HistorialGradoEstudiante;
use App\Models\Talla;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class EstudiantesController extends Controller
{
    public function index(Request $request)
    {
        $vistaActiva = "listarEstudiantes";
        $seccion = "estudiantes";

        $ordenarPor = $request->get('ordenarPor', 'cedula');
        $ordenDireccion = $request->get('ordenDireccion', 'asc');
        
        $estudiantes = Estudiante::orderBy($ordenarPor, $ordenDireccion)->paginate(7);
        
        return view('estudiantes.listar_estudiantes', compact('vistaActiva', 'seccion', 'estudiantes', 'ordenarPor', 'ordenDireccion'));
    }

    public function create()
    {
        $scripts = asset("js/estudiantes.js");
        $vistaActiva = "crearEstudiante";
        $seccion = "estudiantes";

        $generos = Genero::all();
        $grados = GradoEstudiante::obtenerGrados();
        $secciones = GradoEstudiante::obtenerSecciones();

        return view("estudiantes.crear_estudiante", compact("scripts", "vistaActiva", "seccion", "generos", "grados", "secciones"));
    }

    public function store(Request $request)
    {
        try {
            // Obtener tipo y número de cédula
            $tipo = trim($request->input('tipo_cedula'));
            $numero = preg_replace('/[^0-9]/', '', trim($request->input('numero_cedula')));

            // Validar tipo y número
            if (!in_array($tipo, ['V', 'E'])) {
                throw ValidationException::withMessages(['tipo_cedula' => 'El tipo de cédula debe ser V o E.']);
            }
            if (!preg_match('/^\d{7,8}$/', $numero)) {
                throw ValidationException::withMessages(['numero_cedula' => 'El número de cédula debe tener 7 u 8 dígitos numéricos.']);
            }

            $cedula = $tipo . '-' . $numero;

            // Verificar unicidad
            if (Estudiante::where('cedula', $cedula)->exists()) {
                throw ValidationException::withMessages(['cedula' => 'Esta cédula ya está registrada.']);
            }

            // Asignar nacionalidad automática (V→1, E→2)
            $id_nacionalidad = ($tipo == 'V') ? 1 : 2;

            // Validar otros campos
            $request->validate([
                'nombres'          => 'required|string|max:100',
                'apellidos'        => 'required|string|max:100',
                'id_genero'        => 'required|exists:generos,id_genero',
                'fecha_nacimiento' => 'required|date',
                'lugar_nacimiento' => 'required|string',
                'grado'            => 'required|string',
                'seccion'          => 'required|string',
                'escolaridad'      => 'required|in:Regular,Repitiente',
                'camisa'           => 'nullable|string',
                'pantalon'         => 'nullable|string',
                'zapatos'          => 'nullable|string',
            ]);

            // Datos del estudiante
            $dataEstudiante = [
                'cedula'            => $cedula,
                'nombres'           => $request->nombres,
                'apellidos'         => $request->apellidos,
                'id_genero'         => $request->id_genero,
                'fecha_nacimiento'  => $request->fecha_nacimiento,
                'lugar_nacimiento'  => $request->lugar_nacimiento,
                'id_nacionalidad'   => $id_nacionalidad,
                'activo'            => 1,
            ];

            $dataGrado = [
                'cedula'     => $cedula,
                'grado'      => $request->grado,
                'seccion'    => $request->seccion,
                'escolaridad'=> $request->escolaridad,
            ];

            $dataTallas = [
                'cedula'   => $cedula,
                'camisa'   => $request->camisa,
                'pantalon' => $request->pantalon,
                'zapatos'  => $request->zapatos,
            ];

            DB::beginTransaction();
            Estudiante::create($dataEstudiante);
            GradoEstudiante::create($dataGrado);
            Talla::create($dataTallas);
            DB::commit();

            return response()->json([
                'status'  => 'success',
                'mensaje' => 'Estudiante registrado con éxito.',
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

    public function search(Request $request)
    {
        $cedula = $request->get("cedula");

        if ($cedula) {
            $estudiante = Estudiante::where("cedula", $cedula)->first();
            if ($estudiante) {
                return redirect()->route("estudiantes.edit", ["cedula" => $cedula]);
            } else {
                return redirect()->route("estudiantes.search")->with("error", "No existe ningún estudiante con la cédula {$cedula}");
            }
        }

        $seccion = "estudiantes";
        $vistaActiva = "buscarEstudiante";
        return view("estudiantes.buscar_estudiante", compact("seccion", "vistaActiva"));
    }

    public function edit($cedula)
    {
        $estudiante = Estudiante::where("cedula", $cedula)->first();
        if (!$estudiante) {
            return redirect()->route("estudiantes.search")->with("error", "No existe ningún estudiante con la cédula {$cedula}");
        }

        $scripts = asset("js/estudiantes.js");
        $seccion = "estudiantes";
        $vistaActiva = "buscarEstudiante";

        $representante = DB::table('relacion_alumno_representante')
            ->join('representantes', 'relacion_alumno_representante.cedula_representante', '=', 'representantes.cedula')
            ->join('parentescos', 'relacion_alumno_representante.id_parentesco', '=', 'parentescos.id_parentesco')
            ->where('relacion_alumno_representante.cedula_estudiante', $cedula)
            ->select('representantes.nombres', 'representantes.apellidos', 'representantes.cedula',
                     'representantes.id_nacionalidad', 'representantes.id_genero', 'parentescos.parentesco')
            ->first();

        $gradoEstudiante = GradoEstudiante::where("cedula", $cedula)->first();
        $historicoEstudiante = HistorialGradoEstudiante::where("cedula", $cedula)->get();
        $estudianteTallas = Talla::where("cedula", $cedula)->first();
        $generos = Genero::all();
        $grados = GradoEstudiante::obtenerGrados();
        $secciones = GradoEstudiante::obtenerSecciones();

        return view("estudiantes.editar_estudiante", compact(
            "seccion", "vistaActiva", "scripts", "estudiante", "representante",
            "gradoEstudiante", "historicoEstudiante", "estudianteTallas",
            "generos", "grados", "secciones"
        ));
    }

    public function actualizarInformacionPersonal(Request $request)
    {
        try {
            $id_estudiante = $request->post("id_estudiante");

            $tipo = trim($request->input('tipo_cedula'));
            $numero = preg_replace('/[^0-9]/', '', trim($request->input('numero_cedula')));

            if (!in_array($tipo, ['V', 'E'])) {
                throw ValidationException::withMessages(['tipo_cedula' => 'El tipo de cédula debe ser V o E.']);
            }
            if (!preg_match('/^\d{7,8}$/', $numero)) {
                throw ValidationException::withMessages(['numero_cedula' => 'El número de cédula debe tener 7 u 8 dígitos numéricos.']);
            }

            $cedula = $tipo . '-' . $numero;

            // Verificar unicidad excluyendo el propio registro
            if (Estudiante::where('cedula', $cedula)->where('id_estudiante', '!=', $id_estudiante)->exists()) {
                throw ValidationException::withMessages(['cedula' => 'La cédula ya está registrada por otro estudiante.']);
            }

            $id_nacionalidad = ($tipo == 'V') ? 1 : 2;

            $request->validate([
                'id_estudiante'    => 'required|exists:estudiantes,id_estudiante',
                'nombres'          => 'required|string|max:100',
                'apellidos'        => 'required|string|max:100',
                'id_genero'        => 'required|exists:generos,id_genero',
                'fecha_nacimiento' => 'required|date',
                'lugar_nacimiento' => 'required|string',
            ]);

            $estudiante = Estudiante::where('id_estudiante', $id_estudiante)->first();
            $estudiante->cedula = $cedula;
            $estudiante->nombres = $request->nombres;
            $estudiante->apellidos = $request->apellidos;
            $estudiante->id_genero = $request->id_genero;
            $estudiante->fecha_nacimiento = $request->fecha_nacimiento;
            $estudiante->lugar_nacimiento = $request->lugar_nacimiento;
            $estudiante->id_nacionalidad = $id_nacionalidad;

            if ($request->hasFile('foto')) {
                if ($estudiante->foto) {
                    Storage::disk('public')->delete($estudiante->foto);
                }
                $path = $request->file('foto')->store('fotos_estudiantes', 'public');
                $estudiante->foto = $path;
            }

            $estudiante->save();

            return response()->json([
                'status' => 'success',
                'mensaje' => 'Información Actualizada con Éxito'
            ]);

        } catch (ValidationException $error) {
            return response()->json([
                'status' => 'error',
                'errors' => $error->errors(),
                'mensaje' => 'Errores de validación'
            ], 422);
        } catch (\Exception $error) {
            return response()->json([
                'status' => 'error',
                'mensaje' => 'Ha ocurrido un error inesperado. Contacte al administrador.'
            ], 500);
        }
    }

    // Los siguientes métodos (actualizarDataEstudio, asignarGrado, actualizarInformacionAdicional, desincorporar)
    // se mantienen SIN CAMBIOS porque ya usan la cédula como string y no necesitan modificación.
    // Sin embargo, asegúrate de que en estos métodos la variable `$cedula` se obtenga correctamente
    // (ya lo hacen, porque reciben el valor del formulario que ahora es completo con tipo).
    // No se incluyen aquí por brevedad, pero debes conservarlos tal como están en tu controlador original.
    // Copia y pega los métodos que faltan desde tu archivo actual (actualizarDataEstudio, asignarGrado, actualizarInformacionAdicional, desincorporar).
    /**
     * Desincorporar (desactivar) un estudiante
     * Cambia el estado 'activo' a 0 y elimina la relación con grado_estudiante
     */
    public function desincorporar(Request $request)
    {
        try {
            // Obtener datos enviados desde el AJAX
            $cedula = $request->input('cedula');
            $id_estudiante = $request->input('id_estudiante');

            // Buscar estudiante por cédula o ID
            if ($cedula) {
                $estudiante = Estudiante::where('cedula', $cedula)->first();
            } elseif ($id_estudiante) {
                $estudiante = Estudiante::find($id_estudiante);
            } else {
                return response()->json([
                    'status' => 'error',
                    'mensaje' => 'No se pudo identificar al estudiante.'
                ], 422);
            }

            if (!$estudiante) {
                return response()->json([
                    'status' => 'error',
                    'mensaje' => 'Estudiante no encontrado.'
                ], 404);
            }

            // Verificar si ya está inactivo
            if ($estudiante->activo == 0) {
                return response()->json([
                    'status' => 'error',
                    'mensaje' => 'El estudiante ya se encuentra inactivo.'
                ], 422);
            }

            // Iniciar transacción
            DB::beginTransaction();

            // Cambiar estado a inactivo
            $estudiante->activo = 0;
            $estudiante->save();

            // Eliminar la relación con grado_estudiante (si existe)
            GradoEstudiante::where('cedula', $estudiante->cedula)->delete();

            DB::commit();

            return response()->json([
                'status' => 'success',
                'mensaje' => 'Estudiante desincorporado exitosamente.'
            ]);

        } catch (\Exception $error) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'mensaje' => 'Error al desincorporar: ' . $error->getMessage()
            ], 500);
        }
    }
    /**
     * Asignar grado a un estudiante (también reactiva si estaba inactivo)
     */
    public function asignarGrado(Request $request)
    {
        try {
            $cedula = $request->input('cedula');
            $grado = $request->input('grado');
            $seccion = $request->input('seccion');
            $escolaridad = $request->input('escolaridad');

            // Validar campos
            if (!$cedula || !$grado || !$seccion || !$escolaridad) {
                return response()->json([
                    'status' => 'error',
                    'mensaje' => 'Todos los campos son obligatorios.'
                ], 422);
            }

            // Buscar estudiante
            $estudiante = Estudiante::where('cedula', $cedula)->first();
            if (!$estudiante) {
                return response()->json([
                    'status' => 'error',
                    'mensaje' => 'Estudiante no encontrado.'
                ], 404);
            }

            // Verificar si ya tiene grado activo
            $gradoExistente = GradoEstudiante::where('cedula', $cedula)->first();
            if ($gradoExistente && $estudiante->activo == 1) {
                return response()->json([
                    'status' => 'error',
                    'mensaje' => 'El estudiante ya tiene un grado asignado. Use la opción de edición.'
                ], 422);
            }

            DB::beginTransaction();

            // Si existe grado previo (estudiante inactivo), actualizarlo; si no, crearlo
            if ($gradoExistente) {
                $gradoExistente->grado = $grado;
                $gradoExistente->seccion = $seccion;
                $gradoExistente->escolaridad = $escolaridad;
                $gradoExistente->save();
            } else {
                GradoEstudiante::create([
                    'cedula' => $cedula,
                    'grado' => $grado,
                    'seccion' => $seccion,
                    'escolaridad' => $escolaridad,
                ]);
            }

            // Reactivar estudiante
            $estudiante->activo = 1;
            $estudiante->save();

            DB::commit();

            return response()->json([
                'status' => 'success',
                'mensaje' => 'Estudiante activado y grado asignado correctamente.'
            ]);

        } catch (\Exception $error) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'mensaje' => 'Error al asignar grado: ' . $error->getMessage()
            ], 500);
        }
    }
}
