<?php
class Model_Admin extends CI_Model
{
    // MODEL CUSTOMER
    function getcustomer()
    {
        // menampilkan customer sesuai dengan tabel customer
        return $this->db->get('customer');
    }
    // fungsi menyimpan customer
    function simpancustomer($data)
    {
        $simpan = $this->db->insert('customer', $data);
        if ($simpan) {
            return 1;
        } else {
            return 0;
        }
    }

    // menampilkan data customer menurut id 
    function getidcustomer($kode_customer)
    {
        return $this->db->get_where('customer', array('kode_customer' => $kode_customer));
    }

    // update customer ke database
    function updatecustomer($data, $kode_customer)
    {
        $simpan = $this->db->update('customer', $data, array('kode_customer' => $kode_customer));
        if ($simpan) {
            return 1;
        } else {
            return 0;
        }
    }

    function deletecustomer($kode_customer)
    {
        $hapus = $this->db->delete('customer', array('kode_customer' => $kode_customer));
        if ($hapus) {
            return 1;
        } else {
            return 0;
        }
    }

    // END MODEL CUSTOMER


    // MODEL SUPPLIER
    function getsupplier()
    {
        // menampilkan supplier sesuai dengan tabel supplier
        return $this->db->get('supplier');
    }
    function simpansupplier($data)
    {
        $simpan = $this->db->insert('supplier', $data);
        if ($simpan) {
            return 1;
        } else {
            return 0;
        }
    }
    // menampilkan data supplier menurut id 
    function getidsupplier($kode_supplier)
    {
        return $this->db->get_where('supplier', array('kode_supplier' => $kode_supplier));
    }

    // update supplier ke database
    function updatesupplier($data, $kode_supplier)
    {
        $simpan = $this->db->update('supplier', $data, array('kode_supplier' => $kode_supplier));
        if ($simpan) {
            return 1;
        } else {
            return 0;
        }
    }

    //  menghapus data supplier dari database
    function deletesupplier($kode_supplier)
    {
        $hapus = $this->db->delete('supplier', array('kode_supplier' => $kode_supplier));
        if ($hapus) {
            return 1;
        } else {
            return 0;
        }
    }

    //  END MODEL SUPPLIER


    // MODEL BARANG

    // fungsi menampilkan data barang dari database
    function getbarang()
    {
        // menampilkan barang dan melakukan query join dengan tabel supplier
        $this->db->join('supplier', 'barang.kode_supplier = supplier.kode_supplier');
        return $this->db->get('barang');
    }

    // fungsi simpan barang ke database menggunakan query insert
    function simpanbarang($data)
    {
        $simpan = $this->db->insert('barang', $data);
        if ($simpan) {
            return 1;
        } else {
            return 0;
        }
    }

    // menampilkan data barang menurut id 
    function getidbarang($kode_barang)
    {
        return $this->db->get_where('barang', array('kode_barang' => $kode_barang));
    }

    // update barang ke database
    function updatebarang($data, $kode_barang)
    {
        $simpan = $this->db->update('barang', $data, array('kode_barang' => $kode_barang));
        if ($simpan) {
            return 1;
        } else {
            return 0;
        }
    }

    //  menghapus data barang dari database
    function deletebarang($kode_barang)
    {
        $hapus = $this->db->delete('barang', array('kode_barang' => $kode_barang));
        if ($hapus) {
            return 1;
        } else {
            return 0;
        }
    }

    // MODEL HARGA BARANG

    // fungsi menampilkan data harga barang dari database berelasi dengan tabel barang
    function getharga()
    {
        // menampilkan harga barang dan melakukan query join dengan tabel barang
        $this->db->join('barang', 'harga_barang.kode_barang = barang.kode_barang');
        return $this->db->get('harga_barang');
    }
    // fungsi simpan barang ke database menggunakan query insert
    function simpanharga($data)
    {
        $simpan = $this->db->insert('harga_barang', $data);
        if ($simpan) {
            return 1;
        } else {
            return 0;
        }
    }
    // menampilkan data barang menurut id 
    function getidharga($kode_harga)
    {
        return $this->db->get_where('harga_barang', array('kode_harga' => $kode_harga));
    }

    // update barang ke database
    function updateharga($data, $kode_harga)
    {
        $simpan = $this->db->update('harga_barang', $data, array('kode_harga' => $kode_harga));
        if ($simpan) {
            return 1;
        } else {
            return 0;
        }
    }

    //  menghapus data barang dari database
    function deleteharga($kode_harga)
    {
        $hapus = $this->db->delete('harga_barang', array('kode_harga' => $kode_harga));
        if ($hapus) {
            return 1;
        } else {
            return 0;
        }
    }
    // END MODEL HARGA BARANG


    // MODEL PENJUALAN

    // mengambil data untuk nomer transaksi
    function getLastTransaksi($bulan, $tahun)
    {

        $this->db->select('kode_transaksi');
        $this->db->from('penjualan');
        $this->db->where('MONTH(tanggal_transaksi)', $bulan);
        $this->db->where('YEAR(tanggal_transaksi)', $tahun);
        $this->db->order_by('kode_transaksi', 'desc');
        $this->db->join('user', 'penjualan.id_user = user.id_user');
        $this->db->limit(1);
        return $this->db->get();
    }

    // insert penjualann ke database
    function insertpenjualan($data)
    {
        // memasukkan ke table penjualan
        $simpan = $this->db->insert('penjualan', $data);
        if ($simpan) {
            // fungsi memanggil data pada penjualandetailtemp
            $detailpenjualan = $this->db->get_where('penjualan_detail_temp', array('id_user' => $data['id_user']));
            $totalpenjualan = 0;
            $berhasil = 0;
            $error = 0;
            foreach ($detailpenjualan->result() as $d) {
                // menghitung total penjualan 
                $totalpenjualan = $totalpenjualan + ($d->qty * $d->harga);
                $datadetail = array(
                    'kode_transaksi' => $data['kode_transaksi'],
                    'kode_barang' => $d->kode_barang,
                    'harga' => $d->harga,
                    'qty' => $d->qty
                );
                // memasukkan data pada penjualan detail 
                $simpandetail = $this->db->insert('penjualan_detail', $datadetail);
                if ($simpandetail) {
                    $berhasil++;
                } else {
                    $error++;
                }
            }
            // jika ada data error hapus data pada table penjualandetail dan penjualan
            if ($error > 0) {
                $hapusdetailpenjualan = $this->db->delete('penjualan_detail', array('kode_transaksi' => $data['kode_transaksi']));
                $hapusdatapenjualan = $this->db->delete('penjualan', array('kode_transaksi' => $data['kode_transaksi']));
                $this->session->set_flashdata('msg', '<div class="alert alert-danger" role="alert">
                Data gagal disimpan !
              </div>');
                redirect('admin/invoice/inputpenjualan');
            } else {
                // fungsi menghapus data pada penjualan detail temp jka berhasil jalankan proses input ke histori bayar
                $hapustemporary = $this->db->delete('penjualan_detail_temp', array('id_user' => $data['id_user']));
                if ($hapustemporary) {
                    if ($data['jenis_transaksi'] == "tunai") {
                        $kode_transaksi = $data['kode_transaksi'];
                        $kodebukti = substr($kode_transaksi, 9, 2);
                        // mengambil data pada kode transaksi saat di input lalu select nobukti
                        $getlastnobukti = $this->db->query("SELECT nobukti FROM historibayar WHERE kode_transaksi= '$kodebukti' ")->row_array();
                        $nomorterakhir = $getlastnobukti['nobukti'];
                        // membuat kode dengan angka terakhir dari tahun + 6 dikit angka
                        $nobukti = buatkode($nomorterakhir, $kodebukti, 6);
                        // insert data ke histori
                        $databayar = array(
                            'nobukti' => $nobukti,
                            'kode_transaksi' => $data['kode_transaksi'],
                            'tglbayar' => $data['tanggal_transaksi'],
                            'bayar' => $totalpenjualan,
                            'id_user' => $data['id_user']
                        );

                        $bayar = $this->db->insert('historibayar', $databayar);
                        if ($bayar) {
                            $this->session->set_flashdata('msg', '<div class="alert alert-success" role="alert">
                                Transaksi dengan kode <strong>' . $data['kode_transaksi'] . '</strong> berhasil disimpan !
                            </div>');
                            redirect('admin/invoice');
                        } else {
                            // hapus data pada table penjualan detail dan penjualan jika data table historibayar gagal di innput 
                            $hapusdetailpenjualan = $this->db->delete('penjualan_detail', array('kode_transaksi' => $data['kode_transaksi']));
                            $hapusdatapenjualan = $this->db->delete('penjualan', array('kode_transaksi' => $data['kode_transaksi']));
                            $this->session->set_flashdata('msg', '<div class="alert alert-danger" role="alert">
                                Data gagal disimpan !
                            </div>');
                            redirect('admin/invoice/inputpenjualan');
                        }
                    } else {
                        $this->session->set_flashdata('msg', '<div class="alert alert-success" role="alert">
                        Transaksi dengan kode <strong>' . $data['kode_transaksi'] . '</strong> berhasil disimpan !
                    </div>');
                        redirect('admin/invoice');
                    }
                } else {

                    $hapusdetailpenjualan = $this->db->delete('penjualan_detail', array('kode_transaksi' => $data['kode_transaksi']));
                    $hapusdatapenjualan = $this->db->delete('penjualan', array('kode_transaksi' => $data['kode_transaksi']));
                    $this->session->set_flashdata('msg', '<div class="alert alert-danger" role="alert">
                        Data gagal disimpan !
                        </div>');
                    redirect('admin/invoice/inputpenjualan');
                }
            }
        }
    }


    // menampilkan data penjualan dari tabel penjualan
    function getdatapenjualan()
    {
        $this->db->select('penjualan.kode_transaksi,tanggal_transaksi,penjualan.kode_customer,nama_customer,jenis_transaksi,jatuh_tempo,penjualan.id_user,nama_lengkap,
            COALESCE(view_totalpenjualan.totalpenjualan, (
                SELECT COALESCE(SUM(harga * qty), 0) 
                FROM penjualan_detail 
                WHERE penjualan_detail.kode_transaksi = penjualan.kode_transaksi
            )) AS totalpenjualan,
            COALESCE((
                SELECT COALESCE(SUM(bayar), 0)
                FROM historibayar
                WHERE historibayar.kode_transaksi = penjualan.kode_transaksi
            ), 0) AS totalbayar');
        $this->db->from('penjualan');
        $this->db->join('customer', 'penjualan.kode_customer = customer.kode_customer');
        $this->db->join('user', 'penjualan.id_user = user.id_user');
        $this->db->join('view_totalpenjualan', 'penjualan.kode_transaksi = view_totalpenjualan.kode_transaksi', 'left');
        $this->db->order_by('tanggal_transaksi', 'DESC');
        return $this->db->get();
    }

    // fungsi cek barang apakah kosong atau tidak
    function cekbarang()
    {
        $id_user = $this->session->userdata('id_user');
        return $this->db->get_where('penjualan_detail_temp', array('id_user' => $id_user));
    }

    // fungsi cek barang saat sudah ditambahkan tidak bisa ditambahkan lagi
    function cekbarangtemp($kode_barang, $id_user)
    {
        return $this->db->get_where('penjualan_detail_temp', array('kode_barang' => $kode_barang, 'id_user' => $id_user));
    }

    // fungsi insert barang ke penjualan temp
    function insertbarangtemp($data)
    {
        $this->db->insert('penjualan_detail_temp', $data);
    }

    // mengambil databarang temp pada tabel penjualan_detail_temp
    function getdatabarangtemp($id_user)
    {
        $this->db->select('penjualan_detail_temp.kode_barang,nama_barang,harga,qty,(qty*harga) as total,id_user');
        $this->db->from('penjualan_detail_temp');
        $this->db->join('barang', 'penjualan_detail_temp.kode_barang = barang.kode_barang');
        $this->db->where('id_user', $id_user);
        return $this->db->get('');
    }

    // fungsi delete barang tempt
    function deletebarangtemp($kode_barang, $id_user)
    {
        $hapus =  $this->db->delete('penjualan_detail_temp', array('kode_barang' => $kode_barang, 'id_user' => $id_user));
        if ($hapus) {
            return 1;
        }
    }

    // mengambil data penjualan untuk mengambil data penjualan sesuai dengan kode transaksi
    function getpenjualan($kode_transaksi)
    {
        $this->db->select('penjualan.kode_transaksi,tanggal_transaksi,penjualan.kode_customer,nama_customer,alamat_customer,jenis_transaksi,jatuh_tempo,penjualan.id_user,nama_lengkap');
        $this->db->from('penjualan');
        $this->db->join('customer', 'penjualan.kode_customer = customer.kode_customer');
        $this->db->join('user', 'penjualan.id_user = user.id_user');
        $this->db->where('kode_transaksi', $kode_transaksi);
        return $this->db->get();
    }

    // fungsi get detail penjualan
    function getdetailpenjualan($kode_transaksi)
    {
        $this->db->select('penjualan_detail.kode_barang,nama_barang,penjualan_detail.harga,qty');
        $this->db->from('penjualan_detail');
        $this->db->join('barang', 'penjualan_detail.kode_barang = barang.kode_barang');
        $this->db->where('kode_transaksi', $kode_transaksi);
        return $this->db->get();
    }

    // fungi mengambil laporan penjualan dari tabel penjualan
    function getlaporanpenjualan($dari, $sampai)
    {
        $this->db->where('tanggal_transaksi >=', $dari);
        $this->db->where('tanggal_transaksi <=', $sampai);
        $this->db->select('penjualan.kode_transaksi,tanggal_transaksi,penjualan.kode_customer,nama_customer,alamat_customer,jenis_transaksi,jatuh_tempo,penjualan.id_user,nama_lengkap,
            COALESCE(view_totalpenjualan.totalpenjualan, (
                SELECT COALESCE(SUM(harga * qty), 0) 
                FROM penjualan_detail 
                WHERE penjualan_detail.kode_transaksi = penjualan.kode_transaksi
            )) AS totalpenjualan,
            COALESCE((
                SELECT COALESCE(SUM(bayar), 0)
                FROM historibayar
                WHERE historibayar.kode_transaksi = penjualan.kode_transaksi
            ), 0) AS totalbayar');
        $this->db->from('penjualan');
        $this->db->join('customer', 'penjualan.kode_customer = customer.kode_customer');
        $this->db->join('user', 'penjualan.id_user = user.id_user');
        $this->db->join('view_totalpenjualan', 'penjualan.kode_transaksi = view_totalpenjualan.kode_transaksi', 'left');
        $this->db->order_by('tanggal_transaksi', 'DESC');
        return $this->db->get();
    }
    
    // fungsi mengambil total penjualan untuk transaksi tertentu
    function gettotalpenjualan($kode_transaksi)
    {
        $this->db->select('COALESCE(SUM(harga * qty), 0) as total');
        $this->db->from('penjualan_detail');
        $this->db->where('kode_transaksi', $kode_transaksi);
        $result = $this->db->get()->row();
        return $result->total;
    }
    
    // fungsi insert pembayaran ke historibayar
    function insert_pembayaran($data)
    {
        $simpan = $this->db->insert('historibayar', $data);
        if ($simpan) {
            return 1;
        } else {
            return 0;
        }
    }
    
    // MODEL PURCHASE ORDER
    function getLastPO($bulan, $tahun)
    {
        $this->db->select('kode_po');
        $this->db->from('purchase_order');
        $this->db->where('MONTH(tanggal_transaksi)', $bulan);
        $this->db->where('YEAR(tanggal_transaksi)', $tahun);
        $this->db->order_by('kode_po', 'desc');
        $this->db->join('user', 'purchase_order.id_user = user.id_user');
        $this->db->limit(1);
        return $this->db->get();
    }
    
    function insertpurchaseorder($data)
    {
        // memasukkan ke table purchase_order
        $simpan = $this->db->insert('purchase_order', $data);
        if ($simpan) {
            // fungsi memanggil data pada purchasedetailtempt
            $detailpo = $this->db->get_where('purchase_detail_temp', array('id_user' => $data['id_user']));
            $totalpembelian = 0;
            $berhasil = 0;
            $error = 0;
            foreach ($detailpo->result() as $d) {
                // menghitung total pembelian 
                $totalpembelian = $totalpembelian + ($d->harga * $d->qty);
                $datadetail = array(
                    'kode_po' => $data['kode_po'],
                    'kode_barang' => $d->kode_barang,
                    'harga' => $d->harga,
                    'qty' => $d->qty
                );
                // memasukkan data pada purchase detail 
                $simpandetail = $this->db->insert('purchase_detail', $datadetail);
                if ($simpandetail) {
                    $berhasil++;
                } else {
                    $error++;
                }
            }
            // jika ada data error hapus data pada table purchasedetail dan purchaseorder
            if ($error > 0) {
                $hapusdetailpo = $this->db->delete('purchase_detail', array('kode_po' => $data['kode_po']));
                $hapusdatapo = $this->db->delete('purchase_order', array('kode_po' => $data['kode_po']));
                $this->session->set_flashdata('msg', '<div class="alert alert-danger" role="alert">
                Data gagal disimpan !
              </div>');
                redirect('admin/purchaseorder/inputpurchaseorder');
            } else {
                // fungsi menghapus data pada purchase detail temp 
                $hapustemporary = $this->db->delete('purchase_detail_temp', array('id_user' => $data['id_user']));
                if ($hapustemporary) {
                    if ($data['jenis_transaksi'] == "tunai") {
                        $kode_po = $data['kode_po'];
                        $kodebukti = substr($kode_po, 11, 2); // adjusted for different format
                        // mengambil data pada kode po saat di input lalu select nobukti
                        $getlastnobukti = $this->db->query("SELECT nobukti FROM historipembayaran WHERE kode_po= '$kodebukti' ")->row_array();
                        $nomorterakhir = $getlastnobukti['nobukti'];
                        // membuat kode dengan angka terakhir dari tahun + 6 dikit angka
                        $nobukti = buatkode($nomorterakhir, $kodebukti, 6);
                        // insert data ke histori
                        $databayar = array(
                            'nobukti' => $nobukti,
                            'kode_po' => $data['kode_po'],
                            'tglbayar' => $data['tanggal_transaksi'],
                            'bayar' => $totalpembelian,
                            'id_user' => $data['id_user']
                        );

                        $bayar = $this->db->insert('historipembayaran', $databayar);
                        if ($bayar) {
                            $this->session->set_flashdata('msg', '<div class="alert alert-success" role="alert">
                                Purchase Order dengan kode <strong>' . $data['kode_po'] . '</strong> berhasil disimpan !
                            </div>');
                            redirect('admin/purchaseorder');
                        } else {
                            // hapus data pada table purchase detail dan purchase order jika data table historipembayaran gagal di innput 
                            $hapusdetailpo = $this->db->delete('purchase_detail', array('kode_po' => $data['kode_po']));
                            $hapusdatapo = $this->db->delete('purchase_order', array('kode_po' => $data['kode_po']));
                            $this->session->set_flashdata('msg', '<div class="alert alert-danger" role="alert">
                                Data gagal disimpan !
                            </div>');
                            redirect('admin/purchaseorder/inputpurchaseorder');
                        }
                    } else {
                        $this->session->set_flashdata('msg', '<div class="alert alert-success" role="alert">
                        Purchase Order dengan kode <strong>' . $data['kode_po'] . '</strong> berhasil disimpan !
                    </div>');
                        redirect('admin/purchaseorder');
                    }
                } else {
                    $hapusdetailpo = $this->db->delete('purchase_detail', array('kode_po' => $data['kode_po']));
                    $hapusdatapo = $this->db->delete('purchase_order', array('kode_po' => $data['kode_po']));
                    $this->session->set_flashdata('msg', '<div class="alert alert-danger" role="alert">
                        Data gagal disimpan !
                        </div>');
                    redirect('admin/purchaseorder/inputpurchaseorder');
                }
            }
        }
    }
    
    function getdatapurchaseorder()
    {
        $this->db->select('purchase_order.kode_po,tanggal_transaksi,purchase_order.kode_supplier,nama_supplier,jenis_transaksi,jatuh_tempo,purchase_order.id_user,nama_lengkap,
            COALESCE((
                SELECT COALESCE(SUM(harga * qty), 0) 
                FROM purchase_detail 
                WHERE purchase_detail.kode_po = purchase_order.kode_po
            ), 0) AS totalpembelian,
            COALESCE((
                SELECT COALESCE(SUM(bayar), 0)
                FROM historipembayaran
                WHERE historipembayaran.kode_po = purchase_order.kode_po
            ), 0) AS totalbayar');
        $this->db->from('purchase_order');
        $this->db->join('supplier', 'purchase_order.kode_supplier = supplier.kode_supplier');
        $this->db->join('user', 'purchase_order.id_user = user.id_user');
        $this->db->order_by('tanggal_transaksi', 'DESC');
        return $this->db->get();
    }
    
    function getpurchaseorder($kode_po)
    {
        $this->db->select('purchase_order.kode_po,tanggal_transaksi,purchase_order.kode_supplier,nama_supplier,alamat_supplier,jenis_transaksi,jatuh_tempo,purchase_order.id_user,nama_lengkap');
        $this->db->from('purchase_order');
        $this->db->join('supplier', 'purchase_order.kode_supplier = supplier.kode_supplier');
        $this->db->join('user', 'purchase_order.id_user = user.id_user');
        $this->db->where('kode_po', $kode_po);
        return $this->db->get();
    }

    function getdetailpurchaseorder($kode_po)
    {
        $this->db->select('purchase_detail.kode_barang,nama_barang,purchase_detail.harga,qty');
        $this->db->from('purchase_detail');
        $this->db->join('barang', 'purchase_detail.kode_barang = barang.kode_barang');
        $this->db->where('kode_po', $kode_po);
        return $this->db->get();
    }
    
    function cekbarangpurchasetemp($kode_barang = null, $id_user = null)
    {
        if ($kode_barang != null && $id_user != null) {
            return $this->db->get_where('purchase_detail_temp', array('kode_barang' => $kode_barang, 'id_user' => $id_user));
        } else if ($id_user != null) {
            return $this->db->get_where('purchase_detail_temp', array('id_user' => $id_user));
        } else {
            $id_user = $this->session->userdata('id_user');
            return $this->db->get_where('purchase_detail_temp', array('id_user' => $id_user));
        }
    }
    
    function getpurchasebarangtemp($id_user)
    {
        $this->db->select('purchase_detail_temp.kode_barang,nama_barang,harga,qty,(qty*harga) as total,id_user');
        $this->db->from('purchase_detail_temp');
        $this->db->join('barang', 'purchase_detail_temp.kode_barang = barang.kode_barang');
        $this->db->where('id_user', $id_user);
        return $this->db->get('');
    }
    
    function insertpurchasebarangtemp($data)
    {
        $this->db->insert('purchase_detail_temp', $data);
    }
    
    function deletepurchasebarangtemp($kode_barang, $id_user)
    {
        $hapus =  $this->db->delete('purchase_detail_temp', array('kode_barang' => $kode_barang, 'id_user' => $id_user));
        if ($hapus) {
            return 1;
        }
    }
    
    function gettotalpembelian($kode_po)
    {
        $this->db->select('COALESCE(SUM(harga * qty), 0) as total');
        $this->db->from('purchase_detail');
        $this->db->where('kode_po', $kode_po);
        $result = $this->db->get()->row();
        return $result->total;
    }
    
    function insert_pembayaran_po($data)
    {
        $simpan = $this->db->insert('historipembayaran', $data);
        if ($simpan) {
            return 1;
        } else {
            return 0;
        }
    }
    
    function getlaporanpurchaseorder($dari, $sampai)
    {
        $this->db->where('tanggal_transaksi >=', $dari);
        $this->db->where('tanggal_transaksi <=', $sampai);
        $this->db->select('purchase_order.kode_po,tanggal_transaksi,purchase_order.kode_supplier,nama_supplier,alamat_supplier,jenis_transaksi,jatuh_tempo,purchase_order.id_user,nama_lengkap,
            COALESCE((
                SELECT COALESCE(SUM(harga * qty), 0) 
                FROM purchase_detail 
                WHERE purchase_detail.kode_po = purchase_order.kode_po
            ), 0) AS totalpembelian,
            COALESCE((
                SELECT COALESCE(SUM(bayar), 0)
                FROM historipembayaran
                WHERE historipembayaran.kode_po = purchase_order.kode_po
            ), 0) AS totalbayar');
        $this->db->from('purchase_order');
        $this->db->join('supplier', 'purchase_order.kode_supplier = supplier.kode_supplier');
        $this->db->join('user', 'purchase_order.id_user = user.id_user');
        $this->db->order_by('tanggal_transaksi', 'DESC');
        return $this->db->get();
    }
}