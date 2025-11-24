// assets/js/pedidos.js
console.log("[Pedidos] archivo cargado v=2025-11-03T1"); // cambia el sufijo si sigues sin verlo

window.addEventListener("error", (e) => {
  console.error("[GlobalError]", e.message, "en", e.filename + ":" + e.lineno);
});

$(document).ready(function () {
    console.log("[Pedidos] iniciado con API Client ✅");

    async function loadPedidos() {
        // showLoader("Cargando pedidos...");
        try {
            const url = (window.BASE_URL || "").replace(/\/?$/, "/") + "shopify/getPedidos";
            // console.log("[Pedidos] ", window.BASE_URL);
            console.log("[Pedidos] GET →", url);

            // const pedidos = await ApiClient.get(window.BASE_URL + "shopify/getPedidos");
            const pedidos = await ApiClient.get(url); // ← debe mandar Authorization: Bearer <id_token>
            if (!pedidos) {
                showToast("No se pudieron cargar los pedidos", "danger");
                return;
            }
            $("#tablaPedidos1").DataTable({
                data: pedidos,
                columns: [
                    { data: "id" },
                    { data: "numero_orden" },
                    { data: "guia_sisconet" },
                    { data: "estado" },
                    { data: "fecha" },
                    {
                        data: null,
                        render: (row) => `
                        <div class="btn-group">
                        <button class="btn btn-sm btn-info ver-shipment"
                            data-id="${row.id}"
                            data-ordenshopify="${row.numero_orden}"
                            data-guiasisconet="${row.guia_sisconet}"
                            data-estado="${row.estado}"
                            data-fecha="${row.fecha}">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                        <button class="btn btn-sm btn-success crear-guia" data-id="${row.id}">
                            <i class="fa-solid fa-truck"></i>
                        </button>
                        </div>`
                    }
                ],
                destroy: true,
                responsive: true,
                order: [[0, "desc"]],
                language: { url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json" },
            });
        } catch (err) {
            console.error("[Pedidos] error cargando pedidos:", err);
            showToast("Error cargando pedidos", "danger");
        } finally {
            // hideLoader(); // 👈 se ejecuta incluso si hay error/throw
        }
    }

    async function loadLogs() {
        // const logs = await ApiClient.get(window.BASE_URL + "shopify/getSisconetLogs");
        // if (!logs) return;

        // $("#tablaSisconetLogs").DataTable({
        //     data: logs,
        //     columns: [
        //         { data: "id" },
        //         { data: "shop_domain" },
        //         { data: "method" },
        //         { data: "endpoint" },
        //         { data: "headers" },
        //         { data: "payload" },
        //         { data: "response" },
        //         { data: "created_at" },
        //     ],
        //     destroy: true,
        //     responsive: true,
        //     order: [[0, "desc"]],
        //     language: { url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json" },
        // });
    }

    // Inicializar
    loadPedidos();
    loadLogs();

    // Eventos
    $(document).on("click", ".ver-shipment", function () {
        $("#detalle-id").text($(this).data("id"));
        $("#detalle-ordenShopify").text($(this).data("ordenshopify"));
        $("#detalle-guiaSisconet").text($(this).data("guiasisconet"));
        $("#detalle-estado").text($(this).data("estado"));
        $("#detalle-fecha").text($(this).data("fecha"));
        new bootstrap.Modal("#detalleShipmentModal").show();
    });

    $(document).on("click", "#btnRefrescarPedidos", loadPedidos);
    $(document).on("click", "#btnRefrescarLogs", loadLogs);
});

// $(document).on("click", ".crear-guia", function () {
//     const id = $(this).data("id");

//     showConfirmModal({
//         title: "Crear guía de envío",
//         message: `¿Deseas crear la guía para el pedido #${id}?`,
//         onConfirm: async () => {
//             showLoader("Creando guía...");
//             const response = await ApiClient.post(window.BASE_URL + "shopify/createGuide", { id });
//             hideLoader();

//             if (response?.success) {
//                 showToast("Guía creada correctamente ✅", "success");
//                 $("#tablaPedidos1").DataTable().ajax.reload();
//             } else {
//                 showToast("No se pudo crear la guía ❌", "danger");
//             }
//         },
//     });
// });




/*
// assets/js/pedidos.js
$(document).ready(function () {
    console.log("[Pedidos] inicializando...");

    async function initPedidosTable() {
        const token = await getValidJwt();
        if (!token) return console.error("[Pedidos] No se pudo obtener JWT");

        $("#tablaPedidos1").DataTable({
            ajax: {
                url: BASE_URL + "shopify/getPedidos",
                type: "GET",
                dataSrc: "",
                beforeSend: async function (xhr) {
                    const fresh = await getValidJwt();
                    xhr.setRequestHeader("Authorization", "Bearer " + fresh);
                },
            },
            columns: [
                { data: "id" },
                { data: "numero_orden" },
                { data: "guia_sisconet" },
                { data: "estado" },
                { data: "fecha" },
                {
                    data: null,
                    render: (row) => `
                        <button 
                            class="btn btn-sm btn-info ver-shipment" 
                            data-id="${row.id}" 
                            data-ordenshopify="${row.numero_orden}" 
                            data-guiasisconet="${row.guia_sisconet}" 
                            data-estado="${row.estado}" 
                            data-fecha="${row.fecha}">
                            <i class="fa-solid fa-eye"></i>
                        </button>`,
                },
            ],
            responsive: true,
            destroy: true,
            order: [[0, "desc"]],
            language: { url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json" },
        });
    }

    async function initLogsTable() {
        const token = await getValidJwt();
        if (!token) return console.error("[Logs] No se pudo obtener JWT");

        $("#tablaSisconetLogs").DataTable({
            ajax: {
                url: BASE_URL + "shopify/getSisconetLogs",
                type: "GET",
                dataSrc: "",
                beforeSend: async function (xhr) {
                    const fresh = await getValidJwt();
                    xhr.setRequestHeader("Authorization", "Bearer " + fresh);
                },
            },
            columns: [
                { data: "id" },
                { data: "shop_domain" },
                { data: "method" },
                { data: "endpoint" },
                { data: "headers" },
                { data: "payload" },
                { data: "response" },
                { data: "created_at" },
            ],
            responsive: true,
            destroy: true,
            order: [[0, "desc"]],
            language: { url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json" },
        });
    }

    // Inicialización
    initPedidosTable();
    initLogsTable();

    // Botones
    $(document).on("click", "#btnRefrescarPedidos", () => {
        $("#tablaPedidos1").DataTable().ajax.reload();
    });

    $(document).on("click", "#btnRefrescarLogs", () => {
        $("#tablaSisconetLogs").DataTable().ajax.reload();
    });

    $(document).on("click", ".ver-shipment", function () {
        $("#detalle-id").text($(this).data("id"));
        $("#detalle-ordenShopify").text($(this).data("ordenshopify"));
        $("#detalle-guiaSisconet").text($(this).data("guiasisconet"));
        $("#detalle-estado").text($(this).data("estado"));
        $("#detalle-fecha").text($(this).data("fecha"));
        new bootstrap.Modal("#detalleShipmentModal").show();
    });

    $(document).on("click", "#btnDownloadPDF", function () {
        const shop = SHOP_DOMAIN || "";
        const host = HOST || "";
        if (!shop) return alert("❌ No se pudo obtener la tienda");

        const url =
            BASE_URL +
            "shopify/generateReviewPdf?shop=" +
            encodeURIComponent(shop) +
            "&host=" +
            encodeURIComponent(host);
        window.open(url, "_blank");
    });
});
*/