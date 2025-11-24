// assets/js/appbridge.js

// No filtrar TODA la funcionalidad a window
(function () {
    const LOG = "[AppBridge]";        // DEBUG
    const DEBUG = false;              // activa logs si hace falta
    const DEFAULT_TIMEOUT = 10_000;   // ms

    let jwtToken = null;     // token actual
    let jwtExpiryTs = 0;     // epoch ms del exp
    let refreshTimer = null; // evita intervals duplicados

    /**
     * Función para asegurar que Shopify esté listo
     * 
     * @param {*} retries 
     * @returns Promise 
     */
    async function ensureShopifyReady(retries = 80) {
        return new Promise((resolve, reject) => {
            const tick = () => {
                if (window.shopify) return resolve(window.shopify);
                if (retries-- <= 0) return reject(new Error("Shopify global no disponible"));
                setTimeout(tick, 100);
            };
            tick();
        });
    }

    /**
     * Intenta usar exp del payload para cachear; si no, 50s
     * 
     * @returns token
     */
    async function refreshJwt() {
        const shopify = await ensureShopifyReady();
        const token = await shopify.idToken(); // App Bridge v4 | pedir el OIDC ID Token (reemplaza al getSessionToken de utils)
        if (DEBUG) console.log(LOG, "Token length:", token.length);
        try {
            // Separa el token por puntos (.), toma la segunda parte (payload) y reemplaza caracteres (Base64URL -> Base64 estándar)
            // para ser decodificado atob() y convertirlo en objeto JSON.parse()
            // - -> +
            // _ -> /
            const payload = JSON.parse(atob(token.split(".")[1].replace(/-/g, "+").replace(/_/g, "/")));
            // Si existe expiración (exp), lo convierte a milisegundos (exp * 1000)
            // Si no existe o hay error al decodificar, asigna una expiración provisional de 50 segundos desde el momento actual
            jwtExpiryTs = (payload.exp ? payload.exp * 1000 : Date.now() + 50_000);
        } catch {
            jwtExpiryTs = Date.now() + 50_000;
        }
        // DEBUG: Mostrar por consola la fecha exacta de expiración
        if (DEBUG) console.log(LOG, "Token renovado; exp:", new Date(jwtExpiryTs).toISOString());
        jwtToken = token;
        return token;
    }

    /**
     * Renueva si faltan <30s para expirar
     * 
     * @returns jwtToken
     */
    async function getValidJwt() {
        if (!jwtToken || Date.now() > (jwtExpiryTs - 30_000)) {
            await refreshJwt();
            if (DEBUG) console.log(LOG, "Renovando (quedan <30s)");
        }
        return jwtToken;
    }

    // Primer refresh + auto-refresh cada 50s
    refreshJwt().catch(() => { /* silencioso */ });
    if (refreshTimer) clearInterval(refreshTimer);
    refreshTimer = setInterval(() => {
        // refreshJwt().catch(() => { }); 
        Promise.resolve(refreshJwt()).catch(() => { /* manejar/loguear */ });
    }, 50_000);

    // Logs útiles
    // setTimeout(() => {
    //     if (!window.shopify) {
    //         console.error(LOG, "⚠️ Shopify global no disponible. Verifica el script CDN en <head> y que se ejecute dentro del Admin (iframe).");
    //     } else {
    //         console.log(LOG, "✅ App Bridge listo (shopify global):", window.shopify);
    //     }
    // }, 1000);

    // DEBUG: avisa si no está embebida, agregar al window si se va a usar
    // function checkEmbedding() {
    //     const embedded = window.top !== window.self;
    //     if (!embedded) console.error(LOG, "App no embebida; abrir desde admin.shopify.com");
    // }

    // Exponer helpers globales
    window.getValidJwt = getValidJwt;
    window.refreshJwt = refreshJwt;
})();