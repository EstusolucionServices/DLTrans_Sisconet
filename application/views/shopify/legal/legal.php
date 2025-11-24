<div class="Polaris-Page">
    <div class="Polaris-Page__Content">
        <div class="Polaris-Card">
            <div class="Polaris-Card__Section">
                <h1 class="Polaris-Heading">Documentación Legal</h1>
                <p>Selecciona el documento que deseas consultar:</p>
                <ul>
                    <li><a href="<?= site_url('shopify/privacy?shop=' . $shop->shop_domain . '&host=' . $host) ?>">📜 Política de Privacidad</a></li>
                    <li><a href="<?= site_url('shopify/terms?shop=' . $shop->shop_domain . '&host=' . $host) ?>">📑 Términos de Servicio</a></li>
                    <li><a href="<?= site_url('shopify/eula?shop=' . $shop->shop_domain . '&host=' . $host) ?>">⚖️ Acuerdo de Licencia de Usuario Final (EULA)</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>