$(document).ready(function() {

    // Reporte de Estudiantes
    if (document.getElementById("reporteEstudiantess")) {
        
        $(function () {

            // --- lógica específica de Estudiantes Activos ---
            $('#edad').on('change', function () {
              $('#rangos_edades').toggleClass('d-none', $(this).val() !== 'rango');
            });
          
            $('#reporteEstudiantesActivos').on('submit', function (e) {
              e.preventDefault();
              const data = {
                tipo_reporte: 'activos',
                genero: $('#genero').val(),
                grado : $('#grado').val(),
                seccion: $('#seccion').val(),
                edad  : $('#edad').val()
              };
              if (data.edad === 'rango') {
                data.edad_inicio = $('#edad_inicio').val();
                data.edad_fin    = $('#edad_fin').val();
              }
              generaUrl('/reportes/estudiantes/generar', data);
            });
          
            // --- lógica específica de Estudiantes Históricos ---
            $('#anio').on('change', function () {
              $('#rangos_anios').toggleClass('d-none', $(this).val() !== 'rango');
            });
          
            $('#reporteEstudiantesHistorico').on('submit', function (e) {
              e.preventDefault();
              const data = {
                tipo_reporte: 'historico',
                genero : $('#genero_historico').val(),
                grado  : $('#grado_historico').val(),
                seccion: $('#seccion_historico').val(),
                anio   : $('#anio').val()
              };
              if (data.anio === 'rango') {
                data.anio_inicio = $('#anio_inicio').val();
                data.anio_fin    = $('#anio_fin').val();
              }
              generaUrl('/reportes/estudiantes/generar_historico', data);
            });
          
            // helper común
            function generaUrl(base, datos) {
              for (const k in datos) if (datos[k] === 'todos') delete datos[k];
              const qs = $.param(datos);
              window.open(`${base}?${qs}`, '_blank',
                          'width=800,height=600,scrollbars=yes,resizable=yes');
            }
          
            // --- selector de formulario visible ---
            $('#tipo_reporte').on('change', function () {
              const tipo = $(this).val();
              $('#reporteEstudiantesActivos').toggle(tipo === 'activos');
              $('#reporteEstudiantesHistorico').toggle(tipo === 'inactivos');
            });
          });
        

    } else if (document.getElementById("reporteRepresentantes")) {

        $("#reporteRepresentantes").on("submit", function (e) {
            e.preventDefault();

            let data = {
                rep_genero: $("#rep-genero").val(),
                rep_parentesco: $("#rep-parentesco").val(),
                est_genero: $("#est-genero").val(),
                est_grado: $("#est-grado").val(),
                est_seccion: $("#est-seccion").val(),
            }

            let campos = validarCampos(data);

            if (campos) {
                Object.keys(data).forEach(function (key) {
                    if (data[key] == "todos") {
                        // Eliminamos la clave para que no se agregue a la url
                        delete data[key];
                    }
                })

                let queryString = $.param(data);
                let windowFeatures = 'width=800,height=600,scrollbars=yes,resizable=yes';
                window.open(`/reportes/representantes/generar?${queryString}`, "_blank", windowFeatures);
            }

        })


    // reportes/representantes/generar
    } else if (document.getElementById("reporteRepresentantesInteractivo")) {

        document.querySelector('.reporte-representante').addEventListener('click', function(e) {
            const repRow = e.target.closest('.reporte-representante-rep');
            if (!repRow) return;
        
            const idx = repRow.dataset.idx;
            document.querySelectorAll(`.reporte-representante-est.idx-${idx}`).forEach(estRow => {
                estRow.classList.toggle('reporte-oculto');
            });
        });
    }
});



function mostrarTipoReporte() {
    // Ocultamos ambos divs
    document.getElementById('reporteEstudiantesActivos').style.display = 'none';
    document.getElementById('reporteEstudiantesHistorico').style.display = 'none';

    // Mostramos el contenido segun la seleccion del usuario
    let tipoReporte = document.getElementById('tipo_reporte').value;
    
    if (tipoReporte === 'activos') {
        document.getElementById('reporteEstudiantesActivos').style.display = 'block';
    } else if (tipoReporte === 'inactivos') {
        document.getElementById('reporteEstudiantesHistorico').style.display = 'block';
    }
}

function imprimirSoloRepresentantes() {
    document.body.classList.add('solo-representantes');

    // Crear estilo dinámico para orientación vertical
    const style = document.createElement('style');
    style.id = 'print-orientation';
    style.innerHTML = `@page { size: portrait; margin: 1cm; }`;
    document.head.appendChild(style);

    window.print();

    setTimeout(() => {
        document.body.classList.remove('solo-representantes');
        const existing = document.getElementById('print-orientation');
        if (existing) existing.remove();
    }, 1000);
}

function imprimirConEstudiantes() {
    document.body.classList.remove('solo-representantes');

    // Restaurar orientación horizontal
    const style = document.createElement('style');
    style.id = 'print-orientation';
    style.innerHTML = `@page { size: landscape; margin: 1cm; }`;
    
    // Eliminar estilos previos si existen
    const existing = document.getElementById('print-orientation');
    if (existing) existing.remove();

    document.head.appendChild(style);

    window.print();

    setTimeout(() => {
        const cleanup = document.getElementById('print-orientation');
        if (cleanup) cleanup.remove();
    }, 1000);
}