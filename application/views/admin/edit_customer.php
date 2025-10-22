<form action="<?= base_url(); ?>admin/customer/updatecustomer" class="formcustomer" method="POST">
    <div class="mb-3 form-group">
        <input type="text" readonly value="<?= $customer['kode_customer']; ?>" class="form-control" name="kode_customer"
            placeholder="Input Kode customer">
    </div>
    <div class="mb-3 form-group">
        <input type="text" value="<?= $customer['nama_customer']; ?>" class="form-control" name="nama_customer"
            placeholder="Input Nama customer">
    </div>
    <div class="mb-3 form-group">
        <input type="text" value="<?= $customer['alamat_customer']; ?>" class="form-control" name="alamat_customer"
            placeholder="Input alamat customer">
    </div>
    <div class="mb-3 form-group">
        <input type="text" value="<?= $customer['telp_customer']; ?>" class="form-control" name="telp_customer"
            placeholder="Input telp customer">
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
    $('.formcustomer').bootstrapValidator({
        fields: {
            kode_customer: {
                message: 'Kode customer harus diisi',
                validators: {
                    notEmpty: {
                        message: 'Kode customer harus diisi'
                    }
                }
            },
            nama_customer: {
                message: 'Nama customer harus diisi',
                validators: {
                    notEmpty: {
                        message: 'Nama customer harus diisi'
                    }
                }
            },
            alamat_customer: {
                message: 'alamat customer harus diisi',
                validators: {
                    notEmpty: {
                        message: 'alamat customer harus diisi'
                    }
                }
            },
            telep_customer: {
                message: 'telepon customer harus diisi',
                validators: {
                    notEmpty: {
                        message: 'telepon customer harus diisi'
                    }
                }
            },
        }
    });
});
</script>