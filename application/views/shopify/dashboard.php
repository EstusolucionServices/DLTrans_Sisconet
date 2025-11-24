<div class="Polaris-Page">
    <div class="Polaris-Page__Content">

        <!-- Encabezado -->
        <div class="Polaris-Card mb-4">
            <div class="Polaris-Card__Header d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="Polaris-Text--root Polaris-Text--headingLg mb-0">
                        🚀 Bienvenido a SisCoNet
                    </h2>
                    <p class="text-muted mb-0">
                        <strong>Tienda conectada:</strong> <?= $shop->shop_domain ?? 'No registrada' ?>
                    </p>
                </div>
                <!-- <button id="btnDownloadPDF" class="btn btn-success btn-sm">
                    📄 Descargar PDF
                </button> -->
            </div>
        </div>

        <!-- Tabla Shipments -->
        <div class="Polaris-Card shadow-sm mb-4">
            <div class="Polaris-Card__Header d-flex justify-content-between align-items-center">
                <h5 class="Polaris-Text--headingMd mb-0">📦 Guias SisCoNet</h5>
                <button id="btnRefrescarShipments" class="btn btn-outline-primary btn-sm">
                    🔄 Actualizar
                </button>
            </div>

            <div class="Polaris-Card__Section table-responsive">
                <table id="tablaShipments" class="table table-striped table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Guía SisCoNet</th>
                            <th>Estado</th>
                            <th>Orden Shopify</th>
                            <th>Fecha</th>
                            <!-- <th>Acciones</th> -->
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>

        <!-- Tabla de Logs -->
        <!-- <div class="Polaris-Card shadow-sm">
            <div class="Polaris-Card__Header d-flex justify-content-between align-items-center">
                <h5 class="Polaris-Text--headingMd mb-0">🧾 Logs de integración</h5>
                <button id="btnRefrescarLogs" class="btn btn-outline-primary btn-sm">
                    🔄 Actualizar
                </button>
            </div>

            <div class="Polaris-Card__Section table-responsive">
                <table id="tablaSisconetLogs" class="table table-striped table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Tienda</th>
                            <th>Método</th>
                            <th>Endpoint</th>
                            <th>Headers</th>
                            <th>Payload</th>
                            <th>Respuesta</th>
                            <th>Creado</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div> -->

        <!-- Modal Detalle Pedido -->
        <!-- <?php $this->load->view('shopify/modals/detalleShipment'); ?> -->

    </div>
</div>