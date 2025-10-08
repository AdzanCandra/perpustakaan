-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 03 Apr 2024 pada 07.05
-- Versi server: 10.4.28-MariaDB
-- Versi PHP: 8.1.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `perpus2`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `notification`
--

CREATE TABLE `notification` (
  `id_notif` int(11) NOT NULL,
  `id_t_anggota` int(11) DEFAULT NULL,
  `keterangan` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `notification`
--

INSERT INTO `notification` (`id_notif`, `id_t_anggota`, `keterangan`) VALUES
(1, NULL, 6);

-- --------------------------------------------------------

--
-- Struktur dari tabel `p_role`
--

CREATE TABLE `p_role` (
  `id_p_role` int(11) NOT NULL,
  `nama_role` varchar(10) NOT NULL,
  `create_date` datetime NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `p_role`
--

INSERT INTO `p_role` (`id_p_role`, `nama_role`, `create_date`) VALUES
(1, 'admin', '2016-10-29 21:03:10'),
(2, 'anggota', '2016-10-29 21:03:22');

-- --------------------------------------------------------

--
-- Struktur dari tabel `t_account`
--

CREATE TABLE `t_account` (
  `id_t_account` int(11) NOT NULL,
  `id_p_role` int(11) NOT NULL,
  `username` varchar(25) NOT NULL,
  `password` varchar(99) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `t_account`
--

INSERT INTO `t_account` (`id_t_account`, `id_p_role`, `username`, `password`) VALUES
(13, 1, 'adm', '$2y$10$tnlTHRF1.nphsmaUboQIN..UJzb/iedgGhP/hZ48tL/7OZliYQunq');

-- --------------------------------------------------------

--
-- Struktur dari tabel `t_anggota`
--

CREATE TABLE `t_anggota` (
  `id_t_anggota` int(11) NOT NULL,
  `id_t_account` int(11) NOT NULL,
  `no_anggota` varchar(14) NOT NULL,
  `nama` varchar(60) NOT NULL,
  `tgl_daftar` date NOT NULL,
  `tgl_lahir` date NOT NULL,
  `jenis_kelamin` varchar(10) NOT NULL,
  `alamat` longtext NOT NULL,
  `keterangan` varchar(64) DEFAULT NULL,
  `status` varchar(11) DEFAULT NULL COMMENT 'aktif, tidak aktif'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `t_anggota`
--

INSERT INTO `t_anggota` (`id_t_anggota`, `id_t_account`, `no_anggota`, `nama`, `tgl_daftar`, `tgl_lahir`, `jenis_kelamin`, `alamat`, `keterangan`, `status`) VALUES
(42, 67, 'ANG05072024001', 'Aisya Banu Syafianatasya', '2024-03-16', '2016-05-07', 'Perempuan', 'Langkap RT 7 RW 3 Purbalingga', '-', 'Aktif'),
(43, 67, 'ANG04302024002', 'Aprillita Farzanah Larassati', '2024-03-16', '2016-04-30', 'Perempuan', 'Mersi RT 3 RW 5 \r\n', '', 'Aktif'),
(44, 67, 'ANG05062024003', 'Arrafif El Gibran Susongko', '2024-03-16', '2017-05-06', 'Laki-laki', 'Karang Kemiri RT 4 RW 3 Pekuncen', '', 'Aktif'),
(45, 67, 'ANG05022024004', 'Arsyila Rahmania Handayani', '2024-03-16', '2017-05-02', 'Perempuan', 'Mersi RT 3 RW 4', '', 'Aktif'),
(46, 67, 'ANG11092024005', 'Arum Nesya Kurniasih', '2024-03-16', '2016-11-09', 'Perempuan', 'Mersi RT 3 RW 3', '-', 'Aktif'),
(47, 67, 'ANG10192024006', 'Assyifa Rofikhatul Husna', '2024-03-16', '2016-10-19', 'Perempuan', 'Jl. Kenanga RT 2 RW 2 Mersi', '', 'Aktif'),
(48, 67, 'ANG05202024007', 'Aufa Ahimsa Ardhani', '2024-03-16', '2016-05-26', 'Perempuan', 'Ledug RT 5 RW 1', '', 'Aktif'),
(49, 67, 'ANG06222024008', 'Avicenna Gibran Arkaan', '2024-03-16', '2016-06-22', 'Laki-laki', 'Ledug RT 4 RW 4', '-', 'Aktif'),
(50, 67, 'ANG06022024009', 'Az Zahra Revalina Putri', '2024-03-16', '2016-06-02', 'Perempuan', 'Mersi RT 1 RW 5', '-', 'Aktif'),
(51, 67, 'ANG10122024010', 'Dara Aisyah Faina', '2024-03-16', '2016-10-12', 'Perempuan', 'Dukuhwaluh RT 3 RW 1', '-', 'Aktif'),
(52, 67, 'ANG01142024011', 'Dian Alya Nurul Hidayah', '2024-03-16', '2016-01-14', 'Perempuan', 'Mersi RT 4 RW 3', '-', 'Aktif'),
(53, 67, 'ANG01032024012', 'Evan Ibrahim Alfarizie', '2024-03-16', '2017-01-03', 'Laki-laki', 'Jl. Armada 257 Perum Purnawira Ledug RT 2 RW 8', '', 'Aktif'),
(54, 67, 'ANG01102024013', 'Faaiz Alkhafi', '2024-03-16', '2016-01-10', 'Laki-laki', 'Ledug RT 5 RW 6', '-', 'Aktif'),
(55, 67, 'ANG04262024014', 'Fania Salsabila', '2024-03-16', '2016-04-26', 'Perempuan', 'Mersi RT 4 RW 4', '-', 'Aktif'),
(56, 67, 'ANG02122024015', 'Ferlina Putri Saleha', '2024-03-16', '2017-02-12', 'Perempuan', 'Mersi RT 3 RW 3', '-', 'Aktif'),
(57, 67, 'ANG09152024016', 'Hafiz Arka Aglin Pradipta', '2024-03-16', '2016-09-15', 'Laki-laki', 'Mersi RT 4 RW 6', '-', 'Aktif'),
(58, 67, 'ANG04052024017', 'Hafiz Syafa Zulfadli', '2024-03-16', '2017-04-05', 'Laki-laki', 'Ledug RT 2 RW 3', '-', 'Aktif'),
(59, 67, 'ANG04242024018', 'Inara Varisha Indratno', '2024-03-16', '2017-04-24', 'Perempuan', 'Mersi RT 3 RW 3', '-', 'Aktif'),
(60, 67, 'ANG11242024019', 'Javier Novan Althaf', '2024-03-16', '2015-11-24', 'Laki-laki', 'Mersi RT 1 RW 5', '-', 'Aktif'),
(61, 67, 'ANG03302024020', 'Jazlan Lamani', '2024-03-16', '2017-03-30', 'Laki-laki', 'Ledug RT 5 RW 2', '-', 'Aktif'),
(62, 67, 'ANG05082024021', 'Kayla Almira Maritsa', '2024-03-16', '2016-05-08', 'Perempuan', 'Mersi RT 4 RW 4', '-', 'Aktif'),
(63, 67, 'ANG07152024022', 'Keinan Eerza Pratama', '2024-03-16', '2016-07-15', 'Laki-laki', 'Mersi RT 3 RW 3', '-', 'Aktif'),
(64, 67, 'ANG04272024023', 'Lucky Dwi Faozi', '2024-03-16', '2016-04-27', 'Laki-laki', 'Berkoh RT 3 RW 1', '-', 'Aktif'),
(65, 67, 'ANG06062024024', 'Mahesa Aji Pradita Tama', '2024-03-16', '2017-06-06', 'Laki-laki', 'Mersi RT 4 RW 3', '-', 'Aktif'),
(66, 67, 'ANG08262024025', 'Majid Ozil Setiawan', '2024-03-16', '2016-08-26', 'Laki-laki', 'Mersi RT 1 RW 3', '-', 'Aktif'),
(67, 67, 'ANG06242024026', 'Muhammad Athariz Lashira Haufanhazza ', '2024-03-16', '2016-06-24', 'Laki-laki', 'Ledug RT 4 RW 6', '', 'Aktif'),
(68, 67, 'ANG07042024027', 'Naufal Aliandi Athoriq', '2024-03-16', '2016-07-04', 'Laki-laki', 'Ledug RT 1 RW 6', '-', 'Aktif'),
(69, 67, 'ANG01232024028', 'Nourin Jannah', '2024-03-16', '2017-01-23', 'Perempuan', 'Pamijen RT 1 RW 4', '-', 'Aktif'),
(70, 67, 'ANG05312024029', 'Prisha Ramadhani', '2024-03-16', '2017-05-31', 'Perempuan', 'Mersi RT 2 RW 3\r\n', '-', 'Aktif'),
(71, 67, 'ANG04262024030', 'Raditya Narendra Pratama', '2024-03-16', '2016-04-26', 'Laki-laki', 'Mersi RT 4 RW 3\r\n', '-', 'Aktif'),
(72, 67, 'ANG10242024031', 'Rendy Ananda Saputra', '2024-03-16', '2016-10-24', 'Laki-laki', 'Mersi RT 4 RW 3', '-', 'Aktif'),
(73, 67, 'ANG05282024032', 'Sahira Aziz Arundati', '2024-03-16', '2016-05-28', 'Perempuan', 'Mersi RT 4 RW 4', '-', 'Aktif'),
(74, 67, 'ANG04242024033', 'Triska Wulandari', '2024-03-16', '2017-04-24', 'Perempuan', 'Jl. Kartaja 1 No 20 A Mersi', '', 'Aktif'),
(75, 67, 'ANG06092024034', 'Zildan Alfarizqi Nugraha', '2024-03-16', '2016-06-09', 'Laki-laki', 'Ledug RT 2 RW 5', '-', 'Aktif'),
(76, 67, 'ANG12302024035', 'Adeeva Afshen Meysha', '2024-03-16', '2015-12-30', 'Perempuan', 'Mersi RT 7 RW 1', '', 'Aktif'),
(77, 67, 'ANG03132024036', 'Adiva Hasna Nur Azizah', '2024-03-16', '2016-03-13', 'Perempuan', 'Jl. Kartaja ll RT 2 RW 3', '', 'Aktif'),
(78, 67, 'ANG01072024037', 'Afia Farkhandah', '2024-03-16', '2016-01-07', 'Perempuan', 'Kedung Paruk RT 1 RW 6', '', 'Aktif'),
(79, 67, 'ANG01252024038', 'Akifa Naila', '2024-03-16', '2015-01-25', 'Perempuan', 'Dukuhwaluh RT 5 RW 6', '-', 'Aktif'),
(80, 67, 'ANG09222024039', 'Alfarizqi Tsani Irawan', '2024-03-16', '2015-09-22', 'Laki-laki', 'Jl. Kartaja 1 RT 3 RW 3\r\n', '', 'Aktif'),
(81, 67, 'ANG11282024040', 'Aisyah Ayudia Inara', '2024-03-16', '2015-11-28', 'Perempuan', 'Ledug RT 6 RW 1', '-', 'Aktif'),
(82, 67, 'ANG09182024041', 'Alif Khoirul Mukhsinun', '2024-03-16', '2015-09-18', 'Laki-laki', 'Jl. Nyi Meleng RT 4 RW 1\r\n', '', 'Aktif'),
(83, 67, 'ANG05092024042', 'Alesha Fikria Rabbani Kahandayani', '2024-03-16', '2015-05-09', 'Perempuan', 'Mersi RT 8 RW 1', '', 'Aktif'),
(84, 67, 'ANG12262024043', 'Alesha Nada Hasanah', '2024-03-16', '2015-12-26', 'Perempuan', 'Jl. DR Gumbreg RT 3 RW \r\n', '', 'Aktif'),
(85, 67, 'ANG02152024044', 'Ammar Zaki Pradipta', '2024-03-16', '2016-02-15', 'Laki-laki', 'Jl. Kartaja ll RT 2 RW 3\r\n', '', 'Aktif'),
(86, 67, 'ANG09192024045', 'Cakra Yusuf Firdaus Putra Karin Wicasana', '2024-03-16', '2015-09-19', 'Laki-laki', 'Perum Purnawira Jl. BKR No 25', '', 'Aktif'),
(87, 67, 'ANG01182024046', 'Defrant Catur Abid', '2024-03-16', '2016-01-18', 'Laki-laki', 'Jl. Kartaja l RT 3 RW 3', '', 'Aktif'),
(88, 67, 'ANG06112024047', 'Hafisah Salsabila', '2024-03-16', '2015-06-11', 'Perempuan', 'Mersi RT 6 RW 5', '-', 'Aktif'),
(89, 67, 'ANG08182024048', 'Iftinah Salwa Yumna', '2024-03-16', '2015-08-18', 'Perempuan', 'Mersi RT 6 RW 1', '-', 'Aktif'),
(90, 67, 'ANG10032024049', 'Lituhayu Husna Hawa', '2024-03-16', '2015-10-03', 'Perempuan', 'Kedung Paruk RT 1 RW 6', '-', 'Aktif'),
(91, 67, 'ANG06202024050', 'Mohamad Attar Nur Annazil', '2024-03-16', '2015-06-20', 'Laki-laki', 'Kedung Paruk RT 1 RW 6', '-', 'Aktif'),
(92, 67, 'ANG02292024051', 'Nabila Rafifah Zahida', '2024-03-16', '2016-02-29', 'Perempuan', 'Bojongsari', '-', 'Aktif'),
(93, 67, 'ANG12252024052', 'Natalizha Alexandra Melody', '2024-03-16', '2015-12-25', 'Perempuan', 'Jl. Adipati Mersi No 96', '', 'Aktif'),
(94, 67, 'ANG11252024053', 'Naufal Ibnu Faeyza', '2024-03-16', '2015-11-25', 'Laki-laki', 'Jl. DR Gumbreg No 897', '', 'Aktif'),
(95, 67, 'ANG12152024054', 'Radetha Bryan Nugraha', '2024-03-16', '2015-12-15', 'Laki-laki', 'Perum Ledug Sejahtera Jl. Yudistira Blo C2', '', 'Aktif'),
(96, 67, 'ANG12102024055', 'Sri Rahayu Salsabila', '2024-03-16', '2015-12-10', 'Perempuan', 'Jl. Adipati Mersi No 18', '', 'Aktif'),
(97, 67, 'ANG11302024056', 'Vinetta Quinnova', '2024-03-16', '2015-11-30', 'Perempuan', 'Jl. DR Gumbreg ', '', 'Aktif'),
(98, 67, 'ANG11292024057', 'Vionanda Riskia', '2024-03-16', '2015-11-29', 'Perempuan', 'Jl. Adipati Mersi', '', 'Aktif'),
(99, 67, 'ANG10182024058', 'Virlan Albi Pratama', '2024-03-16', '2015-10-18', 'Laki-laki', 'Mersi RT 4 RW 3', '-', 'Aktif'),
(100, 67, 'ANG09272024059', 'Zaura Asilla Kamil', '2024-03-16', '2015-09-27', 'Perempuan', 'Mersi RT 7 RW 1', '-', 'Aktif'),
(101, 67, 'ANG03062024060', 'Fauzi Rizki Pratama', '2024-03-16', '2014-03-06', 'Laki-laki', 'Jl. Kartaja I RT 4 RW 3, Mersi', '-', 'Aktif'),
(102, 67, 'ANG02222024061', 'Alesha Zaynaya Orlin', '2024-03-16', '2016-02-22', 'Perempuan', 'Kedung Paruk RT 1 RW 6, Ledug, Kembaran', '', 'Aktif'),
(103, 67, 'ANG06222024062', 'Amelia Putri Ramadhani', '2024-03-16', '2016-06-22', 'Perempuan', 'Jl. KH Abdul Malik RT 1 RW 3, Mersi', '-', 'Aktif'),
(104, 67, 'ANG03162024063', 'Ananta Ranu Rizqi Werdana', '2024-03-16', '2015-03-16', 'Laki-laki', 'Jl. Dr. Gumbreg RT 6 RW 5, Mersi', '-', 'Aktif'),
(105, 67, 'ANG02212024064', 'Ardian Affandi Wijaya', '2024-03-16', '2016-02-21', 'Laki-laki', 'Jl. Martadireja II RT 4 RW 1, Purwokerto Wetan', '-', 'Aktif'),
(106, 67, 'ANG04272024065', 'Arkana Nathanael Gunawan', '2024-03-16', '2016-04-27', 'Laki-laki', 'Perum. Purnawira Ledug, Jl. Perintis No.383', '-', 'Aktif'),
(107, 67, 'ANG07062024066', 'Ashfiyatul Maula', '2024-03-16', '2015-07-06', 'Perempuan', 'Mersi RT 2 RW 2', '-', 'Aktif'),
(108, 67, 'ANG12122024067', 'Athasya Nindia Arundati', '2024-03-16', '2015-12-12', 'Perempuan', 'Mersi RT 2 RW 7', '-', 'Aktif'),
(109, 67, 'ANG03142024068', 'Ayunindya Gendhis Alfathyah', '2024-03-16', '2016-03-14', 'Perempuan', 'Jl. Raden Patah RT 5 RW 5, Ledug', '-', 'Aktif'),
(110, 67, 'ANG04152024069', 'Azalia Ayundhani', '2024-03-16', '2015-04-15', 'Perempuan', 'Jl. Wijaya Kusuma II RT 1 RW 1, Ledug', '-', 'Aktif'),
(111, 67, 'ANG11062024070', 'Chayra Fayyola Askadina', '2024-03-16', '2015-11-06', 'Perempuan', 'Jl. Adipati Mersi No. 37 RT 5 RW 3, Mersi', '', 'Aktif'),
(112, 67, 'ANG08242024071', 'Faiz Kenzie Sulistyo', '2024-03-16', '2015-08-24', 'Laki-laki', 'Kedung Paruk RT 2 RW 6, Ledug, Kembaran', '-', 'Aktif'),
(113, 67, 'ANG05142024072', 'Firdaus Rovi Alfatih', '2024-03-16', '2015-05-14', 'Laki-laki', 'Ledug RT 1 RW 2, Kembaran', '-', 'Aktif'),
(114, 67, 'ANG02082024073', 'Ita Vanesia Putri', '2024-03-16', '2015-02-08', 'Perempuan', 'Jl. Nyi Meleng RT 1 RW 1, Mersi', '-', 'Aktif'),
(115, 67, 'ANG05062024074', 'Mahesha Gema Prasetyo', '2024-03-16', '2015-05-06', 'Laki-laki', 'Jl. Nyi Meleng RT 8 RW 1, Mersi', '-', 'Aktif'),
(116, 67, 'ANG07172024075', 'Najma Karima Fauziah', '2024-03-16', '2015-07-17', 'Perempuan', 'Kedung Paruk RT 5 RW 6, Ledug, Kembaran', '-', 'Aktif'),
(117, 67, 'ANG02162024076', 'Nanda Mahesa Putra', '2024-03-16', '2016-02-16', 'Laki-laki', 'Jl. Arsantaka No. 2 RT 4 RW 4, Arcawinangun', '', 'Aktif'),
(118, 67, 'ANG02152024077', 'Olinda Zamzami Pribadi', '2024-03-16', '2016-02-15', 'Perempuan', 'Jl. KH Abdul Malik No. 22  RT 4 RW 1, Mersi', '', 'Aktif'),
(119, 67, 'ANG11092024078', 'Raffaza Hassan Triono Putra', '2024-03-16', '2015-11-09', 'Laki-laki', 'Jl. Adipati Mersi RT 1 RW 5, Mersi', '-', 'Aktif'),
(120, 67, 'ANG04192024079', 'Reynand Rarasing Arya Ghosan', '2024-03-16', '2015-04-19', 'Laki-laki', 'Mersi RT 2 RW 6', '-', 'Aktif'),
(121, 67, 'ANG03292024080', 'Syifa Aulia Salsabila', '2024-03-16', '2016-03-29', 'Perempuan', 'Kedung Paruk RT 1 RW 6, Ledug, Kembaran', '', 'Aktif'),
(122, 67, 'ANG05122024081', 'Yumna Qotrunnada Fonybasalwa', '2024-03-16', '2015-05-12', 'Perempuan', 'Jl. Pemuda Blok I No.2 RT 6 RW 9, Ledug', '-', 'Aktif'),
(123, 67, 'ANG02112024082', 'Zikri Rafa Akbar Hamizan', '2024-03-16', '2016-02-11', 'Laki-laki', 'Jl. Adipati Mersi RT 1 RW 5, Mersi', '', 'Aktif'),
(124, 67, 'ANG10042024083', 'Umar Hasan Al Marisi', '2024-03-16', '2014-10-04', 'Laki-laki', 'Jl. Dr Gumbreg No 7  RT 5 RW 6', '', 'Aktif');

-- --------------------------------------------------------

--
-- Struktur dari tabel `t_buku`
--

CREATE TABLE `t_buku` (
  `id_t_buku` int(11) NOT NULL,
  `nama_buku` varchar(128) NOT NULL,
  `jenis` varchar(60) NOT NULL,
  `penulis` varchar(250) NOT NULL,
  `penerbit` varchar(64) NOT NULL,
  `tahun_terbit` year(4) NOT NULL,
  `harga` int(8) NOT NULL COMMENT 'Untuk perhitungan denda',
  `kode_rak` varchar(3) NOT NULL,
  `stok` int(11) NOT NULL,
  `sinopsis` longtext DEFAULT NULL,
  `gambar` longtext DEFAULT NULL,
  `create_date` date NOT NULL,
  `create_by` varchar(3) NOT NULL COMMENT 'Username',
  `update_date` datetime DEFAULT NULL,
  `update_by` varchar(3) DEFAULT NULL COMMENT 'Username'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `t_buku`
--

INSERT INTO `t_buku` (`id_t_buku`, `nama_buku`, `jenis`, `penulis`, `penerbit`, `tahun_terbit`, `harga`, `kode_rak`, `stok`, `sinopsis`, `gambar`, `create_date`, `create_by`, `update_date`, `update_by`) VALUES
(20, 'Pengantar Ilmu Tafsir', 'Agama', 'Drs. Mashuri Sirojuddin Iqbal &amp; Drs. A. Fudlali', 'Angkasa Bandung', '2005', 0, '-', 0, 'Jadi,&nbsp;tidak&nbsp;semua&nbsp;orang&nbsp;dapat&nbsp;menafsirkan&nbsp;ayat-ayat&nbsp;Allah&nbsp;dalam&nbsp;Al-Quran&nbsp;maupun&nbsp;hadits-hadits&nbsp;Rasulullah&nbsp;saw&nbsp;secara&nbsp;sembarangan&nbsp;tanpa&nbsp;didasarkan&nbsp;kepada&nbsp;ilmu&nbsp;tafsir.&nbsp;Semua&nbsp;upaya&nbsp;penafsiran&nbsp;Al-Qur&#039;an&nbsp;harus&nbsp;dilandaskan&nbsp;pada&nbsp;ilmu&nbsp;tafsir.&nbsp;Di&nbsp;dalam&nbsp;Buku&nbsp;Pengantar&nbsp;liniu&nbsp;Tafsir&nbsp;ini,&nbsp;pembaca&nbsp;akan&nbsp;dibawa&nbsp;kepada&nbsp;pembelajaran&nbsp;dan&nbsp;penguasaan&nbsp;aspek-aspek&nbsp;yang&nbsp;harus&nbsp;dikuasai&nbsp;apabila&nbsp;seseorang&nbsp;akan&nbsp;melakukan&nbsp;penafsiran&nbsp;suatu&nbsp;ayat&nbsp;atau&nbsp;hadits&nbsp;tertentu.&nbsp;Misalnya,&nbsp;para&nbsp;penafsir&nbsp;harus&nbsp;menguasai&nbsp;ilmu&nbsp;bahasa&nbsp;Arab&nbsp;dan&nbsp;cabang-cabangnya,&nbsp;memiliki&nbsp;kemampuan&nbsp;mengkaji&nbsp;as-Sunnah&nbsp;atau&nbsp;Hadits,&nbsp;mempunyai&nbsp;akidah&nbsp;yang&nbsp;benar,&nbsp;tidak&nbsp;dipengaruhi&nbsp;dan&nbsp;dimotivasi&nbsp;oleh&nbsp;hawa&nbsp;nafsu&nbsp;atau&nbsp;motif&nbsp;tertentu,&nbsp;serta&nbsp;harus&nbsp;menguasai&nbsp;minimal&nbsp;15&nbsp;cabang&nbsp;ilmu,&nbsp;seperti&nbsp;ilmu&nbsp;Lughah,&nbsp;ilmu&nbsp;Nahwu,&nbsp;ilmu&nbsp;Sharaf/Tashrif,&nbsp;Ilmu&nbsp;Ma&#039;ani,&nbsp;Ilmu&nbsp;Qiraat,&nbsp;dan&nbsp;sebagainya.', '65eee665c123f.jpg', '2024-03-11', '', '2024-03-16 00:00:00', 'adm'),
(21, '90 Eksperimen', 'Pengembangan Diri', 'Anita van Saan', 'Tiga Serangkai Pustaka Mandiri', '2008', 0, '-', 0, '90 eksperimen akan mengantarkan kalian menjadi peneliti, sekaligus memberi pengetahuan dasar tentang berbagai fenomena pengetahuan alam. Kalian akan belajar bagaimana tanaman tumbuh, bagaimana terjadinya badai, atau bagaimana kalian mendapatkan air minum di daerah yang kering kerontang. Kalian juga akan belajar membuat tinta rahasia, permen karamel, dan gula batu. Eksperimen-eksperimen di dalam buku ini sangat mudah untuk dipraktikkan oleh anak-anak dan menggunakan bahan-bahan sederhana. Penjelasan dari setiap eksperimen jelas dan mudah dipahami, lengkap dengan ilustrasi yang menarik.', '65eef59950b83.jpg', '2024-03-11', '', '2024-03-12 00:00:00', ''),
(23, 'Kisah Teladan 25 Nabi &amp; Rasul', 'Agama', 'Burhan Rahimsyah', 'Lintas Media', '2006', 0, '-', 0, 'Mengapa&nbsp;kita&nbsp;wajib&nbsp;mengimani&nbsp;para&nbsp;Nabi&nbsp;dan&nbsp;Rasul&nbsp;yang&nbsp;25&nbsp;orang?&nbsp;Karena&nbsp;pada&nbsp;diri&nbsp;mereka&nbsp;terdapat&nbsp;contoh&nbsp;teladan&nbsp;yang&nbsp;baik,&nbsp;bahkan&nbsp;kerusakan&nbsp;moral-akhlak&nbsp;para&nbsp;umat&nbsp;terdahulu&nbsp;tak&nbsp;jauh&nbsp;berbeda&nbsp;dengan&nbsp;umat&nbsp;zaman&nbsp;sekarang.&nbsp;Maka&nbsp;dengan&nbsp;membaca&nbsp;kisah&nbsp;para&nbsp;Nabi&nbsp;dan&nbsp;Rasul&nbsp;tersebut&nbsp;kita&nbsp;dapat&nbsp;lebih&nbsp;berhati-hati&nbsp;dan&nbsp;bersabar&nbsp;dalam&nbsp;menghadapi&nbsp;tantangan&nbsp;dan&nbsp;godaan.', '65ef037dc6bb9.jpg', '2024-03-11', '', '2024-03-16 00:00:00', 'adm'),
(24, 'Dongeng Putri Salju dan 19 Dongeng Populer Lainnya', 'Fiksi', 'Titis Asmarandana', 'Dua Media', '0000', 0, '-', 0, '-', '65ef054e32c9f.jpg', '2024-03-11', '', '2024-03-16 00:00:00', 'adm'),
(26, 'Seni Tari Tradisional (Provinsi Sulawesi Selatan, NTB dan NTT)', 'Pengetahuan Umum', 'Dewi A., Risma R., dan Budi N.', 'PT Sarana Panca Karya Nusa', '2009', 0, '-', 0, '-', '65efc995f220b.jpeg', '2024-03-12', '', '2024-03-16 00:00:00', 'adm'),
(27, 'Aljabar For Dummies', 'Pengetahuan Umum', 'Mary Jane Sterling', 'Pakar Raya', '2010', 0, '-', 0, '-', '65efd8919f3f3.jpg', '2024-03-12', '', '2024-03-16 00:00:00', 'adm'),
(28, 'Dasar-dasar Mesin Pendingin', 'Pengetahuan Umum', 'Drs. Sumanto, M.A.', 'C.V ANDI OFFSET', '2004', 0, '-', 0, '-', '65efd9e6be4eb.jpg', '2024-03-12', '', '2024-03-16 00:00:00', 'adm'),
(29, 'Belajar kepada Mereka yang Pantang Menyerah', 'Fiksi', 'A. Ruhimat', 'Tiga Serangkai', '2009', 0, '-', 0, 'Seakan mendapat semangat baru . Bob membuka matanya. Serta-merta ia melompat-lompat ke depan. Akhirnya, dengan perjuangan berat, Bob berhasil mencapai garis finish. Gemuruh tepuk tangan penonton pun terdengar membahana. Bob telah berhasil menyelesaikan lomba. Lebih dari itu, Bob bahkan tercatat di Guiness Book of Record sebagai satu-satunya orang cacat yang berhasil menyelesaikan lomba lari maraton. Serangkaian kisah unik lainnya tersaji dalam buku ini. Intinya, tentang perjuangan hidup. Segala rintangan dan keterbatasan akan senantiasa menghampiri perjalanan kita. Namun, hal itu bukanlah alasan untuk menyerah. Ayo, tetap semangat.', '65efdd395ee8a.jpeg', '2024-03-12', '', '2024-03-12 00:00:00', ''),
(30, 'Si Tukang Sablon', 'Fiksi', 'Seno Subro', 'Tiga Serangkai', '2008', 0, '-', 1, '-', '65f05cc67be81.jpg', '2024-03-12', '', '2024-03-12 00:00:00', ''),
(31, 'Riwayat Nabi Muhammad saw dan Tempat-tempat Suci Agama Islam', 'Agama', 'H.M. Doddy Fachrurozie, M.S.SH', 'Penerbit Angkasa Bandung', '2000', 0, '-', 2, '-', '65f05dcfc5c49.jpg', '2024-03-12', '', '2024-03-16 00:00:00', 'adm'),
(37, 'Beraneka Ragam Reptil', 'Pengetahuan Umum', 'Jodi Andrea', 'PT Sandiarta Sukses', '2011', 0, '-', 1, '-', '65f4f7884ee9b.jpeg', '2024-03-16', 'adm', '2024-03-16 00:00:00', 'adm'),
(38, 'Seri Ensiklopedia Anak A-Z Matematika', 'Pengetahuan Umum', 'David Glover', 'Grafindo Media Pratama', '2004', 0, '-', 1, 'Seri&nbsp;Ensiklopedia&nbsp;Anak&nbsp;A-Z&nbsp;Matematika&nbsp;terdiri&nbsp;atas&nbsp;kurang&nbsp;lebih&nbsp;300&nbsp;istilah&nbsp;yang&nbsp;disusun&nbsp;secara&nbsp;alfabetis,&nbsp;merupakan&nbsp;referensi&nbsp;untuk&nbsp;anak&nbsp;yang&nbsp;sangat&nbsp;berharga&nbsp;dalam&nbsp;membantu&nbsp;memperkaya&nbsp;kosakata&nbsp;matematika.', '65f4f9a4060b8.jpeg', '2024-03-16', 'adm', '2024-03-16 00:00:00', 'adm'),
(39, 'Atlas Indonesia dan Dunia', 'Pengetahuan Umum', 'Nita Kurniati SPsi, Anisa Utami Dewi SSi, dan M. Dimyati BA', 'PT Fitratama Sempana', '2006', 0, '-', 1, '-', '65f4faa157f7c.jpeg', '2024-03-16', 'adm', '2024-03-16 00:00:00', 'adm'),
(40, 'Indahnya Surga Pedihnya Siksa Neraka', 'Agama', 'MB. Rahimsyah,AR', 'Media Pustaka', '0000', 0, '-', 1, 'Ada&nbsp;kehidupan&nbsp;lagi&nbsp;setelah&nbsp;mati.&nbsp;Yang&nbsp;beriman,&nbsp;bertaqwa&nbsp;dan&nbsp;beramal&nbsp;shaleh&nbsp;akan&nbsp;ditempatkan&nbsp;ke&nbsp;dalam&nbsp;Surga&nbsp;beserta&nbsp;keindahan&nbsp;dan&nbsp;kenikmatannya.&nbsp;Para&nbsp;pendosa,&nbsp;ahli&nbsp;maksiat&nbsp;mati&nbsp;sebelum&nbsp;bertobat&nbsp;maka&nbsp;ia&nbsp;akan&nbsp;dimasukkan&nbsp;ke&nbsp;dalam&nbsp;neraka&nbsp;beserta&nbsp;kepedihan&nbsp;siksaannya.', '65f4fc915d5a5.jpeg', '2024-03-16', 'adm', '2024-03-16 00:00:00', 'adm'),
(41, 'Khazanah Pendidikan Agama Islam', 'Agama', 'M.A. Maksum', 'Tiga Serangkai', '2008', 0, '-', 4, '-', '65f4fd635d5df.jpeg', '2024-03-16', 'adm', '2024-03-16 00:00:00', 'adm'),
(42, 'Khazanah Sastra Melayu Klasik', 'Pengetahuan Umum', 'E. Kosasih, M.Pd', 'Nobel Edumedia', '2012', 0, '-', 1, 'Bangsa&nbsp;Indonesia&nbsp;termasuk&nbsp;dalam&nbsp;rumpun&nbsp;Melayu.&nbsp;Oleh&nbsp;karena&nbsp;itu,&nbsp;kalau&nbsp;mau&nbsp;belajar&nbsp;kesastraan&nbsp;Indonesia,&nbsp;mau&nbsp;tidak&nbsp;mau&nbsp;mesti&nbsp;belajar&nbsp;Sastra&nbsp;Melayu.&nbsp;Karena&nbsp;dari&nbsp;sanalah&nbsp;lahir&nbsp;para&nbsp;pujangga&nbsp;dari&nbsp;berbagai&nbsp;angkatan.&nbsp;Tetapi,&nbsp;dalam&nbsp;perkembangannya&nbsp;ada&nbsp;juga&nbsp;unsur-unsur&nbsp;budaya&nbsp;di&nbsp;luar&nbsp;Melayu&nbsp;yang&nbsp;saling&nbsp;mempengaruhi.&nbsp;Misalnya,&nbsp;sastra&nbsp;Jawa,&nbsp;Hindu&nbsp;dan&nbsp;Islam.', '65f5006ce2312.jpeg', '2024-03-16', 'adm', '2024-03-16 00:00:00', 'adm'),
(43, 'Anak Merapi', 'Fiksi', 'H.B Supiyo', 'Aqua Press', '0000', 0, '-', 1, '-', '65f507d5deab6.jpeg', '2024-03-16', 'adm', '2024-03-16 00:00:00', 'adm'),
(44, 'Matematika Dasar dan Pra-Aljabar', 'Pengetahuan Umum', 'Jerry Bobrow, Ph.D', 'Pakar Raya', '2004', 0, '-', 1, '-', '65f5093bda05d.jpeg', '2024-03-16', 'adm', '2024-03-16 00:00:00', 'adm'),
(45, 'Hidup Rukun', 'Pengetahuan Umum', 'Irene Maria Juli Astuti', 'Kemendikbud', '2017', 0, '-', 5, '-', '65f50a77ca50b.jpeg', '2024-03-16', 'adm', '2024-03-16 00:00:00', 'adm'),
(46, 'Bermain di Lingkunganku', 'Pengetahuan Umum', 'Taufina', 'Kemendikbud', '2017', 0, '-', 5, '-', '65f50b311aaa7.jpeg', '2024-03-16', 'adm', '2024-03-16 00:00:00', 'adm'),
(47, 'Peduli Terhadap Makhluk Hidup', 'Pengetahuan Umum', 'Angi St. Anggari, Afriki, Dara Retno Wulan, Nuniek Puspitawati, Lely Mifthachul Khasanah, dan Santi Hendriyeti', 'Kemendikbud', '2016', 0, '-', 5, '-', '65f50cde45504.jpeg', '2024-03-16', 'adm', '2024-03-16 00:00:00', 'adm'),
(48, 'Berbagai Pekerjaan', 'Pengetahuan Umum', 'Angi St. Anggari, Afriki, Dara Retno Wulan, Nuniek Puspitawati, Lely Mifthachul Khasanah, dan Santi Hendriyeti', 'Kemendikbud', '2016', 0, '-', 5, '-', '65f5115ba1f7a.jpeg', '2024-03-16', 'adm', '2024-03-16 00:00:00', 'adm'),
(49, 'Pengalamanku', 'Komputer', 'Taufina', 'Kemendikbud', '2017', 0, '-', 5, '-', '65f513c14d1f4.jpeg', '2024-03-16', 'adm', '2024-03-16 00:00:00', 'adm'),
(50, 'Pahlawanku', ' Pengetahuan Umum', 'Angi St. Anggari, Afriki, Dara Retno Wulan, Nuniek Puspitawati, Lely Mifthachul Khasanah, dan Santi Hendriyeti', 'Kemendikbud', '2016', 0, '-', 5, '-', '65f51576a1fca.jpeg', '2024-03-16', 'adm', '2024-03-16 00:00:00', 'adm'),
(51, 'Lingkungan Sahabat Kita', ' Pengetahuan Umum', 'Heny Kusumawati', 'Kemendikbud', '2017', 0, '-', 5, '-', '65f51655e058d.jpeg', '2024-03-16', 'adm', '2024-03-16 00:00:00', 'adm'),
(52, 'Benda-Benda di Sekitar Kita', ' Pengetahuan Umum', 'Ari Subekti', 'Kemendikbud', '2017', 0, '-', 5, '-', '65f517544f546.jpeg', '2024-03-16', 'adm', '2024-03-16 00:00:00', 'adm'),
(53, 'Sains untuk Sekolah Dasar Kelas 5', 'Komputer', 'Abitur A.', 'Penerbit Tropica', '2004', 0, '-', 1, '-', '65f518bb991e4.jpeg', '2024-03-16', 'adm', '2024-03-16 00:00:00', 'adm'),
(54, 'Buku Siswa Matematika untuk SD/MI Kelas V', ' Pengetahuan Umum', 'Suparmin, Kurniawati, dan Sa&#039;adah Nuraini', 'Mediatama', '2017', 0, '-', 5, '-', '65f51b82c1b85.jpeg', '2024-03-16', 'adm', '2024-03-16 00:00:00', 'adm'),
(55, 'Pendidikan Jasmani Olahraga dan Kesehatan untuk SD/MI Kelas II', 'Komputer', 'Sumarya dan Eso Suwarso', 'PT. Arya Duta', '2010', 0, '-', 1, '-', '65f51cd4ee72f.jpeg', '2024-03-16', 'adm', '2024-03-16 00:00:00', 'adm');

-- --------------------------------------------------------

--
-- Struktur dari tabel `t_detil_pinjam`
--

CREATE TABLE `t_detil_pinjam` (
  `id_t_detil_pinjam` int(10) NOT NULL,
  `id_t_peminjaman` int(11) NOT NULL,
  `id_t_buku` int(11) NOT NULL,
  `tgl_kembali` datetime DEFAULT NULL,
  `kondisi` varchar(10) DEFAULT NULL COMMENT 'bagus, rusak, hilang',
  `denda` int(11) DEFAULT NULL COMMENT '30% dari harga buku jika rusak',
  `qty` int(8) NOT NULL,
  `keterangan` varchar(64) DEFAULT NULL,
  `update_date` datetime DEFAULT NULL,
  `update_by` varchar(3) DEFAULT NULL COMMENT 'Session'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `t_detil_pinjam`
--

INSERT INTO `t_detil_pinjam` (`id_t_detil_pinjam`, `id_t_peminjaman`, `id_t_buku`, `tgl_kembali`, `kondisi`, `denda`, `qty`, `keterangan`, `update_date`, `update_by`) VALUES
(119, 61, 20, '2024-03-18 08:00:00', 'Bagus', 0, 1, NULL, '2024-03-17 09:57:52', 'adm'),
(120, 61, 21, '2024-03-18 08:00:00', 'Bagus', 0, 1, NULL, '2024-03-17 09:57:52', 'adm'),
(121, 61, 23, '2024-03-18 08:00:00', 'Bagus', 0, 1, NULL, '2024-03-17 09:57:52', 'adm'),
(122, 62, 24, '2024-03-22 08:00:00', 'Bagus', 0, 1, NULL, '2024-03-21 12:53:34', 'adm'),
(123, 62, 26, '2024-03-22 08:00:00', 'Bagus', 0, 1, NULL, '2024-03-21 12:53:34', 'adm'),
(124, 62, 27, '2024-03-22 08:00:00', 'Bagus', 0, 1, NULL, '2024-03-21 12:53:34', 'adm'),
(125, 63, 28, '2024-04-17 08:00:00', 'Bagus', 0, 1, NULL, '2024-04-03 10:27:34', 'adm'),
(126, 63, 29, '2024-04-17 08:00:00', 'Bagus', 0, 1, NULL, '2024-04-03 10:27:34', 'adm');

-- --------------------------------------------------------

--
-- Struktur dari tabel `t_detil_pinjam_history`
--

CREATE TABLE `t_detil_pinjam_history` (
  `id_t_detil_pinjam` int(10) NOT NULL DEFAULT 0,
  `id_t_peminjaman` int(11) NOT NULL,
  `id_t_buku` int(11) NOT NULL,
  `tgl_kembali` datetime DEFAULT NULL,
  `kondisi` varchar(10) DEFAULT NULL COMMENT 'bagus, rusak, hilang',
  `denda` int(11) DEFAULT NULL COMMENT '30% dari harga buku jika rusak',
  `qty` int(8) NOT NULL,
  `keterangan` varchar(64) DEFAULT NULL,
  `update_date` datetime DEFAULT NULL,
  `update_by` varchar(3) DEFAULT NULL COMMENT 'Session'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `t_detil_pinjam_history`
--

INSERT INTO `t_detil_pinjam_history` (`id_t_detil_pinjam`, `id_t_peminjaman`, `id_t_buku`, `tgl_kembali`, `kondisi`, `denda`, `qty`, `keterangan`, `update_date`, `update_by`) VALUES
(94, 44, 1, '2023-12-03 00:00:00', 'Bagus', 0, 1, '', '2023-12-02 00:00:00', 'adm'),
(97, 47, 1, '2023-12-03 00:00:00', 'Bagus', 0, 1, '', '2023-12-03 00:00:00', 'adm'),
(98, 48, 1, '2023-12-03 00:00:00', 'Bagus', 0, 1, '', '2023-12-03 00:00:00', 'adm'),
(103, 52, 1, '2024-03-06 10:01:41', 'Bagus', 0, 5, '', '2024-03-06 10:01:20', 'adm'),
(104, 52, 2, '2024-03-06 10:01:41', 'Bagus', 0, 5, '', '2024-03-06 10:01:20', 'adm'),
(109, 55, 4, '2024-03-06 10:34:57', 'Bagus', 0, 5, '', '2024-03-06 10:32:49', 'adm'),
(110, 56, 1, '2024-03-06 10:39:46', 'Bagus', 0, 2, '', '2024-03-06 10:38:18', 'adm'),
(111, 56, 2, '2024-03-06 10:39:46', 'Bagus', 0, 2, '', '2024-03-06 10:38:18', 'adm'),
(113, 58, 2, '2024-03-11 14:45:31', 'Bagus', 0, 2, '', '2024-03-06 10:45:03', 'adm'),
(105, 53, 1, '2024-03-11 14:46:21', 'Bagus', 0, 5, '', '2024-03-06 10:01:50', 'adm'),
(106, 53, 2, '2024-03-11 14:46:21', 'Bagus', 0, 5, '', '2024-03-06 10:01:50', 'adm'),
(117, 60, 23, '2024-03-17 09:57:30', 'Bagus', 0, 1, '', '2024-03-17 09:37:46', 'adm'),
(118, 60, 27, '2024-03-17 09:57:30', 'Bagus', 0, 1, '', '2024-03-17 09:37:46', 'adm'),
(114, 59, 20, '2024-03-17 09:57:35', 'Bagus', 0, 1, '', '2024-03-17 08:45:57', 'adm'),
(115, 59, 21, '2024-03-17 09:57:35', 'Bagus', 0, 1, '', '2024-03-17 08:45:57', 'adm'),
(116, 59, 31, '2024-03-17 09:57:35', 'Bagus', 0, 1, '', '2024-03-17 08:45:57', 'adm');

-- --------------------------------------------------------

--
-- Struktur dari tabel `t_peminjaman`
--

CREATE TABLE `t_peminjaman` (
  `id_t_peminjaman` int(11) NOT NULL,
  `no_peminjaman` varchar(10) NOT NULL,
  `id_t_anggota` int(11) NOT NULL,
  `tgl_pinjam` datetime NOT NULL,
  `tgl_kembali` datetime DEFAULT NULL COMMENT 'By System',
  `total_denda` int(11) DEFAULT NULL,
  `create_date` date NOT NULL,
  `create_by` varchar(3) NOT NULL COMMENT 'Username Staff',
  `update_date` date DEFAULT NULL,
  `update_by` varchar(3) DEFAULT NULL COMMENT 'Username Staff'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `t_peminjaman`
--

INSERT INTO `t_peminjaman` (`id_t_peminjaman`, `no_peminjaman`, `id_t_anggota`, `tgl_pinjam`, `tgl_kembali`, `total_denda`, `create_date`, `create_by`, `update_date`, `update_by`) VALUES
(61, 'PJ-1000001', 45, '2024-03-17 09:57:52', '2024-03-18 08:00:00', NULL, '2024-03-17', 'adm', '2024-03-17', 'adm'),
(62, 'PJ-1000002', 42, '2024-03-21 12:53:34', '2024-03-22 08:00:00', NULL, '2024-03-21', 'adm', '2024-03-21', 'adm'),
(63, 'PJ-1000003', 124, '2024-04-03 10:27:34', '2024-04-17 08:00:00', NULL, '2024-04-03', 'adm', '2024-04-03', 'adm');

-- --------------------------------------------------------

--
-- Struktur dari tabel `t_peminjaman_history`
--

CREATE TABLE `t_peminjaman_history` (
  `id_t_peminjaman` int(11) NOT NULL DEFAULT 0,
  `no_peminjaman` varchar(10) NOT NULL,
  `id_t_anggota` int(11) NOT NULL,
  `tgl_pinjam` date NOT NULL,
  `tgl_kembali` date DEFAULT NULL COMMENT 'By System',
  `total_denda` int(11) DEFAULT NULL,
  `create_date` date NOT NULL,
  `create_by` varchar(3) NOT NULL COMMENT 'Username Staff',
  `update_date` date DEFAULT NULL,
  `update_by` varchar(3) DEFAULT NULL COMMENT 'Username Staff'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `t_peminjaman_history`
--

INSERT INTO `t_peminjaman_history` (`id_t_peminjaman`, `no_peminjaman`, `id_t_anggota`, `tgl_pinjam`, `tgl_kembali`, `total_denda`, `create_date`, `create_by`, `update_date`, `update_by`) VALUES
(44, 'PJ-1000004', 20, '2023-12-02', '2023-12-02', 0, '2023-12-02', 'adm', '0000-00-00', '202'),
(47, 'PJ-1000002', 20, '2023-12-03', '2023-12-03', 0, '2023-12-03', 'adm', '0000-00-00', '202'),
(48, 'PJ-1000001', 20, '2023-12-03', '2023-12-03', 0, '2023-12-03', 'adm', '0000-00-00', '202'),
(50, 'PJ-1000001', 25, '2023-12-03', '2023-12-03', 0, '2023-12-03', 'adm', '0000-00-00', '202'),
(52, 'PJ-1000001', 25, '2024-03-06', '2024-03-20', 0, '2024-03-06', 'adm', '0000-00-00', '202'),
(55, 'PJ-1000003', 25, '2024-03-06', '2024-03-06', 0, '2024-03-06', 'adm', '0000-00-00', '202'),
(56, 'PJ-1000002', 25, '2024-03-06', '2024-03-06', 0, '2024-03-06', 'adm', '0000-00-00', '202'),
(58, 'PJ-1000002', 28, '2024-03-06', '2024-03-06', 0, '2024-03-06', 'adm', '0000-00-00', '202'),
(53, 'PJ-1000001', 25, '2024-03-06', '2024-03-20', 0, '2024-03-06', 'adm', '0000-00-00', '202'),
(60, 'PJ-1000002', 44, '2024-03-17', '2024-03-31', 0, '2024-03-17', 'adm', '0000-00-00', '202'),
(59, 'PJ-1000001', 124, '2024-03-17', '2024-03-31', 0, '2024-03-17', 'adm', '0000-00-00', '202');

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_detil_pinjam`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `v_detil_pinjam` (
`id_t_peminjaman` int(11)
,`id_t_detil_pinjam` int(10)
,`id_t_buku` int(11)
,`nama_buku` varchar(128)
,`penulis` varchar(250)
,`harga` int(8)
,`tgl_kembali` datetime
,`qty` int(8)
,`kondisi` varchar(10)
,`denda` int(11)
,`keterangan` varchar(64)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_history_peminjaman`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `v_history_peminjaman` (
`id_t_anggota` int(11)
,`no_anggota` varchar(14)
,`nama` varchar(60)
,`tgl_daftar` date
,`tgl_terakhir_pinjam` datetime
);

-- --------------------------------------------------------

--
-- Struktur untuk view `v_detil_pinjam`
--
DROP TABLE IF EXISTS `v_detil_pinjam`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_detil_pinjam`  AS SELECT `a`.`id_t_peminjaman` AS `id_t_peminjaman`, `b`.`id_t_detil_pinjam` AS `id_t_detil_pinjam`, `c`.`id_t_buku` AS `id_t_buku`, `c`.`nama_buku` AS `nama_buku`, `c`.`penulis` AS `penulis`, `c`.`harga` AS `harga`, `b`.`tgl_kembali` AS `tgl_kembali`, `b`.`qty` AS `qty`, `b`.`kondisi` AS `kondisi`, `b`.`denda` AS `denda`, `b`.`keterangan` AS `keterangan` FROM ((`t_peminjaman` `a` join `t_detil_pinjam` `b` on(`a`.`id_t_peminjaman` = `b`.`id_t_peminjaman`)) join `t_buku` `c` on(`b`.`id_t_buku` = `c`.`id_t_buku`)) ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_history_peminjaman`
--
DROP TABLE IF EXISTS `v_history_peminjaman`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_history_peminjaman`  AS SELECT `b`.`id_t_anggota` AS `id_t_anggota`, `b`.`no_anggota` AS `no_anggota`, `b`.`nama` AS `nama`, `b`.`tgl_daftar` AS `tgl_daftar`, `a`.`tgl_pinjam` AS `tgl_terakhir_pinjam` FROM (`t_anggota` `b` left join `t_peminjaman` `a` on(`a`.`id_t_anggota` = `b`.`id_t_anggota`)) ORDER BY `a`.`tgl_pinjam` DESC ;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `notification`
--
ALTER TABLE `notification`
  ADD PRIMARY KEY (`id_notif`);

--
-- Indeks untuk tabel `p_role`
--
ALTER TABLE `p_role`
  ADD PRIMARY KEY (`id_p_role`);

--
-- Indeks untuk tabel `t_account`
--
ALTER TABLE `t_account`
  ADD PRIMARY KEY (`id_t_account`);

--
-- Indeks untuk tabel `t_anggota`
--
ALTER TABLE `t_anggota`
  ADD PRIMARY KEY (`id_t_anggota`);

--
-- Indeks untuk tabel `t_buku`
--
ALTER TABLE `t_buku`
  ADD PRIMARY KEY (`id_t_buku`);

--
-- Indeks untuk tabel `t_detil_pinjam`
--
ALTER TABLE `t_detil_pinjam`
  ADD PRIMARY KEY (`id_t_detil_pinjam`);

--
-- Indeks untuk tabel `t_peminjaman`
--
ALTER TABLE `t_peminjaman`
  ADD PRIMARY KEY (`id_t_peminjaman`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `notification`
--
ALTER TABLE `notification`
  MODIFY `id_notif` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `p_role`
--
ALTER TABLE `p_role`
  MODIFY `id_p_role` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `t_account`
--
ALTER TABLE `t_account`
  MODIFY `id_t_account` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT untuk tabel `t_anggota`
--
ALTER TABLE `t_anggota`
  MODIFY `id_t_anggota` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=127;

--
-- AUTO_INCREMENT untuk tabel `t_buku`
--
ALTER TABLE `t_buku`
  MODIFY `id_t_buku` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT untuk tabel `t_detil_pinjam`
--
ALTER TABLE `t_detil_pinjam`
  MODIFY `id_t_detil_pinjam` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=127;

--
-- AUTO_INCREMENT untuk tabel `t_peminjaman`
--
ALTER TABLE `t_peminjaman`
  MODIFY `id_t_peminjaman` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
