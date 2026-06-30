<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Personal</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('css/estilos_principales.css') }}">
    <link rel="stylesheet" href="{{ asset('css/reportes.css') }}">
</head>
<body class="p-3">
    <div class="row mb-4 align-items-center">
        <div class="col-xs-2 col-sm-2 text-start">
            <img src="{{ asset('images/logo_escuela.png') }}" alt="Logo" style="width: 100px;">
        </div>
        <div class="col-xs-8 col-sm-8">
            <h1 class="fw-bold text-center m-0">REPORTE DE PERSONAL</h1>
        </div>
        <div class="col-xs-2 col-sm-2 text-end">
            <span class="fw-semibold">Fecha:</span> {{ $fechaActual }}
        </div>
    </div>

    <div class="grilla mb-4 mx-auto">
        <div><h2>Filtros:</h2></div>
        <div>Estado: {{ ucfirst($estado) }}</div>
        @if(isset($cargo) && $cargo !== 'todos')
            <div>Cargo: {{ $cargo }}</div>
        @endif
        {{-- ===================================================== --}}
        {{-- DEPARTAMENTO - COMENTADO PARA FUTURA IMPLEMENTACIÓN   --}}
        {{-- Si se agrega el campo 'departamento' a la tabla       --}}
        {{-- 'personal', descomentar la siguiente línea.           --}}
        {{-- ===================================================== --}}
        {{-- @if(isset($departamento) && $departamento !== 'todos')
            <div>Departamento: {{ $departamento }}</div>
        @endif --}}
        <div>Edad: {{ $edad_rango == 'personalizado' ? "$edad_inicio - $edad_fin años" : 'Todos' }}</div>
    </div>

    <div class="d-flex justify-content-between">
        <p>Cantidad: {{ $cantidad }}</p>
        <button class="btn btn-primary" onclick="window.print()">Imprimir</button>
    </div>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Cédula</th>
                <th>Nombres</th>
                <th>Apellidos</th>
                <th>Cargo</th>
                {{-- ===================================================== --}}
                {{-- COLUMNA DEPARTAMENTO - COMENTADA                       --}}
                {{-- Descomentar cuando el campo exista en la tabla.       --}}
                {{-- ===================================================== --}}
                {{-- <th>Departamento</th> --}}
                <th>Fecha Ingreso</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($personal as $p)
            <tr>
                <td>{{ $p->cedula }}</td>
                <td>{{ $p->nombres }}</td>
                <td>{{ $p->apellidos }}</td>
                <td>{{ $p->cargo }}</td>
                {{-- <td>{{ $p->departamento ?? '-' }}</td> --}}
                <td>
                    @if($p->fecha_ingreso)
                        {{ \Carbon\Carbon::parse($p->fecha_ingreso)->format('d-m-Y') }}
                    @else
                        -
                    @endif
                </td>
                <td><span class="badge {{ $p->activo ? 'bg-success' : 'bg-danger' }}">{{ $p->estado_activo }}</span></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>