// ==========================================================
// ARCHIVO: generales.js
// FUNCIÓN: Manejo de asignación de representante, finalizar año y asignación masiva de grados
// CORREGIDO: Usa Swal para mensajes bonitos y envía cédulas con formato adecuado
// ==========================================================

$(document).ready(function () {

    // --------------------- Asignar representante ------------------------------
    if (document.getElementById("asignarRepresentanteForm")) {
        $("#asignarRepresentanteForm").on("submit", function (e) {
            e.preventDefault();

            let cedulaRepresentante = $("#cedula_representante").val().trim();
            let cedulaEstudiante = $("#cedula_estudiante").val().trim();
            let idParentesco = $("#parentesco").val();

            // Validación simple
            if (!cedulaRepresentante || !cedulaEstudiante || !idParentesco) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Campos incompletos',
                    text: 'Todos los campos son obligatorios.'
                });
                return;
            }

            // Validar formato de cédulas (opcional, pero ayuda al usuario)
            const regexCedula = /^[VE]-[0-9]{7,8}$/;
            if (!regexCedula.test(cedulaRepresentante)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Formato incorrecto',
                    text: 'La cédula del representante debe tener el formato V-12345678 o E-12345678 (7-8 dígitos).'
                });
                return;
            }
            if (!regexCedula.test(cedulaEstudiante)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Formato incorrecto',
                    text: 'La cédula del estudiante debe tener el formato V-12345678 o E-12345678 (7-8 dígitos).'
                });
                return;
            }

            let data = {
                cedula_representante: cedulaRepresentante,
                cedula_estudiante: cedulaEstudiante,
                id_parentesco: idParentesco,
                _token: $('meta[name="csrf-token"]').attr("content")
            };

            $.ajax({
                type: "POST",
                url: "/generales/asignar_representante",
                data: data,
                dataType: "json",
                success: function (response) {
                    if (response.status === "success") {
                        Swal.fire({
                            icon: 'success',
                            title: '¡Éxito!',
                            text: response.mensaje,
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            $("#asignarRepresentanteForm")[0].reset();
                            // Opcional: recargar o redirigir
                            // window.location.href = "/generales/asignar_representante";
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.mensaje || 'Ocurrió un error inesperado.'
                        });
                    }
                },
                error: function (xhr) {
                    let errorMsg = "Oops... Ha ocurrido un error al enviar los datos.";
                    if (xhr.responseJSON && xhr.responseJSON.mensaje) {
                        errorMsg = xhr.responseJSON.mensaje;
                    } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                        errorMsg = Object.values(xhr.responseJSON.errors)[0][0];
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: errorMsg
                    });
                }
            });
        });
    }

    // --------------------- Terminar Año escolar ------------------------------
    else if (document.getElementById("finalizarAnioEscolar")) {
        $("#finalizarAnioEscolar").on("submit", function (e) {
            e.preventDefault();
            let checkbox = document.getElementById('confirmar');
            if (!checkbox.checked) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Confirmación requerida',
                    text: 'Debes marcar la casilla de confirmación.'
                });
                return;
            }
            let data = { _token: $('meta[name="csrf-token"]').attr("content") };
            $.ajax({
                type: "POST",
                url: "/generales/terminar_año",
                data: data,
                dataType: "json",
                success: function (response) {
                    if (response.status === "success") {
                        Swal.fire({
                            icon: 'success',
                            title: 'Año finalizado',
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
                            text: response.mensaje || 'Error desconocido'
                        });
                    }
                },
                error: function () {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Oops... Ha ocurrido un error al finalizar el año.'
                    });
                }
            });
        });
    }

    // --------------------- Asignacion masiva estudiantes a grados ------------------------------
    else if (document.getElementById("asignacion_masiva_estudiantes")) {
        $("#seleccionar_todos").on("click", function() {
            $('input[name="estudiantes[]"]').prop('checked', true);
        });
        $("#deseleccionar_todos").on("click", function() {
            $('input[name="estudiantes[]"]').prop('checked', false);
        });

        $("#asignacion_masiva_estudiantes").on("submit", function (e) {
            e.preventDefault();
            let checkboxes = document.querySelectorAll('input[name="estudiantes[]"]:checked');
            if (checkboxes.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Selección vacía',
                    text: 'Debes seleccionar al menos un estudiante.'
                });
                return;
            }
            let estudiantes = Array.from(checkboxes).map(cb => cb.value);
            let data = {
                grado_seleccionado: $("#grado_seleccionado").val(),
                seccion_seleccionada: $("#seccion_seleccionada").val(),
                estudiantes: estudiantes,
                _token: $('meta[name="csrf-token"]').attr("content")
            };
            $.ajax({
                type: "POST",
                url: "/generales/asignar_grado",
                data: data,
                dataType: "json",
                success: function (response) {
                    if (response.status === "success") {
                        Swal.fire({
                            icon: 'success',
                            title: 'Éxito',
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
                            text: response.mensaje || 'Error desconocido'
                        });
                    }
                },
                error: function () {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Oops... Ha ocurrido un error al asignar los grados.'
                    });
                }
            });
        });
    }
});

// Función auxiliar para el botón de finalizar año (si existe)
function activarBoton() {
    let checkbox = document.getElementById('confirmar');
    let button = document.getElementById('finalizarBoton');
    if (button) button.disabled = !checkbox.checked;
}