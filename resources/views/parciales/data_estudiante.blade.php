<div class="modal fade modal-lg" id="editarEstudianteModal" tabindex="-1" aria-labelledby="editarEstudianteModalLabel">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex flex-column align-items-center flex-grow-1">
                    <h5 class="modal-title text-center flex-grow-1 titulo mb-0 border-0">Editar Estudiante</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                <!--Icono X -->
            </div>
            <div class="modal-body">

            {{-- div para diferenciar este archivo en el javascript --}}
            <div class="d-none" id="actualizarDataEstudiante"></div>
            
                <input type="number" class="d-none" value="{{$estudiante->id_estudiante}}" id="id_estudiante">

                <ul class="nav nav-tabs mb-4" id="pills">
                    <li class="nav-item">
                        <button class="nav-link active" id="pills-informacion_personal-tab" data-bs-toggle="pill"
                            data-bs-target="#pills-informacion_personal" type="button">Información Personal</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="pills-informacion_estudio-tab" data-bs-toggle="pill"
                            data-bs-target="#pills-informacion_estudio" type="button">Información de Estudio</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="pills-informacion_adicional-tab" data-bs-toggle="pill"
                            data-bs-target="#pills-informacion_adicional" type="button">Información Adicional</button>
                    </li>
                </ul>
                <div class="tab-content" id="pills-tabContent">
                    <div class="tab-pane fade show active" id="pills-informacion_personal">
                        <form action="" id="actualizarDataPersonal">
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-12 col-lg-6 d-flex align-items-center mb-3">
                                    <div class="input-group">
                                        <label class="input-group-text w-40 d-flex justify-content-center fw-medium" for="nacionalidad">Nacionalidad</label>
                                        <select name="nacionalidad" id="nacionalidad" class="form-select" required>
                                            @foreach ($nacionalidades as $nacionalidad)
                                                <option value="{{$nacionalidad->id_nacionalidad}}" {{$nacionalidad->id_nacionalidad == $estudiante->id_nacionalidad ? "selected" : ""}}>{{$nacionalidad->nacionalidad}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12 col-lg-6 d-flex align-items-center mb-3">
                                    <div class="input-group">
                                        <label class="input-group-text w-40 d-flex justify-content-center fw-medium"
                                            for="cedula">Cédula</label>
                                        <input type="text" class="form-control" value="{{ $estudiante->cedula }}"
                                            id="cedula" required>
                                    </div>
                                </div>
                                <div class="col-md-12 col-lg-6 d-flex align-items-center mb-3">
                                    <div class="input-group">
                                        <label class="input-group-text w-40 d-flex justify-content-center fw-medium"
                                            for="nombres">Nombres</label>
                                        <input type="text" class="form-control" value="{{ $estudiante->nombres }}"
                                            id="nombres" required>
                                    </div>
                                </div>
                                <div class="col-md-12 col-lg-6 d-flex align-items-center mb-3">
                                    <div class="input-group">
                                        <label class="input-group-text w-40 d-flex justify-content-center fw-medium"
                                            for="apellidos">Apellidos</label>
                                        <input type="text" class="form-control" value="{{ $estudiante->apellidos }}"
                                            id="apellidos" required>
                                    </div>
                                </div>
                                <div class="col-md-12 col-lg-6 d-flex align-items-center mb-3">
                                    <div class="input-group">
                                        <label class="input-group-text w-40 d-flex justify-content-center fw-medium"
                                            for="edad">Edad</label>
                                        <input type="text" class="form-control" value="{{ $estudiante->edad }}"
                                            id="edad" required>
                                    </div>
                                </div>
                                <div class="col-md-12 col-lg-6 d-flex align-items-center mb-3">
                                    <div class="input-group">
                                        <label class="input-group-text w-40 d-flex justify-content-center fw-medium"
                                        for="genero">Genero</label>
                                        <select name="genero" id="genero" class="form-select" required>
                                            @foreach ($generos as $genero)
                                                <option value="{{$genero->id_genero}}" {{$genero->id_genero == $estudiante->id_genero ? "selected" : ""}}>{{$genero->genero}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12 col-lg-6 d-flex align-items-center mb-3">
                                    <div class="input-group">
                                        <label class="input-group-text w-40 d-flex justify-content-center fw-medium"
                                            for="fecha_nacimiento">Fecha de <br>Nacimiento</label>
                                        <input type="date" name="fecha_nacimiento" id="fecha_nacimiento"
                                            value="{{ $estudiante->fecha_nacimiento }}" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-12 col-lg-6 d-flex align-items-center mb-3">
                                    <div class="input-group">
                                        <label class="input-group-text w-40 d-flex justify-content-center fw-medium"
                                            for="lugar_nacimiento">Lugar de <br>Nacimiento</label>
                                        <textarea name="lugar_nacimiento" id="lugar_nacimiento" class="form-control" spellcheck="false" required>{{ $estudiante->lugar_nacimiento }}</textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-center mt-4">
                                <button type="submit" class="btn btn-primary w-40">Guardar</button>
                            </div>

                        </form>
                    </div>


                    <div class="tab-pane fade" id="pills-informacion_estudio">

                        @if ($estudiante->activo == 1)
                            <form action="" id="actualizarDataEstudio">
                                @method('PUT')

                                <div class="row">
                                    <div class="col-md-12 col-lg-6 d-flex align-items-center mb-3">
                                        <div class="input-group">
                                            <label
                                                class="input-group-text w-40 d-flex justify-content-center fw-medium"
                                                for="grado">Grado</label>
                                                <select name="grado" id="grado" class="form-select" required>
                                                    @foreach ($grados as $grado)
                                                        <option value="{{$grado}}" {{$grado == $gradoEstudiante->grado ? "selected" : ""}}>{{$grado}}</option>
                                                    @endforeach
                                                </select>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-lg-6 d-flex align-items-center mb-3">
                                        <div class="input-group">
                                            <label
                                                class="input-group-text w-40 d-flex justify-content-center fw-medium"
                                                for="seccion">Sección</label>
                                                <select name="seccion" id="seccion" class="form-select" required>
                                                    @foreach ($secciones as $seccion)
                                                        <option value="{{$seccion}}" {{$seccion == $gradoEstudiante->seccion ? "selected" : ""}}>{{$seccion}}</option>
                                                    @endforeach
                                                </select>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-lg-6 d-flex align-items-center mb-3 mx-auto">
                                        <div class="input-group">
                                            <label
                                                class="input-group-text w-50 d-flex justify-content-center fw-medium"
                                                for="escolaridad">Escolaridad</label>
                                                <select name="escolaridad" id="escolaridad" class="form-select" required>
                                                    <option value="Regular" {{$gradoEstudiante->escolaridad == "Regular" ? "selected" : ""}}>Regular</option>
                                                    <option value="Repitiente" {{$gradoEstudiante->escolaridad == "Repitiente" ? "selected" : ""}}>Repitiente</option>
                                                </select>
                                        </div>
                                    </div>

                                </div>

                                <div class="d-flex justify-content-center mt-3">
                                    <button type="button" class="btn btn-danger w-40" onclick="desincorporarEstudiante()">Desincorporar</button>
                                </div>
                                <div class="d-flex justify-content-center mt-4">
                                    <button type="submit" class="btn btn-primary w-40">Guardar</button>
                                </div>
                            </form>
                        @else
                            <div class="d-flex justify-content-center mb-3">
                                <button type="button" class="btn btn-link text-dark fs-4" onclick="mostrarGrados()">Activar y Asignar Grado</button>
                            </div>
                            <form action="" id="asignarGrado" class="d-none">

                                <div class="row d-flex justify-content-around">

                                    <div class="grupo-formulario col-lg-5 col-md-12 mb-4">
                                        <label for="grado">Grado a cursar</label>
                                        <select name="grado" id="grado" class="input-control col-md-12" required>
                                            <option value="" disabled="" selected="">Seleccione el
                                                grado</option>
                                            @foreach (\App\Models\GradoEstudiante::obtenerGrados() as $grado)
                                                <option value="{{ $grado }}">{{ $grado }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="grupo-formulario col-lg-5 col-md-12 mb-4">
                                        <label for="seccion">Sección</label>
                                        <select name="seccion" id="seccion" class="input-control col-md-12" required>
                                            <option value="Regular" selected="" disabled>Seleccione la
                                                sección</option>
                                            @foreach (\App\Models\GradoEstudiante::obtenerSecciones() as $seccion)
                                                <option value="{{ $seccion }}">{{ $seccion }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="row d-flex justify-content-center">
                                    <div class="grupo-formulario col-lg-5 col-md-12 mb-4">
                                        <label for="escolaridad">Escolaridad</label>
                                        <select name="escolaridad" id="escolaridad" class="input-control col-md-12" required>
                                            <option value="Regular" selected="" disabled>Seleccione la
                                                escolaridad</option>
                                            <option value="Regular">Regular</option>
                                            <option value="Repitiente">Repitiente</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-center mt-4">
                                    <button type="submit" class="btn btn-primary w-40">Guardar</button>
                                </div>


                            </form>
                        @endif

                    </div>


                    <div class="tab-pane fade" id="pills-informacion_adicional">
                        <form action="" id="actualizarDataAdicional">
                            @method('PUT')

                            <h3 class="titulo">Tallas de Ropa</h3>
                            <div class="row mb-5">
                                <div class="col-md-12 col-lg-6 d-flex align-items-center mb-3">
                                    <div class="input-group">
                                        <label class="input-group-text w-40 d-flex justify-content-center fw-medium"
                                            for="camisa">Camisa</label>
                                        <input type="text" class="form-control"
                                            value="{{ $estudianteTallas->camisa }}" id="camisa" required>
                                    </div>
                                </div>
                                <div class="col-md-12 col-lg-6 d-flex align-items-center mb-3">
                                    <div class="input-group">
                                        <label class="input-group-text w-40 d-flex justify-content-center fw-medium"
                                            for="pantalon">Pantalón</label>
                                        <input type="text" class="form-control"
                                            value="{{ $estudianteTallas->pantalon }}" id="pantalon" required>
                                    </div>
                                </div>
                                <div class="col-md-12 col-lg-6 d-flex align-items-center mb-3 mx-auto">
                                    <div class="input-group">
                                        <label class="input-group-text w-50 d-flex justify-content-center fw-medium"
                                            for="zapatos">Zapatos</label>
                                        <input type="text" class="form-control"
                                            value="{{ $estudianteTallas->zapatos }}" id="zapatos" required>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-center mt-4">
                                <button type="submit" class="btn btn-primary w-40">Guardar</button>
                            </div>

                        </form>
                    </div>


                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>
