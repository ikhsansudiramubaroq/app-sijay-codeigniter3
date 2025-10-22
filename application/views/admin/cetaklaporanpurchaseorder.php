<!DOCTYPE html>
<html>

<head>
    <title>Laporan Purchase Order</title>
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
                <h2 class="text-center"><u>LAPORAN PURCHASE ORDER</u></h2>
                <center>
                    <h4>PERIODE : <?= DateToIndo($dari); ?> s/d <?= DateToIndo($sampai); ?></h4>
                </center>
            </td>
        </tr>
    </table>
    <br>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>NO</th>
                <th>KODE PO</th>
                <th>TGL TRANSAKSI</th>
                <th>KODE SUPPLIER</th>
                <th>NAMA SUPPLIER</th>
                <th>JENIS TRANSAKSI</th>
                <th>JATUH TEMPO</th>
                <th>TOTAL PEMBELIAN</th>
                <th>TOTAL BAYAR</th>
                <th>SISA BAYAR</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $totalallpembelian = 0;
            $totalallbayar = 0;
            $totalallsisa = 0;
            foreach ($laporanpurchaseorder as $lp) {
                $sisabayar = $lp->totalpembelian - $lp->totalbayar;
                $totalallpembelian += $lp->totalpembelian;
                $totalallbayar += $lp->totalbayar;
                $totalallsisa += $sisabayar;
            ?>
            <tr>
                <td><?= $no; ?></td>
                <td><?= $lp->kode_po; ?></td>
                <td><?= DateToIndo($lp->tanggal_transaksi); ?></td>
                <td><?= $lp->kode_supplier; ?></td>
                <td><?= $lp->nama_supplier; ?></td>
                <td><?= strtoupper($lp->jenis_transaksi); ?></td>
                <td><?= DateToIndo($lp->jatuh_tempo); ?></td>
                <td align="right"><?= number_format($lp->totalpembelian, '0', '', '.'); ?></td>
                <td align="right"><?= number_format($lp->totalbayar, '0', '', '.'); ?></td>
                <td align="right"><?= number_format($sisabayar, '0', '', '.'); ?></td>
            </tr>
            <?php $no++;
            } ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="7">TOTAL</th>
                <th style="text-align:right;"><?= number_format($totalallpembelian, '0', '', '.'); ?></th>
                <th style="text-align:right;"><?= number_format($totalallbayar, '0', '', '.'); ?></th>
                <th style="text-align:right;"><?= number_format($totalallsisa, '0', '', '.'); ?></th>
            </tr>
        </tfoot>
    </table>
    <script>
    window.print();
    </script>
</body>

</html>