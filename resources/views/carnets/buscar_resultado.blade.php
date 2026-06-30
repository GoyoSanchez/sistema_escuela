<x-header />
<x-dashboard>
    <x-slot name="seccion">carnetizacion</x-slot>
    <x-slot name="vistaActiva">carnets.create</x-slot>
</x-dashboard>

<x-titulos>
    <x-slot name="titulo">Resultado de la búsqueda</x-slot>
    <x-slot name="modulo">Carnetización / Generar Carnet</x-slot>
</x-titulos>

<div class="contenedor">
    <div class="main">

        {{-- Datos de la persona encontrada --}}
        @if ($estudiante)
            <h3 class="mb-3">Datos del Estudiante</h3>
            <div class="card mb-3">
                <div class="card-body">
                    <p><strong>Cédula:</strong> {{ $estudiante->cedula }}</p>
                    <p><strong>Nombre completo:</strong> {{ $estudiante->nombres }} {{ $estudiante->apellidos }}</p>
                    <p><strong>Grado:</strong> {{ $grado ?? 'No asignado' }}</p>
                    <p><strong>Sección:</strong> {{ $seccion ?? 'No asignada' }}</p>
                    <p><strong>Año escolar:</strong> {{ $anioEscolar }}</p>
                    <p><strong>Estado:</strong> {{ $estudiante->estadoactivo }}</p>
                </div>
            </div>
        @endif

        @if ($personal)
            <h3 class="mb-3">Datos del Personal</h3>
            <div class="card mb-3">
                <div class="card-body">
                    <p><strong>Cédula:</strong> {{ $personal->cedula }}</p>
                    <p><strong>Nombre completo:</strong> {{ $personal->nombres }} {{ $personal->apellidos }}</p>
                    <p><strong>Cargo:</strong> {{ $cargo }}</p>
                    <p><strong>Código de trabajador:</strong> {{ $codigoTrabajador ?? 'N/A' }}</p>
                    <p><strong>Fecha de ingreso:</strong> {{ $fechaIngreso ? \Carbon\Carbon::parse($fechaIngreso)->format('d-m-Y') : 'N/A' }}</p>
                    <p><strong>Estado:</strong> {{ $personal->estado_activo }}</p>
                </div>
            </div>
        @endif

        {{-- Sección de cámara --}}
        <div class="card mt-4">
            <div class="card-header">
                <i class="fas fa-camera me-2"></i> Capturar foto desde cámara
            </div>
            <div class="card-body text-center">
                <div id="videoContainer" style="display: none;">
                    <video id="video" width="320" height="240" autoplay style="background: #000; border-radius: 8px;"></video>
                    <div class="mt-2">
                        <button id="btnTomarFoto" class="boton" style="min-width: 120px;">
                            <i class="fas fa-camera me-1"></i> Tomar foto
                        </button>
                        <button id="btnReiniciarCamara" class="boton2" style="min-width: 120px; display: none;">
                            Reiniciar cámara
                        </button>
                    </div>
                </div>
                <div id="previewFoto" style="display: none;">
                    <p>Foto capturada:</p>
                    <img id="fotoCapturada" src="#" alt="Foto" style="max-width: 150px; border: 1px solid #ccc; border-radius: 8px;">
                    <br>
                    <button id="btnAceptarFoto" class="btn btn-success mt-2" style="min-width: 120px;">
                        <i class="fas fa-check me-1"></i> Aceptar y usar esta foto
                    </button>
                    <button id="btnRechazarFoto" class="btn btn-danger mt-2 ms-2" style="min-width: 120px;">
                        <i class="fas fa-times me-1"></i> Rechazar
                    </button>
                </div>
                <canvas id="canvas" style="display: none;"></canvas>
                <button id="btnActivarCamara" class="boton" style="min-width: 150px;">
                    <i class="fas fa-video me-1"></i> Activar cámara
                </button>
                <p class="mt-2 text-muted small">La foto se guardará automáticamente al generar el carnet.</p>
            </div>
        </div>

        {{-- Botón para generar carnet con la foto capturada --}}
        <form action="{{ route('carnets.generar_con_foto') }}" method="POST" class="mt-3" id="formGenerarCarnet">
            @csrf
            <input type="hidden" name="tipo" value="{{ $tipo }}">
            <input type="hidden" name="id" value="{{ $id }}">
            <input type="hidden" name="foto_base64" id="fotoBase64" value="">
            <div class="d-flex gap-2">
                <button type="submit" class="boton" style="min-width: 200px;" id="btnGenerarCarnet">
                    <i class="fas fa-id-card me-1"></i> Generar Carnet
                </button>
                <a href="{{ route('carnets.create') }}" class="boton2" style="min-width: 150px;">Nueva búsqueda</a>
            </div>
        </form>

    </div>
</div>

<x-footer>
    <x-slot name="scripts">
        <script>
            // ==========================================================
            // CÁMARA (activación y captura)
            // ==========================================================
            let video = document.getElementById('video');
            let canvas = document.getElementById('canvas');
            let preview = document.getElementById('previewFoto');
            let fotoCapturada = document.getElementById('fotoCapturada');
            let btnActivarCamara = document.getElementById('btnActivarCamara');
            let btnTomarFoto = document.getElementById('btnTomarFoto');
            let btnReiniciarCamara = document.getElementById('btnReiniciarCamara');
            let btnAceptarFoto = document.getElementById('btnAceptarFoto');
            let btnRechazarFoto = document.getElementById('btnRechazarFoto');
            let fotoBase64Input = document.getElementById('fotoBase64');
            let videoContainer = document.getElementById('videoContainer');
            let stream = null;

            // Activar cámara
            btnActivarCamara.addEventListener('click', async function() {
                try {
                    if (stream) {
                        stream.getTracks().forEach(track => track.stop());
                    }
                    stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } });
                    video.srcObject = stream;
                    await video.play();
                    videoContainer.style.display = 'block';
                    btnActivarCamara.style.display = 'none';
                    btnReiniciarCamara.style.display = 'none';
                } catch (err) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error de cámara',
                        text: 'No se puede acceder a la cámara. Asegúrate de permitir el acceso y usar HTTPS/localhost.',
                        confirmButtonText: 'Entendido'
                    });
                    console.error('Error de cámara:', err);
                }
            });

            // Tomar foto
            btnTomarFoto.addEventListener('click', function() {
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                let context = canvas.getContext('2d');
                context.drawImage(video, 0, 0, canvas.width, canvas.height);
                let dataUrl = canvas.toDataURL('image/jpeg', 0.8);
                fotoCapturada.src = dataUrl;
                preview.style.display = 'block';
                fotoBase64Input.value = dataUrl;
                if (stream) {
                    stream.getTracks().forEach(track => track.stop());
                    stream = null;
                }
                btnReiniciarCamara.style.display = 'inline-block';
                btnTomarFoto.style.display = 'none';
            });

            // Reiniciar cámara
            btnReiniciarCamara.addEventListener('click', function() {
                preview.style.display = 'none';
                fotoBase64Input.value = '';
                btnTomarFoto.style.display = 'inline-block';
                btnReiniciarCamara.style.display = 'none';
                btnActivarCamara.click();
            });

            // Aceptar foto
            btnAceptarFoto.addEventListener('click', function() {
                preview.style.display = 'none';
                btnTomarFoto.style.display = 'inline-block';
                btnReiniciarCamara.style.display = 'none';
                btnActivarCamara.click();
                Swal.fire({
                    icon: 'success',
                    title: 'Foto capturada',
                    text: 'La foto se guardará al generar el carnet.',
                    timer: 1500,
                    showConfirmButton: false
                });
            });

            // Rechazar foto
            btnRechazarFoto.addEventListener('click', function() {
                preview.style.display = 'none';
                fotoBase64Input.value = '';
                btnTomarFoto.style.display = 'inline-block';
                btnReiniciarCamara.style.display = 'none';
                btnActivarCamara.click();
            });

            // Validar que se haya tomado una foto antes de generar el carnet
            document.getElementById('formGenerarCarnet').addEventListener('submit', function(e) {
                if (!fotoBase64Input.value) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'warning',
                        title: 'Foto requerida',
                        text: 'Debes tomar una foto antes de generar el carnet.',
                        confirmButtonText: 'Entendido'
                    });
                }
            });

            // Ocultar elementos al cargar la página
            document.addEventListener('DOMContentLoaded', function() {
                videoContainer.style.display = 'none';
                btnReiniciarCamara.style.display = 'none';
            });
        </script>
    </x-slot>
</x-footer>