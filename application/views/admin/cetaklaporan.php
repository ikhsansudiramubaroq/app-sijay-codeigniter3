<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Laporan Penjualan CV. SALAMINA JAYA</title>
    <style>
    body {
        font-family: Tahoma;
    }

    table,
    th,
    td {
        border-collapse: collapse;
        border: 2px solid black;
    }

    table,
    th,
    td {
        padding: 7px;
    }

    th {
        font-size: 14px;
        background-color: #2972ba;
        color: white;
    }

    h3 {
        margin-top: -10px;
        text-align: center;
    }
    </style>
</head>

<body>
    <h3>
        LAPORAN PENJUALAN
    </h3>
    <h3>CV. SALAMINA JAYA</h3>
    <h3>TAHUN 2023</h3>
    <br>
    <br>
    <table align="center">
        <tr>
            <th>NO</th>
            <th>KODE TRANSAKSI</th>
            <th>TANGGAL TRANSAKSI</th>
            <th>KODE CUSTOMER</th>
            <th>NAMA CUSTOMER</th>
            <th>ALAMAT CUSTOMER</th>
            <th>JENIS TRANSAKSI</th>
            <th>JATUH TEMPO</th>
            <th>TOTAL PENJUALAN</th>
            <th>KETERANGAN</th>
            <th>ADMIN</th>
        </tr>

        <?php
        $totalpenjualan = 0;
        $no = 1;
        foreach ($laporanpenjualan as $l) {
            $totalpenjualan += $l->totalpenjualan;
            $sisabayar = $l->totalpenjualan - $l->totalbayar;
            if ($sisabayar != 0) {
                $keterangan = "Belum Lunas";
            } else {
                $keterangan = "Lunas";
            }
        ?>

        <tr>
            <td><?= $no; ?></td>
            <td><?= $l->kode_transaksi; ?></td>
            <td><?= $l->tanggal_transaksi; ?></td>
            <td><?= $l->kode_customer; ?></td>
            <td><?= $l->nama_customer; ?></td>
            <td><?= $l->alamat_customer; ?></td>
            <td><?= $l->jenis_transaksi; ?></td>
            <td><?= $l->jatuh_tempo; ?></td>
            <td>Rp. <?= number_format($l->totalpenjualan, '0', '', '.'); ?></td>
            <td><?= $keterangan; ?></td>
            <td><?= $l->nama_lengkap; ?></td>
        </tr>


        <?php
            $no++;
        } ?>

        <tr>
            <td colspan="8">TOTAL</td>
            <td align="center" colspan="3"><b>Rp. <?= number_format($totalpenjualan, '0', '', '.'); ?></b></td>
        </tr>

    </table>
</body>

</html>