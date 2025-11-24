<?php

class Sisconet_library
{
	protected $CI;
	private $apiUrl;
	private $username;
	private $password;
	private $shop_domain;

	public function __construct()
	{
		$this->CI = &get_instance();
		$this->CI->load->config('sisconet');
		$this->CI->load->model('sisconet_model');
		$this->CI->load->model('ApiConfig_model');

		$this->apiUrl = $this->CI->config->item('apiUrl');
		$this->username = $this->CI->config->item('username');
		$this->password = $this->CI->config->item('password');
	}

	/**
	 * Endpoint: /Pedido
	 * Generar guía en DLTrans
	 */
	public function createShipment($shop, $order, $shopDetails)
	{
		$this->shop_domain = $shop;
		$login = $this->getToken($shop);
		if (!$login) {
			return ["error" => "No se pudo obtener token DLtrans"];
		}
		$endpoint = "/Pedido";
		// Mapear pedido de Shopify al payload de DLTrans
		$payload = $this->mapShopifyOrderToDltrans($order, $shopDetails);
		$headers = [
			"Authorization: Bearer {$login['Token']}",
			"Salt: {$login['Salt']}",
			"ExpirationTime: {$login['ExpirationTime']}"
		];
		$response = $this->consumirApi($endpoint, $headers, $payload, "POST");
		//$response = $this->respuesta('2');
		if (!$response || !isset($response['ResultadoRegistroEnvio'])) {
			return [
				"error" => "Respuesta inválida de DLTRANS",
				"raw"   => $response
			];
		}
		$CONGUI = "";
		$CODOFI = "";
		// Buscar el número de guía
		foreach ($response['ResultadoRegistroEnvio'] as $item) {
			if ($item['CODIGORESULTADO'] === "CONGUI") {
				$CONGUI = $item['VALORRESULTADO'];
			}
			if ($item['CODIGORESULTADO'] === "CODOFI") {
				$CODOFI = $item['VALORRESULTADO'];
			}
		}
		if (!empty($CONGUI) && !empty($CODOFI)) {
			return [
				"guide_number" => $CODOFI . $CONGUI,
				"raw"          => $response
			];
		}
		// Si llega aquí, significa que hubo un error
		$errorMsg = $response['ResultadoRegistroEnvio'][0]['VALORRESULTADO'] ?? "No se generó número de guía";
		return [
			"error" => $errorMsg,
			"raw"   => $response
		];
	}

	/**
	 * 
	 */
	public function getTracking($shop, $guide)
	{
		$this->shop_domain = $shop;
		$login = $this->getToken($shop);
		if (!$login) {
			return ["error" => "No se pudo obtener token DLtrans"];
		}
		$endpoint = "/Guia";
		// Mapear pedido de Shopify al payload de DLTrans
		// $payload = $this->mapShopifyOrderToDltrans($order, $shopDetails);
		$payload = [];
		$headers = [
			"Authorization: Bearer {$login['Token']}",
			"Salt: {$login['Salt']}",
			"ExpirationTime: {$login['ExpirationTime']}"
		];
		
		$response = $this->consumirApi($endpoint, $headers, $payload, "POST");
		if (!$response || !isset($response['ResultadoRegistroEnvio'])) {
			return [
				"error" => "Respuesta inválida de DLTRANS",
				"raw"   => $response
			];
		}
		$CONGUI = "";
		$CODOFI = "";
		// Buscar el número de guía
		foreach ($response['ResultadoRegistroEnvio'] as $item) {
			if ($item['CODIGORESULTADO'] === "CONGUI") {
				$CONGUI = $item['VALORRESULTADO'];
			}
			if ($item['CODIGORESULTADO'] === "CODOFI") {
				$CODOFI = $item['VALORRESULTADO'];
			}
		}
		if (!empty($CONGUI) && !empty($CODOFI)) {
			return [
				"guide_number" => $CODOFI . $CONGUI,
				"raw"          => $response
			];
		}
		// Si llega aquí, significa que hubo un error
		$errorMsg = $response['ResultadoRegistroEnvio'][0]['VALORRESULTADO'] ?? "No se generó número de guía";
		return [
			"error" => $errorMsg,
			"raw"   => $response
		];
	}

	/**
	 * Obtener token (login o reutilizar el existente si está vigente)
	 */
	private function getToken($shop)
	{
		$row = $this->CI->sisconet_model->getToken($shop);
		if ($row && $row->ExpirationTime > date("Y-m-d H:i:s")) {
			return (array) $row;
		}
		$endpoint = "/login";
		// recuperar credenciales configuradas desde el Panel de Shopify
		$payload = $this->CI->ApiConfig_model->getByShop($shop);
		$payload = [
			"UserName" => isset($payload->username) ? $payload->username : $this->username,
			"Password" => isset($payload->password) ? $payload->password : $this->password
		];
		$response = $this->consumirApi($endpoint, [], $payload, "POST");
		//$response = $this->respuesta('1');

		if (isset($response['Token'])) {
			$data = array_merge(
				["shop_domain" => $shop],
				$response
			);
			$this->CI->sisconet_model->insertToken($data);
			return $response;
		}
		log_message("error", "[getToken] ❌ Error obteniendo token DLTRANS: " . print_r($response, true));
		return null;
	}

	/**
	 * Método común para consumir endpoints de DLTrans
	 */
	private function consumirApi($endpoint, $headers = [], $payload = [], $method = "POST")
	{
		$url = $this->apiUrl . $endpoint;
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
			log_message("error", "[consumirApi] ❌ Error en cURL: " . curl_error($ch));
		}
		curl_close($ch);

		$response = json_decode($responseRaw, true);
		if (json_last_error() !== JSON_ERROR_NONE) {
			// Intentar limpiar si venía con basura (script, html, etc)
			if (preg_match('/\{.*\}$/s', $responseRaw, $matches)) {
				$response = json_decode($matches[0], true);
			}
		}
		$this->CI->sisconet_model->saveLog([
			"shop_domain"  => $this->shop_domain,
			"method"       => $method,
			"endpoint"     => $endpoint,
			"url"          => $url,
			"payload"      => $payload,
			"headers"      => $headers,
			"response"     => $response ?: $responseRaw
		]);
		// depurar response
		log_message("debug", "➡️ Request DLTRANS URL: $url");
		log_message("debug", "➡️ Payload: " . json_encode($payload));
		log_message("debug", "➡️ Headers: " . print_r($headers, true));
		log_message("debug", "⬅️ Raw response INICIAL: " . $responseRaw);
		log_message("debug", "⬅️ Raw response FINAL: " . print_r($response, true));
		return $response;
	}

	private function mapShopifyOrderToDltrans($order, $shopDetails)
	{
		$ejemplo = [
			"CodigoDependencia" => "1001",
			"Origen" => [
				"Pais" => "CO",
				"Ciudad" => "BOG"
			],
			"PaisDestino" => "CO",
			"TipoProducto" => 1,
			"TipoEnvio" => 6,
			"Peso" => 1,
			"ValorDeclarado" => 200000,
			"ValorAsegurado" => 200000,
			"EsDomilicio" => true,
			"EsPagoContraEntrega" => false,
			"Usuario" => 40,
			"Remitente" => [
				"Id" => "?",
				"Nombre" => [
					"Apellido" => "Mendez",
					"Nombre" => "Juan",
					"NombreCia" => "juan.mendez"
				],
				"Contacto" => [
					"Direccion" => "Cra 13a # 12a - 36",
					"Telefono" => "23124422",
					"Email" => "juan.mendez@gmail.com",
					"CodigoPostal" => "11001",
					"Ciudad" => [
						"Pais" => "CO",
						"Ciudad" => "BOG"
					]
				]
			],
			"Destinatario" => [
				"Id" => "?",
				"Nombre" => [
					"Apellido" => "Gomez",
					"Nombre" => "Carlos",
					"NombreCia" => "carlos.gomez"
				],
				"Contacto" => [
					"Direccion" => "Cra 56 # 89",
					"Telefono" => "3252223",
					"CodigoPostal" => "11001",
					"Ciudad" => [
						"Pais" => "CO",
						"Ciudad" => "BOG"
					]
				]
			],
			"DescripcionContenido" => "MERCANCIA",
			"FormaPago" => 1,
			"EsFragil" => true,
			"Observaciones" => "DELICADO",
			"Cantidad" => 1,
			"Codcli" => 0,
			"Pedido" => "TEST0001"
		];
		$payload = [
			"CodigoDependencia" => "1001",
			"Origen" => [
				"Pais" => "CO",
				"Ciudad" => "BOG"
			],
			"PaisDestino" => "CO",
			"TipoProducto" => 1, //PENDIENTE, QUEDE CONFIGURABLE
			"TipoEnvio" => 6, // PENDIENTE, QUEDE CONFIGURABLE
			"Peso" => 1,
			"ValorDeclarado" => (int) $order['total_price'] ?: 0,
			"ValorAsegurado" => (int) $order['total_price'] ?: 0,
			"EsDomilicio" => true,
			"EsPagoContraEntrega" => ($order['payment_gateway_names'][0] == "Cash on Delivery (COD)") ? true : false,
			"Usuario" => 40,
			"Remitente" => [
				"Id" => "123456", // $shopDetails['order_status_url'] ?? "?", // obtener el nro https://tienda-store1.myshopify.com/77998391552/orders/
				"Nombre" => [
					"Apellido" => $shopDetails['shop_owner'], //"Romero",
					"Nombre" => $shopDetails['shop_owner'], //"Chrystian",
					"NombreCia" => $shopDetails['name'] //"MiTienda"
				],
				"Contacto" => [
					"Direccion" => $shopDetails['address'], //"Cra 13a # 12a - 36",
					"Telefono" => $shopDetails['phone'], //"123456789",
					"Email" => $shopDetails['email'], //"tienda@mitienda.com",
					"CodigoPostal" => $shopDetails['zip'], //"11001",
					"Ciudad" => [
						"Pais" => $shopDetails['country'],
						"Ciudad" => $shopDetails['province_code']
					]
				]
			],
			"Destinatario" => [
				"Id" => $order['customer']['id'] ?? '?',
				"Nombre" => [
					"Apellido" => $order['shipping_address']['last_name'] ?? '',
					"Nombre" => $order['shipping_address']['first_name'] ?? '',
					"NombreCia" => $order['shipping_address']['company'] ?? ''
				],
				"Contacto" => [
					"Direccion" => $order['shipping_address']['address1'] ?? '',
					"Telefono" => $order['shipping_address']['phone'] ?? $order['customer']['phone'] ?? '',
					"CodigoPostal" => $order['shipping_address']['zip'] ?? '',
					"Ciudad" => [
						"Pais" => $order['shipping_address']['country_code'] ?? 'CO',
						"Ciudad" => $order['shipping_address']['province_code'] ?? ' '
					]
				]
			],
			"DescripcionContenido" => "MERCANCIA",
			"FormaPago" => 1,
			"EsFragil" => true,
			"Observaciones" => "Pedido Shopify", // "DELICADO", 
			"Cantidad" => $order['line_items'][0]['quantity'] ?? 0,
			"Codcli" => 0,
			"Pedido" => $order['order_number'] ?? $order['name']
		];
		return $payload;
		// return $ejemplo;
	}

	private function respuesta($opc)
	{
		switch ($opc) {
			case '1':
				return [
					"Token"          => "6iMrN2uYYS8jfOgM6ijRy6R/OiWCFFkkLGgTp6O19jNQpSXqf95V/n39mymdDix0QnpyLsPvzgQtSlRgfPz8kQ==",
					"Salt"           => "MXevFYoPk7LlwO++QMMohA==",
					"ExpirationTime" => "2025-08-31 20:14:39"
				];
				break;
			case '2':
				return [
					"ResultadoRegistroEnvio" => [
						[
							"TIPORESULTADO"       => "Datos pedido",
							"CODIGORESULTADO"     => "PEDIDO1",
							"DESCRIPTIVORESULTADO" => "Pedido",
							"VALORRESULTADO"      => "TEST0001"
						],
						[
							"TIPORESULTADO"       => "Datos pedido",
							"CODIGORESULTADO"     => "CONGUI",
							"DESCRIPTIVORESULTADO" => "Consecutivo de guía",
							"VALORRESULTADO"      => "00003052"
						],
						[
							"TIPORESULTADO"       => "Datos pedido",
							"CODIGORESULTADO"     => "CODOFI",
							"DESCRIPTIVORESULTADO" => "Código oficina",
							"VALORRESULTADO"      => "1001"
						],
						[
							"TIPORESULTADO"       => "Datos pedido",
							"CODIGORESULTADO"     => "FECREGGUI",
							"DESCRIPTIVORESULTADO" => "Fecha registro guia",
							"VALORRESULTADO"      => "8/31/2025 9:58:12 PM"
						]
					]
				];
				break;
		}
	}
}
