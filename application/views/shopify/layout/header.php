<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>SisCoNet</title>

    <?php if ($is_embedded) : ?>
        <!-- Shopify App Bridge -->
        <meta name="shopify-api-key" content="<?= htmlspecialchars($api_key) ?>" />
        <meta name="shopify-shop" content="<?= htmlspecialchars($shop->shop_domain ?? '') ?>" />
        <script src="https://cdn.shopify.com/shopifycloud/app-bridge.js"></script>
        <script>
            window.BASE_URL = "<?= base_url() ?>";
            window.SHOP_DOMAIN = "<?= $shop->shop_domain ?? '' ?>";
            window.HOST = "<?= $host ?? '' ?>";
        </script>
    <?php else : ?>
        <style>
            /* Color de fondo Admin */
            body {
                background-color: #f8f9fa;
            }
        </style>
    <?php endif; ?>

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Polaris (CSS Only) -->
    <link rel="stylesheet" href="https://unpkg.com/@shopify/polaris@12.0.0/build/esm/styles.css">
    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <!-- FontAwesome -->
    <script src="https://kit.fontawesome.com/e04bff915a.js" crossorigin="anonymous"></script>
    <!-- Estilos personalizados -->
    <link rel="stylesheet" href="<?= base_url('assets/css/main.css') ?>">
</head>

<body class="bg-light">
    <!-- Navbar principal -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= base_url('shopify/launch?shop=' . $shop->shop_domain . '&host=' . $host) ?>">DLTrans</a>
            <!-- <a class="navbar-brand" href="#" onclick="navigateInternally('shopify/launch'); return false;"> DLTrans App</a> -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('shopify/settings?shop=' . $shop->shop_domain . '&host=' . $host) ?>">Configuración</a></li>
                    <!-- <li class="nav-item"><a class="nav-link" href="#" onclick="navigateInternally('shopify/settings'); return false;">Configuración</a></li> -->
                    <?php if ($is_embedded) : ?>
                        <!-- <li class="nav-item"><a class="nav-link" href="<?= base_url('shopify/logs') ?>">Logs</a></li> -->
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid mt-4">