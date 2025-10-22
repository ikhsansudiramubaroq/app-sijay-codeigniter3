<h2 class="page-title">
    Data Transaksi Penjualan
</h2>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <a href="<?= base_url() ?>admin/penjualan/inputpenjualan" class="btn btn-success mb-3"><svg
                        xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                        stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <line x1="12" y1="5" x2="12" y2="19" />
                        <line x1="5" y1="12" x2="19" y2="12" /></svg> Tambah Transaksi </a>
                <div class="mb-3 w-100"><?= $this->session->flashdata('msg'); ?></div>
                <table class="table table-striped table-bordered" id="tabelbarang">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>Kode Transaksi</th>
                            <th>Tanggal</th>
                            <th>Kode Customer</th>
                            <th>Nama customer</th>
                            <th>jenis transaksi</th>
                            <th>jatuh tempo</th>
                            <th>Total penjualan</th>
                            <th>Keterangan</th>
                            <th>aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        $no = 1;
                        foreach ($penjualan as $p) {
                            // For cash transactions, always mark as "Lunas"
                            if ($p->jenis_transaksi == 'tunai') {
                                $keterangan = "Lunas";
                                $tempo = $p->tanggal_transaksi;
                                $warna = "bg-green";
                                $statusClass = '';
                            } else {
                                // For credit transactions, check if paid
                                $sisabayar = $p->totalpenjualan - $p->totalbayar;
                                if ($sisabayar > 0) {
                                    $keterangan = "Belum Lunas";
                                    $tempo = $p->jatuh_tempo;
                                    $warna = "bg-red";
                                    $statusClass = 'status-clickable';
                                } else {
                                    $keterangan = "Lunas";
                                    $tempo = $p->tanggal_transaksi;
                                    $warna = "bg-green";
                                    $statusClass = '';
                                }
                            }
                        ?>
                        <tr>
                            <td><?= $no; ?></td>
                            <td><?= $p->kode_transaksi; ?></td>
                            <td><?= $p->tanggal_transaksi; ?></td>
                            <td><?= $p->kode_customer; ?></td>
                            <td><?= $p->nama_customer; ?></td>
                            <td><?= $p->jenis_transaksi; ?></td>
                            <td><?= $tempo; ?></td>
                            <td align="right"><b>Rp. <?= number_format($p->totalpenjualan, '0', '', '.'); ?></td>
                            <td>
                                <span class="badge <?= $warna; ?> <?= $statusClass; ?>" 
                                      data-kode_transaksi="<?= $p->kode_transaksi; ?>" 
                                      data-jenis_transaksi="<?= $p->jenis_transaksi; ?>">
                                    <?= $keterangan; ?>
                                </span>
                            </td>
                            <td>
                                <a href=" <?= base_url(); ?>admin/penjualan/cetakpenjualan/<?= $p->kode_transaksi; ?>"
                                    target="_blank" class="btn btn-sm btn-primary"><i class="fa fa-print ml-2"
                                        style="font-size: 21px;"></i></a>
                                <a href=" <?= base_url(); ?>admin/penjualan/detailpenjualan/<?= $p->kode_transaksi; ?>"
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
    let kode_transaksi = '';
    let jenis_transaksi = '';

    // Handler untuk klik pada status pembayaran
    $('.status-clickable').click(function() {
        kode_transaksi = $(this).data('kode_transaksi');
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
            url: '<?= base_url(); ?>admin/penjualan/updatestatuspembayaran',
            data: {
                'kode_transaksi': kode_transaksi,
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
        $("#modalhapuspenjualan").modal("show");
        $("#hapuspenjualan").attr("href", href);
    });
});
</script>