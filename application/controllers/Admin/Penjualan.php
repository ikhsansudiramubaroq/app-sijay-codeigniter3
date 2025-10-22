<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Penjualan extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Model_Admin');
    }
    // controller view barang
    function index()
    {
        $data['penjualan'] = $this->Model_Admin->getdatapenjualan()->result();
        $this->template->load('template/template_admin', 'admin/penjualan', $data);
    }

    // fungsi input penjualan 
    function inputpenjualan()
    {
        $bulan = date('m');
        $tahun = date('Y');
        $thn = substr($tahun, 2, 2);
        $perusahaan = "SJ";
        $getLastTransaksi = $this->Model_Admin->getLastTransaksi($bulan, $tahun)->row_array();
        $nomor_terakhir = $getLastTransaksi['kode_transaksi'];
        $kode_transaksi = buatkode($nomor_terakhir, $perusahaan . $bulan . $thn, 4);
        $data['kode_transaksi'] = $kode_transaksi;
        $data['customer'] = $this->Model_Admin->getcustomer()->result();
        $data['harga'] = $this->Model_Admin->getharga()->result();
        $this->template->load('template/template_admin', 'admin/input_penjualan', $data);
    }

    // fungsi get jatuh tempo
    function getjatuh_tempo()
    {
        $tanggal_transaksi = $this->input->post('tanggal_transaksi');
        $jatuh_tempo = date('Y-m-d', strtotime("+1 month", strtotime(date($tanggal_transaksi))));
        echo $jatuh_tempo;
    }

    // fungsi cek barang
    function cekbarang()
    {
        $jumlahdatabarang = $this->Model_Admin->cekbarang()->num_rows();
        echo $jumlahdatabarang;
    }

    // simpan barang temp
    function simpanbarangtemp()
    {
        $kode_barang = $this->input->post('kode_barang');
        $harga = $this->input->post('harga');
        $qty = $this->input->post('qty');
        $id_user = $this->input->post('id_user');

        $cekbarangtemp = $this->Model_Admin->cekbarangtemp($kode_barang, $id_user)->num_rows();
        if ($cekbarangtemp > 0) {
            echo "1";
        } else {
            $data = array(
                'kode_barang' => $kode_barang,
                'harga' => $harga,
                'qty' => $qty,
                'id_user' => $id_user
            );

            $data = $this->Model_Admin->insertbarangtemp($data);
        }
    }

    // fungsi memanggil data barang temp
    function getdatabarangtemp()
    {
        $id_user = $this->input->post('id_user');
        $data['barangtemp'] = $this->Model_Admin->getdatabarangtemp($id_user)->result();
        $this->load->view('admin/penjualan_detail_temp', $data);
    }

    // fungsi menghapus barang pada temp
    function hapusbarangtemp()
    {
        $kode_barang = $this->input->post('kode_barang');
        $id_user = $this->input->post('id_user');
        $hapus = $this->Model_Admin->deletebarangtemp($kode_barang, $id_user);
        echo $hapus;
    }
    // fungsi simpan penjualan
    function simpanpenjualan()
    {
        $kode_transaksi = $this->input->post('kode_transaksi');
        $tanggal_transaksi = $this->input->post('tanggal_transaksi');
        $jatuh_tempo = $this->input->post('jatuh_tempo');
        $kode_customer = $this->input->post('kode_customer');
        $jenis_transaksi = $this->input->post('jenis_transaksi');
        $id_user = $this->input->post('id_user');

        // Validasi: cek apakah ada barang yang ditambahkan ke transaksi
        $detailpenjualan = $this->Model_Admin->getdatabarangtemp($id_user)->result();
        if (empty($detailpenjualan)) {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger" role="alert">
                Tidak ada barang yang ditambahkan ke transaksi! Harap tambahkan barang terlebih dahulu.
            </div>');
            redirect('admin/penjualan/inputpenjualan');
            return;
        }

        $data = array(
            'kode_transaksi' => $kode_transaksi,
            'tanggal_transaksi' => $tanggal_transaksi,
            'jatuh_tempo' => $jatuh_tempo,
            'kode_customer' => $kode_customer,
            'jenis_transaksi' => $jenis_transaksi,
            'id_user' => $id_user
        );
        $simpan = $this->Model_Admin->insertpenjualan($data);
    }


    // fungsi cetak penjualan 
    function cetakpenjualan()
    {
        $kode_transaksi = $this->uri->segment(4);
        $data['penjualan'] = $this->Model_Admin->getpenjualan($kode_transaksi)->row_array();
        $data['detail'] = $this->Model_Admin->getdetailpenjualan($kode_transaksi)->result();
        $this->load->view('admin/cetak_penjualan', $data);
    }

    // fungsi detail penjualan
    function detailpenjualan()
    {
        $kode_transaksi = $this->uri->segment(4);
        $data['penjualan'] = $this->Model_Admin->getpenjualan($kode_transaksi)->row_array();
        $data['detail'] = $this->Model_Admin->getdetailpenjualan($kode_transaksi)->result();
        $this->template->load('template/template_admin', 'admin/detail_penjualan', $data);
    }

    // fungsi laporan penjualan
    function laporanpenjualan()
    {
        $this->template->load('template/template_admin', 'admin/frm_laporanpenjualan');
    }

    // fungsi cetak laporan penjualan
    function cetaklaporanpenjualan()
    {
        $dari = $this->input->post('dari');
        $sampai = $this->input->post('sampai');
        $data['dari'] = $dari;
        $data['sampai'] = $sampai;
        $data['laporanpenjualan'] = $this->Model_Admin->getlaporanpenjualan($dari, $sampai)->result();
        $this->load->view('admin/cetaklaporan', $data);
    }
    
    // fungsi update status pembayaran
    function updatestatuspembayaran()
    {
        $kode_transaksi = $this->input->post('kode_transaksi');
        $jenis_transaksi = $this->input->post('jenis_transaksi');
        
        // Validasi bahwa hanya transaksi kredit yang bisa diupdate statusnya
        if ($jenis_transaksi == 'kredit') {
            // Ambil total penjualan
            $totalpenjualan = $this->Model_Admin->gettotalpenjualan($kode_transaksi);
            
            if ($totalpenjualan > 0) {
                // Check if payment already exists for this transaction
                $existing_payment = $this->db->select('SUM(bayar) as total_bayar')
                    ->from('historibayar')
                    ->where('kode_transaksi', $kode_transaksi)
                    ->get()->row();
                
                $existing_total = $existing_payment->total_bayar ? $existing_payment->total_bayar : 0;
                $amount_to_pay = $totalpenjualan - $existing_total;
                
                // Only add payment if the transaction is not already fully paid
                if ($amount_to_pay > 0) {
                    // Insert ke historibayar dengan nilai yang kurang dibayar
                    $data_pembayaran = array(
                        'nobukti' => $this->generate_nobukti($kode_transaksi),
                        'kode_transaksi' => $kode_transaksi,
                        'tglbayar' => date('Y-m-d'),
                        'bayar' => $amount_to_pay,
                        'id_user' => $this->session->userdata('id_user')
                    );
                    
                    $result = $this->Model_Admin->insert_pembayaran($data_pembayaran);
                    
                    if ($result) {
                        echo "success";
                    } else {
                        echo "failed";
                    }
                } else {
                    // Transaction is already fully paid
                    echo "success";
                }
            } else {
                echo "failed";
            }
        } else {
            echo "invalid";
        }
    }
    
    // fungsi generate nomor bukti pembayaran
    function generate_nobukti($kode_transaksi)
    {
        $kodebukti = substr($kode_transaksi, 9, 2);
        $getlastnobukti = $this->db->query("SELECT nobukti FROM historibayar WHERE kode_transaksi= '$kodebukti' ")->row_array();
        $nomorterakhir = $getlastnobukti['nobukti'];
        $nobukti = buatkode($nomorterakhir, $kodebukti, 6);
        return $nobukti;
    }
}