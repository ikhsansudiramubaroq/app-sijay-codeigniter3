<?php
defined('BASEPATH') or exit('No direct script access allowed');

class PurchaseOrder extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Model_Admin');
    }
    
    // controller view purchase order
    function index()
    {
        $data['purchase_orders'] = $this->Model_Admin->getdatapurchaseorder()->result();
        $this->template->load('template/template_admin', 'admin/purchase_order', $data);
    }

    // fungsi input purchase order 
    function inputpurchaseorder()
    {
        $bulan = date('m');
        $tahun = date('Y');
        $thn = substr($tahun, 2, 2);
        $perusahaan = "SJ";
        $getLastPO = $this->Model_Admin->getLastPO($bulan, $tahun)->row_array();
        // Fixed: Use the correct index 'kode_po' instead of 'kode_purchase_order'
        $nomor_terakhir = isset($getLastPO['kode_po']) ? $getLastPO['kode_po'] : '';
        $kode_po = buatkode($nomor_terakhir, $perusahaan . 'PO' . $bulan . $thn, 4);
        $data['kode_po'] = $kode_po;
        $data['supplier'] = $this->Model_Admin->getsupplier()->result();
        $data['barang'] = $this->Model_Admin->getharga()->result();
        $this->template->load('template/template_admin', 'admin/input_purchase_order', $data);
    }

    // fungsi get jatuh tempo
    function getjatuhtempo()
    {
        $tanggal_transaksi = $this->input->post('tanggal_transaksi');
        $jatuh_tempo = date('Y-m-d', strtotime("+1 month", strtotime(date($tanggal_transaksi))));
        echo $jatuh_tempo;
    }

    // fungsi cek barang pada temp
    function cekbarang()
    {
        $jumlahdatabarang = $this->Model_Admin->cekbarangpurchasetemp()->num_rows();
        echo $jumlahdatabarang;
    }

    // simpan barang temp untuk purchase order
    function simpanbarangtemp()
    {
        $kode_barang = $this->input->post('kode_barang');
        $harga = $this->input->post('harga');
        $qty = $this->input->post('qty');
        $id_user = $this->input->post('id_user');

        $cekbarangtemp = $this->Model_Admin->cekbarangpurchasetemp($kode_barang, $id_user)->num_rows();
        if ($cekbarangtemp > 0) {
            echo "1";
        } else {
            $data = array(
                'kode_barang' => $kode_barang,
                'harga' => $harga,
                'qty' => $qty,
                'id_user' => $id_user
            );

            $this->Model_Admin->insertpurchasebarangtemp($data);
        }
    }

    // fungsi memanggil data barang temp untuk purchase order
    function getdatabarangtemp()
    {
        $id_user = $this->input->post('id_user');
        $data['barangtemp'] = $this->Model_Admin->getpurchasebarangtemp($id_user)->result();
        $this->load->view('admin/purchase_order_detail_temp', $data);
    }

    // fungsi menghapus barang pada temp
    function hapusbarangtemp()
    {
        $kode_barang = $this->input->post('kode_barang');
        $id_user = $this->input->post('id_user');
        $hapus = $this->Model_Admin->deletepurchasebarangtemp($kode_barang, $id_user);
        echo $hapus;
    }
    
    // fungsi simpan purchase order
    function simpanpurchaseorder()
    {
        $kode_po = $this->input->post('kode_po');
        $tanggal_transaksi = $this->input->post('tanggal_transaksi');
        $jatuh_tempo = $this->input->post('jatuh_tempo');
        $kode_supplier = $this->input->post('kode_supplier');
        $jenis_transaksi = $this->input->post('jenis_transaksi');
        $id_user = $this->input->post('id_user');

        // Validasi: cek apakah ada barang yang ditambahkan ke transaksi
        $detailpo = $this->Model_Admin->getpurchasebarangtemp($id_user)->result();
        if (empty($detailpo)) {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger" role="alert">
                Tidak ada barang yang ditambahkan ke Purchase Order! Harap tambahkan barang terlebih dahulu.
            </div>');
            redirect('admin/purchaseorder/inputpurchaseorder');
            return;
        }

        $data = array(
            'kode_po' => $kode_po,
            'tanggal_transaksi' => $tanggal_transaksi,
            'jatuh_tempo' => $jatuh_tempo,
            'kode_supplier' => $kode_supplier,
            'jenis_transaksi' => $jenis_transaksi,
            'id_user' => $id_user
        );
        $simpan = $this->Model_Admin->insertpurchaseorder($data);
    }

    // fungsi cetak purchase order 
    function cetakpurchaseorder()
    {
        $kode_po = $this->uri->segment(4);
        $data['purchaseorder'] = $this->Model_Admin->getpurchaseorder($kode_po)->row_array();
        $data['detail'] = $this->Model_Admin->getdetailpurchaseorder($kode_po)->result();
        $this->load->view('admin/cetak_purchase_order', $data);
    }

    // fungsi detail purchase order
    function detailpurchaseorder()
    {
        $kode_po = $this->uri->segment(4);
        $data['purchaseorder'] = $this->Model_Admin->getpurchaseorder($kode_po)->row_array();
        $data['detail'] = $this->Model_Admin->getdetailpurchaseorder($kode_po)->result();
        $this->template->load('template/template_admin', 'admin/detail_purchase_order', $data);
    }

    // fungsi laporan purchase order
    function laporanpurchaseorder()
    {
        $this->template->load('template/template_admin', 'admin/frm_laporanpurchaseorder');
    }

    // fungsi cetak laporan purchase order
    function cetaklaporanpurchaseorder()
    {
        $dari = $this->input->post('dari');
        $sampai = $this->input->post('sampai');
        $data['dari'] = $dari;
        $data['sampai'] = $sampai;
        $data['laporanpurchaseorder'] = $this->Model_Admin->getlaporanpurchaseorder($dari, $sampai)->result();
        $this->load->view('admin/cetaklaporanpurchaseorder', $data);
    }
    
    // fungsi update status pembayaran
    function updatestatuspembayaran()
    {
        $kode_po = $this->input->post('kode_po');
        $jenis_transaksi = $this->input->post('jenis_transaksi');
        
        // Validasi bahwa hanya transaksi kredit yang bisa diupdate statusnya
        if ($jenis_transaksi == 'kredit') {
            // Ambil total pembelian
            $totalpembelian = $this->Model_Admin->gettotalpembelian($kode_po);
            
            if ($totalpembelian > 0) {
                // Check if payment already exists for this transaction
                $existing_payment = $this->db->select('SUM(bayar) as total_bayar')
                    ->from('historipembayaran')
                    ->where('kode_po', $kode_po)
                    ->get()->row();
                
                $existing_total = $existing_payment->total_bayar ? $existing_payment->total_bayar : 0;
                $amount_to_pay = $totalpembelian - $existing_total;
                
                // Only add payment if the transaction is not already fully paid
                if ($amount_to_pay > 0) {
                    // Insert ke historipembayaran dengan nilai yang kurang dibayar
                    $data_pembayaran = array(
                        'nobukti' => $this->generate_nobukti($kode_po),
                        'kode_po' => $kode_po,
                        'tglbayar' => date('Y-m-d'),
                        'bayar' => $amount_to_pay,
                        'id_user' => $this->session->userdata('id_user')
                    );
                    
                    $result = $this->Model_Admin->insert_pembayaran_po($data_pembayaran);
                    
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
    function generate_nobukti($kode_po)
    {
        $kodebukti = substr($kode_po, 9, 2);
        $getlastnobukti = $this->db->query("SELECT nobukti FROM historipembayaran WHERE kode_po= '$kodebukti' ")->row_array();
        $nomorterakhir = $getlastnobukti['nobukti'];
        $nobukti = buatkode($nomorterakhir, $kodebukti, 6);
        return $nobukti;
    }
}