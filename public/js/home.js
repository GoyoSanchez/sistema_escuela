document.addEventListener('DOMContentLoaded', function () {
    const alertElement = document.getElementById('alert-data');
    if (alertElement) {
        const alertData = JSON.parse(alertElement.getAttribute('data-alert'));
        if (alertData) {
            Swal.fire({
                icon: alertData.type, // Tipo de alerta ('success', 'error', etc.)
                title: alertData.title, // Título de la alerta
                text: alertData.message, // Mensaje de la alerta
            });
        }
    }
});