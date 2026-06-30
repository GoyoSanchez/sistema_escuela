{{-- ========================================================= --}}
{{-- VISTA: representantes/crear_representante.blade.php     --}}
{{-- PROPÓSITO: Formulario de registro de representante       --}}
{{-- Nacionalidad se asigna automáticamente según el tipo V/E --}}
{{-- ========================================================= --}}

<x-header />

<x-dashboard>
    <x-slot name="seccion">{{ $seccion }}</x-slot>
    <x-slot name="vistaActiva">{{ $vistaActiva }}</x-slot>
</x-dashboard>

<x-titulos>
    <x-slot name="titulo">Registro de Representante</x-slot>
    <x-slot name="modulo">Representantes / Registrar Representante</x-slot>
</x-titulos>

<div class="contenedor">
    <div class="main">
        <form action="{{ route('representantes.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Mostrar errores de validación --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- CÉDULA: tipo + número --}}
            <div class="row mb-4">
                <div class="col-md-3">
                    <label for="tipo_cedula">Tipo de cédula</label>
                    <select name="tipo_cedula" id="tipo_cedula" class="input-control" required>
                        <option value="" disabled selected>Seleccione</option>
                        <option value="V">V (Venezolano)</option>
                        <option value="E">E (Extranjero)</option>
                    </select>
                </div>
                <div class="col-md-9">
                    <label for="numero_cedula">Número de cédula (7 u 8 dígitos)</label>
                    <input type="text" 
                           name="numero_cedula" 
                           id="numero_cedula" 
                           class="input-control" 
                           placeholder="Ej: 1234567 o 12345678"
                           maxlength="8"
                           inputmode="numeric"
                           pattern="\d{7,8}"
                           oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,8);"
                           value="{{ old('numero_cedula') }}"
                           required>
                    <small class="text-muted">Ejemplo: 1234567 (7 dígitos) o 12345678 (8 dígitos). Solo números.</small>
                </div>
            </div>

            {{-- DATOS PERSONALES (género, fecha, lugar de nacimiento) --}}
            <div class="row mb-4">
                <div class="col-md-4">
                    <label for="id_genero">Género</label>
                    <select name="id_genero" id="id_genero" class="input-control" required>
                        <option value="" disabled selected>Seleccione</option>
                        @foreach ($generos as $genero)
                            <option value="{{ $genero->id_genero }}" {{ old('id_genero') == $genero->id_genero ? 'selected' : '' }}>{{ $genero->genero }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="fecha_nacimiento">Fecha de nacimiento</label>
                    <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" class="input-control" value="{{ old('fecha_nacimiento') }}" required>
                </div>
                <div class="col-md-4">
                    <label for="lugar_nacimiento">Lugar de nacimiento</label>
                    <input type="text" name="lugar_nacimiento" id="lugar_nacimiento" class="input-control" value="{{ old('lugar_nacimiento') }}" required>
                </div>
            </div>

            {{-- Nombres y apellidos --}}
            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="nombres">Nombres</label>
                    <input type="text" name="nombres" id="nombres" class="input-control" value="{{ old('nombres') }}" required>
                </div>
                <div class="col-md-6">
                    <label for="apellidos">Apellidos</label>
                    <input type="text" name="apellidos" id="apellidos" class="input-control" value="{{ old('apellidos') }}" required>
                </div>
            </div>

            {{-- CORREO Y TELÉFONO --}}
            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="correo">Correo electrónico</label>
                    <input type="email" name="correo" id="correo" class="form-control" value="{{ old('correo') }}" required>
                </div>
                <div class="col-md-6">
                    <label for="telefono">Teléfono</label>
                    <input type="text" name="telefono" id="telefono" class="form-control" placeholder="Ej: 04121234567" value="{{ old('telefono') }}" required>
                </div>
            </div>

            {{-- Foto opcional --}}
            <div class="form-group mb-4">
                <label for="foto">Fotografía (opcional)</label>
                <input type="file" name="foto" class="form-control-file" accept="image/*">
                <small class="text-muted">Formatos permitidos: JPG, PNG, GIF. Máximo 2MB.</small>
            </div>

            <div class="d-flex justify-content-center">
                <button type="submit" class="boton w-35">Registrar Representante</button>
            </div>
        </form>
    </div>
</div>

<x-footer>
    <x-slot name="scripts">
        <script src="{{ $scripts }}"></script>
    </x-slot>
</x-footer>