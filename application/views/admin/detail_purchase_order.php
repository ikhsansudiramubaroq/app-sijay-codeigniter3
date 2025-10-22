<h2 class="page-title mb-3">
    Detail Transaksi Purchase Order
</h2>

<form action="<?php echo base_url('admin/purchaseorder/editpurchaseorder'); ?> " class="formpurchaseorder"
    method="post">
    <input type="hidden" id="cekbarang">
    <div class="row">
        <div class="col-md-5">
            <div class="card">
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <tr>
                            <th>Kode PO</th>
                            <th><?= $purchaseorder['kode_po']; ?></th>
                        </tr>
                        <tr>
                            <th>Tanggal Transaksi</th>
                            <th><?= $purchaseorder['tanggal_transaksi']; ?></th>
                        </tr>
                        <tr>
                            <th>Kode Supplier</th>
                            <th><?= $purchaseorder['kode_supplier']; ?></th>
                        </tr>
                        <tr>
                            <th>Nama Supplier</th>
                            <th><?= $purchaseorder['nama_supplier']; ?></th>
                        </tr>
                        <tr>
                            <th>Jenis Transaksi</th>
                            <th><?= ucwords($purchaseorder['jenis_transaksi']); ?></th>
                        </tr>
                        <?php if ($purchaseorder['jenis_transaksi'] == "kredit") { ?>
                        <tr>
                            <th>Jatuh Tempo</th>
                            <th><?= $purchaseorder['jatuh_tempo']; ?></th>
                        </tr>
                        <?php } ?>
                        <tr>
                            <th>Nama Admin</th>
                            <th><?= $purchaseorder['nama_lengkap']; ?></th>
                        </tr>
                    </table>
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
                        <h2 style="font-size:5rem;" id="totalpenjualan">0</h2>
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
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>NO</th>
                                    <th>KODE BARANG</th>
                                    <th>NAMA BARANG</th>
                                    <th>HARGA</th>
                                    <th>QTY</th>
                                    <th>TOTAL</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1;
                                $totalpembelian = 0;
                                foreach ($detail as $d) {
                                    $totalharga = $d->harga * $d->qty;
                                    $totalpembelian += $totalharga;
                                ?>
                                <tr>
                                    <td><?= $no; ?></td>
                                    <td><?= $d->kode_barang; ?></td>
                                    <td><?= $d->nama_barang; ?></td>
                                    <td align="right"><?= number_format($d->harga, '0', '', '.'); ?></td>
                                    <td><?= $d->qty; ?></td>
                                    <td align="right"><?= number_format($totalharga, '0', '', '.'); ?></td>
                                </tr>
                                <?php $no++;
                                } ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="5">GRAND TOTAL</th>
                                    <th style="text-align:right;" id="grandtotal">
                                        <?= number_format($totalpembelian, '0', '', '.'); ?></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
<script>
$(function() {
    var grandtotal = $("#grandtotal").text();
    $("#totalpenjualan").text(grandtotal);
});
</script>