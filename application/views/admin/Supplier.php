<h2 class="page-title">
    Data Supplier
</h2>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <a href="#" class="btn btn-success mb-3" id="tambahsupplier"><svg xmlns="http://www.w3.org/2000/svg"
                        class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <line x1="12" y1="5" x2="12" y2="19" />
                        <line x1="5" y1="12" x2="19" y2="12" /></svg> Tambah Data Supplier </a>
                <div class="mb-3 w-100"><?= $this->session->flashdata('msg'); ?></div>
                <table class="table table-striped table-bordered" id="tabelsupplier">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>KODE SUPPLIER</th>
                            <th>NAMA SUPPLIER</th>
                            <th>ALAMAT</th>
                            <th>NO HP</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($supplier as $sup) {
                        ?>
                        <tr>
                            <td><?= $no; ?></td>
                            <td><?= $sup->kode_supplier; ?></td>
                            <td><?= $sup->nama_supplier; ?></td>
                            <td><?= $sup->alamat_supplier; ?></td>
                            <td><?= $sup->telp_supplier; ?></td>
                            <td>
                                <a href="#" data-kodesupplier="<?= $sup->kode_supplier; ?>"
                                    class="btn btn-primary edit">
                                    <li class="fa fa-pencil"></li>
                                </a>
                                <a href="#"
                                    data-href="<?= base_url(); ?>admin/supplier/hapussupplier/<?= $sup->kode_supplier; ?>"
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


<!-- modal untuk tambah supplier -->
<div class="modal modal-blur fade" id="modalsupplier" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Input Data Supplier</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- load form input supplier -->
                <div id="loadforminputsupplier"></div>
            </div>
        </div>
    </div>
</div>


<!-- modal untuk edit supplier -->
<div class="modal modal-blur fade" id="modaleditsupplier" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Supplier</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- load form edit supplier -->
                <div id="loadformeditsupplier"></div>
            </div>
        </div>
    </div>
</div>


<div class="modal modal-blur fade" id="modalhapussupplier" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="modal-title">Anda Yakin ingin hapus data ini ?</div>
                <div>Jika Dihapus maka anda akan kehilangan data ini</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-link link-secondary mr-auto" data-dismiss="modal">Batal</button>
                <a href="#" class="btn btn-danger" id="hapussupplier">Ya, Hapus Data</a>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $("#tambahsupplier").click(function() {
        $("#modalsupplier").modal("show");
        $("#loadforminputsupplier").load("<?= base_url(); ?>admin/supplier/inputsupplier");
    });

    $(".edit").click(function() {
        var kodesupplier = $(this).attr("data-kodesupplier");
        $("#modaleditsupplier").modal("show");
        $("#loadformeditsupplier").load("<?= base_url(); ?>admin/supplier/editsupplier/" +
        kodesupplier);
    });

    $(".hapus").click(function() {
        var href = $(this).attr("data-href");
        $("#modalhapussupplier").modal("show");
        $("#hapussupplier").attr("href", href);
    });

    $('#tabelsupplier').DataTable();
});
</script>