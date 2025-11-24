<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Legal Hub - SisCoNet</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f9fafb;
        }

        .card {
            border-radius: 1rem;
        }
    </style>
</head>

<body>
    <div class="container py-5">
        <h1 class="mb-4 text-center text-primary">⚖️ Centro Legal - SisCoNet</h1>
        <p class="text-center text-muted mb-5">
            Aquí encontrarás toda la información legal relacionada con la App SisCoNet – DLTrans.<br>
            <em>Here you will find all the legal information related to the SisCoNet – DLTrans App.</em>
        </p>

        <div class="row g-4">
            <!-- Privacy Policy -->
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <h4 class="card-title text-primary">🔒 Política de Privacidad</h4>
                            <p class="card-text">Consulta cómo protegemos tus datos y tu privacidad.</p>
                            <p class="card-text text-muted"><em>Check how we protect your data and privacy.</em></p>
                        </div>
                        <a href="<?= site_url('shopify/privacy') ?>" class="btn btn-outline-primary mt-3">Ver / View</a>
                    </div>
                </div>
            </div>

            <!-- Terms of Service -->
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <h4 class="card-title text-primary">📜 Términos de Servicio</h4>
                            <p class="card-text">Lee los términos y condiciones para usar la app.</p>
                            <p class="card-text text-muted"><em>Read the terms and conditions to use the app.</em></p>
                        </div>
                        <a href="<?= site_url('shopify/terms') ?>" class="btn btn-outline-primary mt-3">Ver / View</a>
                    </div>
                </div>
            </div>

            <!-- EULA -->
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <h4 class="card-title text-primary">📝 EULA</h4>
                            <p class="card-text">Acuerdo de licencia de usuario final para la app.</p>
                            <p class="card-text text-muted"><em>End User License Agreement for the app.</em></p>
                        </div>
                        <a href="<?= site_url('shopify/eula') ?>" class="btn btn-outline-primary mt-3">Ver / View</a>
                    </div>
                </div>
            </div>
        </div>

        <footer class="text-center mt-5 text-muted">
            <small>&copy; <?= date("Y") ?> SisCoNet / DLTrans. Todos los derechos reservados.</small>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>