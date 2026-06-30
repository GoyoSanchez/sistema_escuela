<x-header />
<x-dashboard>
    <x-slot name="seccion">{{ $seccion }}</x-slot>
    <x-slot name="vistaActiva">{{ $vistaActiva }}</x-slot>
</x-dashboard>
<x-titulos>
    <x-slot name="titulo">Reporte de Estudiantes Inactivos</x-slot>
    <x-slot name="modulo">Reportes / Estudiantes Inactivos</x-slot>
</x-titulos>
<div class="contenedor">
    <div class="main">
        <form action="{{ route('reportes.estudiantes_inactivos_generar') }}" method="GET" target="_blank">
            <div class="row mb-4">
                <div class="col-md-6">
                    <label>Grado</label>
                    <select name="grado" class="form-control">
                        <option value="todos">Todos</option>
                        @foreach ($grados as $grado)
                            <option value="{{ $grado }}">{{ $grado }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label>Sección</label>
                    <select name="seccion" class="form-control">
                        <option value="todos">Todos</option>
                        @foreach ($secciones as $seccion)
                            <option value="{{ $seccion }}">{{ $seccion }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="row mb-4">
                <div class="col-md-6">
                    <label>Género</label>
                    <select name="genero" class="form-control">
                        <option value="todos">Todos</option>
                        @foreach ($generos as $genero)
                            <option value="{{ $genero->id_genero }}">{{ $genero->genero }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label>Edad</label>
                    <select name="edad" id="edad" class="form-control">
                        <option value="todos">Todos</option>
                        <option value="rango">Rango personalizado</option>
                    </select>
                    <div class="row mt-2">
                        <div class="col-6"><input type="number" name="edad_inicio" placeholder="Desde" class="form-control" disabled></div>
                        <div class="col-6"><input type="number" name="edad_fin" placeholder="Hasta" class="form-control" disabled></div>
                    </div>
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
            $('#edad').on('change', function() {
                let val = $(this).val();
                if (val === 'rango') {
                    $('input[name="edad_inicio"], input[name="edad_fin"]').prop('disabled', false);
                } else {
                    $('input[name="edad_inicio"], input[name="edad_fin"]').prop('disabled', true).val('');
                }
            });
        </script>
    </x-slot>
</x-footer>