$(document).ready(function () {

    // Funcion para manejar el icono de la contraseña
    iconoContrasena('.password-toggle-icon');

    // --------------------- Formulario de inicio de sesión ------------------------------
    if (document.getElementById("loginForm")) {
        $("#loginForm").on("submit", function (e) {
            e.preventDefault();

            let url = "/login";

            let data = {
                cedula: $("#cedula").val(),
                password: $("#password").val(),
                _token: $('meta[name="csrf-token"]').attr("content")
                
            };

            let campos = loginValidarCampos(data);

            if (campos) {
                iniciarSesion(data, url);
            }
        });

    } else if (document.getElementById("preguntas_seguridad")) {

        Swal.fire({
            title: "Bienvenido",
            text: "Para continuar con tu inicio de sesión, te pedimos que completes las preguntas de seguridad.",
            icon: "info",
            confirmButtonText: "Entendido"
        })
    }

});

function LoginAlertaCamposIncompletos(campo = null) {
    if (campo === null) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Por favor, asegurese de completar todos los campos',
            backdrop: false,
        });
    } else {    
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: `El campo ${campo} no puede estar vacio. Por favor, complétalo`,
            backdrop: false,
        });
    }
}

function loginValidarCampos(data) {
    for (const [key,value] of Object.entries(data)) {

        // Verificamos que sea un string para poder aplicarle el trim
        if (typeof value === "string") {
            data[key] = value.trim();
        }

        // Si algun campo esta vacio
        if (data[key] === "") {
            LoginAlertaCamposIncompletos();
            return false
        }
    }
    return true;
}

function iniciarSesion(data, url) {
    $.ajax({
        url: url,
        type: "POST",
        data: data,
        success: function (response) {
            if (response.status === "success") {
                window.location.href = "/inicio";
            } else if (response.status === "primera_vez") {
                window.location.href = "/login/completar-configuracion";
            } else {
                alertaFallaLogin(response.mensaje);
            }
        },
        error: function (xhr) {
            if (xhr.status === 422) {
                const response = xhr.responseJSON;
                if (response && response.errors) {
                    // Mapea los errores para obtener un array de mensajes únicos y claros
                    const allErrors = Object.values(response.errors).flat();
                    const uniqueErrors = [...new Set(allErrors)]; // Elimina mensajes duplicados si los hubiera
                    const errores = uniqueErrors.join("<br>");
                    alertaErrorValidacion("Error de Validación", errores);
                } else {
                    alertaErrorValidacion("Error de Validación", "Formato de error inesperado. Por favor, intente de nuevo.");
                }
            } else if (xhr.status === 401 || xhr.status === 403) {
                // Manejar errores de autenticación/autorización
                alertaErrorValidacion("Error de Acceso", xhr.responseJSON.message);
            } else {
                // Manejar cualquier otro tipo de error
                alertaFallaLogin('Ha ocurrido un error inesperado al iniciar sesión.');
            }
        },
    });
}

function alertaFallaLogin(mensaje) {
    Swal.fire({
        icon: "error",
        title: "Error de Validación", // Cambiado de 'mensaje' a un título fijo
        html: mensaje, // Usamos 'html' para que los <br> funcionen
        showConfirmButton: true,
        allowOutsideClick: true,
        backdrop: false,
    }).then(() => {
        // Limpiar campos
        $("#password").val("");
    })
}

function authMostrarError(mensaje, titulo = 'Error') {
    Swal.fire({
        icon: "error",
        title: titulo,
        text: mensaje,
        showConfirmButton: true,
        allowOutsideClick: true,
        backdrop: false,
    })
}

function authMostrarExito(titulo, mensaje, callback = null) {
    Swal.fire({
        icon: "success",
        title: titulo,
        text: mensaje,
        showConfirmButton: true,
        allowOutsideClick: true,
        backdrop: false,
    }).then(() => {
        if (callback) {
            callback();
        }
    })
}

function validarCampos(data) {
    for (const [key, value] of Object.entries(data)) {

        // Verificamos que sea un string para poder aplicarle el trim
        if (typeof value === "string") {
            data[key] = value.trim();
        }

        // Si algún campo está vacío
        if (data[key] === "") {
            alertaCamposIncompletos();
            return false;
        }
    }
    return true;
}

function validarPreguntas() {
    let seleccionadas = [];
    let selects = document.querySelectorAll('.select-pregunta');

    selects.forEach(select => {
        if (select.value !== "") {
            seleccionadas.push(select.value);
        }
    });

    selects.forEach(select => {
        let opciones = select.querySelectorAll('option');
        opciones.forEach(opcion => {
            opcion.disabled = (opcion.value !== "" && seleccionadas.includes(opcion.value) && select.value !== opcion.value);
        });
    });
}

function guardarRespuestas() {
    let respuestas = {};
    let seleccionadas = new Set();

    for (let i = 1; i <= 3; i++) {
        let pregunta = document.getElementById(`pregunta${i}`).value;
        let respuesta = document.getElementById(`respuesta${i}`).value;

        if (!pregunta || !respuesta) {
            alert("Debe completar todas las preguntas y respuestas.");
            return;
        }

        if (seleccionadas.has(pregunta)) {
            alert("No puedes seleccionar la misma pregunta más de una vez.");
            return;
        }

        seleccionadas.add(pregunta);
        respuestas[`pregunta${i}`] = pregunta;
        respuestas[`respuesta${i}`] = respuesta;
    }

    console.log("Respuestas guardadas:", respuestas);
    alert("Respuestas guardadas correctamente.");
}

function mostrarPaso2() {
    // Validar que se seleccionen y respondan las 3 preguntas
    for (let i = 1; i <= 3; i++) {
        const pregunta = document.getElementById(`pregunta${i}`).value;
        const respuesta = document.getElementById(`respuesta${i}`).value;
        if (!pregunta || !respuesta) {
            Swal.fire({
                icon: "warning",
                title: "Advertencia",
                text: "Debe completar todas las preguntas y respuestas."
            });
            return;
        }
    }

    // Cambiar la vista al paso 2
    document.getElementById('step1').classList.add('d-none');
    document.getElementById('step2').classList.remove('d-none');
    document.getElementById('form-title').innerText = "Crea tu nueva contraseña";
}

function guardarRespuestasYPassword() {
    // Crear objeto para almacenar los datos
    let data = {};

    // Recoger y asignar datos de las preguntas de seguridad
    for (let i = 1; i <= 3; i++) {
        let pregunta = document.getElementById(`pregunta${i}`).value;
        let respuesta = document.getElementById(`respuesta${i}`).value;

        // Validar que la pregunta y respuesta se hayan completado
        if (!pregunta || !respuesta) {
            Swal.fire({
                icon: "warning",
                title: "Advertencia",
                text: "Debe completar todas las preguntas y respuestas."
            });
            return;
        }

        data[`pregunta${i}`] = pregunta;
        data[`respuesta${i}`] = respuesta;
    }

    // Recoger los datos de las contraseñas
    const newPassword = document.getElementById('newPassword').value.trim();
    const confirmPassword = document.getElementById('confirmPassword').value.trim();

    // Llamamos a la función para validar la contraseña FRONTEND
    // if (!validarContraseñaFrontEnd(newPassword, confirmPassword)) {
    //     return; // Si la validación falló, detenemos la función aquí
    // }

    // Agregar la contraseña al objeto data
    data.newPassword = newPassword;
    data.newPassword_confirmation = confirmPassword;
    data._token = $('meta[name="csrf-token"]').attr("content");

    // Definir la URL de destino
    let url = "/login/completar-configuracion";

    // Enviar los datos por AJAX utilizando la función iniciarSesion
    iniciarSesion(data, url);
}

//////////////////////////////////////////////////////////////////////////////
////////////// Funcionalidad para recuperación de contraseña ///////////////
//////////////////////////////////////////////////////////////////////////////

document.addEventListener('DOMContentLoaded', function() {
    const forgotPasswordForm = document.getElementById('forgotPasswordForm');
    if (!forgotPasswordForm) return; // Si no estamos en la página de recuperación de contraseña, salir

    const securityQuestionsDiv = document.getElementById('security-questions');
    const newPasswordDiv = document.getElementById('new-password');
    let currentStep = 'cedula'; // cedula, questions, password

    forgotPasswordForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        if (currentStep === 'cedula') {
            const cedula = document.getElementById('cedula').value;
            try {
                const response = await fetch('/api/get-security-questions', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    },
                    body: JSON.stringify({ cedula })
                });

                const data = await parseJsonResponse(response);
                
                if (response.ok) {
                    if (data.questions && data.questions.length > 0) {
                        displaySecurityQuestions(data.questions);
                        currentStep = 'questions';
                    }
                } else {
                    authMostrarError(data.error || 'Usuario no encontrado o no tiene preguntas de seguridad configuradas.');
                }
            } catch (error) {
                console.error('Error:', error);
                authMostrarError(error.message || 'Error al procesar la solicitud.');
            }
        } else if (currentStep === 'questions') {
            const answers = [];
            document.querySelectorAll('.security-answer').forEach(input => {
                answers.push({
                    question_id: input.dataset.questionId,
                    answer: input.value
                });
            });

            try {
                const response = await fetch('/api/verify-security-answers', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    },
                    body: JSON.stringify({
                        cedula: document.getElementById('cedula').value,
                        answers
                    })
                });

                const data = await parseJsonResponse(response);
                
                if (response.ok) {
                    if (data.success) {
                        showNewPasswordForm();
                        currentStep = 'password';
                    } else {
                        authMostrarError(data.message || 'Las respuestas no son correctas. Por favor, inténtelo de nuevo.');
                    }
                } else {
                    throw new Error(data.error || 'Error al verificar las respuestas');
                }
            } catch (error) {
                console.error('Error:', error);
                authMostrarError(error.message || 'Error al verificar las respuestas.');
            }
        } else if (currentStep === 'password') {
            const newPassword = document.getElementById('new_password').value.trim();
            const confirmPassword = document.getElementById('new_password_confirmation').value.trim();

            // Llamamos a la función para validar la contraseña FRONTEND
            // if (!validarContraseñaFrontEnd(newPassword, confirmPassword)) {
            //     return; // Si la validación falló, detenemos la función aquí
            // }

            // if (newPassword !== confirmPassword) {
            //     authMostrarError('Las contraseñas no coinciden.');
            //     return;
            // }

            try {
                const response = await fetch('/api/reset-password', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    },
                    body: JSON.stringify({
                        cedula: document.getElementById('cedula').value,
                        newPassword: newPassword,
                        newPassword_confirmation: confirmPassword,
                    })
                });

                const data = await parseJsonResponse(response);
                
                if (response.ok) {
                    authMostrarExito('¡Éxito!', 'Contraseña actualizada correctamente.', function() {
                        window.location.href = '/login';
                    });
                } else {
                    if (data.errors) {
                        const errorMessages = formatearErroresRecuperarPassword(data.errors);
                        authMostrarError(errorMessages);
                    } else {
                        throw new Error(data.error || 'Error al actualizar la contraseña');
                    }
                }
            } catch (error) {
                console.error('Error:', error);
                authMostrarError(error.message || 'Error al actualizar la contraseña.');
            }
        }
    });

    async function parseJsonResponse(response) {
        try {
            return await response.clone().json();
        } catch (error) {
            const text = await response.text();
            const message = text && typeof text === 'string' && text.trim() !== ''
                ? 'Respuesta no válida del servidor. Intente nuevamente o contacte al administrador.'
                : 'Respuesta vacía del servidor. Intente nuevamente o contacte al administrador.';
            throw new Error(message);
        }
    }

    function displaySecurityQuestions(questions) {
        const questionsHTML = questions.map(q => `
            <div class="mb-3">
                <label class="form-label" for="respuesta${q.id}">${q.pregunta}</label>
                <input type="text" class="form-control security-answer" id="respuesta${q.id}" data-question-id="${q.id}" required placeholder="Ingrese su respuesta">
            </div>
        `).join('');

        securityQuestionsDiv.innerHTML = questionsHTML;
        securityQuestionsDiv.style.display = 'block';
        document.getElementById('cedula').readOnly = true;
        document.getElementById('cedula').disabled = true;
    }

    function showNewPasswordForm() {
        securityQuestionsDiv.style.display = 'none';
        newPasswordDiv.style.display = 'block';
        // Limpiar los campos de contraseña
        document.getElementById('new_password').value = '';
        document.getElementById('new_password_confirmation').value = '';
    }
});

function formatearErroresRecuperarPassword(errors) {
    if (!errors || typeof errors !== 'object') {
        return 'No se pudo validar la contraseña. Inténtalo de nuevo.';
    }

    const mensajes = new Set();
    const erroresPassword = Array.isArray(errors.newPassword) ? errors.newPassword : [];
    const erroresConfirmacion = Array.isArray(errors.newPassword_confirmation) ? errors.newPassword_confirmation : [];

    const tieneRequisitos = erroresPassword.some(mensaje => {
        const texto = mensaje.toLowerCase();
        return texto.includes('caracteres') ||
            texto.includes('mayúscula') ||
            texto.includes('mayuscula') ||
            texto.includes('minúscula') ||
            texto.includes('minuscula') ||
            texto.includes('número') ||
            texto.includes('numero') ||
            texto.includes('carácter especial') ||
            texto.includes('caracter especial');
    });

    const mensajeRequisitos = 'Tu contraseña debe tener al menos 8 caracteres y contener letras mayúsculas, minúsculas, un número y un carácter especial.';

    if (tieneRequisitos) {
        mensajes.add(mensajeRequisitos);
    }

    erroresPassword.forEach(mensaje => {
        const texto = mensaje.toLowerCase();
        if (texto.includes('no coinciden')) {
            mensajes.add('La contraseña y su confirmación deben coincidir.');
        } else if (!tieneRequisitos || (
            !texto.includes('caracteres') &&
            !texto.includes('mayúscula') &&
            !texto.includes('mayuscula') &&
            !texto.includes('minúscula') &&
            !texto.includes('minuscula') &&
            !texto.includes('número') &&
            !texto.includes('numero') &&
            !texto.includes('carácter especial') &&
            !texto.includes('caracter especial')
        )) {
            mensajes.add(mensaje);
        }
    });

    erroresConfirmacion.forEach(mensaje => mensajes.add(mensaje));

    const otrosErrores = Object.entries(errors)
        .filter(([campo]) => campo !== 'newPassword' && campo !== 'newPassword_confirmation')
        .map(([, lista]) => Array.isArray(lista) ? lista : [lista])
        .flat();

    otrosErrores.forEach(mensaje => mensajes.add(mensaje));

    if (mensajes.size === 0) {
        mensajes.add(mensajeRequisitos);
    }

    return Array.from(mensajes).join('\n');
}
