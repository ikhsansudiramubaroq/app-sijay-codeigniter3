<form action="<?= base_url(); ?>admin/harga_barang/simpanharga" class="formharga" method="POST">
    <div class="mb-3 form-group">
        <input type="text" readonly class="form-control" id="kode_harga" name="kode_harga"
            placeholder="Input Kode Harga">
    </div>
    <div class="mb-3 form-group">
        <select name="kode_barang" id="kode_barang" class="form-select">
            <option value="">Pilih Barang</option>
            <?php foreach ($barang as $br) { ?>
            <option value="<?= $br->kode_barang; ?>"><?= $br->kode_barang . " - " . $br->nama_barang; ?></option>
            <?php } ?>
        </select>
    </div>
    <div class="mb-3 form-group">
        <input type="text" class="form-control" id="harga" name=" harga" placeholder="Input Harga Barang">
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
            kode_harga: {
                message: 'Kode harga harus diisi',
                validators: {
                    notEmpty: {
                        message: 'Kode harga harus diisi'
                    }
                }
            },
            kode_barang: {
                message: 'kode barang harus diisi',
                validators: {
                    notEmpty: {
                        message: 'kode barang harus diisi'
                    }
                }
            },
            harga: {
                message: 'harga barang harus diisi',
                validators: {
                    notEmpty: {
                        message: 'harga barang harus diisi'
                    }
                }
            },
        }
    });

    function loadkodeharga() {
        var kode_barang = $("#kode_barang").val();
        var kode_harga = 'HR' + kode_barang;
        $("#kode_harga").val(kode_harga);
    }

    $("#kode_barang").change(function() {
        loadkodeharga();
    });
});
</script>