// ==========================================================
// ARCHIVO: estadisticas.js
// FUNCIÓN: Inicializar gráficos con Chart.js
// REQUIERE: Chart.js (cargado desde CDN en la vista)
// ==========================================================

document.addEventListener('DOMContentLoaded', function () {
    // Colores predeterminados
    const colores = [
        'rgba(54, 162, 235, 0.7)',
        'rgba(255, 99, 132, 0.7)',
        'rgba(255, 206, 86, 0.7)',
        'rgba(75, 192, 192, 0.7)',
        'rgba(153, 102, 255, 0.7)',
        'rgba(255, 159, 64, 0.7)',
        'rgba(199, 199, 199, 0.7)',
        'rgba(83, 102, 255, 0.7)',
    ];

    const coloresBordes = colores.map(c => c.replace('0.7', '1'));

    // 1. Estudiantes por Grado (barras)
    if (document.getElementById('graficoGrados')) {
        new Chart(document.getElementById('graficoGrados'), {
            type: 'bar',
            data: {
                labels: datos.grados,
                datasets: [{
                    label: 'Estudiantes',
                    data: datos.cantidadPorGrado,
                    backgroundColor: colores.slice(0, datos.grados.length),
                    borderColor: coloresBordes.slice(0, datos.grados.length),
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    }

    // 2. Personal por Cargo (barras horizontales)
    if (document.getElementById('graficoCargos')) {
        new Chart(document.getElementById('graficoCargos'), {
            type: 'bar',
            data: {
                labels: datos.cargos,
                datasets: [{
                    label: 'Personal',
                    data: datos.cantidadPorCargo,
                    backgroundColor: colores.slice(0, datos.cargos.length),
                    borderColor: coloresBordes.slice(0, datos.cargos.length),
                    borderWidth: 1
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: { beginAtZero: true }
                }
            }
        });
    }

    // 3. Carnets por Mes (línea)
    if (document.getElementById('graficoCarnetsMes')) {
        new Chart(document.getElementById('graficoCarnetsMes'), {
            type: 'line',
            data: {
                labels: datos.meses,
                datasets: [{
                    label: 'Carnets emitidos',
                    data: datos.carnetsPorMesData,
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 2,
                    tension: 0.3,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    }

    // 4. Evolución de Estudiantes (línea)
    if (document.getElementById('graficoEvolucion')) {
        new Chart(document.getElementById('graficoEvolucion'), {
            type: 'line',
            data: {
                labels: datos.mesesEvolucion,
                datasets: [{
                    label: 'Nuevos estudiantes',
                    data: datos.estudiantesEvolucionData,
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 2,
                    tension: 0.3,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    }

    // 5. Estudiantes por Género (pastel)
    if (document.getElementById('graficoGenero')) {
        new Chart(document.getElementById('graficoGenero'), {
            type: 'pie',
            data: {
                labels: datos.generos,
                datasets: [{
                    data: datos.cantidadPorGenero,
                    backgroundColor: colores.slice(0, datos.generos.length),
                    borderColor: coloresBordes.slice(0, datos.generos.length),
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }

    // 6. Personal por Estado (pastel)
    if (document.getElementById('graficoPersonalEstado')) {
        const labels = Object.keys(datos.personalEstados);
        const data = Object.values(datos.personalEstados);
        const coloresEstado = ['rgba(40, 167, 69, 0.7)', 'rgba(220, 53, 69, 0.7)'];
        const bordesEstado = ['rgba(40, 167, 69, 1)', 'rgba(220, 53, 69, 1)'];

        new Chart(document.getElementById('graficoPersonalEstado'), {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: coloresEstado,
                    borderColor: bordesEstado,
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }
});