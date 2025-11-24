<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SisCoNet - Documentación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <h1>SisCoNet - DLTrans</h1>
        <hr>

        <section id="app-description">
            <h2>Descripción de la App</h2>
            <p>🚚 <strong>SisCoNet</strong> integra Shopify con la transportadora DLTrans para automatizar la generación de guías de envío, seguimiento de pedidos y actualización de estados logísticos.</p>


            <h2>SisCoNet - DLTrans</h2>
            <p>
                🚚 <strong>SisCoNet</strong> es una aplicación que integra tu tienda Shopify con DLTrans,
                permitiendo generar guías de envío automáticamente, hacer seguimiento de pedidos y
                actualizar estados logísticos de manera eficiente y segura.
            </p>
            <ul>
                <li>Creación automática de guías de envío en DLTrans.</li>
                <li>Visualización de pedidos y estado en un panel centralizado.</li>
                <li>Actualización rápida de envíos y seguimiento de paquetes.</li>
                <li>Cumplimiento con GDPR y políticas de privacidad.</li>
            </ul>
        </section>

        <section id="installation">
            <h2>Instalación</h2>
            <ol>
                <li>Acceder a la Shopify App Store y buscar SisCoNet.</li>
                <li>Instalar la app en la tienda Shopify.</li>
                <li>Permitir los permisos solicitados por la app.</li>
            </ol>


            <h2>Guía de Instalación</h2>
            <ol>
                <li>Accede a Shopify App Store o a tu panel de Shopify Partners y busca <strong>SisCoNet - DLTrans</strong>.</li>
                <li>Haz clic en "Instalar app" y autoriza los permisos requeridos (Pedidos, Clientes, Webhooks).</li>
                <li>Después de la instalación, serás redirigido al <strong>Dashboard SisCoNet</strong> en tu tienda Shopify.</li>
                <li>Verifica que tu tienda aparezca conectada y que se muestre tu token almacenado.</li>
                <li>Opcional: Configura alertas o notificaciones desde la sección <strong>Configuración</strong>.</li>
            </ol>
        </section>

        <section id="usage">
            <h2>Uso de la App</h2>
            <ul>
                <li>Dashboard: visualiza todos los pedidos y su estado.</li>
                <li>Generación de guías: las órdenes se envían automáticamente a DLTrans.</li>
                <li>Notificaciones: actualización automática de estados y envío de tracking al cliente.</li>
            </ul>


            <h2>Manual de Uso</h2>
            <p>Desde el dashboard puedes:</p>
            <ul>
                <li>📦 Ver todos los pedidos recibidos de Shopify y sus guías DLTrans.</li>
                <li>🔄 Actualizar la tabla de pedidos haciendo clic en el botón "Actualizar".</li>
                <li>🔍 Consultar el detalle de cada pedido haciendo clic en "Ver detalle".</li>
                <li>⚙️ Cambiar configuraciones en la sección <strong>Configuración</strong>.</li>
            </ul>
            <p>La tabla de pedidos es dinámica y se actualiza automáticamente mediante AJAX, garantizando
                que siempre veas la información más reciente.</p>
        </section>

        <section id="webhooks">
            <h2>Webhooks</h2>
            <p>La app maneja los siguientes webhooks de Shopify:</p>
            <ul>
                <li><strong>orders/create</strong>: registro de nuevo pedido y generación de guía.</li>
                <li><strong>orders/paid</strong>: actualización de estado de pago.</li>
                <li><strong>app/uninstalled</strong>: marca la tienda como desinstalada.</li>
                <li><strong>customers/data_request</strong> y <strong>customers/redact</strong>: cumplimiento GDPR.</li>
                <li><strong>shop/redact</strong>: eliminación de datos de la tienda según GDPR.</li>
            </ul>
        </section>

        <section id="gdpr">
            <h2>Privacidad y GDPR</h2>
            <p>La app cumple con las políticas de Shopify para privacidad y manejo de datos personales. Todos los webhooks relacionados con GDPR se procesan para anonimizar o eliminar información según corresponda.</p>
        </section>

        <section id="faq">
            <h2>Preguntas frecuentes</h2>
            <ul>
                <li><strong>❌ Error "Invalid token" o JWT expirado:</strong> Refresca la sesión de Shopify o espera unos segundos para que se renueve el token automáticamente.</li>
                <li><strong>⚠️ Webhooks no se registran:</strong> Verifica que la app tenga permisos completos de lectura/escritura de pedidos y clientes.</li>
                <li><strong>❓ Dashboard no carga:</strong> Comprueba que el parámetro "shop" esté presente en la URL y que la tienda esté registrada en tu base de datos.</li>
            </ul>
        </section>


        <section id="support">
            <h2>Soporte</h2>
            <p>Para soporte o dudas técnicas, contactar a <a href="mailto:soporte@sisconet.com">soporte@sisconet.com</a>.</p>


            <h2>Soporte</h2>
            <p>Si necesitas ayuda con SisCoNet, puedes contactarnos mediante:</p>
            <ul>
                <li>Email: <a href="mailto:soporte@sisconet.com">soporte@sisconet.com</a></li>
                <li>Chat en vivo: disponible en el dashboard de la app</li>
                <li>Documentación online: <a href="https://docs.sisconet.com">https://docs.sisconet.com</a></li>
            </ul>
            <p>Nos aseguramos de responder todas las consultas en un máximo de 24 horas hábiles.</p>
        </section>

        <section id="privacy">
            <h2>Política de Privacidad</h2>
            <p>La app cumple con GDPR y protege los datos de tus clientes. Todos los datos se manejan
                de acuerdo con las políticas de Shopify y solo se usan para generar guías de envío y
                actualizar pedidos.</p>
            <p>Consulta la política completa aquí: <a href="<?= site_url('shopify/privacy') ?>">Política de Privacidad</a></p>
        </section>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>