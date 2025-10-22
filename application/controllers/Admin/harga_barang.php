<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Harga_barang extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Model_Admin');
    }
    // controller view barang
    function index()
    {
        $data['harga'] = $this->Model_Admin->getharga()->result();
        $this->template->load('template/template_admin', 'admin/harga_barang', $data);
    }
    function inputharga()
    {
        $data['barang'] = $this->Model_Admin->getbarang()->result();
        $this->load->view('admin/input_harga', $data);
    }
    // controller simpan harga
    function simpanharga()
    {
        $kode_harga = $this->input->post('kode_harga');
        $kode_barang = $this->input->post('kode_barang');
        $harga = $this->input->post('harga');

        $data = array(
            'kode_harga' => $kode_harga,
            'kode_barang' => $kode_barang,
            'harga' => $harga
        );

        $simpan = $this->Model_Admin->simpanharga($data);
        if ($simpan == 1) {
            $this->session->set_flashdata('msg', '<div class="alert alert-success alert-dismissible" role="alert">
            Data harga Berhasil Disimpan !
            <a href="#" class="btn-close" data-dismiss="alert" aria-label="close"></a>
          </div>');
            redirect('admin/harga_barang');
        } else {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger alert-dismissible" role="alert">
            Data harga Gagal Disimpan !
            <a href="#" class="btn-close" data-dismiss="alert" aria-label="close"></a>
          </div>');
            redirect('admin/harga_barang');
        }
    }
    // controller edit harga
    function editharga()
    {
        $kode_harga = $this->uri->segment(4);
        $data['harga'] = $this->Model_Admin->getidharga($kode_harga)->row_array();
        $data['barang'] = $this->Model_Admin->getbarang()->result();
        $this->load->view('admin/edit_harga', $data);
    }
    // controller update harga
    function updateharga()
    {
        $kode_harga = $this->input->post('kode_harga');
        $harga = $this->input->post('harga');

        $data = array(
            'harga' => $harga,
        );

        $simpan = $this->Model_Admin->updateharga($data, $kode_harga);
        if ($simpan == 1) {
            $this->session->set_flashdata('msg', '<div class="alert alert-success alert-dismissible" role="alert">
            Data harga Berhasil Diupdate !
            <a href="#" class="btn-close" data-dismiss="alert" aria-label="close"></a>
          </div>');
            redirect('admin/harga_barang');
        } else {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger alert-dismissible" role="alert">
            Data harga Gagal Diupdate !
            <a href="#" class="btn-close" data-dismiss="alert" aria-label="close"></a>
          </div>');
            redirect('admin/harga_barang');
        }
    }
    // controoller hapus harga
    function hapusharga()
    {
        $kode_harga = $this->uri->segment(4);
        $hapus = $this->Model_Admin->deleteharga($kode_harga);

        if ($hapus == 1) {
            $this->session->set_flashdata('msg', '<div class="alert alert-success alert-dismissible" role="alert">
            Data harga Berhasil Dihapus !
            <a href="#" class="btn-close" data-dismiss="alert" aria-label="close"></a>
          </div>');
            redirect('admin/harga_barang');
        } else {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger alert-dismissible" role="alert">
            Data harga Gagal Dihapus !
            <a href="#" class="btn-close" data-dismiss="alert" aria-label="close"></a>
          </div>');
            redirect('admin/harga_barang');
        }
    }
}