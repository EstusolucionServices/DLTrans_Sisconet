</div> <!-- /container-fluid -->

<footer class="text-center text-muted py-3 mt-5 border-top small">
    © <?= date('Y') ?> SisCoNet | Shopify Integration ·
    <a href="<?= site_url('shopify/legal/privacy?shop=' . $shop->shop_domain . '&host=' . $host) ?>">Privacidad</a> ·
    <a href="<?= site_url('shopify/legal/terms?shop=' . $shop->shop_domain . '&host=' . $host) ?>">Términos</a>
</footer>

<!-- JS Frameworks -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<!-- Archivos JS del proyecto -->
<script src="<?= base_url('assets/js/appbridge.js') ?>"></script>
<script src="<?= base_url('assets/js/apiClient.js') ?>"></script>
<script src="<?= base_url('assets/js/ui.js') ?>"></script>
<script src="<?= base_url('assets/js/main.js') ?>"></script>
<script src="<?= base_url('assets/js/modals.js') ?>"></script>

<!-- Incluir el JS específico -->
<script src="<?= base_url('assets/js/shipments.js') ?>"></script>
<script src="<?= base_url('assets/js/settings.js') ?>"></script>

</body>

</html>