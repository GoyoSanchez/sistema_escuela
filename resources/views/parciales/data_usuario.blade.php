{{-- ==================================================================== --}}
{{-- PARCIAL: data_usuario.blade.php (o donde esté el modal)             --}}
{{-- PROPÓSITO: Modal para editar los datos de un usuario                --}}
{{-- REQUISITOS: Cédula de 7 u 8 dígitos, solo números, sin spinner      --}}
{{-- ==================================================================== --}}

<div class="modal fade modal-lg" id="editarUsuarioModal" tabindex="-1" aria-labelledby="editarUsuarioModalLabel">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex flex-column align-items-center flex-grow-1">
                    <h5 class="modal-title text-center flex-grow-1 titulo mb-0 border-0">Editar Usuario</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                {{-- Identificador para JavaScript --}}
                <div class="d-none" id="actualizarDataUsuario"></div>

                {{-- Campos ocultos con los valores actuales (para comparar cambios) --}}
                <input type="text" class="d-none" value="{{ $user->cedula }}" id="cedula_actual">
                <input type="text" class="d-none" value="{{ $user->name }}" id="nombre_actual">

                <ul class="nav nav-tabs mb-4" id="pills">
                    <li class="nav-item">
                        <button class="nav-link active" id="pills-info-tab" data-bs-toggle="pill" data-bs-target="#pills-info" type="button">Información del Usuario</button>
                    </li>
                </ul>

                <div class="tab-content" id="pills-tabContent">
                    <div class="tab-pane fade show active" id="pills-info">
                        {{-- Formulario de edición --}}
                        <form id="actualizarUsuarioForm">
                            @method('PUT')
                            @csrf  {{-- Importante: token CSRF para seguridad --}}

                            <div class="row">
                                <div class="col-12 d-flex align-items-center mb-3">
                                    <div class="input-group">
                                        <label class="input-group-text w-40 d-flex justify-content-center fw-medium" for="cedula">Cédula (7 u 8 dígitos, solo números)</label>
                                        {{-- =============================================================== --}}
                                        {{-- CAMPO CÉDULA: type="text" evita spinner, maxlength="8" controla longitud --}}
                                        {{-- oninput limpia no numéricos y limita a 8 caracteres              --}}
                                        {{-- pattern="\d{7,8}" valida 7 u 8 dígitos en el navegador           --}}
                                        {{-- =============================================================== --}}
                                        <input type="text" 
                                               class="form-control" 
                                               id="cedula" 
                                               name="cedula"
                                               value="{{ $user->cedula }}"
                                               maxlength="8"
                                               inputmode="numeric"
                                               pattern="\d{7,8}"
                                               oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,8);"
                                               required>
                                        <small class="text-muted">Ejemplo: 1234567 (7 dígitos) o 12345678 (8 dígitos). Solo números.</small>
                                    </div>
                                </div>
                                <div class="col-12 d-flex align-items-center mb-3">
                                    <div class="input-group">
                                        <label class="input-group-text w-40 d-flex justify-content-center fw-medium" for="nombre">Nombre Completo</label>
                                        <input type="text" class="form-control" id="nombre" name="nombre" value="{{ $user->name }}" required>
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