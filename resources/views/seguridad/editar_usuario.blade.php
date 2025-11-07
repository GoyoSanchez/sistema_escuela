<x-header />
<x-dashboard>
    <x-slot name="seccion">{{ $seccion }}</x-slot>
    <x-slot name="vistaActiva">{{ $vistaActiva }}</x-slot>
</x-dashboard>

<x-titulos>
    <x-slot name="titulo">Buscar Usuario</x-slot>
    <x-slot name="modulo">Seguridad / Buscar Usuario</x-slot>
</x-titulos>


<div class="contenedor">

    <div class="main">

        <section>
            <h2 class="titulo">Información del Usuario</h2>

                <div class="grilla1__campos mb-3">
                    <div class="d-flex align-items-center">
                        <p class="relleno-azul-claro fw-bold flex-grow-1">Cédula</p>
                    </div>
                    <p class="relleno-gris-claro">{{ $user->cedula }}</p>
                </div>
                <div class="grilla1__campos mb-3">
                    <div class="d-flex align-items-center">
                        <p class="relleno-azul-claro fw-bold flex-grow-1">Nombre Completo</p>
                    </div>
                    <p class="relleno-gris-claro">{{ $user->name }}</p>
                </div>
                <div class="grilla1__campos mb-5">
                    <div class="d-flex align-items-center">
                        <p class="relleno-azul-claro fw-bold flex-grow-1">Tipo de Usuario</p>
                    </div>
                    <p class="relleno-gris-claro">{{ $rol }}</p>
                </div>
                <!-- Botones de acción centrados con espaciado -->
                <div class="d-flex justify-content-around gap-3 mt-4">

                    @if($user->cedula !== Auth::id())
                        @if($user->activo)
                            <form method="POST" action="{{ route('seguridad.desactivar_usuario', ['cedula' => $user->cedula]) }}" id="formDesactivarUsuario">
                                @csrf
                                <button type="button" id="btnDesactivarUsuario" class="btn btn-danger">
                                    Desactivar usuario
                                </button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('seguridad.activar_usuario', ['cedula' => $user->cedula]) }}" id="formActivarUsuario">
                                @csrf
                                <button type="button" id="btnActivarUsuario" class="btn btn-success">
                                    Activar usuario
                                </button>
                            </form>
                        @endif
                    @endif
                    <form method="POST" action="{{ route('seguridad.reiniciar_contrasena', ['cedula' => $user->cedula]) }}" id="formResetPassword">
                        @csrf
                        <button type="button" id="btnResetPassword" class="btn btn-warning text-dark">
                            Reiniciar contraseña
                        </button>
                    </form>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editarUsuarioModal">
                        Editar usuario
                    </button>
                </div>

        </section>
        
    </div>
@include('parciales.data_usuario')
</div>


<x-footer>
    <x-slot name="scripts">
        <script src="{{ $scripts }}"></script>
        @if (session('success'))
            <script>
                const successAction = @json(session('success_action'));
                const successMessage = @json(session('success'));
                const successTitle = @json(session('success_title'));

                if (successAction === 'user_deactivated' || successAction === 'user_activated') {
                    alertaExito(successTitle ?? 'Operación exitosa', successMessage);
                } else if (successAction === 'password_reset') {
                    alertaContrasenaReiniciada(successMessage);
                } else if (successMessage) {
                    alertaExito(successTitle ?? 'Operación exitosa', successMessage);
                }
            </script>
            @php
                session()->forget(['success', 'success_action', 'success_title']);
            @endphp
        @endif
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
    </x-slot>
</x-footer>
