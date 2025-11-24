</div> <!-- container -->

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- jQuery + DataTables -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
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
            const token = await refreshJwt();
            if (!token) return;

            $('#tablaPedidos1').DataTable({
                ajax: {
                    url: "<?= site_url('shopify/getPedidos') ?>",
                    type: "GET",
                    dataSrc: "",
                    beforeSend: function(xhr) {
                        xhr.setRequestHeader("Authorization", "Bearer " + token);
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
    });
</script>
</body>

</html>