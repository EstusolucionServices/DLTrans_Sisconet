<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>SisCoNet</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- DataTables -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <!-- FontAwesome -->
    <script src="https://kit.fontawesome.com/e04bff915a.js" crossorigin="anonymous"></script>

    <link href="<?= base_url('assets/css/polaris.css') ?>" rel="stylesheet">

    <!-- Custom styles -->
    <!--style>
        body {
            background-color: #f9fafb;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }
        .navbar {
            background-color: #0d6efd;
        }
        .navbar-brand {
            color: #fff !important;
            font-weight: 600;
        }
        .card {
            margin-top: 20px;
            border-radius: 0.75rem;
        }
        .dataTables_empty {
            text-align: center;
            color: #6c757d;
            font-style: italic;
        }
    </style-->
    <!-- Polaris-like styles -->
    <!--style>
        body {
            background-color: #F6F6F7;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            color: #212B36;
        }

        .navbar {
            background-color: #fff;
            border-bottom: 1px solid #DFE3E8;
        }

        .navbar-brand {
            color: #212B36 !important;
            font-weight: 600;
        }

        .card {
            margin-top: 20px;
            border: 1px solid #DFE3E8;
            border-radius: 0.5rem;
            background: #fff;
        }

        .card-title {
            font-weight: 600;
            color: #212B36;
        }

        /* Botón Polaris-like */
        .btn-polaris {
            background-color: #008060;
            color: #fff;
            font-weight: 500;
            border-radius: 6px;
            padding: 6px 14px;
            border: none;
        }

        .btn-polaris:hover {
            background-color: #006E52;
            color: #fff;
        }

        .btn-outline-polaris {
            border: 1px solid #008060;
            color: #008060;
            border-radius: 6px;
            padding: 6px 14px;
        }

        .btn-outline-polaris:hover {
            background-color: #F1F2F3;
        }

        /* Tabla Polaris */
        table.dataTable {
            border-collapse: collapse !important;
        }

        table.dataTable thead {
            background: #F9FAFB;
            border-bottom: 2px solid #DFE3E8;
        }

        table.dataTable th {
            color: #212B36;
            font-weight: 600;
        }

        table.dataTable tbody tr:hover {
            background-color: #F1F2F3 !important;
        }

        .dataTables_empty {
            text-align: center;
            color: #6C737F;
            font-style: italic;
        }

        /* Modal Polaris-like */
        .modal-header {
            background-color: #008060;
            color: #fff;
        }

        .modal-title {
            font-weight: 600;
        }
    </style-->

    <!-- Shopify App Bridge -->
    <script src="https://unpkg.com/@shopify/app-bridge@3"></script>
    <script src="https://unpkg.com/@shopify/app-bridge-utils@3"></script>
    <script src="https://unpkg.com/@shopify/app-bridge-react@3"></script>
    <script src="https://unpkg.com/react@18/umd/react.development.js"></script>
    <script src="https://unpkg.com/react-dom@18/umd/react-dom.development.js"></script>
    <script src="https://unpkg.com/@shopify/app-bridge-utils"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var AppBridge = window['app-bridge'];
            var createApp = AppBridge.default;
            var actions = AppBridge.actions;

            // Inicializar la app
            window.shopifyApp = createApp({
                apiKey: "<?= $api_key ?>",
                host: "<?= $host ?>",
                forceRedirect: true
            });

            // Título en el admin
            const TitleBar = actions.TitleBar.create(window.shopifyApp, {
                title: "SisCoNet - DLTrans"
            });
        });

        // ---- Manejo del JWT ----
        let jwtToken = null;
        async function refreshJwt() {
            const {
                getSessionToken
            } = window['app-bridge-utils'];
            try {
                jwtToken = await getSessionToken(window.shopifyApp);
                return jwtToken;
            } catch (e) {
                console.error("❌ Error obteniendo JWT:", e);
                return null;
            }
        }
        setInterval(refreshJwt, 50000); // refrescar token cada 50s aprox
        refreshJwt(); // refrescar inmediatamente al cargar
    </script>
</head>

<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <span class="navbar-brand">🚚 Dashboard Pedidos</span>
        </div>
    </nav>
    <div class="container mt-4">