<style>
table {
    font-family: Arial;
}
</style>
<center>
    <h2 style="font-family:Arial;">SURAT PENAGIHAN</h2>
    <h3 style="font-family:Arial; margin-top:-15px;">CV. SALAMINA JAYA</h3>
    <table style="width: 100%;">
        <tr>
            <td>
                <table border="0">
                    <tr>
                        <td>Kode Transaksi</td>
                        <td>:</td>
                        <td><?= $penjualan['kode_transaksi']; ?></td>
                    </tr>
                    <tr>
                        <td>Tanggal Pemesanan</td>
                        <td>:</td>
                        <td><?= $penjualan['tanggal_transaksi']; ?></td>
                    </tr>
                    <tr>
                        <td>Jatuh Tempo</td>
                        <td>:</td>
                        <td><?= $penjualan['jatuh_tempo']; ?></td>
                    </tr>
                </table>
            </td>
            <td style="width:30%;"></td>
            <td>
                <table border="0">
                    <tr>
                        <td>Kode Customer</td>
                        <td>:</td>
                        <td><?= $penjualan['kode_customer']; ?></td>
                    </tr>
                    <tr>
                        <td>Nama Customer</td>
                        <td>:</td>
                        <td><?= $penjualan['nama_customer']; ?></td>
                    </tr>
                    <tr>
                        <td>Alamat Customer</td>
                        <td>:</td>
                        <td><?= $penjualan['alamat_customer']; ?></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
    <br>
    <br>
    <table style="width:100%; border-collapse:collapse;" border="1">
        <tr style="font-weight:bold; text-align:center;">
            <td>NO</td>
            <td>KODE BARANG</td>
            <td>NAMA BARANG</td>
            <td>HARGA</td>
            <td>QTY</td>
            <td>SUBTOTAL</td>
        </tr>
        <?php $no = 1;
        $total = 0;
        foreach ($detail as $d) {
            $total_harga = $d->qty * $d->harga;
            $total = $total + $total_harga;
        ?>
        <tr>
            <td align="center"><?= $no++; ?></td>
            <td align="center"><?= $d->kode_barang; ?></td>
            <td align="center"><?= $d->nama_barang; ?></td>
            <td align="right">Rp. <?= number_format($d->harga, '0', '', '.'); ?></td>
            <td align="center"><?= $d->qty; ?></td>
            <td align="right">Rp. <?= number_format($total_harga, '0', '', '.'); ?></td>
        </tr>
        <?php } ?>
        <tr style="font-weight: bold; font-size:16;">
            <td colspan="5" align="center">TOTAL</td>
            <td align="right">Rp. <?= number_format($total, '0', '', '.'); ?></td>
        </tr>
    </table>
</center>