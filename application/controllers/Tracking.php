<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Tracking extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Shop_model');
        $this->load->database();
    }

    public function index()
    {
        // Traer los pedidos que ya se enviaron a Sisconet
        $data['pedidos'] = $this->db->get('pedidos')->result_array();

        // Cargar vista
        $this->load->view('tracking_dashboard', $data);
    }

    public function detalle($id)
    {
        $pedido = $this->db->get_where('pedidos', ['id' => $id])->row_array();

        $this->load->view('tracking_detalle', ['pedido' => $pedido]);
    }

	public function update_all()
	{
		$this->load->model('Shop_model');
		$pedidos = $this->Shop_model->get_pedidos_con_guia();

		foreach ($pedidos as $p) {
			$estado = $this->consultar_tracking_sisconet($p->guia);

			if ($estado) {
				$this->Shop_model->update_estado($p->id, $estado);
			}
		}

		echo "Tracking actualizado correctamente.";
	}

	private function consultar_tracking_sisconet($guia)
	{
		$url = "http://[URLCLIENTE]/api/Tracking"; // Confirmar endpoint real
		$token = $this->obtener_token();

		$ch = curl_init($url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
			"Authorization: Bearer " . $token,
			"Content-Type: application/json"
		]);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
			"NumeroGuia" => $guia
		]));

		$response = curl_exec($ch);
		curl_close($ch);

		if ($response) {
			$json = json_decode($response, true);
			return $json['Estado'] ?? null;
		}

		return null;
	}

	private function obtener_token()
	{
		// Igual que login de antes
		$url = "http://[URLCLIENTE]/api/login";
		$body = [
			"UserName" => "convenio123",
			"Password" => "prueba123"
		];

		$ch = curl_init($url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
		$response = curl_exec($ch);
		curl_close($ch);

		$json = json_decode($response, true);
		return $json['Token'] ?? null;
	}
}
