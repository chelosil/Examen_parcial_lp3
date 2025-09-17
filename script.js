console.log("Página cargada y lista");
    // Configurar event listeners cuando el DOM esté completamente cargado
    document.addEventListener('DOMContentLoaded', function () {
        // Botón principal
        document.getElementById('alertButton').addEventListener('click', function () {
            showAlert('¡Bienvenido! Gracias por visitar nuestro sitio web. Esta es una alerta personalizada.');
        });
        // Función para mostrar alerta
        function showAlert(message) {
            alert(message);
        }
    });