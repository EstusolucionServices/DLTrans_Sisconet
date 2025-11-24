<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Política de Privacidad - SisCoNet</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-5">
        <h1 class="mb-4 text-primary">📜 Política de Privacidad – SisCoNet App</h1>

        <!-- Tabs de idiomas -->
        <ul class="nav nav-tabs" id="privacyTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="es-tab" data-bs-toggle="tab" data-bs-target="#es" type="button" role="tab">Español</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="en-tab" data-bs-toggle="tab" data-bs-target="#en" type="button" role="tab">English</button>
            </li>
        </ul>

        <div class="tab-content p-4 bg-white border border-top-0 rounded-bottom shadow-sm" id="privacyTabsContent">
            <!-- Español -->
            <div class="tab-pane fade show active" id="es" role="tabpanel" aria-labelledby="es-tab">
                <p><strong>Última actualización:</strong> 16 de septiembre de 2025</p>

                <h3>1. Introducción</h3>
                <p>Gracias por utilizar <strong>SisCoNet App</strong> (“la Aplicación”).
                    Esta política de privacidad describe cómo recopilamos, usamos y protegemos la información de las tiendas y clientes cuando utilizan nuestra aplicación disponible en la Shopify App Store.</p>

                <h3>2. Información que recopilamos</h3>
                <ul>
                    <li>Dominio de la tienda (shop_domain).</li>
                    <li>Token de acceso seguro (access_token).</li>
                    <li>Datos básicos de la tienda (nombre, email de contacto, propietario).</li>
                    <li>Datos de pedidos (número de orden, estado de envío, guía de transporte).</li>
                    <li>Datos de clientes necesarios para generar guías de transporte (nombre y dirección de envío).</li>
                </ul>

                <h3>3. Uso de la información</h3>
                <ul>
                    <li>Conectar su tienda de Shopify con los servicios de SisCoNet / DLTrans.</li>
                    <li>Generar y sincronizar guías de envío.</li>
                    <li>Mostrar el estado de pedidos y envíos en el panel de la aplicación.</li>
                    <li>Mejorar el funcionamiento y la seguridad de la aplicación.</li>
                </ul>

                <h3>4. Retención y eliminación de datos</h3>
                <p>Mantenemos los datos mientras la aplicación esté instalada.
                    Si desinstala la aplicación, eliminaremos los tokens de acceso y datos de la tienda en un plazo máximo de <strong>30 días</strong>.
                    También cumplimos con solicitudes de borrado de clientes según GDPR/CCPA.</p>

                <h3>5. Cumplimiento con GDPR/CCPA</h3>
                <p>Respondemos automáticamente a los webhooks de Shopify:</p>
                <ul>
                    <li><code>customers/data_request</code></li>
                    <li><code>customers/redact</code></li>
                    <li><code>shop/redact</code></li>
                </ul>

                <h3>6. Seguridad</h3>
                <p>Tomamos medidas razonables para proteger la información, incluyendo conexiones HTTPS, control de accesos y almacenamiento seguro en base de datos.</p>

                <h3>7. Contacto</h3>
                <p>📧 <a href="mailto:tu-email@tudominio.com">tu-email@tudominio.com</a></p>
            </div>

            <!-- English -->
            <div class="tab-pane fade" id="en" role="tabpanel" aria-labelledby="en-tab">
                <p><strong>Last updated:</strong> September 16, 2025</p>

                <h3>1. Introduction</h3>
                <p>Thank you for using <strong>SisCoNet App</strong> (“the Application”).
                    This privacy policy explains how we collect, use, and protect store and customer information when using our application available in the Shopify App Store.</p>

                <h3>2. Information we collect</h3>
                <ul>
                    <li>Store domain (shop_domain).</li>
                    <li>Secure access token (access_token).</li>
                    <li>Basic store details (name, contact email, owner).</li>
                    <li>Order data (order number, shipping status, tracking number).</li>
                    <li>Customer data required for shipping labels (name and shipping address).</li>
                </ul>

                <h3>3. How we use the information</h3>
                <ul>
                    <li>Connect your Shopify store with SisCoNet / DLTrans services.</li>
                    <li>Generate and synchronize shipping labels.</li>
                    <li>Display order and shipment status within the app dashboard.</li>
                    <li>Improve the functionality and security of the app.</li>
                </ul>

                <h3>4. Data retention and deletion</h3>
                <p>We keep data while the app remains installed.
                    If the app is uninstalled, we delete store data and tokens within <strong>30 days</strong>.
                    We also comply with customer deletion requests under GDPR/CCPA.</p>

                <h3>5. GDPR/CCPA compliance</h3>
                <p>We automatically respond to Shopify webhooks:</p>
                <ul>
                    <li><code>customers/data_request</code></li>
                    <li><code>customers/redact</code></li>
                    <li><code>shop/redact</code></li>
                </ul>

                <h3>6. Security</h3>
                <p>We take reasonable measures to protect information, including HTTPS connections, restricted access, and secure database storage.</p>

                <h3>7. Contact</h3>
                <p>📧 <a href="mailto:tu-email@tudominio.com">tu-email@tudominio.com</a></p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>