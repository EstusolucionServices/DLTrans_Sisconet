<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sisconet_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function getToken($shop)
    {
        return $this->db->where('shop_domain', $shop)
            ->order_by('id', 'DESC')
            ->limit(1)
            ->get('sisconet_tokens')
            ->row();
        /*$this->db->select("Token, Salt, ExpirationTime");
        $this->db->from("sisconet_tokens");
        $this->db->where(['shop' => $shop]);
        $this->db->order_by("id", "DESC");
        $result = $this->db->get();
        return $result->row();*/
    }

    public function insertToken($data)
    {
        return $this->db->insert("sisconet_tokens", $data);
    }

    public function saveLog($data)
    {
        return $this->db->insert("sisconet_logs", [
            "shop_domain"   => $data["shop_domain"] ?? "",
            "method"        => $data["method"] ?? "",
            "endpoint"      => $data["endpoint"] ?? "",
            "payload"       => json_encode($data["payload"], JSON_UNESCAPED_UNICODE),
            "headers"       => json_encode($data["headers"], JSON_UNESCAPED_UNICODE),
            "response"      => json_encode($data["response"], JSON_UNESCAPED_UNICODE),
            "created_at"    => date("Y-m-d H:i:s")
        ]);
    }
}
