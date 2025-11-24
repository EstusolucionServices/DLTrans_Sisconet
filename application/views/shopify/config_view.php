<div class="container mt-4">
    <h4 class="mb-3">⚙️ Configuración de API - <span class="text-primary"><?= $shop_domain ?></span></h4>

    <div class="card shadow-sm p-3">
        <form id="formConfig">
            <input type="hidden" id="shop_domain" value="<?= $shop_domain ?>">

            <div class="row mb-3">
                <div class="col-md-4">
                    <label>Username</label>
                    <input type="text" class="form-control" id="username" required>
                </div>
                <div class="col-md-4">
                    <label>Password</label>
                    <input type="text" class="form-control" id="password" required>
                </div>
                <div class="col-md-4">
                    <label>API URL</label>
                    <input type="url" class="form-control" id="api_url" required>
                </div>
            </div>

            <button type="submit" class="btn btn-success">💾 Guardar / Actualizar</button>
        </form>
    </div>

    <div id="alertBox" class="mt-3"></div>
</div>

<script>
    $(document).ready(function() {
        const shop = $('#shop_domain').val();

        // Cargar datos existentes
        fetch(`<?= site_url('ClientApiConfig/get/') ?>${shop}`)
            .then(res => res.json())
            .then(data => {
                if (data) {
                    $('#username').val(data.username);
                    $('#password').val(data.password);
                    $('#api_url').val(data.api_url);
                }
            });

        // Guardar/Actualizar
        $('#formConfig').on('submit', function(e) {
            e.preventDefault();

            const data = {
                shop_domain: shop,
                username: $('#username').val(),
                password: $('#password').val(),
                api_url: $('#api_url').val()
            };

            fetch("<?= site_url('ClientApiConfig/save') ?>", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify(data)
                })
                .then(res => res.json())
                .then(resp => {
                    if (resp.status === 'success') {
                        $('#alertBox').html(`<div class="alert alert-success">✅ Configuración guardada correctamente.</div>`);
                    } else {
                        $('#alertBox').html(`<div class="alert alert-danger">❌ Error: ${resp.message}</div>`);
                    }
                });
        });
    });
</script>