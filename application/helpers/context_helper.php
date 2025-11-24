<?php
function detect_context()
{
    $shop  = $CI = &get_instance();
    $shop = $CI->input->get('shop', true);
    $host  = $CI->input->get('host', true); // base64 shopify host
    // Heurística mínima: si trae shop+host => embedded
    if ($shop && $host) return ['mode' => 'embedded', 'shop' => $shop, 'host' => $host];

    // Alternativa: encabezado de App Bridge o sesión establecida
    $hdr = isset($_SERVER['HTTP_X_SHOPIFY_SHOP_DOMAIN']) ? $_SERVER['HTTP_X_SHOPIFY_SHOP_DOMAIN'] : null;
    if ($hdr) return ['mode' => 'embedded', 'shop' => $hdr, 'host' => null];

    return ['mode' => 'admin', 'shop' => null, 'host' => null];
}
