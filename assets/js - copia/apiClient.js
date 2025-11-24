// // assets/js/apiClient.js
// console.log("[API Client] Cargado v=2025-11-03T3");

// async function withTimeout(promise, ms, label = "op") {
//     let t; const timeout = new Promise((_, rej) => { t = setTimeout(() => rej(new Error(label + " timeout(" + ms + "ms)")), ms); });
//     try { return await Promise.race([promise, timeout]); } finally { clearTimeout(t); }
// }

// const ApiClient = {
//     async request(url, options = {}) {
//         try {
//             console.log("[API] antes de token →", options.method || "GET", url);
//             if (typeof getValidJwt !== "function") throw new Error("getValidJwt no está definido (orden de scripts)");

//             const token = await withTimeout(getValidJwt(), 8000, "getValidJwt");
//             console.log("[API] token OK, longitud:", token?.length);

//             const headers = {
//                 "Content-Type": "application/json",
//                 Authorization: "Bearer " + token,
//                 ...(options.headers || {}),
//             };

//             const controller = new AbortController();
//             const abortT = setTimeout(() => controller.abort(), 10000);

//             const response = await fetch(url, { ...options, headers, signal: controller.signal });
//             clearTimeout(abortT);

//             const ct = response.headers.get("content-type") || "";
//             const data = ct.includes("application/json") ? await response.json() : await response.text();

//             console.log("[API FETCH]", options.method || "GET", url, "→", response.status);

//             if (!response.ok) {
//                 console.error("[API ERROR]", response.status, data);
//                 showToast("Error " + response.status, "danger");
//                 return null;
//             }
//             return data;
//         } catch (err) {
//             console.error("[API Client Error]", err);
//             showToast("❌ Error en la conexión con el servidor", "danger");
//             return null;
//         }
//     },
//     get(endpoint) { return this.request(endpoint, { method: "GET" }); },
//     post(endpoint, body) { return this.request(endpoint, { method: "POST", body: JSON.stringify(body) }); },
// };

// // 👇 global
// window.ApiClient = ApiClient;





// assets/js/apiClient.js FUNCIONAAAAAAAA

console.log("[API Client] Cargado");

const ApiClient = {
    async request(url, options = {}) {
        try {
            const token = await getValidJwt();
            if (!token) throw new Error("JWT no disponible");

            const headers = {
                "Content-Type": "application/json",
                Authorization: "Bearer " + token,
                ...(options.headers || {}),
            };

            const response = await fetch(url, { ...options, headers });
            console.log("[API FETCH]", options.method || "GET", url, "→", response.status);
            const contentType = response.headers.get("content-type");
            const isJson = contentType && contentType.includes("application/json");
            const data = isJson ? await response.json() : await response.text();

            if (!response.ok) {
                console.error("[API ERROR]", response.status, data);
                showToast("Error " + response.status, "danger");
                return null; // 👈 evita throws no controlados
                // throw new Error(data?.message || "Error en la solicitud");
            }
            return data;
        } catch (err) {
            console.error("[API Client Error]", err);
            showToast("❌ Error en la conexión con el servidor", "danger");
            return null;
        }
    },
    get(endpoint) {
        return this.request(endpoint, { method: "GET" });
    },
    post(endpoint, body) {
        return this.request(endpoint, { method: "POST", body: JSON.stringify(body) });
    },
};
