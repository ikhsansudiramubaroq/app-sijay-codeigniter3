<?php $no = 1;
$totalpembelian = 0;
foreach ($barangtemp as $bt) {
    $total = $bt->harga * $bt->qty;
    $totalpembelian = $totalpembelian + $total;
?>
<tr>
    <td><?= $no; ?></td>
    <td><?= $bt->kode_barang; ?></td>
    <td><?= $bt->nama_barang; ?></td>
    <td align="right"><?= number_format($bt->harga, '0', '', '.'); ?></td>
    <td><?= $bt->qty; ?></td>
    <td align="right"><?= number_format($total, '0', '', '.'); ?></td>
    <td>
        <a href="#" class="btn btn-danger btn-sm hapus" data-kode_barang="<?= $bt->kode_barang; ?>"
            data-id_user="<?= $bt->id_user; ?>">
            <i class="fa fa-trash-o font ml-1" style="font-size: 21px;"></i>
        </a>
    </td>
</tr>
<?php $no++;
} ?>

<tr>
    <th colspan="5">TOTAL PEMBELIAN</th>
    <th style="text-align:right;">
        <p id="totalpembelian"><?= number_format($totalpembelian, '0', '', '.'); ?></p>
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
            url: '<?= base_url(); ?>admin/purchaseorder/getdatabarangtemp',
            data: {
                id_user: id_user
            },
            cache: false,
            success: function(respond) {
                $("#loaddatabarang").html(respond);
            }
        });
    }

    // function load total pembelian
    function loadtotalpembelian() {
        var totalpembelian = $("#totalpembelian").text();
        $("#totalpenjualan").text(totalpembelian);
    }
    loadtotalpembelian();

    // fungsi hapus barang temp
    $(".hapus").click(function() {
        var kode_barang = $(this).attr("data-kode_barang");
        var id_user = $(this).attr("data-id_user");
        $.ajax({
            type: 'POST',
            url: '<?= base_url(); ?>admin/purchaseorder/hapusbarangtemp',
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