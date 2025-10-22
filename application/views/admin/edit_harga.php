<form action="<?= base_url(); ?>admin/harga_barang/updateharga" class="formharga" method="POST">
    <div class="mb-3 form-group">
        <input type="text" readonly value="<?= $harga['kode_harga']; ?>" class="form-control" name="kode_harga"
            placeholder="Input Kode Harga">
    </div>
    <div class="mb-3 form-group">
        <select readonly disabled name="kode_barang" id="" class="form-select">
            <option value="">Pilih Nama Barang</option>
            <?php foreach ($barang as $br) {  ?>
            <option <?php if ($harga['kode_barang'] == $br->kode_barang) {
                            echo "selected";
                        } ?> value="<?= $br->kode_barang; ?>"><?= $br->kode_barang . " - " . $br->nama_barang; ?>
            </option>
            <?php } ?>
        </select>
    </div>
    <div class="mb-3 form-group">
        <input type="text" value="<?= $harga['harga']; ?>" class="form-control" name="harga"
            placeholder="Input harga barang">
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
    $('.formharga').bootstrapValidator({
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
            harga: {
                message: 'Harga barang harus diisi',
                validators: {
                    notEmpty: {
                        message: 'Harga barang harus diisi'
                    }
                }
            },
        }
    });
});
</script>