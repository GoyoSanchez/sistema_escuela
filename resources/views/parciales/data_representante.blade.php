{{-- ========================================================== --}}
{{-- PARCIAL: data_representante.blade.php                     --}}
{{-- PROPÓSITO: Modal para editar los datos de un representante --}}
{{-- REQUISITOS: Cédula separada en tipo (V/E) + número (7-8)  --}}
{{-- SE ELIMINA NACIONALIDAD (redundante)                     --}}
{{-- ========================================================== --}}

<div class="modal fade modal-lg" id="editarRepresentanteModal" tabindex="-1" aria-labelledby="editarRepresentanteModalLabel">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex flex-column align-items-center flex-grow-1">
                    <h5 class="modal-title text-center flex-grow-1 titulo mb-0 border-0">Editar Representante</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">

                {{-- Identificador para JavaScript --}}
                <div class="d-none" id="actualizarDataRepresentante"></div>
                {{-- Campo oculto con el ID del representante --}}
                <input type="number" class="d-none" value="{{ $representante->id_representante }}" id="id_representante">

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
                    {{-- ==================== PESTAÑA INFORMACIÓN PERSONAL ==================== --}}
                    <div class="tab-pane active fade show" id="pills-informacion_personal">
                        <form action="{{ route('representantes.actualizar_info_personal', $representante->id_representante) }}" id="actualizarDataPersonal" method="POST">
                            @csrf
                            @method('PUT')
                            <!-- campos -->
                        </form>
                            {{-- DATOS PERSONALES --}}
                            <div class="row">
                                <div class="col-md-12 col-lg-6 d-flex align-items-center mb-3">
                                    <div class="input-group">
                                        <label class="input-group-text w-40 d-flex justify-content-center fw-medium" for="nombres">Nombres</label>
                                        <input type="text" class="form-control" value="{{ $representante->nombres }}" id="nombres" required>
                                    </div>
                                </div>
                                <div class="col-md-12 col-lg-6 d-flex align-items-center mb-3">
                                    <div class="input-group">
                                        <label class="input-group-text w-40 d-flex justify-content-center fw-medium" for="apellidos">Apellidos</label>
                                        <input type="text" class="form-control" value="{{ $representante->apellidos }}" id="apellidos" required>
                                    </div>
                                </div>
                                <div class="col-md-12 col-lg-6 d-flex align-items-center mb-3">
                                    <div class="input-group">
                                        <label class="input-group-text w-40 d-flex justify-content-center fw-medium" for="id_genero">Género</label>
                                        <select name="id_genero" id="id_genero" class="form-select" required>
                                            @foreach ($generos as $genero)
                                                <option value="{{ $genero->id_genero }}" {{ $genero->id_genero == $representante->id_genero ? 'selected' : '' }}>{{ $genero->genero }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12 col-lg-6 d-flex align-items-center mb-3">
                                    <div class="input-group">
                                        <label class="input-group-text w-40 d-flex justify-content-center fw-medium" for="fecha_nacimiento">Fecha de Nacimiento</label>
                                        <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" value="{{ $representante->fecha_nacimiento }}" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-12 col-lg-12 d-flex align-items-center mb-3">
                                    <div class="input-group">
                                        <label class="input-group-text w-40 d-flex justify-content-center fw-medium" for="lugar_nacimiento">Lugar de Nacimiento</label>
                                        <textarea name="lugar_nacimiento" id="lugar_nacimiento" class="form-control" spellcheck="false" required>{{ $representante->lugar_nacimiento }}</textarea>
                                    </div>
                                </div>
                            </div>

                            {{-- ======================================================= --}}
                            {{-- CÉDULA SEPARADA: tipo (select) + número (input)          --}}
                            {{-- ======================================================= --}}
                            <div class="row mb-3">
                                <div class="col-md-3">
                                    <label for="tipo_cedula">Tipo de cédula</label>
                                    <select name="tipo_cedula" id="tipo_cedula" class="form-control" required>
                                        <option value="" disabled>Seleccione</option>
                                        <option value="V" {{ substr($representante->cedula, 0, 1) == 'V' ? 'selected' : '' }}>V (Venezolano)</option>
                                        <option value="E" {{ substr($representante->cedula, 0, 1) == 'E' ? 'selected' : '' }}>E (Extranjero)</option>
                                    </select>
                                </div>
                                <div class="col-md-9">
                                    <label for="numero_cedula">Número de cédula (7 u 8 dígitos)</label>
                                    <input type="text" 
                                           name="numero_cedula" 
                                           id="numero_cedula"
                                           class="form-control" 
                                           value="{{ preg_replace('/[^0-9]/', '', $representante->cedula) }}"
                                           maxlength="8"
                                           inputmode="numeric"
                                           pattern="\d{7,8}"
                                           oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,8);"
                                           required>
                                    <small class="text-muted">Ejemplo: 1234567 (7 dígitos) o 12345678 (8 dígitos). Solo números.</small>
                                </div>
                            </div>

                            <div class="d-flex justify-content-center mt-4">
                                <button type="submit" class="btn btn-primary w-40">Guardar</button>
                            </div>
                        </form>
                    </div>

                    {{-- ==================== PESTAÑA INFORMACIÓN ADICIONAL ==================== --}}
                    <div class="tab-pane fade show" id="pills-informacion_adicional">
                        <form action="" id="actualizarDataAdicional">
                            @method('PUT')
                            @csrf
                            <div class="row">
                                <div class="col-md-10 col-12 mx-auto d-flex align-items-center mb-3">
                                    <div class="input-group">
                                        <label class="input-group-text w-40 d-flex justify-content-center fw-medium" for="correo">Correo</label>
                                        <input type="email" class="form-control" value="{{ $representante->correo }}" id="correo" required>
                                    </div>
                                </div>
                                <div class="col-md-10 col-12 mx-auto d-flex align-items-center mb-3">
                                    <div class="input-group">
                                        <label class="input-group-text w-40 d-flex justify-content-center fw-medium" for="telefono">Teléfono</label>
                                        <input type="text" class="form-control" value="{{ $representante->telefono }}" id="telefono" required>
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