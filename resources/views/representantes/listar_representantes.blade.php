<x-header />
<x-dashboard>
    <x-slot name="seccion">{{ $seccion }}</x-slot>
    <x-slot name="vistaActiva">{{ $vistaActiva }}</x-slot>
</x-dashboard>

<x-titulos>
    <x-slot name="titulo">Listado de Representantes</x-slot>
    <x-slot name="modulo">Representantes / Listar Representantes</x-slot>
</x-titulos>

<div class="contenedor">
    <div class="main">

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>
                        <a href="{{ route('representantes.index', [
                                'ordenarPor' => 'cedula',
                                'ordenDireccion' => $ordenarPor == 'cedula' && $ordenDireccion == 'asc' ? 'desc' : 'asc',
                            ]) }}">Cédula</a>
                    </th>

                    <th>
                        <a href="{{ route('representantes.index', [
                                'ordenarPor' => 'nombres',
                                'ordenDireccion' => $ordenarPor == 'nombres' && $ordenDireccion == 'asc' ? 'desc' : 'asc',
                            ]) }}">Nombre Completo</a>
                    </th>

                    <th><a href="{{ route('representantes.index', [
                        'ordenarPor' => 'fecha_registro',
                        'ordenDireccion' => $ordenarPor == 'fecha_registro' && $ordenDireccion == 'asc' ? 'desc' : 'asc',
                    ]) }}">Fecha Creado</a></th>

                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($representantes as $representante)
                    <tr>
                        <td>{{ $representante->cedula }}</td>
                        <td>{{ $representante->nombres }} {{ $representante->apellidos }}</td>
                        <td>{{ date('Y-m-d', strtotime($representante->fecha_registro)) }}</td>
                        <td>
                           <a href="{{ route('representantes.edit', $representante->id_representante) }}" title="Ver Representante">
                                <img src="{{ asset('iconos/ver.svg') }}" alt="ver representante">
                                </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>

        <div class="d-flex justify-content-center">
            {{ $representantes->appends(['ordenarPor' => $ordenarPor, 'ordenDireccion' => $ordenDireccion])->links() }}
        </div>

    </div>
</div>



<x-footer />
