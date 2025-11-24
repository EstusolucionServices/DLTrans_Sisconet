<h2 class="mb-3">Bienvenido a la App SisCoNet 🚀</h2>
<p><strong>Tienda conectada:</strong> <?= $shop->shop_domain ?? 'No registrada' ?></p>

<button id="btnDownloadPDF" class="btn btn-success">📄 Descargar PDF</button>
<div class="card shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between mb-3">
            <h5 class="card-title mb-0">📦 Pedidos SisCoNet</h5>
            <!-- <button id="btnRefrescar" class="btn btn-outline-primary btn-sm">
                🔄 Actualizar
            </button> -->
        </div>

        <div class="table-responsive">
            <table id="tablaPedidos1" class="table table-striped table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Orden Shopify</th>
                        <th>Guía SisCoNet</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- DataTables inyecta aquí los registros -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Detalle Shipment -->
<div class="modal fade" id="detalleShipmentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Detalle Pedido #<span id="detalle-id"></span></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <dl class="row">
                    <dt class="col-sm-4">Orden Shopify:</dt>
                    <dd class="col-sm-8" id="detalle-ordenShopify"></dd>

                    <dt class="col-sm-4">Guía SisCoNet:</dt>
                    <dd class="col-sm-8" id="detalle-guiaSisconet"></dd>

                    <dt class="col-sm-4">Estado:</dt>
                    <dd class="col-sm-8" id="detalle-estado"></dd>

                    <dt class="col-sm-4">Fecha:</dt>
                    <dd class="col-sm-8" id="detalle-fecha"></dd>
                </dl>
            </div>
        </div>
    </div>
</div>


<div class="card shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between mb-3">
            <h5 class="card-title mb-0">SisCoNet Logs</h5>
            <button id="btnRefrescarLogs" class="btn btn-outline-primary btn-sm">
                🔄 Actualizar
            </button>
        </div>

        <div class="table-responsive">
            <table id="tablaSisconetLogs" class="table table-striped table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>shop_domain</th>
                        <th>method</th>
                        <th>endpoint</th>
                        <th>headers</th>
                        <th>payload</th>
                        <th>response</th>
                        <th>created_at</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- DataTables inyecta aquí los registros -->
                </tbody>
            </table>
        </div>
    </div>
</div>

