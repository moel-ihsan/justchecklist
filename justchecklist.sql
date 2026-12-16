-- JustCheckList Clean Schema & Dummy Seed Data (2026)
-- Compatible with MySQL, MariaDB, and InfinityFree phpMyAdmin
-- Mengosongkan tabel lama dan mengisi data dummy bersih untuk setiap role.
--
-- Akun Demo:
--   Admin  : admin@justchecklist.test   / admin123  (Rahmat Hidayat, PPS Kutaraja (Lampulo))
--   Member : nakhoda@justchecklist.test / member123 (Fajar Pratama, Kapal #1, sudah binaan admin)
--   Member : reza@justchecklist.test    / member123 (Teuku Reza, Kapal #2, siap diundang admin)

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

DROP TABLE IF EXISTS `anggota`;
DROP TABLE IF EXISTS `keberangkatan`;
DROP TABLE IF EXISTS `keterlambatan`;
DROP TABLE IF EXISTS `nelayan_berlayar`;
DROP TABLE IF EXISTS `tb_member`;
DROP TABLE IF EXISTS `users`;

-- --------------------------------------------------------
-- Table structure for table `users`
-- --------------------------------------------------------

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `alamat` varchar(100) NOT NULL,
  `no_hp` varchar(12) NOT NULL,
  `password` varchar(100) NOT NULL,
  `id_kapal` int(11) DEFAULT NULL,
  `pelabuhan` varchar(100) DEFAULT NULL,
  `id_pelabuhan` int(11) DEFAULT NULL,
  `role` varchar(6) NOT NULL,
  `status` varchar(255) NOT NULL,
  `negara` varchar(255) NOT NULL,
  `kode_pos` int(11) NOT NULL,
  `deskripsi` varchar(255) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `agama` varchar(20) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;

INSERT INTO `users` (`id`, `nama`, `email`, `alamat`, `no_hp`, `password`, `id_kapal`, `pelabuhan`, `id_pelabuhan`, `role`, `status`, `negara`, `kode_pos`, `deskripsi`, `gambar`, `agama`) VALUES
(1, 'Rahmat Hidayat', 'admin@justchecklist.test', 'Jl. Tgk. Dianjong No. 12, Lampulo', '081264501001', '$2y$10$DllQZXZGQMX3Zqq.YP9mpupT7NTr3Lj30f9EBwvr0e9HItjbj2tkK', NULL, 'PPS Kutaraja (Lampulo)', 1, '1', 'Menikah', 'Indonesia', 23127, 'Petugas verifikasi keberangkatan PPS Kutaraja (Lampulo)', 'default-avatar.png', 'Islam'),
(2, 'Fajar Pratama', 'nakhoda@justchecklist.test', 'Jl. Soekarno-Hatta No. 45, Banda Aceh', '082277001101', '$2y$10$DOKkTw763GjXWWR0Fnd2UuEwRfYuS6XUwQXBtNFxfBo/OmaM50GMC', 1, NULL, NULL, '2', 'Menikah', 'Indonesia', 23232, 'Nakhoda KM Sinar Lampulo 01', 'default-avatar.png', 'Islam'),
(3, 'Teuku Reza', 'reza@justchecklist.test', 'Jl. Pelabuhan Ulee Lheue No. 8', '085260112202', '$2y$10$DOKkTw763GjXWWR0Fnd2UuEwRfYuS6XUwQXBtNFxfBo/OmaM50GMC', 2, NULL, NULL, '2', 'Belum Menikah', 'Indonesia', 23233, 'Nakhoda KM Samudra Jaya 02', 'default-avatar.png', 'Islam');

-- --------------------------------------------------------
-- Table structure for table `anggota`
-- --------------------------------------------------------

CREATE TABLE `anggota` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `admin_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;

INSERT INTO `anggota` (`id`, `admin_id`, `member_id`) VALUES
(1, 1, 2);

-- --------------------------------------------------------
-- Table structure for table `tb_member`
-- --------------------------------------------------------

CREATE TABLE `tb_member` (
  `id_member` int(11) NOT NULL,
  `foto` varchar(500) NOT NULL,
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(120) NOT NULL,
  `agama` varchar(100) NOT NULL,
  `status` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `noHp` varchar(12) NOT NULL,
  `alamat` varchar(100) NOT NULL,
  `negara` varchar(100) NOT NULL,
  `kotakabupaten` varchar(100) NOT NULL,
  `kodepos` int(100) NOT NULL,
  `deskripsi` varchar(10000) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4;

INSERT INTO `tb_member` (`id_member`, `foto`, `id`, `nama`, `agama`, `status`, `email`, `noHp`, `alamat`, `negara`, `kotakabupaten`, `kodepos`, `deskripsi`) VALUES
(2, 'default-avatar.png', 1, 'Rizki Maulana', 'Islam', 'Belum Menikah', 'rizki.abk@justchecklist.test', '081361001101', 'Jl. Syiah Kuala No. 14', 'Indonesia', 'Banda Aceh', 23125, 'Juru mudi utama'),
(2, 'default-avatar.png', 2, 'Hendra Saputra', 'Islam', 'Menikah', 'hendra.abk@justchecklist.test', '081361001102', 'Gampong Lambaro, Ingin Jaya', 'Indonesia', 'Aceh Besar', 23371, 'Kepala kamar mesin'),
(2, 'default-avatar.png', 3, 'Ilham Ramadhan', 'Islam', 'Belum Menikah', 'ilham.abk@justchecklist.test', '081361001103', 'Jl. Perdagangan No. 7', 'Indonesia', 'Sabang', 23511, 'Awak jaring dan logistik'),
(3, 'default-avatar.png', 4, 'Zulfikar', 'Islam', 'Menikah', 'zulfikar.abk@justchecklist.test', '085260220001', 'Sigli Kota', 'Indonesia', 'Pidie', 24112, 'Juru mesin kapal'),
(3, 'default-avatar.png', 5, 'M. Ikhsan', 'Islam', 'Belum Menikah', 'ikhsan.abk@justchecklist.test', '085260220002', 'Calang, Krueng Sabee', 'Indonesia', 'Aceh Jaya', 23654, 'Awak dek');

-- --------------------------------------------------------
-- Table structure for table `keberangkatan`
-- --------------------------------------------------------

CREATE TABLE `keberangkatan` (
  `id_kapal` int(11) NOT NULL,
  `keberangkatan` varchar(12) NOT NULL,
  `tiba` varchar(12) NOT NULL,
  `anggota` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'dalam proses',
  `waktu_konfirmasi` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `keterangan` varchar(255) NOT NULL,
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `waktu` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4;

INSERT INTO `keberangkatan` (`id_kapal`, `keberangkatan`, `tiba`, `anggota`, `status`, `waktu_konfirmasi`, `keterangan`, `id`, `user_id`, `waktu`) VALUES
(1, '10/05/2026', '10/10/2026', '["1","2"]', 'diterima', '2026-10-10 08:30:00', 'On Time', 1, 2, '10/10/2026'),
(1, '11/02/2026', '11/08/2026', '["1","2","3"]', 'diterima', '2026-11-10 14:15:00', 'Terlambat', 2, 2, '11/10/2026'),
(1, '11/20/2026', '11/25/2026', '["2","3"]', 'ditolak', NULL, '', 3, 2, ''),
(1, '12/08/2026', '12/15/2026', '["1","3"]', 'diterima', NULL, '', 4, 2, ''),
(1, '12/18/2026', '12/24/2026', '["1","2","3"]', 'dalam proses', NULL, '', 5, 2, '');

-- --------------------------------------------------------
-- Table structure for table `nelayan_berlayar`
-- --------------------------------------------------------

CREATE TABLE `nelayan_berlayar` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `jumlah_user_berlayar` int(7) NOT NULL,
  `bulan` varchar(15) NOT NULL,
  `tahun` int(5) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4;

INSERT INTO `nelayan_berlayar` (`id`, `jumlah_user_berlayar`, `bulan`, `tahun`) VALUES
(1, 2, 'January', 2026),
(2, 3, 'February', 2026),
(3, 4, 'March', 2026),
(4, 3, 'April', 2026),
(5, 5, 'May', 2026),
(6, 4, 'June', 2026),
(7, 6, 'July', 2026),
(8, 5, 'August', 2026),
(9, 4, 'September', 2026),
(10, 6, 'October', 2026),
(11, 5, 'November', 2026),
(12, 3, 'December', 2026);

-- --------------------------------------------------------
-- Table structure for table `keterlambatan`
-- --------------------------------------------------------

CREATE TABLE `keterlambatan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `alasan_keterlambatan` varchar(255) NOT NULL,
  `jumlah_keterlambatan` int(5) NOT NULL,
  `bulan` varchar(10) NOT NULL,
  `tahun` int(4) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4;

INSERT INTO `keterlambatan` (`id`, `alasan_keterlambatan`, `jumlah_keterlambatan`, `bulan`, `tahun`) VALUES
(1, 'cuaca buruk', 1, 'January', 2026),
(2, 'hasil tangkapan belum mencapai target', 0, 'January', 2026),
(3, 'kapal rusak', 0, 'January', 2026),
(4, 'cuaca buruk', 0, 'February', 2026),
(5, 'hasil tangkapan belum mencapai target', 1, 'February', 2026),
(6, 'kapal rusak', 0, 'February', 2026),
(7, 'cuaca buruk', 1, 'March', 2026),
(8, 'hasil tangkapan belum mencapai target', 1, 'March', 2026),
(9, 'kapal rusak', 0, 'March', 2026),
(10, 'cuaca buruk', 0, 'April', 2026),
(11, 'hasil tangkapan belum mencapai target', 0, 'April', 2026),
(12, 'kapal rusak', 1, 'April', 2026),
(13, 'cuaca buruk', 2, 'May', 2026),
(14, 'hasil tangkapan belum mencapai target', 1, 'May', 2026),
(15, 'kapal rusak', 0, 'May', 2026),
(16, 'cuaca buruk', 1, 'June', 2026),
(17, 'hasil tangkapan belum mencapai target', 0, 'June', 2026),
(18, 'kapal rusak', 1, 'June', 2026),
(19, 'cuaca buruk', 2, 'July', 2026),
(20, 'hasil tangkapan belum mencapai target', 1, 'July', 2026),
(21, 'kapal rusak', 0, 'July', 2026),
(22, 'cuaca buruk', 1, 'August', 2026),
(23, 'hasil tangkapan belum mencapai target', 2, 'August', 2026),
(24, 'kapal rusak', 0, 'August', 2026),
(25, 'cuaca buruk', 0, 'September', 2026),
(26, 'hasil tangkapan belum mencapai target', 1, 'September', 2026),
(27, 'kapal rusak', 1, 'September', 2026),
(28, 'cuaca buruk', 1, 'October', 2026),
(29, 'hasil tangkapan belum mencapai target', 0, 'October', 2026),
(30, 'kapal rusak', 0, 'October', 2026),
(31, 'cuaca buruk', 2, 'November', 2026),
(32, 'hasil tangkapan belum mencapai target', 1, 'November', 2026),
(33, 'kapal rusak', 1, 'November', 2026),
(34, 'cuaca buruk', 1, 'December', 2026),
(35, 'hasil tangkapan belum mencapai target', 0, 'December', 2026),
(36, 'kapal rusak', 0, 'December', 2026);
