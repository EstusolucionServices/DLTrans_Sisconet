<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

use Firebase\JWT\JWT;
use Firebase\JWT\JWK;
use Firebase\JWT\Key;

if (!function_exists('verify_shopify_bearer')) {
    /**
     * Verifica un token de Shopify proveniente del front:
     * - HS256 (session token)  → con SHOPIFY_API_SECRET
     * - RS256 (OIDC ID Token)  → con JWKS de accounts.shopify.com
     *
     * Valida aud, iss y aplica leeway.
     * Retorna stdClass $claims.
     */
    function verify_shopify_bearer(
        string $token,
        string $apiKey,
        string $clientSecret,                       // SHOPIFY_API_SECRET
        string $jwksUri = 'https://accounts.shopify.com/oauth/discovery/keys',
        string $oidcIssuer = 'https://accounts.shopify.com',
        int $leeway = 300
    ) {
        JWT::$leeway = $leeway;

        // --- parse header/payload para decidir la ruta
        [$h64, $p64] = array_pad(explode('.', $token), 3, null);
        $hdr = json_decode(base64_decode(strtr($h64, '-_', '+/')), true) ?: [];
        $alg = $hdr['alg'] ?? null;
        $kid = $hdr['kid'] ?? null;

        // --- util: cargar JWKS con cache 24h
        $loadJwks = function () use ($jwksUri) {
            $cacheFile = sys_get_temp_dir() . '/jwks_shopify_cache.json';
            // cache válido
            if (file_exists($cacheFile) && (time() - filemtime($cacheFile) < 24 * 3600)) {
                $json = json_decode(file_get_contents($cacheFile), true);
                if (isset($json['keys'])) return $json;
            }
            // fetch con hardening
            $ch = curl_init($jwksUri);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 10,
                CURLOPT_CONNECTTIMEOUT => 7,
                CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_USERAGENT => 'ShopifyDLTrans-OIDC/1.0 (+PHP cURL)',
            ]);
            $resp = curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $err  = curl_error($ch);
            curl_close($ch);
            if ($code !== 200 || !$resp) {
                log_message('error', "OIDC JWKS fetch fail: http={$code} err='{$err}'");
                throw new Exception('No se pudo obtener JWKS del issuer');
            }
            file_put_contents($cacheFile, $resp);
            return json_decode($resp, true);
        };

        // --- ruta HS256 (session token)
        if ($alg === 'HS256') {
            if (!$clientSecret) {
                throw new Exception('Falta SHOPIFY_API_SECRET para validar HS256');
            }
            try {
                $claims = JWT::decode($token, new Key($clientSecret, 'HS256'));
            } catch (Throwable $e) {
                log_message('error', 'Session token HS256 inválido: ' . $e->getMessage());
                throw new Exception('Firma inválida');
            }

            // Validación de claims típica de session token (HS256)
            $aud = $claims->aud ?? null;
            $audList = is_array($aud) ? $aud : [$aud];
            if (!in_array($apiKey, $audList, true)) {
                log_message('error', "HS256 aud mismatch: token_aud=" . json_encode($audList) . " expected='{$apiKey}'");
                throw new Exception('Audience inválido');
            }

            $iss = rtrim((string)($claims->iss ?? ''), '/');
            $okIss =
                preg_match('#^https://[^/]+\.myshopify\.com/admin$#', $iss) ||
                preg_match('#^https://admin\.shopify\.com/store/[^/]+$#', $iss);
            if (!$okIss) {
                log_message('error', "HS256 iss inesperado: '{$iss}'");
                throw new Exception('Issuer inválido');
            }

            return $claims;
        }

        // --- ruta RS256 (OIDC con JWKS)
        if ($alg === 'RS256') {
            // Cargar JWKS y verificar firma (con refresh si falla)
            $jwks = $loadJwks();
            try {
                $keys = JWK::parseKeySet($jwks, 'RS256');
                $claims = JWT::decode($token, $keys);
            } catch (Throwable $e) {
                // reintento por rotación de llaves
                @unlink(sys_get_temp_dir() . '/jwks_shopify_cache.json');
                $jwks = $loadJwks();
                try {
                    $keys = JWK::parseKeySet($jwks, 'RS256');
                    $claims = JWT::decode($token, $keys);
                } catch (Throwable $e2) {
                    log_message('error', 'OIDC firma inválida: ' . $e->getMessage() . " | kid=" . ($kid ?: '(sin kid)'));
                    throw new Exception('Firma inválida');
                }
            }

            // Validación de claims OIDC (RS256)
            $iss = rtrim((string)($claims->iss ?? ''), '/');
            if ($iss !== rtrim($oidcIssuer, '/')) {
                log_message('error', "OIDC iss mismatch: token='{$iss}' expected='" . rtrim($oidcIssuer, '/') . "'");
                throw new Exception('Issuer inválido');
            }
            $aud = $claims->aud ?? null;
            $audList = is_array($aud) ? $aud : [$aud];
            if (!in_array($apiKey, $audList, true)) {
                log_message('error', "OIDC aud mismatch: token_aud=" . json_encode($audList) . " expected='{$apiKey}'");
                throw new Exception('Audience inválido');
            }
            return $claims;
        }

        // Algoritmo desconocido
        log_message('error', "JWT alg no soportado o ausente: " . var_export($alg, true));
        throw new Exception('Algoritmo no soportado');
    }
}

if (!function_exists('normalize_shop_domain')) {
    /**
     * Normaliza a {shop}.myshopify.com
     * - dest = https://{shop}.myshopify.com/admin → {shop}.myshopify.com
     * - dest = https://admin.shopify.com/store/{shop} → {shop}.myshopify.com
     * - fallback: intenta claims->shop si viene con .myshopify.com
     */
    function normalize_shop_domain(?string $dest, $claims = null): ?string
    {
        if (!$dest) return null;

        $u = parse_url($dest);
        $host = $u['host'] ?? '';
        $path = $u['path'] ?? '';

        // Caso 1: host ya es {shop}.myshopify.com
        if ($host && preg_match('/\.myshopify\.com$/', $host)) {
            return $host;
        }

        // Caso 2: admin.shopify.com/store/{shop}
        if ($host === 'admin.shopify.com' && preg_match('#/store/([^/]+)#', $path, $m)) {
            return $m[1] . '.myshopify.com';
        }

        // Caso 3: intentar con claim "shop"
        if ($claims && isset($claims->shop) && preg_match('/\.myshopify\.com$/', $claims->shop)) {
            return $claims->shop;
        }

        return null;
    }
}
