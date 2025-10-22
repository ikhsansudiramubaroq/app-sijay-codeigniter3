<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Barang extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Model_Admin');
    }
    // controller view barang
    function index()
    {
        $data['barang'] = $this->Model_Admin->getbarang()->result();
        $this->template->load('template/template_admin', 'admin/barang', $data);
    }

    // controller load form input barang
    function inputbarang()
    {
        $data['supplier'] = $this->Model_Admin->getsupplier()->result();
        $this->load->view('admin/input_barang', $data);
    }

    // fungsi simpan barang ke tabel barang
    function simpanbarang()
    {
        $kode_barang = $this->input->post('kode_barang');
        $nama_barang = $this->input->post('nama_barang');
        $kode_supplier = $this->input->post('kode_supplier');

        $data = array(
            'kode_barang' => $kode_barang,
            'nama_barang' => $nama_barang,
            'kode_supplier' => $kode_supplier
        );

        $simpan = $this->Model_Admin->simpanbarang($data);
        if ($simpan == 1) {
            $this->session->set_flashdata('msg', '<div class="alert alert-success alert-dismissible" role="alert">
            Data barang Berhasil Disimpan !
            <a href="#" class="btn-close" data-dismiss="alert" aria-label="close"></a>
          </div>');
            redirect('admin/barang');
        } else {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger alert-dismissible" role="alert">
            Data barang Gagal Disimpan !
            <a href="#" class="btn-close" data-dismiss="alert" aria-label="close"></a>
          </div>');
            redirect('admin/barang');
        }
    }

    // fungsi edit barang
    function editbarang()
    {
        $kode_barang = $this->uri->segment(4);
        $data['supplier'] = $this->Model_Admin->getsupplier()->result();
        $data['barang'] = $this->Model_Admin->getidbarang($kode_barang)->row_array();
        $this->load->view('admin/edit_barang', $data);
    }
    // fungsi update barang
    function updatebarang()
    {
        $kode_barang = $this->input->post('kode_barang');
        $nama_barang = $this->input->post('nama_barang');
        $kode_supplier = $this->input->post('kode_supplier');

        $data = array(
            'nama_barang' => $nama_barang,
            'kode_supplier' => $kode_supplier
        );

        $simpan = $this->Model_Admin->updatebarang($data, $kode_barang);
        if ($simpan == 1) {
            $this->session->set_flashdata('msg', '<div class="alert alert-success alert-dismissible" role="alert">
            Data barang Berhasil Diupdate !
            <a href="#" class="btn-close" data-dismiss="alert" aria-label="close"></a>
          </div>');
            redirect('admin/barang');
        } else {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger alert-dismissible" role="alert">
            Data barang Gagal Diupdate !
            <a href="#" class="btn-close" data-dismiss="alert" aria-label="close"></a>
          </div>');
            redirect('admin/barang');
        }
    }

    // fungsi hapus barang
    function hapusbarang()
    {
        $kode_barang = $this->uri->segment(4);
        $hapus = $this->Model_Admin->deletebarang($kode_barang);

        if ($hapus == 1) {
            $this->session->set_flashdata('msg', '<div class="alert alert-success alert-dismissible" role="alert">
            Data barang Berhasil Dihapus !
            <a href="#" class="btn-close" data-dismiss="alert" aria-label="close"></a>
          </div>');
            redirect('admin/barang');
        } else {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger alert-dismissible" role="alert">
            Data barang Gagal Dihapus !
            <a href="#" class="btn-close" data-dismiss="alert" aria-label="close"></a>
          </div>');
            redirect('admin/barang');
        }
    }
}