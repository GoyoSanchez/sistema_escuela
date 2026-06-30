// ==========================================================
// CONFIGURACIÓN CSRF GLOBAL PARA TODAS LAS PETICIONES AJAX
// ==========================================================
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

$(document).ready(function () {

    // =================== VISTA CREAR ESTUDIANTE ===================
    if (document.getElementById("registroEstudianteForm")) {

        // Expresiones regulares para validaciones de cliente
        let regexCampoRequerido = /.+/;
        let regexNumeroCedula = /^[0-9]{7,8}$/;
        let regexNombresApellidos = /^[A-Za-zÁáÉéÍíÓóÚúÑñ ]+$/;

        // ------------------- AVANZAR PRIMERA SECCIÓN -------------------
        $("#avanzarDatosPersonales").on("click", function () {
            let isValid = true;

            // Validar Tipo de cédula (select)
            let tipoCedula = $("#tipo_cedula").val();
            if (!tipoCedula) {
                mostrarError($("#tipo_cedula"), "Debe seleccionar el tipo de cédula.");
                isValid = false;
            } else {
                limpiarError($("#tipo_cedula"));
            }

            // Validar Número de cédula
            let numeroCedula = $("#numero_cedula").val();
            if (!numeroCedula) {
                mostrarError($("#numero_cedula"), "Debe ingresar el número de cédula.");
                isValid = false;
            } else if (!regexNumeroCedula.test(numeroCedula)) {
                mostrarError($("#numero_cedula"), "La cédula debe tener 7 u 8 dígitos numéricos.");
                isValid = false;
            } else {
                limpiarError($("#numero_cedula"));
            }

            // Validar Nombres
            if (!validarTexto($("#nombres"), regexCampoRequerido, "Debe ingresar los nombres.")) isValid = false;
            else if (!validarTexto($("#nombres"), regexNombresApellidos, "Formato de nombre no válido.")) isValid = false;

            // Validar Apellidos
            if (!validarTexto($("#apellidos"), regexCampoRequerido, "Debe ingresar los apellidos.")) isValid = false;
            else if (!validarTexto($("#apellidos"), regexNombresApellidos, "Formato de apellido no válido.")) isValid = false;

            // Validar Género
            if (!validarSelect($("#genero"), "Debe seleccionar un género.")) isValid = false;

            // Validar Fecha de nacimiento
            if (!validarTexto($("#fecha_nacimiento"), regexCampoRequerido, "Debe ingresar una fecha de nacimiento.")) isValid = false;

            // Validar Lugar de nacimiento
            if (!validarTexto($("#lugar_nacimiento"), regexCampoRequerido, "Debe ingresar un lugar de nacimiento.")) isValid = false;

            if (isValid) {
                avanzar($("#datosPersonalesForm"));
            }
        });

        // ------------------- AVANZAR SEGUNDA SECCIÓN -------------------
        $("#avanzarInformacionEstudio").on("click", function () {
            let isValid = true;

            if (!validarSelect($("#grado"), "Debe seleccionar el grado.")) isValid = false;
            if (!validarSelect($("#seccion"), "Debe seleccionar la sección.")) isValid = false;
            if (!validarSelect($("#escolaridad"), "Debe seleccionar la escolaridad.")) isValid = false;

            if (isValid) {
                avanzar($("#informacionEstudioForm"));
            }
        });

        // ------------------- ENVÍO DEL FORMULARIO (AJAX) -------------------
        $("#registroEstudianteForm").on("submit", function (e) {
            e.preventDefault();

            let isValid = true;
            // Las tallas son opcionales, no se validan estrictamente

            if (isValid) {
                let data = {
                    tipo_cedula: $("#tipo_cedula").val(),
                    numero_cedula: $("#numero_cedula").val(),
                    nombres: $("#nombres").val(),
                    apellidos: $("#apellidos").val(),
                    id_genero: $("#genero").val(),
                    fecha_nacimiento: $("#fecha_nacimiento").val(),
                    lugar_nacimiento: $("#lugar_nacimiento").val(),
                    grado: $("#grado").val(),
                    seccion: $("#seccion").val(),
                    escolaridad: $("#escolaridad").val(),
                    camisa: $("#camisa").val(),
                    pantalon: $("#pantalon").val(),
                    zapatos: $("#zapatos").val(),
                    foto: $("#foto")[0]?.files[0],
                    _token: $('meta[name="csrf-token"]').attr("content")
                };

                if (typeof url !== 'undefined') {
                    enviarDatosRegistro(data, url);
                } else {
                    Swal.fire({
                        icon: "error",
                        title: "Error de configuración",
                        text: "No se encontró la URL para guardar. Contacte al administrador."
                    });
                }
            }
        });

        // Limpiar errores al cambiar inputs
        $(".input-control, .textarea-control, select").on("input change", function () {
            limpiarError($(this));
        });
    }
});

// =================== FUNCIONES AUXILIARES ===================

function validarSelect($select, mensaje) {
    if (!$select.val()) {
        mostrarError($select, mensaje);
        return false;
    }
    limpiarError($select);
    return true;
}

function validarTexto($input, regex, mensaje) {
    if ($input.length === 0) {
        console.warn("Elemento no encontrado:", $input.selector);
        return false;
    }
    let valor = $input.val();
    if (!valor) {
        mostrarError($input, mensaje);
        return false;
    }
    if (!regex.test(valor)) {
        mostrarError($input, mensaje);
        return false;
    }
    limpiarError($input);
    return true;
}

function mostrarError($elemento, mensaje) {
    $elemento.addClass("error");
    let $error = $elemento.parent().find(".error-message");
    if ($error.length === 0) {
        $elemento.after('<div class="error-message text-danger small mt-1">' + mensaje + '</div>');
    } else {
        $error.text(mensaje);
    }
}

function limpiarError($elemento) {
    $elemento.removeClass("error");
    $elemento.parent().find(".error-message").remove();
}

function avanzar($seccion) {
    $seccion.addClass("ocultar").removeClass("mostrar");
    $seccion.next().addClass("mostrar").removeClass("ocultar");
}

function regresar($boton) {
    let $fieldset = $boton.closest("fieldset");
    $fieldset.addClass("ocultar").removeClass("mostrar");
    $fieldset.prev().addClass("mostrar").removeClass("ocultar");
}

function enviarDatosRegistro(data, url) {
    let formData = new FormData();
    for (let key in data) {
        if (data.hasOwnProperty(key) && data[key] !== undefined && data[key] !== null) {
            formData.append(key, data[key]);
        }
    }

    $.ajax({
        url: url,
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        headers: { 'X-CSRF-TOKEN': data._token },
        success: function (response) {
            if (response.status === "success") {
                Swal.fire({
                    icon: "success",
                    title: "Registro exitoso",
                    text: response.mensaje,
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = "/estudiantes";
                });
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: response.mensaje || "Ha ocurrido un error."
                });
            }
        },
        error: function (xhr) {
            if (xhr.status === 422) {
                let errors = xhr.responseJSON.errors;
                let mensajes = Object.values(errors).flat().join("\n");
                Swal.fire({
                    icon: "error",
                    title: "Errores de validación",
                    text: mensajes
                });
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: "Ha ocurrido un error inesperado. Contacte al administrador."
                });
            }
        }
    });
}

// ==========================================================
// FUNCIÓN GLOBAL PARA DESINCORPORAR ESTUDIANTE
// ==========================================================
window.desincorporarEstudiante = function() {
    const cedulaInput = document.getElementById('cedula_estudiante');
    const idInput = document.getElementById('id_estudiante');
    
    if (!cedulaInput && !idInput) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'No se pudo identificar al estudiante.'
        });
        return;
    }
    
    const cedula = cedulaInput ? cedulaInput.value : '';
    const idEstudiante = idInput ? idInput.value : '';
    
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
                url: '/estudiantes/actualizar/desincorporar',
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
};