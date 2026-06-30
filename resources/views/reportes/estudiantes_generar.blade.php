<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Reporte Estudiantes</title>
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
            <h1 class="fw-bold text-center m-0">REPORTE DE ESTUDIANTES ACTIVOS</h1>
        </div>
        <div class="col-xs-2 col-sm-2 text-end">
            <span class="fw-semibold">Fecha:</span> {{ $fechaActual }}
        </div>
    </div>

    <div class="grilla mb-4 mx-auto">
        <div class="d-flex align-items-center justify-content-center">
            <h2 class="fw-semibold m-0">Filtros<br>Aplicados:</h2>
        </div>
        <div class="d-flex flex-column align-items-center justify-content-center border-e">
            <p class="mb-1 fw-semibold">Grado:</p>
            <p> {{ucfirst($data["grado"])}} </p>
        </div>
        <div class="d-flex flex-column align-items-center justify-content-center border-e">
            <p class="mb-1 fw-semibold">Sección:</p>
            <p> {{ucfirst($data["seccion"])}} </p>
        </div>
        <div class="d-flex flex-column align-items-center justify-content-center border-e">
            <p class="mb-1 fw-semibold">Género:</p>
            <p>
                @if ($data["genero"] == "todos")
                    {{ucfirst($data["genero"])}}
                @elseif ($data["genero"] == "1")
                    Femenino
                @elseif ($data["genero"] == "2")
                    Masculino
                @endif
            </p>
        </div>
        <div class="d-flex flex-column align-items-center justify-content-center ">
            <p class="mb-1 fw-semibold">Edad:</p>
            @if ($data["edad"] !== "todos")
                <p>{{$data["edad_inicio"]}} - {{$data["edad_fin"]}}</p>
            @else
            <p> {{ucfirst($data["edad"])}} </p>
            @endif
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <p class="fs-5 m-0">
            <span class="fw-medium">Cantidad de estudiantes:</span> {{ $cantidadEstudiantes }}
        </p>

        <div class="d-flex gap-2">
            <button class="btn btn-primary btn-sm p-2" onclick="window.print()" title="Imprimir Reporte">
                <img src="{{ asset('iconos/imprimir.svg') }}" alt="Imprimir" class="fs-5">
            </button>
        </div>
    </div>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>GRADO</th>
                <th>SECCIÓN</th>
                <th>NOMBRE</th>
                <th>APELLIDO</th>
                <th>CÉDULA</th>
                <th>GÉNERO</th>
                <th>EDAD</th>
                <th>FECHA DE INSCRIPCIÓN</th>
            </tr>
        </thead>
        <tbody>

            @foreach ($estudiantes as $estudiante)
                <tr>
                    <td>{{ $estudiante->grado }}</td>
                    <td>{{ $estudiante->seccion }}</td>
                    <td>{{ $estudiante->nombres }}</td>
                    <td>{{ $estudiante->apellidos }}</td>
                    <td>{{ $estudiante->cedula }}</td>
                    <td>{{ $estudiante->genero[0] }}</td>
                    <td>{{ $estudiante->edad }}</td>
                    <td>{{ \Carbon\Carbon::parse($estudiante->fecha_registro)->format('d-m-Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
