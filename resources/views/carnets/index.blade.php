<x-header />
<x-dashboard>
    <x-slot name="seccion">carnetizacion</x-slot>
    <x-slot name="vistaActiva">carnets.index</x-slot>
</x-dashboard>

<x-titulos>
    <x-slot name="titulo">Carnets Emitidos</x-slot>
    <x-slot name="modulo">Carnetización / Carnets Emitidos</x-slot>
</x-titulos>

<div class="contenedor">
    <div class="main">
        {{-- Filtros --}}
        <div class="mb-3 d-flex flex-wrap align-items-center gap-2">
            <form action="{{ route('carnets.index') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2">
                <div>
                    <label for="tipo" class="form-label mb-0 me-1">Tipo</label>
                    <select name="tipo" id="tipo" class="form-select" style="width: auto;">
                        <option value="todos" {{ $tipo == 'todos' ? 'selected' : '' }}>Todos</option>
                        <option value="estudiante" {{ $tipo == 'estudiante' ? 'selected' : '' }}>Estudiantes</option>
                        <option value="personal" {{ $tipo == 'personal' ? 'selected' : '' }}>Personal</option>
                    </select>
                </div>
                <div>
                    <label for="estado" class="form-label mb-0 me-1">Estado</label>
                    <select name="estado" id="estado" class="form-select" style="width: auto;">
                        <option value="todos" {{ $estado == 'todos' ? 'selected' : '' }}>Todos</option>
                        <option value="activo" {{ $estado == 'activo' ? 'selected' : '' }}>Activos</option>
                        <option value="inactivo" {{ $estado == 'inactivo' ? 'selected' : '' }}>Inactivos</option>
                    </select>
                </div>
                <button type="submit" class="boton" style="min-width: 80px;">Filtrar</button>
                <a href="{{ route('carnets.index') }}" class="boton2" style="min-width: 80px;">Limpiar</a>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-sm">
                <thead>
                    <tr>
                        <th>N° Carnet</th>
                        <th>Tipo</th>
                        <th>Cédula</th>
                        <th>Persona</th>
                        <th>Cargo / Grado</th>
                        <th>Fecha Emisión</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($carnets as $c)
                    <tr>
                        <td><span class="text-nowrap">{{ $c->numero_carnet }}</span></td>
                        <td>{{ ucfirst($c->tipo) }}</td>
                        <td>{{ $c->cedula }}</td>
                        <td>
                            @if ($c->tipo == 'estudiante')
                                @php $est = \App\Models\Estudiante::where('cedula', $c->cedula)->first(); @endphp
                                {{ $est ? $est->nombres . ' ' . $est->apellidos : 'N/A' }}
                            @else
                                @php $per = \App\Models\Personal::where('cedula', $c->cedula)->first(); @endphp
                                {{ $per ? $per->nombres . ' ' . $per->apellidos : 'N/A' }}
                            @endif
                        </td>
                        <td>
                            @if ($c->tipo == 'estudiante')
                                @php $grado = \DB::table('grado_estudiante')->where('cedula', $c->cedula)->first(); @endphp
                                {{ $grado ? $grado->grado . ' - ' . $grado->seccion : 'N/A' }}
                            @else
                                {{ $c->cargo ?? 'N/A' }}
                            @endif
                        </td>
                        <td>{{ \Carbon\Carbon::parse($c->fecha_emision)->format('d-m-Y') }}</td>
                        <td>
                            <span class="badge {{ $c->activo ? 'bg-success' : 'bg-danger' }}">
                                {{ $c->activo ? 'Activo' : 'Inactivo' }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('carnets.ver', $c->id) }}" class="btn btn-link text-dark p-0" title="Ver">
                                    <i class="fas fa-eye" style="font-size: 1.1rem;"></i>
                                </a>
                                <a href="{{ route('carnets.descargar', $c->id) }}" class="btn btn-link text-dark p-0" title="Descargar PDF">
                                    <i class="fas fa-download" style="font-size: 1.1rem;"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center">
            {{ $carnets->appends(['tipo' => $tipo, 'estado' => $estado])->links() }}
        </div>
    </div>
</div>

<x-footer />