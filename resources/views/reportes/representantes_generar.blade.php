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

<body>
    <div class="container" id="reporteRepresentantesInteractivo">
        <div class="row mb-4 align-items-center">
            <div class="col-xs-2 col-sm-2 text-start">
                <img src="{{ asset('images/logo_escuela.png') }}" alt="Logo" style="width: 100px;">
        </div>
        <div class="col-xs-8 col-sm-8">
            <h1 class="fw-bold text-center m-0">REPORTE DE REPRESENTANTES</h1>
        </div>
        <div class="col-xs-2 col-sm-2 text-end">
            <span class="fw-semibold">Fecha:</span> {{ $fechaActual }}
        </div>
    </div>


        <div class="d-flex justify-content-end gap-2 mb-4">
            <button class="btn btn-primary btn-sm p-2" onclick="imprimirSoloRepresentantes()" title="Imprimir Solo Representantes">
                <img src="{{ asset('iconos/imprimir.svg') }}" alt="Imprimir" class="fs-5">
            </button>

            <button class="btn btn-success btn-sm p-2" onclick="imprimirConEstudiantes()" title="Imprimir con Estudiantes">
                <img src="{{ asset('iconos/representantes.svg') }}" alt="Representantes" class="fs-5">
            </button>
        </div>

        <div class="grilla2 mb-4 mx-auto">
            <div class="d-flex align-items-center border-e">
                <h2 class="fw-semibold m-0">Filtros Aplicados:</h2>
            </div>
            <div class="d-flex flex-column align-items-center justify-content-center border-e">
                <p class="mb-1 fw-semibold text-center">Género Representante</p>
                <p> {{$generoRep}} </p>
            </div>
            <div class="d-flex flex-column align-items-center justify-content-center border-e">
                <p class="mb-1 fw-semibold">Parentesco</p>
                <p>{{$parentescoSeleccionado}}</p>
            </div>
            <div class="d-flex flex-column align-items-center justify-content-center border-e">
                <p class="mb-1 fw-semibold text-center">Género Estudiante</p>
                <p>{{$generoEst}}</p>
            </div>
            <div class="d-flex flex-column align-items-center justify-content-center border-e">
                <p class="mb-1 fw-semibold">Grado</p>
                <p>{{$dataEst["grado"] ?? 'Todos'}}</p>
            </div>
            <div class="d-flex flex-column align-items-center justify-content-center border-e">
                <p class="mb-1 fw-semibold">Sección</p>
                <p>{{$dataEst["seccion"] ?? "Todos"}}</p>
            </div>
        </div>

        <p class="fs-6 mb-2">
            <span class="fw-medium">Cantidad de representantes: </span> {{$cantidadRepresentantes}} <br>
        </p>
    
        {{-- Tabla --}}
        <div class="reporte-representante">
            <!-- Cabecera -->
            <div class="reporte-representante-header">
                <div class="reporte-representante-cell">Representante</div>
                <div class="reporte-representante-cell">Cédula</div>
                <div class="reporte-representante-cell">Parentesco</div>
                <div class="reporte-representante-cell">Teléfono</div>
                <div class="reporte-representante-cell">Correo</div>
                <div class="reporte-representante-cell col-estudiante">Estudiante</div>
                <div class="reporte-representante-cell col-estudiante">Cédula</div>
                <div class="reporte-representante-cell col-estudiante">Grado</div>
                <div class="reporte-representante-cell col-estudiante">Sección</div>
                <div class="reporte-representante-cell col-estudiante">Género</div>
            </div>

            <!-- Datos dinámicos -->
            @foreach ($data as $cedRep => $estudiantes)
                @php $primero = $estudiantes->first(); @endphp

                <!-- Fila representante -->
                <div class="reporte-representante-row reporte-representante-rep" data-idx="{{ $loop->index }}">
                    <div class="reporte-representante-cell fw-semibold">{{ $primero->rep }}</div>
                    <div class="reporte-representante-cell">{{ $primero ->cedRep }}</div>
                    <div class="reporte-representante-cell">{{ $primero ->parentesco }}</div>
                    <div class="reporte-representante-cell">{{$primero ->telefono}}</div>
                    <div class="reporte-representante-cell">{{$primero ->correo}}</div>
                    <div class="reporte-representante-cell reporte-span-5 col-estudiante">Estudiante/s del Representante</div>
                </div>

                <!-- Filas estudiantes -->
                @foreach ($estudiantes as $est)
                    <div
                        class="reporte-representante-row reporte-representante-est reporte-oculto idx-{{ $loop->parent->index }}">
                        <div class="reporte-representante-cell"></div>
                        <div class="reporte-representante-cell"></div>
                        <div class="reporte-representante-cell"></div>
                        <div class="reporte-representante-cell"></div>
                        <div class="reporte-representante-cell"></div>
                        <div class="reporte-representante-cell fw-semibold">{{ $est->est }}</div>
                        <div class="reporte-representante-cell">{{ $est->cedEst }}</div>
                        <div class="reporte-representante-cell">{{ $est->grado }}</div>
                        <div class="reporte-representante-cell">{{ $est->seccion }}</div>
                        <div class="reporte-representante-cell">{{ $est->genEst[0] }}</div>
                    </div>
                @endforeach
            @endforeach
        </div>
    </div>
    <script src="{{ asset('js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('js/reportes.js') }}"></script>
</body>

</html>
