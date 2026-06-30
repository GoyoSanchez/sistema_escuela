<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use App\Models\Personal;
use App\Models\Carnet;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class CarnetController extends Controller
{
    /**
     * Listado de carnets con filtros.
     */
    public function index(Request $request)
    {
        $tipo = $request->get('tipo', 'todos');
        $estado = $request->get('estado', 'todos');

        $query = Carnet::query();

        if ($tipo !== 'todos') {
            $query->where('tipo', $tipo);
        }
        if ($estado !== 'todos') {
            $query->where('activo', $estado == 'activo' ? 1 : 0);
        }

        $carnets = $query->orderBy('id', 'desc')->paginate(15);

        $carnets->each(function ($carnet) {
            if ($carnet->tipo == 'personal') {
                $personal = Personal::where('cedula', $carnet->cedula)->first();
                $carnet->cargo = $personal ? $personal->cargo : 'N/A';
            } else {
                $carnet->cargo = 'Estudiante';
            }
        });

        return view('carnets.index', compact('carnets', 'tipo', 'estado'));
    }

    /**
     * Formulario de búsqueda por cédula.
     */
    public function create()
    {
        return view('carnets.create');
    }

    /**
     * Busca una persona por cédula y muestra los datos con opción de tomar foto.
     */
    public function buscarPorCedula(Request $request)
    {
        $cedulaInput = trim($request->cedula);

        // Limpiar y validar cédula
        $cedulaLimpia = preg_replace('/[^VE0-9-]/', '', strtoupper($cedulaInput));
        $numero = preg_replace('/[^0-9]/', '', $cedulaLimpia);

        if (strlen($numero) < 7 || strlen($numero) > 8) {
            return redirect()->route('carnets.create')
                ->with('error', 'La cédula debe tener 7 u 8 dígitos numéricos (ej. V-12345678).');
        }

        if (!str_contains($cedulaLimpia, '-')) {
            $cedulaFormateada = 'V-' . $numero;
        } else {
            $prefijo = substr($cedulaLimpia, 0, 1);
            if (!in_array($prefijo, ['V', 'E'])) {
                $prefijo = 'V';
            }
            $cedulaFormateada = $prefijo . '-' . $numero;
        }

        // Buscar en estudiantes y personal
        $estudiante = Estudiante::where('cedula', $cedulaFormateada)->first();
        $personal = Personal::where('cedula', $cedulaFormateada)->first();

        if (!$estudiante && !$personal) {
            return redirect()->route('carnets.create')
                ->with('error', 'No se encontró ninguna persona con la cédula ' . $cedulaFormateada);
        }

        // Obtener datos adicionales
        $grado = null;
        $seccion = null;
        $anioEscolar = null;
        $codigoTrabajador = null;
        $cargo = null;
        $fechaIngreso = null;

        if ($estudiante) {
            $gradoData = DB::table('grado_estudiante')->where('cedula', $estudiante->cedula)->first();
            $grado = $gradoData ? $gradoData->grado : null;
            $seccion = $gradoData ? $gradoData->seccion : null;
            $anioEscolar = date('Y') . '-' . (date('Y') + 1);
        }

        if ($personal) {
            $codigoTrabajador = $personal->codigo_trabajador;
            $cargo = $personal->cargo;
            $fechaIngreso = $personal->fecha_ingreso;
        }

        // Determinar el tipo y el ID para el formulario de generación
        $tipo = $estudiante ? 'estudiante' : 'personal';
        $id = $estudiante ? $estudiante->id_estudiante : $personal->id;

        return view('carnets.buscar_resultado', compact(
            'estudiante', 'personal',
            'grado', 'seccion', 'anioEscolar',
            'codigoTrabajador', 'cargo', 'fechaIngreso',
            'cedulaFormateada', 'tipo', 'id'
        ));
    }

    /**
     * Genera el carnet con la foto capturada (desde la vista de resultado).
     */
    public function generarConFoto(Request $request)
    {
        $tipo = $request->input('tipo');
        $id = $request->input('id');
        $fotoBase64 = $request->input('foto_base64');

        if ($tipo == 'estudiante') {
            $persona = Estudiante::findOrFail($id);
            $rutaBase = 'fotos_estudiantes';
        } else {
            $persona = Personal::findOrFail($id);
            $rutaBase = 'fotos_personal';
        }

        // Guardar la foto si se capturó
        if ($fotoBase64) {
            try {
                $imageData = base64_decode(preg_replace('#^data:image/[^;]+;base64,#', '', $fotoBase64));
                if ($imageData !== false) {
                    $nombreArchivo = 'foto_' . time() . '.jpg';
                    $ruta = $rutaBase . '/' . $nombreArchivo;
                    Storage::disk('public')->put($ruta, $imageData);
                    $persona->foto = $ruta;
                    $persona->save();
                }
            } catch (\Exception $e) {
                // Si falla, se mantiene la foto anterior
            }
        }

        // Verificar si ya tiene carnet activo
        if (Carnet::where('cedula', $persona->cedula)->where('activo', true)->exists()) {
            return redirect()->route('carnets.index')
                ->with('error', 'Esta persona ya tiene un carnet activo.');
        }

        // Si es personal, validar que esté activo
        if ($tipo == 'personal' && $persona->activo != 1) {
            return redirect()->route('carnets.index')
                ->with('error', 'No se puede generar carnet para personal inactivo.');
        }

        // Generar número de carnet
        $prefijo = $tipo == 'estudiante' ? 'EST' : 'PER';
        $numero = $prefijo . '-' . date('Y') . '-' . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);
        while (Carnet::where('numero_carnet', $numero)->exists()) {
            $numero = $prefijo . '-' . date('Y') . '-' . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);
        }

        // Crear carnet
        $carnet = Carnet::create([
            'tipo'          => $tipo,
            'cedula'        => $persona->cedula,
            'numero_carnet' => $numero,
            'foto'          => $persona->foto,
            'fecha_emision' => now(),
            'emitido_por'   => auth()->id(),
            'activo'        => true,
        ]);

        return redirect()->route('carnets.descargar', $carnet->id);
    }

    /**
     * Genera carnet para estudiante (desde el listado, sin foto nueva).
     */
    public function generarEstudiante($id)
    {
        $estudiante = Estudiante::findOrFail($id);

        if (Carnet::where('cedula', $estudiante->cedula)->where('activo', true)->exists()) {
            return redirect()->route('carnets.index')
                ->with('error', 'Este estudiante ya tiene un carnet activo.');
        }

        $gradoData = DB::table('grado_estudiante')->where('cedula', $estudiante->cedula)->first();
        $grado = $gradoData ? $gradoData->grado : null;
        $seccion = $gradoData ? $gradoData->seccion : null;
        $anioEscolar = date('Y') . '-' . (date('Y') + 1);

        $numero = 'EST-' . date('Y') . '-' . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);
        while (Carnet::where('numero_carnet', $numero)->exists()) {
            $numero = 'EST-' . date('Y') . '-' . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);
        }

        $carnet = Carnet::create([
            'tipo'          => 'estudiante',
            'cedula'        => $estudiante->cedula,
            'numero_carnet' => $numero,
            'foto'          => $estudiante->foto,
            'fecha_emision' => now(),
            'emitido_por'   => auth()->id(),
            'activo'        => true,
        ]);

        return redirect()->route('carnets.descargar', $carnet->id);
    }

    /**
     * Genera carnet para personal (desde el listado, sin foto nueva).
     */
    public function generarPersonal($id)
    {
        $personal = Personal::findOrFail($id);

        if (Carnet::where('cedula', $personal->cedula)->where('activo', true)->exists()) {
            return redirect()->route('carnets.index')
                ->with('error', 'Este trabajador ya tiene un carnet activo.');
        }

        if ($personal->activo != 1) {
            return redirect()->route('carnets.index')
                ->with('error', 'No se puede generar carnet para personal inactivo.');
        }

        $numero = 'PER-' . date('Y') . '-' . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);
        while (Carnet::where('numero_carnet', $numero)->exists()) {
            $numero = 'PER-' . date('Y') . '-' . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);
        }

        $carnet = Carnet::create([
            'tipo'          => 'personal',
            'cedula'        => $personal->cedula,
            'numero_carnet' => $numero,
            'foto'          => $personal->foto,
            'fecha_emision' => now(),
            'emitido_por'   => auth()->id(),
            'activo'        => true,
        ]);

        return redirect()->route('carnets.descargar', $carnet->id);
    }

    /**
     * Descarga el carnet en PDF (formato vertical estándar 8.5×5.4 cm).
     */
    public function descargar($id)
    {
        $carnet = Carnet::findOrFail($id);

        if ($carnet->tipo == 'estudiante') {
            $persona = Estudiante::where('cedula', $carnet->cedula)->first();
        } else {
            $persona = Personal::where('cedula', $carnet->cedula)->first();
        }

        if (!$persona) {
            return redirect()->route('carnets.index')
                ->with('error', 'La persona asociada a este carnet ya no existe.');
        }

        if ($carnet->tipo == 'estudiante') {
            $gradoData = DB::table('grado_estudiante')->where('cedula', $persona->cedula)->first();
            $grado = $gradoData ? $gradoData->grado : null;
            $seccion = $gradoData ? $gradoData->seccion : null;
            $anioEscolar = date('Y') . '-' . (date('Y') + 1);
            $codigoTrabajador = null;
            $cargo = null;
            $fechaIngreso = null;
        } else {
            $grado = null;
            $seccion = null;
            $anioEscolar = null;
            $codigoTrabajador = $persona->codigo_trabajador;
            $cargo = $persona->cargo;
            $fechaIngreso = $persona->fecha_ingreso;
        }

        $qrCodePng = QrCode::format('png')->size(25)->generate($persona->cedula);
        $qrCode = 'data:image/png;base64,' . base64_encode($qrCodePng);

        $data = [
            'carnet'          => $carnet,
            'persona'         => $persona,
            'grado'           => $grado,
            'seccion'         => $seccion,
            'anioEscolar'     => $anioEscolar,
            'codigoTrabajador'=> $codigoTrabajador,
            'cargo'           => $cargo,
            'fechaIngreso'    => $fechaIngreso,
            'qrCode'          => $qrCode,
            'orientacion'     => 'vertical',
        ];

        $anchoMm = 54;
        $altoMm = 85;
        $anchoPt = $anchoMm * 2.83465;
        $altoPt = $altoMm * 2.83465;

        $pdf = Pdf::loadView('pdf.carnet', $data);
        $pdf->setPaper([0, 0, $anchoPt, $altoPt], 'portrait');

        return $pdf->download('carnet_' . $carnet->numero_carnet . '.pdf');
    }

    /**
     * Vista previa HTML del carnet.
     */
    public function ver($id)
    {
        $carnet = Carnet::findOrFail($id);

        if ($carnet->tipo == 'estudiante') {
            $persona = Estudiante::where('cedula', $carnet->cedula)->first();
        } else {
            $persona = Personal::where('cedula', $carnet->cedula)->first();
        }

        if (!$persona) {
            return redirect()->route('carnets.index')
                ->with('error', 'La persona asociada ya no existe.');
        }

        if ($carnet->tipo == 'estudiante') {
            $gradoData = DB::table('grado_estudiante')->where('cedula', $persona->cedula)->first();
            $grado = $gradoData ? $gradoData->grado : null;
            $seccion = $gradoData ? $gradoData->seccion : null;
            $anioEscolar = date('Y') . '-' . (date('Y') + 1);
            $codigoTrabajador = null;
            $cargo = null;
            $fechaIngreso = null;
        } else {
            $grado = null;
            $seccion = null;
            $anioEscolar = null;
            $codigoTrabajador = $persona->codigo_trabajador;
            $cargo = $persona->cargo;
            $fechaIngreso = $persona->fecha_ingreso;
        }

        $qrCode = QrCode::size(25)->generate($persona->cedula);

        return view('carnets.ver', compact(
            'carnet', 'persona', 'grado', 'seccion', 'anioEscolar',
            'codigoTrabajador', 'cargo', 'fechaIngreso', 'qrCode'
        ));
    }
}