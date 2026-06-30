{{-- ========================================================== --}}
{{-- VISTA: personal/edit.blade.php                           --}}
{{-- PROPÓSITO: Editar datos de personal (trabajador)          --}}
{{-- CORREGIDO: Cargo Directivo, manejo de estado,            --}}
{{--            desactivar no cambia el cargo.                --}}
{{-- ========================================================== --}}

<x-header />

<x-dashboard>
    <x-slot name="seccion">{{ $seccion ?? 'personal' }}</x-slot>
    <x-slot name="vistaActiva">{{ $vistaActiva ?? 'personal' }}</x-slot>
</x-dashboard>

<x-titulos>
    <x-slot name="titulo">Editar personal</x-slot>
    <x-slot name="modulo">Personal / Editar Personal</x-slot>
</x-titulos>

<div class="contenedor">
    <div class="main">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('personal.update', $personal->id) }}" method="POST" enctype="multipart/form-data" id="editarPersonalForm">
            @csrf
            @method('PUT')

            {{-- ========== CÉDULA ========== --}}
            <div class="row">
                <div class="col-md-3">
                    <label for="tipo_cedula">Tipo de cédula</label>
                    <select name="tipo_cedula" id="tipo_cedula" class="form-control" required>
                        <option value="V" {{ $personal->tipo_cedula == 'V' ? 'selected' : '' }}>V (Venezolano)</option>
                        <option value="E" {{ $personal->tipo_cedula == 'E' ? 'selected' : '' }}>E (Extranjero)</option>
                    </select>
                </div>
                <div class="col-md-9">
                    <label for="numero_cedula">Número de cédula (7 u 8 dígitos)</label>
                    <input type="text" 
                           name="numero_cedula" 
                           id="numero_cedula"
                           class="form-control" 
                           value="{{ $personal->numero_cedula }}"
                           maxlength="8"
                           inputmode="numeric"
                           pattern="\d{7,8}"
                           oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,8);"
                           required>
                    <small class="text-muted">Ejemplo: 1234567 (7 dígitos) o 12345678 (8 dígitos). Solo números.</small>
                </div>
            </div>

            {{-- ========== DATOS PERSONALES ========== --}}
            <div class="form-group mt-3">
                <label>Nombres</label>
                <input type="text" name="nombres" value="{{ $personal->nombres }}" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Apellidos</label>
                <input type="text" name="apellidos" value="{{ $personal->apellidos }}" class="form-control" required>
            </div>

            {{-- ========== TIPO DE PERSONAL ========== --}}
            <div class="form-group">
                <label for="tipo_personal">Tipo de personal</label>
                <select name="tipo_personal" id="tipo_personal" class="form-control" required>
                    <option value="Obrero" {{ $personal->cargo == 'Obrero' ? 'selected' : '' }}>Obrero</option>
                    <option value="Empleado" {{ in_array($personal->cargo, ['Directivo', 'Administrativo', 'Docente']) ? 'selected' : '' }}>Empleado</option>
                </select>
            </div>

            {{-- ========== CARGO (solo para empleados) ========== --}}
            <div class="form-group" id="cargo_empleado_div" style="{{ in_array($personal->cargo, ['Directivo', 'Administrativo', 'Docente']) ? '' : 'display: none;' }}">
                <label for="cargo_empleado">Cargo (solo para empleados)</label>
                <select name="cargo_empleado" id="cargo_empleado" class="form-control" {{ in_array($personal->cargo, ['Directivo', 'Administrativo', 'Docente']) ? 'required' : '' }}>
                    <option value="" disabled>Seleccione el cargo</option>
                    <option value="Directivo" {{ $personal->cargo == 'Directivo' ? 'selected' : '' }}>Directivo</option>
                    <option value="Administrativo" {{ $personal->cargo == 'Administrativo' ? 'selected' : '' }}>Administrativo</option>
                    <option value="Docente" {{ $personal->cargo == 'Docente' ? 'selected' : '' }}>Docente</option>
                </select>
            </div>

            {{-- ========== CÓDIGO DE TRABAJADOR ========== --}}
            <div class="form-group">
                <label>Código de trabajador</label>
                <input type="text" name="codigo_trabajador" value="{{ $personal->codigo_trabajador }}" class="form-control">
            </div>

            <div class="form-group">
                <label>Fecha de ingreso</label>
                <input type="date" name="fecha_ingreso" value="{{ $personal->fecha_ingreso }}" class="form-control">
            </div>

            {{-- ========== FOTO ========== --}}
            <div class="form-group mt-3">
                <label>Foto actual</label><br>
                @if($personal->foto)
                    <img src="{{ asset('storage/'.$personal->foto) }}" width="80" class="mb-2"><br>
                @endif
                <input type="file" name="foto" class="form-control-file" accept="image/*">
                <small class="text-muted">Dejar vacío para mantener la foto actual.</small>
            </div>

            {{-- ========== UBICACIÓN GEOGRÁFICA ========== --}}
            <div class="row mt-3">
                <div class="col-md-4">
                    <label for="id_estado">Estado</label>
                    <select name="id_estado" id="id_estado" class="form-control">
                        <option value="">Seleccione un estado</option>
                        @foreach($estados as $estado)
                            <option value="{{ $estado->id_estado }}" {{ $personal->id_estado == $estado->id_estado ? 'selected' : '' }}>
                                {{ $estado->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="id_municipio">Municipio</label>
                    <select name="id_municipio" id="id_municipio" class="form-control" {{ $municipios->isEmpty() ? 'disabled' : '' }}>
                        <option value="">Seleccione un municipio</option>
                        @foreach($municipios as $municipio)
                            <option value="{{ $municipio->id_municipio }}" {{ $personal->id_municipio == $municipio->id_municipio ? 'selected' : '' }}>
                                {{ $municipio->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="id_parroquia">Parroquia</label>
                    <select name="id_parroquia" id="id_parroquia" class="form-control" {{ $parroquias->isEmpty() ? 'disabled' : '' }}>
                        <option value="">Seleccione una parroquia</option>
                        @foreach($parroquias as $parroquia)
                            <option value="{{ $parroquia->id_parroquia }}" {{ $personal->id_parroquia == $parroquia->id_parroquia ? 'selected' : '' }}>
                                {{ $parroquia->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- ========================================== --}}
            {{-- SECCIÓN DE ESTADO (ACTIVO/INACTIVO)       --}}
            {{-- ========================================== --}}
            <div class="card mt-4">
                <div class="card-header bg-light">
                    <strong>Estado del Personal</strong>
                </div>
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <p class="mb-0">Estado actual: 
                                <span class="badge {{ $personal->estado_badge }} fs-6">
                                    {{ $personal->estado_activo }}
                                </span>
                            </p>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <button type="button" 
                                    class="btn {{ $personal->activo ? 'btn-danger' : 'btn-success' }} cambiar-estado"
                                    data-id="{{ $personal->id }}"
                                    data-activo="{{ $personal->activo }}">
                                {{ $personal->activo ? 'Desactivar Personal' : 'Activar Personal' }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-center mt-4">
                <button type="submit" class="btn btn-primary w-40">Actualizar Datos</button>
                <a href="{{ route('personal.index') }}" class="btn btn-secondary w-40 ms-2">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Mostrar/ocultar select de cargo según tipo de personal
    function toggleCargo() {
        let tipo = $('#tipo_personal').val();
        if (tipo === 'Empleado') {
            $('#cargo_empleado_div').show();
            $('#cargo_empleado').prop('required', true);
        } else {
            $('#cargo_empleado_div').hide();
            $('#cargo_empleado').prop('required', false);
            $('#cargo_empleado').val('');  // Limpiar valor cuando es obrero
        }
    }

    $('#tipo_personal').change(toggleCargo);
    toggleCargo();  // ejecutar al cargar

    // Selectores anidados para ubicación
    $('#id_estado').change(function() {
        let idEstado = $(this).val();
        if (idEstado) {
            $('#id_municipio').prop('disabled', false).html('<option value="">Cargando municipios...</option>');
            $('#id_parroquia').prop('disabled', true).html('<option value="">Primero seleccione un municipio</option>');
            $.get('/get-municipios/' + idEstado, function(data) {
                let opts = '<option value="">Seleccione un municipio</option>';
                $.each(data, function(i, m) {
                    opts += `<option value="${m.id_municipio}">${m.nombre}</option>`;
                });
                $('#id_municipio').html(opts);
                let municipioActual = '{{ $personal->id_municipio }}';
                if (municipioActual) {
                    $('#id_municipio').val(municipioActual).trigger('change');
                }
            }).fail(function() {
                alert('Error al cargar municipios');
                $('#id_municipio').html('<option value="">Error, intente de nuevo</option>');
            });
        } else {
            $('#id_municipio').prop('disabled', true).html('<option value="">Primero seleccione un estado</option>');
            $('#id_parroquia').prop('disabled', true).html('<option value="">Primero seleccione un municipio</option>');
        }
    });

    $('#id_municipio').change(function() {
        let idMunicipio = $(this).val();
        if (idMunicipio) {
            $('#id_parroquia').prop('disabled', false).html('<option value="">Cargando parroquias...</option>');
            $.get('/get-parroquias/' + idMunicipio, function(data) {
                let opts = '<option value="">Seleccione una parroquia</option>';
                $.each(data, function(i, p) {
                    opts += `<option value="${p.id_parroquia}">${p.nombre}</option>`;
                });
                $('#id_parroquia').html(opts);
                let parroquiaActual = '{{ $personal->id_parroquia }}';
                if (parroquiaActual) {
                    $('#id_parroquia').val(parroquiaActual);
                }
            }).fail(function() {
                alert('Error al cargar parroquias');
                $('#id_parroquia').html('<option value="">Error, intente de nuevo</option>');
            });
        } else {
            $('#id_parroquia').prop('disabled', true).html('<option value="">Primero seleccione un municipio</option>');
        }
    });

    // Cargar municipios si ya hay estado seleccionado (en edición)
    let estadoActual = $('#id_estado').val();
    if (estadoActual) {
        $('#id_estado').trigger('change');
    }
});
</script>

<x-footer>
    <x-slot name="scripts">
        <script src="{{ asset('js/personal.js') }}"></script>
    </x-slot>
</x-footer>