<button id="open-picker">Open resource picker</button>
<script>
    document
        .getElementById('open-picker')
        .addEventListener('click', async () => {
            const selected = await shopify.resourcePicker({
                type: 'product'
            });
            console.log(selected);
        });
</script>
</div> <!-- container -->


<!-- Shopify App Bridge -->
<!-- <script src="https://cdn.shopify.com/shopifycloud/app-bridge.js"></script> -->
<!-- <script src="https://cdn.shopify.com/shopifycloud/app-bridge-utils.js"></script> -->

<!-- <script src="https://unpkg.com/@shopify/app-bridge@3"></script>
<script src="https://unpkg.com/@shopify/app-bridge-utils@3"></script> -->


<!-- Actual (falla la verificación) -->
<!-- <script src="https://unpkg.com/@shopify/app-bridge@3.x.x/umd/app-bridge.js"></script> -->

<!-- Requerido (pasa la verificación) -->
<!-- <script src="https://cdn.shopify.com/shopifycloud/app-bridge.js"></script> -->


<!-- <script src="https://unpkg.com/@shopify/app-bridge-react@3"></script>
<script src="https://unpkg.com/react@18/umd/react.development.js"></script>
<script src="https://unpkg.com/react-dom@18/umd/react-dom.development.js"></script>
<script src="https://unpkg.com/@shopify/app-bridge-utils"></script> -->
<script>
    // const AppBridge = window['app-bridge'];
    // const createApp = AppBridge.default;
    // const actions = AppBridge.actions;
    // // Inicializar la app
    // const app = createApp({
    //     apiKey: "<?= $api_key ?>",
    //     host: "<?= $host ?>",
    //     forceRedirect: true
    // });
    // window.shopifyApp = app;

    // // Título en el admin
    // const TitleBar = actions.TitleBar.create(app, {
    //     title: "SisCoNet - DLTrans"
    // });
</script>

<script>
    // let jwtToken = null;
    // async function refreshJwt() {
    //     const {
    //         getSessionToken
    //     } = window['app-bridge-utils'];
    //     try {
    //         jwtToken = await getSessionToken(window.shopifyApp);
    //         localStorage.setItem('jwtToken', jwtToken);
    //         return jwtToken;
    //     } catch (e) {
    //         console.error("❌ Error obteniendo JWT:", e);
    //         return null;
    //     }
    // }
    // setInterval(refreshJwt, 50000);
    // refreshJwt();
    // setTimeout(() => {
    //     if (!window.shopifyApp) {
    //         console.error("⚠️ App Bridge no se inicializó correctamente. Verifica el parámetro 'host' y la URL.");
    //     } else {
    //         console.log("✅ App Bridge OK:", window.shopifyApp);
    //     }
    // }, 1500);
    // if (window.shopifyApp && window.shopifyApp.dispatch) {
    //     console.log("✅ App Bridge activo:", window.shopifyApp);
    // } else {
    //     console.warn("⚠️ App Bridge aún no disponible. Verifica contexto o scripts.");
    // }
</script>



<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- jQuery + DataTables -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>


<script>
    // ===== App Bridge (CDN) - API moderna =====
    // La global válida es `window.shopify`
    function ensureShopifyReady(retries = 20) {
        return new Promise((resolve, reject) => {
            const tick = () => {
                if (window.shopify) return resolve(window.shopify);
                if (retries-- <= 0) return reject(new Error('Shopify global no disponible'));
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
            // pidir el OIDC ID Token (reemplaza al getSessionToken de utils)
            const token = await shopify.idToken(); // <— API v4
            // vida corta: renovamos aprox. cada 50s
            jwtToken = token;
            jwtExpiryTs = Date.now() + 50 * 1000;
            console.log('TOKEN refreshJwt():' + token);
            return token;
        } catch (e) {
            console.error('❌ No pude obtener idToken():', e);
            return null;
        }
    }

    async function getValidJwt() {
        if (!jwtToken || Date.now() > jwtExpiryTs) {
            await refreshJwt();
        }
        return jwtToken;
    }

    // Primer refresh y renovación periódica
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
</script>
<script>
    (async () => {
        try {
            const t = await getValidJwt();
            console.log('[ping] token?', !!t);
            const r = await fetch("<?= site_url('shopify/getPedidos') ?>", {
                headers: {
                    "Authorization": "Bearer " + t
                }
            });
            console.log('[ping] status', r.status);
            const txt = await r.text();
            console.log('[ping] body', txt.slice(0, 200));
        } catch (e) {
            console.error('[ping] error', e);
        }
    })();
</script>



<script>
    console.log('[footer] script cargado');
    $(document).ready(function() {
        console.log('[ready] DOM listo');

        // Botón refrescar
        $(document).on("click", "#btnRefrescar", function() {
            let $btn = $(this);
            $btn.prop("disabled", true).text("⏳ Actualizando...");
            $('#tablaPedidos1').DataTable().ajax.reload(function() {
                $btn.prop("disabled", false).text("🔄 Actualizar");
            }, false);
        });

        // Cargar tabla con JWT
        async function loadPedidosTable() {
            console.log('[loadPedidosTable] inicio');
            // const token = await refreshJwt();
            const token = await getValidJwt();
            console.log('[loadPedidosTable] token?', !!token);
            if (!token) return;

            console.log('[loadPedidosTable] inicializando DataTable');
            $('#tablaPedidos1').DataTable({
                ajax: {
                    url: "<?= site_url('shopify/getPedidos') ?>",
                    type: "GET",
                    dataSrc: "",
                    beforeSend: async function(xhr) {
                        // xhr.setRequestHeader("Authorization", "Bearer " + token);
                        console.log('[DataTable.beforeSend] preparando header');
                        const fresh = await getValidJwt();
                        if (!fresh) {
                            console.error('No hay token, aborto request');
                            return false; // cancela el request
                        }
                        xhr.setRequestHeader("Authorization", "Bearer " + fresh);
                    }
                },
                columns: [{
                        data: "id"
                    },
                    {
                        data: "numero_orden"
                    },
                    {
                        data: "guia_sisconet"
                    },
                    {
                        data: "estado"
                    },
                    {
                        data: "fecha"
                    },
                    {
                        data: null,
                        render: function(row) {
                            return `
                                <button 
                                    class="btn btn-sm btn-info ver-shipment" 
                                    data-id="${row.id}" 
                                    data-ordenshopify="${row.numero_orden}" 
                                    data-guiasisconet="${row.guia_sisconet}" 
                                    data-estado="${row.estado}" 
                                    data-fecha="${row.fecha}">
                                    <i class="fa-solid fa-eye"></i>
                                </button>`;
                        }
                    }
                ],
                language: {
                    url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
                },
                order: [
                    [0, "desc"]
                ],
                destroy: true,
                responsive: true
            });
        }

        loadPedidosTable();

        // Abrir modal detalle
        $(document).on('click', '.ver-shipment', function() {
            $('#detalle-id').text($(this).data('id'));
            $('#detalle-ordenShopify').text($(this).data('ordenshopify'));
            $('#detalle-guiaSisconet').text($(this).data('guiasisconet'));
            $('#detalle-estado').text($(this).data('estado'));
            $('#detalle-fecha').text($(this).data('fecha'));
            new bootstrap.Modal('#detalleShipmentModal').show();
        });

        $(document).on("click", "#btnDownloadPDF", function() {
            const shop = "<?= $shop->shop_domain ?? '' ?>";
            const host = "<?= $host ?? '' ?>";

            if (!shop) {
                alert("❌ No se pudo obtener la tienda");
                return;
            }

            // Abrir PDF en nueva pestaña
            const url = "<?= site_url('shopify/generateReviewPdf') ?>?shop=" + encodeURIComponent(shop) + "&host=" + encodeURIComponent(host);
            window.open(url, '_blank');
        });



        // Botón refrescar
        // $(document).on("click", "#btnRefrescarLogs", function() {
        //     let $btn = $(this);
        //     $btn.prop("disabled", true).text("⏳ Actualizando...");

        //     let tabla = $('#tablaSisconetLogs').DataTable();
        //     if ($.fn.DataTable.isDataTable('#tablaSisconetLogs')) {
        //         tabla.ajax.reload(function() {
        //             $btn.prop("disabled", false).text("🔄 Actualizar");
        //         }, false);
        //     } else {
        //         console.warn("La tabla aún no está inicializada");
        //         $btn.prop("disabled", false).text("🔄 Actualizar");
        //     }
        // });
        $(document).on("click", "#btnRefrescarLogs", async function() {
            let $btn = $(this);
            $btn.prop("disabled", true).text("⏳ Actualizando...");

            if ($.fn.DataTable.isDataTable('#tablaSisconetLogs')) {
                $('#tablaSisconetLogs').DataTable().destroy();
            }

            await loadSisconetLogs();
            $btn.prop("disabled", false).text("🔄 Actualizar");
        });



        // Cargar tabla con JWT
        async function loadSisconetLogs() {
            // const token = await refreshJwt();
            const token = await getValidJwt();
            if (!token) return;

            $('#tablaSisconetLogs').DataTable({
                ajax: {
                    url: "<?= site_url('shopify/getSisconetLogs') ?>",
                    type: "GET",
                    dataSrc: "",
                    beforeSend: function(xhr) {
                        // xhr.setRequestHeader("Authorization", "Bearer " + token);
                        const freshToken = await getValidJwt();
                        xhr.setRequestHeader("Authorization", "Bearer " + freshToken);
                    }
                },
                columns: [{
                        data: "id"
                    },
                    {
                        data: "shop_domain"
                    },
                    {
                        data: "method"
                    },
                    {
                        data: "endpoint"
                    },
                    {
                        data: "headers"
                    },
                    {
                        data: "payload"
                    },
                    {
                        data: "response"
                    },
                    {
                        data: "created_at"
                    }
                ],
                language: {
                    url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
                },
                order: [
                    [0, "desc"]
                ],
                destroy: true,
                responsive: true
            });
        }
        if ($.fn.DataTable.isDataTable('#tablaSisconetLogs')) {
            $('#tablaSisconetLogs').DataTable().destroy();
        }
        loadSisconetLogs();
    });
</script>
</body>

<footer class="Polaris-Footer" style="margin-top:2rem; padding:1rem; text-align:center; font-size:0.9rem; color:#666;">
    <p>
        © <?= date('Y') ?> - SisCoNet | Shopify App Integration
        <a href="<?= site_url('shopify/legal/privacy?shop=' . $shop->shop_domain . '&host=' . $host) ?>">Política de Privacidad</a> ·
        <a href="<?= site_url('shopify/legal/terms?shop=' . $shop->shop_domain . '&host=' . $host) ?>">Términos de Servicio</a> ·
        <a href="<?= site_url('shopify/legal/eula?shop=' . $shop->shop_domain . '&host=' . $host) ?>">EULA</a>
    </p>
</footer>

</html>