<?php defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['url']);
    }

    public function index()
    {
        $shops = $this->Shops_model->listAll();
        $data  = ['context' => 'admin', 'shops' => $shops, 'page' => 'shops'];
        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/shops_index', $data);
        $this->load->view('admin/layout/footer');
    }

    public function shop($shopId)
    {
        $shop = $this->Shops_model->find($shopId);
        if (!$shop) show_404();
        $data = ['context' => 'admin', 'shop' => $shop, 'page' => 'dashboard'];
        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/shop_dashboard', $data);
        $this->load->view('admin/layout/footer');
    }

    public function config($shopId)
    {
        $shop = $this->Shops_model->find($shopId);
        if (!$shop) show_404();
        $data = ['context' => 'admin', 'shop' => $shop, 'page' => 'config'];
        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/shop_config', $data);
        $this->load->view('admin/layout/footer');
    }

    public function logs($shopId)
    {
        $shop = $this->Shops_model->find($shopId);
        if (!$shop) show_404();
        $data = ['context' => 'admin', 'shop' => $shop, 'page' => 'logs'];
        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/shop_logs', $data);
        $this->load->view('admin/layout/footer');
    }
}
