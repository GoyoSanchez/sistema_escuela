// ==========================================================
// ARCHIVO: personal.js
// PROPÓSITO: Manejar la activación/desactivación de personal
// ==========================================================

$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

$(document).ready(function () {
    $(document).on('click', '.cambiar-estado', function () {
        let btn = $(this);
        let id = btn.data('id');
        let activoActual = btn.data('activo');
        let nuevoEstado = activoActual === 1 ? 0 : 1;
        let accion = nuevoEstado === 1 ? 'activar' : 'desactivar';
        let titulo = accion === 'activar' ? 'Activar Personal' : 'Desactivar Personal';
        let textoConfirmacion = `¿Estás seguro de ${accion} este personal?`;

        Swal.fire({
            title: titulo,
            text: textoConfirmacion,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: nuevoEstado === 1 ? '#28a745' : '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: `Sí, ${accion}`,
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/personal/cambiar-estado/${id}`,
                    type: 'PUT',
                    data: {
                        activo: nuevoEstado
                    },
                    success: function (response) {
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Estado cambiado',
                                text: response.mensaje,
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Error', response.mensaje, 'error');
                        }
                    },
                    error: function (xhr) {
                        let msg = 'Error inesperado al cambiar estado.';
                        if (xhr.responseJSON && xhr.responseJSON.mensaje) {
                            msg = xhr.responseJSON.mensaje;
                        }
                        Swal.fire('Error', msg, 'error');
                    }
                });
            }
        });
    });
});