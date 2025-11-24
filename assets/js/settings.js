// assets/js/settings.js

// No filtrar TODA la funcionalidad a window
(function () {
    const LOG = "[Settings]";   // DEBUG
    const DEBUG = false;         // activa logs si hace falta

    async function handleSettingsSubmit(e) {
        e.preventDefault();
        const form = $('#settings_form');
        try {
            // Recolectar datos del formulario
            const data = {
                username: form.find('input[name="username"]').val(),
                password: form.find('input[name="password"]').val(),
            };
            // Enviar vía POST con JWT al endpoint
            const response = await ApiClient.post("shopify/saveSettings", data);
            if (!response) {
                // Si es null, ApiClient ya mostró un Toast, simplemente salimos.
                // Si necesitas un manejo específico de error 401, lo añades aquí.
                return;
            }
            if (response.status === 'success') {
                showToast(response.message || 'Configuración guardada exitosamente.', 'success');
            } else {
                throw new Error(response.message || 'Error desconocido al guardar.');
            }
        } catch (error) {
            console.error(LOG, "Fallo al guardar:", error);
            if (DEBUG) console.error(LOG, "Fallo al guardar: ", error);
            const msg = (error.responseJSON && error.responseJSON.error) ? error.responseJSON.error : "Error de red o del servidor. Intenta de nuevo.";
            showToast('Error: ' + msg, 'danger');
        }
    }

    // Inicializar el listener después de que el DOM esté listo
    $(document).ready(function () {
        const form = $('#settings_form');
        if (form.length === 0) {
            if (DEBUG) console.error(LOG, "❌ Formulario con ID settings_form no encontrado.");
        } else {
            form.on('submit', handleSettingsSubmit);
            if (DEBUG) console.log(LOG, "✅ Listener de submit adjunto correctamente.");
        }
    });

    // Exponer helpers globales
    window.handleSettingsSubmit = handleSettingsSubmit;
})();