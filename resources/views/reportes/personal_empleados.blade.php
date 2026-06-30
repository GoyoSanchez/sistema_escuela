<x-header />
<x-dashboard>
    <x-slot name="seccion">{{ $seccion }}</x-slot>
    <x-slot name="vistaActiva">{{ $vistaActiva }}</x-slot>
</x-dashboard>

<x-titulos>
    <x-slot name="titulo">Reporte de Empleados</x-slot>
    <x-slot name="modulo">Reportes / Personal / Empleados</x-slot>
</x-titulos>

<div class="contenedor">
    <div class="main">
        <form action="{{ route('reportes.personal_empleados_generar') }}" method="GET" target="_blank">
            <div class="row mb-4">
                <div class="col-md-4">
                    <label>Estado</label>
                    <select name="estado" class="form-control">
                        <option value="todos">Todos</option>
                        <option value="activos">Activos</option>
                        <option value="inactivos">Inactivos</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label>Cargo</label>
                    <select name="cargo" class="form-control">
                        <option value="todos">Todos</option>
                        <option value="Directivo">Directivo</option>
                        <option value="Administrativo">Administrativo</option>
                        <option value="Docente">Docente</option>
                    </select>
                </div>
                {{-- =====================================================
                CAMPO DEPARTAMENTO - COMENTADO PARA FUTURA IMPLEMENTACIÓN
                Si se agrega el campo 'departamento' a la tabla 'personal'
                y a los formularios de registro/edición, descomentar estas líneas.
                ===================================================== --}}
                {{--
                <div class="col-md-4">
                    <label>Departamento</label>
                    <select name="departamento" class="form-control">
                        <option value="todos">Todos</option>
                        @foreach ($departamentos as $d)
                            <option value="{{ $d }}">{{ $d }}</option>
                        @endforeach
                    </select>
                </div>
                --}}
            </div>
            <div class="row mb-4">
                <div class="col-md-6">
                    <label>Rango de edad</label>
                    <select name="edad_rango" id="edad_rango" class="form-control">
                        <option value="todos">Todos</option>
                        <option value="personalizado">Personalizado</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Edad desde</label>
                    <input type="number" name="edad_inicio" id="edad_inicio" class="form-control" disabled>
                </div>
                <div class="col-md-3">
                    <label>Edad hasta</label>
                    <input type="number" name="edad_fin" id="edad_fin" class="form-control" disabled>
                </div>
            </div>
            <div class="d-flex justify-content-center">
                <button type="submit" class="boton">Generar Reporte</button>
            </div>
        </form>
    </div>
</div>

<x-footer>
    <x-slot name="scripts">
        <script src="{{ $scripts }}"></script>
        <script>
            $('#edad_rango').on('change', function() {
                let val = $(this).val();
                if (val === 'personalizado') {
                    $('#edad_inicio, #edad_fin').prop('disabled', false);
                } else {
                    $('#edad_inicio, #edad_fin').prop('disabled', true).val('');
                }
            });
        </script>
    </x-slot>
</x-footer>