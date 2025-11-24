<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Shopify extends CI_Controller
{

	private $api_key;
	private $api_secret;
	private $scopes;
	private $redirect_uri;
	private $api_version;
	private $issuer;
	private $jwks_uri;

	public function __construct()
	{
		parent::__construct();
		$this->load->helper(['url', 'file', 'jwt', 'shopify', 'context', 'oidc']);
		$this->load->library('session');
		$this->load->library('sisconet_library'); // SisCoNet
		$this->load->config('shopify');
		$this->load->model('Shop_model');
		$this->load->model('ApiConfig_model');

		$this->api_key       = $this->config->item('shopify_api_key');
		$this->api_secret    = $this->config->item('shopify_api_secret');
		$this->scopes        = $this->config->item('shopify_scopes');
		$this->redirect_uri  = $this->config->item('shopify_redirect_uri');
		$this->api_version   = $this->config->item('shopify_api_version');
		$this->issuer        = $this->config->item('oidc_issuer');
		$this->jwks_uri      = $this->config->item('oidc_jwks_uri');
	}

	/** 
	 * STEP 1: Install
	 */
	public function install()
	{
		$params = $this->input->get();
		if (empty($params['shop'])) {
			show_error('No se recibió el parámetro shop', 400);
		}

		$state = bin2hex(random_bytes(16));  // String aleatorio para evitar ataques CSRF.
		$this->session->set_userdata('shopify_oauth_state', $state);

		$install_url = "https://{$params['shop']}/admin/oauth/authorize?"
			. "client_id={$this->api_key}"
			. "&scope=" . urlencode($this->scopes)
			. "&redirect_uri=" . urlencode($this->redirect_uri)
			. "&state={$state}";
		log_message('debug', "[install] {$install_url}");
		redirect($install_url);
	}

	/**
	 * STEP 2: Callback after install
	 */
	public function callback()
	{
		$params = $this->input->get();
		if (empty($params['shop']) || empty($params['hmac']) || empty($params['state'])) {
			log_message('error', "[callback] Parámetros incorrectos: " . print_r($params, true));
			show_error('Parámetros incorrectos', 400);
		}

		// Validar state
		$savedState = $this->session->userdata('shopify_oauth_state');
		if (!$params['state'] || $params['state'] !== $savedState) {
			log_message('error', "[callback] - State inválido. Recibido: {$params['state']}, esperado: {$savedState}");
			show_error('State inválido', 400);
		}

		// Validar HMAC (verificar integridad)
		if (!$this->verifyHmac($params)) show_error('Error en verificación HMAC', 400);

		// Obtener el Access Token de la tienda que acaba de instalar la app
		$access_token = $this->getAccessToken($params['shop'], $params['code']);
		if (!$access_token) show_error("No se pudo obtener el accessToken", 400);

		// Registrar tienda que acaba de instalar la app
		$this->Shop_model->saveShop($params['shop'], $access_token, $this->scopes);

		// Registrar webhooks de la tienda
		$this->registerWebhooks($params['shop'], $access_token);

		// Registrar información de la tienda
		$shopInfo = $this->fetchShopInfo($params['shop'], $access_token);
		$this->Shop_model->saveShopDetails($shopInfo);

		// Redirigir al dashboard embebido
		log_message('debug', "[callback] Tienda registrada correctamente: {$params['shop']} & host={$params['host']}");
		redirect("shopify/launch?shop={$params['shop']}&host={$params['host']}");
	}

	/**
	 * Verify HMAC for callback
	 */
	private function verifyHmac($params)
	{
		if (!isset($params['hmac'])) return false;

		$hmac = $params['hmac'];
		unset($params['hmac']);
		ksort($params);

		$query = urldecode(http_build_query($params));
		$calculated_hmac = hash_hmac('sha256', $query, $this->api_secret);

		$is_valid = hash_equals($hmac, $calculated_hmac);
		log_message('debug', "[verifyHmac] HMAC valido: " . ($is_valid ? 'YES' : 'NO'));
		return $is_valid;
	}

	/**
	 * Intercambiar code por access_token 
	 */
	private function getAccessToken($shop, $code)
	{
		$url = "https://{$shop}/admin/oauth/access_token";
		$payload = array(
			"client_id" => $this->api_key,
			"client_secret" => $this->api_secret,
			"code" => $code
		);
		$response = consumirApiShopify($url, [], $payload, "POST");
		if (empty($response['access_token'])) {
			log_message('error', "[getAccessToken] Error en el intercambio de tokens de Shopify: " . json_encode($response));
		}
		log_message('debug', "[getAccessToken] AccessToken Response: " . json_encode($response));
		return $response['access_token'] ?? null;
	}

	/**
	 * Registrar webhooks de Shopify
	 */
	private function registerWebhooks($shop, $access_token)
	{
		$webhooks = [
			[
				'topic'   => 'orders/create',
				'address' => site_url('shopify/webhooks/orders/create'),
				'format'  => 'json'
			],
			[
				'topic'   => 'orders/paid',
				'address' => site_url('shopify/webhooks/orders/paid'),
				'format'  => 'json'
			],
			[
				'topic'   => 'app/uninstalled',
				'address' => site_url('shopify/webhooks/app/uninstalled'),
				'format'  => 'json'
			],
			[
				'topic' => 'fulfillment_orders/create',
				'address' => site_url('shopify/webhooks/fulfillment_create'),
				'format'  => 'json'
			],
			[
				'topic' => 'fulfillment_orders/fulfillment_request_submitted',
				'address' => site_url('shopify/webhooks/fulfillment_request_submitted'),
				'format'  => 'json'
			],
			[
				'topic' => 'fulfillment_orders/cancellation_request_submitted',
				'address' => site_url('shopify/webhooks/cancellation_request_submitted'),
				'format'  => 'json'
			],
		];
		$url = "https://{$shop}/admin/api/{$this->api_version}/webhooks.json";
		$headers = [
			"X-Shopify-Access-Token: {$access_token}"
		];
		foreach ($webhooks as $wh) {
			$payload = ['webhook' => $wh];
			$response = consumirApiShopify($url, $headers, $payload, "POST");
			// Detecta si viene anidado
			$body = $response['body'] ?? $response;
			// Detecta éxito/fallo
			$isSuccess = false;
			if (isset($body['webhook']) && is_array($body['webhook'])) {
				$isSuccess = true;
			} elseif (isset($body['errors'])) {
				$isSuccess = false;
			}
			$data = [
				'shop' => $shop,
				'topic' => $wh['topic'],
				'address' => $wh['address'],
				'status' => $isSuccess ? 'success' : 'failed',
				'response_message' => json_encode($response),
				'payload' => json_encode($payload),
			];
			log_message('debug', "[registerWebhooks] {$isSuccess}: " . print_r($data, true));
			$this->Shop_model->saveWebhookRegister($data);
		}
	}

	/**
	 * Consumir API de Shopify para obtener la información de la tienda
	 */
	private function fetchShopInfo($shop_domain, $access_token)
	{
		$url = "https://{$shop_domain}/admin/api/" . $this->api_version . "/shop.json";
		$headers = [
			"X-Shopify-Access-Token: {$access_token}"
		];
		$response = consumirApiShopify($url, $headers, [], "GET");
		return $response;
	}

	/**
	 * Método común para procesar webhooks
	 * @return 200 - Siempre se retorna 200 OK porque Shopify requiere esa respuesta
	 */
	public function webhooks($resource = null, $action = null)
	{
		// Headers de Shopify
		$hmac_header = $_SERVER['HTTP_X_SHOPIFY_HMAC_SHA256'] ?? '';
		$topic       = $_SERVER['HTTP_X_SHOPIFY_TOPIC'] ?? 'unknown';
		$shop_domain = $_SERVER['HTTP_X_SHOPIFY_SHOP_DOMAIN'] ?? null;
		$body        = file_get_contents('php://input');
		// =================================================================
		// 1. VALIDACIÓN DE TIENDA
		// Si la tienda es desconocida, rechazamos la solicitud.
		// =================================================================
		if (!$shop_domain || !$this->Shop_model->getByShop($shop_domain)) {
			log_message('debug', "[webhooks] Webhook ignorado de tienda desconocida: {$shop_domain}");
			// Devolver 401 para rechazar solicitudes no autenticadas o desconocidas.
			http_response_code(401);
			return;
		}
		// =================================================================
		// 2. VALIDACIÓN HMAC (Seguridad Obligatoria)
		// El HMAC debe coincidir para garantizar que la solicitud proviene de Shopify.
		// =================================================================
		$calculated_hmac = base64_encode(hash_hmac('sha256', $body, $this->api_secret, true));
		if (!hash_equals($hmac_header, $calculated_hmac)) {
			log_message('error', "[webhooks] ❌ HMAC inválido en webhook {$topic} de {$shop_domain}");
			// Es OBLIGATORIO retornar 401 (Unauthorized) cuando el HMAC es inválido.
			http_response_code(401);
			return;
		}
		// =================================================================
		// 3. PROCESAMIENTO (Si llega aquí, el webhook es AUTÉNTICO)
		// =================================================================
		// Guardar consumo de webhook
		$this->Shop_model->saveWebhookLog([
			'shop_domain' => $shop_domain,
			'topic'       => $topic,
			'payload'     => $body
		]);
		log_message('debug', "[webhooks] ✅ {$topic} recibido de {$shop_domain}");

		$payload = json_decode($body, true);
		// Procesar según el topic
		switch ($topic) {
			case 'orders/create':
				$this->_handleOrderCreate($shop_domain, $payload);
				break;
			case 'orders/paid':
				$this->_handleOrderPaid($shop_domain, $payload);
				break;
			case 'app/uninstalled':
				$this->_handleAppUninstalled($shop_domain);
				break;
			case 'customers/data_request':
			case 'customers/redact':
			case 'shop/redact':
				// Manejadores de GDPR
				$handler = '_handle' . str_replace('/', '', ucwords($topic, '/'));
				if (method_exists($this, $handler)) {
					$this->{$handler}($shop_domain, $payload);
				}
				break;
			case 'fulfillment_orders/create':
			case 'fulfillment_orders/fulfillment_request_submitted':
			case 'fulfillment_orders/cancellation_request_submitted':
				log_message('debug', "Webhook de fulfillment recibido: {$topic}");
				break;
			// case 'customers/data_request':
			// 	$this->_handleDataRequest($shop_domain, $payload);
			// 	break;
			// case 'customers/redact':
			// 	$this->_handleCustomersRedact($shop_domain, $payload);
			// 	break;
			// case 'shop/redact':
			// 	$this->_handleShopRedact($shop_domain);
			// 	break;
			// case 'fulfillment_orders/create':
			// 	log_message('debug', "entró fulfillment_orders/create");
			// 	break;
			// case 'fulfillment_orders/fulfillment_request_submitted':
			// 	log_message('debug', "entró fulfillment_orders/fulfillment_request_submitted");
			// 	break;
			// case 'fulfillment_orders/cancellation_request_submitted':
			// 	log_message('debug', "entró fulfillment_orders/cancellation_request_submitted");
			// 	break;
			default:
				log_message('debug', "Webhook recibido con topic no implementado: {$topic}");
		}
		// =================================================================
		// 4. RESPUESTA FINAL DE ÉXITO
		// Si el procesamiento ha terminado (no importa si la lógica interna falló o no)
		// la plataforma (Shopify) espera un 200 (OK).
		// =================================================================
		http_response_code(200);
		return;
	}

	/**
	 * Webhook: cuando se crea una orden
	 */
	private function _handleOrderCreate($shop_domain, $payload)
	{
		// Guardar orden de Shopify
		$this->Shop_model->saveOrder($shop_domain, $payload);

		$shopDetails = $this->Shop_model->getDetailsByShop($shop_domain);
		$response = $this->sisconet_library->createShipment($shop_domain, $payload, (array) $shopDetails);
		if ($response && isset($response['guide_number'])) {
			// Guardar shipment
			$this->Shop_model->saveShipment($shop_domain, $payload['id'], $response);
			//$this->updateShopifyTracking($payload['id'], $response['guide_number']);
		}
	}

	/**
	 * Webhook: cuando una orden es pagada / Actualizar estado a pagado
	 */
	private function _handleOrderPaid($shop_domain, $payload)
	{
		//$this->Shop_model->mark_order_paid($shop_domain, $payload['id']);
	}

	/**
	 * Webhook: cuando desinstalan la app / Marcar tienda como desinstalada
	 */
	private function _handleAppUninstalled($shop_domain)
	{
		$this->Shop_model->uninstalled($shop_domain);
	}

	/**
	 * Webhook: Buscar datos de cliente
	 */
	private function _handleDataRequest($shop_domain, $payload)
	{
		// Ejemplo: devolver los datos que guardaste de ese cliente
		// Aquí no es necesario responder con datos a Shopify, solo asegurarte
		// de que tu app puede extraerlos y enviarlos si Shopify lo requiere.
		log_message('debug', "[_handleDataRequest] GDPR para shop {$shop_domain}, customer_id: {$payload['customer']['id']}");
		$this->Shop_model->searchCustomer($shop_domain, $payload['customer']['id']);
	}

	/**
	 * Webhook: Borrar datos de cliente
	 */
	private function _handleCustomersRedact($shop_domain, $payload)
	{
		log_message('debug', "GDPR redact (delete customer) en {$shop_domain}, customer_id: {$payload['customer']['id']}");
		$this->Shop_model->deleteCustomer($shop_domain, $payload['customer']['id']);
	}

	/**
	 * Webhook: Borrar datos de la tienda
	 */
	private function _handleShopRedact($shop_domain)
	{
		log_message('debug', "GDPR shop redact (delete shop) en {$shop_domain}");
		$this->Shop_model->deleteShop($shop_domain);
	}

	public function ping()
	{
		$this->output->set_content_type('application/json');
		echo json_encode([
			'ok' => true,
			'php' => PHP_VERSION,
			'time' => date('c')
		]);
	}
	public function health()
	{
		$this->output
			->set_status_header(200)
			->set_content_type('application/json')
			->set_output(json_encode([
				'status' => 'ok',
				'timestamp' => date('c'),
				'app' => 'DLTrans Transportadora'
			]));
	}

	public function getSisconetLogs()
	{

		$authHeader = $this->input->get_request_header('Authorization', TRUE);
		if (!$authHeader || stripos($authHeader, 'Bearer ') !== 0) {
			return $this->output
				->set_status_header(401)
				->set_output(json_encode(['error' => 'Missing or invalid Authorization header']));
		}

		$token = trim(substr($authHeader, 7));
		$decoded = verify_shopify_jwt($token, $this->api_key, $this->api_secret);

		if (!$decoded) {
			return $this->output
				->set_status_header(401)
				->set_output(json_encode(['error' => 'Invalid or expired token']));
		}

		// Normalizar dominio
		$shopDomain = parse_url($decoded->dest, PHP_URL_HOST);
		if (!$shopDomain) {
			log_message('error', 'No se pudo extraer dominio del JWT dest');
			return $this->output->set_status_header(400)->set_output(json_encode(['error' => 'Invalid shop domain']));
		}

		// Consultar y responder
		$logs = $this->Shop_model->get_sisconet_logs($shopDomain);
		return $this->output
			->set_content_type('application/json')
			->set_output(json_encode($logs));
	}




	/**
	 * Valida la presencia de shop y host, e ignora peticiones automáticas.
	 * @param string $shop
	 * @param string $host
	 * @return bool Retorna TRUE si los parámetros son válidos, FALSE si se ignora el request.
	 */
	private function validarParametros($method, $shop, $host)
	{
		if (!$shop || !$host) {
			// Ignorar requests automáticos sin parámetros (como health checks)
			$userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
			// 🚨 Si el User Agent contiene 'Shopify' o está vacío, asumimos que es un check automático
			if (stripos($userAgent, 'Shopify') !== false || empty($_SERVER['HTTP_USER_AGENT'])) {
				log_message('debug', 'Petición automática de Shopify sin parámetros.');
				return false;
			}
			// Si no es un check automático, es un error de usuario/configuración
			log_message('error', "[{$method}] Parámetros incorrectos shop:{$shop} | host:{$host}");
			show_error('Parámetros incorrectos', 400);
			return false;
		}
		return true;
	}

	/**
	 * Punto de entrada dentro del Admin (Embedded).
	 * Shopify nos abre con ?shop=xxx.myshopify.com&host=BASE64...
	 * Aquí NO hacemos OAuth; solo renderizamos una página que luego
	 * inicializa App Bridge y navega a /shopify/dashboard.
	 */
	public function launch()
	{
		$shop = $this->input->get('shop');
		$host = $this->input->get('host');
		if (!$this->validarParametros("launch", $shop, $host)) {
			return;
		}

		$shopData = $this->Shop_model->getByShop($shop);
		if (!$shopData || empty($shopData->access_token)) {
			// 🚨 Primera vez (No instalada) → redirigir a OAuth (install)
			log_message('debug', "[launch] Tienda {$shop} sin token, redirigiendo a install().");
			redirect("shopify/install?shop={$shop}&host={$host}");
			return;
		}

		// 🔹 Si ya está instalado → mostrar dashboard
		log_message('debug', "[launch] Tienda {$shop} ya tiene token, cargando dashboard.");
		$shopDetails = $this->Shop_model->getDetailsByShop($shop);
		$shipments = $this->Shop_model->getShipments();

		$this->load->view('shopify/layout/header', [
			'is_embedded' => TRUE,
			'api_key' => $this->api_key,
			'host' => $host,
			'shop' => $shopData,
			'shopDetails'    => $shopDetails
		]);
		$this->load->view('shopify/dashboard', [
			'is_embedded' => TRUE,
			'shop' => $shopData,
			'shopDetails' => $shopDetails,
			'shipments' => $shipments
		]);
		$this->load->view('shopify/layout/footer', [
			'is_embedded' => TRUE,
		]);
	}

	public function settings()
	{
		$shop = $this->input->get('shop');
		$host = $this->input->get('host');

		// 1. Validar Parámetros y Salir si es un health check o request inválido
		if (!$this->validarParametros("settings", $shop, $host)) {
			return;
		}

		// 2. Cargar datos de la tienda y credenciales DLTRANS (si existen)
		$shopData = $this->Shop_model->getByShop($shop);
		if (!$shopData) {
			show_error('Tienda no encontrada', 404);
			return;
		}
		$shopDetails = $this->Shop_model->getDetailsByShop($shop);

		// 🚨 Obtener las credenciales DLTRANS existentes
		$credentials = $this->ApiConfig_model->getByShop($shop);
		$this->load->view('shopify/layout/header', [
			'is_embedded' => TRUE,
			'api_key' => $this->api_key,
			'host' => $host,
			'shop' => $shopData,
			'shopDetails'    => $shopDetails
		]);
		$this->load->view('shopify/settings', [
			'shop'          => $shopData,
			'shopDetails'   => $shopDetails,
			'credentials'   => $credentials
		]);
		$this->load->view('shopify/layout/footer', [
			'is_embedded' => TRUE,
		]);
	}


	// =====================
	// LEGAL DOCUMENTS
	// =====================
	public function legal()
	{
		$shop = $this->input->get('shop');
		$host = $this->input->get('host');

		$shopData = $shop ? $this->Shop_model->getByShop($shop) : null;
		$shopDetails  = $shop ? $this->Shop_model->getDetailsByShop($shop) : null;

		$this->load->view('shopify/header', [
			'api_key' => $this->api_key,
			'host'    => $host,
			'shop'    => $shopData,
			'shopDetails' => $shopDetails
		]);
		$this->load->view('shopify/legal/legal');
		$this->load->view('shopify/footer');
	}

	public function privacy()
	{
		$this->_renderLegalView('privacy');
	}

	public function terms()
	{
		$this->_renderLegalView('terms');
	}

	public function eula()
	{
		$this->_renderLegalView('eula');
	}

	/**
	 * Renderiza vistas legales con header/footer
	 */
	private function _renderLegalView($viewName)
	{
		$shop = $this->input->get('shop');
		$host = $this->input->get('host');

		$shopData     = $shop ? $this->Shop_model->getByShop($shop) : null;
		$shopDetails  = $shop ? $this->Shop_model->getDetailsByShop($shop) : null;

		$this->load->view('shopify/header', [
			'api_key' => $this->api_key,
			'host'    => $host,
			'shop'    => $shopData,
			'shopDetails' => $shopDetails
		]);
		$this->load->view("shopify/legal/{$viewName}");
		$this->load->view('shopify/footer');
	}

	public function generateReviewPdf()
	{
		$shop = $this->input->get('shop', true);
		$host = $this->input->get('host', true);

		// Cargar librería PDF (dompdf o mpdf)
		$this->load->library('pdf');
		$config = [
			'format' => 'A4',
			'orientation' => 'P'
		];
		$pdf = new Pdf($config);

		// Datos para el PDF
		$data = [
			'summary_text' => "Este documento resume la integración de la app SisCoNet con Shopify, incluyendo instalación, OAuth, JWT, Webhooks, Frontend/UI, GDPR y Soporte.",
			'status_table' => [
				['point' => 'Instalación y OAuth', 'status' => '✅ Completo'],
				['point' => 'Seguridad JWT', 'status' => '✅ Completo'],
				['point' => 'Webhooks', 'status' => '✅ Implementados y probados'],
				['point' => 'Frontend / DataTables', 'status' => '✅ Polaris + Bootstrap + Ajax'],
				['point' => 'GDPR / Privacidad', 'status' => '✅ Políticas implementadas'],
				['point' => 'Soporte / Documentación', 'status' => '✅ Listo para envío'],
			],
			'screenshots' => [
				FCPATH . 'assets/screenshots/dashboard.png',
				FCPATH . 'assets/screenshots/modal.png'
			],
			'gdpr_notes' => "Política de privacidad integrada con versiones en español e inglés. Los webhooks de clientes y shop cumplen GDPR.",
			'support_notes' => "Documentación en HTML generada, incluye instrucciones de instalación y uso, así como capturas de pantalla."
		];

		// Generar HTML desde la vista
		$html = $this->load->view('shopify/review_pdf', $data, true);

		// Generar PDF
		$pdf->loadHtml($html);
		$pdf->Output('Checklist_Shopify.pdf', 'I'); // 'I' = abrir en navegador

		// Descargar PDF
		$this->pdf->stream("SisCoNet_Review.pdf", ["Attachment" => true]);
	}

	// ✅ Actualizar Shopify con el tracking
	private function updateShopifyTracking($orderId, $trackingNumber)
	{
		$shop = $this->Shop_model->get_shop(); // obtiene dominio + token
		$url = "https://{$shop['shop_domain']}/admin/api/2025-01/orders/{$orderId}/fulfillments.json";

		$data = [
			"fulfillment" => [
				"tracking_number" => $trackingNumber,
				"tracking_url" => "https://dltrans.com/rastrear/{$trackingNumber}",
				"tracking_company" => "DLTRANS",
				"line_items" => [] // puedes pasar los ítems si lo quieres más detallado
			]
		];

		$ch = curl_init($url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
			'Content-Type: application/json',
			"X-Shopify-Access-Token: {$shop['access_token']}"
		]);
		$response = curl_exec($ch);
		curl_close($ch);

		log_message('debug', "📦 Tracking actualizado en Shopify: " . $response);
	}



	// ========================================================================
    // FUNCIONES FINALES, ESTAN MODULADAS
    // ========================================================================
	/**
	 * 🔐 Obtiene el Authorization Header de forma robusta.
	 * Busca en múltiples ubicaciones de servidor (CI, $_SERVER, apache_request_headers).
	 * @return string|null El valor del header Authorization (ej: "Bearer eyJ...")
	 */
	private function _getAuthHeader()
	{
		// 1. Lectura por CodeIgniter (si la configuración de Apache lo permite)
		$authHeader = $this->input->get_request_header('Authorization', TRUE);
		if ($authHeader) return $authHeader;

		// 2. Lectura directa de $_SERVER
		if (isset($_SERVER['HTTP_AUTHORIZATION'])) return $_SERVER['HTTP_AUTHORIZATION'];
		if (isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) return $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];

		// 3. Lectura usando función nativa de Apache (la más robusta en ciertos entornos)
		if (function_exists('apache_request_headers')) {
			$apache_headers = apache_request_headers();
			if (isset($apache_headers['Authorization'])) return $apache_headers['Authorization'];
			if (isset($apache_headers['authorization'])) return $apache_headers['authorization'];
		}

		// 4. Fallback: Búsqueda del header que Ngrok/FPM podría haber renombrado
		foreach ($_SERVER as $key => $value) {
			if (stripos($key, 'AUTHORIZATION') !== false || stripos($key, 'AUTH') !== false) {
				// 🚨 DEBUG CRÍTICO: Registra la variable de entorno que contiene el token
				log_message('debug', "AUTORIZACION ENCONTRADA EN VAR: {$key} = {$value}");
				return $value;
			}
		}
		return null;
	}

	/**
	 * 🔐 Procesa el token JWT, verifica la firma y obtiene el dominio de la tienda (JWT OIDC v4).
	 * Este es el core de la autenticación para todos los endpoints AJAX.
	 * @return string El dominio normalizado de la tienda (ej: tienda.myshopify.com)
	 * @throws Throwable Si la autenticación falla, se lanza una excepción.
	 */
	private function _validateShopifyAuth()
	{
		// 1. Obtener Header
		$authHeader = $this->_getAuthHeader();

		if (!$authHeader || stripos($authHeader, 'Bearer ') !== 0) {
			log_message('error', "[AUTH] Header no encontrado o formato incorrecto. {$authHeader}");
			throw new Exception('Falta autorización.');
		}
		// 2. Verificar Token OIDC (HS256 vs RS256) con JWKS (helper)
		$token = trim(substr($authHeader, 7));
		try {
			$claims = verify_shopify_bearer($token, $this->api_key, $this->api_secret, $this->jwks_uri, $this->issuer, 300);
		} catch (Throwable $e) {
			log_message('error', "[AUTH] OIDC/Session Token inválido: " . $e->getMessage());
			throw new Exception('Token inválido.');
		}
		// 3. Normalizar Dominio {shop}.myshopify.com (helper)
		$dest = isset($claims->dest) ? $claims->dest : null;
		$shopDomain = normalize_shop_domain($dest, $claims);
		if (!$shopDomain) {
			log_message('error', "[AUTH] Dominio de tienda no normalizable.");
			throw new Exception('No se puede normalizar la tienda.');
		}
		return $shopDomain;
	}

    // ========================================================================
    // ENDPOINTS AJAX (UTILIZANDO LA MODULARIZACIÓN)
    // ========================================================================
	/**
	 * Endpoint AJAX: Retorna todos los pedidos/guías por tienda.
	 */
	public function getShipments()
	{
		$this->output->set_content_type('application/json');

		try {
			// 1. AUTENTICACIÓN Y AUTORIZACIÓN (Modularizado)
			$shopDomain = $this->_validateShopifyAuth();
			log_message('debug', "[getShipments] Acceso autorizado para tienda: {$shopDomain}");

			// 2. LÓGICA ESPECÍFICA
			$pedidos = $this->Shop_model->getShipmentsByShop($shopDomain);

			// 3. Responder JSON
			return $this->output->set_output(json_encode($pedidos));
		} catch (Throwable $e) {
			// Manejar las excepciones lanzadas por _validateShopifyAuth()
			$error = $e->getMessage();
			$statusCode = ($error === 'No se puede normalizar la tienda.') ? 400 : 401;
			return $this->output->set_status_header($statusCode)
				->set_output(json_encode(['error' => $error]));
		}
	}

	/**
	 * Endpoint AJAX: Obtiene detalles de una guía SisCoNet para mostrar en un modal.
	 */
	public function getShipmentDetails()
	{
		$this->output->set_content_type('application/json');
		try {
			$shopDomain = $this->_validateShopifyAuth();
			$guiaSisconet = $this->input->get('guia_sisconet'); // Obtener el parámetro 'guia' de la URL
			if (empty($guiaSisconet)) {
				throw new Exception('Falta el parámetro de la guía SisCoNet.');
			}
			$details = $this->Shop_model->getShipmentDetailsByGuide($guiaSisconet);
			// Si debes consultar la API de DLTRANS en tiempo real:
			// $details = $this->sisconet_library->getGuideDetailsFromAPI($shopDomain, $guiaSisconet);
			if (!$details) {
				throw new Exception('No se encontraron detalles para esta guía.');
			}
			return $this->output->set_output(json_encode([
				'status' => 'success',
				'shipmentDetails' => $details,
				'message' => 'Detalles cargados.'
			]));
		} catch (Throwable $e) {
			// ... (Manejo de excepciones) ...
			return $this->output->set_status_header(400)
				->set_output(json_encode(['error' => $e->getMessage()]));
		}
	}

	/**
	 * Endpoint AJAX: Consume la API de DLTRANS para obtener el tracking en tiempo real.
	 */
	public function getGuideTracking()
	{
		$this->output->set_content_type('application/json');

		try {
			$shopDomain = $this->_validateShopifyAuth();
			$guiaSisconet = $this->input->get('guia_sisconet');
			if (empty($guiaSisconet)) {
				throw new Exception('Falta el parámetro de la guía SisCoNet.');
			}
			// 💡 Llama a tu librería (Sisconet_library) para consumir la API de DLTRANS
			// que te dará el estado o el URL de seguimiento.
			$tracking_response = $this->sisconet_library->getTracking($shopDomain, $guiaSisconet);

			if (!$tracking_response || empty($tracking_response['url'])) {
				// Manejo si la API de DLTRANS no devuelve URL, sino solo un estado de texto
				return $this->output->set_output(json_encode([
					'status' => 'success',
					'message' => $tracking_response['status_text'] ?? 'Tracking en progreso o no disponible.'
				]));
			}

			return $this->output->set_output(json_encode([
				'status' => 'success',
				'tracking_url' => $tracking_response['url'], // URL que se abrirá en JS
				'message' => 'URL de tracking obtenida.'
			]));
		} catch (Throwable $e) {
			// ... (Manejo de excepciones) ...
			return $this->output->set_status_header(400)
				->set_output(json_encode(['error' => $e->getMessage()]));
		}
	}

	/**
	 * Endpoint AJAX: Retorna las credenciales para consumir el API de SisCoNet.
	 */
	public function getSettings()
	{
		$this->output->set_content_type('application/json');

		try {
			// 1. AUTENTICACIÓN Y AUTORIZACIÓN (Modularizado)
			$shopDomain = $this->_validateShopifyAuth();
			log_message('debug', "[getSettings] Acceso autorizado para tienda: {$shopDomain}");

			// 2. LÓGICA ESPECÍFICA (Lo único que debe hacer esta función)
			$credentials = $this->ApiConfig_model->getByShop($shopDomain);

			// 3. Responder JSON
			return $this->output->set_output(json_encode($credentials));
		} catch (Throwable $e) {
			// Manejar las excepciones lanzadas por _validateShopifyAuth()
			$error = $e->getMessage();
			$statusCode = ($error === 'No se puede normalizar la tienda.') ? 400 : 401;

			return $this->output->set_status_header($statusCode)
				->set_output(json_encode(['error' => $error]));
		}
	}

	/**
	 * Endpoint AJAX: Guarda las credenciales para consumir el API de SisCoNet.
	 */
	public function saveSettings()
	{
		$this->output->set_content_type('application/json');

		try {
			// 1. AUTENTICACIÓN Y AUTORIZACIÓN: Retorna dominio de tienda
			$shopDomain = $this->_validateShopifyAuth();
			log_message('debug', "[saveSettings] Acceso autorizado para tienda: {$shopDomain}");

			// 2. OBTENER DATOS DEL CUERPO JSON
			$json_data = file_get_contents('php://input'); // obtener el cuerpo JSON de la petición AJAX
			$data_post = json_decode($json_data, true);
			// Validar si el JSON fue decodificado correctamente
			if (json_last_error() !== JSON_ERROR_NONE) {
				throw new Exception('Formato JSON de datos inválido.');
			}
			$username = $data_post['username'] ?? null;
			$password = $data_post['password'] ?? null;

			if (empty($username) || empty($password)) {
				throw new Exception('Los campos no pueden estar vacíos.');
			}

			// 3. LÓGICA ESPECÍFICA DE NEGOCIO Y GUARDADO
			$shopData = $this->Shop_model->getByShop($shopDomain);
			if (!$shopData) {
				log_message('error', "[saveSettings] Tienda {$shopDomain} no encontrada en DB");
				throw new Exception('Tienda no registrada. Reinstala la app.');
			}
			$data_to_save = [
				'shop_domain' => $shopDomain,
				'username' => $username,
				'password' => $password,
				'password_hashed' => password_hash($password, PASSWORD_DEFAULT)
			];

			// 5. Llamar al Modelo para guardar/actualizar
			$success = $this->ApiConfig_model->saveOrUpdate($data_to_save);
			// 6. Responder el resultado
			if ($success) {
				return $this->output->set_output(json_encode([
					'status' => 'success',
					'message' => 'Credenciales guardadas exitosamente.'
				]));
			} else {
				throw new Exception('Fallo interno al crear/actualizar credenciales.');
			}
		} catch (Throwable $e) {
			// Manejar las excepciones lanzadas (incluyendo Auth)
			$error = $e->getMessage();
			$statusCode = 401; // Default
			if ($error === 'No se puede normalizar la tienda.' || $error === 'Formato JSON de datos inválido.' || $error === 'Los campos no pueden estar vacíos.') {
				$statusCode = 400; // Bad Request
			}
			return $this->output->set_status_header($statusCode)
				->set_output(json_encode(['error' => $error]));
		}
	}
}
