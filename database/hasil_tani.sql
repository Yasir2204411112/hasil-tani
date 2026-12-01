-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Aug 28, 2026 at 11:43 PM
-- Server version: 5.7.39
-- PHP Version: 8.2.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hasil_tani`
--

-- --------------------------------------------------------

--
-- Table structure for table `harga_pasar`
--

CREATE TABLE `harga_pasar` (
  `id_harga` int(11) NOT NULL,
  `id_komoditas` int(11) NOT NULL,
  `harga_min` decimal(12,2) NOT NULL DEFAULT '0.00',
  `harga_max` decimal(12,2) NOT NULL DEFAULT '0.00',
  `harga_rekomendasi` decimal(12,2) NOT NULL DEFAULT '0.00',
  `toleransi` int(11) DEFAULT '10',
  `tanggal_berlaku` date NOT NULL,
  `updated_by` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `harga_pasar`
--

INSERT INTO `harga_pasar` (`id_harga`, `id_komoditas`, `harga_min`, `harga_max`, `harga_rekomendasi`, `toleransi`, `tanggal_berlaku`, `updated_by`, `created_at`) VALUES
(1, 1, 10000.00, 14000.00, 12000.00, 10, '2026-05-12', 1, '2026-08-18 04:30:57'),
(2, 2, 2500.00, 4500.00, 3500.00, 10, '2026-05-12', 1, '2026-08-28 23:12:29'),
(3, 3, 2500.00, 4500.00, 3500.00, 10, '2026-05-12', 1, '2026-08-28 23:12:29'),
(4, 4, 3000.00, 6000.00, 4500.00, 10, '2026-05-12', 1, '2026-08-28 23:12:29'),
(5, 5, 8000.00, 15000.00, 12000.00, 10, '2026-05-12', 1, '2026-08-28 23:12:29'),
(6, 6, 25000.00, 45000.00, 35000.00, 10, '2026-05-12', 1, '2026-08-28 23:12:29');

-- --------------------------------------------------------

--
-- Table structure for table `keranjang`
--

CREATE TABLE `keranjang` (
  `id_keranjang` int(11) NOT NULL,
  `id_pembeli` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `jumlah` decimal(10,2) NOT NULL DEFAULT '1.00',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `komoditas`
--

CREATE TABLE `komoditas` (
  `id_komoditas` int(11) NOT NULL,
  `nama_komoditas` varchar(100) NOT NULL,
  `satuan` varchar(20) NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `deskripsi` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `komoditas`
--

INSERT INTO `komoditas` (`id_komoditas`, `nama_komoditas`, `satuan`, `gambar`, `deskripsi`, `created_at`) VALUES
(1, 'Beras', 'kg', 'uploads/komoditas/6a87e1bcaeb36.jpg', 'Beras kualitas unggul hasil panen petani lokal Kecamatan Bupon', '2026-08-18 04:30:57'),
(2, 'Sayur Kangkung', 'ikat', 'uploads/komoditas/6a921abc51875.jpg', 'Kangkung segar hijau hasil kebun hidroponik & tanah subur petani Bupon', '2026-08-28 23:12:29'),
(3, 'Sayur Bayam', 'ikat', 'uploads/komoditas/6a921ab169881.jpeg', 'Bayam hijau segar kaya nutrisi panen harian petani Bupon', '2026-08-28 23:12:29'),
(4, 'Sayur Sawi Hijau', 'ikat', 'uploads/komoditas/6a921ac1ebd8f.jpeg', 'Sawi hijau segar renyah cocok untuk sayur kuah dan olahan tumis', '2026-08-28 23:12:29'),
(5, 'Tomat Segar', 'kg', 'uploads/komoditas/6a921acaab2f8.jpg', 'Tomat merah segar pilihan dari perkebunan hortikultura Bupon', '2026-08-28 23:12:29'),
(6, 'Cabai Rawit', 'kg', 'uploads/komoditas/6a921aa748032.jpg', 'Cabai rawit merah pedas alami petikan segar petani Bupon', '2026-08-28 23:12:29');

-- --------------------------------------------------------

--
-- Table structure for table `metode_pembayaran`
--

CREATE TABLE `metode_pembayaran` (
  `id_metode` int(11) NOT NULL,
  `id_petani` int(11) NOT NULL,
  `tipe` enum('qris','transfer') NOT NULL,
  `no_rekening` varchar(50) DEFAULT NULL,
  `bank` varchar(50) DEFAULT NULL,
  `atas_nama` varchar(100) DEFAULT NULL,
  `gambar_qris` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id_produk` int(11) NOT NULL,
  `id_petani` int(11) NOT NULL,
  `id_komoditas` int(11) NOT NULL,
  `stok` decimal(10,2) NOT NULL DEFAULT '0.00',
  `harga_jual` decimal(12,2) NOT NULL DEFAULT '0.00',
  `deskripsi` text,
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('tersedia','habis') NOT NULL DEFAULT 'tersedia',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id_produk`, `id_petani`, `id_komoditas`, `stok`, `harga_jual`, `deskripsi`, `foto`, `status`, `created_at`) VALUES
(1, 2, 1, 499.00, 12000.00, 'Beras Premium varietas Ciherang, hasil panen terbaru petani Bupon', 'uploads/produk/6a8802c091ad8.jpg', 'tersedia', '2026-08-18 04:31:07'),
(2, 3, 1, 349.00, 11500.00, 'Beras Medium lokal Bupon, bersih dan wangi alami', NULL, 'tersedia', '2026-08-18 04:31:07'),
(3, 4, 2, 120.00, 3500.00, 'Kangkung cabut segar daun lebar bebas pestisida berlebih', NULL, 'tersedia', '2026-08-28 23:12:29'),
(4, 4, 3, 80.00, 3500.00, 'Bayam petik harian kualitas super dan segar', NULL, 'tersedia', '2026-08-28 23:12:29'),
(5, 2, 4, 100.00, 4500.00, 'Sawi manis/hijau segar tanpa layu', NULL, 'tersedia', '2026-08-28 23:12:29'),
(6, 3, 5, 150.00, 12000.00, 'Tomat matang pohon cocok untuk sambal dan masakan harian', NULL, 'tersedia', '2026-08-28 23:12:29'),
(7, 4, 6, 60.00, 35000.00, 'Cabai rawit merah super pedas kualitas pilihan', NULL, 'tersedia', '2026-08-28 23:12:29');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id_transaksi` int(11) NOT NULL,
  `id_pembeli` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `jumlah` decimal(10,2) NOT NULL,
  `total_harga` decimal(12,2) NOT NULL,
  `status` enum('dipesan','dibayar','dikirim','selesai','dibatalkan') NOT NULL DEFAULT 'dipesan',
  `id_metode` int(11) DEFAULT NULL,
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `catatan_pembayaran` text,
  `tgl_bayar` datetime DEFAULT NULL,
  `tgl_selesai` datetime DEFAULT NULL,
  `tgl_transaksi` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id_transaksi`, `id_pembeli`, `id_produk`, `jumlah`, `total_harga`, `status`, `id_metode`, `bukti_pembayaran`, `catatan_pembayaran`, `tgl_bayar`, `tgl_selesai`, `tgl_transaksi`) VALUES
(1, 5, 1, 1.00, 12000.00, 'dipesan', NULL, NULL, NULL, NULL, NULL, '2026-08-21 09:08:12'),
(2, 5, 2, 1.00, 11500.00, 'dipesan', NULL, NULL, NULL, NULL, NULL, '2026-08-21 09:08:12');

-- --------------------------------------------------------

--
-- Table structure for table `ulasan`
--

CREATE TABLE `ulasan` (
  `id_ulasan` int(11) NOT NULL,
  `id_transaksi` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `komentar` text,
  `sentimen_label` enum('positif','netral','negatif') DEFAULT NULL,
  `sentimen_skor` decimal(5,4) DEFAULT NULL,
  `tgl_ulasan` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','petani','pembeli') NOT NULL DEFAULT 'pembeli',
  `alamat` text,
  `no_hp` varchar(20) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama_lengkap`, `email`, `password`, `role`, `alamat`, `no_hp`, `foto`, `created_at`) VALUES
(1, 'Admin Utama', 'admin@hasiltani.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'Kecamatan Bupon', '081234567890', NULL, '2026-05-11 15:10:26'),
(2, 'Supardi', 'supardi@hasiltani.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'petani', 'Desa Sumber Makmur, Kecamatan Bupon', '081234567891', NULL, '2026-05-12 03:58:44'),
(3, 'Slamet', 'slamet@hasiltani.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'petani', 'Desa Tani Jaya, Kecamatan Bupon', '081234567892', NULL, '2026-05-12 03:58:44'),
(4, 'Karti', 'karti@hasiltani.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'petani', 'Desa Lestari, Kecamatan Bupon', '081234567893', NULL, '2026-05-12 03:58:44'),
(5, 'Budi Santoso', 'budi@hasiltani.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'pembeli', 'Perumahan Griya Asri, Kecamatan Bupon', '081234567894', NULL, '2026-05-12 03:58:44'),
(6, 'Siti Rahayu', 'siti@hasiltani.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'pembeli', 'Jalan Merdeka No. 45, Kecamatan Bupon', '081234567895', NULL, '2026-05-12 03:58:44');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `harga_pasar`
--
ALTER TABLE `harga_pasar`
  ADD PRIMARY KEY (`id_harga`),
  ADD KEY `id_komoditas` (`id_komoditas`),
  ADD KEY `updated_by` (`updated_by`);

--
-- Indexes for table `keranjang`
--
ALTER TABLE `keranjang`
  ADD PRIMARY KEY (`id_keranjang`),
  ADD KEY `id_pembeli` (`id_pembeli`),
  ADD KEY `id_produk` (`id_produk`);

--
-- Indexes for table `komoditas`
--
ALTER TABLE `komoditas`
  ADD PRIMARY KEY (`id_komoditas`);

--
-- Indexes for table `metode_pembayaran`
--
ALTER TABLE `metode_pembayaran`
  ADD PRIMARY KEY (`id_metode`),
  ADD KEY `id_petani` (`id_petani`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`),
  ADD KEY `id_petani` (`id_petani`),
  ADD KEY `id_komoditas` (`id_komoditas`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD KEY `id_pembeli` (`id_pembeli`),
  ADD KEY `id_produk` (`id_produk`),
  ADD KEY `id_metode` (`id_metode`);

--
-- Indexes for table `ulasan`
--
ALTER TABLE `ulasan`
  ADD PRIMARY KEY (`id_ulasan`),
  ADD KEY `id_transaksi` (`id_transaksi`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `harga_pasar`
--
ALTER TABLE `harga_pasar`
  MODIFY `id_harga` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `keranjang`
--
ALTER TABLE `keranjang`
  MODIFY `id_keranjang` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `komoditas`
--
ALTER TABLE `komoditas`
  MODIFY `id_komoditas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `metode_pembayaran`
--
ALTER TABLE `metode_pembayaran`
  MODIFY `id_metode` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id_transaksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `ulasan`
--
ALTER TABLE `ulasan`
  MODIFY `id_ulasan` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `harga_pasar`
--
ALTER TABLE `harga_pasar`
  ADD CONSTRAINT `harga_pasar_ibfk_1` FOREIGN KEY (`id_komoditas`) REFERENCES `komoditas` (`id_komoditas`) ON DELETE CASCADE,
  ADD CONSTRAINT `harga_pasar_ibfk_2` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;

--
-- Constraints for table `keranjang`
--
ALTER TABLE `keranjang`
  ADD CONSTRAINT `keranjang_ibfk_1` FOREIGN KEY (`id_pembeli`) REFERENCES `users` (`id_user`) ON DELETE CASCADE,
  ADD CONSTRAINT `keranjang_ibfk_2` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON DELETE CASCADE;

--
-- Constraints for table `metode_pembayaran`
--
ALTER TABLE `metode_pembayaran`
  ADD CONSTRAINT `metode_pembayaran_ibfk_1` FOREIGN KEY (`id_petani`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;

--
-- Constraints for table `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `produk_ibfk_1` FOREIGN KEY (`id_petani`) REFERENCES `users` (`id_user`) ON DELETE CASCADE,
  ADD CONSTRAINT `produk_ibfk_2` FOREIGN KEY (`id_komoditas`) REFERENCES `komoditas` (`id_komoditas`) ON DELETE CASCADE;

--
-- Constraints for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`id_pembeli`) REFERENCES `users` (`id_user`) ON DELETE CASCADE,
  ADD CONSTRAINT `transaksi_ibfk_2` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON DELETE CASCADE,
  ADD CONSTRAINT `transaksi_ibfk_3` FOREIGN KEY (`id_metode`) REFERENCES `metode_pembayaran` (`id_metode`) ON DELETE SET NULL;

--
-- Constraints for table `ulasan`
--
ALTER TABLE `ulasan`
  ADD CONSTRAINT `ulasan_ibfk_1` FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi` (`id_transaksi`) ON DELETE CASCADE,
  ADD CONSTRAINT `ulasan_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
