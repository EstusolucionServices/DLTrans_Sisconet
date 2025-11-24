<?php
defined('BASEPATH') or exit('No direct script access allowed');

class ApiConfig_model extends CI_Model
{

    private $table = 'sisconet_api_config';

    public function getByShop($shop_domain)
    {
        return $this->db->get_where($this->table, ['shop_domain' => $shop_domain])->row();
    }

    public function saveOrUpdate($data)
    {
        $existing = $this->getByShop($data['shop_domain']);
        if ($existing) {
            $this->db->where('shop_domain', $data['shop_domain']);
            return $this->db->update($this->table, $data);
        } else {
            return $this->db->insert($this->table, $data);
        }
    }

    public function getAll()
    {
        return $this->db->get($this->table)->result();
    }

    public function getById($id)
    {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    public function save($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    public function delete($id)
    {
        return $this->db->delete($this->table, ['id' => $id]);
    }
}
