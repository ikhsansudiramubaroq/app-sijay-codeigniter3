<h2 class="page-title">
    Data Purchase Order (Pembelian)
</h2>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <a href="<?= base_url() ?>admin/purchaseorder/inputpurchaseorder" class="btn btn-success mb-3"><svg
                        xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                        stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <line x1="12" y1="5" x2="12" y2="19" />
                        <line x1="5" y1="12" x2="19" y2="12" /></svg> Tambah Purchase Order </a>
                <div class="mb-3 w-100"><?= $this->session->flashdata('msg'); ?></div>
                <table class="table table-striped table-bordered" id="tabelbarang">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>Kode PO</th>
                            <th>Tanggal</th>
                            <th>Kode Supplier</th>
                            <th>Nama Supplier</th>
                            <th>jenis transaksi</th>
                            <th>jatuh tempo</th>
                            <th>Total Pembelian</th>
                            <th>Keterangan</th>
                            <th>aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        $no = 1;
                        foreach ($purchase_orders as $po) {
                            // For cash transactions, always mark as "Lunas"
                            if ($po->jenis_transaksi == 'tunai') {
                                $keterangan = "Lunas";
                                $tempo = $po->tanggal_transaksi;
                                $warna = "bg-green";
                                $statusClass = '';
                            } else {
                                // For credit transactions, check if paid
                                $sisabayar = $po->totalpembelian - $po->totalbayar;
                                if ($sisabayar > 0) {
                                    $keterangan = "Belum Lunas";
                                    $tempo = $po->jatuh_tempo;
                                    $warna = "bg-red";
                                    $statusClass = 'status-clickable';
                                } else {
                                    $keterangan = "Lunas";
                                    $tempo = $po->tanggal_transaksi;
                                    $warna = "bg-green";
                                    $statusClass = '';
                                }
                            }
                        ?>
                        <tr>
                            <td><?= $no; ?></td>
                            <td><?= $po->kode_po; ?></td>
                            <td><?= $po->tanggal_transaksi; ?></td>
                            <td><?= $po->kode_supplier; ?></td>
                            <td><?= $po->nama_supplier; ?></td>
                            <td><?= $po->jenis_transaksi; ?></td>
                            <td><?= $tempo; ?></td>
                            <td align="right"><b>Rp. <?= number_format($po->totalpembelian, '0', '', '.'); ?></td>
                            <td>
                                <span class="badge <?= $warna; ?> <?= $statusClass; ?>" 
                                      data-kode_po="<?= $po->kode_po; ?>" 
                                      data-jenis_transaksi="<?= $po->jenis_transaksi; ?>">
                                    <?= $keterangan; ?>
                                </span>
                            </td>
                            <td>
                                <a href=" <?= base_url(); ?>admin/purchaseorder/cetakpurchaseorder/<?= $po->kode_po; ?>"
                                    target="_blank" class="btn btn-sm btn-primary"><i class="fa fa-print ml-2"
                                        style="font-size: 21px;"></i></a>
                                <a href=" <?= base_url(); ?>admin/purchaseorder/detailpurchaseorder/<?= $po->kode_po; ?>"
                                    class="btn btn-sm btn-success"><svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                        width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                                        stroke="currentColor" fill="none" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <circle cx="10" cy="10" r="7" />
                                        <line x1="7" y1="10" x2="13" y2="10" />
                                        <line x1="10" y1="7" x2="10" y2="13" />
                                        <line x1="21" y1="21" x2="15" y2="15" /></svg></a>
                            </td>
                        </tr>
                        <?php
                            $no++;
                        } ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal untuk konfirmasi update status -->
<div class="modal modal-blur fade" id="modalStatusPembayaran" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Update Status</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <p>Apakah Anda yakin ingin mengupdate status pembayaran menjadi Lunas?</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success" id="btnUpdateStatus">Lunas</button>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Variabel untuk menyimpan data transaksi yang akan diupdate
    let kode_po = '';
    let jenis_transaksi = '';

    // Handler untuk klik pada status pembayaran
    $('.status-clickable').click(function() {
        kode_po = $(this).data('kode_po');
        jenis_transaksi = $(this).data('jenis_transaksi');
        
        // Tampilkan modal hanya untuk transaksi kredit
        if (jenis_transaksi == 'kredit') {
            $('#modalStatusPembayaran').modal('show');
        }
    });

    // Handler untuk tombol update status
    $('#btnUpdateStatus').click(function() {
        // Nonaktifkan tombol untuk mencegah multiple click
        $(this).prop('disabled', true).text('Memproses...');
        
        $.ajax({
            type: 'POST',
            url: '<?= base_url(); ?>admin/purchaseorder/updatestatuspembayaran',
            data: {
                'kode_po': kode_po,
                'jenis_transaksi': jenis_transaksi
            },
            success: function(response) {
                if (response == 'success') {
                    // Refresh halaman setelah berhasil update
                    location.reload();
                } else if (response == 'invalid') {
                    alert('Hanya transaksi kredit yang bisa diupdate statusnya!');
                    $('#modalStatusPembayaran').modal('hide');
                } else {
                    alert('Gagal mengupdate status pembayaran!');
                    $('#modalStatusPembayaran').modal('hide');
                }
            },
            error: function() {
                alert('Terjadi kesalahan saat mengupdate status pembayaran!');
                $('#modalStatusPembayaran').modal('hide');
            },
            complete: function() {
                // Kembalikan tombol ke kondisi awal
                $('#btnUpdateStatus').prop('disabled', false).text('Lunas');
            }
        });
    });

    $(".hapus").click(function() {
        var href = $(this).attr("data-href");
        $("#modalhapuspurchaseorder").modal("show");
        $("#hapuspurchaseorder").attr("href", href);
    });
});
</script>