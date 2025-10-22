<h2 class="page-title">
    Data Customer
</h2>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <a href="#" class="btn btn-success mb-3" id="tambahcustomer"><svg xmlns="http://www.w3.org/2000/svg"
                        class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <line x1="12" y1="5" x2="12" y2="19" />
                        <line x1="5" y1="12" x2="19" y2="12" /></svg> Tambah Data Customer </a>
                <div class="mb-3 w-100"><?= $this->session->flashdata('msg'); ?></div>
                <table class="table table-striped table-bordered" id="tabelcustomer">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>KODE CUSTOMER</th>
                            <th>NAMA CUSTOMER</th>
                            <th>ALAMAT</th>
                            <th>NO HP</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($customer as $cst) {
                        ?>
                        <tr>
                            <td><?= $no; ?></td>
                            <td><?= $cst->kode_customer; ?></td>
                            <td><?= $cst->nama_customer; ?></td>
                            <td><?= $cst->alamat_customer; ?></td>
                            <td><?= $cst->telp_customer; ?></td>
                            <td>
                                <a href="#" data-kodecustomer="<?= $cst->kode_customer; ?>"
                                    class="btn btn-primary edit">
                                    <li class="fa fa-pencil"></li>
                                </a>
                                <a href="#"
                                    data-href="<?= base_url(); ?>admin/customer/hapuscustomer/<?= $cst->kode_customer; ?>"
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


<!-- modal untuk tambah customer -->
<div class="modal modal-blur fade" id="modalcustomer" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Input Data Customer</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- load form input customer -->
                <div id="loadforminputcustomer"></div>
            </div>
        </div>
    </div>
</div>


<!-- modal untuk edit customer -->
<div class="modal modal-blur fade" id="modaleditcustomer" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit customer</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- load form edit customer -->
                <div id="loadformeditcustomer"></div>
            </div>
        </div>
    </div>
</div>


<div class="modal modal-blur fade" id="modalhapuscustomer" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="modal-title">Anda Yakin ingin hapus data ini ?</div>
                <div>Jika Dihapus maka anda akan kehilangan data ini</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-link link-secondary mr-auto" data-dismiss="modal">Batal</button>
                <a href="#" class="btn btn-danger" id="hapuscustomer">Ya, Hapus Data</a>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $("#tambahcustomer").click(function() {
        $("#modalcustomer").modal("show");
        $("#loadforminputcustomer").load("<?= base_url(); ?>admin/customer/inputcustomer");
    });

    $(".edit").click(function() {
        var kodecustomer = $(this).attr("data-kodecustomer");
        $("#modaleditcustomer").modal("show");
        $("#loadformeditcustomer").load("<?= base_url(); ?>admin/customer/editcustomer/" +
            kodecustomer);
    });

    $(".hapus").click(function() {
        var href = $(this).attr("data-href");
        $("#modalhapuscustomer").modal("show");
        $("#hapuscustomer").attr("href", href);
    });

    $('#tabelcustomer').DataTable();
});
</script>