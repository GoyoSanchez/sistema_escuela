<x-header />
<x-dashboard>
    <x-slot name="seccion">{{ $seccion }}</x-slot>
    <x-slot name="vistaActiva">{{ $vistaActiva }}</x-slot>
</x-dashboard>

<x-titulos>
    <x-slot name="titulo">Asignar Estudiantes a Grado</x-slot>
    <x-slot name="modulo">Generales / Asignar Grado Masivo</x-slot>
</x-titulos>

<div class="contenedor">
    <div class="main bg-light shadow-sm">
        <div class="container">

    {{-- Formulario para seleccionar el grado --}}
    <form action="{{ route('generales.asignar_grado') }}" method="GET" class="mb-5">
        <div class="row mb-3">
            <h2>Asignar estudiantes al grado</h2>
            <div class="col-md-6 d-flex flex-column">
                <label for="grado" class="label-control">Grado</label>
                <select name="grado" id="grado" class="select-control" required>
                    <option value="">Seleccione un grado</option>
                    @foreach ($grados as $grado)
                        @if ($grado == 1)
                            {{--1 grado no tiene grado anterior por lo que no se puede asignar masivamente--}}
                            @continue
                        @endif
                        <option value="{{ $grado }}" {{ isset($grado_seleccionado) && $grado == $grado_seleccionado ? 'selected' : '' }}> {{ $grado }}º Grado</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 d-flex flex-column">
                <label for="seccion">Sección</label>
                <select name="seccion" id="seccion" class="select-control" required>
                    <option value="">Seleccione una sección</option>
                    @foreach ($secciones as $seccion)
                        <option value="{{ $seccion }}" {{ isset($seccion_seleccionada) && $seccion == $seccion_seleccionada ? 'selected' : '' }}> {{ $seccion }}</option>
                        @endforeach
                </select>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Mostrar Estudiantes</button>
    </form>

    @if (isset($estudiantes) && $estudiantes->count() > 0)
    
        <form action="" method="POST" id="asignacion_masiva_estudiantes">

            <input type="hidden" id="grado_seleccionado" value="{{$grado_seleccionado}}">
            <input type="hidden" id="seccion_seleccionada" value="{{$seccion_seleccionada}}">

            <p class="fw-semibold mb-3 fs-4">A continuación se muestran los estudiantes que cursaron {{$grado_seleccionado - 1}}º grado el año escolar pasado</p>
            
            <div class="mb-3">
                <button type="button" class="btn btn-secondary me-2" id="seleccionar_todos">Seleccionar Todos</button>
                <button type="button" class="btn btn-secondary" id="deseleccionar_todos">Deseleccionar Todos</button>
            </div>

            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Escoger</th>
                        <th>Sección</th>
                        <th>Cédula</th>
                        <th>Nombre</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($estudiantes as $estudiante)
                        <tr>
                            <td>
                                <input type="checkbox" name="estudiantes[]" value="{{ $estudiante->cedula }}">
                            </td>
                            <td>{{ $estudiante->seccion }}</td>
                            <td>{{ $estudiante->cedula }}</td>
                            <td>{{ $estudiante->nombres }} {{ $estudiante->apellidos }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="d-flex justify-content-center">
                <button type="submit" class="btn btn-primary">Asignar Estudiantes a {{$grado_seleccionado}}º grado "{{$seccion_seleccionada}}"</button>
            </div>

        </form>

    @elseif (isset($estudiantes) && $estudiantes->count() == 0)
        <p>No hay estudiantes disponibles para asignar.</p>
    @endif
        </div>
    </div>
</div>

<x-footer>
    <x-slot name="scripts">
        <script src="{{ $scripts }}"></script>
    </x-slot>
</x-footer>
