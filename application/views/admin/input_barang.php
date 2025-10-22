<form action="<?= base_url(); ?>admin/barang/simpanbarang" class="formbarang" method="POST">
    <div class="mb-3 form-group">
        <input type="text" class="form-control" name="kode_barang" placeholder="Input Kode barang">
    </div>
    <div class="mb-3 form-group">
        <input type="text" class="form-control" name="nama_barang" placeholder="Input Nama barang">
    </div>
    <div class="mb-3 form-group">
        <select name="kode_supplier" id="" class="form-select">
            <option value="">Pilih supplier</option>
            <?php foreach ($supplier as $sup) { ?>
            <option value="<?= $sup->kode_supplier; ?>"><?= $sup->nama_supplier; ?></option>
            <?php } ?>
        </select>
    </div>
    <div class="mb-3 mt-2">
        <button type="submit" class="btn btn-primary w-100">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <line x1="10" y1="14" x2="21" y2="3" />
                <path d="M21 3l-6.5 18a0.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a0.55 .55 0 0 1 0 -1l18 -6.5" /></svg>
            Simpan</button>
    </div>
</form>

<script>
$(function() {
    $('.formbarang').bootstrapValidator({
        fields: {
            kode_barang: {
                message: 'Kode barang harus diisi',
                validators: {
                    notEmpty: {
                        message: 'Kode barang harus diisi'
                    }
                }
            },
            nama_barang: {
                message: 'Nama barang harus diisi',
                validators: {
                    notEmpty: {
                        message: 'Nama barang harus diisi'
                    }
                }
            },
            alamat_barang: {
                message: 'alamat barang harus diisi',
                validators: {
                    notEmpty: {
                        message: 'alamat barang harus diisi'
                    }
                }
            },
            telp_barang: {
                message: 'No. Hp harus diisi',
                validators: {
                    notEmpty: {
                        message: 'No. Hp harus diisi'
                    }
                }
            },
        }
    });
});
</script>