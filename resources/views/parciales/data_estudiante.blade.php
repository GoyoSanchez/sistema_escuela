{{-- ==================================================================== --}}
{{-- PARCIAL: data_estudiante.blade.php                                  --}}
{{-- PROPÓSITO: Modal para editar los datos de un estudiante             --}}
{{-- REQUISITOS: Cédula tipo V/E + número 7-8 dígitos, sin spinner      --}}
{{-- CORREGIDO: Botón "Activar y Asignar Grado" funcional               --}}
{{-- ==================================================================== --}}

<div class="modal fade modal-lg" id="editarEstudianteModal" tabindex="-1" aria-labelledby="editarEstudianteModalLabel">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex flex-column align-items-center flex-grow-1">
                    <h5 class="modal-title text-center flex-grow-1 titulo mb-0 border-0">Editar Estudiante</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">

                {{-- Identificador para JavaScript --}}
                <div class="d-none" id="actualizarDataEstudiante"></div>
                
                {{-- Campo oculto con el ID del estudiante --}}
                <input type="number" class="d-none" value="{{ $estudiante->id_estudiante }}" id="id_estudiante">
                {{-- Campo oculto con la cédula del estudiante (necesario para activar) --}}
                <input type="hidden" id="cedula_estudiante" value="{{ $estudiante->cedula }}">

                {{-- Pestañas --}}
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
                    {{-- ==================== PESTAÑA INFORMACIÓN PERSONAL ==================== --}}
                    <div class="tab-pane fade show active" id="pills-informacion_personal">
                        <form action="" id="actualizarDataPersonal" enctype="multipart/form-data">
                            @method('PUT')
                            @csrf

                            <div class="row">
                                {{-- CÉDULA: tipo + número (7-8 dígitos, sin spinner) --}}
                                <div class="col-md-3">
                                    <label for="tipo_cedula">Tipo de cédula</label>
                                    <select name="tipo_cedula" id="tipo_cedula" class="form-control" required>
                                        <option value="" disabled>Seleccione</option>
                                        <option value="V" {{ substr($estudiante->cedula, 0, 1) == 'V' ? 'selected' : '' }}>V (Venezolano)</option>
                                        <option value="E" {{ substr($estudiante->cedula, 0, 1) == 'E' ? 'selected' : '' }}>E (Extranjero)</option>
                                    </select>
                                </div>
                                <div class="col-md-9">
                                    <label for="numero_cedula">Número de cédula (7 u 8 dígitos)</label>
                                    <input type="text" 
                                           name="numero_cedula" 
                                           id="numero_cedula"
                                           class="form-control" 
                                           value="{{ preg_replace('/[^0-9]/', '', $estudiante->cedula) }}"
                                           maxlength="8"
                                           inputmode="numeric"
                                           pattern="\d{7,8}"
                                           oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,8);"
                                           required>
                                    <small class="text-muted">Ejemplo: 1234567 (7 dígitos) o 12345678 (8 dígitos). Solo números.</small>
                                </div>
                            </div>

                            {{-- Nombres y Apellidos --}}
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <label for="nombres">Nombres</label>
                                    <input type="text" class="form-control" value="{{ $estudiante->nombres }}" id="nombres" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="apellidos">Apellidos</label>
                                    <input type="text" class="form-control" value="{{ $estudiante->apellidos }}" id="apellidos" required>
                                </div>
                            </div>

                            {{-- Género y Fecha de nacimiento --}}
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <label for="genero">Género</label>
                                    <select name="id_genero" id="genero" class="form-control" required>
                                        @foreach ($generos as $genero)
                                            <option value="{{ $genero->id_genero }}" {{ $genero->id_genero == $estudiante->id_genero ? 'selected' : '' }}>{{ $genero->genero }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="fecha_nacimiento">Fecha de Nacimiento</label>
                                    <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" value="{{ $estudiante->fecha_nacimiento }}" class="form-control" required>
                                </div>
                            </div>

                            {{-- Lugar de nacimiento --}}
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <label for="lugar_nacimiento">Lugar de Nacimiento</label>
                                    <textarea name="lugar_nacimiento" id="lugar_nacimiento" class="form-control" spellcheck="false" required>{{ $estudiante->lugar_nacimiento }}</textarea>
                                </div>
                            </div>

                            {{-- Foto --}}
                            <div class="row mt-3">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="foto_edit">Fotografía del estudiante</label>
                                        @if($estudiante->foto)
                                            <div class="mb-2">
                                                <img src="{{ asset('storage/'.$estudiante->foto) }}" alt="Foto actual" width="80" style="border-radius:50%;">
                                                <br>
                                                <small class="text-muted">Foto actual</small>
                                            </div>
                                        @endif
                                        <input type="file" name="foto" id="foto_edit" class="form-control-file" accept="image/*">
                                        <small class="text-muted">Formatos permitidos: JPG, PNG, GIF. Máximo 2MB. Dejar vacío para mantener la foto actual.</small>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-center mt-4">
                                <button type="submit" class="btn btn-primary w-40">Guardar</button>
                            </div>
                        </form>
                    </div>

                    {{-- ==================== PESTAÑA INFORMACIÓN DE ESTUDIO ==================== --}}
                    <div class="tab-pane fade" id="pills-informacion_estudio">
                        @if ($estudiante->activo == 1)
                            {{-- Estudiante ACTIVO: mostrar formulario de edición y botón Desincorporar --}}
                            <form action="" id="actualizarDataEstudio">
                                @method('PUT')
                                @csrf
                                <div class="row">
                                    <div class="col-md-12 col-lg-6 d-flex align-items-center mb-3">
                                        <div class="input-group">
                                            <label class="input-group-text w-40 d-flex justify-content-center fw-medium" for="grado">Grado</label>
                                            <select name="grado" id="grado" class="form-select" required>
                                                @foreach ($grados as $grado)
                                                    <option value="{{ $grado }}" {{ $grado == $gradoEstudiante->grado ? 'selected' : '' }}>{{ $grado }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-lg-6 d-flex align-items-center mb-3">
                                        <div class="input-group">
                                            <label class="input-group-text w-40 d-flex justify-content-center fw-medium" for="seccion">Sección</label>
                                            <select name="seccion" id="seccion" class="form-select" required>
                                                @foreach ($secciones as $seccion)
                                                    <option value="{{ $seccion }}" {{ $seccion == $gradoEstudiante->seccion ? 'selected' : '' }}>{{ $seccion }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-lg-6 d-flex align-items-center mb-3 mx-auto">
                                        <div class="input-group">
                                            <label class="input-group-text w-50 d-flex justify-content-center fw-medium" for="escolaridad">Escolaridad</label>
                                            <select name="escolaridad" id="escolaridad" class="form-select" required>
                                                <option value="Regular" {{ $gradoEstudiante->escolaridad == 'Regular' ? 'selected' : '' }}>Regular</option>
                                                <option value="Repitiente" {{ $gradoEstudiante->escolaridad == 'Repitiente' ? 'selected' : '' }}>Repitiente</option>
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
                            {{-- Estudiante INACTIVO: mostrar botón para activar + formulario oculto --}}
                            <div class="d-flex justify-content-center mb-3">
                                <button type="button" class="btn btn-link text-dark fs-4" id="btnMostrarFormularioActivar">Activar y Asignar Grado</button>
                            </div>
                            <form id="formActivarEstudiante" class="d-none" method="POST" action="{{ route('estudiantes.asignar-grado') }}">
                                @csrf
                                <div class="row d-flex justify-content-around">
                                    <div class="grupo-formulario col-lg-5 col-md-12 mb-4">
                                        <label for="grado_activar">Grado a cursar</label>
                                        <select name="grado" id="grado_activar" class="input-control col-md-12" required>
                                            <option value="" disabled selected>Seleccione el grado</option>
                                            @foreach (\App\Models\GradoEstudiante::obtenerGrados() as $grado)
                                                <option value="{{ $grado }}">{{ $grado }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="grupo-formulario col-lg-5 col-md-12 mb-4">
                                        <label for="seccion_activar">Sección</label>
                                        <select name="seccion" id="seccion_activar" class="input-control col-md-12" required>
                                            <option value="" disabled selected>Seleccione la sección</option>
                                            @foreach (\App\Models\GradoEstudiante::obtenerSecciones() as $seccion)
                                                <option value="{{ $seccion }}">{{ $seccion }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="row d-flex justify-content-center">
                                    <div class="grupo-formulario col-lg-5 col-md-12 mb-4">
                                        <label for="escolaridad_activar">Escolaridad</label>
                                        <select name="escolaridad" id="escolaridad_activar" class="input-control col-md-12" required>
                                            <option value="" disabled selected>Seleccione la escolaridad</option>
                                            <option value="Regular">Regular</option>
                                            <option value="Repitiente">Repitiente</option>
                                        </select>
                                    </div>
                                </div>
                                <input type="hidden" name="cedula" value="{{ $estudiante->cedula }}">
                                <div class="d-flex justify-content-center mt-4">
                                    <button type="submit" class="btn btn-success w-40">Activar y Guardar</button>
                                </div>
                            </form>
                        @endif
                    </div>

                    {{-- ==================== PESTAÑA INFORMACIÓN ADICIONAL (TALLAS) ==================== --}}
                    <div class="tab-pane fade" id="pills-informacion_adicional">
                        <form action="" id="actualizarDataAdicional">
                            @method('PUT')
                            @csrf
                            <h3 class="titulo">Tallas de Ropa</h3>
                            <div class="row mb-5">
                                <div class="col-md-12 col-lg-6 d-flex align-items-center mb-3">
                                    <div class="input-group">
                                        <label class="input-group-text w-40 d-flex justify-content-center fw-medium" for="camisa">Camisa</label>
                                        <input type="text" class="form-control" value="{{ $estudianteTallas->camisa }}" id="camisa" required>
                                    </div>
                                </div>
                                <div class="col-md-12 col-lg-6 d-flex align-items-center mb-3">
                                    <div class="input-group">
                                        <label class="input-group-text w-40 d-flex justify-content-center fw-medium" for="pantalon">Pantalón</label>
                                        <input type="text" class="form-control" value="{{ $estudianteTallas->pantalon }}" id="pantalon" required>
                                    </div>
                                </div>
                                <div class="col-md-12 col-lg-6 d-flex align-items-center mb-3 mx-auto">
                                    <div class="input-group">
                                        <label class="input-group-text w-50 d-flex justify-content-center fw-medium" for="zapatos">Zapatos</label>
                                        <input type="text" class="form-control" value="{{ $estudianteTallas->zapatos }}" id="zapatos" required>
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

<script>
    // ==========================================================
    // FUNCIÓN PARA DESINCORPORAR ESTUDIANTE
    // ==========================================================
    function desincorporarEstudiante() {
        const cedula = document.getElementById('cedula_estudiante')?.value;
        const idEstudiante = document.getElementById('id_estudiante')?.value;
        
        if (!cedula && !idEstudiante) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'No se pudo identificar al estudiante.'
            });
            return;
        }
        
        Swal.fire({
            title: '¿Estás seguro?',
            text: "El estudiante quedará inactivo. Podrá reactivarse asignándole un grado nuevamente.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Sí, desincorporar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('estudiantes.desincorporar') }}",
                    type: 'DELETE',
                    data: {
                        cedula: cedula,
                        id_estudiante: idEstudiante,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Desincorporado',
                                text: response.mensaje,
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.mensaje || 'Ocurrió un error'
                            });
                        }
                    },
                    error: function(xhr) {
                        let errorMsg = 'Ha ocurrido un error inesperado';
                        if (xhr.responseJSON && xhr.responseJSON.mensaje) {
                            errorMsg = xhr.responseJSON.mensaje;
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: errorMsg
                        });
                    }
                });
            }
        });
    }

    // ==========================================================
    // MOSTRAR/OCULTAR FORMULARIO DE ACTIVACIÓN (estudiante inactivo)
    // ==========================================================
    document.getElementById('btnMostrarFormularioActivar')?.addEventListener('click', function() {
        const form = document.getElementById('formActivarEstudiante');
        if (form) {
            form.classList.toggle('d-none');
        }
    });

    // ==========================================================
    // ENVÍO DEL FORMULARIO DE ACTIVACIÓN POR AJAX
    // ==========================================================
    document.getElementById('formActivarEstudiante')?.addEventListener('submit', function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
        
        $.ajax({
            url: this.action,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Activado',
                        text: response.mensaje,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.mensaje || 'No se pudo activar el estudiante'
                    });
                }
            },
            error: function(xhr) {
                let errorMsg = 'Error al activar estudiante';
                if (xhr.responseJSON && xhr.responseJSON.mensaje) {
                    errorMsg = xhr.responseJSON.mensaje;
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: errorMsg
                });
            }
        });
    });
</script>