-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 30, 2023 at 06:08 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `inventory`
--

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `kategori` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `kategori`) VALUES
(5, 'IC'),
(6, 'Transistor'),
(7, 'Kapasitor');

-- --------------------------------------------------------

--
-- Table structure for table `master_part`
--

CREATE TABLE `master_part` (
  `kode_part` varchar(100) NOT NULL,
  `no_rak` varchar(15) NOT NULL,
  `deskripsi` varchar(100) NOT NULL,
  `kategori` varchar(20) NOT NULL,
  `qty` int(11) NOT NULL,
  `satuan` varchar(20) NOT NULL,
  `harga` int(11) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `id_satuan` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `master_part`
--

INSERT INTO `master_part` (`kode_part`, `no_rak`, `deskripsi`, `kategori`, `qty`, `satuan`, `harga`, `id_kategori`, `id_satuan`) VALUES
('AA-000431-00A', 'A1', 'IC KA431AZTA', 'IC', 5, 'EA (Each)', 10000, 5, 5),
('AA-002050-00A', 'A2', 'IC TDA 2050V', 'IC', 20, 'EA (Each)', 10000, 5, 5);

-- --------------------------------------------------------

--
-- Table structure for table `part_keluar`
--

CREATE TABLE `part_keluar` (
  `id_transaksi` varchar(100) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nama_pengirim` varchar(50) NOT NULL,
  `tanggal_keluar` date NOT NULL,
  `kode_part` varchar(100) NOT NULL,
  `deskripsi` varchar(100) NOT NULL,
  `qty` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `part_keluar`
--

INSERT INTO `part_keluar` (`id_transaksi`, `id_user`, `nama_pengirim`, `tanggal_keluar`, `kode_part`, `deskripsi`, `qty`) VALUES
('PSN-04-10-23-000-1', 34, 'Indra Fradifa', '2023-10-04', 'AA-000431-00A', 'IC KA431AZTA', 5),
('PSN-04-10-23-000-3', 34, 'Indra Fradifa', '2023-10-25', 'AA-000431-00A', 'IC KA431AZTA', 5);

--
-- Triggers `part_keluar`
--
DELIMITER $$
CREATE TRIGGER `part_keluar` AFTER INSERT ON `part_keluar` FOR EACH ROW BEGIN
	UPDATE master_part SET qty = qty-new.qty
    WHERE kode_part=new.kode_part;
    END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `part_masuk`
--

CREATE TABLE `part_masuk` (
  `id_transaksi` varchar(100) NOT NULL,
  `tanggal_masuk` date NOT NULL,
  `kode_part` varchar(100) NOT NULL,
  `deskripsi` varchar(100) NOT NULL,
  `harga` int(11) NOT NULL,
  `qty` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `part_masuk`
--

INSERT INTO `part_masuk` (`id_transaksi`, `tanggal_masuk`, `kode_part`, `deskripsi`, `harga`, `qty`) VALUES
('MSK-04-10-23-000-1', '2023-10-04', 'AA-000431-00A', 'IC KA431AZTA', 10000, 5),
('MSK-04-10-23-000-2', '2023-10-04', 'AA-002050-00A', 'IC TDA 2050V', 10000, 5);

--
-- Triggers `part_masuk`
--
DELIMITER $$
CREATE TRIGGER `part_masuk` AFTER INSERT ON `part_masuk` FOR EACH ROW BEGIN
	UPDATE master_part SET qty = qty+new.qty
    WHERE kode_part=new.kode_part;
    END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `pemesanan`
--

CREATE TABLE `pemesanan` (
  `id_transaksi` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `id_user` int(11) NOT NULL,
  `nama_pemesan` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `tanggal_masuk` date NOT NULL,
  `kode_part` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `deskripsi` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `harga` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `status` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pemesanan`
--

INSERT INTO `pemesanan` (`id_transaksi`, `id_user`, `nama_pemesan`, `tanggal_masuk`, `kode_part`, `deskripsi`, `harga`, `qty`, `status`) VALUES
('PSN-04-10-23-000-1', 33, 'adi', '2023-10-04', 'AA-000431-00A', 'IC KA431AZTA', 10000, 5, 'selesai'),
('PSN-04-10-23-000-3', 33, 'adi', '2023-10-04', 'AA-000431-00A', 'IC KA431AZTA', 10000, 5, 'Dikirim'),
('PSN-20-10-23-000-4', 35, 'vico ', '2023-10-20', 'AA-000431-00A', 'IC KA431AZTA', 10000, 5, 'Proses');

-- --------------------------------------------------------

--
-- Table structure for table `satuan`
--

CREATE TABLE `satuan` (
  `id_satuan` int(11) NOT NULL,
  `satuan` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `satuan`
--

INSERT INTO `satuan` (`id_satuan`, `satuan`) VALUES
(5, 'EA (Each)'),
(7, 'KT (Kit)'),
(8, 'ST (Stock)');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nik` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `alamat` varchar(100) NOT NULL,
  `telepon` varchar(30) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `level` varchar(25) NOT NULL DEFAULT 'member',
  `foto` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nik`, `nama`, `alamat`, `telepon`, `username`, `password`, `level`, `foto`) VALUES
(33, 173284, 'adi', 'makasar', '43572897', 'adi', '$2y$10$LsHCWedmMU3G.n5gsO0h3udiI/6LYmEIn2zSdPUDaYZcWct0DOFV.', 'Staff Teknisi', 'a.jpeg'),
(34, 2354574, 'Indra Fradifa', 'jakarta', '70892453', 'indra', '$2y$10$5xlUh7W6fBuYZenMLgF5/.aKg9Y16hTzzVbpAcGnW4an0J5wSbrTa', 'Staff Sparepart', 'b.png'),
(35, 253425654, 'vico ', 'medan', '43526765', 'vico', '$2y$10$cjPyuP6KqiWepdZA1PbsNOdrPG.JCDsS3yNVttkhNJ967iKEZe.ka', 'Staff Teknisi', '6538d92001710.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `master_part`
--
ALTER TABLE `master_part`
  ADD PRIMARY KEY (`kode_part`),
  ADD KEY `fk_kate` (`id_kategori`),
  ADD KEY `fk_satu` (`id_satuan`);

--
-- Indexes for table `part_keluar`
--
ALTER TABLE `part_keluar`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD KEY `fk_keluar` (`kode_part`),
  ADD KEY `fk_user2` (`id_user`);

--
-- Indexes for table `part_masuk`
--
ALTER TABLE `part_masuk`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD KEY `fk_masuk` (`kode_part`);

--
-- Indexes for table `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD KEY `fk_pesan` (`kode_part`),
  ADD KEY `fk_user` (`id_user`);

--
-- Indexes for table `satuan`
--
ALTER TABLE `satuan`
  ADD PRIMARY KEY (`id_satuan`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `satuan`
--
ALTER TABLE `satuan`
  MODIFY `id_satuan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `master_part`
--
ALTER TABLE `master_part`
  ADD CONSTRAINT `fk_kate` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`),
  ADD CONSTRAINT `fk_satu` FOREIGN KEY (`id_satuan`) REFERENCES `satuan` (`id_satuan`);

--
-- Constraints for table `part_keluar`
--
ALTER TABLE `part_keluar`
  ADD CONSTRAINT `fk_keluar` FOREIGN KEY (`kode_part`) REFERENCES `master_part` (`kode_part`),
  ADD CONSTRAINT `fk_user2` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);

--
-- Constraints for table `part_masuk`
--
ALTER TABLE `part_masuk`
  ADD CONSTRAINT `fk_masuk` FOREIGN KEY (`kode_part`) REFERENCES `master_part` (`kode_part`);

--
-- Constraints for table `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD CONSTRAINT `fk_pesan` FOREIGN KEY (`kode_part`) REFERENCES `master_part` (`kode_part`),
  ADD CONSTRAINT `fk_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
