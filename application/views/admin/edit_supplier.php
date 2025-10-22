<form action="<?= base_url(); ?>admin/supplier/updatesupplier" class="formsupplier" method="POST">
    <div class="mb-3 form-group">
        <input type="text" readonly value="<?= $supplier['kode_supplier']; ?>" class="form-control" name="kode_supplier"
            placeholder="Input Kode supplier">
    </div>
    <div class="mb-3 form-group">
        <input type="text" value="<?= $supplier['nama_supplier']; ?>" class="form-control" name="nama_supplier"
            placeholder="Input Nama supplier">
    </div>
    <div class="mb-3 form-group">
        <input type="text" value="<?= $supplier['alamat_supplier']; ?>" class="form-control" name="alamat_supplier"
            placeholder="Input alamat supplier">
    </div>
    <div class="mb-3 form-group">
        <input type="text" value="<?= $supplier['telp_supplier']; ?>" class="form-control" name="telp_supplier"
            placeholder="Input telp supplier">
    </div>
    <div class="mb-3 mt-2">
        <button type="submit" class="btn btn-primary w-100">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <line x1="10" y1="14" x2="21" y2="3" />
                <path d="M21 3l-6.5 18a0.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a0.55 .55 0 0 1 0 -1l18 -6.5" /></svg>
            Update</button>
    </div>
</form>

<script>
$(function() {
    $('.formsupplier').bootstrapValidator({
        fields: {
            kode_supplier: {
                message: 'Kode supplier harus diisi',
                validators: {
                    notEmpty: {
                        message: 'Kode supplier harus diisi'
                    }
                }
            },
            nama_supplier: {
                message: 'Nama supplier harus diisi',
                validators: {
                    notEmpty: {
                        message: 'Nama supplier harus diisi'
                    }
                }
            },
            alamat_supplier: {
                message: 'alamat supplier harus diisi',
                validators: {
                    notEmpty: {
                        message: 'alamat supplier harus diisi'
                    }
                }
            },
            telep_supplier: {
                message: 'telepon supplier harus diisi',
                validators: {
                    notEmpty: {
                        message: 'telepon supplier harus diisi'
                    }
                }
            },
        }
    });
});
</script>