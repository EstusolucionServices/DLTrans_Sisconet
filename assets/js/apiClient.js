// assets/js/apiClient.js

// No filtrar TODA la funcionalidad a window
(function () {
    const LOG = "[Api Client]";       // DEBUG
    const DEBUG = true;              // activa logs si hace falta
    const DEFAULT_TIMEOUT = 10_000;   // ms

    /**
     * 
     * @param {*} url 
     * @param {*} options 
     * @returns 
     */
    async function doFetchWithAuth(url, options = {}) {
        const token = await getValidJwt();
        const wantsJson = !(options.body instanceof FormData) && !((options.headers || {})["Content-Type"]);
        const headers = {
            ...(wantsJson ? { "Content-Type": "application/json" } : {}),
            Authorization: `Bearer ${token}`,
            ...(options.headers || {}),
        };
        const controller = new AbortController();
        const time = setTimeout(() => controller.abort(), options.timeout || DEFAULT_TIMEOUT);
        try {
            const response = await fetch(url, { ...options, headers, signal: controller.signal });
            if (DEBUG) console.log(LOG, "[doFetchWithAuth]", options.method || "GET", url, "→", response.status);
            return response;
        } finally {
            clearTimeout(time);
        }
    }

    // =========================
    // ApiClient
    // =========================
    const ApiClient = {
        async request(endpoint, options = {}) {
            try {
                // Enviar vía POST con JWT al endpoint
                const base = (window.BASE_URL || "").replace(/\/?$/, "/");
                const url = base + endpoint;

                let response = await doFetchWithAuth(url, options);

                // Reintento único si el token expiró en el camino
                if (response.status === 401) {
                    await refreshJwt().catch(() => { });
                    response = await doFetchWithAuth(url, options);
                    if (DEBUG) console.log(LOG, "[request->retry]", options.method || "GET", url, "→", response.status);
                } else if (response.status === 204) {
                    return null; // o {} si prefieres, pero sé consistente con tus callers
                }

                const contentType = response.headers.get("content-type") || "";
                let data;
                if (contentType.includes("application/json")) {
                    try { data = await response.json(); }
                    catch { data = null; } // JSON malformado o vacío
                } else {
                    data = await response.text();
                }

                if (!response.ok) {
                    if (DEBUG) console.error(LOG, "[request]", response.status, data);
                    showToast(data.error || "Error " + response.status, "danger");
                    return null;
                }
                return data;
            } catch (err) {
                if (DEBUG) console.error(LOG, "[request]", err);
                showToast("❌ Error en la conexión con el servidor", "danger");
                return null;
            }
        },
        get(endpoint) { return this.request(endpoint, { method: "GET" }); },
        post(endpoint, body) { return this.request(endpoint, { method: "POST", body: JSON.stringify(body) }); },
    };

    // Exponer helpers globales
    window.ApiClient = ApiClient;
})();
