<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Model_Admin');
    }
    public function index()
    {
        $data['jumlahcustomer'] = $this->Model_Admin->getcustomer()->num_rows();
        $data['jumlahpenjualan'] = $this->Model_Admin->getdatapenjualan()->num_rows();
        $data['jumlahsupplier'] = $this->Model_Admin->getsupplier()->num_rows();
        $data['jumlahbarang'] = $this->Model_Admin->getbarang()->num_rows();
        $this->template->load('template/template_admin', 'admin/dashboard', $data);
    }
}