-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 05, 2025 at 10:52 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `assalam`
--

-- --------------------------------------------------------

--
-- Table structure for table `berita`
--

CREATE TABLE `berita` (
  `id_berita` int NOT NULL,
  `judul_berita` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `isi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `tgl_berita` date NOT NULL,
  `gambar` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `berita`
--

INSERT INTO `berita` (`id_berita`, `judul_berita`, `isi`, `tgl_berita`, `gambar`) VALUES
(22, 'Tadarus Al&#039;Quran', 'Kegiatan rutinan setiap yang dilakukan para siswa pada pagi jum&#039;at', '2023-12-14', 'IMG-20231226-WA0028.jpg'),
(23, 'OUTINGCLASS', 'Melakukan Kunjungan ketempat budidaya dan pengolahan jamur di desa tabanio', '2023-12-14', 'IMG-20231226-WA0032.jpg'),
(24, 'Family Gathering ', 'Mengadakan Family Gathering untuk mempererat tali silaturahmi', '2023-12-15', 'IMG-20231226-WA0030.jpg'),
(25, 'Bazar Amal ', 'Siswa SMP IT Assalam ikut serta dalam kegiatan Bazar Amal yang diadakan di Lapangan Pertasi Kencana ', '2023-12-15', 'IMG-20231226-WA0029.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `data_pegawai`
--

CREATE TABLE `data_pegawai` (
  `id_pegawai` int NOT NULL,
  `nama_pegawai` varchar(150) NOT NULL,
  `tempat_lahir` varchar(50) NOT NULL,
  `jabatan` varchar(50) NOT NULL,
  `pendidikan_terakhir` varchar(50) NOT NULL,
  `tanggal_lahir` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `data_pegawai`
--

INSERT INTO `data_pegawai` (`id_pegawai`, `nama_pegawai`, `tempat_lahir`, `jabatan`, `pendidikan_terakhir`, `tanggal_lahir`) VALUES
(3, 'Nuryati, S. E', 'Pagatan', 'Kepala Sekolah', 'S1', '1982-08-05'),
(11, 'Murniati, S.Pd', 'Karang Intan', 'Waka Kurikulum', 'S1', '1992-04-11'),
(13, 'Muhamad Rido Irawan, S.Pd', 'Pelaihari', 'Koordinator Al Qur&#039;an', 'S1', '1997-12-18'),
(14, 'Boy Mardani, S.Pd', 'Martapura', 'Wakasis', 'S1', '1993-09-25'),
(15, 'Maulimah, S.T', 'Jorong', 'Bendahara &amp; Humas', 'S1', '1981-11-03'),
(16, 'Ainna Fitri Rohmawati, S.Pd', 'Wonogiri', 'Bendahara Bos &amp; Operator', 'S1', '1994-03-12'),
(17, 'Sukma, S.Pd', 'Maros', 'Tenaga Administrasi Sekolah', 'S1', '1990-10-17'),
(18, 'Bahauddin Ma&#039;shum.H, M.Pd', 'Pelaihari', 'Wali Kelas IX', 'S2', '1993-03-17'),
(19, 'Desica Amalia, S.Pd', 'Gunung Makmur', 'Wali Kelas VIII', 'S1', '1997-12-26');

-- --------------------------------------------------------

--
-- Table structure for table `ekstrakurikuler`
--

CREATE TABLE `ekstrakurikuler` (
  `id_eskul` int NOT NULL,
  `nama_eskul` varchar(100) NOT NULL,
  `foto_eskul` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `ekstrakurikuler`
--

INSERT INTO `ekstrakurikuler` (`id_eskul`, `nama_eskul`, `foto_eskul`) VALUES
(1, 'Pramuka', 'IMG-20231219-WA0057.jpg'),
(2, 'Karya Ilmiah', 'IMG-20231219-WA00561.jpg'),
(3, 'Memanah', 'IMG-20231219-WA00612.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `fasilitas`
--

CREATE TABLE `fasilitas` (
  `id_fasilitas` int NOT NULL,
  `nama_fasilitas` varchar(150) NOT NULL,
  `foto_fasilitas` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `fasilitas`
--

INSERT INTO `fasilitas` (`id_fasilitas`, `nama_fasilitas`, `foto_fasilitas`) VALUES
(2, 'Mushola', 'IMG-20231226-WA0027.jpg'),
(3, 'Ruang Kelas', 'WhatsApp_Image_2023-12-26_at_14_56_39_18346026.jpg'),
(5, 'Lapangan ', 'WhatsApp_Image_2023-12-26_at_14_56_41_605bd81c.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `foto_berita`
--

CREATE TABLE `foto_berita` (
  `id_foto` int NOT NULL,
  `foto` varchar(100) NOT NULL,
  `id_berita` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `foto_berita`
--

INSERT INTO `foto_berita` (`id_foto`, `foto`, `id_berita`) VALUES
(2, 'outingclass.jpg', 23),
(5, 'IMG-20231219-WA0057.jpg', 22),
(7, 'Outing_class_bq_islamic_boarding_school_di_balai_pengujian_standar-2.jpg', 23),
(8, 'family-gathering.jpg', 24),
(11, 'IMG-20231226-WA0027.jpg', 22),
(12, 'bazar-pelajar-Yayasan-Citra-Baburrahman-Madinatul-Ilmi-CMI-Banjarbaru-Senin-24072023.jpg', 25);

-- --------------------------------------------------------

--
-- Table structure for table `foto_prestasi`
--

CREATE TABLE `foto_prestasi` (
  `id_foto` int NOT NULL,
  `foto` varchar(100) NOT NULL,
  `id_prestasi` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `galeri`
--

CREATE TABLE `galeri` (
  `id_foto` int NOT NULL,
  `foto` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kurikulum`
--

CREATE TABLE `kurikulum` (
  `id_kurikulum` int NOT NULL,
  `tahun` varchar(10) NOT NULL,
  `kurikulum` varchar(125) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kurikulum`
--

INSERT INTO `kurikulum` (`id_kurikulum`, `tahun`, `kurikulum`) VALUES
(4, '2017/2018', 'KTSP'),
(6, '2018/2019', 'KURIKULUM 2013'),
(7, '2019/2020', 'KURIKULUM 2013'),
(8, '2020/2021', 'KURIKULUM 2013'),
(9, '2021/2022', 'KURIKULUM 2013'),
(10, '2022/2023', 'KURIKULUM MERDEKA BERUBAH'),
(11, '2023/2024', 'PROGRAM SEKOLAH PENGGERAK');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `id` int NOT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id`, `username`, `password`) VALUES
(1, 'smp', 'assalam'),
(5, 'smp', 'assalam');

-- --------------------------------------------------------

--
-- Table structure for table `misi`
--

CREATE TABLE `misi` (
  `id_misi` int NOT NULL,
  `isi_misi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `misi`
--

INSERT INTO `misi` (`id_misi`, `isi_misi`) VALUES
(1, 'Menjadi Lembaga Dakwah Berbasis Pendidikan'),
(2, 'Menjadi Lembaga Pendidikan Percontohan'),
(4, 'Menjadi Lembaga Pendidikan Berwawasan Lingkungan');

-- --------------------------------------------------------

--
-- Table structure for table `prestasi`
--

CREATE TABLE `prestasi` (
  `id_prestasi` int NOT NULL,
  `jenis_prestasi` varchar(100) NOT NULL,
  `prestasi` text NOT NULL,
  `tahun_prestasi` varchar(10) NOT NULL,
  `deskripsi_prestasi` text NOT NULL,
  `gambar` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `prestasi`
--

INSERT INTO `prestasi` (`id_prestasi`, `jenis_prestasi`, `prestasi`, `tahun_prestasi`, `deskripsi_prestasi`, `gambar`) VALUES
(5, 'Akademik', 'Juara 1 Olimpiade Matematika Tingkat Kabupaten Tanah Laut', '2021', 'Menjadi juara 1 Olimpiade MTK tingkat Kabupaten', 'juara_1_lomba_olimpiade_matematika.jpg'),
(6, 'Non Akademik', 'Juara Harapan 1 Lomba Panahan Putri', '2022', 'Meraih Juara Harapan 1 Panahan Putri ', 'IMG-20231219-WA00611.jpg'),
(7, 'Non Akademik', 'Juara 1 Lomba Adzan Tingkat SMP ', '2022', 'Siswa SMP IT Assalam meraih juara 1 Lomba Adzan Tingkat SMP SeKalimantan Selatan ', 'IMG-20231219-WA0064.jpg'),
(9, 'Akademik', 'Juara 3 Futsal Tingkat SMP SeKabupaten Tanah Laut', '1212', 'Menjadi juara 1 LCC tingkat provinsi se-Kalimantan Selatan', 'BPJS_NOVI.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `program_unggulan`
--

CREATE TABLE `program_unggulan` (
  `id_program` int NOT NULL,
  `program` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `program_unggulan`
--

INSERT INTO `program_unggulan` (`id_program`, `program`) VALUES
(2, 'TASMI GO’'),
(3, 'OUTBOUND'),
(4, 'OUTING CLASS'),
(5, 'PARENTING'),
(6, 'PROGRAM TAHFIDZ'),
(7, 'FAMILY GATHERING');

-- --------------------------------------------------------

--
-- Table structure for table `visi`
--

CREATE TABLE `visi` (
  `id_visi` int NOT NULL,
  `isi_visi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `visi`
--

INSERT INTO `visi` (`id_visi`, `isi_visi`) VALUES
(3, 'Meluluskan Siswa yang Berkarakter islami, Berprestasi, Mandiri dan Berwawasan Lingkungan.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id_berita`);

--
-- Indexes for table `data_pegawai`
--
ALTER TABLE `data_pegawai`
  ADD PRIMARY KEY (`id_pegawai`);

--
-- Indexes for table `ekstrakurikuler`
--
ALTER TABLE `ekstrakurikuler`
  ADD PRIMARY KEY (`id_eskul`);

--
-- Indexes for table `fasilitas`
--
ALTER TABLE `fasilitas`
  ADD PRIMARY KEY (`id_fasilitas`);

--
-- Indexes for table `foto_berita`
--
ALTER TABLE `foto_berita`
  ADD PRIMARY KEY (`id_foto`),
  ADD KEY `id_berita` (`id_berita`);

--
-- Indexes for table `foto_prestasi`
--
ALTER TABLE `foto_prestasi`
  ADD PRIMARY KEY (`id_foto`),
  ADD KEY `id_prestasi` (`id_prestasi`);

--
-- Indexes for table `galeri`
--
ALTER TABLE `galeri`
  ADD PRIMARY KEY (`id_foto`);

--
-- Indexes for table `kurikulum`
--
ALTER TABLE `kurikulum`
  ADD PRIMARY KEY (`id_kurikulum`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `misi`
--
ALTER TABLE `misi`
  ADD PRIMARY KEY (`id_misi`);

--
-- Indexes for table `prestasi`
--
ALTER TABLE `prestasi`
  ADD PRIMARY KEY (`id_prestasi`);

--
-- Indexes for table `program_unggulan`
--
ALTER TABLE `program_unggulan`
  ADD PRIMARY KEY (`id_program`);

--
-- Indexes for table `visi`
--
ALTER TABLE `visi`
  ADD PRIMARY KEY (`id_visi`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `berita`
--
ALTER TABLE `berita`
  MODIFY `id_berita` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `data_pegawai`
--
ALTER TABLE `data_pegawai`
  MODIFY `id_pegawai` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `ekstrakurikuler`
--
ALTER TABLE `ekstrakurikuler`
  MODIFY `id_eskul` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `fasilitas`
--
ALTER TABLE `fasilitas`
  MODIFY `id_fasilitas` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `foto_berita`
--
ALTER TABLE `foto_berita`
  MODIFY `id_foto` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `foto_prestasi`
--
ALTER TABLE `foto_prestasi`
  MODIFY `id_foto` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `galeri`
--
ALTER TABLE `galeri`
  MODIFY `id_foto` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `kurikulum`
--
ALTER TABLE `kurikulum`
  MODIFY `id_kurikulum` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `misi`
--
ALTER TABLE `misi`
  MODIFY `id_misi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `prestasi`
--
ALTER TABLE `prestasi`
  MODIFY `id_prestasi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `program_unggulan`
--
ALTER TABLE `program_unggulan`
  MODIFY `id_program` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `visi`
--
ALTER TABLE `visi`
  MODIFY `id_visi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `foto_berita`
--
ALTER TABLE `foto_berita`
  ADD CONSTRAINT `foto_berita_ibfk_1` FOREIGN KEY (`id_berita`) REFERENCES `berita` (`id_berita`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `foto_prestasi`
--
ALTER TABLE `foto_prestasi`
  ADD CONSTRAINT `foto_prestasi_ibfk_1` FOREIGN KEY (`id_prestasi`) REFERENCES `prestasi` (`id_prestasi`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
