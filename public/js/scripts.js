// Función que se encarga de mostrar y quitar la barra de navegación
window.addEventListener('DOMContentLoaded', event => {

    // Mostrar/esconder la barra de navegacion
    const sidebarToggle = document.body.querySelector('#sidebarToggle');
    if (sidebarToggle) {
        // Descomentar para persistir el estado de la barra de navegación entre recargas
        if (localStorage.getItem('sb|sidebar-toggle') === 'true') {
            document.body.classList.add('sb-sidenav-toggled'); // añadir la clase si estaba oculta
        }
        
        sidebarToggle.addEventListener('click', event => {
            event.preventDefault();
            document.body.classList.toggle('sb-sidenav-toggled');
            // Guardar el estado actual (si está oculta o visible) en localStorage
            localStorage.setItem('sb|sidebar-toggle', document.body.classList.contains('sb-sidenav-toggled'));
        });
    }

});

//----------------------------- ALERTAS ----------------------------------
function alertaError ($mensaje = "Ha ocurrido un error inesperado") {
    Swal.fire({
        icon: "error",
        title: "Oops...",
        text: $mensaje,
    })
}

// Alertas para la gestión de cuenta de usuarios

function mostrarAlertaError(errorMessage) {
    Swal.fire({
        icon: 'error',
        title: '¡Error!',
        text: errorMessage,
    });
}

function alertaErrorValidacion(title, text) {
    Swal.fire({
        icon: 'warning',
        title: title,
        html: text,
    });
}

function alertaAdvertencia(mensaje) {
    Swal.fire({
        icon: 'warning',
        title: 'Advertencia',
        text: mensaje,
    });
}

function alertaExito(titulo, mensaje, callback = null) {
    Swal.fire({
        icon: 'success',
        title: titulo,
        text: mensaje,
    }).then((result) => {
        if (callback && (result.isConfirmed || result.dismiss === Swal.DismissReason.close)) {
            callback();
        }
    });
}

function alertaConfirmacion(texto = '¿Estás seguro de realizar esta acción?') {
    return Swal.fire({
        title: '¿Estás seguro?',
        text: texto,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, cambiar', // Generalizado
        cancelButtonText: 'Cancelar'
    });
}

function camposRequeridos(texto) {
    Swal.fire({
        icon: 'warning',
        title: 'Campos requeridos',
        text: texto,
    });
}

// Alerta para registro de estudiantes, representantes y usuarios.
function alertaExitoRegistro(mensaje, tipoPersona, cedula) {


    if (tipoPersona === "representante") {
        enlace = "/generales/asignar_representante";
        opcion3 = `<button id="botonAsignar" class="swal2-confirm swal2-styled w-35 btn-crecer">Asignar representado</button>`;
    } else if (tipoPersona === "estudiante") {
        enlace = "/generales/asignar_representante";
        opcion3 = `<button id="botonAsignar" class="swal2-confirm swal2-styled w-35 btn-crecer">Asignar representante</button>`;
    }

    Swal.fire({
        icon: "success",
        title: mensaje,
        html: `<br><br>
            <button id="botonCrear" class="swal2-confirm swal2-styled w-35 btn-crecer">Crear otro ${tipoPersona}</button>
            <button id="botonVer" class="swal2-confirm swal2-styled w-35 btn-crecer">Ver ${tipoPersona} creado</button>` + (typeof opcion3 !== "undefined" ? `${opcion3}` : ""),
        showCancelButton: false,
        showConfirmButton: false,
        allowOutsideClick: true,
        width: "50%",
        didOpen: () => {

            document.getElementById('botonCrear').addEventListener('click', function() {
                window.location.href = `/${tipoPersona}s/crear`;
            });
            
            document.getElementById('botonVer').addEventListener('click', function() {
                window.location.href = `/${tipoPersona}s/editar/${cedula}`;
            });
            
            if (document.getElementById('botonAsignar')) {
                document.getElementById('botonAsignar').addEventListener('click', function() {
                    cedula = encodeURIComponent(cedula);
                    $.ajax({
                        url: enlace,
                        type: "GET",
                        data: {
                            cedula: cedula
                        },
                        success: function(response) {
                            window.location.href = `${enlace}?cedula_${tipoPersona}=${cedula}`;
                        },
                        error: function(xhr, status, error) {
                            console.error('Error:', error);
                        }
                    });
                });
            }
        }
    }).then((result) => {
        if (result.dismiss) {
            window.location.href = `/${tipoPersona}s/crear`;
        }
    });
}

function alertaExitoRegistroUsuario(mensaje, cedula) {
    
    // --- LÓGICA PARA EXTRAER Y RESALTAR LA CONTRASEÑA ---
    // El mensaje del controlador viene así: "La primera vez que inicie sesión, use la contraseña por defecto: mar8901!"
    const partes = mensaje.split(':');
    const contrasena = partes.length > 1 ? partes[partes.length - 1].trim() : '';
    const mensajeBase = partes.length > 1 ? partes.slice(0, partes.length - 1).join(':') + ':' : mensaje;

    const htmlContrasena = `
        <p>${mensajeBase}</p>
        <p class="contenedor-contrasena-resaltada">
            <span class="contrasena-resaltada">${contrasena}</span>
        </p>
    `;
    // -----------------------------------------------------

    Swal.fire({
        title: "Usuario Creado",
        // Usamos el HTML modificado para mostrar el mensaje y la contraseña resaltada
        html: `${htmlContrasena}<br>¿Qué desea hacer a continuación?`, 
        icon: "success",
        
        // --- BLOQUEO DE ALERTA ---
        allowOutsideClick: false, // Bloquear cierre al hacer clic fuera
        allowEscapeKey: false,    // Bloquear cierre con tecla ESC
        
        showCancelButton: true,
        confirmButtonText: "Ver Usuario Creado",
        cancelButtonText: "Crear Otro Usuario",
        cancelButtonColor: "#3085d6",
        confirmButtonColor: "#28a745"
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = `/seguridad/editar/${cedula}`;
        } else {
            // Si el usuario cancela, cierra la alerta o hace clic fuera, redirigir a crear usuario
            window.location.href = "/seguridad/crear_usuario";
        }
    });
}

function alertaExitoActualizarData(mensaje, cedula, tipoPersona) {
    Swal.fire({
        icon: "success",
        title: mensaje,
        showConfirmButton: true,
        allowOutsideClick: true,
    }).then(() => {
        if (tipoPersona == "Estudiante") {
            window.location.href = `/estudiantes/editar/${cedula}`;
        } else if (tipoPersona == "Representante") {
            window.location.href = `/representantes/editar/${cedula}`;
        } else if (tipoPersona == "Usuario") {
            window.location.href = `/seguridad/editar/${cedula}`;
        }
    })
}

function alertaExitoRelacion(mensaje) {
    Swal.fire({
        icon: "success",
        title: mensaje,
        showConfirmButton: true,
        allowOutsideClick: true,
        timer: 3000
    }).then(() => {
        window.location.href = "/generales/asignar_representante";
    })
}

function alertaExitoFinAnio(mensaje) {
    Swal.fire({
        icon: "success",
        title: mensaje,
        showConfirmButton: true,
        allowOutsideClick: true,
    }).then(() => {
        window.location.href = "/inicio";
    })
}

function alertaContrasenaReiniciada(mensajeContrasena) {
    
    // Extraemos la contraseña de la cadena de texto enviada por el controlador.
    // Buscamos el último elemento después de los dos puntos.
    // Ejemplo: '...por defecto: mar8901!' -> Contraseña: 'mar8901!'
    const partes = mensajeContrasena.split(':');
    const contrasena = partes.length > 1 ? partes[partes.length - 1].trim() : '';

    // El mensaje de la alerta sin la contraseña (la parte que dice 'La próxima vez...')
    const mensajeBase = partes.length > 1 ? partes.slice(0, partes.length - 1).join(':') + ':' : mensajeContrasena;

    Swal.fire({
        icon: "success",
        title: "<strong>Contraseña Reiniciada</strong>",
        
        // --- CAMBIOS DE REQUERIMIENTO ---
        // 1. Bloquear el cierre de la ventana haciendo clic fuera o con la tecla ESC.
        allowOutsideClick: false, 
        allowEscapeKey: false,

        // 2. Resaltar la contraseña.
        // Dividimos la cadena para resaltar solo la clave con <mark> (fondo amarillo).
        html: `
            <p>${mensajeBase}</p>
            <p class="contenedor-contrasena-resaltada">
                <span class="contrasena-resaltada">${contrasena}</span>
            </p>
        `,
        // -----------------------------------
        
        confirmButtonText: "Aceptar",
    });
}

function alertaCamposIncompletos(campo = null) {
    if (campo === null) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Por favor, asegurese de completar todos los campos'
        });
    } else {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: `El campo ${campo} no puede estar vacio. Por favor, complétalo`
        });
    }
}

async function alertaCambiarRepresentante(data) {

    const result = await Swal.fire({
        title: "¿Desea cambiar el representante?",
        text: "El estudiante ingresado ya tiene un representante asignado. ¿Desea cambiarlo?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Sí, cambiar representante",
        cancelButtonText: "No, mantener actual"
    });

    if (result.isConfirmed) {
        const resultadoCambio = await cambiarRepresentante(data);

        if (resultadoCambio.status === "success") {
            Swal.fire({
                title: "Representante cambiado",
                text: resultadoCambio.mensaje, // Usamos el mensaje de la respuesta
                icon: "success"
            }).then(() => {
                window.location.href = "/generales/asignar_representante";
            })
        } else {
            Swal.fire({
                title: "Error",
                text: resultadoCambio.mensaje, // Usamos el mensaje de error de la respuesta
                icon: "error"
            });
        }
    }
}

//---------------------------------- FIN ALERTAS ----------------------------------



function enviarDatosRegistro(data, url) {
    $.ajax({
        url: url,
        type: "POST",
        data,
        success: function (response) {
            if (response.status === "error") {
                alertaError(response.mensaje);
            }  else {
                alertaExitoRegistro(response.mensaje, response.usuario, data.cedula)
            }
        },
        error: function (xhr) {
            console.error(xhr.responseText);
            let errorMsg = "Ha ocurrido un error al enviar los datos";
            if (xhr.responseJSON) {
                if (xhr.responseJSON.errors) {
                    const primerError = Object.values(xhr.responseJSON.errors)[0][0];
                    errorMsg = primerError;
                } else if (xhr.responseJSON.mensaje) {
                    errorMsg = xhr.responseJSON.mensaje;
                }
            }
            alertaError(errorMsg);
        },
    });
}

function enviarDatosRegistroUsuario(data, url) {
    $.ajax({
        url: url,
        type: "POST",
        data,
        success: function (response) {
            if (response.status === "error") {
                alertaError(response.mensaje);
            }  else {
                alertaExitoRegistroUsuario(response.mensaje, data.cedula)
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

function enviarDatosActualizar(data, url, cedula, tipoPersona) {

    // Agregar el método PUT a los datos enviados
    data._method = 'PUT';
    $.ajax({
        url: url,
        type: "POST",
        data,
        success: function (response) {
            if (response.status === "error") {
                alertaError(response.mensaje);
            }  else {
                alertaExitoActualizarData(response.mensaje, cedula, tipoPersona)
            }
        },
        error: function (xhr) {
            console.error(xhr.responseText);
            let errorMsg = "Ha ocurrido un error al enviar los datos";
            if (xhr.responseJSON) {
                if (xhr.responseJSON.errors) {
                    const primerError = Object.values(xhr.responseJSON.errors)[0][0];
                    errorMsg = primerError;
                } else if (xhr.responseJSON.mensaje) {
                    errorMsg = xhr.responseJSON.mensaje;
                }
            }
            alertaError(errorMsg);
        },
    });
}

function asignarGrado(data, url, cedula, tipoPersona) {

    $.ajax({
        url: url,
        type: "POST",
        data,
        success: function (response) {
            if (response.status === "error") {
                alertaError(response.mensaje);
            }  else {
                alertaExitoActualizarData(response.mensaje, cedula, tipoPersona)
            }
        },
        error: function (xhr) {
            console.error(xhr.responseText);
            let errorMsg = "Ha ocurrido un error al enviar los datos";
            if (xhr.responseJSON) {
                if (xhr.responseJSON.errors) {
                    const primerError = Object.values(xhr.responseJSON.errors)[0][0];
                    errorMsg = primerError;
                } else if (xhr.responseJSON.mensaje) {
                    errorMsg = xhr.responseJSON.mensaje;
                }
            }
            alertaError(errorMsg);
        },
    });
}

function verificarRepresentado(data, url) {
    $.ajax({
        url: url,
        type: "POST",
        data: data,
        success: function (response) {
            if (response.status === true) {
                alertaCambiarRepresentante(data);
            } else {
                asignarRepresentante(data);
            }
        },
        error: function (xhr) {
            console.error(xhr.responseText);
            let errorMsg = "Ocurrió un error al verificar la relación.";
            if (xhr.responseJSON && xhr.responseJSON.mensaje) {
                errorMsg = xhr.responseJSON.mensaje;
            }
            alertaError(errorMsg);
        }
    });
}

function cambiarRepresentante(data) {
    data._method = "PUT";

    return new Promise((resolve, reject) => {
        $.ajax({
            url: "/generales/cambiarRepresentante",
            type: "POST",
            data: data,
            success: function (response) {
                resolve({
                    status: response.status,
                    mensaje: response.mensaje
                });
            },
            error: function () {
                reject(false);
            }
        });
    });
}



function asignarRepresentante (data) {
    let url = "/generales/asignar_representante";

    $.ajax ({
        url: url,
        type: "POST",
        data,
        success: function (response) {
            if (response.status === "error") {
                alertaError(response.mensaje);
            }  else {
                alertaExitoRelacion(response.mensaje, url);
            }
        },
        error: function (xhr) {
            console.error(xhr.responseText);
            let errorMsg = "Ha ocurrido un error al enviar los datos";
            if (xhr.responseJSON) {
                if (xhr.responseJSON.errors) {
                    const primerError = Object.values(xhr.responseJSON.errors)[0][0];
                    errorMsg = primerError;
                } else if (xhr.responseJSON.mensaje) {
                    errorMsg = xhr.responseJSON.mensaje;
                }
            }
            alertaError(errorMsg);
        },
    })
}

function finalizarAnioEscolar (data, url) {
    $.ajax ({
        url: url,
        type: "POST",
        data,
        success: function (response) {
            if (response.status === "error") {
                alertaError(response.mensaje);
            }  else {
                alertaExitoFinAnio(response.mensaje, url);
            }
        },
        error: function (xhr) {
            console.error(xhr.responseText);
            let errorMsg = "Ha ocurrido un error al enviar los datos";
            if (xhr.responseJSON) {
                if (xhr.responseJSON.errors) {
                    const primerError = Object.values(xhr.responseJSON.errors)[0][0];
                    errorMsg = primerError;
                } else if (xhr.responseJSON.mensaje) {
                    errorMsg = xhr.responseJSON.mensaje;
                }
            }
            alertaError(errorMsg);
        },
    })
}

function validarCampos(data) {
    for (const [key,value] of Object.entries(data)) {

        // Verificamos que sea un string para poder aplicarle el trim
        if (typeof value === "string") {
            data[key] = value.trim();
        }

        // Si algun campo esta vacio
        if (data[key] === "") {
            alertaCamposIncompletos();
            return false
        }

    }
    return true;
}

function caracteresCedula(event) {
    let maxLength = 12;
    let input = event.target;
    let regex = /^[0-9]$/; // Solo permite números (0-9)

    // Lista de teclas permitidas además de los números
        let allowedKeys = [
        "Backspace",
        "Delete",
        "ArrowLeft",
        "ArrowRight",
        "Tab",
        "Enter",
        "Shift",
        "Control",
        "Meta",
        "Home",
        "End"
    ];

    // Permitir combinaciones de teclas para copiar, pegar, cortar y seleccionar todo
    if ((event.ctrlKey || event.metaKey) && ["a", "c", "v", "x", "A", "C", "V", "X"].includes(event.key)) {
        return;
    }

    // Bloquear si no es un número o una tecla permitida
    if (!regex.test(event.key) && !allowedKeys.includes(event.key)) {
        event.preventDefault();
        return;
    }

    // Bloquear si ya hay 10 caracteres y no es una tecla de borrado o navegación
    if (input.value.length >= maxLength && !["Backspace", "Delete", "ArrowLeft", "ArrowRight"].includes(event.key)) {
        event.preventDefault();
    }
}


/////////// Inicio Funciones Ejecutadas en los Formularios de Crear Estudiante y Representante ///////////

// Función para validar campos de texto
function validarTexto(elemento, regex, mensaje) {
    if (!regex.test(elemento.val().trim())) {
        mostrarError(elemento, mensaje);
        return false;
    }
    return true;
}

// Función para validar selects
function validarSelect(elemento, mensaje) {
    if (elemento.val() === null || elemento.val() === "") {
        mostrarError(elemento, mensaje);
        return false;
    }
    return true;
}

//Función para validar Date
function validarFechaNacimiento(elemento, mensaje) {
    const fecha_Nacimiento = elemento.val();
    const partesFecha = fecha_Nacimiento.split('-');
    const year = parseInt(partesFecha[0], 10);
    const month = parseInt(partesFecha[1], 10) - 1; // Los meses en JavaScript son 0-indexados
    const day = parseInt(partesFecha[2], 10);

    const fechaNac = new Date(year, month, day);

    if (isNaN(fechaNac)) {
        mostrarError(elemento, "Por favor, ingrese una fecha válida.");
        return false;
    }

    const hoy = new Date();
    let edad = hoy.getFullYear() - fechaNac.getFullYear();
    const mes = hoy.getMonth() - fechaNac.getMonth();
    const dia = hoy.getDate() - fechaNac.getDate();

    if (mes < 0 || (mes === 0 && dia <= 0)) {
        edad--;
    }

    const formulario = elemento.data('formulario');

    if(formulario === 'estudiante'){
        if (edad < 5 || edad >= 12) {
            mostrarError(elemento, mensaje);
            return false;
        }
    } else if(formulario === 'representante'){
        if (edad < 18) {
            mostrarError(elemento, mensaje);
            return false;
        }
    }
    return true;
}

// Función para mostrar el error    
function mostrarError(elemento, mensaje) {
    elemento.css("border", "2px solid red");
    if (elemento.next(".mensaje-error").length === 0) {
        elemento.after(`<small class="mensaje-error text-danger">${mensaje}</small>`);
    }
}

// Función para limpiar el error
function limpiarError(elemento) {
    elemento.css("border", "");
    elemento.next(".mensaje-error").remove();
}

function regresar (divBoton) {
    seccion = divBoton.parent();
    seccion.removeClass("mostrar")
    seccion.addClass("ocultar");

    anteriorSeccion = seccion.prev();
    anteriorSeccion.removeClass("ocultar");
    anteriorSeccion.addClass("mostrar");
}

function avanzar (seccion) {
    seccion.removeClass("mostrar")
    seccion.addClass("ocultar");

    siguienteSeccion = seccion.next();
    siguienteSeccion.removeClass("ocultar");
    siguienteSeccion.addClass("mostrar");
}

/////////// Fin Funciones Ejecutadas en los Formularios de Crear Estudiante y Representante ///////////

// Función para Validación de Contraseña FRONTEND
function validarContraseñaFrontEnd (newPassword, confirmPassword) {
    // Crea un array para guardar los errores de validación
    const erroresValidacion = [];

    // Definir expresiones regulares para la validación
    const hasLowercase = /[a-z]/.test(newPassword);
    const hasUppercase = /[A-Z]/.test(newPassword);
    const hasNumber = /[0-9]/.test(newPassword);
    const hasSpecialChar = /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(newPassword);

    // // Validar la contraseña
    if (!newPassword || !confirmPassword) {
        erroresValidacion.push("Debe completar la nueva contraseña y su confirmación.");
    }
    if (newPassword !== confirmPassword) {
        erroresValidacion.push("Las contraseñas no coinciden.");
    }
    if (newPassword.length < 8) {
        erroresValidacion.push("Al menos 8 caracteres");
    }
    if (newPassword.length > 64) {
        erroresValidacion.push("Máximo 64 caracteres.");
    }
    if (!hasLowercase) {
        erroresValidacion.push("Al menos una letra minúscula.");
    }
    if (!hasUppercase) {
        erroresValidacion.push("Al menos una letra mayúscula.");
    }
    if (!hasNumber) {
        erroresValidacion.push("Al menos un número.");
    }
    if (!hasSpecialChar) {
        erroresValidacion.push("Al menos un carácter especial.");
    }

    // Si hay errores, muestra una sola alerta con todos los mensajes
    if (erroresValidacion.length > 0) {
        const mensajeFinal = "<b>Contraseña inválida</b><br>" + erroresValidacion.join('<br>');
        Swal.fire({
            icon: "warning",
            title: "Advertencia",
            html: mensajeFinal,
        });
        return false; // Detenemos la función si hay errores
    }
    return true;
}

// Función de icono para Ver/Ocultar contraseña
function iconoContrasena(toggleSelector){
    $(toggleSelector).on('click', function(e) {
        e.preventDefault();

        // Busca el input de contraseña, independientemente de la estructura
        let input = $(this).siblings('.input-control, .form-control');

        // Si no lo encuentra como hermano, busca dentro del contenedor padre
        if (input.length === 0) {
            input = $(this).closest('.input-container, .input-group').find('.input-control, .form-control');
        }

        const iconContainer = $(this);

        if (input.attr('type') === 'password') {
            input.attr('type', 'text');
            iconContainer.html(eyeSlashIconSvgContent);
            iconContainer.find('svg').attr('aria-label', 'Ocultar contraseña');
        } else {
            input.attr('type', 'password');
            iconContainer.html(eyeIconSvgContent);
            iconContainer.find('svg').attr('aria-label', 'Mostrar contraseña');
        }

        input.focus();
    });
}

// ==========================================================
// Función para redirigir al formulario de asignar representante
// (agregada para solucionar el error "V is not defined")
// ==========================================================
function redirigirAsignarRepresentante(cedulaEstudiante) {
    if (!cedulaEstudiante) return;
    window.location.href = `/generales/asignar_representante?cedula_estudiante=${encodeURIComponent(cedulaEstudiante)}`;
}