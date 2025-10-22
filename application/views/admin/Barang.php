<h2 class="page-title">
    Data Barang
</h2>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <a href="#" class="btn btn-success mb-3" id="tambahbarang"><svg xmlns="http://www.w3.org/2000/svg"
                        class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <line x1="12" y1="5" x2="12" y2="19" />
                        <line x1="5" y1="12" x2="19" y2="12" /></svg> Tambah Data barang </a>
                <div class="mb-3 w-100"><?= $this->session->flashdata('msg'); ?></div>
                <table class="table table-striped table-bordered" id="tabelbarang">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>KODE BARANG</th>
                            <th>NAMA BARANG</th>
                            <th>KODE SUPPLIER</th>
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
                            <td><?= $brg->nama_supplier; ?></td>
                            <td>
                                <a href="#" data-kodebarang="<?= $brg->kode_barang; ?>" class="btn btn-primary edit">
                                    <li class="fa fa-pencil"></li>
                                </a>
                                <a href="#"
                                    data-href="<?= base_url(); ?>admin/barang/hapusbarang/<?= $brg->kode_barang; ?>"
                                    class="btn btn-danger hapus">
                                    <li class="fa fa-trash"></li>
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


<!-- modal untuk tambah barang -->
<div class="modal modal-blur fade" id="modalbarang" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Input Data barang</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- load form input barang -->
                <div id="loadforminputbarang"></div>
            </div>
        </div>
    </div>
</div>


<!-- modal untuk edit barang -->
<div class="modal modal-blur fade" id="modaleditbarang" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Barang</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- load form edit barang -->
                <div id="loadformeditbarang"></div>
            </div>
        </div>
    </div>
</div>


<div class="modal modal-blur fade" id="modalhapusbarang" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="modal-title">Anda Yakin ingin hapus data ini ?</div>
                <div>Jika Dihapus maka anda akan kehilangan data ini</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-link link-secondary mr-auto" data-dismiss="modal">Batal</button>
                <a href="#" class="btn btn-danger" id="hapusbarang">Ya, Hapus Data</a>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $("#tambahbarang").click(function() {
        $("#modalbarang").modal("show");
        $("#loadforminputbarang").load("<?= base_url(); ?>admin/barang/inputbarang");
    });

    $(".edit").click(function() {
        var kodebarang = $(this).attr("data-kodebarang");
        $("#modaleditbarang").modal("show");
        $("#loadformeditbarang").load("<?= base_url(); ?>admin/barang/editbarang/" + kodebarang);
    });

    $(".hapus").click(function() {
        var href = $(this).attr("data-href");
        $("#modalhapusbarang").modal("show");
        $("#hapusbarang").attr("href", href);
    });

    $('#tabelbarang').DataTable();
});
</script>