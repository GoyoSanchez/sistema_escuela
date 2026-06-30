<x-header />
<x-dashboard>
    <x-slot name="seccion">{{ $seccion }}</x-slot>
    <x-slot name="vistaActiva">{{ $vistaActiva }}</x-slot>
</x-dashboard>

<x-titulos>
    <x-slot name="titulo">Listado de Personal</x-slot>
    <x-slot name="modulo">Personal / Listar Personal</x-slot>
</x-titulos>

<div class="contenedor">
    <div class="main">

        @php
            $currentRoute = Route::currentRouteName();
            $cargoActual = null;
            if ($currentRoute == 'personal.obreros') $cargoActual = 'obreros';
            elseif ($currentRoute == 'personal.administrativos') $cargoActual = 'administrativos';
            elseif ($currentRoute == 'personal.docentes') $cargoActual = 'docentes';
        @endphp

        <div class="mb-3">
            @if ($cargoActual)
                <a href="{{ route('personal.' . $cargoActual, ['estado' => 'activos']) }}"
                   class="btn btn-sm {{ ($estado ?? 'todos') == 'activos' ? 'btn-success' : 'btn-outline-success' }}">Activos</a>
                <a href="{{ route('personal.' . $cargoActual, ['estado' => 'inactivos']) }}"
                   class="btn btn-sm {{ ($estado ?? 'todos') == 'inactivos' ? 'btn-danger' : 'btn-outline-danger' }}">Inactivos</a>
                <a href="{{ route('personal.' . $cargoActual, ['estado' => 'todos']) }}"
                   class="btn btn-sm {{ ($estado ?? 'todos') == 'todos' ? 'btn-secondary' : 'btn-outline-secondary' }}">Todos</a>
            @else
                <a href="{{ route('personal.index', ['estado' => 'activos']) }}"
                   class="btn btn-sm {{ ($estado ?? 'todos') == 'activos' ? 'btn-success' : 'btn-outline-success' }}">Activos</a>
                <a href="{{ route('personal.index', ['estado' => 'inactivos']) }}"
                   class="btn btn-sm {{ ($estado ?? 'todos') == 'inactivos' ? 'btn-danger' : 'btn-outline-danger' }}">Inactivos</a>
                <a href="{{ route('personal.index', ['estado' => 'todos']) }}"
                   class="btn btn-sm {{ ($estado ?? 'todos') == 'todos' ? 'btn-secondary' : 'btn-outline-secondary' }}">Todos</a>
            @endif
        </div>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Cédula</th>
                    <th>Nombres</th>
                    <th>Apellidos</th>
                    <th>Cargo</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($personal as $p)
                <tr>
                    <td>{{ $p->cedula }}</td>
                    <td>{{ $p->nombres }}</td>
                    <td>{{ $p->apellidos }}</td>
                    <td>{{ $p->cargo }}</td>
                    <td>
                        <span class="badge {{ $p->estado_badge }}">
                            {{ $p->estado_activo }}
                        </span>
                    </td>
                    <td>
                        {{-- Botón VER con gris oscuro --}}
                        <a href="{{ route('personal.ver', $p->id) }}" class="btn btn-sm btn-link text-dark" title="Ver personal">
                            <i class="fas fa-eye"></i>
                        </a>
                        {{-- Botón EDITAR --}}
                        <a href="{{ route('personal.edit', $p->id) }}" class="btn btn-sm btn-primary" title="Editar personal">
                            <i class="fas fa-edit"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="d-flex justify-content-center">
            {{ $personal->links() }}
        </div>

    </div>
</div>

<x-footer>
    <x-slot name="scripts">
        @if (file_exists(public_path('js/personal.js')))
            <script src="{{ asset('js/personal.js') }}"></script>
        @endif
    </x-slot>
</x-footer>