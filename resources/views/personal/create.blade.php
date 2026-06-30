{{-- ========================================================== --}}
{{-- VISTA: personal/create.blade.php                          --}}
{{-- PROPÓSITO: Formulario de registro de personal             --}}
{{-- REQUISITOS: Cédula 7-8 dígitos, tipo V/E, sin spinner    --}}
{{-- ORDEN: Foto al final (debajo de ubicación geográfica)    --}}
{{-- ========================================================== --}}

<x-header />

<x-dashboard>
    <x-slot name="seccion"></x-slot>
    <x-slot name="vistaActiva">{{ $vistaActiva ?? 'personal' }}</x-slot>
</x-dashboard>

<x-titulos>
    <x-slot name="titulo">Registrar personal</x-slot>
    <x-slot name="modulo"></x-slot>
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

        <form action="{{ route('personal.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- ========== CÉDULA ========== --}}
            <div class="row">
                <div class="col-md-3">
                    <label for="tipo_cedula">Tipo de cédula</label>
                    <select name="tipo_cedula" id="tipo_cedula" class="form-control" required>
                        <option value="" disabled selected>Seleccione</option>
                        <option value="V">V (Venezolano)</option>
                        <option value="E">E (Extranjero)</option>
                    </select>
                </div>
                <div class="col-md-9">
                    <label for="numero_cedula">Número de cédula (7 u 8 dígitos, solo números)</label>
                    <input type="text" 
                           name="numero_cedula" 
                           id="numero_cedula" 
                           class="form-control" 
                           placeholder="Ej: 1234567 o 12345678"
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
                <input type="text" name="nombres" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Apellidos</label>
                <input type="text" name="apellidos" class="form-control" required>
            </div>

            {{-- ========== TIPO DE PERSONAL (obrero / empleado) ========== --}}
            <div class="form-group">
                <label for="tipo_personal">Tipo de personal</label>
                <select name="tipo_personal" id="tipo_personal" class="form-control" required>
                    <option value="" disabled selected>Seleccione el tipo</option>
                    <option value="Obrero">Obrero</option>
                    <option value="Empleado">Empleado</option>
                </select>
            </div>

            {{-- ========== CARGO (solo para empleados, se muestra dinámicamente) ========== --}}
            <div class="form-group" id="cargo_empleado_div" style="display: none;">
                <label for="cargo_empleado">Cargo (solo para empleados)</label>
                <select name="cargo_empleado" id="cargo_empleado" class="form-control">
                    <option value="" disabled selected>Seleccione el cargo</option>
                    <option value="Directivo">Directivo</option>
                    <option value="Administrativo">Administrativo</option>
                    <option value="Docente">Docente</option>
                </select>
            </div>

            {{-- ========== CÓDIGO DE TRABAJADOR ========== --}}
            <div class="form-group">
                <label>Código de trabajador</label>
                <input type="text" name="codigo_trabajador" class="form-control" placeholder="Ej: EMP-001">
            </div>

            {{-- ========== FECHA DE INGRESO ========== --}}
            <div class="form-group">
                <label>Fecha de ingreso</label>
                <input type="date" name="fecha_ingreso" class="form-control">
            </div>

            {{-- ========== UBICACIÓN GEOGRÁFICA (estado, municipio, parroquia) ========== --}}
            <div class="row mt-3">
                <div class="col-md-4">
                    <label for="id_estado">Estado</label>
                    <select name="id_estado" id="id_estado" class="form-control">
                        <option value="">Seleccione un estado</option>
                        @foreach($estados as $estado)
                            <option value="{{ $estado->id_estado }}">{{ $estado->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="id_municipio">Municipio</label>
                    <select name="id_municipio" id="id_municipio" class="form-control" disabled>
                        <option value="">Primero seleccione un estado</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="id_parroquia">Parroquia</label>
                    <select name="id_parroquia" id="id_parroquia" class="form-control" disabled>
                        <option value="">Primero seleccione un municipio</option>
                    </select>
                </div>
            </div>

            {{-- ========== FOTO (al final, después de la dirección) ========== --}}
            <div class="form-group mt-3">
                <label>Foto (opcional)</label>
                <input type="file" name="foto" class="form-control-file" accept="image/*">
                <small class="text-muted">Formatos permitidos: JPG, PNG, GIF. Máximo 2MB.</small>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-success">Guardar</button>
                <a href="{{ route('personal.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Mostrar/ocultar el select de cargo según el tipo de personal
    $('#tipo_personal').change(function() {
        if ($(this).val() === 'Empleado') {
            $('#cargo_empleado_div').show();
            $('#cargo_empleado').prop('required', true);
        } else {
            $('#cargo_empleado_div').hide();
            $('#cargo_empleado').prop('required', false);
            $('#cargo_empleado').val('');
        }
    });

    // ========== SELECTORES ANIDADOS (estado → municipio → parroquia) ==========
    $('#id_estado').change(function() {
        let idEstado = $(this).val();
        if (idEstado) {
            $('#id_municipio').prop('disabled', false).html('<option>Cargando...</option>');
            $('#id_parroquia').prop('disabled', true).html('<option>Primero seleccione municipio</option>');
            $.get('/get-municipios/' + idEstado, function(data) {
                let opts = '<option value="">Seleccione municipio</option>';
                $.each(data, (i, m) => {
                    opts += `<option value="${m.id_municipio}">${m.nombre}</option>`;
                });
                $('#id_municipio').html(opts);
            }).fail(function() {
                alert('Error al cargar municipios');
                $('#id_municipio').html('<option value="">Error, intente de nuevo</option>');
            });
        } else {
            $('#id_municipio, #id_parroquia').prop('disabled', true).html('<option>Seleccione estado primero</option>');
        }
    });

    $('#id_municipio').change(function() {
        let idMunicipio = $(this).val();
        if (idMunicipio) {
            $('#id_parroquia').prop('disabled', false).html('<option>Cargando...</option>');
            $.get('/get-parroquias/' + idMunicipio, function(data) {
                let opts = '<option value="">Seleccione parroquia</option>';
                $.each(data, (i, p) => {
                    opts += `<option value="${p.id}">${p.nombre}</option>`;
                });
                $('#id_parroquia').html(opts);
            }).fail(function() {
                alert('Error al cargar parroquias');
                $('#id_parroquia').html('<option value="">Error, intente de nuevo</option>');
            });
        } else {
            $('#id_parroquia').prop('disabled', true).html('<option>Seleccione municipio primero</option>');
        }
    });
});
</script>

<x-footer>
    <x-slot name="scripts"></x-slot>
</x-footer>