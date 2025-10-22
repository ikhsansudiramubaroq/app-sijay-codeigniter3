<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Purchase Order</title>
    <link href="<?= base_url(); ?>assets/dist/css/tabler.min.css" rel="stylesheet" />
    <style>
    body {
        font-family: 'Times New Roman', Times, serif;
    }

    .table thead th {
        border-bottom: 1px solid #000 !important;
        border-top: 1px solid #000 !important;
        vertical-align: middle;
    }

    .table tbody td {
        border: 1px solid #000 !important;
    }

    .table tfoot td {
        border: 1px solid #000 !important;
    }

    @media print {
        @page {
            margin: 0.5cm;
        }

        body {
            margin: 1.6cm;
        }
    }
    </style>
</head>

<body>
    <table class="table table-bordered table-striped">
        <tr>
            <td>
                <h2 class="text-center"><u>PURCHASE ORDER</u></h2>
                <center>
                    <h4>No. <?= $purchaseorder['kode_po']; ?></h4>
                </center>
            </td>
        </tr>
    </table>
    <br>
    <table class="table" style="width:100%">
        <tr>
            <td style="width:60%">
                <table class="table" style="width:100%">
                    <tr>
                        <td style="width:20%">Kepada Yth</td>
                        <td>:</td>
                        <td><?= $purchaseorder['nama_supplier']; ?></td>
                    </tr>
                    <tr>
                        <td>Alamat</td>
                        <td>:</td>
                        <td><?= $purchaseorder['alamat_supplier']; ?></td>
                    </tr>
                </table>
            </td>
            <td style="width:40%">
                <table class="table" style="width:100%">
                    <tr>
                        <td style="width:40%">Tanggal</td>
                        <td>:</td>
                        <td><?= DateToIndo($purchaseorder['tanggal_transaksi']); ?></td>
                    </tr>
                    <?php if ($purchaseorder['jenis_transaksi'] == "kredit") { ?>
                    <tr>
                        <td>Jatuh Tempo</td>
                        <td>:</td>
                        <td><?= DateToIndo($purchaseorder['jatuh_tempo']); ?></td>
                    </tr>
                    <?php } ?>
                </table>
            </td>
        </tr>
    </table>
    <br>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>NO</th>
                <th>KODE BARANG</th>
                <th>NAMA BARANG</th>
                <th>HARGA</th>
                <th>QTY</th>
                <th>TOTAL</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1;
            $totalpembelian = 0;
            foreach ($detail as $d) {
                $total = $d->harga * $d->qty;
                $totalpembelian += $total;
            ?>
            <tr>
                <td><?= $no; ?></td>
                <td><?= $d->kode_barang; ?></td>
                <td><?= $d->nama_barang; ?></td>
                <td align="right"><?= number_format($d->harga, '0', '', '.'); ?></td>
                <td><?= $d->qty; ?></td>
                <td align="right"><?= number_format($total, '0', '', '.'); ?></td>
            </tr>
            <?php $no++;
            } ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="5">GRAND TOTAL</th>
                <th style="text-align:right;"><?= number_format($totalpembelian, '0', '', '.'); ?></th>
            </tr>
        </tfoot>
    </table>
    <table class="table" style="width:100%">
        <tr>
            <td style="width:70%"></td>
            <td style="width:30%">
                <br>
                Hormat Kami,<br>
                <br>
                <br>
                <br>
                <u><b><?= $purchaseorder['nama_lengkap']; ?></b></u><br>
                <?= $purchaseorder['id_user']; ?>
            </td>
        </tr>
    </table>
    <script>
    window.print();
    </script>
</body>

</html>