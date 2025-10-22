<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Customer extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Model_Admin');
    }
    // controller view customer
    function index()
    {
        $data['customer'] = $this->Model_Admin->getcustomer()->result();
        $this->template->load('template/template_admin', 'admin/customer', $data);
    }
    // controller load form input customer
    function inputcustomer()
    {
        $this->load->view('admin/input_customer');
    }

    // fungsi simpan customer ke tabel customer
    function simpancustomer()
    {
        $kode_customer = $this->input->post('kode_customer');
        $nama_customer = $this->input->post('nama_customer');
        $alamat_customer = $this->input->post('alamat_customer');
        $telp_customer = $this->input->post('telp_customer');

        $data = array(
            'kode_customer' => $kode_customer,
            'nama_customer' => $nama_customer,
            'alamat_customer' => $alamat_customer,
            'telp_customer' => $telp_customer
        );

        $simpan = $this->Model_Admin->simpancustomer($data);
        if ($simpan == 1) {
            $this->session->set_flashdata('msg', '<div class="alert alert-success alert-dismissible" role="alert">
            Data Customer Berhasil Disimpan !
            <a href="#" class="btn-close" data-dismiss="alert" aria-label="close"></a>
          </div>');
            redirect('admin/customer');
        } else {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger alert-dismissible" role="alert">
            Data Customer Gagal Disimpan !
            <a href="#" class="btn-close" data-dismiss="alert" aria-label="close"></a>
          </div>');
            redirect('admin/customer');
        }
    }

    // fungsi edit customer
    function editcustomer()
    {
        $kode_customer = $this->uri->segment(4);
        $data['customer'] = $this->Model_Admin->getidcustomer($kode_customer)->row_array();
        $this->load->view('admin/edit_customer', $data);
    }

    // fungsi update data customer ke database
    function updatecustomer()
    {
        $kode_customer = $this->input->post('kode_customer');
        $nama_customer = $this->input->post('nama_customer');
        $alamat_customer = $this->input->post('alamat_customer');
        $telp_customer = $this->input->post('telp_customer');

        $data = array(
            'nama_customer' => $nama_customer,
            'alamat_customer' => $alamat_customer,
            'telp_customer' => $telp_customer
        );

        $simpan = $this->Model_Admin->updatecustomer($data, $kode_customer);
        if ($simpan == 1) {
            $this->session->set_flashdata('msg', '<div class="alert alert-success alert-dismissible" role="alert">
            Data customer Berhasil Diupdate !
            <a href="#" class="btn-close" data-dismiss="alert" aria-label="close"></a>
          </div>');
            redirect('admin/customer');
        } else {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger alert-dismissible" role="alert">
            Data customer Gagal Diupdate !
            <a href="#" class="btn-close" data-dismiss="alert" aria-label="close"></a>
          </div>');
            redirect('admin/customer');
        }
    }

    // fungsi hapus customer
    function hapuscustomer()
    {
        $kode_customer = $this->uri->segment(4);
        $hapus = $this->Model_Admin->deletecustomer($kode_customer);

        if ($hapus == 1) {
            $this->session->set_flashdata('msg', '<div class="alert alert-success alert-dismissible" role="alert">
            Data customer Berhasil Dihapus !
            <a href="#" class="btn-close" data-dismiss="alert" aria-label="close"></a>
          </div>');
            redirect('admin/customer');
        } else {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger alert-dismissible" role="alert">
            Data customer Gagal Dihapus !
            <a href="#" class="btn-close" data-dismiss="alert" aria-label="close"></a>
          </div>');
            redirect('admin/customer');
        }
    }
}