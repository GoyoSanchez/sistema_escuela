<x-header />
<x-dashboard>
    <x-slot name="seccion">{{ $seccion }}</x-slot>
    <x-slot name="vistaActiva">{{ $vistaActiva }}</x-slot>
</x-dashboard>

<x-titulos>
    <x-slot name="titulo">Listado de Estudiantes</x-slot>
    <x-slot name="modulo">Estudiantes / Listar Estudiantes</x-slot>
</x-titulos>

<div class="contenedor">
    <div class="main">

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>
                        <a href="{{ route('estudiantes.index', [
                                'ordenarPor' => 'cedula',
                                'ordenDireccion' => $ordenarPor == 'cedula' && $ordenDireccion == 'asc' ? 'desc' : 'asc',
                            ]) }}">Cédula</a>
                    </th>

                    <th>
                        <a href="{{ route('estudiantes.index', [
                                'ordenarPor' => 'nombres',
                                'ordenDireccion' => $ordenarPor == 'nombres' && $ordenDireccion == 'asc' ? 'desc' : 'asc',
                            ]) }}">Nombre Completo</a>
                    </th>

                    <th><a href="{{ route('estudiantes.index', [
                        'ordenarPor' => 'activo',
                        'ordenDireccion' => $ordenarPor == 'activo' && $ordenDireccion == 'asc' ? 'desc' : 'asc',
                    ]) }}">Estado</a></th>

                    <th><a href="{{ route('estudiantes.index', [
                        'ordenarPor' => 'fecha_registro',
                        'ordenDireccion' => $ordenarPor == 'fecha_registro' && $ordenDireccion == 'asc' ? 'desc' : 'asc',
                    ]) }}">Fecha Creado</a></th>

                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($estudiantes as $estudiante)
                    <tr>
                        <td>{{ $estudiante->cedula }}</td>
                        <td>{{ $estudiante->nombres }} {{ $estudiante->apellidos }}</td>
                        <td>{{ $estudiante->estadoactivo }}</td>
                        <td>{{ date('Y-m-d', strtotime($estudiante->fecha_registro)) }}</td>
                        <td>
                            <a href="{{route('estudiantes.edit', ['cedula' => $estudiante->cedula])}}" title="Ver Estudiante">
                                <img src="{{asset('iconos/ver.svg')}}" alt="ver estudiante">
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>

        <div class="d-flex justify-content-center">
            {{ $estudiantes->appends(['ordenarPor' => $ordenarPor, 'ordenDireccion' => $ordenDireccion])->links() }}
        </div>

    </div>
</div>



<x-footer />
