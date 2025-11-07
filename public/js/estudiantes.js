$(document).ready(function () {

    // Vista Formulario Crear Estudiante
    if (document.getElementById("registroEstudianteForm")) {

        let regexCampoRequerido = /.+/;
        let regexCedula = /^([1-9][0-9]{2}[1-9][0-9]{5,8}|[1-9][0-9]{7,8})$/; // Misma regex que se usa en el modelo Estudiante
        let regexNombresApellidos = /^[A-Za-zÁáÉéÍíÓóÚúÑñ ]+$/; // Misma regex que se usa en el modelo Estudiante
        let regexTallas = /^[A-Za-z]{1,20}$|^\d{1,20}$/; // Misma regex que se usa en el modelo Talla

        $("#avanzarDatosPersonales").on("click", function () {

            let isValid = true; //Bandera para verificar si todos los campos son validos
    
            // Validar Nacionalidad
            if (!validarSelect($("#nacionalidad"), "Debe seleccionar una nacionalidad.")) isValid = false;
    
            // Validar Cédula
            // Validar campo vacío
            if (!validarTexto($("#cedula"), regexCampoRequerido, "Debe ingresar la cédula.")) {
                isValid = false;
            // Validación de formato
            } else if (!validarTexto($("#cedula"), regexCedula, "El Formato de la Cédula no es Válido")) {
                isValid = false;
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
            } else if (!validarFechaNacimiento($("#fecha_nacimiento"), "Fecha no admitida (la edad debe estar entre 5 a 12 años)")) {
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


        $("#avanzarInformacionEstudio").on("click", function () {

            let isValid2 = true; //Bandera para verificar si todos los campos son validos
    
            // Validar Grado
            if (!validarSelect($("#grado"), "Debe seleccionar el Grado a Estudiar.")) isValid2 = false;

            // Validar Seccion
            if (!validarSelect($("#seccion"), "Debe seleccionar la Sección.")) isValid2 = false;

            // Validar Género
            if (!validarSelect($("#escolaridad"), "Debe seleccionar la Escolaridad")) isValid2 = false;

            // Si todo es válido avanzar a la siguiente sección del formulario
            if (isValid2) {
                const seccion = $("#informacionEstudioForm");
                avanzar(seccion);
            }
        });


        $("#registroEstudianteForm").on("submit", function (e) {
            e.preventDefault();

            let isValid3 = true; //Bandera para verificar si todos los campos son validos
    
            // Validar camisa
            if (!validarTexto($("#camisa"), regexTallas, "El Formato de la Camisa no es válido")) isValid3 = false;
    
            // Validar pantalon
            if (!validarTexto($("#pantalon"), regexTallas, "El formato del Pantalón no es válido")) isValid3 = false;
    
            // Validar zapatos
            if (!validarTexto($("#zapatos"), regexTallas, "El formato de los Zapatos no es válido")) isValid3 = false;

            if (isValid3) {

                let data = {
                    // Datos personales
                    nombres: $("#nombres").val(),
                    apellidos: $("#apellidos").val(),
                    cedula: $("#cedula").val(),
                    id_genero: $("#genero").val(),
                    id_nacionalidad: $("#nacionalidad").val(),
                    fecha_nacimiento: $("#fecha_nacimiento").val(),
                    lugar_nacimiento: $("#lugar_nacimiento").val(),
                    activo: 1,

                    // Datos de estudio
                    grado: $("#grado").val(),
                    seccion: $("#seccion").val(),
                    escolaridad: $("#escolaridad").val(),

                    // Datos adicionales
                    camisa: $("#camisa").val(),
                    pantalon: $("#pantalon").val(),
                    zapatos: $("#zapatos").val(),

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


    // Vista editar estudiante
    } else if (document.getElementById("actualizarDataEstudiante")) {
        $("form").on("submit", function (e) {
            e.preventDefault();

            let url;
            let data = {};
            let formId = $(this).attr("id");
            let actualizacion = 1;

            switch (formId) {
                case "actualizarDataPersonal":
                    url = "/estudiantes/actualizar/informacion-personal";
                    data = {
                        id_estudiante: $("#id_estudiante").val(),
                        id_nacionalidad: $("#nacionalidad").val(),
                        cedula: $("#cedula").val(),
                        nombres: $("#nombres").val(),
                        apellidos: $("#apellidos").val(),
                        id_genero: $("#genero").val(),
                        fecha_nacimiento: $("#fecha_nacimiento").val(),
                        lugar_nacimiento: $("#lugar_nacimiento").val(),
                        _token: $('meta[name="csrf-token"]').attr("content"),
                    };
                    break;

                case "actualizarDataEstudio":
                    url = "/estudiantes/actualizar/informacion-estudio";
                    data = {
                        cedula: $("#cedula").val(),
                        grado: $("#grado").val(),
                        seccion: $("#seccion").val(),
                        escolaridad: $("#escolaridad").val(),
                        _token: $('meta[name="csrf-token"]').attr("content"),
                    };
                    break;

                case "asignarGrado":
                    actualizacion = 0;
                    url = "/estudiantes/actualizar/asignar-grado";
                    data = {
                        cedula: $("#cedula").val(),
                        grado: $("#grado").val(),
                        seccion: $("#seccion").val(),
                        escolaridad: $("#escolaridad").val(),
                        _token: $('meta[name="csrf-token"]').attr("content"),
                    };
                    break;

                case "actualizarDataAdicional":
                    url = "/estudiantes/actualizar/informacion-adicional";
                    data = {
                        cedula: $("#cedula").val(),
                        camisa: $("#camisa").val(),
                        pantalon: $("#pantalon").val(),
                        zapatos: $("#zapatos").val(),
                        _token: $('meta[name="csrf-token"]').attr("content"),
                    };
                    break;

                default:
                    return;
            }

            let campos = validarCampos(data);

            if (actualizacion == 1) {
                if (campos) {
                    enviarDatosActualizar(data, url, data.cedula, "Estudiante");
                }
            } else if (actualizacion == 0) {
                asignarGrado(data, url, data.cedula, "Estudiante");
            }

        });
    }
});

function buscarEstudiante(evento) {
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
    let url = "/estudiantes/editar/" + encodeURIComponent(cedula);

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

// Función que se activa en editar estudiante cuando se da de baja un estudiante
async function desincorporarEstudiante() {

    const data = {
        cedula : $("#cedula").val(),
        grado : $("#grado").val(),
        seccion : $("#seccion").val(),
        _method : 'DELETE',
        _token: $('meta[name="csrf-token"]').attr("content"),
    }

    // Espera que el usuario confirme o cancele la alerta
    const decision = await Swal.fire({
        icon: "warning",
        title: "¿Desea desincorporar al estudiante?",
        text: "Al desincorporar al estudiante, su estado cambiará a 'Inactivo' y se guardará registro de que formó parte del año escolar actual.",
        showCancelButton: true,
        confirmButtonText: 'Sí, desincorporar',
        cancelButtonText: 'No, cancelar'
    });

    if (decision.isConfirmed) {
        // Si el usuario confirma seguimos con la petición AJAX
        try {
            const response = await $.ajax({
                url: "/estudiantes/actualizar/desincorporar",
                type: "POST",
                data: data,
            });

            if (response.status === "error") {
                alertaError(response.mensaje);
            } else {
                alertaExitoActualizarData(response.mensaje, data.cedula, "Estudiante");
            }
        } catch (xhr) {
            console.error(xhr.responseText); // Imprimimos error para depurar
            Swal.fire({
                icon: "error",
                title: "Oops...",
                text: "Ha ocurrido un error al enviar los datos",
            });
        }
    }
}


/////////////// Inicio funciones para el formulario de registro de estudiante ///////////////

// Función para mostrar el error
function mostrarError(elemento, mensaje) {
    elemento.css("border", "2px solid red"); // Cambiar el borde a rojo
    if (elemento.next(".mensaje-error").length === 0) {
        elemento.after(`<small class="mensaje-error text-danger">${mensaje}</small>`); // Añadir mensaje de error
    }
}

// Función para limpiar el error
function limpiarError(elemento) {
    elemento.css("border", ""); // Quitar el borde rojo
    elemento.next(".mensaje-error").remove(); // Eliminar el mensaje de error
}

/////////////// Fin funciones para el formulario de registro de estudiante ///////////////





function asignarRepresentante(cedulaEstudiante) {
    return (window.location.href = `/generales/asignar_representante?cedula_estudiante=${cedulaEstudiante}`);
}

function mostrarGrados() {
    let formulario = document.getElementById("asignarGrado");

    if (formulario.classList.contains("d-none")) {
        formulario.classList.remove("d-none");
        formulario.classList.add("d-block");
    } else {
        formulario.classList.remove("d-block");
        formulario.classList.add("d-none");
    }
}