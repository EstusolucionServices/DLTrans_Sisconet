<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Shop_model extends CI_Model
{

	private $shops = 'shops';
	private $shops_details = 'shops_details';
	private $shops_logs = 'shops_logs';
	private $shopify_webhooks_register = 'shopify_webhooks_register';
	private $shopify_webhooks_logs = 'shopify_webhooks_logs';
	private $shopify_orders = 'shopify_orders';
	private $sisconet_shipments = 'sisconet_shipments';

	public function __construct()
	{
		parent::__construct();
	}

	/**
	 * Inserta o actualiza la tienda que instaló la app
	 */
	public function saveShop($shop, $accessToken, $scopes)
	{
		$action = "";
		$data = [
			'shop_domain'  => $shop,
			'access_token' => $accessToken,
			'scope'        => $scopes
		];
		$exists = $this->db->get_where($this->shops, ['shop_domain' => $shop])->row();
		if ($exists) {
			$this->db->where('shop_domain', $shop);
			$this->db->update($this->shops, $data);
			$action = 'update';
		} else {
			$this->db->insert($this->shops, $data);
			$action = 'install';
		}
		$this->logShopEvent($action, $data);
	}

	/**
	 * Eliminar la tienda por desinstalación
	 */
	public function uninstalled($shop)
	{
		$exists = $this->db->get_where($this->shops, ['shop_domain' => $shop])->row_array();
		if ($exists) {
			$this->db->where('shop_domain', $shop);
			$this->db->delete($this->shops);
			$this->db->where('shop_domain', $shop)->delete($this->shops_details);
		}
		$this->logShopEvent('uninstall', $exists);
	}

	/**
	 * Inserta o actualiza detalles de la tienda
	 */
	public function saveShopDetails($shopInfo)
	{
		$shopData = [
			'shop_domain'      => $shopInfo['shop']['domain'],
			'name'             => $shopInfo['shop']['name'],
			'email'            => $shopInfo['shop']['email'],
			'domain'           => $shopInfo['shop']['domain'],
			'myshopify_domain' => $shopInfo['shop']['myshopify_domain'],
			'shop_owner'       => $shopInfo['shop']['shop_owner'],
			'address'          => $shopInfo['shop']['address1'],
			'city'             => $shopInfo['shop']['city'],
			'province'         => $shopInfo['shop']['province'],
			'province_code'    => $shopInfo['shop']['province_code'],
			'zip'              => $shopInfo['shop']['zip'],
			'country'          => $shopInfo['shop']['country'],
			'phone'            => $shopInfo['shop']['phone'],
			'payloadShopInfo'  => json_encode($shopInfo),
			'updated_at'       => date('Y-m-d H:i:s'),
		];
		$where = [
			'shop_domain' => $shopInfo['shop']['domain']
		];
		$exists = $this->db->get_where($this->shops_details, $where)->row();
		if ($exists) {
			$this->db->where($where);
			$this->db->update($this->shops_details, $shopData);
		} else {
			$this->db->insert($this->shops_details, $shopData);
		}
	}

	/**
	 * Auditoria para monitorear tiendas
	 */
	private function logShopEvent($action, $data)
	{
		unset($data['id']);
		unset($data['created_at']);
		unset($data['updated_at']);
		$data += ['action' => $action];
		$this->db->insert($this->shops_logs, $data);
	}


	/**
	 * Guarda un evento de webhook en la DB
	 * @param array $data ['shop' => string, 'topic' => string, 'payload' => json/text]
	 */
	public function saveWebhookLog($data)
	{
		return $this->db->insert($this->shopify_webhooks_logs, $data);
	}

	/**
	 * Guarda registro de webhook
	 * @param array $data ['shop', 'topic', 'payload' => json/text]
	 */
	public function saveWebhookRegister($data)
	{
		$where = [
			'shop' => $data['shop'],
			'topic' => $data['topic']
		];
		$exists = $this->db->get_where($this->shopify_webhooks_register, $where)->row();
		if ($exists) {
			$this->db->where($where);
			$this->db->update($this->shopify_webhooks_register, $data);
		} else {
			$this->db->insert($this->shopify_webhooks_register, $data);
		}
	}
	/**
	 * Guardar order de Shopify
	 */
	public function saveOrder($shop_domain, $payload)
	{
		$data = [
			'shop_domain' => $shop_domain ?? 'UNKNOW',
			'order_shopify' => $payload['admin_graphql_api_id'] ?? '',
			'order_id' => $payload['id'],
			'order_number' => $payload['order_number'] ?? '',
			'customer_name' => $payload['customer']['first_name'] . ' ' . $payload['customer']['last_name'],
			'email' => $payload['email'],
			'total_price' => $payload['total_price'],
			'financial_status' => $payload['financial_status'] ?? '',
			'fulfillment_status' => $payload['fulfillment_status'] ?? '',
			'raw_data' => json_encode($payload)
		];
		$this->db->insert($this->shopify_orders, $data);
		return $this->db->insert_id();
	}

	/**
	 * Obtener datos de la tienda por dominio
	 */
	public function getByShop($shop)
	{
		return $this->db->get_where($this->shops, ['shop_domain' => $shop])->row();
	}

	/**
	 * Obtener detalles de la tienda por dominio
	 */
	public function getDetailsByShop($shop_domain)
	{
		return $this->db->get_where($this->shops_details, ['shop_domain' => $shop_domain])->row();
	}

	/**
	 * Guardar pedido generado en SisCoNet
	 */
	public function saveShipment($shop_domain, $orderId, $response)
	{
		$data = [
			'shop_domain' => $shop_domain,
			'order_id' => $orderId,
			'guide_number' => $response['guide_number'] ?? '',
			'response' => json_encode($response)
		];
		$this->db->insert($this->sisconet_shipments, $data);
	}

	/**
	 * Obtener todos los pedidos generados en SisCoNet
	 */
	public function getShipments()
	{
		return $this->db->get($this->sisconet_shipments)->result();
	}

	/**
	 * Retorna el detalle de la guia generada en SisCoNet
	 */
	public function getShipmentDetailsByGuide($guiaSisconet)
	{
		return $this->db->get_where($this->sisconet_shipments, ['guide_number' => $guiaSisconet])->row();
	}

	/**
	 * Obtener todos los pedidos generados en SisCoNet por tienda
	 */
	public function getShipmentsByShop($shop)
	{
		$query = $this->db->get_where($this->sisconet_shipments, ['shop_domain' => $shop]);
		$result = $query->result_array();

		// Mapear nombres internos -> nombres amigables
		return array_map(function ($row) {
			return [
				'id'           => $row['id'],
				'numero_orden' => $row['order_id'],
				'guia_sisconet' => $row['guide_number'],
				'estado'       => $row['status'],
				'fecha'        => $row['created_at']
			];
		}, $result);
	}

	/**
	 * Buscar datos de cliente
	 */
	public function searchCustomer($shop_domain, $id)
	{
		return true;
	}

	/**
	 * Borrar datos de cliente
	 */
	public function deleteCustomer($shop_domain, $id)
	{
		return true;
	}

	/**
	 * Borrar datos de la tienda
	 */
	public function deleteShop($shop_domain)
	{
		return true;
	}


	/**
	 * Obtiene webhooks recientes (los últimos 50)
	 * NO SE ESTÁ USANDO, DE PRONTO USARLO PARA PANEL DE ADMINISTRACION
	 */
	public function get_recent_webhooks($limit = 50)
	{
		return $this->db
			->order_by('updated_at', 'DESC')
			->limit($limit)
			->get($this->shopify_webhooks_logs)
			->result_array();
	}
	/**
	 * NO SE ESTÁ USANDO, DE PRONTO SE BORRA
	 */
	public function get_shop()
	{
		return $this->db->get('shops')->row_array();
	}


	public function get_sisconet_logs($shop)
	{
		// $query = $this->db->get_where('sisconet_logs', ['shop_domain' => $shop]);
		// $result = $query->result_array();
		// Mapear nombres internos -> nombres amigables
		// return array_map(function ($row) {
		// 	return [
		// 		'id'           => $row['id'],
		// 		'numero_orden' => $row['order_id'],
		// 		'guia_sisconet' => $row['guide_number'],
		// 		'estado'       => $row['status'],
		// 		'fecha'        => $row['created_at']
		// 	];
		// }, $result);
		return $this->db->get_where('sisconet_logs', ['shop_domain' => $shop])->result_array();
	}
}
