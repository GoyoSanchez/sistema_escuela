// ==========================================================
// CONFIGURACIÓN CSRF GLOBAL PARA TODAS LAS PETICIONES AJAX
// ==========================================================
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

$(document).ready(function () {

    // =================== VISTA CREAR REPRESENTANTE ===================
    if (document.getElementById("registroRepresentanteForm")) {

        // Expresiones regulares para validaciones de cliente
        let regexCampoRequerido = /.+/;
        let regexNumeroCedula = /^[0-9]{7,8}$/;
        let regexNombresApellidos = /^[A-Za-zÁáÉéÍíÓóÚúÑñ ]+$/;
        let regexTelefono = /^[\d\-]+$/;

        // Avanzar desde la primera sección (datos personales)
        $("#avanzarDatosPersonales").on("click", function () {
            let isValid = true;

            // Validar Tipo de cédula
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
            if (!validarSelect($("#id_genero"), "Debe seleccionar un género.")) isValid = false;

            // Validar Fecha de nacimiento
            if (!validarTexto($("#fecha_nacimiento"), regexCampoRequerido, "Debe ingresar una fecha de nacimiento.")) isValid = false;
            else if (!validarFechaNacimiento($("#fecha_nacimiento"), "El representante debe tener al menos 18 años.")) isValid = false;

            // Validar Lugar de nacimiento
            if (!validarTexto($("#lugar_nacimiento"), regexCampoRequerido, "Debe ingresar un lugar de nacimiento.")) isValid = false;

            if (isValid) {
                avanzar($("#datosPersonalesForm"));
            }
        });

        // ==========================================================
        // IMPORTANTE: NO INTERCEPTAMOS EL ENVÍO DEL FORMULARIO
        // El formulario se envía de forma normal (sin AJAX) para que
        // Laravel pueda redirigir con errores y mostrarlos en la página.
        // El bloque de envío AJAX ha sido eliminado.
        // ==========================================================

        // Limpiar errores en tiempo real
        $(".input-control, .textarea-control, select").on("input change", function () {
            limpiarError($(this));
        });
    }

    // =================== VISTA EDITAR REPRESENTANTE ===================
    else if (document.getElementById("actualizarDataRepresentante")) {
        $("form").on("submit", function (e) {
            e.preventDefault();

            let url = "";
            let data = {};
            let formId = $(this).attr("id");

            switch (formId) {
                case "actualizarDataPersonal":
                    url = "/representantes/actualizar/informacion-personal";
                    data = {
                        id_representante: $("#id_representante").val(),
                        tipo_cedula: $("#tipo_cedula").val(),
                        numero_cedula: $("#numero_cedula").val(),
                        nombres: $("#nombres").val(),
                        apellidos: $("#apellidos").val(),
                        id_genero: $("#genero").val(),
                        fecha_nacimiento: $("#fecha_nacimiento").val(),
                        lugar_nacimiento: $("#lugar_nacimiento").val(),
                        correo: $("#correo").val(),
                        telefono: $("#telefono").val(),
                        _token: $('meta[name="csrf-token"]').attr("content")
                    };
                    break;

                case "actualizarDataAdicional":
                    url = "/representantes/actualizar/informacion-adicional";
                    data = {
                        id_representante: $("#id_representante").val(),
                        correo: $("#correo").val(),
                        telefono: $("#telefono").val(),
                        _token: $('meta[name="csrf-token"]').attr("content")
                    };
                    break;

                default:
                    return;
            }

            enviarDatosActualizar(data, url, data.cedula || null, "Representante");
        });
    }
});

// =================== FUNCIONES AUXILIARES (sin cambios) ===================

function validarSelect($select, mensaje) {
    if (!$select.val()) {
        mostrarError($select, mensaje);
        return false;
    }
    limpiarError($select);
    return true;
}

function validarTexto($input, regex, mensaje) {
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

function validarFechaNacimiento($input, mensaje) {
    let fecha = $input.val();
    if (!fecha) {
        mostrarError($input, mensaje);
        return false;
    }
    let hoy = new Date();
    let nacimiento = new Date(fecha);
    let edad = hoy.getFullYear() - nacimiento.getFullYear();
    let mes = hoy.getMonth() - nacimiento.getMonth();
    if (mes < 0 || (mes === 0 && hoy.getDate() < nacimiento.getDate())) {
        edad--;
    }
    if (edad < 18) {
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

// Funciones de envío AJAX para la edición (se mantienen)
function enviarDatosActualizar(data, url, cedula, tipo) {
    $.ajax({
        url: url,
        type: "POST",
        data: data,
        headers: { 'X-CSRF-TOKEN': data._token },
        success: function (response) {
            if (response.status === "success") {
                Swal.fire({
                    icon: "success",
                    title: "Actualizado",
                    text: response.mensaje,
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    if (cedula) window.location.href = `/representantes/editar/${cedula}`;
                    else location.reload();
                });
            } else {
                Swal.fire({ icon: "error", title: "Error", text: response.mensaje });
            }
        },
        error: function (xhr) {
            if (xhr.status === 422) {
                let errors = xhr.responseJSON.errors;
                let mensajes = Object.values(errors).flat().join("\n");
                Swal.fire({ icon: "error", title: "Errores de validación", text: mensajes });
            } else {
                Swal.fire({ icon: "error", title: "Oops...", text: "Ha ocurrido un error inesperado." });
            }
        }
    });
}