<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>SisCoNet</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Shopify App Bridge -->
    <meta name="shopify-api-key" content="<?= htmlspecialchars($api_key) ?>" />
    <meta name="shopify-shop" content="<?= htmlspecialchars($shop->shop_domain ?? '') ?>" />
    <script src="https://cdn.shopify.com/shopifycloud/app-bridge.js"></script>
    <script>
        window.BASE_URL = "<?= base_url() ?>";
        window.SHOP_DOMAIN = "<?= $shop->shop_domain ?? '' ?>";
        window.HOST = "<?= $host ?? '' ?>";
    </script>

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
            <a class="navbar-brand" href="<?= base_url('dashboard') ?>">DLTrans</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('dashboard') ?>">Pedidos</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('shopify/logs') ?>">Logs</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('config?shop=' . $shop->shop_domain) ?>">Configuración</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid mt-4">