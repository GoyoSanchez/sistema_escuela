<x-header />
<x-dashboard>
    <x-slot name="seccion">{{ $seccion }}</x-slot>
    <x-slot name="vistaActiva">{{ $vistaActiva }}</x-slot>
</x-dashboard>

<x-titulos>
    <x-slot name="titulo">Ver Estudiante</x-slot>
    <x-slot name="modulo">Estudiantes / Buscar Estudiante</x-slot>
</x-titulos>

<div class="contenedor">
    <div class="main">

        <section class="mb-6">
            <h2 class="titulo">Información Personal</h2>

            <div class="grilla1">
                <div class="grilla1__campos">
                    <div class="d-flex align-items-center">
                        <p class="relleno-azul-claro fw-semibold flex-grow-1">Nacionalidad</p>
                    </div>
                    <p class="relleno-gris-claro">{{ $estudiante->nacionalidad }}</p>
                </div>
                <div class="grilla1__campos">
                    <div class="d-flex align-items-center">
                        <p class="relleno-azul-claro fw-semibold flex-grow-1">Cédula</p>
                    </div>
                    <p class="relleno-gris-claro">{{ $estudiante->cedula }}</p>
                </div>
                <div class="grilla1__campos">
                    <div class="d-flex align-items-center">
                        <p class="relleno-azul-claro fw-semibold flex-grow-1">Nombres</p>
                    </div>
                    <p class="relleno-gris-claro">{{ $estudiante->nombres }}</p>
                </div>
                <div class="grilla1__campos">
                    <div class="d-flex align-items-center">
                        <p class="relleno-azul-claro fw-semibold flex-grow-1">Apellidos</p>
                    </div>
                    <p class="relleno-gris-claro">{{ $estudiante->apellidos }}</p>
                </div>
                <div class="grilla1__campos">
                    <div class="d-flex align-items-center">
                        <p class="relleno-azul-claro fw-semibold flex-grow-1">Género</p>
                    </div>
                    <p class="relleno-gris-claro">{{ $estudiante->genero }}</p>
                </div>
                <div class="grilla1__campos">
                    <div class="d-flex align-items-center">
                        <p class="relleno-azul-claro fw-semibold flex-grow-1">Edad</p>
                    </div>
                    <p class="relleno-gris-claro">{{ $estudiante->edad }}</p>
                </div>
                <div class="grilla1__campos">
                    <div class="d-flex align-items-center">
                        <p class="relleno-azul-claro fw-semibold flex-grow-1">Fecha de <br>Nacimiento</p>
                    </div>
                    {{-- MODIFICADO: se cambió el formato de Y-m-d a d-m-Y --}}
                    <p class="relleno-gris-claro">{{ \Carbon\Carbon::parse($estudiante->fecha_nacimiento)->format('d-m-Y') }}</p>
                </div>
                <div class="grilla1__campos">
                    <div class="d-flex align-items-center">
                        <p class="relleno-azul-claro fw-semibold flex-grow-1">Lugar de <br>Nacimiento</p>
                    </div>
                    <p class="relleno-gris-claro">{{ $estudiante->lugar_nacimiento }}</p>
                </div>

                <div class="grilla1__campos2 full-width my-2">
                    <div class="d-flex align-items-center">
                        <p class="relleno-azul-claro fw-semibold flex-grow-1">Representante</p>
                    </div>

                    {{-- Si tiene representante: --}}
                    @if ($representante)
                        <p class="relleno-gris-claro">{{ $representante->nombres }} {{ $representante->apellidos }}</p>
                        <div class="d-flex align-items-center">
                            <button class="boton2 fs-6 w-100" data-bs-toggle="modal"
                                data-bs-target="#infoRepresentante">Ver</button>
                        </div>
                        <!-------------- Modal Informacion del representante -------------->
                        <div class="modal fade modal-lg" id="infoRepresentante">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <div class="d-flex flex-column align-items-center flex-grow-1">
                                            <h5 class="modal-title text-center flex-grow-1 titulo mb-0 border-0">Información del Representante</h5>
                                            <a href="{{ route('representantes.search', ['cedula' => $representante->cedula]) }}" title="Ver Representante">
                                                <img src="{{ asset('iconos/ver.svg') }}" alt="ver Representante">
                                            </a>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        <!--Icono X -->
                                    </div>
                                    <div class="modal-body">
                                        <div class="grilla1">
                                            <div class="grilla1__campos full-width">
                                                <div class="d-flex align-items-center">
                                                    <p class="relleno-azul-claro fw-semibold flex-grow-1">Nombre Completo
                                                    </p>
                                                </div>
                                                <p class="relleno-gris-claro">{{ $representante->nombres }}
                                                    {{ $representante->apellidos }}</p>
                                            </div>
                                            <div class="grilla1__campos">
                                                <div class="d-flex align-items-center">
                                                    <p class="relleno-azul-claro fw-semibold flex-grow-1">Nacionalidad</p>
                                                </div>
                                                <p class="relleno-gris-claro">
                                                    {{ \App\Models\Nacionalidad::nombreNacionalidad($representante->id_nacionalidad) }}
                                                </p>
                                            </div>
                                            <div class="grilla1__campos">
                                                <div class="d-flex align-items-center">
                                                    <p class="relleno-azul-claro fw-semibold flex-grow-1">Cédula</p>
                                                </div>
                                                <p class="relleno-gris-claro">{{ $representante->cedula }}</p>
                                            </div>

                                            <div class="grilla1__campos">
                                                <div class="d-flex align-items-center">
                                                    <p class="relleno-azul-claro fw-semibold flex-grow-1">Género</p>
                                                </div>
                                                <p class="relleno-gris-claro">
                                                    {{ \App\Models\Genero::nombreGenero($representante->id_genero) }}</p>
                                            </div>
                                            <div class="grilla1__campos">
                                                <div class="d-flex align-items-center">
                                                    <p class="relleno-azul-claro fw-semibold flex-grow-1">Parentesco</p>
                                                </div>
                                                <p class="relleno-gris-claro">{{ $representante->parentesco }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Cerrar</button>
                                    </div>
                                </div>
                            </div>
                        </div><!-------------- Fin Modal Informacion del representante -------------->

                    {{-- Si no tiene representante: --}}
                    @else
                        <p class="relleno-gris-claro text-danger fw-semibold">No hay representante vinculado al estudiante</p>
                        <div class="d-flex align-items-center">
                            <!-- Botón corregido: usa la nueva función y comillas simples -->
                            <button class="boton2 fs-6 w-100" onclick="redirigirAsignarRepresentante('{{ $estudiante->cedula }}')">Asignar</button>
                        </div>
                    @endif

                    
                </div>

            </div>

        </section>


        <section class="mb-6 row">

            <h2 class="titulo">Información de Estudio</h2>

            <div class="grilla2">
                <div class="grilla2__fila1">
                    <div class="d-flex align-items-center">
                        <p class="relleno-azul-claro fw-semibold flex-grow-1">Estado</p>
                    </div>
                    <p class="relleno-gris-claro">{{$estudiante->estadoactivo}}</p>
                </div>

                {{-- Si el estudiante está activo se muestran sus datos de estudio --}}
                @if ($estudiante->estadoactivo == "Activo")
                    <div class="grilla2__fila2">
                        <div class="grilla2__columnas2">
                            <div class="d-flex align-items-center">
                                <p class="relleno-azul-claro fw-semibold flex-grow-1">Grado</p>
                            </div>
                            <p class="relleno-gris-claro">{{$gradoEstudiante->grado}}</p>
                        </div>
                        <div class="grilla2__columnas2">
                            <div class="d-flex align-items-center">
                                <p class="relleno-azul-claro fw-semibold flex-grow-1">Sección</p>
                            </div>
                            <p class="relleno-gris-claro">{{$gradoEstudiante->seccion}}</p>
                        </div>
                        <div class="grilla2__columnas2">
                            <div class="d-flex align-items-center">
                                <p class="relleno-azul-claro fw-semibold flex-grow-1">Escolaridad</p>
                            </div>
                            <p class="relleno-gris-claro">{{$gradoEstudiante->escolaridad}}</p>
                        </div>
                    </div>
                @endif

                
                @if (count($historicoEstudiante) >= 1)
                    
                    <div class="mt-3 d-flex justify-content-center w-50 mx-auto">
                        <button class="boton2 w-75 fs-6" data-bs-toggle="modal" data-bs-target="#historialAcademico">
                            Ver Historial Académico
                        </button>
                    </div>

                    <!-------------- Modal Historial Académico -------------->
                    <div class="modal fade modal-lg" id="historialAcademico">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title text-center flex-grow-1 titulo mb-0 border-0">
                                        Historial Académico
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    <!--Icono X -->
                                </div>
                                <div class="modal-body">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Año Escolar</th>
                                                <th>Grado</th>
                                                <th>Sección</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($historicoEstudiante as $historico)
                                                <tr>
                                                    <td>{{$historico->año_inicio}} - {{$historico->año_fin}}</td>
                                                    <td>{{$historico->grado}}</td>
                                                    <td>{{$historico->seccion}}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                        Cerrar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div> <!-------------- Fin Modal Historial Académico -------------->
                @endif
            </div>
        </section>


        <section class="mb-5 row">
            <h2 class="titulo">Información Adicional</h2>
            <div class="row justify-content-center text-center">
                <div class="col-md-6 d-flex justify-content-center mb-3">
                    <button class="boton2 w-50 fs-6" data-bs-toggle="modal" data-bs-target="#tallas">
                        Ver Tallas
                    </button>
                </div>
                <!------------------------ Modal Tallas ------------------------>
                <div class="modal fade modal-lg" id="tallas">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title text-center flex-grow-1 titulo mb-0 border-0">Tallas</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                <!--Icono X -->
                            </div>
                            <div class="modal-body">
                                <div class="row justify-content-center mb-3">
                                    <div class="col-md-6 d-flex justify-content-end">
                                        <p class="col-md-4 me-3 relleno-azul-claro">Camisa</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="col-md-8 relleno-gris-claro">{{$estudianteTallas->camisa}}</p>
                                    </div>
                                </div>
                                <div class="row justify-content-center mb-3">
                                    <div class="col-md-6 d-flex justify-content-end">
                                        <p class="col-md-4 me-3 relleno-azul-claro">Pantalon</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="col-md-8 relleno-gris-claro">{{$estudianteTallas->pantalon}}</p>
                                    </div>
                                </div>
                                <div class="row justify-content-center mb-3">
                                    <div class="col-md-6 d-flex justify-content-end">
                                        <p class="col-md-4 me-3 relleno-azul-claro">Zapatos</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="col-md-8 relleno-gris-claro">{{$estudianteTallas->zapatos}}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    Cerrar
                                </button>
                            </div>
                        </div>
                    </div>
                </div> <!------------------------ Fin Modal Tallas ------------------------>
            </div>
        </section>

        <div class="d-flex justify-content-center mt-3">
            <button class="boton w-50" data-bs-toggle="modal" data-bs-target="#editarEstudianteModal">Editar Información</button>
        </div>
        @include('parciales.data_estudiante')

    </div>
</div>

<x-footer>
    <x-slot name="scripts">
        <script src="{{ $scripts }}"></script>
    </x-slot>
</x-footer>