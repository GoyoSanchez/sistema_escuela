$(document).ready(function () {

    // Función para manejar el icono de la contraseña
    iconoContrasena('.password-toggle-icon');

    // Vista Formulario Crear Usuario
    if (document.getElementById("registroUsuarioForm")) {

        let url = "/seguridad/crear_usuario";
        let regexCedula = /^[1-9][0-9]{5,8}$/; // Misma regex que se usa en el modelo Representante
        let regexNombresApellidos = /^[A-Za-zÁáÉéÍíÓóÚúÑñ ]+$/; // Misma regex que se usa en el modelo Representante


        $("#registroUsuarioForm").on("submit", function (e) {
            e.preventDefault();

            let isValid = true; //Bandera para verificar si todos los campos son validos
    
            // Validar Cédula
            if (!validarTexto($("#cedula"), regexCedula, "Debe Ingresar una Cédula Válida")) isValid = false;
    
            // Validar Nombre
            if (!validarTexto($("#nombre"), regexNombresApellidos, "Debe Ingresar un Formato de Nombre Válido")) isValid = false;

            // Validar tipo de usuario
            if (!validarSelect($("#tipo_usuario"), "Debe seleccionar el Tipo de Usuario.")) isValid = false;



            if (isValid) {
                Swal.fire({
                    title: "¿Está seguro de crear este usuario?",
                    text: "Una vez creado, no podrá eliminarlo.",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Sí, crear usuario",
                    cancelButtonText: "Cancelar"
                }).then((result) => {
                    if (result.isConfirmed) {
                        let data = {
                            // Datos personales
                            nombreCompleto: $("#nombre").val(),
                            cedula: $("#cedula").val(),
                            id_rol: $("#tipo_usuario").val(),
        
                            _token: $('meta[name="csrf-token"]').attr("content"),
                        };
        
                        let campos = validarCampos(data);
        
                        if (campos) {
                            enviarDatosRegistroUsuario(data, url);
                        }
                    }
                });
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


    }

    // Autentificación de usuario y selección de opción --GESTIONAR CUENTA--
    if (document.getElementById("gestionarCuentaForm")) {
        $('#gestionarCuentaForm').on('submit', function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            var url = $(this).attr('action');
            var currentPassword = $('#currentPassword').val();

            // Validar si el campo de contraseña está vacío
            if (currentPassword.trim().length === 0) {
                camposRequeridos('Por favor, ingrese su contraseña para continuar.');
                return; // Detener el envío si el campo está vacío
            }

            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        $('#currentPassword').val(''); // Limpiar el campo
                        window.location.href = response.redirect_url;
                    } else if (response.message) {
                        $('#currentPassword').val(''); // Limpiar el campo
                        mostrarAlertaError(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                    $('#currentPassword').val(''); // Limpiar el campo
                    mostrarAlertaError('Ha ocurrido un error al validar la contraseña.');
                }
            });
        });
    }

    //Cambio de contraseña del usuario
    if (document.getElementById("cambiarContrasena")) {
        $('#cambiarContrasena').on('submit', function(e) {
            e.preventDefault();

            // Asegurar de llenar los campos
            const currentPassword = $('#currentPassword').val().trim();
            const newPassword = $('#newPassword').val().trim();
            const confirmPassword = $('#confirmPassword').val().trim();

            // if (!currentPassword || !newPassword || !confirmPassword) {
            //     camposRequeridos('Por favor, completa todos los campos para cambiar tu contraseña.');
            //     return; // Detiene la ejecución si algún campo está vacío
            // }

            // Llamamos a la función para validar la contraseña FRONTEND
            // if (!validarContraseñaFrontEnd(newPassword, confirmPassword)) {
            //     return; // Si la validación falló, detenemos la función aquí
            // }

            alertaConfirmacion('¿Deseas cambiar tu contraseña?')
            .then((result) => {
                if (result.isConfirmed) {
                    let url = $(this).attr('action'); // Obtiene la URL del atributo action del formulario
                    let data = $(this).serialize(); // Serializa los datos del formulario

                    $.ajax({
                        url: url,
                        type: 'POST',
                        data: data,
                        success: function(response) {
                            if (response.status === 'success') {
                                alertaExito('¡Contraseña cambiada!', response.message, function() {
                                    if (response.redirect_url) {
                                        window.location.href = response.redirect_url;
                                    } else {
                                        // Si por alguna razón falla la URL, forzar la recarga
                                        window.location.reload(); 
                                    }
                                });
                            }
                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);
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
                                mostrarAlertaError('Ha ocurrido un error inesperado. Por favor, intente de nuevo más tarde.');
                            }
                        }
                    });
                }
            });
        });
    }


    //Cambio de preguntas de seguridad del usuario
    if (document.getElementById("cambiarPreguntasSeguridad")) {

        // Selección de las preguntas de seguridad a actualizar
        $('.cambiar-pregunta-check').on('change', function() {
            const index = $(this).attr('id').split('_')[2];
            const preguntaSelect = $('#pregunta' + index);
            const respuestaInput = $('#respuesta' + index);

            preguntaSelect.prop('disabled', !this.checked);
            respuestaInput.prop('disabled', !this.checked);
        });

        // Habilitar botón para la actualización de las preguntas
        const guardarPreguntasBtn = $('#btnGuardarPreguntas');
        const cambiarPreguntaChecks = $('.cambiar-pregunta-check');

        // Inicialmente deshabilitar el botón
        guardarPreguntasBtn.prop('disabled', true);

        cambiarPreguntaChecks.on('change', function() {
            const contenedor = $(this).closest('.mb-3.d-flex');
            const preguntaSelect = contenedor.find('.select-pregunta');
            const respuestaInput = contenedor.find('input[type="text"]');
            const selectorDiv = contenedor.find('.bg-darker-secondary, .bg-success');

            preguntaSelect.prop('disabled', !this.checked);
            respuestaInput.prop('disabled', !this.checked);

            if (this.checked) {
                selectorDiv.removeClass('bg-darker-secondary').addClass('bg-success text-white');
            } else {
                selectorDiv.removeClass('bg-success text-white').addClass('bg-darker-secondary text-secondary');
            }

            let algunaSeleccionada = false;
            cambiarPreguntaChecks.each(function() {
                if ($(this).prop('checked')) {
                    algunaSeleccionada = true;
                    return false;
                }
            });
            guardarPreguntasBtn.prop('disabled', !algunaSeleccionada);
        });

        // Confirmación de la actualización de las preguntas de seguridad
        $('#btnGuardarPreguntas').click(function() {
            let algunaRespuestaVacia = false;
            $('.cambiar-pregunta-check:checked').each(function() {
                const index = $(this).attr('id').split('_')[2];
                const respuestaInput = $('#respuesta' + index);
                if (respuestaInput.val().trim() === '') {
                    algunaRespuestaVacia = true;
                    return false; // Rompe el bucle al encontrar una respuesta vacía
                }
            });

            if (algunaRespuestaVacia) {
                camposRequeridos('Por favor, completa todos los campos para cambiar tus preguntas de seguridad.');
                return; // Detiene la ejecución si alguna respuesta está vacía
            }

            alertaConfirmacion("¿Deseas cambiar tus preguntas de seguridad?")
            .then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: $('#cambiarPreguntasSeguridad').attr('action'),
                        type: 'POST',
                        data: $('#cambiarPreguntasSeguridad').serialize(),
                        dataType: 'json',
                        success: function(response) {
                            if (response.success) {
                                alertaExito('¡Preguntas actualizadas!', response.message, function() {
                                    if (response.redirect_url) {
                                        window.location.href = response.redirect_url;
                                    } else {
                                        // Si por alguna razón falla la URL, forzar la recarga
                                        window.location.reload(); 
                                    }
                                });
                            } else {
                                mostrarAlertaError('Hubo un problema al guardar las preguntas.');
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error(error);
                            mostrarAlertaError('Ha ocurrido un error al enviar la solicitud.');
                        }
                    });
                }
            });
        });


    }

    if (document.getElementById("formDesactivarUsuario")) {
        $("#btnDesactivarUsuario").on("click", function () {
            alertaConfirmacion('¿Deseas desactivar este usuario?')
            .then((result) => {
                if (result.isConfirmed) {
                    $("#formDesactivarUsuario").submit();
                }
            });
        });
    }

    if (document.getElementById("formActivarUsuario")) {
        $("#btnActivarUsuario").on("click", function () {
            alertaConfirmacion('¿Deseas activar este usuario?')
            .then((result) => {
                if (result.isConfirmed) {
                    $("#formActivarUsuario").submit();
                }
            });
        });
    }

    if (document.getElementById("formResetPassword")) {
        $("#btnResetPassword").on("click", function () {
            alertaConfirmacion('¿Está seguro de reiniciar la contraseña de este usuario?')
            .then((result) => {
                if (result.isConfirmed) {
                    $("#formResetPassword").submit();
                }
            });
        });
    }

    if (document.getElementById("actualizarDataUsuario")) {
        $("#actualizarUsuarioForm").on("submit", function(e) {
            e.preventDefault();

            let data = {
                cedula_actual: $("#cedula_actual").val(),
                cedula: $("#cedula").val(),
                nombre: $("#nombre").val(),
                _token: $('meta[name="csrf-token"]').attr("content")
            };

            let url = "/seguridad/actualizar/usuario";
            let campos = validarCampos(data);

            if (campos) {
                let cedulaActual = $("#cedula_actual").val();
                let nombreActual = $("#nombre_actual").val();

                if (data.cedula === cedulaActual && data.nombre === nombreActual) {
                    alertaAdvertencia('No se han detectado cambios para actualizar.');
                    return;
                }

                alertaConfirmacion('¿Deseas actualizar la información de este usuario?')
                .then((result) => {
                    if (result.isConfirmed) {
                        enviarDatosActualizar(data, url, data.cedula, "Usuario");
                    }
                });
            }
        });
    }
});


// 1. Función para desactivar las preguntas de seguridad que ya han sido seleccionadas.
// 2. Se debe llamar cada vez que se selecciona una pregunta de seguridad con un onclick.
// 3. Las preguntas de seguridad se deben vincular con la clase .select-pregunta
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

// Función para Validar el filtro de los logs
if (document.getElementById("filtrarLogsRutas")) {
    const max_length_usuario = 60;
    const min_length_usuario = 2;
    const max_length_ruta = 150;
    const min_length_ruta = 3;
    
    $('#filtrarLogsRutas').on('submit', function(e) {

        const form = $(this);
        const ruta = form.find('input[name="ruta"]').val().trim();
        const usuario = form.find('input[name="usuario"]').val().trim();
        const fechaDesde = form.find('input[name="fecha_desde"]').val().trim();
        const fechaHasta = form.find('input[name="fecha_hasta"]').val().trim();
        
        let error = false; // Flag para rastrear si se detiene el formulario
        
        // Validación del campo Usuario (Nombre o Cédula)
        if (usuario.length > 0) { // Solo validamos si el campo no está vacío
            
            if (usuario.length < min_length_usuario) {
                alertaAdvertencia(`La búsqueda por Usuario (nombre/cédula) debe contener al menos ${min_length_usuario} caracteres.`);
                error = true;
            } 
            
            // Usamos 'else if' para no mostrar dos alertas al mismo tiempo si es muy largo y muy corto
            else if (usuario.length > max_length_usuario) {
                alertaAdvertencia(`La búsqueda por Usuario (nombre/cédula) no debe exceder los ${max_length_usuario} caracteres.`);
                error = true;
            }
        }

        // Validación del campo Ruta
        if (ruta.length > 0) { // Solo validamos si el campo no está vacío

            if (ruta.length < min_length_ruta) {
                alertaAdvertencia(`La búsqueda por Ruta debe contener al menos ${min_length_ruta} caracteres.`);
                error = true;
            } 
            
            else if (ruta.length > max_length_ruta) {
                alertaAdvertencia(`La búsqueda por Ruta no debe exceder los ${max_length_ruta} caracteres.`);
                error = true;
            }
        }

        // Validación de rango de fechas
        
        // Regla 1: Si se ingresa una fecha, la otra también debe estar
        if ((fechaDesde && !fechaHasta) || (!fechaDesde && fechaHasta)) {
            alertaAdvertencia('Para filtrar por fecha, debe ingresar tanto la fecha "Desde" como la fecha "Hasta".');
            error = true;
        } 
        
        // Regla 2: La fecha "Desde" no puede ser posterior a la fecha "Hasta"
        else if (fechaDesde && fechaHasta) {
            const dateDesde = new Date(fechaDesde);
            const dateHasta = new Date(fechaHasta);

            if (dateDesde > dateHasta) {
                alertaAdvertencia('La fecha "Desde" no puede ser posterior a la fecha "Hasta".');
                error = true;
            }
        }

        // Detenemos el envío si ocurre algún error
        if (error) {
            e.preventDefault(); // Detener el envío del formulario
            return false;
        }
    });
};
