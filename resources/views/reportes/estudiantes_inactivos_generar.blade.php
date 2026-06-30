<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte Estudiantes Inactivos</title>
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
            <h1 class="fw-bold text-center m-0">REPORTE DE ESTUDIANTES INACTIVOS</h1>
        </div>
        <div class="col-xs-2 col-sm-2 text-end">
            <span class="fw-semibold">Fecha:</span> {{ $fechaActual }}
        </div>
    </div>
    <div class="grilla mb-4 mx-auto">
        <div><h2>Filtros:</h2></div>
        <div>Grado: {{ ucfirst($data["grado"]) }}</div>
        <div>Sección: {{ ucfirst($data["seccion"]) }}</div>
        <div>Género: {{ $data["genero"]=="todos"?"Todos":\App\Models\Genero::nombreGenero($data["genero"]) }}</div>
        <div>Edad: {{ $data["edad"]=="rango"?$data["edad_inicio"]." - ".$data["edad_fin"]:"Todos" }}</div>
    </div>
    <div class="d-flex justify-content-between">
        <p>Cantidad: {{ $cantidadEstudiantes }}</p>
        <button class="btn btn-primary" onclick="window.print()">Imprimir</button>
    </div>
    <table class="table table-bordered table-striped">
        <thead>
            <tr><th>Nombres</th><th>Apellidos</th><th>Cédula</th><th>Grado</th><th>Sección</th><th>Género</th><th>Edad</th><th>Registro</th></tr>
        </thead>
        <tbody>
            @foreach ($estudiantes as $e)
            <tr>
                <td>{{ $e->nombres }}</td>
                <td>{{ $e->apellidos }}</td>
                <td>{{ $e->cedula }}</td>
                <td>{{ $e->grado ?? 'Sin asignar' }}</td>
                <td>{{ $e->seccion ?? 'Sin asignar' }}</td>
                <td>{{ $e->genero }}</td>
                <td>{{ $e->edad }}</td>
                <td>{{ $e->fecha_registro }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>