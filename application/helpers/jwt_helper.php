<?php

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

if (!function_exists('verify_shopify_jwt')) {
	// Decodificar el JWT con firebase/php-jwt v6.x
	function verify_shopify_jwt($token, $api_key, $api_secret)
	{
		try {
			// \Firebase\JWT\JWT::$leeway = 120; // 120s de tolerancia para nbf/iat/exp
			// Decodificar el token con tu API Secret Key
			$decoded = JWT::decode($token, new Key($api_secret, 'HS256'));
			// Validar que tenga los campos esperados
			if (empty($decoded->dest) || empty($decoded->aud)) {
				log_message('error', 'JWT inválido: faltan claims dest/aud');
				return false;
			}
			// Validar que el audience coincida con tu api_key
			if ($decoded->aud !== $api_key) {
				log_message('error', 'JWT inválido: api_key no coincide');
				return false;
			}
			// Verificar expiración
			if (property_exists($decoded, 'exp') && $decoded->exp < time()) {
				log_message('error', 'JWT expirado');
				return false;
			}
			return $decoded; // objeto con iss, dest, sub, exp, etc.
		} catch (Exception $e) {
			log_message('error', 'JWT inválido: ' . $e->getMessage());
			return false;
		}
	}
}
