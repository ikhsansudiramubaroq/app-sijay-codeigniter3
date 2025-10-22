-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 22, 2025 at 04:57 PM
-- Server version: 10.4.21-MariaDB
-- PHP Version: 7.3.31

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sijay`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `kode_barang` char(6) NOT NULL,
  `nama_barang` varchar(40) NOT NULL,
  `kode_supplier` char(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`kode_barang`, `nama_barang`, `kode_supplier`) VALUES
('BRG001', 'KARET', 'SUP003'),
('BRG002', 'TA LEMBAR', 'SUP003'),
('BRG004', 'EPDM', 'SUP003'),
('BRG005', 'SEPATU', 'SUP002');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `kode_customer` char(6) NOT NULL,
  `nama_customer` varchar(150) NOT NULL,
  `alamat_customer` varchar(200) NOT NULL,
  `telp_customer` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`kode_customer`, `nama_customer`, `alamat_customer`, `telp_customer`) VALUES
('CST001', 'PT.AFTECH', 'TANGERANG', '08366172'),
('CST002', 'GRACIA RUBBER INDUSTRY', 'BOGOR', '08812812');

-- --------------------------------------------------------

--
-- Table structure for table `harga_barang`
--

CREATE TABLE `harga_barang` (
  `kode_harga` char(8) NOT NULL,
  `kode_barang` char(6) NOT NULL,
  `harga` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `harga_barang`
--

INSERT INTO `harga_barang` (`kode_harga`, `kode_barang`, `harga`) VALUES
('HRBRG001', 'BRG001', 20000),
('HRBRG002', 'BRG002', 10000),
('HRBRG003', 'BRG003', 12000),
('HRBRG004', 'BRG004', 50000),
('HRBRG005', 'BRG005', 25000);

-- --------------------------------------------------------

--
-- Table structure for table `historibayar`
--

CREATE TABLE `historibayar` (
  `nobukti` varchar(14) NOT NULL,
  `kode_transaksi` varchar(13) NOT NULL,
  `tglbayar` date NOT NULL,
  `bayar` int(11) NOT NULL,
  `id_user` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `historibayar`
--

INSERT INTO `historibayar` (`nobukti`, `kode_transaksi`, `tglbayar`, `bayar`, `id_user`) VALUES
('2000001', 'SJ06230012', '2023-06-21', 50000000, 1),
('4000001', 'SJ06230014', '2023-06-21', 54120000, 1),
('5000001', 'SJ06230015', '2023-06-22', 13000000, 1),
('6000001', 'SJ06230016', '2023-06-22', 2500000, 1),
('1000001', 'SJ10250001', '2025-10-21', 50000000, 1),
('2000001', 'SJ10250002', '2025-10-21', 51000000, 1),
('3000001', 'SJ10250003', '2025-10-21', 20000000, 1),
('4000001', 'SJ10250004', '2025-10-21', 0, 1),
('3000001', 'SJ06230013', '2025-10-21', 5000000, 1),
('3000001', 'SJ06230013', '2025-10-21', 5000000, 1),
('3000001', 'SJ06230013', '2025-10-21', 5000000, 1),
('3000001', 'SJ06230013', '2025-10-21', 5000000, 1),
('3000001', 'SJ06230013', '2025-10-21', 5000000, 1),
('3000001', 'SJ06230013', '2025-10-21', 5000000, 1),
('3000001', 'SJ06230013', '2025-10-21', 5000000, 1),
('6000001', 'SJ10250006', '2025-10-21', 50000000, 1),
('6000001', 'SJ10250006', '2025-10-21', 50000000, 1),
('6000001', 'SJ10250006', '2025-10-21', 50000000, 1),
('6000001', 'SJ10250006', '2025-10-21', 50000000, 1),
('6000001', 'SJ10250006', '2025-10-21', 50000000, 1),
('3000001', 'SJ06230013', '2025-10-21', 5000000, 1),
('7000001', 'SJ10250007', '2025-10-21', 50000000, 1),
('6000001', 'SJ10250006', '2025-10-21', 50000000, 1),
('6000001', 'SJ10250006', '2025-10-21', 50000000, 1),
('3000001', 'SJ06230013', '2025-10-21', 5000000, 1),
('3000001', 'SJ06230013', '2025-10-21', 5000000, 1),
('3000001', 'SJ06230013', '2025-10-21', 5000000, 1),
('6000001', 'SJ10250006', '2025-10-21', 50000000, 1),
('6000001', 'SJ10250006', '2025-10-21', 50000000, 1),
('8000001', 'SJ10250008', '2025-10-21', 50000000, 1);

-- --------------------------------------------------------

--
-- Table structure for table `historipembayaran`
--

CREATE TABLE `historipembayaran` (
  `nobukti` varchar(14) NOT NULL,
  `kode_po` varchar(20) NOT NULL,
  `tglbayar` date NOT NULL,
  `bayar` int(11) NOT NULL,
  `id_user` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `historipembayaran`
--

INSERT INTO `historipembayaran` (`nobukti`, `kode_po`, `tglbayar`, `bayar`, `id_user`) VALUES
('2000001', 'SJPO10250002', '2025-10-21', 10000000, 1);

-- --------------------------------------------------------

--
-- Table structure for table `penjualan`
--

CREATE TABLE `penjualan` (
  `kode_transaksi` varchar(13) NOT NULL,
  `tanggal_transaksi` date NOT NULL,
  `kode_customer` char(6) NOT NULL,
  `jenis_transaksi` varchar(6) NOT NULL,
  `jatuh_tempo` date NOT NULL,
  `id_user` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `penjualan`
--

INSERT INTO `penjualan` (`kode_transaksi`, `tanggal_transaksi`, `kode_customer`, `jenis_transaksi`, `jatuh_tempo`, `id_user`) VALUES
('SJ06230012', '2023-06-21', 'CST002', 'tunai', '2023-07-21', 1),
('SJ06230013', '2023-06-21', 'CST002', 'kredit', '2023-07-21', 1),
('SJ06230014', '2023-06-21', 'CST001', 'tunai', '2023-07-21', 1),
('SJ06230015', '2023-06-22', 'CST002', 'tunai', '2023-07-22', 1),
('SJ06230016', '2023-06-22', 'CST001', 'tunai', '2023-07-22', 1),
('SJ10250001', '2025-10-21', 'CST001', 'tunai', '2025-11-21', 1),
('SJ10250002', '2025-10-21', 'CST002', 'tunai', '2025-11-21', 1),
('SJ10250003', '2025-10-21', 'CST002', 'tunai', '2025-11-21', 1),
('SJ10250004', '2025-10-21', 'CST002', 'tunai', '2025-11-21', 1),
('SJ10250005', '2025-10-21', 'CST001', 'kredit', '2025-11-21', 1),
('SJ10250006', '2025-10-21', 'CST001', 'kredit', '2025-11-21', 1),
('SJ10250007', '2025-10-21', 'CST001', 'tunai', '2025-11-21', 1),
('SJ10250008', '2025-10-21', 'CST002', 'kredit', '2025-11-21', 1);

-- --------------------------------------------------------

--
-- Table structure for table `penjualan_detail`
--

CREATE TABLE `penjualan_detail` (
  `kode_transaksi` varchar(13) NOT NULL,
  `kode_barang` char(6) NOT NULL,
  `harga` int(11) NOT NULL,
  `qty` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `penjualan_detail`
--

INSERT INTO `penjualan_detail` (`kode_transaksi`, `kode_barang`, `harga`, `qty`) VALUES
('SJ06230012', 'BRG005', 50000, 1000),
('SJ06230013', 'BRG005', 50000, 100),
('SJ06230014', 'BRG005', 50000, 1000),
('SJ06230014', 'BRG004', 40000, 100),
('SJ06230014', 'BRG003', 12000, 10),
('SJ06230015', 'BRG005', 50000, 100),
('SJ06230015', 'BRG004', 40000, 200),
('SJ06230016', 'BRG005', 25000, 100),
('SJ10250001', 'BRG004', 50000, 1000),
('SJ10250002', 'BRG002', 10000, 100),
('SJ10250002', 'BRG004', 50000, 1000),
('SJ10250003', 'BRG001', 20000, 1000),
('SJ10250006', 'BRG004', 50000, 1000),
('SJ10250007', 'BRG004', 50000, 1000),
('SJ10250008', 'BRG004', 50000, 1000);

-- --------------------------------------------------------

--
-- Table structure for table `penjualan_detail_temp`
--

CREATE TABLE `penjualan_detail_temp` (
  `kode_barang` char(6) NOT NULL,
  `harga` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `id_user` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `purchase_detail`
--

CREATE TABLE `purchase_detail` (
  `kode_po` varchar(20) NOT NULL,
  `kode_barang` char(6) NOT NULL,
  `harga` int(11) NOT NULL,
  `qty` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `purchase_detail`
--

INSERT INTO `purchase_detail` (`kode_po`, `kode_barang`, `harga`, `qty`) VALUES
('SJPO10250001', 'BRG001', 20000, 1000),
('SJPO10250002', 'BRG002', 10000, 1000);

-- --------------------------------------------------------

--
-- Table structure for table `purchase_detail_temp`
--

CREATE TABLE `purchase_detail_temp` (
  `kode_barang` char(6) NOT NULL,
  `harga` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `id_user` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `purchase_order`
--

CREATE TABLE `purchase_order` (
  `kode_po` varchar(20) NOT NULL,
  `tanggal_transaksi` date NOT NULL,
  `kode_supplier` char(6) NOT NULL,
  `jenis_transaksi` varchar(6) NOT NULL,
  `jatuh_tempo` date NOT NULL,
  `id_user` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `purchase_order`
--

INSERT INTO `purchase_order` (`kode_po`, `tanggal_transaksi`, `kode_supplier`, `jenis_transaksi`, `jatuh_tempo`, `id_user`) VALUES
('SJPO10250001', '2025-10-21', '', '', '2025-11-21', 1),
('SJPO10250002', '2025-10-21', 'SUP003', 'tunai', '2025-11-21', 1);

-- --------------------------------------------------------

--
-- Table structure for table `supplier`
--

CREATE TABLE `supplier` (
  `kode_supplier` char(6) NOT NULL,
  `nama_supplier` varchar(80) NOT NULL,
  `alamat_supplier` varchar(200) NOT NULL,
  `telp_supplier` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `supplier`
--

INSERT INTO `supplier` (`kode_supplier`, `nama_supplier`, `alamat_supplier`, `telp_supplier`) VALUES
('SUP002', 'GUNDALING', 'BOGOR', '0881223232'),
('SUP003', 'SEKAWAN', 'TANGERANG', '081992912');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `nama_lengkap` varchar(30) NOT NULL,
  `username` varchar(25) NOT NULL,
  `password` varchar(25) NOT NULL,
  `hak_akses` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `nama_lengkap`, `username`, `password`, `hak_akses`) VALUES
(1, 'ikhsan sudira', 'admin', 'admin', 'admin');

-- --------------------------------------------------------

--
-- Stand-in structure for view `view_totalbayar`
-- (See below for the actual view)
--
CREATE TABLE `view_totalbayar` (
`kode_transaksi` varchar(13)
,`totalbayar` decimal(64,0)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `view_totalbayarpembelian`
-- (See below for the actual view)
--
CREATE TABLE `view_totalbayarpembelian` (
`kode_po` varchar(20)
,`totalbayarpembelian` decimal(32,0)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `view_totalpembelian`
-- (See below for the actual view)
--
CREATE TABLE `view_totalpembelian` (
`kode_po` varchar(20)
,`totalpembelian` decimal(42,0)
);

-- --------------------------------------------------------

--
-- Table structure for table `view_totalpenjualan`
--

CREATE TABLE `view_totalpenjualan` (
  `kode_transaksi` varchar(13) DEFAULT NULL,
  `totalpenjualan` decimal(42,0) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Structure for view `view_totalbayar`
--
DROP TABLE IF EXISTS `view_totalbayar`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_totalbayar`  AS SELECT `view_totalpenjualan`.`kode_transaksi` AS `kode_transaksi`, sum(`view_totalpenjualan`.`totalpenjualan`) AS `totalbayar` FROM `view_totalpenjualan` GROUP BY `view_totalpenjualan`.`kode_transaksi` ;

-- --------------------------------------------------------

--
-- Structure for view `view_totalbayarpembelian`
--
DROP TABLE IF EXISTS `view_totalbayarpembelian`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_totalbayarpembelian`  AS SELECT `historipembayaran`.`kode_po` AS `kode_po`, sum(`historipembayaran`.`bayar`) AS `totalbayarpembelian` FROM `historipembayaran` GROUP BY `historipembayaran`.`kode_po` ;

-- --------------------------------------------------------

--
-- Structure for view `view_totalpembelian`
--
DROP TABLE IF EXISTS `view_totalpembelian`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_totalpembelian`  AS SELECT `purchase_detail`.`kode_po` AS `kode_po`, sum(`purchase_detail`.`harga` * `purchase_detail`.`qty`) AS `totalpembelian` FROM `purchase_detail` GROUP BY `purchase_detail`.`kode_po` ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `historipembayaran`
--
ALTER TABLE `historipembayaran`
  ADD PRIMARY KEY (`nobukti`);

--
-- Indexes for table `purchase_order`
--
ALTER TABLE `purchase_order`
  ADD PRIMARY KEY (`kode_po`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
