<?php
/**
 * Script para probar recepción de webhooks obligatorios en tu app Shopify
 */

$api_secret = "0985fea157cc35706fac9e63a04c2d39"; // <-- cambia por el secreto de tu app Shopify
$endpoint   = "https://simply-engaging-jaybird.ngrok-free.app/index.php/shopify/webhooks";

// Cuerpo de prueba (ejemplo customers/data_request)
$body = json_encode([
    "shop_id" => 954889,
    "shop_domain" => "shopify-shop.myshopify.com",
    "customer" => [
        "id" => 191167,
        "email" => "example@shopify.com",
        "phone" => "555-625-1199"
    ],
    "orders_requested" => [299938, 280263, 220458],
    "data_request" => ["id" => 9999]
], JSON_UNESCAPED_SLASHES);

// Generar HMAC como lo hace Shopify
$hmac = base64_encode(hash_hmac('sha256', $body, $api_secret, true));

// Headers que Shopify enviaría
$headers = [
    "Content-Type: application/json",
    // "X-Shopify-Topic: customers/data_request",
    // "X-Shopify-Topic: customers/redact",
    "X-Shopify-Topic: shop/redact",
    "X-Shopify-Shop-Domain: shopify-shop.myshopify.com",
    "X-Shopify-Hmac-Sha256: {$hmac}"
];

// Enviar petición
$ch = curl_init($endpoint);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $body);

$response = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "➡️  Enviado a: {$endpoint}\n";
echo "➡️  HMAC calculado: {$hmac}\n";
echo "➡️  Status HTTP: {$httpcode}\n";
echo "➡️  Respuesta: {$response}\n";
