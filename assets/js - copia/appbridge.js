// // assets/js/appbridge.js
// console.log("[AppBridge] init v=2025-11-03T3");
// (function checkEmbedding() {
//   const embedded = window.top !== window.self;
//   if (!embedded) {
//     console.warn("⚠️ La app NO está embebida. Abre la app desde el Admin (Apps → tu app).");
//     // Opcional: UI visible al usuario
//     const div = document.createElement("div");
//     div.style = "position:fixed;bottom:10px;left:10px;background:#ffefc2;padding:8px 12px;border-radius:8px;z-index:99999;font:14px/1.3 system-ui";
//     div.textContent = "⚠️ Abre la app desde el Admin de Shopify. Aquí no puedo obtener el idToken.";
//     document.body.appendChild(div);
//   } else {
//     console.log("✅ App embebida (iframe).");
//   }
// })();


// function sleep(ms){ return new Promise(r=>setTimeout(r, ms)); }

// async function waitShopify(maxMs = 8000) {
//   const t0 = Date.now();
//   while (!window.shopify && Date.now() - t0 < maxMs) {
//     await sleep(100);
//   }
//   if (!window.shopify) throw new Error("shopify global no disponible");
//   return window.shopify;
// }

// let jwtToken = null;
// let jwtExpTs = 0;

// async function getIdTokenWithTimeout(ms = 7000) {
//   const shopify = await waitShopify();
//   return await Promise.race([
//     shopify.idToken(),
//     new Promise((_, rej) => setTimeout(() => rej(new Error("idToken timeout")), ms)),
//   ]);
// }

// async function refreshJwt() {
//   try {
//     const tok = await getIdTokenWithTimeout(7000);
//     const payload = JSON.parse(atob(tok.split(".")[1].replace(/-/g, "+").replace(/_/g, "/")));
//     jwtToken = tok;
//     jwtExpTs = (payload.exp ? payload.exp * 1000 : Date.now() + 50_000);
//     console.log("[AppBridge] idToken OK, exp:", new Date(jwtExpTs).toISOString());
//     return tok;
//   } catch (e) {
//     console.error("[AppBridge] idToken FAIL:", e.message);
//     jwtToken = null;
//     jwtExpTs = 0;
//     throw e;
//   }
// }

// async function getValidJwt() {
//   const now = Date.now();
//   if (jwtToken && now < jwtExpTs - 30_000) return jwtToken;
//   return await refreshJwt();
// }

// // 👇 expose global
// window.getValidJwt = getValidJwt;

// (async () => {
//   try { await refreshJwt(); } catch {}
//   setInterval(async () => { try { await refreshJwt(); } catch {} }, 50_000);
// })();

// setTimeout(() => {
//   if (!window.shopify) {
//     console.error("⚠️ 'shopify' no disponible. ¿Está la app embebida en admin.shopify.com y cargaste el script + meta?");
//   } else {
//     console.log("✅ shopify global listo");
//   }
// }, 1000);




// assets/js/appbridge.js

console.log("[AppBridge] Inicializando...");

async function ensureShopifyReady(retries = 20) {
    return new Promise((resolve, reject) => {
        const tick = () => {
            if (window.shopify) return resolve(window.shopify);
            if (retries-- <= 0) return reject(new Error("Shopify global no disponible"));
            setTimeout(tick, 100);
        };
        tick();
    });
}

let jwtToken = null;
let jwtExpiryTs = 0;

async function refreshJwt() {
    try {
        const shopify = await ensureShopifyReady();
        // pedir el OIDC ID Token (reemplaza al getSessionToken de utils)
        const token = await shopify.idToken(); // <- API v4
        console.log("[appbrigde] ✅ Token: " + token);
        // Vida corta: renovamos cada 50s aprox.
        jwtToken = token;
        jwtExpiryTs = Date.now() + 50 * 1000;
        return token;
    } catch (e) {
        console.error("[AppBridge] Error obteniendo idToken:", e);
        return null;
    }
}

async function getValidJwt() {
    if (!jwtToken || Date.now() > jwtExpiryTs) {
        await refreshJwt();
    }
    return jwtToken;
}

// Primer refresh y Auto refresh cada 50s
refreshJwt();
setInterval(refreshJwt, 50 * 1000);

// Logs útiles
setTimeout(() => {
    if (!window.shopify) {
        console.error("⚠️ Shopify global no disponible. Verifica el script CDN en <head> y que se ejecute dentro del Admin (iframe).");
    } else {
        console.log("✅ App Bridge listo (shopify global):", window.shopify);
    }
}, 1000);