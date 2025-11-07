$(document).ready(function () {

    // Vista formulario Crear Representante
    if (document.getElementById("registroRepresentanteForm")) {

        let regexCampoRequerido = /.+/;
        let regexCedula = /^[1-9][0-9]{5,8}$/; // Misma regex que se usa en el modelo Representante
        let regexNombresApellidos = /^[A-Za-zÁáÉéÍíÓóÚúÑñ ]+$/; // Misma regex que se usa en el modelo Representante
        let regexTelefono = /^[\d\-]+$/; // Misma regex que se usa en el modelo Representante

        $("#avanzarDatosPersonales").on("click", function () {

            let isValid = true; //Bandera para verificar si todos los campos son validos
    
            // Validar Nacionalidad
            if (!validarSelect($("#nacionalidad"), "Debe seleccionar una nacionalidad.")) isValid = false;
    
            // Validar Cédula
            // Validar campo vacío
            if (!validarTexto($("#cedula"), regexCampoRequerido, "Debe ingresar la cédula.")) {
                isValid = false;
            // Validación de formato
            } else if  (!validarTexto($("#cedula"), regexCedula, "El Formato de la Cédula no es Válido")) { 
                isValid = false
            }

            // Validar Nombres
            // Validar campo vacío
            if (!validarTexto($("#nombres"), regexCampoRequerido, "Debe ingresar los nombres.")) {
                isValid = false;
            // Validación de formato
            } else if (!validarTexto($("#nombres"), regexNombresApellidos, "El Formato del Nombre no es Válido")) {
                isValid = false;
            }
    
            // Validar Apellidos
            // Validación de campo vacío
            if (!validarTexto($("#apellidos"), regexCampoRequerido, "Debe ingresar los apellidos.")) {
                isValid = false;
            // Validación de formato
            } else if (!validarTexto($("#apellidos"), regexNombresApellidos, "El Formato del Apellido no es Válido")) {
                isValid = false;
            }
    
            // Validar Género
            if (!validarSelect($("#genero"), "Debe seleccionar un género.")) isValid = false;
    
            // Validar Fecha de Nacimiento
            if (!validarTexto($("#fecha_nacimiento"), regexCampoRequerido, "Debe ingresar una fecha de nacimiento.")) {
                isValid = false;
            } else if (!validarFechaNacimiento($("#fecha_nacimiento"), "El representante debe tener al menos 18 años.")) {
                isValid = false;
            }
    
            // Validar Lugar de Nacimiento
            if (!validarTexto($("#lugar_nacimiento"), regexCampoRequerido, "Debe ingresar un lugar de nacimiento.")) isValid = false;
    
            // Si todo es válido avanzar a la siguiente sección del formulario
            if (isValid) {
                const seccion = $("#datosPersonalesForm");
                avanzar(seccion);
            }
        });



        $("#registroRepresentanteForm").on("submit", function (e) {
            e.preventDefault();

            let isValid2 = true; //Bandera para verificar si todos los campos son validos
    
            // Validar camisa
            if (!validarTexto($("#correo"), regexCampoRequerido, "Debe Ingresar un Correo Válido")) isValid2 = false;
    
            // Validar pantalon
            if (!validarTexto($("#telefono"), regexTelefono, "El formato del Pantalón no es válido")) isValid2 = false;

            if (isValid2) {

                let data = {
                    // Datos personales
                    nombres: $("#nombres").val(),
                    apellidos: $("#apellidos").val(),
                    cedula: $("#cedula").val(),
                    id_genero: $("#genero").val(),
                    id_nacionalidad: $("#nacionalidad").val(),
                    fecha_nacimiento: $("#fecha_nacimiento").val(),
                    lugar_nacimiento: $("#lugar_nacimiento").val(),
                    correo: $("#correo").val(),
                    telefono: $("#telefono").val(),

                    _token: $('meta[name="csrf-token"]').attr("content"),
                };

                let campos = validarCampos(data);

                if (campos) {
                    enviarDatosRegistro(data, url);
                }
            }
        });

        // Eventos para limpiar mensajes de errores en tiempo real
        // Inputs de texto
        $(".input-control, .textarea-control").on("input", function () {
            limpiarError($(this));
        });

        // Selects
        $("select").on("change", function () {
            limpiarError($(this));
        });


    // Vista Editar Representante
    } else if (document.getElementById("actualizarDataRepresentante")) {
        $("form").on("submit", function (e) {
            e.preventDefault();

            let url;
            let data = {};
            let formId = $(this).attr("id");

            switch (formId) {
                case "actualizarDataPersonal":
                    url = "/representantes/actualizar/informacion-personal";
                    data = {
                        id_representante: $("#id_representante").val(),
                        id_nacionalidad: $("#nacionalidad").val(),
                        cedula: $("#cedula").val(),
                        nombres: $("#nombres").val(),
                        apellidos: $("#apellidos").val(),
                        id_genero: $("#genero").val(),
                        fecha_nacimiento: $("#fecha_nacimiento").val(),
                        lugar_nacimiento: $("#lugar_nacimiento").val(),
                        _token: $('meta[name="csrf-token"]').attr("content")
                    };
                    break;

                case "actualizarDataAdicional":
                    url = "/representantes/actualizar/informacion-adicional";
                    data = {
                        id_representante: $("#id_representante").val(),
                        cedula: $("#cedula").val(),
                        correo: $("#correo").val(),
                        telefono: $("#telefono").val(),
                        _token: $('meta[name="csrf-token"]').attr("content"),
                    };
                    break;

                default:
                    return;
            }

            let campos = validarCampos(data);

            if (campos) {
                enviarDatosActualizar(data, url, data.cedula, "Representante");
            }

        });
    }

});

function buscarRepresentante(evento) {
    evento.preventDefault();
    let cedula = document.getElementById("cedula").value;

    if (cedula == "") {
        return Swal.fire({
            icon: "error",
            title: "Error",
            text: "Por favor Ingrese una Cédula",
        });
    }

    // encodeUriComponent formatea la cédula para que pueda ser pasada a la url en caso de tener caracteres no permitidos
    let url = "/representantes/editar/" + encodeURIComponent(cedula);

    $.ajax({
        url: url,
        method: "GET",
        success: function (response) {
            if (response.status == "error") {
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: response.mensaje,
                });
            }
        },
        error: function (xhr) {
            console.error(xhr.responseText); // Imprimimos error para depurar
            Swal.fire({
                icon: "error",
                title: "Oops...",
                text: "Ha ocurrido un error al enviar los datos",
            });
        },
    });
}

function asignarRepresentado(cedulaRepresentante) {
    return window.location.href = `/generales/asignar_representante?cedula_representante=${cedulaRepresentante}`;
}