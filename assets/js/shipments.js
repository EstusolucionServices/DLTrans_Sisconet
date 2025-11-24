// assets/js/shipments.js

// No filtrar TODA la funcionalidad a window
(function () {
    const LOG = "[Shipments]";   // DEBUG
    const DEBUG = false;         // activa logs si hace falta
    // =========================
    // Defaults y utilidades DATATABLE
    // =========================
    const DEFAULT_DATATABLE_OPTS = {
        responsive: true,
        order: [[0, "desc"]],
        language: { url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json" },
    };
    // const DATATABLE = new Map(); // selector -> instancia DataTable

    /**
     * 
     * @param {*} selector 
     * @param {*} columns 
     * @param {*} optsExtra 
     * @returns 
     */
    function createTable(selector, columns, optsExtra = {}) {
        if ($.fn.DataTable.isDataTable(selector)) return $(selector).DataTable();
        const instance = $(selector).DataTable({
            ...DEFAULT_DATATABLE_OPTS,
            ...optsExtra,
            columns,
            data: [],
        });
        // DATATABLE.set(selector, instance);
        return instance;
    }

    /**
     * 
     * @param {*} endpoint 
     * @param {*} selector 
     * @param {*} columns 
     * @param {*} optsExtra 
     * @returns 
     */
    async function setTableData(endpoint, selector, columns, optsExtra = {}) {
        if (typeof showLoader === "function") showLoader("Cargando tabla...");
        try {
            if ($(selector).length === 0) {
                if (DEBUG) console.warn(LOG, selector, "length:", $(selector).length);
                return;
            }

            // Enviar vía GET con JWT al endpoint
            const rows = await ApiClient.get(endpoint);
            if (!rows) {
                showToast("No se pudieron cargar los datos de " + selector, "danger");
                return;
            }

            const dt = $.fn.DataTable.isDataTable(selector)
                ? $(selector).DataTable()
                : createTable(selector, columns, optsExtra);
            dt.clear().rows.add(rows || []).draw();
            return dt;
        } catch (err) {
            if (DEBUG) console.error(LOG, "error:", err);
            showToast("Error cargando DataTable: " + selector, "danger");
        } finally {
            if (typeof hideLoader === "function") hideLoader();
        }
    }

    /**
     * Maneja el clic en el botón "Tracking" (Camión Verde).
     * Llama al endpoint de DLTRANS para obtener el tracking (estado en tiempo real).
     * @param {string} guiaSisconet La ID de la Guía SisCoNet a consultar.
     */
    async function handleTrackGuide(guiaSisconet) {
        if (typeof showToast !== "function") return;
        showToast('Consultando tracking en tiempo real...', 'info');

        try {
            // El endpoint devuelve el URL de tracking o un mensaje de error
            const urlEndpoint = `shopify/getGuideTracking?guia_sisconet=${guiaSisconet}`;
            const response = await ApiClient.get(urlEndpoint);

            if (!response) return; // Error manejado por ApiClient

            if (response.status === 'success' && response.tracking_url) {
                // Abre el URL de tracking en una nueva pestaña
                window.open(response.tracking_url, '_blank');
            } else {
                showToast(response.message || 'Tracking no disponible.', 'warning');
            }

        } catch (error) {
            console.error(LOG, "Fallo al consultar tracking:", error);
            showToast('Error al obtener tracking.', 'danger');
        } finally {
            if (typeof hideLoader === "function") hideLoader();
        }
    }


    /**
     * Maneja el clic en el botón "Ver Detalle" (Ojo Azul).
     * Muestra un modal con la información detallada de la guía.
     * Llama al endpoint para obtener los detalles de la guía y los muestra en un modal.
     * @param {string} guiaSisconet La ID de la Guía SisCoNet a consultar.
     */
    async function handleViewGuideDetail(guiaSisconet) {
        if (typeof showContentModal !== "function") {
            console.error("showContentModal no disponible.");
            return;
        }

        if (typeof showLoader === "function") showLoader('Cargando detalles...');

        try {
            const urlEndpoint = `shopify/getGuideDetails?guia_sisconet=${guiaSisconet}`;
            const response = await ApiClient.get(urlEndpoint);

            if (!response) return; // Error manejado por ApiClient

            if (response.status === 'success' && response.data) {
                const details = response.data;

                // Construye el contenido del modal
                const modalBody = `
                    <p class="Polaris-Text--root Polaris-Text--subdued">Guía SisCoNet: <strong>${guiaSisconet}</strong></p>
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <h5>📦 Detalles del Envío</h5>
                            <p><strong>Peso:</strong> ${details.peso || 'N/A'}</p>
                            <p><strong>Dimensiones:</strong> ${details.dimensiones || 'N/A'}</p>
                            <p><strong>Valor Declarado:</strong> ${details.valor_declarado || 'N/A'}</p>
                        </div>
                        <div class="col-md-6">
                            <h5>📍 Destino</h5>
                            <p><strong>Destinatario:</strong> ${details.destinatario || 'N/A'}</p>
                            <p><strong>Dirección:</strong> ${details.direccion_destino || 'N/A'}</p>
                            <p><strong>Ciudad:</strong> ${details.ciudad_destino || 'N/A'}</p>
                        </div>
                    </div>
                `;

                showContentModal({
                    title: `Detalles de la Guía ${guiaSisconet}`,
                    content: modalBody
                });

            } else {
                showToast(response.message || 'Detalles no disponibles.', 'warning');
            }

        } catch (error) {
            console.error(LOG, "Fallo al ver detalle:", error);
            showToast('Error al obtener detalles.', 'danger');
        } finally {
            if (typeof hideLoader === "function") hideLoader();
        }
    }

    /**
     * 
     * @returns 
     */
    async function loadGuias() {
        const endpoint = "shopify/getShipments";
        const dataTable = "#tablaShipments";
        const columns = [
            { data: "id" },
            { data: "guia_sisconet" },
            { data: "estado" },
            { data: "numero_orden" },
            { data: "fecha" },
            /*{
                data: null,
                render: (row) => `
                    <div class="btn-group">
                        <button class="btn btn-sm btn-info action-view-detail"
                            data-guia-sisconet="${row.guia_sisconet}"
                            data-ordenshopify="${row.numero_orden}"> 
                            <i class="fa-solid fa-eye"></i>
                        </button>
                        <button class="btn btn-sm btn-success action-track-guide" 
                            data-guia-sisconet="${row.guia_sisconet}">
                            <i class="fa-solid fa-truck"></i>
                        </button>
                    </div>`
                /*render: (row) => `
                    <div class="btn-group">
                    <button class="btn btn-sm btn-info" id="ver-shipment"
                        data-id="${row.id}"
                        data-guiasisconet="${row.guia_sisconet}"
                        data-estado="${row.estado}"
                        data-ordenshopify="${row.numero_orden}"
                        data-fecha="${row.fecha}">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                    <button class="btn btn-sm btn-success crear-guia" data-id="${row.id}">
                        <i class="fa-solid fa-truck"></i>
                    </button>
                    </div>`*/
            // },
        ];
        const optsExtra = { language: { emptyTable: "Sin guías para mostrar" } };
        setTableData(endpoint, dataTable, columns, optsExtra);
    }


    // =========================
    // Eventos UI
    // =========================
    $(document).ready(function () {
        loadGuias();
        // Actualizar la tabla de guias
        let refreshing = false;
        $(document).on("click", "#btnRefrescarShipments", async () => {
            if (refreshing) return;
            refreshing = true;
            await loadGuias();
            refreshing = false;
        });

        // 1. 👁️ Listener para Ver Detalle (Ojo Azul)
        $(document).on("click", ".action-view-detail", function () {
            const guiaSisconet = $(this).data("guia-sisconet");
            if (guiaSisconet) handleViewGuideDetail(guiaSisconet);
        });

        // 2. 🚚 Listener para Tracking (Camión Verde)
        $(document).on("click", ".action-track-guide", function () {
            const guiaSisconet = $(this).data("guia-sisconet");
            if (guiaSisconet) handleTrackGuide(guiaSisconet);
        });

        if (DEBUG) console.log(LOG, "✅ Listeners de acciones de guías adjuntos.");

        $(document).on("click", "#ver-shipment", function () {
            $("#detalle-id").text($(this).data("id"));
            $("#detalle-guiaSisconet").text($(this).data("guiasisconet"));
            $("#detalle-estado").text($(this).data("estado"));
            $("#detalle-ordenShopify").text($(this).data("ordenshopify"));
            $("#detalle-fecha").text($(this).data("fecha"));
            new bootstrap.Modal("#detalleShipmentModal").show();
        });
    });

    // Exponer helpers globales
    window.loadGuias = loadGuias;
})();