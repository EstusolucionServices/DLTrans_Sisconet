// assets/js/main.js

$(document).ready(function () {
    // Ejemplo de verificación de token
    (async () => {
        const token = await getValidJwt();
        if (token) console.log("[Main] Token activo ✅");
        else console.warn("[Main] No se pudo obtener token ❌");
    })();
});
