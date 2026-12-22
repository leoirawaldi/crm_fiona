-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 25, 2024 at 03:18 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `crm_fiona`
--

-- --------------------------------------------------------

--
-- Table structure for table `background`
--

CREATE TABLE `background` (
  `gambar` varchar(255) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `background`
--

INSERT INTO `background` (`gambar`) VALUES
('img_background/');

-- --------------------------------------------------------

--
-- Table structure for table `banner`
--

CREATE TABLE `banner` (
  `id_banner` int(5) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `url` varchar(100) NOT NULL,
  `aktif` enum('Ya','Tidak') NOT NULL DEFAULT 'Ya',
  `gambar` varchar(100) NOT NULL,
  `tgl_posting` date NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Dumping data for table `banner`
--

INSERT INTO `banner` (`id_banner`, `judul`, `username`, `url`, `aktif`, `gambar`, `tgl_posting`) VALUES
(1, 'Judul1', 'admin', '#', 'Ya', 'banner_arla.jpg', '2017-09-03'),
(2, 'Judul2', 'admin', '#', 'Ya', 'banner001.jpg', '2017-09-03'),
(3, 'Judul3', 'admin', '#', 'Ya', 'banner002.jpg', '2017-09-03'),
(4, 'Judul4', 'admin', '#', 'Ya', 'banner003.jpg', '2017-09-03'),
(5, 'Judul5', 'admin', '#', 'Ya', 'banner004.jpg', '2017-09-03'),
(6, 'Judul6', 'admin', '#', 'Ya', 'banner005.jpg', '2017-09-03');

-- --------------------------------------------------------

--
-- Table structure for table `blog`
--

CREATE TABLE `blog` (
  `id_blog` int(5) NOT NULL,
  `id_kategoriblog` int(5) NOT NULL,
  `username` varchar(30) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `sub_judul` varchar(100) NOT NULL,
  `judul_seo` varchar(100) NOT NULL,
  `headline` enum('Y','N') NOT NULL DEFAULT 'Y',
  `isi_blog` text NOT NULL,
  `keterangan_gambar` text NOT NULL,
  `youtube` varchar(100) NOT NULL,
  `hari` varchar(20) NOT NULL,
  `tanggal` date NOT NULL,
  `jam` time NOT NULL,
  `gambar` varchar(100) NOT NULL,
  `dibaca` int(5) NOT NULL DEFAULT 1,
  `tag` varchar(100) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Dumping data for table `blog`
--

INSERT INTO `blog` (`id_blog`, `id_kategoriblog`, `username`, `judul`, `sub_judul`, `judul_seo`, `headline`, `isi_blog`, `keterangan_gambar`, `youtube`, `hari`, `tanggal`, `jam`, `gambar`, `dibaca`, `tag`) VALUES
(34, 4, 'admin', 'tes', 'cacsa', 'tes', 'Y', '<p><strong>Toko Baizuri,</strong> mulai isi artikel disini..</p>', '    ', '', 'Rabu', '2022-06-07', '00:17:09', '1702fc19200d1f7d4a5bc83bf292e079a1.jpg', 0, 'fashion');

-- --------------------------------------------------------

--
-- Table structure for table `carabeli`
--

CREATE TABLE `carabeli` (
  `id_carabeli` int(5) NOT NULL,
  `username` varchar(30) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `judul_seo` varchar(100) NOT NULL,
  `isi_carabeli` text NOT NULL,
  `hari` varchar(20) NOT NULL,
  `tanggal` date NOT NULL,
  `jam` time NOT NULL,
  `gambar` varchar(100) NOT NULL,
  `dibaca` int(5) NOT NULL DEFAULT 1
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Dumping data for table `carabeli`
--

INSERT INTO `carabeli` (`id_carabeli`, `username`, `judul`, `judul_seo`, `isi_carabeli`, `hari`, `tanggal`, `jam`, `gambar`, `dibaca`) VALUES
(5, 'admin', '', 'Cara Beli', '<p class=\"style1\"><strong>Cara Pembelian</strong></p>\r\n<p class=\"style1\">&nbsp;</p>\r\n<li>Klik pada tombol&nbsp;<span style=\"font-weight: bold;\">Beli</span> pada produk yang ingin Anda pesan.</li>\r\n<li>Produk yang Anda pesan akan masuk ke dalam <span style=\"font-weight: bold;\">Keranjang Belanja</span>. Anda dapat melakukan perubahan jumlah produk yang diinginkan dengan mengganti angka di kolom <span style=\"font-weight: bold;\">Jumlah</span>, kemudian klik tombol <span style=\"font-weight: bold;\">Update</span>. Sedangkan untuk menghapus sebuah produk dari Keranjang Belanja, klik tombol Kali yang berada di kolom paling kanan.</li>\r\n<li>Jika sudah selesai, klik tombol <span style=\"font-weight: bold;\">Selesai Belanja</span>, maka akan tampil form untuk pengisian data kustomer/pembeli.</li>\r\n<li>Setelah data pembeli selesai diisikan, klik tombol <span style=\"font-weight: bold;\">Proses</span>, maka akan tampil data pembeli beserta produk yang dipesannya (jika diperlukan catat nomor ordernya). Dan juga ada total pembayaran serta nomor rekening pembayaran.</li>\r\n<li>Apabila telah melakukan pembayaran, maka produk/barang akan segera kami kirimkan.</li>\r\n</ol>', 'Rabu', '2020-08-30', '09:40:00', '', 1);

-- --------------------------------------------------------

--
-- Table structure for table `counter_ips`
--

CREATE TABLE `counter_ips` (
  `ip` varchar(15) NOT NULL,
  `visit` datetime NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `counter_values`
--

CREATE TABLE `counter_values` (
  `id` bigint(11) NOT NULL,
  `day_id` bigint(11) NOT NULL,
  `day_value` bigint(11) NOT NULL,
  `week_id` bigint(11) NOT NULL,
  `week_value` bigint(11) NOT NULL,
  `month_id` bigint(11) NOT NULL,
  `month_value` bigint(11) NOT NULL,
  `year_id` bigint(11) NOT NULL,
  `year_value` bigint(11) NOT NULL,
  `all_value` bigint(11) NOT NULL,
  `record_date` datetime NOT NULL,
  `record_value` bigint(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `counter_values`
--

INSERT INTO `counter_values` (`id`, `day_id`, `day_value`, `week_id`, `week_value`, `month_id`, `month_value`, `year_id`, `year_value`, `all_value`, `record_date`, `record_value`) VALUES
(1, 93, 1, 14, 1, 4, 1, 2013, 12, 297, '2017-08-30 22:02:57', 14);

-- --------------------------------------------------------

--
-- Table structure for table `download`
--

CREATE TABLE `download` (
  `id_download` int(5) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `username` varchar(30) NOT NULL,
  `nama_file` varchar(100) NOT NULL,
  `tgl_posting` date NOT NULL,
  `hits` int(3) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Dumping data for table `download`
--

INSERT INTO `download` (`id_download`, `judul`, `username`, `nama_file`, `tgl_posting`, `hits`) VALUES
(30, 'katalog', 'admin', 'IMG-20190507-WA0066.jpg', '2020-11-17', 0);

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id_gallery` int(5) NOT NULL,
  `id_produk` int(5) NOT NULL,
  `username` varchar(50) NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `produk_seo` varchar(100) NOT NULL,
  `gbr_gallery` varchar(100) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id_gallery`, `id_produk`, `username`, `nama_produk`, `produk_seo`, `gbr_gallery`) VALUES
(1, 213, 'admin', '', '', '45phantasia-001.jpg'),
(2, 213, 'admin', '', '', '54phantasia-002.jpg'),
(3, 213, 'admin', '', '', '24phantasia-003.jpg'),
(4, 213, 'admin', '', '', '34phantasia-004.jpg'),
(5, 212, 'admin', '', '', '92tolliver002.jpg'),
(6, 212, 'admin', '', '', '53tolliver003.jpg'),
(7, 212, 'admin', '', '', '7tolliver004.jpg'),
(8, 212, 'admin', '', '', '77tolliver001.jpg'),
(9, 211, 'admin', '', '', '92quinna-molla1.jpg'),
(10, 211, 'admin', '', '', '53quinna-molla2.jpg'),
(11, 211, 'admin', '', '', '55quinna-molla3.jpg'),
(12, 211, 'admin', '', '', '15quinna-molla4.jpg'),
(13, 210, 'admin', '', '', '72symbolize-1.jpg'),
(14, 210, 'admin', '', '', '64symbolize-2.jpg'),
(15, 210, 'admin', '', '', '25symbolize-3.jpg'),
(16, 210, 'admin', '', '', '6symbolize-4.jpg'),
(17, 209, 'admin', '', '', '89noche-1.jpg'),
(18, 209, 'admin', '', '', '37noche-2.jpg'),
(19, 209, 'admin', '', '', '13noche-3.jpg'),
(20, 209, 'admin', '', '', '4noche-4.jpg'),
(21, 214, 'admin', '', '', '27tolliver-1.jpg'),
(22, 214, 'admin', '', '', '70tolliver-2.jpg'),
(23, 214, 'admin', '', '', '34tolliver-3.jpg'),
(24, 214, 'admin', '', '', '43tolliver-4.jpg'),
(25, 195, 'admin', '', '', '79hellolulu-1.jpg'),
(26, 195, 'admin', '', '', '78hellolulu-2.jpg'),
(27, 195, 'admin', '', '', '92hellolulu-3.jpg'),
(28, 195, 'admin', '', '', '5hellolulu-4.jpg'),
(29, 194, 'admin', '', '', '2mipac-1.jpg'),
(30, 194, 'admin', '', '', '88mipac-2.jpg'),
(31, 194, 'admin', '', '', '54mipac-3.jpg'),
(32, 194, 'admin', '', '', '48mipac-4.jpg'),
(33, 193, 'admin', '', '', '45nautilus-1.jpg'),
(34, 193, 'admin', '', '', '41nautilus-2.jpg'),
(35, 193, 'admin', '', '', '75nautilus-3.jpg'),
(36, 193, 'admin', '', '', '45nautilus-4.jpg'),
(37, 192, 'admin', '', '', '97phantasia-1.jpg'),
(38, 192, 'admin', '', '', '16phantasia-2.jpg'),
(39, 192, 'admin', '', '', '54phantasia-3.jpg'),
(40, 192, 'admin', '', '', '21phantasia-4.jpg'),
(41, 191, 'admin', '', '', '73tolliver-1.jpg'),
(42, 191, 'admin', '', '', '29tolliver-2.jpg'),
(43, 191, 'admin', '', '', '15tolliver-3.jpg'),
(44, 191, 'admin', '', '', '86tolliver-4.jpg'),
(45, 189, 'admin', '', '', '27mipac-1.jpg'),
(46, 189, 'admin', '', '', '49mipac-2.jpg'),
(47, 189, 'admin', '', '', '70mipac-3.jpg'),
(48, 189, 'admin', '', '', '12mipac-4.jpg'),
(49, 202, 'admin', '', '', '55sessa-1.jpg'),
(50, 202, 'admin', '', '', '21sessa-2.jpg'),
(51, 202, 'admin', '', '', '34sessa-3.jpg'),
(52, 202, 'admin', '', '', '85sessa-4.jpg'),
(53, 201, 'admin', '', '', '76triset-ladies-1.jpg'),
(54, 201, 'admin', '', '', '78triset-ladies-2.jpg'),
(55, 201, 'admin', '', '', '65triset-ladies-3.jpg'),
(56, 201, 'admin', '', '', '99triset-ladies-4.jpg'),
(57, 199, 'admin', '', '', '94lois-jeans-1.jpg'),
(58, 199, 'admin', '', '', '90lois-jeans-3.jpg'),
(59, 199, 'admin', '', '', '48lois-jeans-2.jpg'),
(60, 199, 'admin', '', '', '62lois-jeans-4.jpg'),
(61, 215, 'admin', '', '', '76bellabaric-2.jpg'),
(62, 215, 'admin', '', '', '91bellabaric-3.jpg'),
(63, 215, 'admin', '', '', '57bellabaric-4.jpg'),
(64, 215, 'admin', '', '', '16bellabaric1.jpg'),
(65, 185, 'admin', '', '', '99leaf-1.jpg'),
(66, 185, 'admin', '', '', '91leaf-2.jpg'),
(67, 185, 'admin', '', '', '82leaf-3.jpg'),
(68, 185, 'admin', '', '', '62leaf-4.jpg'),
(69, 184, 'admin', '', '', '33nikoo-1.jpg'),
(70, 184, 'admin', '', '', '92nikoo-2.jpg'),
(71, 184, 'admin', '', '', '26nikoo-3.jpg'),
(72, 184, 'admin', '', '', '28nikoo-4.jpg'),
(73, 200, 'admin', '', '', '17fila-1.jpg'),
(74, 200, 'admin', '', '', '85fila-2.jpg'),
(75, 200, 'admin', '', '', '31fila-3.jpg'),
(76, 200, 'admin', '', '', '25fila-4.jpg'),
(77, 198, 'admin', '', '', '15adidas-1.jpg'),
(78, 198, 'admin', '', '', '71adidas-2.jpg'),
(79, 198, 'admin', '', '', '21adidas-3.jpg'),
(80, 198, 'admin', '', '', '74adidas-4.jpg'),
(81, 197, 'admin', '', '', '72salt-n-pepper1.jpg'),
(82, 197, 'admin', '', '', '28salt-n-pepper2.jpg'),
(83, 197, 'admin', '', '', '6salt-n-pepper3.jpg'),
(84, 197, 'admin', '', '', '15salt-n-pepper-4.jpg'),
(85, 196, 'admin', '', '', '55shirtbank-1.jpg'),
(86, 196, 'admin', '', '', '59shirtbank-2.jpg'),
(87, 196, 'admin', '', '', '50shirtbank-3.jpg'),
(88, 196, 'admin', '', '', '53shirtbank-4.jpg'),
(89, 188, 'admin', '', '', '6atypical-man1.jpg'),
(90, 188, 'admin', '', '', '66atypical-man4.jpg'),
(91, 188, 'admin', '', '', '89atypical-man2.jpg'),
(92, 188, 'admin', '', '', '61atypical-man3.jpg'),
(93, 186, 'admin', '', '', '14sixpax-1.jpg'),
(94, 186, 'admin', '', '', '28sixpax-2.jpg'),
(95, 186, 'admin', '', '', '70sixpax-3.jpg'),
(96, 186, 'admin', '', '', '33sixpax-4.jpg'),
(97, 254, 'admin', '', '', '95nsh_karpet01-post-2021_02_04_09_01.jpg'),
(98, 254, 'admin', '', '', '16nsh_karpet-post-2020_09_19_14_07.jpg'),
(99, 254, 'admin', '', '', '38nsh_karpet01-post-2021_02_06_08_55-3.jpg'),
(100, 254, 'admin', '', '', '23nsh_karpet01-post-2021_02_06_08_55-2.jpg'),
(101, 254, 'admin', '', '', '9nsh_karpet01-post-2021_02_06_08_55-1.jpg'),
(102, 254, 'admin', '', '', '77nsh_karpet01-post-2021_02_06_08_55.jpg'),
(103, 258, 'admin', '', '', '74nsh_karpet01-post-2019_11_27_13_20.jpg'),
(104, 258, 'admin', '', '', '25nsh_karpet01-post-2019_11_27_13_21.jpg'),
(105, 262, 'admin', '', '', '25nsh_karpet01-post-2020_01_08_11_30.jpg'),
(106, 258, 'admin', '', '', '95nsh_karpet01-post-2020_03_16_15_28.jpg'),
(107, 258, 'admin', '', '', '19nsh_karpet01-post-2020_10_20_14_51.jpg'),
(108, 258, 'admin', '', '', '6nsh_karpet01-post-2020_11_27_16_23.jpg'),
(109, 258, 'admin', '', '', '5nsh_karpet-post-2020_10_21_14_23.jpg'),
(110, 258, 'admin', '', '', '47nsh_karpet-post-2020_11_24_09_47.jpg'),
(111, 258, 'admin', '', '', '44nsh_karpet-post-2020_11_28_14_27.jpg'),
(112, 260, 'admin', '', '', '36nsh_karpet01-post-2020_03_20_11_04.jpg'),
(113, 260, 'admin', '', '', '80nsh_karpet01-post-2020_03_20_11_04-1.jpg'),
(114, 260, 'admin', '', '', '1nsh_karpet01-post-2020_03_20_11_05.jpg'),
(115, 260, 'admin', '', '', '59nsh_karpet01-post-2020_03_20_11_05-1.jpg'),
(116, 260, 'admin', '', '', '89nsh_karpet01-post-2020_03_20_11_05-2.jpg'),
(117, 253, 'admin', '', '', '6IMG-20210625-WA0006.jpg'),
(118, 253, 'admin', '', '', '66IMG-20210625-WA0007.jpg'),
(119, 253, 'admin', '', '', '56IMG-20210625-WA0008.jpg'),
(120, 253, 'admin', '', '', '69IMG-20210625-WA0009.jpg'),
(121, 253, 'admin', '', '', '86IMG-20210625-WA0010.jpg'),
(122, 253, 'admin', '', '', '53IMG-20210625-WA0013.jpg'),
(123, 253, 'admin', '', '', '94IMG-20210625-WA0014.jpg'),
(124, 259, 'admin', '', '', '34nsh_karpet01-post-2020_04_08_10_39.jpg'),
(125, 259, 'admin', '', '', '20nsh_karpet01-post-2021_02_03_09_39.jpg'),
(126, 259, 'admin', '', '', '74nsh_karpet01-post-2020_03_17_13_15.jpg'),
(127, 259, 'admin', '', '', '29nsh_karpet-post-2020_09_29_16_36.jpg'),
(128, 259, 'admin', '', '', '67nsh_karpet-post-2020_10_24_16_55.jpg'),
(129, 251, 'admin', '', '', '3nsh_karpet01-post-2021_01_12_14_42.jpg'),
(130, 251, 'admin', '', '', '60nsh_karpet01-post-2021_01_12_17_11.jpg'),
(131, 251, 'admin', '', '', '65nsh_karpet01-post-2021_01_14_16_54.jpg'),
(132, 251, 'admin', '', '', '22nsh_karpet01-post-2021_01_15_16_53.jpg'),
(133, 251, 'admin', '', '', '99nsh_karpet01-post-2021_01_16_08_41.jpg'),
(134, 251, 'admin', '', '', '56nsh_karpet01-post-2021_01_18_09_32.jpg'),
(135, 257, 'admin', '', '', '79thumbs_sofa-bayi-20210224041256.jpg'),
(136, 257, 'admin', '', '', '92thumbs_sofa-bayi-20210224041737.jpg'),
(137, 257, 'admin', '', '', '23thumbs_sofa-bayi-20210226035025.jpg'),
(138, 289, 'admin', '', '', '5172images (1).jpg');

-- --------------------------------------------------------

--
-- Table structure for table `halamanstatis`
--

CREATE TABLE `halamanstatis` (
  `id_halaman` int(5) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `judul_seo` varchar(100) NOT NULL,
  `isi_halaman` text NOT NULL,
  `tgl_posting` date NOT NULL,
  `gambar` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `dibaca` int(5) NOT NULL DEFAULT 1,
  `jam` time NOT NULL,
  `hari` varchar(20) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `halamanstatis`
--

INSERT INTO `halamanstatis` (`id_halaman`, `judul`, `judul_seo`, `isi_halaman`, `tgl_posting`, `gambar`, `username`, `dibaca`, `jam`, `hari`) VALUES
(18, 'Isi Judul Disini', 'isi-judul-disini', '<p>Isi Keterangan disini...</p>', '2017-08-31', '695-618x300.jpg', 'admin', 146, '20:08:00', 'Kamis'),
(19, 'tes', 'tes', '<p>tes</p>', '2021-07-07', '63logo72.jpg', 'admin', 0, '00:05:39', 'Rabu');

-- --------------------------------------------------------

--
-- Table structure for table `header`
--

CREATE TABLE `header` (
  `id_header` int(5) NOT NULL,
  `id_kategori` int(5) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `gambar` varchar(100) NOT NULL,
  `keterangan_gambar` text NOT NULL,
  `tgl_posting` date NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Dumping data for table `header`
--

INSERT INTO `header` (`id_header`, `id_kategori`, `judul`, `username`, `gambar`, `keterangan_gambar`, `tgl_posting`) VALUES
(66, 4, 'Plantinum ', 'admin', '17index3.jpg', '<p>Untuk mendukung penampilan santai dan mengharumkan ruang kerja anda dengan berbagai anekan parfum&nbsp; yang anda inginkan.</p>', '2017-08-31');

-- --------------------------------------------------------

--
-- Table structure for table `hubungi`
--

CREATE TABLE `hubungi` (
  `id_hubungi` int(5) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subjek` varchar(100) NOT NULL,
  `pesan` text NOT NULL,
  `tanggal` date NOT NULL,
  `jam` time NOT NULL,
  `dibaca` enum('Y','N') NOT NULL DEFAULT 'N'
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Dumping data for table `hubungi`
--

INSERT INTO `hubungi` (`id_hubungi`, `nama`, `email`, `subjek`, `pesan`, `tanggal`, `jam`, `dibaca`) VALUES
(1, 'Windyani Nasution', 'Nasution@gmail.com', 'Nasution', 'Barangnya sudah sampai ya kan', '2021-04-04', '00:00:00', 'Y'),
(2, 'Nurul Husna', 'Nurulhusnaa2709@gmail.com', 'Nurul', 'Barangnya sudah sampai', '2021-04-04', '00:00:00', 'Y'),
(3, 'nurul husna', 'Nurulhusnaa2709@gmail.com', 'nuru;', 'ada baju mbak', '2021-04-21', '00:00:00', 'Y');

-- --------------------------------------------------------

--
-- Table structure for table `identitas`
--

CREATE TABLE `identitas` (
  `id_identitas` int(5) NOT NULL,
  `nama_website` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `url` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `facebook` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `twitter` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `user_twitter` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `rekening` varchar(100) NOT NULL,
  `alamat` varchar(250) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `no_telp` varchar(50) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `jam_kerja` varchar(50) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `hari_kerja` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `meta_deskripsi` varchar(250) NOT NULL,
  `meta_keyword` varchar(250) NOT NULL,
  `favicon` varchar(50) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `identitas`
--

INSERT INTO `identitas` (`id_identitas`, `nama_website`, `email`, `url`, `facebook`, `twitter`, `user_twitter`, `rekening`, `alamat`, `no_telp`, `jam_kerja`, `hari_kerja`, `meta_deskripsi`, `meta_keyword`, `favicon`) VALUES
(1, 'Toko Fiona Parfume Kisaran', 'Fionaparfume@gmail.com', 'http://localhost/crm_fiona', 'https://www.facebook.com/crm_fiona', '242434233143', 'username twitter', 'Bank Bca No Rek 2970472439 atas nama Meiti Hartini', '<p>Jl. Jl. Ir. H. Juanda Kelurahan Gambir Baru, Kecamatan Kota Kisaran Timur</p>', '0831274962323', '08.00 - 23.00 WIB', 'Senin - Sabtu', 'Terima Kasih', 'Aneka Parfum', 'logo 3.png');

-- --------------------------------------------------------

--
-- Table structure for table `iklan`
--

CREATE TABLE `iklan` (
  `id_iklan` int(5) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `url` varchar(100) NOT NULL,
  `aktif` enum('Ya','Tidak') NOT NULL DEFAULT 'Ya',
  `gambar` varchar(100) NOT NULL,
  `tgl_posting` date NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Dumping data for table `iklan`
--

INSERT INTO `iklan` (`id_iklan`, `judul`, `username`, `url`, `aktif`, `gambar`, `tgl_posting`) VALUES
(5, 'Toko Kosmetik Yofiza', 'admin', 'http://', 'Ya', 'skin.webp', '2020-11-17'),
(4, 'Motivasi', 'admin', 'http://', 'Ya', 'skin 2.jpg', '2020-11-15');

-- --------------------------------------------------------

--
-- Table structure for table `iklan_popup`
--

CREATE TABLE `iklan_popup` (
  `id_iklan_popup` int(5) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `url` varchar(100) NOT NULL,
  `aktif` enum('Ya','Tidak') NOT NULL DEFAULT 'Ya',
  `gambar` varchar(100) NOT NULL,
  `tgl_posting` date NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Dumping data for table `iklan_popup`
--

INSERT INTO `iklan_popup` (`id_iklan_popup`, `judul`, `username`, `url`, `aktif`, `gambar`, `tgl_posting`) VALUES
(5, 'Skin Cae Ternama', 'admin', 'http://', 'Ya', 'Hemat-Biaya-Skincare-1.png', '2024-02-27'),
(6, 'Skin Cae Ternama', 'admin', 'http://', 'Ya', 'skin 2.jpg', '2024-02-27');

-- --------------------------------------------------------

--
-- Table structure for table `katajelek`
--

CREATE TABLE `katajelek` (
  `id_jelek` int(11) NOT NULL,
  `kata` varchar(60) DEFAULT NULL,
  `username` varchar(30) NOT NULL,
  `ganti` varchar(60) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Dumping data for table `katajelek`
--

INSERT INTO `katajelek` (`id_jelek`, `kata`, `username`, `ganti`) VALUES
(4, 'bahasa kotor', '', 'bahasa tidak ba**'),
(2, 'ucapan yang tidak baik', '', 'an****'),
(3, 'ujar kebencian', '', 'ben**'),
(5, 'mem viralkan', '', 'langsung japri jika barang tidak sesuai');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(5) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `username` varchar(30) NOT NULL,
  `kategori_seo` varchar(100) NOT NULL,
  `aktif` enum('Ya','Tidak') NOT NULL DEFAULT 'Ya'
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `username`, `kategori_seo`, `aktif`) VALUES
(49, 's', 'admin', 's', 'Ya');

-- --------------------------------------------------------

--
-- Table structure for table `kategoriblog`
--

CREATE TABLE `kategoriblog` (
  `id_kategoriblog` int(5) NOT NULL,
  `nama_kategoriblog` varchar(100) NOT NULL,
  `username` varchar(30) NOT NULL,
  `kategoriblog_seo` varchar(100) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Dumping data for table `kategoriblog`
--

INSERT INTO `kategoriblog` (`id_kategoriblog`, `nama_kategoriblog`, `username`, `kategoriblog_seo`) VALUES
(2, 'Tips & Trik', 'admin', 'tips--trik'),
(3, 'Kabar-kabari', 'admin', 'kabarkabari'),
(4, 'Dunia Fashion', 'admin', 'dunia-fashion');

-- --------------------------------------------------------

--
-- Table structure for table `komentar`
--

CREATE TABLE `komentar` (
  `id_komentar` int(5) NOT NULL,
  `id_blog` int(5) NOT NULL,
  `nama_komentar` varchar(100) NOT NULL,
  `url` varchar(100) NOT NULL,
  `isi_komentar` text NOT NULL,
  `tgl` date NOT NULL,
  `jam_komentar` time NOT NULL,
  `aktif` enum('Y','N') NOT NULL DEFAULT 'Y',
  `dibaca` enum('Y','N') NOT NULL DEFAULT 'N'
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kota`
--

CREATE TABLE `kota` (
  `id_kota` int(3) NOT NULL,
  `id_perusahaan` int(10) NOT NULL,
  `nama_kota` varchar(100) NOT NULL,
  `username` varchar(30) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `ongkos_kirim` int(10) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `kota`
--

INSERT INTO `kota` (`id_kota`, `id_perusahaan`, `nama_kota`, `username`, `ongkos_kirim`) VALUES
(14, 5, 'Jakarta', 'admin', 25750),
(13, 6, 'Batu Bara', 'admin', 10000),
(15, 6, 'Medan', 'admin', 10000),
(16, 6, 'Kisaran', 'admin', 10000),
(17, 7, 'Kisaran', 'admin', 10000),
(18, 5, 'Kisaran', 'admin', 10000),
(19, 6, 'Aceh', 'admin', 25000),
(20, 7, 'Aceh', 'admin', 22000),
(21, 6, 'Padang', 'admin', 20000),
(22, 5, 'Padang', 'admin', 39500),
(23, 5, 'Palembang', 'admin', 39000),
(24, 5, 'Kalimantan', 'admin', 72000),
(25, 7, 'Medan', 'admin', 10000),
(26, 6, 'Tanjung Balai', 'admin', 2000);

-- --------------------------------------------------------

--
-- Table structure for table `kustomer`
--

CREATE TABLE `kustomer` (
  `id_kustomer` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `kode_pos` char(6) NOT NULL,
  `propinsi` varchar(100) NOT NULL,
  `kota` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `no_telp` varchar(20) NOT NULL,
  `rekening` text NOT NULL,
  `gambar` varchar(100) NOT NULL,
  `level` varchar(10) NOT NULL DEFAULT 'kustomer',
  `blokir` enum('Y','N') NOT NULL DEFAULT 'N',
  `id_session` varchar(100) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Dumping data for table `kustomer`
--

INSERT INTO `kustomer` (`id_kustomer`, `password`, `nama_lengkap`, `alamat`, `kode_pos`, `propinsi`, `kota`, `email`, `no_telp`, `rekening`, `gambar`, `level`, `blokir`, `id_session`) VALUES
('RINI', '0e484a0727495bb18a2ef047f57658bb', 'Rini Rahmawati', 'DESA SEI APUNG KOTA TANJUNG BALAI', '121212', 'Sumatera Utara', 'Tanjung', 'rini@gmail.com', '0823456384652', '', '', 'kustomer', 'N', 'pqemstequutajna9h3trnuqpp7'),
('ayu', 'e10adc3949ba59abbe56e057f20f883e', 'ayu ningsih', 'kisaran', '21222', 'sumatra utara', 'Kisaran', 'ayu12@gmail.com', '081234567800', '', '', 'kustomer', 'N', 'u0qafrkchsfguqc7jnskcmhrd0'),
('admin123', '0192023a7bbd73250516f069df18b500', 'Bang Jago', 'mau tau aja', '21272', 'Sumatera Utara', 'Kisaran', 'bang@jago.com', '08111111111', '', '', 'kustomer', 'N', '0dk4rbe5qadm0a9v004odkjjm6'),
('admin1234', 'c93ccd78b2076528346216b3b2f701e6', 'Bang Jago', 'asdascacasc', '2312', 'Sumatera Utara', 'Asahan', 'asa@ffsd.gh', '08111111111', '', '', 'kustomer', 'N', 'nrqbollit0spca1tufecc4dig2'),
('dian', '21232f297a57a5a743894a0e4a801fc3', 'Dian Pertiwi', 'Jl, Jendral Sudirman', '121212', 'Sumatera Utara', 'Tanjung Balai', 'Pratiwi@gmail.com', '082345998465', '', '', 'kustomer', 'N', 'uhsu8bq7q3gd8acvmtu5inipfq'),
('Dilla', '3a191099c9f1766cde920004fbf1d1f0', 'Fadilla', 'Jl.Pematang Pasir', '121212', 'Sumatera Utara', 'Tanjung Balai', 'Dilla@gmail.com', '081253472936', '', '', 'kustomer', 'N', 'v5dgobn87f035jaq7a9fgna6j0'),
('windy', '22a57394810fd219eb7bbd163021c270', 'windiyani Nasution', 'Jl.Cokro Aminoto No.12', '121212', 'Sumatera Utara', 'Tanjung Balai', 'Nasution@gmail.com', '085273405612', '', '', 'kustomer', 'N', 'g4bvs9lans6i05ls2hqns1tcv5'),
('Nurul', 'c99b5720821a2dccf5ffeb97d903e082', 'Nurul Husna', 'Sei Apung Bandar Jawa', '121212', 'Sumatera Utara', 'Tanjung Balai', 'Nurulhusnaa2709@gmail.com', '082245312618', '', '', 'kustomer', 'N', '63uvll4m9l2qe1mo0pt5bffqk6'),
('Yuni', '41bf25ce028157de4f3cb6e3884e460d', 'Wahyuni', 'Jl.imam bonjol ', '121212', 'Sumatera utara', 'Tanjung Balai', 'Wahyuni@gmail.com', '081297415225', '', '', 'kustomer', 'N', '58h4k6p6pu0siv1vu6lh8rgt82'),
('Tia', '3d070e93fd354542ffe5c039091613ac', 'Mutia', 'Sei apung bandar jawa', '121212', 'Sumatera Utara', 'Tanjung balai', 'Mutia@gmail.com', '085245627171', '', '', 'kustomer', 'N', '58h4k6p6pu0siv1vu6lh8rgt82'),
('sinta', '827ccb0eea8a706c4c34a16891f84e7b', 'sinta sari', 'kisaran jln cokro', '21234', 'Sumatera Utara', 'Asahan', 'sinta@gmail.com', '081233334455', '', '', 'kustomer', 'N', '2nf6kdhlb37b9fv4kuggi647g5'),
('amel', '827ccb0eea8a706c4c34a16891f84e7b', 'Amel Hasibuan', 'air teluk hessa', '2274', 'Sumatera Utara', 'Asahan', 'hsb2020@gmail.com', '085766419664', '', '', 'kustomer', 'N', '950sj1q3bhfnh06al2akkrafb7'),
('admin1', 'e00cf25ad42683b3df678c61f42c6bda', 'admin', 'sdsd', '2122', 'Sumatera Utara', 'Asahan', 'dasas@gmail.com', '242345235', '', '', 'kustomer', 'N', '001e83274908iahphqgo61ngl2');

-- --------------------------------------------------------

--
-- Table structure for table `logo`
--

CREATE TABLE `logo` (
  `id_logo` int(5) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `url` varchar(100) NOT NULL,
  `gambar` varchar(100) NOT NULL,
  `tgl_posting` date NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Dumping data for table `logo`
--

INSERT INTO `logo` (`id_logo`, `judul`, `url`, `gambar`, `tgl_posting`) VALUES
(15, '', '', 'logo 3.png', '2017-08-31');

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id_menu` int(5) NOT NULL,
  `id_parent` int(5) NOT NULL DEFAULT 0,
  `username` varchar(50) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `nama_menu` varchar(30) NOT NULL,
  `link` varchar(100) NOT NULL,
  `urutan` int(10) NOT NULL,
  `aktif` enum('Ya','Tidak') NOT NULL DEFAULT 'Ya'
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`id_menu`, `id_parent`, `username`, `nama_menu`, `link`, `urutan`, `aktif`) VALUES
(1, 0, '', 'Beranda', 'index.php', 2, 'Ya'),
(4, 0, 'admin', 'Cara Pembelian', 'cara-pembelian.html', 4, 'Ya'),
(2, 0, 'admin', 'Profil Fiona Parfume', 'profil.html', 5, 'Ya'),
(7, 0, 'admin', 'Testimoni', 'testimoni.html', 6, 'Ya'),
(8, 0, 'admin', 'Contact Person', 'hubungi-kami.html', 8, 'Ya'),
(3, 0, 'admin', 'Produk', 'semua-produk.html', 9, 'Ya'),
(9, 0, 'Admin', 'Admin', 'terasadmin/index.php	', 7, 'Ya');

-- --------------------------------------------------------

--
-- Table structure for table `modul`
--

CREATE TABLE `modul` (
  `id_modul` int(5) NOT NULL,
  `nama_modul` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `link` varchar(100) NOT NULL,
  `static_content` text NOT NULL,
  `gambar` varchar(100) NOT NULL,
  `publish` enum('Ya','Tidak') NOT NULL DEFAULT 'Ya',
  `status` enum('user','admin') NOT NULL,
  `aktif` enum('Ya','Tidak') NOT NULL DEFAULT 'Ya',
  `urutan` int(5) NOT NULL,
  `link_seo` varchar(50) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Dumping data for table `modul`
--

INSERT INTO `modul` (`id_modul`, `nama_modul`, `username`, `link`, `static_content`, `gambar`, `publish`, `status`, `aktif`, `urutan`, `link_seo`) VALUES
(61, 'Identitas Website', '', '?module=identitas', '<p>Modul untuk mengelola identitas website anda.</p>', '', 'Tidak', 'user', 'Tidak', 1, ''),
(57, 'Menu Website', '', '?module=menu', '', '', 'Ya', 'user', 'Ya', 2, ''),
(59, 'Halaman Baru', '', '?module=halamanstatis', '', '', 'Ya', 'user', 'Ya', 4, ''),
(77, 'Profil', 'admin', '?module=profil', '', '', 'Ya', 'user', 'Ya', 5, ''),
(78, 'Kata Sambutan', 'admin', '?module=sambutan', '', '', 'Ya', 'user', 'Ya', 6, ''),
(79, 'Produk', 'admin', '?module=produk', '', '', 'Ya', 'user', 'Ya', 7, ''),
(80, 'Kategori Produk', 'admin', '?module=kategori', '', '', 'Ya', 'user', 'Ya', 8, ''),
(81, 'Cara Pembelian', 'admin', '?module=carabeli', '', '', 'Ya', 'user', 'Ya', 9, ''),
(82, 'Order Masuk', 'admin', '?module=order', '', '', 'Ya', 'user', 'Ya', 10, ''),
(83, 'Ongkos Kirim', 'admin', '?module=ongkoskirim', '', '', 'Ya', 'user', 'Ya', 11, ''),
(84, 'Jasa Pengiriman', 'admin', '?module=jasapengiriman', '', '', 'Ya', 'user', 'Ya', 12, ''),
(85, 'Laporan Penjualan', 'admin', '?module=laporan', '', '', 'Ya', 'user', 'Ya', 13, ''),
(86, 'Katalog', 'admin', '?module=download', '', '', 'Ya', 'user', 'Ya', 14, ''),
(87, 'Bank Pembayaran', 'admin', '?module=bank', '', '', 'Ya', 'user', 'Ya', 15, ''),
(88, 'Blog', 'admin', '?module=blog', '', '', 'Ya', 'user', 'Ya', 16, ''),
(89, 'Kategori Blog', 'admin', '?module=kategoriblog', '', '', 'Ya', 'user', 'Ya', 17, ''),
(90, 'Tag Blog', 'admin', '?module=tag', '', '', 'Ya', 'user', 'Ya', 18, ''),
(91, 'Komentar Blog', 'admin', '?module=komentar', '', '', 'Ya', 'user', 'Ya', 19, ''),
(92, 'Sensor Komentar', 'admin', '?module=katajelek', '', '', 'Ya', 'user', 'Ya', 20, ''),
(93, 'Iklan PopUp', 'admin', '?module=iklan_popup', '', '', 'Ya', 'user', 'Ya', 21, ''),
(94, 'Banner', 'admin', '?module=banner', '', '', 'Ya', 'user', 'Ya', 22, ''),
(95, 'Pasang Iklan', 'admin', '?module=iklan', '', '', 'Ya', 'user', 'Ya', 23, ''),
(96, 'Logo Website', 'admin', '?module=logo', '', '', 'Ya', 'user', 'Ya', 24, ''),
(97, 'Template Website', 'admin', '?module=templates', '', '', 'Ya', 'user', 'Ya', 25, ''),
(98, 'Header Website', 'admin', '?module=header', '', '', 'Ya', 'user', 'Ya', 26, ''),
(99, 'Maintenance', 'admin', '?module=perbaikan', '', '', 'Ya', 'user', 'Ya', 27, ''),
(100, 'Background Website', 'admin', '?module=background', '', '', 'Ya', 'user', 'Ya', 28, ''),
(101, 'Pesan Masuk', 'admin', '?module=hubungi', '', '', 'Ya', 'user', 'Ya', 29, ''),
(102, 'Testimoni', 'admin', '?module=testimoni', '', '', 'Ya', 'user', 'Ya', 30, ''),
(103, 'Peta', 'admin', '?module=peta', '', '', 'Ya', 'user', 'Ya', 31, ''),
(104, 'Yahoo Mesanger', 'admin', '?module=ym', '', '', 'Ya', 'user', 'Ya', 32, ''),
(105, 'Manajemen User', 'admin', '?module=user', '', '', 'Ya', 'admin', 'Ya', 33, ''),
(106, 'Manajemen Member', 'admin', '?module=kustomer', '', '', 'Ya', 'admin', 'Ya', 34, ''),
(107, 'Manajemen Modul', 'admin', '?module=modul', '<p>testttts</p>', '', 'Ya', 'admin', 'Ya', 35, '');

-- --------------------------------------------------------

--
-- Table structure for table `mod_bank`
--

CREATE TABLE `mod_bank` (
  `id_bank` int(5) NOT NULL,
  `nama_bank` varchar(100) NOT NULL,
  `username` varchar(30) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `no_rekening` varchar(100) NOT NULL,
  `pemilik` varchar(100) NOT NULL,
  `gambar` varchar(100) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `mod_bank`
--

INSERT INTO `mod_bank` (`id_bank`, `nama_bank`, `username`, `no_rekening`, `pemilik`, `gambar`) VALUES
(14, 'Bank BCA No Rekening 2970472439 Atas Nama Meiti Hartini', 'admin', '', '', 'bank_bca.png'),
(15, 'Bank BRI No Rekening 015401056762508 Atas Nama Meiti Hartini', 'admin', '', '', 'Bank-BRI(1).png'),
(16, 'Bank BNI No Rekening 5401763234 Atas Nama Meiti Harini', 'admin', '', '', 'logo-BNI-46-1.png'),
(17, 'Bank MANDIRI No Rekening 0912657262 Atas Nama Meiti Hartini', 'admin', '', '', 'logo-bank-mandiri-coreldraw.png');

-- --------------------------------------------------------

--
-- Table structure for table `mod_ym`
--

CREATE TABLE `mod_ym` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `username` varchar(50) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Dumping data for table `mod_ym`
--

INSERT INTO `mod_ym` (`id`, `nama`, `username`) VALUES
(4, 'Toko Fiona Parfume', 'toko_Fiona Parfume'),
(5, 'Toko Fiona Parpume', 'toko_Fiona Parfume');

-- --------------------------------------------------------

--
-- Table structure for table `newsletter`
--

CREATE TABLE `newsletter` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `username` varchar(50) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Dumping data for table `newsletter`
--

INSERT INTO `newsletter` (`id`, `email`, `username`) VALUES
(16, 'Nurulhusnaa2709@gmail.com', '');

-- --------------------------------------------------------

--
-- Table structure for table `notif`
--

CREATE TABLE `notif` (
  `id_notif` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `pesan` text NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `tanggal` datetime NOT NULL,
  `status` enum('unread','read') DEFAULT 'unread'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notif`
--

INSERT INTO `notif` (`id_notif`, `username`, `pesan`, `link`, `tanggal`, `status`) VALUES
(1, 'pemilik', 'Diskon 40% untuk produk lalabiang!', 'produk-291-lalabiang.html', '2024-08-19 15:22:51', 'unread'),
(2, 'sudendev', 'Diskon 40% untuk produk lalabiang!', 'produk-291-lalabiang.html', '2024-08-19 15:22:51', 'unread'),
(3, 'sugeng', 'Diskon 40% untuk produk lalabiang!', 'produk-291-lalabiang.html', '2024-08-19 15:22:51', 'unread');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id_orders` int(10) NOT NULL,
  `id_kustomer` varchar(100) NOT NULL,
  `alamat_kirim` text NOT NULL,
  `kode_pos_kirim` char(6) NOT NULL,
  `propinsi_kirim` varchar(100) NOT NULL,
  `kota_kirim` varchar(100) NOT NULL,
  `ongkos_kirim` int(11) NOT NULL,
  `kurir` varchar(20) NOT NULL,
  `status_order` char(10) NOT NULL DEFAULT 'Baru',
  `id_bank` int(5) NOT NULL,
  `pembayaran` text NOT NULL,
  `gambar` varchar(200) NOT NULL,
  `tgl_order` date NOT NULL,
  `jam_order` time NOT NULL,
  `shipping` char(10) NOT NULL DEFAULT 'akun'
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id_orders`, `id_kustomer`, `alamat_kirim`, `kode_pos_kirim`, `propinsi_kirim`, `kota_kirim`, `ongkos_kirim`, `kurir`, `status_order`, `id_bank`, `pembayaran`, `gambar`, `tgl_order`, `jam_order`, `shipping`) VALUES
(34, 'RINI', '', '', '', '', 0, '', 'Dikirim', 0, 'No Order : 34<br>Pembayaran Ke : Bank<br> Pada Tanggal : 17 februari 2021<br>Sebesar : Rp. 370.000<br>Dari : BRI<br>No Rekening : 098763532<br>Atas Nama : rini rahmawati', '16Caderno.png', '2021-02-24', '12:45:46', 'akun'),
(39, 'ayu', '', '', '', '', 0, '', 'Baru', 14, 'No Order : 39<br>Pada Tanggal : 2021-03-10<br>Sebesar : Rp. 351.500<br>Dari : BRI<br>No Rekening : 02210000989<br>Atas Nama : ayu', '68bga2.jpg', '2021-03-10', '09:34:17', 'akun'),
(59, 'ayu', '', '', 'Jambi', 'Jambi', 324000, 'jne - OKE', 'Dikirim', 16, 'No Order : 59<br>Pada Tanggal : 2021-08-02<br>Sebesar : Rp. 1.124.000<br>Dari : fasf<br>No Rekening : 2124124<br>Atas Nama : rwr', '906IMG-20201023-WA0002.jpg', '2021-08-02', '00:46:35', 'akun'),
(60, 'ayu', '', '', 'Jambi', 'Jambi', 54000, 'jne - OKE', 'Dikirim', 14, 'No Order : 60<br>Pada Tanggal : <br>Sebesar : Rp. 164.000<br>Dari : qd<br>No Rekening : wdwdw<br>Atas Nama : dwwd', '3223bri.jpg', '2021-08-02', '01:11:38', 'akun'),
(61, 'ayu', '', '', 'Jambi', 'Jambi', 270000, 'jne - OKE', 'Baru', 0, 'No Order : 61<br>Pada Tanggal : <br>Sebesar : Rp. 1.035.000<br>Dari : w<br>No Rekening : fdafd<br>Atas Nama : Binjai Serbangan', '9736bri.jpg', '2021-08-02', '01:22:45', 'akun'),
(62, 'admin1', '', '', 'Maluku', 'Buru', 194000, 'jne - OKE', 'Baru', 0, '', '', '2024-02-22', '15:09:55', 'akun'),
(63, 'dian', '', '', 'Sumatera Utara', 'Asahan', 20000, 'jne - YES', 'Dikirim', 14, 'No Order : 63<br>Pada Tanggal : 2024-03-14<br>Sebesar : Rp. 20.000<br>Dari : BRO<br>No Rekening : 34345435<br>Atas Nama : dfgdg', '79Screenshot 2024-02-26 030622.png', '2024-03-14', '23:21:29', 'akun'),
(64, 'dian', '', '', 'Sumatera Utara', 'Asahan', 7000, 'jne - CTC', 'Dikirim', 14, 'No Order : 64<br>Pada Tanggal : 2024-03-14<br>Sebesar : Rp. -5.873.000<br>Dari : BRO<br>No Rekening : 34345435<br>Atas Nama : dfgdg', '83Screenshot 2024-02-26 030622.png', '2024-03-14', '23:40:23', 'akun');

-- --------------------------------------------------------

--
-- Table structure for table `orders_detail`
--

CREATE TABLE `orders_detail` (
  `id_orders` int(5) NOT NULL,
  `id_produk` int(5) NOT NULL,
  `jumlah` int(5) NOT NULL,
  `rate` float NOT NULL,
  `ulasan` text NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Dumping data for table `orders_detail`
--

INSERT INTO `orders_detail` (`id_orders`, `id_produk`, `jumlah`, `rate`, `ulasan`) VALUES
(1, 202, 78, 0, ''),
(2, 216, 1, 0, ''),
(3, 216, 1, 0, ''),
(4, 216, 1, 0, ''),
(5, 218, 1, 0, ''),
(6, 219, 2, 0, ''),
(7, 222, 1, 0, ''),
(8, 217, 1, 0, ''),
(9, 219, 1, 0, ''),
(10, 222, 1, 0, ''),
(11, 218, 1, 0, ''),
(12, 219, 1, 0, ''),
(13, 218, 1, 0, ''),
(14, 219, 1, 0, ''),
(15, 219, 1, 0, ''),
(16, 217, 1, 0, ''),
(17, 219, 1, 0, ''),
(18, 219, 1, 0, ''),
(19, 217, 1, 0, ''),
(20, 222, 1, 0, ''),
(21, 218, 1, 0, ''),
(22, 219, 1, 0, ''),
(23, 218, 1, 0, ''),
(24, 217, 1, 0, ''),
(25, 225, 1, 0, ''),
(26, 224, 1, 0, ''),
(27, 226, 1, 0, ''),
(28, 223, 1, 0, ''),
(29, 225, 1, 0, ''),
(30, 225, 1, 0, ''),
(31, 226, 2, 0, ''),
(32, 226, 10, 0, ''),
(33, 224, 20, 0, ''),
(34, 232, 1, 0, ''),
(35, 232, 2, 0, ''),
(36, 232, 1, 0, ''),
(37, 231, 1, 0, ''),
(38, 234, 1, 0, ''),
(39, 242, 1, 0, ''),
(40, 240, 1, 0, ''),
(41, 241, 1, 0, ''),
(41, 239, 1, 0, ''),
(41, 236, 1, 0, ''),
(42, 241, 1, 0, ''),
(44, 242, 2, 0, ''),
(44, 237, 1, 0, ''),
(45, 239, 1, 0, ''),
(45, 240, 1, 0, ''),
(46, 241, 1, 0, ''),
(47, 241, 1, 0, ''),
(48, 230, 1, 0, ''),
(49, 231, 10, 0, ''),
(50, 240, 10, 0, ''),
(51, 242, 2, 0, ''),
(52, 242, 4, 0, ''),
(53, 234, 2, 0, ''),
(53, 247, 4, 0, ''),
(54, 241, 2, 0, ''),
(55, 249, 3, 0, ''),
(56, 249, 2, 0, ''),
(57, 249, 1, 0, ''),
(58, 248, 2, 0, ''),
(59, 253, 2, 0, ''),
(60, 257, 1, 0, ''),
(61, 258, 1, 0, ''),
(62, 286, 2, 0, ''),
(63, 290, 2, 0, ''),
(64, 290, 1, 3, 'biasa saja'),
(64, 291, 1, 5, 'sangat bagus sekali');

-- --------------------------------------------------------

--
-- Table structure for table `orders_temp`
--

CREATE TABLE `orders_temp` (
  `id_orders_temp` int(5) NOT NULL,
  `id_produk` int(5) NOT NULL,
  `id_session` varchar(100) NOT NULL,
  `jumlah` int(5) NOT NULL,
  `tgl_order_temp` date NOT NULL,
  `jam_order_temp` time NOT NULL,
  `stok_temp` int(5) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `perbaikan`
--

CREATE TABLE `perbaikan` (
  `id_perbaikan` int(5) NOT NULL,
  `tanggal` varchar(100) NOT NULL,
  `judul_perbaikan` varchar(100) NOT NULL,
  `warna` varchar(20) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `kuota` varchar(250) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `perbaikan`
--

INSERT INTO `perbaikan` (`id_perbaikan`, `tanggal`, `judul_perbaikan`, `warna`, `kuota`) VALUES
(1, '2017,09,03', 'Kami sedang melakukan perbaikan.', '1', '<p>Silahkan kembali di lain waktu. Terima kasih atas kunjungan anda.</p>');

-- --------------------------------------------------------

--
-- Table structure for table `peta`
--

CREATE TABLE `peta` (
  `id_peta` int(5) NOT NULL,
  `width` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `height` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `latitude` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `longtitude` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `peta`
--

INSERT INTO `peta` (`id_peta`, `width`, `height`, `latitude`, `longtitude`) VALUES
(1, '13', '450', '3.0116454270842534', '99.60524403189143');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id_produk` int(5) NOT NULL,
  `id_kategori` int(5) NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `username` varchar(50) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `produk_seo` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL,
  `harga` int(20) NOT NULL,
  `stok` int(5) NOT NULL,
  `berat` decimal(5,2) UNSIGNED NOT NULL DEFAULT 0.00,
  `headline` enum('Y','N') CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL DEFAULT 'Y',
  `tgl_masuk` date NOT NULL,
  `gambar` varchar(100) NOT NULL,
  `dibeli` int(5) NOT NULL DEFAULT 1,
  `dibaca` int(5) NOT NULL DEFAULT 1,
  `diskon` int(5) NOT NULL DEFAULT 0,
  `rating` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id_produk`, `id_kategori`, `nama_produk`, `username`, `produk_seo`, `deskripsi`, `harga`, `stok`, `berat`, `headline`, `tgl_masuk`, `gambar`, `dibeli`, `dibaca`, `diskon`, `rating`) VALUES
(290, 49, 'jangan pernah katakan bahwa', 'admin', 'jangan-pernah-katakan-bahwa', '<p>er&nbsp; r trtr</p>', 10000, 8, 1.00, 'Y', '2024-03-13', '52Screenshot 2024-02-26 030622.png', 54, 51, 100, 15),
(291, 49, 'lalabiang', 'admin', 'lalabiang', '<p>jghjghj</p>', 120000, 89, 1.00, 'Y', '2024-03-14', '21Screenshot 2024-02-26 030622.png', 18, 17, 5000, 0);

-- --------------------------------------------------------

--
-- Table structure for table `profil`
--

CREATE TABLE `profil` (
  `id_profil` int(5) NOT NULL,
  `username` varchar(30) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `judul_seo` varchar(100) NOT NULL,
  `isi_profil` text NOT NULL,
  `hari` varchar(20) NOT NULL,
  `tanggal` date NOT NULL,
  `jam` time NOT NULL,
  `gambar` varchar(100) NOT NULL,
  `dibaca` int(5) NOT NULL DEFAULT 1
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Dumping data for table `profil`
--

INSERT INTO `profil` (`id_profil`, `username`, `judul`, `judul_seo`, `isi_profil`, `hari`, `tanggal`, `jam`, `gambar`, `dibaca`) VALUES
(5, 'admin', 'Tentang Kami', 'tentang-kami', '<p>Toko Fiona Parfume Kisaran berdiri pada tahun 2016 yang beralamat di Jl. Ir. H. Juanda Kelurahan Gambir Baru. Toko Fiona Parfume Kisaran bergerak dalam bidang penjualan parfum yang memiliki ketersediaan 150 varian parfum, pemilik Toko Fiona Parfume Kisaran adalah Ibu Adelina Mandasari yang mempunyai 3 pegawai kerja yang bertugas untuk melayani para konsumen yang datang untuk mencari berbagai varian parfum yang di inginkan konsumen</em></p>', 'Rabu', '2024-07-21', '09:40:00', '', 1);

-- --------------------------------------------------------

--
-- Table structure for table `promo`
--

CREATE TABLE `promo` (
  `id_promo` int(11) NOT NULL,
  `judul_promo` varchar(255) NOT NULL,
  `tanggal_promo` date NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `waktu` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `promo`
--

INSERT INTO `promo` (`id_promo`, `judul_promo`, `tanggal_promo`, `gambar`, `deskripsi`, `status`, `waktu`) VALUES
(7, 'PROMO 10%', '2024-08-20', '56ferrari black 100ml 1.jpg', NULL, '', '2024-08-20 04:42:08'),
(8, 'Promo Barang 1 Diskon 10 %', '2024-08-20', '6ansawi fastine 100ml .jpg', NULL, '', '2024-08-20 04:56:51'),
(9, 'Promo 5 %', '2024-08-20', '50alab silver 50ml.jpg', NULL, '', '2024-08-20 04:59:31'),
(10, 'promo 10%', '2024-08-17', '96ferrari black 100ml 1.jpg', NULL, '', '2024-08-21 00:58:24');

-- --------------------------------------------------------

--
-- Table structure for table `sambutan`
--

CREATE TABLE `sambutan` (
  `id_sambutan` int(5) NOT NULL,
  `username` varchar(30) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `judul_seo` varchar(100) NOT NULL,
  `isi_sambutan` text NOT NULL,
  `hari` varchar(20) NOT NULL,
  `tanggal` date NOT NULL,
  `jam` time NOT NULL,
  `gambar` varchar(100) NOT NULL,
  `dibaca` int(5) NOT NULL DEFAULT 1
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Dumping data for table `sambutan`
--

INSERT INTO `sambutan` (`id_sambutan`, `username`, `judul`, `judul_seo`, `isi_sambutan`, `hari`, `tanggal`, `jam`, `gambar`, `dibaca`) VALUES
(5, 'admin', 'Selamat    Datang  di  Fiona    Parfum', 'selamat----datang--di--fiona---parfume', '<p>Toko Fiona Parfume Kisaran berdiri pada tahun 2016 yang beralamat di Jl. Ir. H. Juanda Kelurahan Gambir Baru. Toko Fiona Parfume Kisaran bergerak dalam bidang penjualan parfum yang memiliki ketersediaan 150 varian parfum, pemilik Toko Fiona Parfume Kisaran adalah Ibu Adelina Mandasari yang mempunyai 3 pegawai kerja yang bertugas untuk melayani para konsumen yang datang untuk mencari berbagai varian parfum yang di inginkan konsumen</p>', 'senin', '2024-07-21', '09:40:00', '', 1);

-- --------------------------------------------------------

--
-- Table structure for table `sekilasinfo`
--

CREATE TABLE `sekilasinfo` (
  `id_sekilas` int(5) NOT NULL,
  `info` varchar(700) NOT NULL,
  `tgl_posting` date NOT NULL,
  `gambar` varchar(100) NOT NULL,
  `aktif` enum('Y','N') NOT NULL DEFAULT 'Y'
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Dumping data for table `sekilasinfo`
--

INSERT INTO `sekilasinfo` (`id_sekilas`, `info`, `tgl_posting`, `gambar`, `aktif`) VALUES
(7, 'Toko Fiona Parfume Kisaran bergerak dalam bidang penjualan parfum yang memiliki ketersediaan 150 varian parfum, pemilik Toko Fiona Parfume Kisaran adalah Ibu Adelina Mandasari yang mempunyai 3 pegawai kerja yang bertugas untuk melayani para konsumen yang datang untuk mencari berbagai varian parfum yang di inginkan konsumen', '2024-07-31', '', 'Y');

-- --------------------------------------------------------

--
-- Table structure for table `shop_pengiriman`
--

CREATE TABLE `shop_pengiriman` (
  `id_perusahaan` int(10) NOT NULL,
  `nama_perusahaan` varchar(100) NOT NULL,
  `username` varchar(50) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `gambar` varchar(100) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `shop_pengiriman`
--

INSERT INTO `shop_pengiriman` (`id_perusahaan`, `nama_perusahaan`, `username`, `gambar`) VALUES
(6, 'JNE', '', ''),
(5, 'TIKI', '', ''),
(7, 'POS EKSPRESS', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `statistik`
--

CREATE TABLE `statistik` (
  `ip` varchar(20) NOT NULL DEFAULT '',
  `tanggal` date NOT NULL,
  `hits` int(10) NOT NULL DEFAULT 1,
  `online` varchar(255) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `statistik`
--

INSERT INTO `statistik` (`ip`, `tanggal`, `hits`, `online`) VALUES
('127.0.0.1', '2017-09-05', 3, '1504621276'),
('127.0.0.1', '2017-09-04', 1, '1504485563'),
('127.0.0.1', '2017-09-03', 35, '1504448537'),
('::1', '2020-09-22', 54, '1600793579'),
('::1', '2020-09-23', 53, '1600844411'),
('::1', '2020-10-08', 3, '1602140274'),
('::1', '2020-11-04', 10, '1604484539'),
('::1', '2020-11-05', 13, '1604566641'),
('::1', '2020-11-14', 28, '1605327692'),
('::1', '2020-11-15', 44, '1605412260'),
('::1', '2020-11-17', 44, '1605584994'),
('::1', '2020-11-23', 56, '1606113239'),
('::1', '2020-11-25', 8, '1606285565'),
('::1', '2020-11-27', 128, '1606487767'),
('::1', '2020-11-28', 19, '1606542757'),
('::1', '2020-12-05', 13, '1607140812'),
('::1', '2020-12-06', 42, '1607243052'),
('::1', '2020-12-07', 5, '1607353847'),
('::1', '2020-12-08', 45, '1607398695'),
('127.0.0.1', '2020-12-14', 20, '1607935503'),
('::1', '2020-12-14', 8, '1607935722'),
('::1', '2020-12-15', 5, '1608007758'),
('127.0.0.1', '2020-12-17', 10, '1608188226'),
('::1', '2020-12-17', 6, '1608184567'),
('127.0.0.1', '2021-02-08', 23, '1612795740'),
('127.0.0.1', '2021-02-24', 229, '1614159183'),
('127.0.0.1', '2021-02-25', 43, '1614245781'),
('127.0.0.1', '2021-02-27', 72, '1614409421'),
('127.0.0.1', '2021-03-02', 35, '1614660076'),
('127.0.0.1', '2021-03-03', 17, '1614751763'),
('::1', '2021-03-03', 1, '1614751972'),
('127.0.0.1', '2021-03-10', 15, '1615346437'),
('::1', '2021-03-10', 1, '1615344165'),
('::1', '2021-03-24', 107, '1616576642'),
('::1', '2021-03-26', 109, '1616749532'),
('::1', '2021-03-31', 5, '1617157845'),
('110.137.19.33', '2021-03-31', 6, '1617158066'),
('112.215.230.128', '2021-03-31', 1, '1617204926'),
('36.71.139.185', '2021-04-01', 1, '1617267210'),
('112.215.230.189', '2021-04-02', 3, '1617355641'),
('36.71.139.205', '2021-04-04', 2, '1617535064'),
('140.213.154.104', '2021-04-04', 95, '1617541144'),
('140.213.154.47', '2021-04-05', 7, '1617599138'),
('112.215.229.38', '2021-04-08', 1, '1617861877'),
('34.77.162.16', '2021-04-09', 1, '1617924819'),
('140.213.153.188', '2021-04-09', 12, '1617938867'),
('34.246.185.52', '2021-04-12', 1, '1618225185'),
('140.213.158.9', '2021-04-14', 2, '1618374237'),
('34.96.130.12', '2021-04-14', 1, '1618375224'),
('112.215.229.188', '2021-04-15', 9, '1618469061'),
('140.213.159.92', '2021-04-15', 5, '1618490097'),
('34.77.162.4', '2021-04-16', 1, '1618514702'),
('140.213.153.22', '2021-04-16', 5, '1618577774'),
('34.77.162.29', '2021-04-17', 1, '1618602428'),
('140.213.153.237', '2021-04-17', 2, '1618639434'),
('114.122.11.39', '2021-04-18', 37, '1618721194'),
('114.122.8.10', '2021-04-18', 22, '1618722255'),
('114.122.7.15', '2021-04-18', 3, '1618756230'),
('114.122.44.242', '2021-04-19', 3, '1618803342'),
('112.215.229.90', '2021-04-20', 2, '1618867563'),
('34.77.162.33', '2021-04-20', 1, '1618867525'),
('112.215.229.102', '2021-04-20', 15, '1618871417'),
('112.215.229.194', '2021-04-20', 9, '1618900729'),
('34.86.35.4', '2021-04-20', 1, '1618897463'),
('51.158.109.3', '2021-04-20', 1, '1618908466'),
('140.213.156.119', '2021-04-20', 9, '1618914734'),
('140.213.156.205', '2021-04-20', 19, '1618930725'),
('114.122.43.246', '2021-04-20', 5, '1618918154'),
('114.5.146.218', '2021-04-20', 7, '1618919424'),
('140.213.156.99', '2021-04-21', 8, '1618955482'),
('36.68.140.216', '2021-04-21', 13, '1618972671'),
('140.213.156.36', '2021-04-21', 71, '1618982502'),
('173.252.83.24', '2021-04-21', 1, '1618969387'),
('173.252.83.19', '2021-04-21', 3, '1618970676'),
('34.96.130.11', '2021-04-21', 1, '1618971646'),
('173.252.83.15', '2021-04-21', 1, '1618974765'),
('110.50.81.196', '2021-04-21', 1, '1618979609'),
('173.252.83.23', '2021-04-21', 1, '1618980879'),
('34.77.162.28', '2021-04-21', 1, '1618981361'),
('173.252.83.13', '2021-04-21', 2, '1618981436'),
('173.252.83.119', '2021-04-21', 1, '1618981436'),
('31.13.115.2', '2021-04-21', 1, '1618981513'),
('173.252.83.8', '2021-04-21', 1, '1618982507'),
('51.158.109.3', '2021-04-22', 1, '1619039148'),
('34.221.29.19', '2021-04-23', 1, '1619143083'),
('34.77.162.16', '2021-04-24', 1, '1619222779'),
('34.86.35.29', '2021-04-24', 1, '1619235846'),
('54.195.13.167', '2021-04-25', 1, '1619299595'),
('35.239.244.49', '2021-04-25', 1, '1619367537'),
('35.239.244.49', '2021-04-26', 1, '1619376400'),
('34.77.162.25', '2021-04-28', 1, '1619554067'),
('34.77.162.32', '2021-04-28', 1, '1619570376'),
('34.96.130.22', '2021-04-30', 1, '1619761006'),
('34.77.162.29', '2021-05-01', 1, '1619847040'),
('167.99.118.9', '2021-05-05', 1, '1620184220'),
('107.150.63.174', '2021-05-12', 1, '1620812257'),
('107.150.63.171', '2021-05-15', 1, '1621021440'),
('163.172.180.25', '2021-05-18', 1, '1621280808'),
('52.38.225.103', '2021-05-19', 1, '1621407539'),
('51.15.205.3', '2021-05-20', 1, '1621518321'),
('18.223.107.225', '2021-05-22', 1, '1621617390'),
('15.206.151.18', '2021-05-24', 1, '1621804189'),
('54.218.13.184', '2021-05-26', 1, '1621969843'),
('35.81.76.192', '2021-05-26', 1, '1621969843'),
('54.221.27.173', '2021-05-26', 1, '1621973025'),
('65.155.30.101', '2021-05-26', 1, '1621987822'),
('192.151.156.188', '2021-05-26', 1, '1622019548'),
('104.131.7.104', '2021-06-04', 1, '1622745564'),
('52.213.227.242', '2021-06-05', 1, '1622861653'),
('63.33.210.247', '2021-06-10', 1, '1623272583'),
('104.197.165.66', '2021-06-17', 2, '1623945623'),
('36.71.137.238', '2021-06-18', 8, '1623991683'),
('127.0.0.1', '2021-06-18', 40, '1623995556'),
('::1', '2021-06-18', 7, '1623993370'),
('::1', '2012-01-07', 27, '1325939641'),
('::1', '2021-06-19', 13, '1624092351'),
('127.0.0.1', '2021-06-19', 1, '1624091311'),
('::1', '2012-01-03', 15, '1325541051'),
('::1', '2021-06-22', 17, '1624314428'),
('127.0.0.1', '2021-06-22', 2, '1624314371'),
('::1', '2012-01-02', 177, '1325463044'),
('::1', '2021-06-26', 26, '1624698427'),
('127.0.0.1', '2021-06-26', 1, '1624673046'),
('::1', '2021-06-28', 46, '1624877041'),
('127.0.0.1', '2012-01-02', 7, '1325461933'),
('::1', '2021-06-27', 4, '1624772732'),
('::1', '2012-01-05', 25, '1325726114'),
('::1', '2012-01-09', 33, '1326090900'),
('127.0.0.1', '2012-01-09', 2, '1326088695'),
('::1', '2021-07-05', 62, '1625482300'),
('127.0.0.1', '2021-07-05', 3, '1625482113'),
('::1', '2021-07-07', 38, '1625593090'),
('::1', '2021-07-06', 2, '1625590664'),
('::1', '2021-08-02', 21, '1627842205'),
('::1', '2022-06-08', 13, '1654648082'),
('::1', '2024-02-22', 16, '1708600258'),
('::1', '2024-02-27', 17, '1709011434'),
('127.0.0.1', '2024-02-27', 19, '1709010367'),
('::1', '2024-03-13', 9, '1710346168'),
('::1', '2024-03-14', 50, '1710434427'),
('::1', '2024-03-15', 78, '1710515906'),
('::1', '2024-03-17', 2, '1710650925'),
('::1', '2024-03-18', 1, '1710742750'),
('::1', '2024-03-19', 1, '1710815093'),
('::1', '2024-03-24', 1, '1711213843'),
('::1', '2024-03-28', 1, '1711642712'),
('::1', '2024-03-29', 1, '1711649108'),
('::1', '2024-07-24', 2, '1721779710'),
('::1', '2024-08-21', 7, '1724231941');

-- --------------------------------------------------------

--
-- Table structure for table `tag`
--

CREATE TABLE `tag` (
  `id_tag` int(5) NOT NULL,
  `nama_tag` varchar(100) NOT NULL,
  `username` varchar(30) NOT NULL,
  `tag_seo` varchar(100) NOT NULL,
  `count` int(5) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Dumping data for table `tag`
--

INSERT INTO `tag` (`id_tag`, `nama_tag`, `username`, `tag_seo`, `count`) VALUES
(39, 'Fashion', 'admin', 'fashion', 1),
(40, 'Kabar-kabari', 'admin', 'kabarkabari', 0),
(41, 'Tips & Trik', 'admin', 'tips--trik', 3);

-- --------------------------------------------------------

--
-- Table structure for table `templates`
--

CREATE TABLE `templates` (
  `id_templates` int(5) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `username` varchar(30) NOT NULL,
  `pembuat` varchar(50) NOT NULL,
  `folder` varchar(50) NOT NULL,
  `aktif` enum('Ya','Tidak') NOT NULL DEFAULT 'Tidak'
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Dumping data for table `templates`
--

INSERT INTO `templates` (`id_templates`, `judul`, `username`, `pembuat`, `folder`, `aktif`) VALUES
(18, 'Tema 01', 'admin', '1', 'templates/tema01', 'Ya');

-- --------------------------------------------------------

--
-- Table structure for table `testimoni`
--

CREATE TABLE `testimoni` (
  `id_testimoni` int(5) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `kota` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `pesan` text NOT NULL,
  `rate` float NOT NULL,
  `tanggal` date NOT NULL,
  `dibaca` enum('Y','N') NOT NULL DEFAULT 'N'
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Dumping data for table `testimoni`
--

INSERT INTO `testimoni` (`id_testimoni`, `nama`, `kota`, `email`, `pesan`, `rate`, `tanggal`, `dibaca`) VALUES
(49, 'Nama', 'Asal/Kota', 'Email', ' Pesan   ', 0, '2024-01-02', 'Y'),
(50, 'sdf sd fds', 'dfsdfs', 'asd a@sdafsd.ghjfg', '   sdfsd  rsearrtsert  set   ', 0, '2024-03-15', 'N'),
(51, 'sdf sd fds', 'dfsdfs', 'asd a@sdafsd.ghjfg', '   sdfsd  rsearrtsert  set   ', 0, '2024-03-15', 'N'),
(52, 'sdf sd fds', 'dfsdfs', 'asd a@sdafsd.ghjfg', '   sdfsd  rsearrtsert  set   ', 0, '2024-03-15', 'N'),
(53, 'sdf sd fds', 'dfsdfs', 'asd a@sdafsd.ghjfg', '   sdfsd  rsearrtsert  set   ', 0, '2024-03-15', 'N'),
(54, 'sdf sd fds', 'dfsdfs', 'asd a@sdafsd.ghjfg', '   sdfsd  rsearrtsert  set   ', 0, '2024-03-15', 'N'),
(55, 'sdf sd fds', 'dfsdfs', 'asd a@sdafsd.ghjfg', '   sdfsd  rsearrtsert  set   ', 0, '2024-03-15', 'N'),
(56, 'sdf sd fds', 'dfsdfs', 'asd a@sdafsd.ghjfg', '   sdfsd  rsearrtsert  set   ', 0, '2024-03-15', 'N'),
(57, 'sdf sd fdsasd', 'dfsdfs', 'asd a@sdafsd.ghjfg', '   sdfsd  rsearrtsert  seta  as  das   ', 2, '2024-03-15', 'N'),
(58, 'sdf sd fdsasd', 'dfsdfs', 'asd a@sdafsd.ghjfg', '   sdfsd  rsearrtsert  seta  as  das   ', 5, '2024-03-15', 'Y');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `no_telp` varchar(20) NOT NULL,
  `foto` varchar(100) NOT NULL,
  `level` varchar(20) NOT NULL DEFAULT 'user',
  `blokir` enum('Ya','Tidak') NOT NULL DEFAULT 'Tidak',
  `id_session` varchar(100) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`username`, `password`, `nama_lengkap`, `email`, `no_telp`, `foto`, `level`, `blokir`, `id_session`) VALUES
('admin', '21232f297a57a5a743894a0e4a801fc3', 'admin', 'admin@gmail.com', '082167559397', '22logo 3.png', 'admin', 'Tidak', 'guuuhclhf4v3muhhucdvv2bh72'),
('pemilik', '58399557dae3c60e23c78606771dfa3d', 'Yofiza Sari Rambe', 'Yofizasari@gmail.com', '08523139663522', '51logo 3.png', 'user', 'Tidak', '58399557dae3c60e23c78606771dfa3d');

-- --------------------------------------------------------

--
-- Table structure for table `users_modul`
--

CREATE TABLE `users_modul` (
  `id_umod` int(11) NOT NULL,
  `id_session` varchar(100) NOT NULL,
  `id_modul` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users_modul`
--

INSERT INTO `users_modul` (`id_umod`, `id_session`, `id_modul`) VALUES
(1, '5bi6b98a7r02hvh15dsog2vfo2', 84),
(2, '5bi6b98a7r02hvh15dsog2vfo2', 92),
(3, '5bi6b98a7r02hvh15dsog2vfo2', 77),
(4, '5bi6b98a7r02hvh15dsog2vfo2', 80),
(5, '08bdba24f01f56d1404fb0a0a66f144b', 88),
(6, '58399557dae3c60e23c78606771dfa3d', 79),
(7, '58399557dae3c60e23c78606771dfa3d', 82),
(8, '58399557dae3c60e23c78606771dfa3d', 85);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `banner`
--
ALTER TABLE `banner`
  ADD PRIMARY KEY (`id_banner`);

--
-- Indexes for table `blog`
--
ALTER TABLE `blog`
  ADD PRIMARY KEY (`id_blog`);

--
-- Indexes for table `carabeli`
--
ALTER TABLE `carabeli`
  ADD PRIMARY KEY (`id_carabeli`);

--
-- Indexes for table `counter_ips`
--
ALTER TABLE `counter_ips`
  ADD UNIQUE KEY `ip` (`ip`);

--
-- Indexes for table `counter_values`
--
ALTER TABLE `counter_values`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `download`
--
ALTER TABLE `download`
  ADD PRIMARY KEY (`id_download`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id_gallery`);

--
-- Indexes for table `halamanstatis`
--
ALTER TABLE `halamanstatis`
  ADD PRIMARY KEY (`id_halaman`);

--
-- Indexes for table `header`
--
ALTER TABLE `header`
  ADD PRIMARY KEY (`id_header`);

--
-- Indexes for table `hubungi`
--
ALTER TABLE `hubungi`
  ADD PRIMARY KEY (`id_hubungi`);

--
-- Indexes for table `identitas`
--
ALTER TABLE `identitas`
  ADD PRIMARY KEY (`id_identitas`);

--
-- Indexes for table `iklan`
--
ALTER TABLE `iklan`
  ADD PRIMARY KEY (`id_iklan`);

--
-- Indexes for table `iklan_popup`
--
ALTER TABLE `iklan_popup`
  ADD PRIMARY KEY (`id_iklan_popup`);

--
-- Indexes for table `katajelek`
--
ALTER TABLE `katajelek`
  ADD PRIMARY KEY (`id_jelek`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `kategoriblog`
--
ALTER TABLE `kategoriblog`
  ADD PRIMARY KEY (`id_kategoriblog`);

--
-- Indexes for table `komentar`
--
ALTER TABLE `komentar`
  ADD PRIMARY KEY (`id_komentar`);

--
-- Indexes for table `kota`
--
ALTER TABLE `kota`
  ADD PRIMARY KEY (`id_kota`);

--
-- Indexes for table `kustomer`
--
ALTER TABLE `kustomer`
  ADD PRIMARY KEY (`id_kustomer`);

--
-- Indexes for table `logo`
--
ALTER TABLE `logo`
  ADD PRIMARY KEY (`id_logo`);

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id_menu`);

--
-- Indexes for table `modul`
--
ALTER TABLE `modul`
  ADD PRIMARY KEY (`id_modul`);

--
-- Indexes for table `mod_bank`
--
ALTER TABLE `mod_bank`
  ADD PRIMARY KEY (`id_bank`);

--
-- Indexes for table `mod_ym`
--
ALTER TABLE `mod_ym`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `newsletter`
--
ALTER TABLE `newsletter`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notif`
--
ALTER TABLE `notif`
  ADD PRIMARY KEY (`id_notif`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id_orders`);

--
-- Indexes for table `orders_temp`
--
ALTER TABLE `orders_temp`
  ADD PRIMARY KEY (`id_orders_temp`);

--
-- Indexes for table `perbaikan`
--
ALTER TABLE `perbaikan`
  ADD PRIMARY KEY (`id_perbaikan`);

--
-- Indexes for table `peta`
--
ALTER TABLE `peta`
  ADD PRIMARY KEY (`id_peta`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`);

--
-- Indexes for table `profil`
--
ALTER TABLE `profil`
  ADD PRIMARY KEY (`id_profil`);

--
-- Indexes for table `promo`
--
ALTER TABLE `promo`
  ADD PRIMARY KEY (`id_promo`);

--
-- Indexes for table `sambutan`
--
ALTER TABLE `sambutan`
  ADD PRIMARY KEY (`id_sambutan`);

--
-- Indexes for table `sekilasinfo`
--
ALTER TABLE `sekilasinfo`
  ADD PRIMARY KEY (`id_sekilas`);

--
-- Indexes for table `shop_pengiriman`
--
ALTER TABLE `shop_pengiriman`
  ADD PRIMARY KEY (`id_perusahaan`);

--
-- Indexes for table `tag`
--
ALTER TABLE `tag`
  ADD PRIMARY KEY (`id_tag`);

--
-- Indexes for table `templates`
--
ALTER TABLE `templates`
  ADD PRIMARY KEY (`id_templates`);

--
-- Indexes for table `testimoni`
--
ALTER TABLE `testimoni`
  ADD PRIMARY KEY (`id_testimoni`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`username`);

--
-- Indexes for table `users_modul`
--
ALTER TABLE `users_modul`
  ADD PRIMARY KEY (`id_umod`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `banner`
--
ALTER TABLE `banner`
  MODIFY `id_banner` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `blog`
--
ALTER TABLE `blog`
  MODIFY `id_blog` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `carabeli`
--
ALTER TABLE `carabeli`
  MODIFY `id_carabeli` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `download`
--
ALTER TABLE `download`
  MODIFY `id_download` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id_gallery` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=140;

--
-- AUTO_INCREMENT for table `halamanstatis`
--
ALTER TABLE `halamanstatis`
  MODIFY `id_halaman` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `header`
--
ALTER TABLE `header`
  MODIFY `id_header` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- AUTO_INCREMENT for table `hubungi`
--
ALTER TABLE `hubungi`
  MODIFY `id_hubungi` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `identitas`
--
ALTER TABLE `identitas`
  MODIFY `id_identitas` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `iklan`
--
ALTER TABLE `iklan`
  MODIFY `id_iklan` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `iklan_popup`
--
ALTER TABLE `iklan_popup`
  MODIFY `id_iklan_popup` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `katajelek`
--
ALTER TABLE `katajelek`
  MODIFY `id_jelek` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `kategoriblog`
--
ALTER TABLE `kategoriblog`
  MODIFY `id_kategoriblog` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `komentar`
--
ALTER TABLE `komentar`
  MODIFY `id_komentar` int(5) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kota`
--
ALTER TABLE `kota`
  MODIFY `id_kota` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `logo`
--
ALTER TABLE `logo`
  MODIFY `id_logo` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id_menu` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `modul`
--
ALTER TABLE `modul`
  MODIFY `id_modul` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=109;

--
-- AUTO_INCREMENT for table `mod_bank`
--
ALTER TABLE `mod_bank`
  MODIFY `id_bank` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `mod_ym`
--
ALTER TABLE `mod_ym`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `newsletter`
--
ALTER TABLE `newsletter`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `notif`
--
ALTER TABLE `notif`
  MODIFY `id_notif` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id_orders` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `orders_temp`
--
ALTER TABLE `orders_temp`
  MODIFY `id_orders_temp` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=450;

--
-- AUTO_INCREMENT for table `perbaikan`
--
ALTER TABLE `perbaikan`
  MODIFY `id_perbaikan` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `peta`
--
ALTER TABLE `peta`
  MODIFY `id_peta` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=292;

--
-- AUTO_INCREMENT for table `profil`
--
ALTER TABLE `profil`
  MODIFY `id_profil` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `promo`
--
ALTER TABLE `promo`
  MODIFY `id_promo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `sambutan`
--
ALTER TABLE `sambutan`
  MODIFY `id_sambutan` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `sekilasinfo`
--
ALTER TABLE `sekilasinfo`
  MODIFY `id_sekilas` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `shop_pengiriman`
--
ALTER TABLE `shop_pengiriman`
  MODIFY `id_perusahaan` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tag`
--
ALTER TABLE `tag`
  MODIFY `id_tag` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `templates`
--
ALTER TABLE `templates`
  MODIFY `id_templates` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `testimoni`
--
ALTER TABLE `testimoni`
  MODIFY `id_testimoni` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `users_modul`
--
ALTER TABLE `users_modul`
  MODIFY `id_umod` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
