<x-header />
<x-dashboard>
    <x-slot name="seccion">{{ $seccion }}</x-slot>
    <x-slot name="vistaActiva">{{ $vistaActiva }}</x-slot>
</x-dashboard>

<x-titulos>
    <x-slot name="titulo">Listado de Usuarios</x-slot>
    <x-slot name="modulo">Seguridad / Listar Usuarios</x-slot>
</x-titulos>

<div class="contenedor">
    <div class="main">

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>
                        <a href="{{ route('seguridad.usuarios.index', [
                                'ordenarPor' => 'cedula',
                                'ordenDireccion' => $ordenarPor == 'cedula' && $ordenDireccion == 'asc' ? 'desc' : 'asc',
                            ]) }}">Cédula</a>
                    </th>

                    <th>
                        <a href="{{ route('seguridad.usuarios.index', [
                                'ordenarPor' => 'name',
                                'ordenDireccion' => $ordenarPor == 'name' && $ordenDireccion == 'asc' ? 'desc' : 'asc',
                            ]) }}">Nombre Completo</a>
                    </th>

                    <th>
                        <a href="{{ route('seguridad.usuarios.index', [
                                'ordenarPor' => 'activo',
                                'ordenDireccion' => $ordenarPor == 'activo' && $ordenDireccion == 'asc' ? 'desc' : 'asc',
                            ]) }}">Estado</a>
                    </th>

                    <th>
                        <a href="{{ route('seguridad.usuarios.index', [
                                'ordenarPor' => 'created_at',
                                'ordenDireccion' => $ordenarPor == 'created_at' && $ordenDireccion == 'asc' ? 'desc' : 'asc',
                            ]) }}">Fecha Creado</a>
                    </th>

                    <th>Rol</th>

                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($usuarios as $usuario)
                    <tr>
                        <td>{{ $usuario->cedula }}</td>
                        <td>{{ $usuario->name }}</td>
                        <td>{{ $usuario->activo ? 'Activo' : 'Inactivo' }}</td>
                        <td>{{ optional($usuario->created_at)->format('Y-m-d') }}</td>
                        <td>{{ $usuario->rol->nombre ?? 'Sin rol' }}</td>
                        <td>
                            <a href="{{ route('seguridad.edit', ['cedula' => $usuario->cedula]) }}" title="Ver Usuario">
                                <img src="{{ asset('iconos/ver.svg') }}" alt="ver usuario">
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>

        <div class="d-flex justify-content-center">
            {{ $usuarios->appends(['ordenarPor' => $ordenarPor, 'ordenDireccion' => $ordenDireccion])->links() }}
        </div>

    </div>
</div>



<x-footer />
