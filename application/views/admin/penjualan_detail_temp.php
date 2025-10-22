<?php $no = 1;
$totalpenjualan = 0;
foreach ($barangtemp as $b) {
    $totalpenjualan = $totalpenjualan + $b->total;
?>
<tr>
    <td><?= $no; ?></td>
    <td><?= $b->kode_barang; ?></td>
    <td><?= $b->nama_barang; ?></td>
    <td align="right"><?= number_format($b->harga, 0, '', '.'); ?></td>
    <td><?= $b->qty; ?></td>
    <td align="right"><?= number_format($b->total, 0, '', '.'); ?></td>
    <td>
        <a href="#" class="btn btn-danger btn-sm hapus" data-kode_barang="<?= $b->kode_barang; ?>"
            data-id_user="<?= $b->id_user; ?>">
            <i class="fa fa-trash-o font ml-1" style="font-size: 21px;"></i>
        </a>
    </td>
</tr>
<?php $no++;
} ?>

<tr>
    <th colspan="5">GRAND TOTAL</th>
    <th style="text-align:right;">
        <p id="grandtotal"><?= number_format($totalpenjualan, 0, '', '.'); ?></p>
    </th>
    <th></th>
</tr>

<script>
$(function() {
    // fungsi untuk memanggil controller getdatabarangtemp
    function loaddatabarang() {
        var id_user = $("#id_user").val();
        $.ajax({
            type: 'POST',
            url: '<?= base_url(); ?>admin/penjualan/getdatabarangtemp',
            data: {
                id_user: id_user
            },
            cache: false,
            success: function(respond) {
                $("#loaddatabarang").html(respond);
            }
        });
    }

    // function load grandtotal
    function loadgrandtotal() {
        var grandtotal = $("#grandtotal").text();
        $("#totalpenjualan").text(grandtotal);
    }
    loadgrandtotal();

    // fungsi hapus penjualan
    $(".hapus").click(function() {
        var kode_barang = $(this).attr("data-kode_barang");
        var id_user = $(this).attr("data-id_user");
        $.ajax({
            type: 'POST',
            url: '<?= base_url(); ?>admin/penjualan/hapusbarangtemp',
            data: {
                kode_barang: kode_barang,
                id_user: id_user
            },
            cache: false,
            success: function(respond) {
                if (respond == 1) {
                    swal("Deleted", "Data berhasil DIhapus", "success");
                    loaddatabarang();
                }
            }
        });
    });
});
</script>