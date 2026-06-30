<x-header />
<x-dashboard>
    <x-slot name="seccion">{{ $seccion }}</x-slot>
    <x-slot name="vistaActiva">{{ $vistaActiva }}</x-slot>
</x-dashboard>

<x-titulos>
    <x-slot name="titulo">Estadísticas del Sistema</x-slot>
    <x-slot name="modulo">Estadísticas / Gráficos</x-slot>
</x-titulos>

<div class="contenedor">
    <div class="main">

        {{-- ============================ --}}
        {{-- FILTRO DE FECHAS Y EXPORTACIÓN --}}
        {{-- ============================ --}}
        <div class="mb-4">
            <form action="{{ route('estadisticas.index') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2">
                <div class="d-flex align-items-center gap-1">
                    <label for="fecha_inicio" class="form-label mb-0" style="font-size: 0.9rem;">Desde</label>
                    <input type="date" name="fecha_inicio" id="fecha_inicio" class="form-control form-control-sm" value="{{ $fechaInicio }}" style="width: 150px;">
                </div>
                <div class="d-flex align-items-center gap-1">
                    <label for="fecha_fin" class="form-label mb-0" style="font-size: 0.9rem;">Hasta</label>
                    <input type="date" name="fecha_fin" id="fecha_fin" class="form-control form-control-sm" value="{{ $fechaFin }}" style="width: 150px;">
                </div>
                <button type="submit" class="btn btn-sm btn-primary" style="min-width: 70px;">Filtrar</button>
                <a href="{{ route('estadisticas.index') }}" class="btn btn-sm btn-secondary" style="min-width: 70px;">Limpiar</a>
                <a href="{{ route('estadisticas.export', ['fecha_inicio' => $fechaInicio, 'fecha_fin' => $fechaFin]) }}" class="btn btn-sm btn-success" style="min-width: 70px;">
                    <i class="fas fa-file-excel me-1"></i> Excel
                </a>
            </form>
        </div>

        {{-- ============================ --}}
        {{-- TARJETAS RESUMEN             --}}
        {{-- ============================ --}}
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card text-white bg-primary h-100">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-users me-2"></i>Estudiantes</h5>
                        <p class="card-text display-6">{{ $totalEstudiantes }}</p>
                        <div class="d-flex justify-content-between small">
                            <span>Activos: {{ $estudiantesActivos }}</span>
                            <span>Inactivos: {{ $estudiantesInactivos }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card text-white bg-success h-100">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-id-badge me-2"></i>Personal</h5>
                        <p class="card-text display-6">{{ $totalPersonal }}</p>
                        <div class="d-flex justify-content-between small">
                            <span>Activos: {{ $personalActivo }}</span>
                            <span>Inactivos: {{ $personalInactivo }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card text-white bg-warning h-100">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-id-card me-2"></i>Carnets</h5>
                        <p class="card-text display-6">{{ $totalCarnets }}</p>
                        <div class="d-flex justify-content-between small">
                            <span>Activos: {{ $carnetsActivos }}</span>
                            <span>Inactivos: {{ $carnetsInactivos }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ============================ --}}
        {{-- GRÁFICOS                     --}}
        {{-- ============================ --}}
        <div class="row">

            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">Estudiantes por Grado</div>
                    <div class="card-body">
                        <canvas id="graficoGrados" height="200"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">Personal por Cargo</div>
                    <div class="card-body">
                        <canvas id="graficoCargos" height="200"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">Carnets Emitidos por Mes</div>
                    <div class="card-body">
                        <canvas id="graficoCarnetsMes" height="200"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">Evolución de Estudiantes (últimos 12 meses)</div>
                    <div class="card-body">
                        <canvas id="graficoEvolucion" height="200"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">Estudiantes por Género</div>
                    <div class="card-body">
                        <canvas id="graficoGenero" height="200"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">Personal por Estado</div>
                    <div class="card-body">
                        <canvas id="graficoPersonalEstado" height="200"></canvas>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>

<x-footer>
    <x-slot name="scripts">
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script src="{{ $scripts }}"></script>
        <script>
            const datos = {
                grados: @json($grados),
                cantidadPorGrado: @json($cantidadPorGrado),
                cargos: @json($cargos),
                cantidadPorCargo: @json($cantidadPorCargo),
                meses: @json($meses),
                carnetsPorMesData: @json($carnetsPorMesData),
                mesesEvolucion: @json($mesesEvolucion),
                estudiantesEvolucionData: @json($estudiantesEvolucionData),
                generos: @json($generos),
                cantidadPorGenero: @json($cantidadPorGenero),
                personalEstados: @json($personalEstados),
            };
        </script>
    </x-slot>
</x-footer>