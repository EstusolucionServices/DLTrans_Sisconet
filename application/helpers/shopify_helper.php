<?php

/**
 * 
 */
if (!function_exists('consumirApiShopify')) {
	function consumirApiShopify($url, $headers = [], $payload = [], $method = "POST")
	{
		$headers = array_merge(
			['Content-Type: application/json'],
			$headers
		);
		$ch = curl_init();
		switch (strtoupper($method)) {
			case "GET":
				if (!empty($payload)) {
					$url .= "?" . http_build_query($payload);
				}
				break;
			case "POST":
				curl_setopt($ch, CURLOPT_POST, true);
				curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
				break;
			default: // Para PUT, DELETE, PATCH, etc.
				curl_setopt($ch, CURLOPT_CUSTOMREQUEST, strtoupper($method));
				if (!empty($payload)) {
					curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
				}
				break;
		}
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
		$responseRaw = curl_exec($ch);
		if (curl_errno($ch)) {
			log_message("error", "❌ HELPER en cURL: " . curl_error($ch));
			curl_close($ch);
			return ['error' => true, 'message' => curl_error($ch)];
		}

		curl_close($ch);

		$response = json_decode($responseRaw, true);
		if (json_last_error() !== JSON_ERROR_NONE) {
			// Intentar limpiar si venía con basura (script, html, etc)
			if (preg_match('/\{.*\}$/s', $responseRaw, $matches)) {
				$response = json_decode($matches[0], true);
			}
		}
		// depurar response
		// log_message("debug", "➡️ URL: $url");
		// log_message("debug", "➡️ Headers: " . print_r($headers, true));
		// log_message("debug", "➡️ Payload: " . json_encode($payload));
		// log_message("debug", "⬅️ Raw response: " . $responseRaw);
		// log_message("debug", "⬅️ Raw response FINAL: " . print_r($response, true));
		return $response; // retorna en formato Array 
	}
}
