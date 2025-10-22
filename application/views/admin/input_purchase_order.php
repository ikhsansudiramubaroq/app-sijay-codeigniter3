<h2 class="page-title mb-3">
    Data Transaksi Purchase Order
</h2>
<div><?= $this->session->flashdata('msg'); ?></div>

<form action="<?php echo base_url('admin/purchaseorder/simpanpurchaseorder'); ?>" class="formpurchaseorder" method="post">
    <input type="hidden" id="cekbarang">
    <div class="row">
        <div class="col-md-5">
            <div class="card">
                <div class="card-body">
                    <div class="input-icon mb-3">
                        <span class="input-icon-addon">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M4 7v-1a2 2 0 0 1 2 -2h2" />
                                <path d="M4 17v1a2 2 0 0 0 2 2h2" />
                                <path d="M16 4h2a2 2 0 0 1 2 2v1" />
                                <path d="M16 20h2a2 2 0 0 0 2 -2v-1" />
                                <rect x="5" y="11" width="1" height="2" />
                                <line x1="10" y1="11" x2="10" y2="13" />
                                <rect x="14" y="11" width="1" height="2" />
                                <line x1="19" y1="11" x2="19" y2="13" /></svg>
                        </span>
                        <input type="text" readonly value="<?= $kode_po; ?>" class="form-control"
                            id="kode_po" name="kode_po" placeholder="Kode Purchase Order">
                    </div>
                    <div class="input-icon mb-3">
                        <span class="input-icon-addon">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <rect x="4" y="5" width="16" height="16" rx="2" />
                                <line x1="16" y1="3" x2="16" y2="7" />
                                <line x1="8" y1="3" x2="8" y2="7" />
                                <line x1="4" y1="11" x2="20" y2="11" />
                                <line x1="11" y1="15" x2="12" y2="15" />
                                <line x1="12" y1="15" x2="12" y2="18" /></svg>
                        </span>
                        <input type="date" value="<?= date("Y-m-d"); ?>" class="form-control" id="tanggal_transaksi"
                            name="tanggal_transaksi" placeholder="Tanggal Transaksi">
                    </div>
                    <div class="input-icon mb-3">
                        <span class="input-icon-addon">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <circle cx="9" cy="7" r="4" />
                                <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                <path d="M21 21v-2a4 4 0 0 0 -3 -3.85" /></svg>
                        </span>
                        <input type="hidden" id="kode_supplier" name="kode_supplier">
                        <input type="text" readonly autocomplete="off" class="form-control" name="nama_supplier"
                            id="nama_supplier" placeholder="Supplier">
                    </div>
                    <div class="mb-3">
                        <select name="jenis_transaksi" id="jenis_transaksi" class="form-select">
                            <option value="">-- Pilih Jenis Transaksi --</option>
                            <option value="tunai">Tunai</option>
                            <option value="kredit">Kredit</option>
                        </select>
                    </div>
                    <div class="input-icon mb-3" id="jt">
                        <span class="input-icon-addon">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <rect x="4" y="5" width="16" height="16" rx="2" />
                                <line x1="16" y1="3" x2="16" y2="7" />
                                <line x1="8" y1="3" x2="8" y2="7" />
                                <line x1="4" y1="11" x2="20" y2="11" />
                                <line x1="11" y1="15" x2="12" y2="15" />
                                <line x1="12" y1="15" x2="12" y2="18" /></svg>
                        </span>
                        <input type="text" readonly class="form-control" id="jatuh_tempo" name="jatuh_tempo"
                            placeholder="Jatuh Tempo">
                    </div>
                    <div class="input-icon mb-3">
                        <span class="input-icon-addon">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <circle cx="9" cy="7" r="4" />
                                <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                <path d="M21 21v-2a4 4 0 0 0 -3 -3.85" /></svg>
                        </span>
                        <input type="hidden" value="<?= $this->session->userdata('id_user'); ?>" id="id_user"
                            name="id_user">
                        <input type="text" readonly value="<?= $this->session->userdata('nama_lengkap'); ?>"
                            class="form-control" name="username" id="username" placeholder="admin">
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-7">
            <div class="card card-sm">
                <div class="card-body d-flex align-items-center">
                    <span class="bg-blue text-white avatar mr-3" style="height:9rem; width:9rem;">
                        <i class="fa fa-shopping-cart" style="font-size:5rem;"></i>
                    </span>
                    <div class="mr-3">
                        <h2 id="totalpenjualan" style="font-size:5rem;">0</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- tabel data barang -->
    <div class="row mt-3">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Data Barang</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="input-icon mb-3">
                                <span class="input-icon-addon">
                                    <i class="fa fa-barcode"></i>
                                </span>
                                <input type="text" readonly autocomplete="off" class="form-control" id="kode_barang"
                                    name="kode_barang" placeholder="Kode Barang">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="input-icon mb-3">
                                <span class="input-icon-addon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <rect x="4" y="4" width="6" height="6" rx="1" />
                                        <rect x="14" y="4" width="6" height="6" rx="1" />
                                        <rect x="4" y="14" width="6" height="6" rx="1" />
                                        <rect x="14" y="14" width="6" height="6" rx="1" /></svg>
                                </span>
                                <input type="text" readonly class="form-control" id="nama_barang" name="nama_barang"
                                    placeholder="Nama Barang">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="input-icon mb-3">
                                <span class="input-icon-addon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path
                                            d="M16.7 8a3 3 0 0 0 -2.7 -2h-4a3 3 0 0 0 0 6h4a3 3 0 0 1 0 6h-4a3 3 0 0 1 -2.7 -2" />
                                        <path d="M12 3v3m0 12v3" /></svg>
                                </span>
                                <input type="text" readonly style="text-align:right;" class=" form-control" id="harga"
                                    name="harga" placeholder="Harga">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="input-icon mb-3">
                                <span class="input-icon-addon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <rect width="6" height="6" x="9" y="5" rx="1" />
                                        <line x1="4" y1="7" x2="5" y2="7" />
                                        <line x1="4" y1="11" x2="5" y2="11" />
                                        <line x1="19" y1="7" x2="20" y2="7" />
                                        <line x1="19" y1="11" x2="20" y2="11" />
                                        <line x1="4" y1="15" x2="20" y2="15" />
                                        <line x1="4" y1="19" x2="20" y2="19" /></svg>
                                </span>
                                <input type="text" class="form-control" id="qty" name="qty" placeholder="Qty">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <a href="#" class="btn btn-primary" id="tambahbarang">
                                <i class="fa fa-cart-plus" style="font-size:1.5rem;"></i>
                            </a>
                        </div>
                    </div>
                    <div class="row">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>NO</th>
                                    <th>KODE BARANG</th>
                                    <th>NAMA BARANG</th>
                                    <th>HARGA</th>
                                    <th>QTY</th>
                                    <th>TOTAL</th>
                                    <th>AKSI</th>
                                </tr>
                            </thead>
                            <tbody id="loaddatabarang">

                            </tbody>
                            <tfoot>
                            </tfoot>
                        </table>
                    </div>
                    <div class="row mt-3">
                        <button type="submit" class="btn btn-primary w-100"><i class="fa fa-send mr-2 mt-1">
                                SIMPAN</i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- modal input supplier -->
<div class="modal modal-blur fade" id="modalsupplier" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Data supplier</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table table-striped table-bordered" id="tabelsupplier">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>KODE supplier</th>
                            <th>NAMA supplier</th>
                            <th>ALAMAT</th>
                            <th>NO HP</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($supplier as $p) {
                        ?>
                        <tr>
                            <td><?= $no; ?></td>
                            <td><?= $p->kode_supplier; ?></td>
                            <td><?= $p->nama_supplier; ?></td>
                            <td><?= $p->alamat_supplier; ?></td>
                            <td><?= $p->telp_supplier; ?></td>
                            <td>
                                <!-- memilih supplier menggunakan class pilih  -->
                                <a href="#" class="btn btn-primary pilih" data-kodesupp="<?= $p->kode_supplier; ?>"
                                    data-namasupp=<?= $p->nama_supplier; ?>>
                                    Pilih
                                </a>
                            </td>
                        </tr>
                        <?php $no++;
                        } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- modal barang  -->
<div class="modal modal-blur fade" id="modalbarangharga" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Data Barang</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table table-striped table-bordered" id="tabelharga">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>KODE BARANG</th>
                            <th>NAMA BARANG</th>
                            <th>HARGA</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($barang as $brg) {
                        ?>
                        <tr>
                            <td><?= $no; ?></td>
                            <td><?= $brg->kode_barang; ?></td>
                            <td><?= $brg->nama_barang; ?></td>
                            <td align="right"><?= number_format($brg->harga, '0', '', '.'); ?></td>
                            <td>
                                <!-- memilih barang menggunakan class pilihbarang  -->
                                <a href="#" class="btn btn-primary pilihbarang"
                                    data-kodebarang="<?= $brg->kode_barang; ?>"
                                    data-namabarang="<?= $brg->nama_barang; ?>" data-harga="<?= $brg->harga; ?>">
                                    Pilih
                                </a>
                            </td>
                        </tr>
                        <?php $no++;
                        } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
// menampilkan tgl dengan flatpicker
document.addEventListener("DOMContentLoaded", function() {
    flatpickr(document.getElementById('tanggal_transaksi'), {});
});
</script>
<script>
$(function() {
    // fungsi untuk menghide jatuh tempo dan menampilkan jatuh tempo
    function hidejatuh_tempo() {
        $("#jt").hide();
    }

    function showjt() {
        $("#jt").show();
    }
    // fungsi merubah jatuh tempo menjadi 1 bulan kemudian
    function getjatuh_tempo() {
        var tanggal_transaksi = $("#tanggal_transaksi").val();
        $.ajax({
            type: 'POST',
            url: '<?= base_url(); ?>admin/purchaseorder/getjatuhtempo',
            data: {
                tanggal_transaksi: tanggal_transaksi
            },
            cache: false,
            success: function(respond) {
                $("#jatuh_tempo").val(respond);
            }
        });
    }
    getjatuh_tempo();
    hidejatuh_tempo();

    // menampilkan jatuh tempo ketika memilih kredit
    hidejatuh_tempo();
    $("#jenis_transaksi").change(function() {
        var jenis_transaksi = $(this).val();
        if (jenis_transaksi == "kredit") {
            showjt();
        } else {
            hidejatuh_tempo();
        }
    });
    // end kredit


    // end fungsi jatuh tempo


    // fungsi untuk mengecek barang 
    function cekbarang() {
        $.ajax({
            type: 'POST',
            url: '<?= base_url(); ?>admin/purchaseorder/cekbarang',
            cache: false,
            success: function(respond) {
                $("#cekbarang").val(respond);
            }
        });
    }
    cekbarang();

    // load data barang saat chekout
    function loaddatabarang() {
        var id_user = $("#id_user").val();
        $.ajax({
            type: 'POST',
            url: '<?= base_url(); ?>admin/purchaseorder/getdatabarangtemp',
            data: {
                id_user: id_user
            },
            cache: false,
            success: function(respond) {
                $("#loaddatabarang").html(respond);
            }
        });
    }
    loaddatabarang();

    // validasi form sebelum di submit dengan sweetalert 
    // $(document).ready(function() {
    //     $('.formpenjualan').bootstrapValidator({
    //         message: 'This value is not valid',
    //         feedbackIcons: {
    //             valid: 'glyphicon glyphicon-ok',
    //             invalid: 'glyphicon glyphicon-remove',
    //             validating: 'glyphicon glyphicon-refresh'
    //         },
    //         fields: {
    //             kode_transaksi: {
    //                 message: 'Kode Transaksi tidak valid !',
    //                 validators: {
    //                     notEmpty: {
    //                         message: 'Kode Transaksi tidak boleh kosong !'
    //                     }
    //                 }
    //             },
    //             tanggal_transaksi: {
    //                 message: 'Tanggal Transaksi tidak valid !',
    //                 validators: {
    //                     notEmpty: {
    //                         message: 'Tanggal Transaksi tidak boleh kosong !'
    //                     }
    //                 }
    //             },
    //             kode_customer: {
    //                 message: 'Customer tidak valid !',
    //                 validators: {
    //                     notEmpty: {
    //                         message: 'Customer tidak boleh kosong !'
    //                     }
    //                 }
    //             },
    //             jenis_transaksi: {
    //                 message: 'Jenis Transaksi tidak valid !',
    //                 validators: {
    //                     notEmpty: {
    //                         message: 'Jenis Transaksi tidak boleh kosong !'
    //                     }
    //                 }
    //             }
    //         }
    //     });
    // });

    // menampilkan modal supplier
    $("#nama_supplier").click(function() {
        $("#modalsupplier").modal("show");
    });

    // memilih supplier dengan class pilih
    $(".pilih").click(function() {
        var kodesupplier = $(this).attr("data-kodesupp");
        var nama_supplier = $(this).attr("data-namasupp");
        $("#kode_supplier").val(kodesupplier);
        $("#nama_supplier").val(nama_supplier);
        $("#modalsupplier").modal("hide");
    });

    // menampilkan modal barang
    $("#kode_barang").click(function() {
        $("#modalbarangharga").modal("show");
    });

    // memilih barang dengan class pilihbarang
    $(".pilihbarang").click(function() {
        var kodebarang = $(this).attr("data-kodebarang");
        var namabarang = $(this).attr("data-namabarang");
        var harga = $(this).attr("data-harga");
        $("#kode_barang").val(kodebarang);
        $("#nama_barang").val(namabarang);
        $("#harga").val(harga);
        $("#modalbarangharga").modal("hide");
    });

    // fungsi tambah barang ke detail temp
    $("#tambahbarang").click(function() {
        var kode_barang = $("#kode_barang").val();
        var harga = $("#harga").val();
        var qty = $("#qty").val();
        var id_user = $("#id_user").val();

        if (kode_barang == "") {
            swal("Opps !", "Kode Barang Harus Diisi", "warning");
        } else if (qty == "" || qty == 0) {
            swal("Opps !", "Qty Harus Diisi !", "warning");
        } else {
            $.ajax({
                type: 'POST',
                url: '<?= base_url(); ?>admin/purchaseorder/simpanbarangtemp',
                data: {
                    kode_barang: kode_barang,
                    harga: harga,
                    qty: qty,
                    id_user: id_user
                },
                cache: false,
                success: function(respond) {
                    if (respond == 1) {
                        swal("Opss !", "Data Sudah Ada !", "warning");
                    } else {
                        loaddatabarang();
                    }
                }
            });
        }

    });
});
</script>