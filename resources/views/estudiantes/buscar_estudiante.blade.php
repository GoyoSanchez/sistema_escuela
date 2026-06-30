@extends('components.app')

@section('content')

<x-titulos>
    <x-slot name="titulo">Buscar Estudiante</x-slot>
    <x-slot name="modulo">Estudiantes / Buscar Estudiante</x-slot>
</x-titulos>

<div class="contenedor">
    <div class="main d-flex align-items-center justify-content-center">
        <form action="{{ route('estudiantes.search') }}" method="GET" class="d-flex" id="buscarEstudianteForm">
            <div class="p-3 d-flex align-items-center">
                <label for="cedula" class="fs-5 form-label">Ingrese la cédula del estudiante (ej: V-12345678)</label>
            </div>
            <div class="p-3 d-flex align-items-center">
                <input type="text" 
                       name="cedula" 
                       id="cedula" 
                       class="form-control" 
                       placeholder="V-12345678"
                       maxlength="12"
                       autocomplete="off"
                       required>
            </div>
            <input type="submit" value="Buscar" class="m-3 boton">
        </form>
    </div>
</div>

@endsection

@section('scripts')
    <script>
        // ==========================================================
        // VALIDACIÓN Y LIMPIEZA DE CÉDULA EN TIEMPO REAL
        // ==========================================================
        const inputCedula = document.getElementById('cedula');
        
        inputCedula.addEventListener('input', function(e) {
            let valor = this.value.toUpperCase();
            
            // 1. Eliminar caracteres no deseados: solo letras V/E, números y guión
            valor = valor.replace(/[^VE0-9-]/g, '');
            
            // 2. Si el primer carácter no es V o E, forzarlo a V
            if (valor.length > 0 && !/^[VE]/.test(valor)) {
                valor = 'V' + valor.substring(1);
            }
            
            // 3. Asegurar que después del primer carácter venga un guión (si hay más de 1 carácter)
            if (valor.length > 1 && valor[1] !== '-') {
                valor = valor[0] + '-' + valor.substring(1);
            }
            
            // 4. Limitar los dígitos después del guión a máximo 8
            const partes = valor.split('-');
            if (partes.length > 1) {
                // Limitar la parte numérica a 8 dígitos
                partes[1] = partes[1].replace(/[^0-9]/g, '').slice(0, 8);
                valor = partes[0] + '-' + partes[1];
            }
            
            // 5. Evitar que se escriba más de 1 guión
            const guiones = (valor.match(/-/g) || []).length;
            if (guiones > 1) {
                valor = valor.substring(0, valor.lastIndexOf('-'));
            }
            
            this.value = valor;
        });
        
        // Validación al enviar el formulario
        document.getElementById('buscarEstudianteForm').addEventListener('submit', function(e) {
            const cedula = document.getElementById('cedula').value;
            // Verificar formato completo: V-12345678 o E-12345678 (7-8 dígitos)
            const regex = /^[VE]-[0-9]{7,8}$/;
            if (!regex.test(cedula)) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Formato incorrecto',
                    text: 'La cédula debe tener el formato V-12345678 (7 u 8 dígitos después del guión).'
                });
            }
        });
    </script>
    
    @if (session('error'))
        <script>
            Swal.fire({
                icon: "error",
                title: "Oops...",
                text: "{{ session('error') }}"
            });
        </script>
        @php
            session()->forget('error');
        @endphp
    @endif
@endsection