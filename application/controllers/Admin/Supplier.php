<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Supplier extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Model_Admin');
    }
    // controller view supplier
    function index()
    {
        $data['supplier'] = $this->Model_Admin->getsupplier()->result();
        $this->template->load('template/template_admin', 'admin/supplier', $data);
    }
    // controller load form input supplier
    function inputsupplier()
    {
        $this->load->view('admin/input_supplier');
    }

    // fungsi simpan supplier ke tabel supplier
    function simpansupplier()
    {
        $kode_supplier = $this->input->post('kode_supplier');
        $nama_supplier = $this->input->post('nama_supplier');
        $alamat_supplier = $this->input->post('alamat_supplier');
        $telp_supplier = $this->input->post('telp_supplier');

        $data = array(
            'kode_supplier' => $kode_supplier,
            'nama_supplier' => $nama_supplier,
            'alamat_supplier' => $alamat_supplier,
            'telp_supplier' => $telp_supplier
        );

        $simpan = $this->Model_Admin->simpansupplier($data);
        if ($simpan == 1) {
            $this->session->set_flashdata('msg', '<div class="alert alert-success alert-dismissible" role="alert">
            Data supplier Berhasil Disimpan !
            <a href="#" class="btn-close" data-dismiss="alert" aria-label="close"></a>
          </div>');
            redirect('admin/supplier');
        } else {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger alert-dismissible" role="alert">
            Data supplier Gagal Disimpan !
            <a href="#" class="btn-close" data-dismiss="alert" aria-label="close"></a>
          </div>');
            redirect('admin/supplier');
        }
    }

    // fungsi edit supplier
    function editsupplier()
    {
        $kode_supplier = $this->uri->segment(4);
        $data['supplier'] = $this->Model_Admin->getidsupplier($kode_supplier)->row_array();
        $this->load->view('admin/edit_supplier', $data);
    }

    // fungsi update data supplier ke database
    function updatesupplier()
    {
        $kode_supplier = $this->input->post('kode_supplier');
        $nama_supplier = $this->input->post('nama_supplier');
        $alamat_supplier = $this->input->post('alamat_supplier');
        $telp_supplier = $this->input->post('telp_supplier');

        $data = array(
            'nama_supplier' => $nama_supplier,
            'alamat_supplier' => $alamat_supplier,
            'telp_supplier' => $telp_supplier
        );

        $simpan = $this->Model_Admin->updatesupplier($data, $kode_supplier);
        if ($simpan == 1) {
            $this->session->set_flashdata('msg', '<div class="alert alert-success alert-dismissible" role="alert">
            Data supplier Berhasil Diupdate !
            <a href="#" class="btn-close" data-dismiss="alert" aria-label="close"></a>
          </div>');
            redirect('admin/supplier');
        } else {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger alert-dismissible" role="alert">
            Data supplier Gagal Diupdate !
            <a href="#" class="btn-close" data-dismiss="alert" aria-label="close"></a>
          </div>');
            redirect('admin/supplier');
        }
    }

    // fungsi hapus supplier
    function hapussupplier()
    {
        $kode_supplier = $this->uri->segment(4);
        $hapus = $this->Model_Admin->deletesupplier($kode_supplier);

        if ($hapus == 1) {
            $this->session->set_flashdata('msg', '<div class="alert alert-success alert-dismissible" role="alert">
            Data supplier Berhasil Dihapus !
            <a href="#" class="btn-close" data-dismiss="alert" aria-label="close"></a>
          </div>');
            redirect('admin/supplier');
        } else {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger alert-dismissible" role="alert">
            Data supplier Gagal Dihapus !
            <a href="#" class="btn-close" data-dismiss="alert" aria-label="close"></a>
          </div>');
            redirect('admin/supplier');
        }
    }
}