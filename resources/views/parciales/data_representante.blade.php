<div class="modal fade modal-lg" id="editarRepresentanteModal" tabindex="-1" aria-labelledby="editarRepresentanteModalLabel">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex flex-column align-items-center flex-grow-1">
                    <h5 class="modal-title text-center flex-grow-1 titulo mb-0 border-0">Editar Representante</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                <!--Icono X -->
            </div>
            <div class="modal-body">

                {{-- div para diferenciar este archivo en el javascript --}}
                <div class="d-none" id="actualizarDataRepresentante"></div>

                <input type="number" class="d-none" value="{{$representante->id_representante}}" id="id_representante">

                <ul class="nav nav-tabs mb-4" id="pills">
                    <li class="nav-item">
                        <button class="nav-link active" id="pills-informacion_personal-tab" data-bs-toggle="pill"
                            data-bs-target="#pills-informacion_personal" type="button">Información Personal</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="pills-informacion_adicional-tab" data-bs-toggle="pill"
                            data-bs-target="#pills-informacion_adicional" type="button">Información Adicional</button>
                    </li>
                </ul>
                <div class="tab-content" id="pills-tabContent">
                    <div class="tab-pane active fade show" id="pills-informacion_personal">
                        <form action="" id="actualizarDataPersonal">
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-12 col-lg-6 d-flex align-items-center mb-3">
                                    <div class="input-group">
                                        <label class="input-group-text w-40 d-flex justify-content-center fw-medium" for="nacionalidad">Nacionalidad</label>
                                        <select name="nacionalidad" id="nacionalidad" class="form-select" required>
                                            @foreach ($nacionalidades as $nacionalidad)
                                                <option value="{{$nacionalidad->id_nacionalidad}}" {{$nacionalidad->id_nacionalidad == $representante->id_nacionalidad ? "selected" : ""}}>{{$nacionalidad->nacionalidad}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12 col-lg-6 d-flex align-items-center mb-3">
                                    <div class="input-group">
                                        <label class="input-group-text w-40 d-flex justify-content-center fw-medium"
                                            for="cedula">Cédula</label>
                                        <input type="text" class="form-control" value="{{ $representante->cedula }}"
                                            id="cedula" required>
                                    </div>
                                </div>
                                <div class="col-md-12 col-lg-6 d-flex align-items-center mb-3">
                                    <div class="input-group">
                                        <label class="input-group-text w-40 d-flex justify-content-center fw-medium"
                                            for="nombres">Nombres</label>
                                        <input type="text" class="form-control" value="{{ $representante->nombres }}"
                                            id="nombres" required>
                                    </div>
                                </div>
                                <div class="col-md-12 col-lg-6 d-flex align-items-center mb-3">
                                    <div class="input-group">
                                        <label class="input-group-text w-40 d-flex justify-content-center fw-medium"
                                            for="apellidos">Apellidos</label>
                                        <input type="text" class="form-control" value="{{ $representante->apellidos }}"
                                            id="apellidos" required>
                                    </div>
                                </div>
                                <div class="col-md-12 col-lg-6 d-flex align-items-center mb-3">
                                    <div class="input-group">
                                        <label class="input-group-text w-40 d-flex justify-content-center fw-medium"
                                            for="edad">Edad</label>
                                        <input type="text" class="form-control" value="{{ $representante->edad }}"
                                            id="edad" required>
                                    </div>
                                </div>
                                <div class="col-md-12 col-lg-6 d-flex align-items-center mb-3">
                                    <div class="input-group">
                                        <label class="input-group-text w-40 d-flex justify-content-center fw-medium"
                                        for="genero">Genero</label>
                                        <select name="genero" id="genero" class="form-select" required>
                                            @foreach ($generos as $genero)
                                                <option value="{{$genero->id_genero}}" {{$genero->id_genero == $representante->id_genero ? "selected" : ""}}>{{$genero->genero}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12 col-lg-6 d-flex align-items-center mb-3">
                                    <div class="input-group">
                                        <label class="input-group-text w-40 d-flex justify-content-center fw-medium"
                                            for="fecha_nacimiento">Fecha de <br>Nacimiento</label>
                                        <input type="date" name="fecha_nacimiento" id="fecha_nacimiento"
                                            value="{{ $representante->fecha_nacimiento }}" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-12 col-lg-6 d-flex align-items-center mb-3">
                                    <div class="input-group">
                                        <label class="input-group-text w-40 d-flex justify-content-center fw-medium"
                                            for="lugar_nacimiento">Lugar de <br>Nacimiento</label>
                                        <textarea name="lugar_nacimiento" id="lugar_nacimiento" class="form-control" spellcheck="false" required>{{ $representante->lugar_nacimiento }}</textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-center mt-4">
                                <button type="submit" class="btn btn-primary w-40">Guardar</button>
                            </div>

                        </form>
                    </div>


                    <div class="tab-pane fade show" id="pills-informacion_adicional">
                        <form action="" id="actualizarDataAdicional">
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-10 col-12 mx-auto d-flex align-items-center mb-3">
                                    <div class="input-group">
                                        <label class="input-group-text w-40 d-flex justify-content-center fw-medium"
                                            for="correo">Correo</label>
                                        <input type="text" class="form-control" value="{{ $representante->correo }}"
                                            id="correo" required>
                                    </div>
                                </div>
                                <div class="col-md-10 col-12 mx-auto d-flex align-items-center mb-3">
                                    <div class="input-group">
                                        <label class="input-group-text w-40 d-flex justify-content-center fw-medium"
                                            for="telefono">Teléfono</label>
                                        <input type="text" class="form-control" value="{{ $representante->telefono }}"
                                            id="telefono" required>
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
