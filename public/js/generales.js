$(document).ready(function () {

    // --------------------- Asignar representante ------------------------------
    if (document.getElementById("asignarRepresentanteForm")) {
        $("#asignarRepresentanteForm").on("submit", function (e) {
            e.preventDefault();

            let url = "/generales/verificar_representante";

            let data = {
                cedula_estudiante: $("#cedula_estudiante").val(),
                cedula_representante: $("#cedula_representante").val(),
                id_parentesco: $("#parentesco").val(),

                _token: $('meta[name="csrf-token"]').attr("content")
            };

            let campos = validarCampos(data);

            if (campos) {
                verificarRepresentado(data, url);
            }

        })

    // --------------------- Terminar Año escolar ------------------------------
    } else if (document.getElementById("finalizarAnioEscolar")) {
        $("#finalizarAnioEscolar").on("submit", function (e) {
            e.preventDefault();

            let url = "/generales/terminar_año";
            let checkbox = document.getElementById('confirmar');


            let data = {
                _token: $('meta[name="csrf-token"]').attr("content")
            };

            // Verificamos si el checkbox esta marcado
            if (checkbox.checked) {
                finalizarAnioEscolar(data, url)
            }

        })

    // --------------------- Asignacion masiva estudiantes a grados ------------------------------
    } else if (document.getElementById("asignacion_masiva_estudiantes")) {
        // Manejadores para los botones de seleccionar/deseleccionar todos
        $("#seleccionar_todos").on("click", function() {
            $('input[name="estudiantes[]"]').prop('checked', true);
        });

        $("#deseleccionar_todos").on("click", function() {
            $('input[name="estudiantes[]"]').prop('checked', false);
        });

        $("#asignacion_masiva_estudiantes").on("submit", function (e) {
            e.preventDefault();

            let url = "/generales/asignar_grado";

            let checkboxes = document.querySelectorAll('input[name="estudiantes[]"]:checked');
        
            // Crear un arreglo para almacenar los valores
            let estudiantes = Array.from(checkboxes).map(checkbox => checkbox.value);
            let grado_seleccionado = $("#grado_seleccionado").val();
            let seccion_seleccionada = $("#seccion_seleccionada").val();


            let data = {
                grado_seleccionado,
                seccion_seleccionada,
                estudiantes,
                _token: $('meta[name="csrf-token"]').attr("content")
            };

            console.log(data);

            let campos = validarCampos(data);

            if (campos) {
                finalizarAnioEscolar(data, url);
            }

        })
    }

});

function activarBoton() {
    let checkbox = document.getElementById('confirmar');
    let button = document.getElementById('finalizarBoton');
    button.disabled = !checkbox.checked;
}