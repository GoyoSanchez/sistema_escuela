<x-header />
<x-dashboard>
    <x-slot name="seccion">{{ $seccion }}</x-slot>
    <x-slot name="vistaActiva">{{ $vistaActiva }}</x-slot>
</x-dashboard>

<x-titulos>
    <x-slot name="titulo">Ver Representante</x-slot>
    <x-slot name="modulo">Representantes / Buscar Representante</x-slot>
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
                    <p class="relleno-gris-claro">{{ $representante->nacionalidad }}</p>
                </div>
                <div class="grilla1__campos">
                    <div class="d-flex align-items-center">
                        <p class="relleno-azul-claro fw-semibold flex-grow-1">Cédula</p>
                    </div>
                    <p class="relleno-gris-claro">{{ $representante->cedula }}</p>
                </div>
                <div class="grilla1__campos">
                    <div class="d-flex align-items-center">
                        <p class="relleno-azul-claro fw-semibold flex-grow-1">Nombres</p>
                    </div>
                    <p class="relleno-gris-claro">{{ $representante->nombres }}</p>
                </div>
                <div class="grilla1__campos">
                    <div class="d-flex align-items-center">
                        <p class="relleno-azul-claro fw-semibold flex-grow-1">Apellidos</p>
                    </div>
                    <p class="relleno-gris-claro">{{ $representante->apellidos }}</p>
                </div>
                <div class="grilla1__campos">
                    <div class="d-flex align-items-center">
                        <p class="relleno-azul-claro fw-semibold flex-grow-1">Género</p>
                    </div>
                    <p class="relleno-gris-claro">{{ $representante->genero }}</p>
                </div>
                <div class="grilla1__campos">
                    <div class="d-flex align-items-center">
                        <p class="relleno-azul-claro fw-semibold flex-grow-1">Edad</p>
                    </div>
                    <p class="relleno-gris-claro">{{ $representante->edad }}</p>
                </div>
                <div class="grilla1__campos">
                    <div class="d-flex align-items-center">
                        <p class="relleno-azul-claro fw-semibold flex-grow-1">Fecha de <br>Nacimiento</p>
                    </div>
                    <p class="relleno-gris-claro">{{ $representante->fecha_nacimiento }}</p>
                </div>
                <div class="grilla1__campos">
                    <div class="d-flex align-items-center">
                        <p class="relleno-azul-claro fw-semibold flex-grow-1">Lugar de <br>Nacimiento</p>
                    </div>
                    <p class="relleno-gris-claro">{{ $representante->lugar_nacimiento }}</p>
                </div>

            </div>
        </section>

        <section class="mb-6">
            <h2 class="titulo">Representados</h2>
            @if (count($representados) >= 1)
                <div class="mt-3 d-flex justify-content-center w-50 mx-auto">
                    <button class="boton2 w-75 fs-6" data-bs-toggle="modal" data-bs-target="#representados">
                        Ver Representados
                    </button>
                </div>
                <!-------------- Representados -------------->
                <div class="modal fade modal-lg" id="representados">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title text-center flex-grow-1 titulo mb-0 border-0">
                                    Representados
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button> <!--Icono X -->
                            </div>
                            <div class="modal-body">
                                @foreach ($representados as $representado)
                                <div class="mb-5 mt-3">

                                    <div class="d-flex flex-column align-items-center">
                                        <h3>
                                            {{$representado->nombres}} {{$representado->apellidos}}
                                        </h3>
                                        <a href="{{route('estudiantes.edit', ['cedula' => $representado->cedula ])}}" title="Ver Estudiante">
                                            <img src="{{asset('iconos/ver.svg')}}" alt="ver estudiante">
                                        </a>
                                    </div>
                                    
                                    <hr class="separador mb-3">

                                    <div class="grilla1">
                                        <div class="grilla1__campos">
                                            <div class="d-flex align-items-center">
                                                <p class="relleno-azul-claro fw-semibold flex-grow-1">Nacionalidad</p>
                                            </div>
                                            <p class="relleno-gris-claro">
                                                {{ \App\Models\Nacionalidad::nombreNacionalidad($representado->id_nacionalidad) }}
                                            </p>
                                        </div>
                                        <div class="grilla1__campos">
                                            <div class="d-flex align-items-center">
                                                <p class="relleno-azul-claro fw-semibold flex-grow-1">Cédula</p>
                                            </div>
                                            <p class="relleno-gris-claro">{{ $representado->cedula }}</p>
                                        </div>
                                        <div class="grilla1__campos">
                                            <div class="d-flex align-items-center">
                                                <p class="relleno-azul-claro fw-semibold flex-grow-1">Género</p>
                                            </div>
                                            <p class="relleno-gris-claro">{{ \App\Models\Genero::nombreGenero($representado->id_genero) }}</p>
                                        </div>
                                        <div class="grilla1__campos">
                                            <div class="d-flex align-items-center">
                                                <p class="relleno-azul-claro fw-semibold flex-grow-1">
                                                    Parentesco
                                                </p>
                                            </div>
                                            <p class="relleno-gris-claro">{{$representado->parentesco}}</p>
                                        </div>
                                            <div class="grilla1__campos">
                                                <div class="d-flex align-items-center">
                                                    <p class="relleno-azul-claro fw-semibold flex-grow-1">
                                                        Estado
                                                    </p>
                                                </div>
                                                <p class="relleno-gris-claro">
                                                    @if ($representado->activo == 1)
                                                        Activo
                                                    @else
                                                        Inactivo
                                                    @endif
                                                </p>
                                            </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    Cerrar
                                </button>
                            </div>
                        </div>
                    </div>
                </div> <!-------------- Fin Representados -------------->
            @else
                <div class="row">
                    <div class="col-md-7 d-flex align-items-center">
                        <p class="relleno-gris-claro text-danger fw-semibold">No hay estudiantes asignados a este representante</p>
                    </div>
                    <div class="d-flex justify-content-center col-md-5">
                        <button class="boton2 w-100" onclick="asignarRepresentado({{$representante->cedula}})">
                            Asignar Estudiante
                        </button>
                    </div>
                </div>
            @endif
        </section>

        <section class="mb-6">
            <h2 class="titulo">Información Adicional</h2>

            <div class="grilla1">
                <div class="grilla1__campos">
                    <div class="d-flex align-items-center">
                        <p class="relleno-azul-claro fw-semibold flex-grow-1">Correo</p>
                    </div>
                    <p class="relleno-gris-claro">{{ $representante->correo }}</p>
                </div>
                <div class="grilla1__campos">
                    <div class="d-flex align-items-center">
                        <p class="relleno-azul-claro fw-semibold flex-grow-1">Número de<br>Teléfono</p>
                    </div>
                    <p class="relleno-gris-claro">{{ $representante->telefono }}</p>
                </div>

            </div>
        </section>

        <div class="d-flex justify-content-center mt-3">
            <button class="boton w-50" data-bs-toggle="modal" data-bs-target="#editarRepresentanteModal">Editar Información</button>
        </div>
        @include('parciales.data_representante')



    </div>
</div>

<x-footer>
    <x-slot name="scripts">
        <script src="{{ $scripts }}"></script>
    </x-slot>
</x-footer>
