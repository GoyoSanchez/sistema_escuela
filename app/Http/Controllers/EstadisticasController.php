<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Estudiante;
use App\Models\Personal;
use App\Models\Carnet;
use App\Models\Genero;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StatisticsExport;

class EstadisticasController extends Controller
{
    /**
     * Muestra el dashboard de estadísticas
     */
    public function index(Request $request)
    {
        $data = $this->getStatisticsData($request);
        $scripts = asset('js/estadisticas.js');
        $vistaActiva = 'estadisticas.index';
        $seccion = 'estadisticas';

        return view('estadisticas.index', array_merge($data, compact('scripts', 'vistaActiva', 'seccion')));
    }

    /**
     * Exporta las estadísticas a Excel.
     */
    public function export(Request $request)
    {
        $data = $this->getStatisticsData($request);
        $fecha = Carbon::now()->format('d-m-Y');
        return Excel::download(new StatisticsExport($data), "estadisticas_{$fecha}.xlsx");
    }

    /**
     * Obtiene todos los datos estadísticos (reutilizable para vista y exportación).
     */
    private function getStatisticsData(Request $request)
    {
        // Configurar locale de Carbon a español
        Carbon::setLocale('es');

        // Filtros de fecha
        $fechaInicio = $request->get('fecha_inicio', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $fechaFin = $request->get('fecha_fin', Carbon::now()->endOfMonth()->format('Y-m-d'));

        // ==========================================================
        // 1. TARJETAS RESUMEN
        // ==========================================================
        $totalEstudiantes = Estudiante::count();
        $estudiantesActivos = Estudiante::where('activo', 1)->count();
        $estudiantesInactivos = Estudiante::where('activo', 0)->count();

        $totalPersonal = Personal::count();
        $personalActivo = Personal::where('activo', 1)->count();
        $personalInactivo = Personal::where('activo', 0)->count();

        $totalCarnets = Carnet::count();
        $carnetsActivos = Carnet::where('activo', 1)->count();
        $carnetsInactivos = Carnet::where('activo', 0)->count();

        // ==========================================================
        // 2. ESTUDIANTES POR GRADO
        // ==========================================================
        $estudiantesPorGrado = DB::table('grado_estudiante')
            ->select('grado', DB::raw('count(*) as total'))
            ->groupBy('grado')
            ->orderBy('grado')
            ->get();

        $grados = $estudiantesPorGrado->pluck('grado')->toArray();
        $cantidadPorGrado = $estudiantesPorGrado->pluck('total')->toArray();

        // ==========================================================
        // 3. PERSONAL POR CARGO
        // ==========================================================
        $personalPorCargo = Personal::select('cargo', DB::raw('count(*) as total'))
            ->groupBy('cargo')
            ->orderBy('cargo')
            ->get();

        $cargos = $personalPorCargo->pluck('cargo')->toArray();
        $cantidadPorCargo = $personalPorCargo->pluck('total')->toArray();

        // ==========================================================
        // 4. CARNETS POR MES (con rango de fechas) – para gráficos y export
        // ==========================================================
        $carnetsPorMes = Carnet::select(
                DB::raw('YEAR(fecha_emision) as año'),
                DB::raw('MONTH(fecha_emision) as mes'),
                DB::raw('count(*) as total')
            )
            ->whereBetween('fecha_emision', [$fechaInicio, $fechaFin])
            ->groupBy('año', 'mes')
            ->orderBy('año')
            ->orderBy('mes')
            ->get();

        // Para la vista (gráficos) – arrays simples
        $meses = $carnetsPorMes->map(function ($item) {
            return Carbon::create($item->año, $item->mes, 1)->translatedFormat('M Y');
        })->toArray();
        $carnetsPorMesData = $carnetsPorMes->pluck('total')->toArray();

        // Para la exportación (objetos raw)
        $carnetsPorMesRaw = $carnetsPorMes;

        // ==========================================================
        // 5. EVOLUCIÓN DE ESTUDIANTES (últimos 12 meses)
        // ==========================================================
        $doceMesesAtras = Carbon::now()->subMonths(12)->startOfMonth();
        $evolucionEstudiantes = Estudiante::select(
                DB::raw('YEAR(fecha_registro) as año'),
                DB::raw('MONTH(fecha_registro) as mes'),
                DB::raw('count(*) as total')
            )
            ->where('fecha_registro', '>=', $doceMesesAtras)
            ->groupBy('año', 'mes')
            ->orderBy('año')
            ->orderBy('mes')
            ->get();

        // Para la vista (gráficos)
        $mesesEvolucion = $evolucionEstudiantes->map(function ($item) {
            return Carbon::create($item->año, $item->mes, 1)->translatedFormat('M Y');
        })->toArray();
        $estudiantesEvolucionData = $evolucionEstudiantes->pluck('total')->toArray();

        // Para la exportación
        $evolucionEstudiantesRaw = $evolucionEstudiantes;

        // ==========================================================
        // 6. ESTUDIANTES POR GÉNERO
        // ==========================================================
        $estudiantesPorGenero = Estudiante::select('id_genero', DB::raw('count(*) as total'))
            ->groupBy('id_genero')
            ->get();

        $generos = $estudiantesPorGenero->map(function ($item) {
            return Genero::nombreGenero($item->id_genero) ?? 'No definido';
        })->toArray();

        $cantidadPorGenero = $estudiantesPorGenero->pluck('total')->toArray();

        // ==========================================================
        // 7. PERSONAL POR ESTADO
        // ==========================================================
        $personalEstados = [
            'Activo' => $personalActivo,
            'Inactivo' => $personalInactivo,
        ];

        return compact(
            'totalEstudiantes', 'estudiantesActivos', 'estudiantesInactivos',
            'totalPersonal', 'personalActivo', 'personalInactivo',
            'totalCarnets', 'carnetsActivos', 'carnetsInactivos',
            'grados', 'cantidadPorGrado',
            'cargos', 'cantidadPorCargo',
            'meses', 'carnetsPorMesData', 'carnetsPorMesRaw',
            'mesesEvolucion', 'estudiantesEvolucionData', 'evolucionEstudiantesRaw',
            'generos', 'cantidadPorGenero',
            'personalEstados',
            'fechaInicio', 'fechaFin'
        );
    }
}