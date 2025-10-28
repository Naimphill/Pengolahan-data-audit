-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 12, 2022 at 08:20 AM
-- Server version: 10.4.6-MariaDB
-- PHP Version: 7.3.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_bandot`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_aktivitas`
--

CREATE TABLE `tbl_aktivitas` (
  `id_aktivitas` int(5) NOT NULL,
  `id_tahapan` int(5) NOT NULL,
  `aktivitas` varchar(100) NOT NULL,
  `nama_aktivitas` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_aktivitas`
--

INSERT INTO `tbl_aktivitas` (`id_aktivitas`, `id_tahapan`, `aktivitas`, `nama_aktivitas`) VALUES
(1, 1, 'Aktivitas 1', 'Evaluasi Tata Kelola'),
(2, 1, 'Aktivitas 2', 'Pengarahan Tata Kelola'),
(3, 1, 'Aktivitas 3', 'Pemantauan Tata Kelola'),
(4, 2, 'Aktivitas 1', 'Manajemen Risiko'),
(5, 2, 'Aktivitas 2', 'Manajemen SDM'),
(6, 2, 'Aktivitas 3', 'Manajemen Data'),
(7, 2, 'Aktivitas 4', 'Manajemen Perencanaan Layanan'),
(8, 3, 'Aktivitas 1', 'Manajemen Pengetahuan'),
(9, 3, 'Aktivitas 2', 'Manajemen Perubahan'),
(10, 3, 'Aktivitas 3', 'Manajemen Aset'),
(11, 3, 'Aktivitas 4', 'Manajemen Pengembangan Layanan'),
(12, 4, 'Aktivitas 1', 'Manajemen Operasional Layanan'),
(13, 5, 'Aktivitas 1', 'Manajemen Sistem Pengendalian Internal'),
(14, 6, 'Aktivitas 1', 'Kebutuhan Bisnis (Business Requirement)'),
(15, 6, 'Aktivitas 2', 'Kebutuhan Jaringan (Network Requirement)'),
(16, 6, 'Aktivitas 3', 'Rancangan Jaringan (Network Design)'),
(17, 7, 'Aktivitas 1', 'Implementasi Jaringan (Network implementation)'),
(18, 7, 'Aktivitas 2', 'Instalasi (Installation)'),
(19, 7, 'Aktivitas 3', 'Pengujian (Testing)'),
(20, 8, 'Aktivitas 1', 'Utilisasi/ Kinerja Jaringan (Network utilization/performance)'),
(21, 9, 'Aktivitas 1', 'Pemeliharaan Jaringan (Network Maintenance)'),
(22, 9, 'Aktivitas 2', 'Manajemen Konfigurasi Jaringan/MKJ (Network Configuration Management)'),
(23, 10, 'Aktivitas 1', 'Kepatuhan berkaitan dengan aplikasi umum'),
(24, 11, 'Aktivitas 1', 'Kelaikan'),
(25, 12, 'Aktivitas 1', 'Prinsip'),
(26, 12, 'Aktivitas 2', 'Kebijakan'),
(27, 12, 'Aktivitas 3', 'Organisasi'),
(28, 12, 'Aktivitas 4', 'Teknis'),
(29, 13, 'Aktivitas 1', 'Implementasi'),
(30, 13, 'Aktivitas 2', 'Instalasi'),
(31, 13, 'Aktivitas 3', 'Pengujian'),
(32, 14, 'Aktivitas 1', 'Penyelenggaraan'),
(33, 14, 'Aktivitas 2', 'Dokumen Mekanisme Kerja'),
(34, 15, 'Aktivitas 1', 'Pemeliharaan'),
(35, 16, 'Aktivitas 1', 'Kepatuhan berkaitan dengan aplikasi umum'),
(36, 16, 'Aktivitas 2', 'Standard'),
(37, 17, 'Aktivitas 1', 'Kelaikan'),
(38, 18, 'Aktivitas 1', 'Analisis Kebutuhan'),
(39, 18, 'Aktivitas 2', 'Pengelolaan Lokasi'),
(40, 18, 'Aktivitas 3', 'Pengelolaan Bangunan'),
(41, 18, 'Aktivitas 4', 'Pengelolaan Kebakaran'),
(42, 18, 'Aktivitas 5', 'Pengelolaan Kelistrikan'),
(43, 18, 'Aktivitas 6', 'Pengelolaan Suhu Ruangan'),
(44, 18, 'Aktivitas 7', 'Pengelolaan Pengkabelan'),
(45, 18, 'Aktivitas 8', 'Pengelolaan Pembagian Ruangan'),
(46, 18, 'Aktivitas 9', 'Sistem monitoring lingkungan Pusat Data'),
(47, 18, 'Aktivitas 10', 'Persediaan bahan bakar'),
(48, 18, 'Aktivitas 11', 'Pengelolaan sistem pendinginan'),
(49, 18, 'Aktivitas 12', 'Pengelolaan sistem jaringan data'),
(50, 19, 'Aktivitas 1', 'Implementasi'),
(51, 19, 'Aktivitas 2', 'Instalasi'),
(52, 19, 'Aktivitas 3', 'Pengujian'),
(53, 20, 'Aktivitas 1', 'Organisasi'),
(54, 20, 'Aktivitas 2', 'Tata Kerja'),
(55, 20, 'Aktivitas 3', 'Manajemen Operasi'),
(56, 20, 'Aktivitas 4', 'Pusat Pemulihan Bencana'),
(57, 20, 'Aktivitas 5', 'Infrastruktur'),
(58, 20, 'Aktivitas 6', 'Manajemen SDM pusat data'),
(59, 20, 'Aktivitas 7', 'Monitoring, pelaporan dan pengendalian'),
(60, 20, 'Aktivitas 8', 'Manajemen keberlangsungan'),
(61, 20, 'Aktivitas 9', 'Manajemen layanan pusat data'),
(62, 21, 'Aktivitas 1', 'Pemeliharaan'),
(63, 21, 'Aktivitas 2', 'Manajemen Konfigurasi Perangkat Keras/MKP (Hardware Configuration Management)'),
(64, 21, 'Aktivitas 3', 'Pemantauan'),
(65, 22, 'Aktivitas 1', 'Hukum'),
(66, 22, 'Aktivitas 2', 'Standard'),
(67, 23, 'Aktivitas 1', 'Sertifikasi Pusat Data'),
(68, 23, 'Aktivitas 2', 'Sertifikasi Personil');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_audit`
--

CREATE TABLE `tbl_audit` (
  `id_audit` int(5) NOT NULL,
  `nama_audit` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_audit`
--

INSERT INTO `tbl_audit` (`id_audit`, `nama_audit`) VALUES
(1, 'Infrastruktur Nasional & Instansi Pusat dan Pemerintah Daerah (IPPD)'),
(2, 'Infrastuktur Nasional');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_domain`
--

CREATE TABLE `tbl_domain` (
  `id_domain` int(5) NOT NULL,
  `id_audit` int(5) NOT NULL,
  `domain` varchar(100) NOT NULL,
  `nama_domain` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_domain`
--

INSERT INTO `tbl_domain` (`id_domain`, `id_audit`, `domain`, `nama_domain`) VALUES
(1, 1, 'Domain 1', 'Tata Kelola'),
(2, 1, 'Domain 2', 'Manajemen'),
(3, 1, 'Domain 3', 'Fungsionalitas dan Kinerja Jaringan Intra Pemerintah'),
(4, 1, 'Domain 4', 'Aspek Lain Jaringan Intra Pemerintah'),
(5, 1, 'Domain 3', 'Fungsionalitas dan Kinerja Sistem Penghubung Layanan'),
(6, 1, 'Domain 4', 'Aspek Lain Sistem Penghubung Layanan'),
(7, 2, 'Domain 3', 'Fungsionalitas dan Kinerja Pusat Data'),
(8, 2, 'Domain 4', 'Aspek Lain Pusat Data');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_indikator`
--

CREATE TABLE `tbl_indikator` (
  `id_indikator` int(5) NOT NULL,
  `id_audit` int(5) NOT NULL,
  `id_domain` int(5) NOT NULL,
  `id_tahapan` int(5) NOT NULL,
  `id_aktivitas` int(5) NOT NULL,
  `indi` varchar(100) NOT NULL,
  `indikator` varchar(100) NOT NULL,
  `nama_indikator` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_indikator`
--

INSERT INTO `tbl_indikator` (`id_indikator`, `id_audit`, `id_domain`, `id_tahapan`, `id_aktivitas`, `indi`, `indikator`, `nama_indikator`) VALUES
(1, 1, 1, 1, 1, 'i1', 'Indikator 1', 'Bagaimana instansi mengevaluasi desain Tata Kelola I&T instansi ?'),
(2, 1, 1, 1, 1, 'i2', 'Indikator 2', 'Bagaimana instansi mengevaluasi portofolio investasi, layanan dan aset terkait I&T, serta mengidentifikasi dan mengevaluasi setiap perubahan dalam manajemen yang\nakan mengoptimalkan penciptaan nilai ?'),
(3, 1, 1, 1, 1, 'i3', 'Indikator 3', 'Bagaimana instansi menguji dan mengevaluasi efek risiko terhadap penggunaan aplikasi dalam instansi, serta memastikan apakah risiko terhadap nilai instansi terkait dengan penggunaan aplikasi telah diidentifikasi dan dikelola ?'),
(4, 1, 1, 1, 1, 'i4', 'Indikator 4', 'Bagaimana instansi memeriksa dan mengevaluasi kebutuhan sumber daya layanan dan\nI&T (keuangan dan SDM) untuk memenuhi kebutuhan instansi secara optimal ?'),
(5, 1, 1, 1, 1, 'i5', 'Indikator 5', 'Bagaimana instansi memeriksa dan mengevaluasi kebutuhan, keterlibatan dan pelaporan stakeholder, serta menetapkan prinsip-prinsip pelibatan dan komunikasi\ndengan para stakeholder ?'),
(6, 1, 1, 1, 2, 'i6', 'Indikator 6', 'Bagaimana instansi menginformasikan kepada pimpinan tentang prinsip-prinsip Tata Kelola I&T serta mendapatkan dukungan dan komitmen mereka, serta menetapkan\ninformasi yang diperlukan untuk pengambilan keputusan yang tepat ?'),
(7, 1, 1, 1, 2, 'i7', 'Indikator 7', 'Bagaimana instansi mengarahkan prinsip manajemen nilai dan praktiknya untuk mewujudkan realisasi nilai optimal dari investasi terkait I&T di seluruh siklus hidup\nekonominya ?'),
(8, 1, 1, 1, 2, 'i8', 'Indikator 8', 'Bagaimana instansi mengarahkan penerapan praktik manajemen risiko guna memberikan jaminan bahwa praktik manajemen risiko I&T telah sesuai ?'),
(9, 1, 1, 1, 2, 'i9', 'Indikator 9', 'Bagaimana instansi memastikan penerapan prinsip-prinsip manajemen sumberdaya untuk memungkinkan penggunaan sumberdaya layanan dan I&T secara optimal ?'),
(10, 1, 1, 1, 2, 'i10', 'Indikator 10', 'Bagaimana instansi memastikan keterlibatan stakeholder komunikasi dan pelaporannya, termasuk mekanisme untuk memastikan kualitas dan kelengkapan informasi,\npengawasan pelaporan, serta menciptakan strategi komunikasi stakeholder ?'),
(11, 1, 1, 1, 3, 'i11', 'Indikator 11', 'Bagaimana instansi memantau efektivitas dan kinerja Tata Kelola I&T instansi, menilai apakah sistem tata kelola dan mekanisme yang diterapkan (termasuk struktur, prinsip dan proses) beroperasi secara efektif ?'),
(12, 1, 1, 1, 3, 'i12', 'Indikator 12', 'Bagaimana instansi memantau target dan indikator guna menentukan apakah instansi telah mendapatkan nilai dan manfaat yang diharapkan dari investasi dan layanan yang didukung I&T, serta mengidentifikasi masalah yang signifikan dan mempertimbangkan tindakan korektifnya ?'),
(13, 1, 1, 1, 3, 'i13', 'Indikator 13', 'Bagaimana instansi memantau target dan indikator utama dari proses manajemen risiko, serta menentukan bagaimana penyimpangan atau masalah akan diidentifikasi, dilacak dan dilaporkan untuk remediasi ?'),
(14, 1, 1, 1, 3, 'i14', 'Indikator 14', 'Bagaimana instansi memantau target dan indikator utama dari proses manajemen sumber daya, serta menentukan bagaimana penyimpangan atau masalah akan diidentifikasi, dilacak dan dilaporkan untuk remediasi ?'),
(15, 1, 1, 1, 3, 'i15', 'Indikator 15', 'Bagaimana instansi memantau tingkat keterlibatan stakeholder dan efektivitas komunikasi stakeholder, memastikan akurasi, kehandalan dan efektivitas, serta memastikan apakah persyaratan dalam hal pelaporan dan komunikasi terpenuhi ?'),
(16, 1, 2, 2, 4, 'i16', 'Indikator 16', 'Bagaimana instansi melakukan identifikasi dan mengumpulkan data yang relevan untuk melakukan identifikasi, analisis, dan pelaporan risiko terkait I&T?'),
(17, 1, 2, 2, 4, 'i17', 'Indikator 17', 'Bagaimana instansi mengembangkan pandangan yang kuat tentang risiko I&T aktual, untuk mendukung keputusan risiko ?'),
(18, 1, 2, 2, 4, 'i18', 'Indikator 18', 'Bagaimana instansi menjaga inventaris risiko dan atribut risiko yang diketahui, termasuk mendokumentasikan sumber daya terkait, kemampuan dan aktivitas kontrol saat ini terkait dengan item risiko?'),
(19, 1, 2, 2, 4, 'i19', 'Indikator 19', 'Bagaimana instansi mengkomunikasikan informasi tentang keadaan saat ini terkait paparan I&T dan peluang secara tepat waktu kepada semua pemangku kepentingan yang diperlukan untuk tanggapan yang tepat ?'),
(20, 1, 2, 2, 4, 'i20', 'Indikator 20', 'Bagaimana instansi mengelola peluang untuk mengurangi risiko?'),
(21, 1, 2, 2, 4, 'i21', 'Indikator 21', 'Bagaimana instansi menanggapi risiko yang terjadi secara tepat waktu dengan langkah- langkah efektif untuk membatasi besarnya kerugian ?'),
(22, 1, 2, 2, 5, 'i22', 'Indikator 22', 'Bagaimana instansi mengidentifikasi key person bidang TI?'),
(23, 1, 2, 2, 5, 'i23', 'Indikator 23', 'Bagaimana instansi mendefinisikan dan mengelola keahlian dan kompetensi personel?'),
(24, 1, 2, 2, 5, 'i24', 'Indikator 24', 'Bagaimana instansi memberi penilaian dan penghargaan terhadap kinerja pegawainya?'),
(25, 1, 2, 2, 5, 'i25', 'Indikator 25', 'Bagaimana cara instansi memahami dan mencatat kebutuhan SDM bisnis dan TI saat ini dan yang akan datang?'),
(26, 1, 2, 2, 5, 'i26', 'Indikator 26', 'Bagaimana instansi mengelola pegawai kontraknya yang mensupport keahlian I&T dan memenuhi kebijakan organisasi dan tetap sesuai dengan kebutuhan kontrak?'),
(27, 1, 2, 2, 6, 'i27', 'Indikator 27', 'Bagaimana instansi menyediakan data yang dapat dijadikan acuan untuk menghasilkan data yang akurat, mutakhir, dan dapat dibagipakaikan?'),
(28, 1, 2, 2, 6, 'i28', 'Indikator 28', 'Bagaimana instansi  mengelola dan meningkatkan aset data instansi, sejalan dengan strategi dan tujuan perusahaan dan menetapkan peran dan tanggung jawab untuk memastikan bahwa data perusahaan dikelola sebagai aset penting dan strategi pengelolaan data diterapkan dan dipelihara secara efektif dan berkelanjutan?'),
(29, 1, 2, 2, 6, 'i29', 'Indikator 29', 'Bagaimana instansi membuat, menyetujui, memperbarui, dan mempromosikan istilah dan definisi bisnis yang konsisten untuk mendorong penggunaan data bersama di seluruh instansi?'),
(30, 1, 2, 2, 6, 'i30', 'Indikator 30', 'Bagaimana instansi menetapkan proses dan infrastruktur untuk menentukan dan memperluas metadata tentang aset data instansi, dan berbagi data pendukung, memastikan kepatuhan penggunaan data, meningkatkan respons terhadap perubahan\nbisnis ?'),
(31, 1, 2, 2, 6, 'i31', 'Indikator 31', 'Bagaimana instansi menetapkan strategi terpadu di seluruh instansi untuk mencapai dan mempertahankan tingkat kualitas data (seperti kompleksitas, integritas, akurasi, kelengkapan, validitas, keterlacakan, dan ketepatan waktu) yang diperlukan untuk mendukung tujuan dan sasaran bisnis ?'),
(32, 1, 2, 2, 6, 'i32', 'Indikator 32', 'Bagaimana instansi menerapkan metodologi, proses, praktik, alat, dan templat profil data standar yang dapat diterapkan di beberapa repositori data dan penyimpanan data?'),
(33, 1, 2, 2, 6, 'i33', 'Indikator 33', 'Bagaimana instansi memberikan pendekatan sistematis untuk mengukur dan mengevaluasi kualitas data sesuai dengan proses dan teknik, dan bertentangan dengan aturan kualitas data?'),
(34, 1, 2, 2, 6, 'i34', 'Indikator 34', 'Bagaimana instansi menetapkan mekanisme, aturan, proses, dan metode untuk\nmemvalidasi dan memperbaiki data sesuai dengan aturan bisnis yang telah ditentukan?'),
(35, 1, 2, 2, 6, 'i35', 'Indikator 35', 'Bagaimana instansi memastikan bahwa instansi memahami, memetakan, inventaris, dan mengontrol aliran datanya melalui proses bisnis selama siklus hidup data, mulai dari penciptaan atau akuisisi hingga tidak digunakan?'),
(36, 1, 2, 2, 6, 'i36', 'Indikator 36', 'Bagaimana instansi memastikan bahwa pemeliharaan data memenuhi persyaratan instansi dan peraturan untuk ketersediaan data historis. Serta memastikan bahwa\npersyaratan hukum dan peraturan untuk pengarsipan dan penyimpanan data terpenuhi?'),
(37, 1, 2, 2, 6, 'i37', 'Indikator 37', 'Bagaimana instansi mengelola ketersediaan data penting untuk memastikan kesinambungan operasional?'),
(38, 1, 2, 2, 7, 'i38', 'Indikator 38', 'Bagaimana instansi menentukan sumber dana potensial, opsi pendanaan yang berbeda dan implikasi sumber pendanaan terhadap ekspektasi pengembalian investasi.'),
(39, 1, 2, 2, 7, 'i39', 'Indikator 39', 'Bagaimana instansi mengevaluasi dan prioritaskan kasus bisnis program dan putuskan proposal investasi'),
(40, 1, 2, 2, 7, 'i40', 'Indikator 40', 'Bagaimana instansi secara teratur, memantau dan optimalkan kinerja portofolio investasi dan program individual di seluruh siklus hidup investasi.'),
(41, 1, 2, 2, 7, 'i41', 'Indikator 41', 'Bagaimana instansi memelihara portofolio program dan proyek investasi, produk dan layanan I&T, dan aset I&T.'),
(42, 1, 2, 2, 7, 'i42', 'Indikator 42', 'Bagaimana instansi memantau manfaat dari menyediakan dan memelihara produk, layanan, dan kemampuan I&T yang sesuai, berdasarkan kasus bisnis yang disepakati dan saat ini.'),
(43, 1, 2, 2, 7, 'i43', 'Indikator 43', 'Bagaimana menganalisis persyaratan bisnis, serta sejauh mana layanan pendukung I&T dan tingkat layanan mendukung proses bisnis instansi?'),
(44, 1, 2, 2, 7, 'i44', 'Indikator 44', 'Bagaimana instansi menetapkan katalog layanan, mempublikasikan dan mempertahankan layanan pendukung TI di katalog layanan?'),
(45, 1, 2, 2, 7, 'i45', 'Indikator 45', 'Bagaimana menetapkan dan menyiapkan perjanjian layanan berdasarkan opsi dalam katalog layanan?'),
(46, 1, 2, 2, 7, 'i46', 'Indikator 46', 'Bagaimana memantau, melaporkan pencapaian dan mengidentifikasi tingkat layanan?'),
(47, 1, 2, 2, 7, 'i47', 'Indikator 47', 'Bagaimana melakukan tinjauan berkala atas perjanjian layanan dan menentukan kapan memerlukan merevisinya?'),
(48, 1, 2, 2, 7, 'i48', 'Indikator 48', 'Bagaimana instansi mencari dan mengidentifikasi, mengelompokkannya,  dan menetapkan kriteria untuk mengevaluasi vendor dan kontrak ?'),
(49, 1, 2, 2, 7, 'i49', 'Indikator 49', 'Bagaimana instansi memilih vendor sesuai kebutuhan yang ditentukan? kebutuhan harus dioptimalkan dengan masukan dari potensial vendor.'),
(50, 1, 2, 2, 7, 'i50', 'Indikator 50', 'Bagaimana memformalkan dan mengelola hubungan vendor serta memastikan bahwa kontrak sesuai dengan standar dan kebutuhan hukum dan peraturan instansi?'),
(51, 1, 2, 2, 7, 'i51', 'Indikator 51', 'Bagaimana mengidentifikasi dan mengelola risiko yang berkaitan dengan kemampuan vendor untuk secara terus-menerus memberikan pengiriman layanan yang aman, efisien\ndan efektif?'),
(52, 1, 2, 2, 7, 'i52', 'Indikator 52', 'Bagaimana meninjau secara berkala kinerja vendor secara keseluruhan, kepatuhan terhadap kebutuhan kontrak, dan nilai uangnya?'),
(53, 1, 2, 2, 7, 'i53', 'Indikator 53', 'Bagaimana instansi menetapkan dan memelihara sistem manajemen mutu (SMM)?'),
(54, 1, 2, 2, 7, 'i54', 'Indikator 54', 'Bagaimana instansi memfokuskan manajemen mutu pada pelanggan dengan menentukan kebutuhan mereka dan memastikan integrasi dalam praktik manajemen\nmutu?'),
(55, 1, 2, 2, 7, 'i55', 'Indikator 55', 'Bagaimana mengidentifikasi dan mempertahankan standar, prosedur dan praktik dari standar manajemen mutu ?'),
(56, 1, 2, 2, 7, 'i56', 'Indikator 56', 'Bagaimana memantau kualitas proses dan layanan secara berkelanjutan, agar sejalan dengan standar manajemen mutu?'),
(57, 1, 2, 2, 7, 'i57', 'Indikator 57', 'Bagaimana memelihara dan secara teratur mengumpulkan dan menganalisis data tentang sistem manajemen mutu (SMM) ?'),
(58, 1, 2, 3, 8, 'i58', 'Indikator 58', 'Bagaimana mengidentifikasi, memvalidasi, dan mengklasifikasikan beragam sumber informasi internal dan eksternal yang diperlukan untuk memungkinkan tata kelola dan\nmanajemen I&T, termasuk dokumen strategi, laporan kejadian dan konfigurasi informasi yang terjadi dari pengembangan ke operasi sebelum masuk proses berjalan?'),
(59, 1, 2, 3, 8, 'i59', 'Indikator 59', 'Bagaimana mengatur informasi berdasarkan kriteria klasifikasi?'),
(60, 1, 2, 3, 8, 'i60', 'Indikator 60', 'Bagaimana menyebarkan sumber pengetahuan yang tersedia untuk para stakeholder yang relevan dan mengomunikasikan bagaimana sumber daya tersebut dapat digunakan untuk memenuhi kebutuhan yang berbeda?'),
(61, 1, 2, 3, 8, 'i61', 'Indikator 61', 'Bagaimana mengukur penggunaan dan mengevaluasi peredaran serta relevansi informasi?'),
(62, 1, 2, 3, 9, 'i62', 'Indikator 62', 'Bagaimana mengevaluasi semua permintaan untuk perubahan dalam menentukan dampak pada bisnis proses dan layanan I&T, serta untuk menilai apakah perubahan akan berdampak buruk mempengaruhi lingkungan operasional dan menimbulkan risiko yang tidak dapat diterima?'),
(63, 1, 2, 3, 9, 'i63', 'Indikator 63', 'Bagaimana mengelola perubahan darurat untuk meminimalkan insiden lebih lanjut secara hati-hati?'),
(64, 1, 2, 3, 9, 'i64', 'Indikator 64', 'Bagaimana mempertahankan sistem pelacakan dan pelaporan untuk mendokumentasikan perubahan yang ditolak dan mengkomunikasikan status yang disetujui, perubahan-perubahan yang masih dalam proses dan lengkap?'),
(65, 1, 2, 3, 9, 'i65', 'Indikator 65', 'Bagaimana memperbarui solusi, dokumentasi pengguna dan prosedur-prosedur yang dipengaruhi oleh perubahan, setiap kali perubahan diterapkan?'),
(66, 1, 2, 3, 10, 'i66', 'Indikator 66', 'Bagaimana cara menyimpan catatan terkini, yang akurat dari semua aset I&T yang diperlukan untuk memberikan layanan serta aset yang dimiliki atau dikendalikan oleh instansi dengan harapan akan manfaatnya di masa depan (termasuk sumber daya dengan nilai ekonomis, seperti perangkat keras atau perangkat lunak)?'),
(67, 1, 2, 3, 10, 'i67', 'Indikator 67', 'Bagaimana instansi dapat mengidentifikasi aset yang sangat penting dalam menyediakan kapabilitas layanan? Selain itu juga bagaimana instansi dapat\nmemaksimalkan keandalan dan ketersediaan aset penting untuk mendukung kebutuhan bisnisnya?'),
(68, 1, 2, 3, 10, 'i68', 'Indikator 68', 'Bagaimana cara mengelola aset dari pengadaan hingga habis masa pemakaiannya? Kemudian bagaimana cara memastikan aset tersebut digunakan seefektif dan seefisien mungkin serta dipertanggungjawabkan dan dilindungi secara fisik dengan tepat sampai habis masa pakainya?'),
(69, 1, 2, 3, 10, 'i69', 'Indikator 69', 'Bagaimana instansi dapat secara teratur meninjau seluruh aset dasar untuk mengidentifikasi nilai optimal yang sejalan dengan kebutuhan bisnis?'),
(70, 1, 2, 3, 10, 'i70', 'Indikator 70', 'Bagaimana instansi mengelola lisensi perangkat lunak untuk mempertahankan jumlah lisensi yang optimal dan mendukung kebutuhan bisnis? Kemudian bagaimana cara instansi memastikan jumlah lisensi yang dimiliki cukup untuk mencakup perangkat lunak (software) terpasang (installed) yang digunakan?'),
(71, 1, 2, 3, 11, 'i71', 'Indikator 71', 'Bagaimana cara melakukan identifikasi, memprioritaskan, menentukan, dan menyetujui informasi bisnis, persyaratan fungsional, teknis dan kendali meliputi ruang lingkup / pemahaman semua inisiatif yang dibutuhkan untuk mencapai hasil yang diharapkan dari solusi bisnis yang diaktifkan I&T yang diusulkan?'),
(72, 1, 2, 3, 11, 'i72', 'Indikator 72', 'Bagaimana cara untuk melakukan studi kelayakan solusi alternatif potensial, menilai kelangsungan hidup (viability) dan memilih opsi yang disukai?'),
(73, 1, 2, 3, 11, 'i73', 'Indikator 73', 'Bagaimana cara mengidentifikasi, mendokumentasikan, memprioritaskan dan memitigasi fungsional, teknis dan risiko terkait pemrosesan informasi yang terkait dengan kebutuhan instansi, asumsi dan solusi yang diusulkan?'),
(74, 1, 2, 3, 11, 'i74', 'Indikator 74', 'Bagaimana mengkoordinasikan umpan balik dari stakeholder yang terkena dampak?'),
(75, 1, 2, 3, 11, 'i75', 'Indikator 75', 'Bagaimana mengembangkan dan mendokumentasikan desain high level untuk solusi dari sudut pandang teknologi, proses bisnis dan alur kerja?'),
(76, 1, 2, 3, 11, 'i76', 'Indikator 76', 'Bagaimana cara mengembangkan, mendokumentasikan dan menguraikan desain detail secara progresif?'),
(77, 1, 2, 3, 11, 'i77', 'Indikator 77', 'Bagaimana cara mengembangkan komponen solusi secara progresif dalam lingkungan yang terpisah, agar sesuai dengan desain rinci mengikuti standar dan persyaratan untuk\npengembangan dan dokumentasi, jaminan kualitas (QA), serta persetujuan?'),
(78, 1, 2, 3, 11, 'i78', 'Indikator 78', 'Bagaimana mendapatkan komponen-komponen solusi, berdasarkan rencana akuisisi, yang sesuai dengan persyaratan dan disain rinci, prinsip-prinsip arsitektur dan standar, pengadaan keseluruhan instansi dan prosedur-prosedur kontrak, persyaratan QA, serta standar-standar persetujuan?'),
(79, 1, 2, 3, 11, 'i79', 'Indikator 79', 'Bagaimana memasang dan mengkonfigurasikan solusi-solusi serta mengintegrasikan dengan aktivitas-aktivitas pada proses bisnis?'),
(80, 1, 2, 3, 11, 'i80', 'Indikator 80', 'Bagaimana mengembangkan, melihat kesempatan, dan menjalankan rencana QA yang selaras dengan QMS untuk mendapatkan kualitas yang ditentukan dalam definisi persyaratan serta kebijakan dan prosedur mutu perusahaan?'),
(81, 1, 2, 3, 11, 'i81', 'Indikator 81', 'Bagaimana menetapkan rencana pengujian dan lingkungan yang diperlukan untuk menguji individu serta komponen solusi terintegrasi?'),
(82, 1, 2, 3, 11, 'i82', 'Indikator 82', 'Bagaimana menjalankan pengujian secara terus menerus (termasuk kendali pengujian), dapat sesuai dengan rencana dan pengembangan pengujian yang ditentukan praktik di lingkungan yang sesuai?'),
(83, 1, 2, 3, 11, 'i83', 'Indikator 83', 'Bagaimana melacak status persyaratan individu (termasuk semua yang ditolak persyaratan) sepanjang siklus hidup proyek?'),
(84, 1, 2, 3, 11, 'i84', 'Indikator 84', 'Bagaimana mengembangkan dan melaksanakan rencana untuk pemeliharaan solusi dan komponen-komponen infrastruktur?'),
(85, 1, 2, 3, 11, 'i85', 'Indikator 85', 'Bagaimana menetapkan dan menyepakati produk IT atau Layanan baru atau yang diubah serta pilihan-pilihan service level?'),
(86, 1, 2, 3, 11, 'i86', 'Indikator 86', 'Bagaimana merancang, mengembangkan dan mengimplementasikan solusi dengan metodologi pengembangan yang tepat agar sesuai dengan strategi dan persyaratan keseluruhan?'),
(87, 1, 2, 3, 11, 'i87', 'Indikator 87', 'Bagaimana menilai ketersediaan, kinerja, dan kapasitas layanan serta sumber daya untuk memastikan bahwa kapasitas dan kinerja tersedia untuk mendukung kebutuhan bisnis dan memenuhi service level agreement (SLA)?'),
(88, 1, 2, 3, 11, 'i88', 'Indikator 88', 'Bagaimana mengidentifikasi layanan penting bagi instansi?'),
(89, 1, 2, 3, 11, 'i89', 'Indikator 89', 'Bagaimana merencanakan dan memprioritaskan implikasi-implikasi ketersediaan, kinerja, dan kapasitas dari perubahan kebutuhan-kebutuhan bisnis dan persyaratan layanan?'),
(90, 1, 2, 3, 11, 'i90', 'Indikator 90', 'Bagaimana memantau, mengukur, menganalisis, melaporkan dan meninjau ketersediaan, kinerja dan kapasitas?'),
(91, 1, 2, 3, 11, 'i91', 'Indikator 91', 'Bagaimana mengatasi penyimpangan dengan menginvestigasi dan menyelesaikan ketersediaan yang teridentifikasi, masalah kinerja dan kapasitas?'),
(92, 1, 2, 3, 11, 'i92', 'Indikator 92', 'Bagaimana menetapkan rencana implementasi yang mencakup konversi sistem dan data, kriteria acceptance test, komunikasi, pelatihan, persiapan rilis, promosi produksi,\ndukungan produksi awal, rencana fallback/backup, serta tinjauan pasca-implementasi?'),
(93, 1, 2, 3, 11, 'i93', 'Indikator 93', 'Bagaimana mempersiapkan proses bisnis, data layanan I&T dan migrasi infrastruktur sebagai bagian dari metode pengembangan instansi?'),
(94, 1, 2, 3, 11, 'i94', 'Indikator 94', 'Bagaimana menetapkan rencana pengujian berdasarkan pada standar instansi yang menentukan peran, tanggung jawab, serta kriteria masukan dan keluaran?'),
(95, 1, 2, 3, 11, 'i95', 'Indikator 95', 'Bagaimana menentukan dan menjalankan lingkungan pengujian yang aman untuk proses bisnis yang direncanakan dan lingkungan operasi TI dalam hal kinerja, kapasitas, keamanan, kendali internal, praktik operasional, kualitas data, persyaratan privasi, dan beban kerja?'),
(96, 1, 2, 3, 11, 'i96', 'Indikator 96', 'Bagaimana menguji perubahan secara independen, sesuai dengan rencana pengujian yang ditetapkan, sebelum migrasi ke lingkungan operasional yang berjalan?'),
(97, 1, 2, 3, 11, 'i97', 'Indikator 97', 'Bagaimana mengajukan solusi yang diterima kepada unit kerja pemilik dan unit kerja operasional?'),
(98, 1, 2, 3, 11, 'i98', 'Indikator 98', 'Bagaimana cara memberikan dukungan awal kepada pengguna dan operasi I&T untuk menyelesaikan masalah dan membantu menstabilkan solusi baru?'),
(99, 1, 2, 3, 11, 'i99', 'Indikator 99', 'Bagaimana melakukan tinjauan pasca-implementasi untuk mengkonfirmasi keluaran dan hasil, mengidentifikasi pelajaran yang dipetik, serta mengembangkan suatu rencana\naksi?'),
(100, 1, 2, 3, 11, 'i100', 'Indikator 100', 'Bagaimana instansi menetapkan dan memelihara model logis layanan, aset, infrastruktur, dan pencatatan item konfigurasi (configuration items/CIs), termasuk hubungan di antaranya? Kemudian bagaimana memasukkan CI yang dianggap perlu untuk mengelola layanan secara efektif dan untuk memberikan uraian utama dan dapat diandalkan tentang aset dalam layanan?'),
(101, 1, 2, 3, 11, 'i101', 'Indikator 101', 'Bagaimana instansi dapat membuat dan memelihara repositori manajemen konfigurasi serta membuat baseline konfigurasi yang terkendali?'),
(102, 1, 2, 3, 11, 'i102', 'Indikator 102', 'Bagaimana cara instansi mempertahankan repositori item konfigurasi (configuration items/CIs) yang mutakhir dengan mengisi perubahan konfigurasi apa pun?'),
(103, 1, 2, 3, 11, 'i103', 'Indikator 103', 'Bagaimana instansi menentukan dan membuat laporan konfigurasi pada perubahan status dari item konfigurasi?'),
(104, 1, 2, 3, 11, 'i104', 'Indikator 104', 'Bagaimana instansi secara berkala meninjau repositori konfigurasi serta memverifikasi kelengkapan dan kebenaran terhadap target yang diinginkan?'),
(105, 1, 2, 4, 12, 'i105', 'Indikator 105', 'Bagaimana instansi memelihara dan melakukan prosedur operasional dan tugas operasional secara handal dan konsisten?'),
(106, 1, 2, 4, 12, 'i106', 'Indikator 106', 'Bagaimana instansi mengelola pengoperasian layanan TI yang di-outsourcing-kan untuk menjaga perlindungan informasi instansi dan kehandalan penyampaian layanan?'),
(107, 1, 2, 4, 12, 'i107', 'Indikator 107', 'Bagaimana instansi memantau infrastruktur TI dan event yang relevan, menyimpan informasi kronologis dalam log operasional untuk merekonstruksi dan meninjau urutan waktu operasional dan kegiatan lain yang mendukungnya?'),
(108, 1, 2, 4, 12, 'i108', 'Indikator 108', 'Bagaimana instansi memelihara tindakan-tindakan untuk perlindungan terhadap faktor lingkungan, menginstal peralatan dan perangkat khusus untuk memantau dan mengendalikan lingkungan?'),
(109, 1, 2, 4, 12, 'i109', 'Indikator 109', 'Bagaimana instansi mengelola fasilitas, termasuk peralatan listrik dan komunikasi, sesuai dengan hukum dan peraturan, persyaratan teknis dan bisnis, spesifikasi vendor, dan pedoman kesehatan dan keselamatan?'),
(110, 1, 2, 4, 12, 'i110', 'Indikator 110', 'Bagaimana instansi menetapkan skema dan model klasifikasi untuk insiden dan permintaan layanan?'),
(111, 1, 2, 4, 12, 'i111', 'Indikator 111', 'Bagaimana instansi mengidentifikasi, mencatat, dan mengklasifikasi permintaan dan insiden layanan dan tetapkan prioritas sesuai dengan kekritisan bisnis dan perjanjian layanan?'),
(112, 1, 2, 4, 12, 'i112', 'Indikator 112', 'Bagaimana instansi memilih prosedur permintaan yang sesuai dan memverifikasi bahwa permintaan layanan memenuhi kriteria permintaan yang ditentukan, mendapatkan persetujuan, jika diminta, dan memenuhi permintaan?'),
(113, 1, 2, 4, 12, 'i113', 'Indikator 113', 'Bagaimana instansi mengidentifikasi dan mencatat gejala kejadian, menentukan kemungkinan penyebabnya, dan mengalokasikan untuk penyelesaiannya?'),
(114, 1, 2, 4, 12, 'i114', 'Indikator 114', 'Bagaimana instansi mendokumentasikan, menerapkan, dan menguji solusi atau alternatif lain. Melakukan tindakan pemulihan untuk memulihkan layanan terkait IT ?'),
(115, 1, 2, 4, 12, 'i115', 'Indikator 115', 'Bagaimana instansi memverifikasi penyelesaian insiden yang terselesaikan dan / atau pemenuhan permintaan, dan menutupnya.?'),
(116, 1, 2, 4, 12, 'i116', 'Indikator 116', 'Secara teratur, bagaimana instansi melacak, menganalisis dan melaporkan insiden serta memenuhi permintaan. Memeriksa tren untuk memberikan informasi untuk peningkatan berkelanjutan ?'),
(117, 1, 2, 4, 12, 'i117', 'Indikator 117', 'Bagaimana instansi menetapkan dan menerapkan kriteria dan prosedur untuk mengidentifikasi dan melaporkan masalah. Menyertakan klasifikasi masalah, mengkategorisasi, dan melakukan penentuan prioritas?'),
(118, 1, 2, 4, 12, 'i118', 'Indikator 118', 'Bagaimana enyelidiki dan mendiagnosis masalah dengan menggunakan pakar yang relevan untuk menilai dan menganalisis akar permasalahan ?'),
(119, 1, 2, 4, 12, 'i119', 'Indikator 119', 'Segera setelah akar penyebab masalah diidentifikasi, bagaimana instansi membuat catatan kesalahan yang diketahui, mendokumentasikan penyelesaian yang sesuai dan mengidentifikasi solusi potensial?'),
(120, 1, 2, 4, 12, 'i120', 'Indikator 120', 'Bagaimana organisasi mengidentifikasi dan menginisiasi solusi berkelanjutan untuk mengatasi akar permasalahan. Mengajukan permintaan perubahan melalui proses manajemen perubahan yang ditetapkan, jika diperlukan, untuk menyelesaikan kesalahan. Memastikan bahwa personel yang terkena dampak mengetahui tindakan yang diambil dan selanjutnya membuat rencana yang dikembangkan untuk mencegah\nterjadinya insiden di masa depan ?'),
(121, 1, 2, 4, 12, 'i121', 'Indikator 121', 'Bagaimana instansi mengumpulkan dan menganalisis data operasional (terutama catatan insiden dan perubahan) untuk mengidentifikasi tren yang muncul yang mungkin mengindikasikan masalah. Merekam catatan permasalahan untuk memungkinkan penilaian ?'),
(122, 1, 2, 5, 13, 'i122', 'Indikator 122', 'Bagaimana instansi secara berkesinambungan memantau, membandingkan, dan meningkatkan lingkungan kendali I&T dan kerangka kerja kendali untuk memenuhi tujuannya?'),
(123, 1, 2, 5, 13, 'i123', 'Indikator 123', 'Bagaimana instansi meninjau operasi kendali, termasuk pemantauan dan uji bukti, untuk memastikan bahwa kendali dalam proses bisnis beroperasi secara efektif?'),
(124, 1, 2, 5, 13, 'i124', 'Indikator 124', 'Bagaimana instansi mendorong manajemen dan pemilik proses untuk meningkatkan kendali secara proaktif melalui program penilaian mandiri yang berkelanjutan yang mengevaluasi kelengkapan dan efektivitas kendali manajemen atas proses, kebijakan, dan kontrak?'),
(125, 1, 2, 5, 13, 'i125', 'Indikator 125', 'Bagaimana instansi mengidentifikasi kekurangan kendali dan analisis dan identifikasi akar penyebabnya? Selain itu juga cara bagaimana meningkatkan kekurangan kendali dan melaporkan kepada para stakeholder?'),
(126, 1, 3, 6, 14, 'i126', 'Indikator 126', 'Bagaimana jaringan dapat menyampaikan solusi yang diperlukan untuk kebutuhan layanan SPBE?'),
(127, 1, 3, 6, 14, 'i127', 'Indikator 127', 'Apakah sudah dijelaskan secara rinci apa yang dibutuhkan pengguna dan perannya dalam proses perencanaan jaringan?'),
(128, 1, 3, 6, 14, 'i128', 'Indikator 128', 'Bagaimana proses bisnis jaringan saat ini?'),
(129, 1, 3, 6, 14, 'i129', 'Indikator 129', 'Bagaimana proses bisnis jaringan yang diusulkan?'),
(130, 1, 3, 6, 14, 'i130', 'Indikator 130', 'Apakah sudah dijelaskan ruang lingkup jaringan yang direncanakan yang mencakup kebutuhan fungsional dan non-fungsional?'),
(131, 1, 3, 6, 15, 'i131', 'Indikator 131', 'Apa saja proses-proses / fungsi / layanan yang dapat dilakukan oleh jaringan?'),
(132, 1, 3, 6, 15, 'i132', 'Indikator 132', 'Apa sajakah kemampuan kerja yang dapat dicapai dan dilakukan oleh jaringan?'),
(133, 1, 3, 6, 15, 'i133', 'Indikator 133', 'Apakah sudah dijelaskan mengenai atribut yang terkait dengan jaringan?'),
(134, 1, 3, 6, 15, 'i134', 'Indikator 134', 'Apakah terdapat batasan khusus yang harus ada dalam rancangan jaringan?'),
(135, 1, 3, 6, 16, 'i135', 'Indikator 135', 'Apa saja persiapan yang dilakukan dalam melakukan perancangan jaringan?'),
(136, 1, 3, 6, 16, 'i136', 'Indikator 136', 'Apakah sudah dilakukan analisis lingkungan dalam melakukan perancangan jaringan?'),
(137, 1, 3, 6, 16, 'i137', 'Indikator 137', 'Bagaimana dan seberapa besar cakupan dari jaringan yang akan dirancang?'),
(138, 1, 3, 6, 16, 'i138', 'Indikator 138', 'Apakah sudah menyusun parameter rancangan jaringan?'),
(139, 1, 3, 6, 16, 'i139', 'Indikator 139', 'Apakah sudah menyusun laporan rancangan jaringan?'),
(140, 1, 3, 7, 17, 'i140', 'Indikator 140', 'Apa sajakah metode-metode pengembangan yang digunakan dalam pengembangan jaringan?'),
(141, 1, 3, 7, 17, 'i141', 'Indikator 141', 'Apakah sudah menyusun konfigurasi jaringan?'),
(142, 1, 3, 7, 17, 'i142', 'Indikator 142', 'Apakah sudah menyusun Diagram LAN/ Pengkabelan terkait pengembangan jaringan?'),
(143, 1, 3, 7, 17, 'i143', 'Indikator 143', 'Apakah telah menyusun Manual dan Dokumentasi terkait pengembangan jaringan?'),
(144, 1, 3, 7, 18, 'i144', 'Indikator 144', 'Apakah telah menyusun prosedur untuk instalasi jaringan?'),
(145, 1, 3, 7, 18, 'i145', 'Indikator 145', 'Apakah telah menyusun dan menetapkan personel untuk instalasi jaringan?'),
(146, 1, 3, 7, 18, 'i146', 'Indikator 146', 'Apakah telah menyusun rencana pelatihan personil yang akan menginstalasi jaringan?'),
(147, 1, 3, 7, 18, 'i147', 'Indikator 147', 'Apakah telah menyusun jadwal untuk instalasi jaringan?'),
(148, 1, 3, 7, 18, 'i148', 'Indikator 148', 'Apakah telah menyiapkan fasilitas yang dibutuhkan untuk instalasi jaringan?'),
(149, 1, 3, 7, 19, 'i149', 'Indikator 149', 'Apakah telah menyusun dokumen Rencana Pengujian dalam rangka pengembangan dan pengujian jaringan?'),
(150, 1, 3, 7, 19, 'i150', 'Indikator 150', 'Apakah telah menyusun dokumen Rancangan Pengujian dalam rangka pengembangan dan pengujian jaringan?'),
(151, 1, 3, 7, 19, 'i151', 'Indikator 151', 'Apakah telah menyusun dokumen Prosedur Pengujian dalam rangka pengembangan dan pengujian jaringan?'),
(152, 1, 3, 7, 19, 'i152', 'Indikator 152', 'Apakah telah menyusun dokumen Laporan Pengujian dalam rangka pengembangan dan pengujian jaringan?'),
(153, 1, 3, 8, 20, 'i153', 'Indikator 153', 'Apakah telah menyusun dan menyediakan pedoman penggunaan Jaringan dan Perangkat Keras (instalasi, akses, navigasi, utilisasi dan report) dalam rangka pengoperasian jaringan?'),
(154, 1, 3, 8, 20, 'i154', 'Indikator 154', 'Apakah telah menyusun prosedur (SOP) dan tutorial terkait pengoperasian jaringan?'),
(155, 1, 3, 8, 20, 'i155', 'Indikator 155', 'Apakah telah menyusun prosedur (SOP) jika terjadi gangguan dan prosedur penanganannya dalam rangka pengoperasian jaringan?'),
(156, 1, 3, 8, 20, 'i156', 'Indikator 156', 'Apakah telah menyusun dan menyediakan Fasilitas Bantuan yang membantu petugas dalam mengoperasikan jaringan?'),
(157, 1, 3, 9, 21, 'i157', 'Indikator 157', 'Apakah telah menentukan ruang lingkup tanggung jawab pemeliharaan jaringan?'),
(158, 1, 3, 9, 21, 'i158', 'Indikator 158', 'Apakah telah menentukan urutan proses pemeliharaan jaringan?'),
(159, 1, 3, 9, 21, 'i159', 'Indikator 159', 'Apakah telah membentuk tim dan personil yang akan melakukan pemeliharaan jaringan?'),
(160, 1, 3, 9, 21, 'i160', 'Indikator 160', 'Apakah telah mengalokasikan sumber daya terkait dalam rangka mendukung proses pemeliharaan jaringan?'),
(161, 1, 3, 9, 21, 'i161', 'Indikator 161', 'Apakah telah melakukan Pelacakan Kinerja pada jaringan sebagai bagian dari proses pemeliharaan?'),
(162, 1, 3, 9, 22, 'i162', 'Indikator 162', 'Apakah sudah ditentukan apa saja yang menjadi lingkup manajemen konfigurasi jaringan?'),
(163, 1, 3, 9, 22, 'i163', 'Indikator 163', 'Bagaimana cara mengelola konfigurasi jaringan?'),
(164, 1, 3, 9, 22, 'i164', 'Indikator 164', 'Apa saja aktivitas yang dilakukan pada proses manajemen konfigurasi jaringan?'),
(165, 1, 3, 9, 22, 'i165', 'Indikator 165', 'Apakah sudah memiliki jadwal untuk melakukan proses manajemen konfigurasi jaringan?'),
(166, 1, 3, 9, 22, 'i166', 'Indikator 166', 'Apakah sudah memiliki sumberdaya untuk melakukan proses manajemen konfigurasi jaringan?'),
(167, 1, 4, 10, 23, 'i167', 'Indikator 167', 'Apakah jaringan yang dikembangkan sudah dimanfaatkan oleh aplikasi umum?'),
(168, 1, 4, 10, 23, 'i168', 'Indikator 168', 'Apakah jaringan yang dipakai oleh aplikasi umum sudah memiliki jalur cadangan pada saat terjadi gangguan sehingga kebutuhan minimum dapat terpenuhi sesuai dengan rencana keberlangsungan kegiatan (Business Continuity Plan)?'),
(169, 1, 4, 10, 23, 'i169', 'Indikator 169', 'Apakah arsip rekam jejak (log file) pemanfaatan jaringan sudah terjaga keterkinian dan keterlacakannya yang tersimpan pada Pusat Data?'),
(170, 1, 4, 11, 24, 'i170', 'Indikator 170', 'Apakah jaringan sudah mendapatkan pertimbangan kelaikan operasi dari menteri yang menyelenggarakan urusan pemerintahan di bidang komunikasi dan informatika?'),
(171, 1, 5, 12, 25, 'i171', 'Indikator 171', 'Dapat digunakan kembali (reusable) agar dapat dimanfaatkan secara berulang tanpa perlu dikembangkan lagi oleh pihak yang membutuhkan?'),
(172, 1, 5, 12, 25, 'i172', 'Indikator 172', 'Dapat dibaca (readable) dan memiliki kemampuan untuk mengakses dan memahami komponen Sistem Penghubung?'),
(173, 1, 5, 12, 25, 'i173', 'Indikator 173', 'Dapat dikembangkan lebih lanjut secara mandiri dan memberi kemudahan bagi pengembangan lebih lanjut tanpa perlu melibatkan pengembang awal?'),
(174, 1, 5, 12, 25, 'i174', 'Indikator 174', 'Dapat diperiksa (auditable) dan memiliki kemudahan bagi yang memiliki kewenangan untuk melakukan pengamatan, verifikasi, pengujian, dan pemeriksaan terhadapnya?'),
(175, 1, 5, 12, 25, 'i175', 'Indikator 175', 'Memiliki kemudahan bagi yang memiliki kewenangan untuk melakukan pengukuran keandalan, kinerja, kualitas, kesesuaian dengan peruntukan dan sasaran?'),
(176, 1, 5, 12, 25, 'i176', 'Indikator 176', 'Dapat diawasi dan dinilai tingkat pemanfaatannya?'),
(177, 1, 5, 12, 25, 'i177', 'Indikator 177', 'Dapat dibagipakaikan antar Sistem Elektronik yang berbeda karakteristik?'),
(178, 1, 5, 12, 26, 'i178', 'Indikator 178', 'Memiliki kajian kebutuhan penerapan Sistem Penghubung sekurang-kurangnya meliputi: Dasar hukum, Pertimbangan, Pihak yang terkait, Manfaat dan Ruang lingkup?'),
(179, 1, 5, 12, 26, 'i179', 'Indikator 179', 'Memiliki mekanisme kerja yang diterapkan secara konsisten dalam melakukan pemantauan dan evaluasi setiap saat?'),
(180, 1, 5, 12, 27, 'i180', 'Indikator 180', 'Memiliki satuan kerja yang bertugas untuk memastikan penerapan Sistem Penghubung?'),
(181, 1, 5, 12, 27, 'i181', 'Indikator 181', 'Memiliki sumber daya manusia yang kompeten di bidang Sistem Penghubung?'),
(182, 1, 5, 12, 28, 'i182', 'Indikator 182', 'Menggunakan komponen berbasis teknologi terbuka?'),
(183, 1, 5, 12, 28, 'i183', 'Indikator 183', 'Dikembangkan dalam bentuk antarmuka pemrograman aplikasi?'),
(184, 1, 5, 12, 28, 'i184', 'Indikator 184', 'Memiliki kemampuan untuk menghubungkan dan mengintegrasikan data, sistem aplikasi, layanan, dan kanal-kanal perangkat IoT SPBE?'),
(185, 1, 5, 12, 28, 'i185', 'Indikator 185', 'Memiliki kemampuan untuk menjaga keberlangsungan dan ketersediaan Interoperabilitas Data?'),
(186, 1, 5, 12, 28, 'i186', 'Indikator 186', 'Memiliki infrastruktur yang sesuai dengan kebutuhan kapasitas dan tingkat layanan?'),
(187, 1, 5, 12, 28, 'i187', 'Indikator 187', 'Memiliki dokumentasi dan arsitektur Sistem Penghubung?'),
(188, 1, 5, 12, 28, 'i188', 'Indikator 188', 'Memiliki dokumen elektronik yang berisi rekam jejak (log file) dari proses Sistem Penghubung?'),
(189, 1, 5, 12, 28, 'i189', 'Indikator 189', 'Memiliki panduan teknis dan panduan penggunaan Sistem Penghubung yang terpelihara dan terjaga keterkiniannya?'),
(190, 1, 5, 12, 28, 'i190', 'Indikator 190', 'Konsistensi dalam bentuk/sintaks, struktur/skema/komposisi penyajian dan artikulasi keterbacaan/semantik?'),
(191, 1, 5, 13, 29, 'i191', 'Indikator 191', 'Apakah dalam mengembangkan Sistem Penghubung sudah memiliki metode/standard tertentu sebagai acuan?'),
(192, 1, 5, 13, 29, 'i192', 'Indikator 192', 'Apakah sudah ada dokumentasi rancangan pengembangan  Sistem Penghubung (Development Design)?'),
(193, 1, 5, 13, 29, 'i193', 'Indikator 193', 'Apakah terdapat perubahan realisasi pengembangan Sistem Penghubung dan sudah didokumentasikan?'),
(194, 1, 5, 13, 29, 'i194', 'Indikator 194', 'Apakah pengembangan Sistem Penghubung sudah memiliki rencana penerapan?'),
(195, 1, 5, 13, 30, 'i195', 'Indikator 195', 'Apakah sudah memiliki prosedur instalasi Sistem Penghubung?'),
(196, 1, 5, 13, 30, 'i196', 'Indikator 196', 'Apakah sudah memiliki daftar personil yang bertugas melakukan instalasi Sistem Penghubung?'),
(197, 1, 5, 13, 30, 'i197', 'Indikator 197', 'Apakah sudah memiliki rencana pelatihan terhadap personil yang melakukan instalasi Sistem Penghubung?'),
(198, 1, 5, 13, 30, 'i198', 'Indikator 198', 'Apakah sudah memiliki jadwal instalasi Sistem Penghubung?'),
(199, 1, 5, 13, 30, 'i199', 'Indikator 199', 'Apakah sudah memiliki daftar fasilitas yang dibutuhkan selama instalasi Sistem Penghubung?'),
(200, 1, 5, 13, 31, 'i200', 'Indikator 200', 'Apakah sudah memiliki rencana pengujian (Test Plan) terhadap Sistem Penghubung?'),
(201, 1, 5, 13, 31, 'i201', 'Indikator 201', 'Apakah sudah memiliki rancangan pengujian (Test Design) terhadap Sistem Penghubung?'),
(202, 1, 5, 13, 31, 'i202', 'Indikator 202', 'Apakah sudah memiliki prosedur pengujian (Test Procedures) terhadap Sistem\nPenghubung?'),
(203, 1, 5, 13, 31, 'i203', 'Indikator 203', 'Apakah sudah memiliki laporan pengujian (Test Report) terhadap Sistem Penghubung?'),
(204, 1, 5, 14, 32, 'i204', 'Indikator 204', 'Sistem Penghubung dibangun dan dioperasikan oleh Penyelenggara Sistem Penghubung?'),
(205, 1, 5, 14, 32, 'i205', 'Indikator 205', 'Sistem Penghubung dapat digunakan oleh Infrastruktur Nasional, Instansi Pusat atau Instansi Daerah?'),
(206, 1, 5, 14, 32, 'i206', 'Indikator 206', 'Sistem Penghubung yang digunakan oleh Infrastruktur Nasional, Instansi Pusat atau Pemerintah Daerah sudah terhubung kedalam Jaringan Intra Pemerintah?'),
(207, 1, 5, 14, 32, 'i207', 'Indikator 207', 'Penyelenggaraan Sistem Penghubung oleh Infrastruktur Nasional, Instansi Pusat atau Pemerintah Daerah dilaksanakan organisasi yang membidangi urusan Komunikasi dan\nInformatika?'),
(208, 1, 5, 14, 33, 'i208', 'Indikator 208', 'Memiliki Panduan Teknis (Technical Guide) yang berisi prosedur kerja?'),
(209, 1, 5, 14, 33, 'i209', 'Indikator 209', 'Memiliki Panduan Pengguna (User Guide) yang berisi panduan penggunaan?'),
(210, 1, 5, 15, 34, 'i210', 'Indikator 210', 'Telah menentukan ruang lingkup tanggung jawab pemeliharaan Sistem Penghubung?'),
(211, 1, 5, 15, 34, 'i211', 'Indikator 211', 'Telah menentukan urutan proses pemeliharaan Sistem Penghubung?'),
(212, 1, 5, 15, 34, 'i212', 'Indikator 212', 'Telah membentuk tim dan personil yang akan melakukan pemeliharaan Sistem Penghubung?'),
(213, 1, 5, 15, 34, 'i213', 'Indikator 213', 'Telah mengalokasikan sumber daya terkait dalam rangka mendukung proses pemeliharaan Sistem Penghubung?'),
(214, 1, 5, 15, 34, 'i214', 'Indikator 214', 'Telah melakukan Pelacakan Kinerja pada Sistem Penghubung sebagai bagian dari proses pemeliharaan?'),
(215, 1, 6, 16, 35, 'i215', 'Indikator 215', 'Apakah Sistem Penghubung yang tersedia sudah dimanfaatkan untuk aplikasi umum?'),
(216, 1, 6, 16, 35, 'i216', 'Indikator 216', 'Apakah Sistem Penghubung yang digunakan untuk aplikasi umum sudah memanfaatkan Jaringan Intra Pemerintah dan Pusat Data?'),
(217, 1, 6, 16, 35, 'i217', 'Indikator 217', 'Apakah arsip rekam jejak (log file) pemanfaatan Sistem Penghubung sudah terjaga keterkinian dan keterlacakannya dan sudah tersimpan pada Pusat Data?'),
(218, 1, 6, 16, 36, 'i218', 'Indikator 218', 'Apakah Sistem Penghubung sudah memenuhi standar interoperabiltas data yang disyaratkan?'),
(219, 1, 6, 17, 37, 'i219', 'Indikator 219', 'Apakah sudah mendapatkan pertimbangan kelaikan operasi dari menteri yang menyelenggarakan urusan pemerintahan di bidang komunikasi dan informatika?'),
(220, 2, 7, 18, 38, 'i220', 'Indikator 220', 'Apakah sudah mempunyai dan menjalankan standar operasional prosedur untuk operasi\ndan perawatan?'),
(221, 2, 7, 18, 38, 'i221', 'Indikator 221', 'Apakah sudah menyusun dokumen rencana kebutuhan kapasitas Pusat Data seperti kapasitas listrik, ruangan, pendingin, server dan pengkabelan?'),
(222, 2, 7, 18, 38, 'i222', 'Indikator 222', 'Apakah sudah menyusun dokumen rencana pertumbuhan (growth plan) Pusat Data seperti beban daya, pendingin, ruangan dan lain-lain?'),
(223, 2, 7, 18, 38, 'i223', 'Indikator 223', 'Apakah sudah ada kebijakan untuk melakukan analisis kebutuhan layanan Pusat Data?'),
(224, 2, 7, 18, 38, 'i224', 'Indikator 224', 'Apakah sudah ada sistem dan prosedur untuk melakukan analisis kebutuhan layanan\nPusat Data?'),
(225, 2, 7, 18, 38, 'i225', 'Indikator 225', 'Apakah sudah memiliki ruang lingkup layanan Pusat Data dari sisi cakupan geografis jenis industri yang dilayani?'),
(226, 2, 7, 18, 38, 'i226', 'Indikator 226', 'Apakah sudah memiliki dokumen kategori layanan Pusat Data dan hal lain?'),
(227, 2, 7, 18, 38, 'i227', 'Indikator 227', 'Apakah sudah memiliki dokumen tentang jenis layanan yang dibutuhkan di Pusat Data?'),
(228, 2, 7, 18, 38, 'i228', 'Indikator 228', 'Apakah sudah memiliki dokumen Perjanjian Tingkat Layanan bagi pengguna layanan\nPusat Data?'),
(229, 2, 7, 18, 38, 'i229', 'Indikator 229', 'Apakah sudah memiliki dokumen ukuran kinerja layanan yang diacu?'),
(230, 2, 7, 18, 38, 'i230', 'Indikator 230', 'Apakah memiliki prosedur pelaporan masalah yang terjadi di Pusat Data?'),
(231, 2, 7, 18, 38, 'i231', 'Indikator 231', 'Apakah sudah memiliki kepatuhan terhadap regulasi dan hukum yang terkait dengan layanan pusat data?'),
(232, 2, 7, 18, 39, 'i232', 'Indikator 232', 'Apakah bangunan Pusat Data berada pada lokasi yang aman dari bahaya seperti bencana alam, polusi, interferensi elektromagnetik, getaran dll?'),
(233, 2, 7, 18, 39, 'i233', 'Indikator 233', 'Apakah bangunan Pusat Data mempunyai akses jalan yang cukup dan fasilitas parkir?'),
(234, 2, 7, 18, 39, 'i234', 'Indikator 234', 'Apakah lokasi Pusat Data memiliki temperatur sekitar yang rendah dan tidak berada di kawasan yang memiliki kelembapan yang tinggi?'),
(235, 2, 7, 18, 39, 'i235', 'Indikator 235', 'Apakah Pusat Data memiliki hunian multi-tenant di dalam gedung dimana terdapat entitas yang berbeda-beda yang dilayani dalam satu gedung pusat data?'),
(236, 2, 7, 18, 39, 'i236', 'Indikator 236', 'Apakah sudah memiliki dokumen cetak biru gedung Pusat Data?'),
(237, 2, 7, 18, 39, 'i237', 'Indikator 237', 'Apakah Penyelenggara Pusat Data sudah memilih lokasi Pusat Data yang aman dari\nbencana, mudah diakses dan mudah melakukan pengembangan /pembangunan Pusat Data?'),
(238, 2, 7, 18, 40, 'i238', 'Indikator 238', 'Apakah ruang komputer tidak berada di bawah area perpipaan (plumbing) yang\nberbahaya?'),
(239, 2, 7, 18, 40, 'i239', 'Indikator 239', 'Apakah jendela ruang komputer yang menghadap ke sinar matahari sudah ditutup untuk mencegah panas?'),
(240, 2, 7, 18, 40, 'i240', 'Indikator 240', 'Apakah Pusat Data memiliki area bongkar muat yang memadai untuk menangani penghantaran barang/ peralatan?'),
(241, 2, 7, 18, 40, 'i241', 'Indikator 241', 'Apakah Pusat Data memiliki akses/ jalur penyelamatan jika terjadi bahaya/ ancaman?'),
(242, 2, 7, 18, 40, 'i242', 'Indikator 242', 'Apakah bangunan Pusat Data memiliki ketahanan terhadap gempa sesuai dengan SNI 1726:2012 sekurang-kurangnya kategori resiko II?'),
(243, 2, 7, 18, 40, 'i243', 'Indikator 243', 'Apakah bangunan pusat data dapat menahan beban terpusat sekurang-kurangnya hingga 1.000 kg per meter persegi (Beban dimaksud adalah beban merata bukan hanya\npada tulang lantai)?'),
(244, 2, 7, 18, 40, 'i244', 'Indikator 244', 'Apakah bangunan Pusat Data memiliki persyaratan uji ketahanan api terhadap komponen struktur bangunan untuk pencegahan bahaya kebakaran pada bangunan\nrumah dan gedung sesuai SNI 1741:2008?'),
(245, 2, 7, 18, 40, 'i245', 'Indikator 245', 'Apakah bangunan Pusat Data memiliki persyaratan ketahanan pengembunan berupa penghalang uap untuk dinding dan langit-langit area server sesuai SNI1741:2008?'),
(246, 2, 7, 18, 41, 'i246', 'Indikator 246', 'Apakah jumlah dan lokasi pintu darurat kebakaran sudah sesuai dengan ketentuan perundang-undangan?'),
(247, 2, 7, 18, 41, 'i247', 'Indikator 247', 'Apakah pintu darurat kebakaran dapat dibuka ke arah luar?'),
(248, 2, 7, 18, 41, 'i248', 'Indikator 248', 'Apakah lokasi peletakan lampu darurat dan tanda keluar sudah sesuai ketentuan peraturan perundang-undangan?'),
(249, 2, 7, 18, 41, 'i249', 'Indikator 249', 'Apakah lokasi titik kumpul darurat sudah sesuai ketentuan peraturan perundang-\nundangan?'),
(250, 2, 7, 18, 41, 'i250', 'Indikator 250', 'Apakah dinding dan pintu ke ruang komputer, ruang mekanikal dan kelistrikan, ruang telekomunikasi dan kawasan kritikal lainnya memiliki tingkat terbakar (fire-rating) sesuai\ndengan peraturan perundangan?'),
(251, 2, 7, 18, 41, 'i251', 'Indikator 251', 'Apakah ruang komputer sudah diproteksi dengan sistem pemadam kebakaran dan deteksi asap?'),
(252, 2, 7, 18, 41, 'i252', 'Indikator 252', 'Apakah seluruh sistem deteksi asap bangunan sudah diintegrasikan ke satu alarm\nbersama?'),
(253, 2, 7, 18, 41, 'i253', 'Indikator 253', 'Apakah sistem pemadam kebakaran otomatis dapat diaktifkan secara manual?'),
(254, 2, 7, 18, 41, 'i254', 'Indikator 254', 'Apakah catatan pemeliharaan yang mencakup seluruh aspek yang berkaitan dengan deteksi api dan pemadaman sudah tersedia untuk keperluan pemeriksaan?'),
(255, 2, 7, 18, 41, 'i255', 'Indikator 255', 'Apakah bukti pelatihan staf pada simulasi pengendalian kebakaran sudah tersedia?'),
(256, 2, 7, 18, 41, 'i256', 'Indikator 256', 'Apakah pemadam kebakaran sudah ditempatkan sesuai ketentuan peraturan\nperundang-undangan?'),
(257, 2, 7, 18, 41, 'i257', 'Indikator 257', 'Apakah semua tanda peringatan kebakaran sudah ditempatkan pada posisinya sesuai ketentuan peraturan perundang-undangan?'),
(258, 2, 7, 18, 41, 'i258', 'Indikator 258', 'Apakah seluruh sistem pendeteksi dan pemadam kebakaran sudah didesain dan dipasang oleh petugas yang memiliki kualifikasi dan didesain sesuai standar internasional/nasional atau regulasi nasional?'),
(259, 2, 7, 18, 41, 'i259', 'Indikator 259', 'Apabila ruang komputer, ruang telekomunikasi, dan ruang mekanikal dan kelistrikan memiliki sistem sprinkler, Apakah sistem tersebut sudah tipe pre-action?'),
(260, 2, 7, 18, 41, 'i260', 'Indikator 260', 'Apabila ruang atau bangunan yang berdekatan dengan lokasi Pusat Data tidak memiliki sistem sprinkler, Apakah risiko kebakaran sudah dikaji?'),
(261, 2, 7, 18, 41, 'i261', 'Indikator 261', 'Apakah bangunan sudah dilengkapi dengan sistem proteksi petir?'),
(262, 2, 7, 18, 41, 'i262', 'Indikator 262', 'Apabila ruang komputer menggunakan sistem ventilasi, Apakah detektor asap sudah terpasang pada saluran udara masuk dan sudah dapat menghentikan udara masuk jika\nasap terdeteksi?'),
(263, 2, 7, 18, 42, 'i263', 'Indikator 263', 'Apakah Pusat Data menyediakan ruang panel kelistrikan?'),
(264, 2, 7, 18, 42, 'i264', 'Indikator 264', 'Apakah kabel daya masuk ke dalam bangunan sudah diterminasi di ruang penyambungan listrik yang andal yang berisikan seluruh penyambungan dan pengukuran yang penting?'),
(265, 2, 7, 18, 42, 'i265', 'Indikator 265', 'Apakah daya yang tersedia dari penyedia listrik utama sudah paling sedikit 20% lebih besar dari proyeksi beban puncak dimana Pusat Data berada?'),
(266, 2, 7, 18, 42, 'i266', 'Indikator 266', 'Apakah sudah tersedia catu daya listrik alternatif (seperti generator) dengan kapasitas yang memadai untuk operasional Pusat Data paling sedikit 6 (enam) jam selama\nkejadian gangguan listrik utama?'),
(267, 2, 7, 18, 42, 'i267', 'Indikator 267', 'Apakah perangkat Pusat Data sudah diproteksi dengan UPS atau catu daya cadangan\nlainnya?'),
(268, 2, 7, 18, 42, 'i268', 'Indikator 268', 'Apakah kapasitas penyimpanan energi UPS atau catu daya cadangan lainnya sudah memadai untuk memasok beban Pusat Data sehingga cukup waktu bagi catu daya alternatif mencapai keadaan tunak (steady state) untuk memikul beban Pusat Data?'),
(269, 2, 7, 18, 42, 'i269', 'Indikator 269', 'Apakah kapasitas UPS sudah lebih besar dari proyeksi beban puncak perangkat Pusat Data (kapasitas beban rata-rata tidak lebih besar dari 80% kapasitas UPS)?'),
(270, 2, 7, 18, 42, 'i270', 'Indikator 270', 'Apakah UPS sudah memiliki sistem pelaporan dan pemantauan kinerja serta sistem\nperingatan?'),
(271, 2, 7, 18, 42, 'i271', 'Indikator 271', 'Apakah ruang Pusat Data sudah memiliki terminal pembumian (grounding) tembaga bagi perangkat teknologi informasi, panel elektrikal, perangkat dari bahan metal dan pembumian penangkal petir sesuai ketentuan SNI 0225:2011   dengan ketahanan\nsekurang-kurangnya 3 (tiga) Ohm?'),
(272, 2, 7, 18, 42, 'i272', 'Indikator 272', 'Apakah Pusat Data memiliki analisis sistem listrik untuk mendapatkan kapasitas ukuran dari pemutus arus sesuai dengan beban yang ada sehingga jika terjadi hubungan singkat pada perangkat teknologi informasi tidak menyebabkan pemutus arus utama terputus?'),
(273, 2, 7, 18, 42, 'i273', 'Indikator 273', 'Apakah Pusat Data sudah memenuhi persyaratan kontruksi panel listrik dalam IEC 61439-1, IEC 61439-2, IEC 61439-3, IEC 61439-4, IEC 61439-5, IEC 61439-6 dan IEC TR\n61641?'),
(274, 2, 7, 18, 42, 'i274', 'Indikator 274', 'Apakah Pusat Data memiliki pemisahan jalur kabel bermuatan listrik untuk menghindari\nradiasi dan interferensi elektromagnetik (setiap kabel memiliki label jalur)?'),
(275, 2, 7, 18, 42, 'i275', 'Indikator 275', 'Apakah Pusat Data memiliki perhitungan efisiensi pemakaian listrik pada pusat data\n(Power Usage Effectiveness) terhadap keseluruhan beban daya maksimum pusat data?'),
(276, 2, 7, 18, 43, 'i276', 'Indikator 276', 'Apakah ruang komputer sudah dijaga dan dikendalikan temperatur dengan suhu antara\n18-24 °C?'),
(277, 2, 7, 18, 43, 'i277', 'Indikator 277', 'Apakah ruang komputer sudah dijaga dan dikendalikan kelembaban ruangnya dengan kelembaban antara 50-55%?'),
(278, 2, 7, 18, 43, 'i278', 'Indikator 278', 'Apakah peralatan pengkondisian udara sudah dihubungkan ke catu daya utama dan didukung oleh catu daya alternatif?'),
(279, 2, 7, 18, 44, 'i279', 'Indikator 279', 'Apakah seluruh pengkabelan interior dengan tipe tidak mudah terbakar (low\nflammability)?');
INSERT INTO `tbl_indikator` (`id_indikator`, `id_audit`, `id_domain`, `id_tahapan`, `id_aktivitas`, `indi`, `indikator`, `nama_indikator`) VALUES
(280, 2, 7, 18, 44, 'i280', 'Indikator 280', 'Apakah setiap rak memiliki akses ke sistem saluran kabel, di atas atau di bawahnya, yang\nmemungkinkan kabel-kabel dapat ditata secara baik antar rak?'),
(281, 2, 7, 18, 44, 'i281', 'Indikator 281', 'Apakah kabel daya satu fase dan kabel data tembaga sudah dipisahkan paling sedikit 20\n(dua puluh) cm?'),
(282, 2, 7, 18, 44, 'i282', 'Indikator 282', 'Apakah kabel daya tiga fase dan kabel data tembaga harus dipisahkan paling sedikit 60\n(enam puluh) cm?'),
(283, 2, 7, 18, 44, 'i283', 'Indikator 283', 'Apakah kabel yang melewati dinding sudah dilindungi terhadap bahaya api sesuai ketentuan peraturan perundang-undangan?'),
(284, 2, 7, 18, 44, 'i284', 'Indikator 284', 'Apakah kabel sudah tidak diletakkan di pintu, lantai, atau digantung antar rak?'),
(285, 2, 7, 18, 44, 'i285', 'Indikator 285', 'Apakah setiap kabel sudah memiliki label identifikasi yang unik pada kedua ujung awal\ndan akhir?'),
(286, 2, 7, 18, 44, 'i286', 'Indikator 286', 'Apakah setiap rak peralatan sudah memiliki label identifikasi?'),
(287, 2, 7, 18, 44, 'i287', 'Indikator 287', 'Apakah kabel input telekomunikasi eksternal dihubungkan di area atau ruang telekomunikasi tersendiri?'),
(288, 2, 7, 18, 44, 'i288', 'Indikator 288', 'Apakah kabel komunikasi tembaga dari luar gedung sudah diproteksi dengan peredam tegangan lebih (surge suppressor) sebelum ke ruang komputer?'),
(289, 2, 7, 18, 45, 'i289', 'Indikator 289', 'Apakah sudah memiliki area perkantoran yang terbagi menjadi 3 yakni Area Publik (Area Pemeriksaan, Resepsionis, Lobi & Lounge, Galeri, Relax & Recreation, Break Area & Area Makan, Ruang Presentasi, Ruang Rapat), Area Pribadi (Ruang Kerja Organik, Ruang Vendor, Ruang Testing, NOC (Network Operations Control)/Command Center, War Room, Ruang Kontrol, serta ruang-ruang fasilitas penunjang Gedung Kantor) dan Ruang Fasilitas Penunjang (Toilet, Mushola & Pantry, Ruang Shaft, Ruang Loading, dan Vertical'),
(290, 2, 7, 18, 45, 'i290', 'Indikator 290', 'Apakah sudah memiliki area telekomunikasi yang merupakan ruang titik temu perangkat penyedia jasa telekomunikasi (koneksi dan interkoneksi) yang digunakan oleh penyedia jasa pusat data, dan/atau digunakan oleh pengguna layanan pusat data, apapun moda\ntelekomunikasi yang dipergunakan?'),
(291, 2, 7, 18, 45, 'i291', 'Indikator 291', 'Apakah sudah memiliki area server yang merupakan ruang penempatan rak server, server, storage dan berbagai perangkat penunjang keberlangsungan operasi server seperti sistem pendingin, UPS, sistem pemadam api dan sistem catu daya listrik?'),
(292, 2, 7, 18, 46, 'i292', 'Indikator 292', 'Apakah memiliki pengelolaan operasional gedung yang terdiri dari penyelesaian masalah operasional secara daring, daftar pemeliharaan perangkat dan waktu\nkehadiran?'),
(293, 2, 7, 18, 46, 'i293', 'Indikator 293', 'Apakah memiliki media untuk pelayanan penghuni atau tamu yakni media telepon, media IP, media internet, papan pengumuman elektronik?'),
(294, 2, 7, 18, 46, 'i294', 'Indikator 294', 'Apakah sudah memiliki pengelolaan energi dalam bentuk manajemen pencahayaan?'),
(295, 2, 7, 18, 46, 'i295', 'Indikator 295', 'Apakah Pusat Data memiliki sistem monitoring stabilitas tegangan arus listrik dan penggunaan daya listrik yang dapat memberikan peringatan sebelum terjadi kelebihan\nbeban?'),
(296, 2, 7, 18, 46, 'i296', 'Indikator 296', 'Apakah Pusat Data memiliki sistem monitoring suhu perangkat serta kelembaban relatif ruangan didalam area server dan area telekomunikasi?'),
(297, 2, 7, 18, 46, 'i297', 'Indikator 297', 'Apakah Pusat Data memiliki sistem pemipaan dengan fitur monitoring kebocoran pipa air atau genangan dibawah raised floor?'),
(298, 2, 7, 18, 46, 'i298', 'Indikator 298', 'Apakah Pusat Data memiliki sistem monitoring baterai dalam hal tahanan dan tegangan?'),
(299, 2, 7, 18, 46, 'i299', 'Indikator 299', 'Apakah Pusat Data memiliki titik pantau untuk Utilitas, trafo utama, UPS, genset, sirkuit pemutus arus, panel distribusi, ATS, proteksi tegangan surja, sirkuit pencabangan beban\nkritis?'),
(300, 2, 7, 18, 46, 'i300', 'Indikator 300', 'Apakah Pusat Data memiliki metoda pemberitahuan berupa konsol ruang kontrol, email, dan/atau pesan teks ke beberapa personel fasilitas?'),
(301, 2, 7, 18, 46, 'i301', 'Indikator 301', 'Apakah Pusat Data memiliki sistem pendeteksi kebocoran air?'),
(302, 2, 7, 18, 46, 'i302', 'Indikator 302', 'Apakah Pusat Data sudah memiliki otomatisasi kontrol dalam sistem monitoringnya?'),
(303, 2, 7, 18, 47, 'i303', 'Indikator 303', 'Apakah Pusat Data memiliki tempat penyimpanan bahan bakar penyuplai genset dengan jumlah dan kapasitas minimum tertentu untuk melayani operasi pusat data sesuai\ndengan kategori strata pusat data?'),
(304, 2, 7, 18, 47, 'i304', 'Indikator 304', 'Apakah Pusat Data memiliki pompa tangki penyimpanan dan pemipaan bahan bakar\nsesuai dengan kategori strata pusat data?'),
(305, 2, 7, 18, 47, 'i305', 'Indikator 305', 'Apakah Pusat Data memiliki kapasitas bahan bakar yang tersedia di lokasi sesuai dengan kategori strata pusat data?'),
(306, 2, 7, 18, 48, 'i306', 'Indikator 306', 'Apakah Pusat Data memiliki dokumen spesifikasi teknis sistem pendingin, skema diagram sistem pendinginan, jaminan layanan purna jual, nomor kontak layanan, dan\nkontrak perawatan?'),
(307, 2, 7, 18, 48, 'i307', 'Indikator 307', 'Apakah skema diagram sistem pendinginan Pusat Data tersedia untuk menjaga kontinuitas pendinginan jika terjadi interupsi sistem kelistrikan utama pada ruang server, ruang jaringan, ruang panel,dan ruang UPS?'),
(308, 2, 7, 18, 48, 'i308', 'Indikator 308', 'Apakah insulasi ruang server Pusat Data sudah sesuai dengan ISO 6944-1? (Insulasi diperlukan untuk mencegah terjadinya pengembunan yang disebabkan oleh perbedaan temperatur antara ruang server dengan ruang sekitarnya)'),
(309, 2, 7, 18, 48, 'i309', 'Indikator 309', 'Apakah Pusat Data memiliki temperatur ruangan : 18oC – 27oC?'),
(310, 2, 7, 18, 48, 'i310', 'Indikator 310', 'Apakah Pusat Data memiliki tingkat perubahan temperatur ruangan per-jam maksimum\n: 5 oC?'),
(311, 2, 7, 18, 48, 'i311', 'Indikator 311', 'Apakah Pusat Data memiliki kelembaban ruangan : RH (Relative Humidity) ? 60%, titik embun : 5.5oC – 15oC?'),
(312, 2, 7, 18, 48, 'i312', 'Indikator 312', 'Apakah Pusat Data memiliki tingkat perubahan kelembaban ruangan maksimum per-jam\n: 5% RH?'),
(313, 2, 7, 18, 49, 'i313', 'Indikator 313', 'Apakah Pusat Data memiliki topologi jaringan data terperinci pada area ruang pusat\ndata dan ruang interkoneksi telekomunikasi dan topologi distribusi jaringan utama dari ruang pusat data kepada pengguna jasa pusat data?'),
(314, 2, 7, 18, 49, 'i314', 'Indikator 314', 'Apakah Pusat Data memiliki sistem monitoring jaringan dengan fitur peringatan dini dan alur alternative sesuai dengan kategori strata pusat data?'),
(315, 2, 7, 18, 49, 'i315', 'Indikator 315', 'Apakah Pusat Data memiliki label kabel yang terdiri dari nomor rak dan nomor baris\npada rak?'),
(316, 2, 7, 18, 49, 'i316', 'Indikator 316', 'Apakah pada Pusat Data tersedia jalur terpisah bagi penyedia layanan data komunikasi?'),
(317, 2, 7, 18, 49, 'i317', 'Indikator 317', 'Apakah Pusat Data memiliki redundan akses untuk area perkantoran?'),
(318, 2, 7, 18, 49, 'i318', 'Indikator 318', 'Apakah Pusat Data memiliki redundan titik masuk jaringan data?'),
(319, 2, 7, 18, 49, 'i319', 'Indikator 319', 'Apakah Pusat Data memiliki redundan distribusi jaringan antara (jika ada)?'),
(320, 2, 7, 18, 49, 'i320', 'Indikator 320', 'Apakah Pusat Data memiliki redundan kabel utama dan jalurnya?'),
(321, 2, 7, 18, 49, 'i321', 'Indikator 321', 'Apakah Pusat Data memiliki redundan kabel horizontal dan jalurnya?'),
(322, 2, 7, 18, 49, 'i322', 'Indikator 322', 'Apakah Pusat Data memiliki redundan sumber listrik untuk router dan switch?'),
(323, 2, 7, 18, 49, 'i323', 'Indikator 323', 'Apakah Pusat Data memiliki redundan sumber listrik untuk router dan switch dengan redundan koneksi internet?'),
(324, 2, 7, 18, 49, 'i324', 'Indikator 324', 'Apakah Pusat Data sudah menyediakan bandwidth untuk keperluan komunikasi yang diperlukan dan memiliki jalur komunikasi data alternatif guna menghindari kepadatan lintas data serta mencegah kegagalan satu jalur (single point of failure)?'),
(325, 2, 7, 18, 49, 'i325', 'Indikator 325', 'Apakah Pusat Data sudah menggunakan teknologi komputasi awan sehingga bagi pakai data, aplikasi, dan infrastruktur dapat dilakukan?'),
(326, 2, 7, 19, 50, 'i326', 'Indikator 326', 'Apakah dalam mengembangkan Pusat Data sudah memiliki metode/standard tertentu\nsebagai acuan?'),
(327, 2, 7, 19, 50, 'i327', 'Indikator 327', 'Apakah sudah ada dokumentasi selama pengembangan Pusat Data?'),
(328, 2, 7, 19, 50, 'i328', 'Indikator 328', 'Apakah terdapat perubahan realisasi pengembangan Pusat Data dan sudah didokumentasikan?'),
(329, 2, 7, 19, 50, 'i329', 'Indikator 329', 'Apakah pengembangan Pusat Data sudah memiliki rencana penerapan?'),
(330, 2, 7, 19, 51, 'i330', 'Indikator 330', 'Apakah sudah memiliki prosedur instalasi Pusat Data?'),
(331, 2, 7, 19, 51, 'i331', 'Indikator 331', 'Apakah sudah memiliki daftar personil yang bertugas melakukan instalasi Pusat Data?'),
(332, 2, 7, 19, 51, 'i332', 'Indikator 332', 'Apakah sudah memiliki rencana pelatihan terhadap personil yang melakukan instalasi\nPusat Data?'),
(333, 2, 7, 19, 51, 'i333', 'Indikator 333', 'Apakah sudah memiliki jadwal instalasi Pusat Data?'),
(334, 2, 7, 19, 51, 'i334', 'Indikator 334', 'Apakah sudah memiliki daftar fasilitas yang dibutuhkan selama instalasi Pusat Data?'),
(335, 2, 7, 19, 52, 'i335', 'Indikator 335', 'Apakah sudah memiliki rencana pengujian (Test Plan) terhadap Pusat Data?'),
(336, 2, 7, 19, 52, 'i336', 'Indikator 336', 'Apakah sudah memiliki rancangan pengujian (Test Design) terhadap Pusat Data?'),
(337, 2, 7, 19, 52, 'i337', 'Indikator 337', 'Apakah sudah memiliki prosedur pengujian (Test Procedures) terhadap Pusat Data?'),
(338, 2, 7, 19, 52, 'i338', 'Indikator 338', 'Apakah sudah memiliki laporan pengujian (Test Report) terhadap Pusat Data?'),
(339, 2, 7, 20, 53, 'i339', 'Indikator 339', 'Apakah sudah memiliki struktur organisasi Pusat Data yang efektif dan efisien dengan klasifikasi tugas, distribusi dan hirarki kewenangan sesuai standard?'),
(340, 2, 7, 20, 53, 'i340', 'Indikator 340', 'Apakah sudah mendefinisikan tugas, tanggung jawab dan ukuran kompetensi SDM Pusat Data?'),
(341, 2, 7, 20, 53, 'i341', 'Indikator 341', 'Apakah sudah melaksanakan pengkajian dan pengembangan SDM secara berkala sesuai kebutuhan?'),
(342, 2, 7, 20, 53, 'i342', 'Indikator 342', 'Apakah sudah dilakukan pengelolaan penjadwalan kerja sesuai kebutuhan dan standard?'),
(343, 2, 7, 20, 54, 'i343', 'Indikator 343', 'Apakah telah menyusun prosedur (SOP) dan tutorial terkait pengoperasian Pusat Data?'),
(344, 2, 7, 20, 54, 'i344', 'Indikator 344', 'Apakah Pusat Data mencatat dan memiliki laporan setiap pesan kesalahan dan penyelesaian permasalahan untuk setiap kerjadian?'),
(345, 2, 7, 20, 54, 'i345', 'Indikator 345', 'Apakah telah menyusun dan menyediakan Fasilitas Bantuan yang membantu petugas dalam mengoperasikan Pusat Data?'),
(346, 2, 7, 20, 54, 'i346', 'Indikator 346', 'Apakah seluruh peralatan dibongkar atau dikemas dan dirakit di area tertentu dan tidak dilakukan di dalam ruang komputer?'),
(347, 2, 7, 20, 54, 'i347', 'Indikator 347', 'Apakah disediakan ruang kendali untuk melakukan fungsi pemantauan dan pengendalian?'),
(348, 2, 7, 20, 55, 'i348', 'Indikator 348', 'Apakah sudah disediakan manual operasi umum yang mencakup seluruh persyaratan operasi Pusat Data?'),
(349, 2, 7, 20, 55, 'i349', 'Indikator 349', 'Apakah seluruh perangkat utama seperti pengkondisi udara, UPS, generator, dan lain sebagainya sudah terdapat dalam pencatatan aset?'),
(350, 2, 7, 20, 55, 'i350', 'Indikator 350', 'Apakah seluruh konfigurasi dan prosedur operasi termasuk di dalamnya: Perubahan konfigurasi dan Set-point default sudah didokumentasikan?'),
(351, 2, 7, 20, 55, 'i351', 'Indikator 351', 'Apakah sudah memiliki informasi dokumentasi lokasi yang meliputi bangunan/lantai,\nlokasi rak, denah rak dan interkonektivitas dan logik dari peralatan?'),
(352, 2, 7, 20, 55, 'i352', 'Indikator 352', 'Apakah sudah tersedia daftar kontak tersedia yang mencatat seluruh staf Pusat Data, fungsi dan kontak rinci, pemasok, perusahaan pemeliharaan dan layanan darurat?'),
(353, 2, 7, 20, 55, 'i353', 'Indikator 353', 'Apakah sudah tersedia perencanaan tertulis yang mudah diakses untuk menjelaskan secara rinci status alarm dan bagaimana gangguan sistem ditangani oleh staf Pusat Data?'),
(354, 2, 7, 20, 56, 'i354', 'Indikator 354', 'Apakah penyelenggara Pusat Data sudah memiliki Pusat Pemulihan Bencana?'),
(355, 2, 7, 20, 56, 'i355', 'Indikator 355', 'Apakah penempatan fasilitas Pusat Pemulihan Bencana sudah mempertimbangkan hal- hal seperti : jarak terhadap lokasi Pusat Data yang meminimalkan risiko, biaya yang\nlayak dan memenuhi Service Level Agreement (SLA) yang disyaratkan?'),
(356, 2, 7, 20, 56, 'i356', 'Indikator 356', 'Apakah Penyelenggara Pusat Data sudah memiliki Rencana Kelangsungan Bisnis (Business Continuity Plan/ BCP) untuk mempertahankan kelangsungan fungsi bisnis saat\ngangguan terjadi dan sesudahnya?'),
(357, 2, 7, 20, 56, 'i357', 'Indikator 357', 'Apakah Penyelenggara Pusat Data sudah memiliki Rencana Pemulihan Bencana (Disaster Recovery Planning/ DRP) untuk memperbaiki operabilitas sistem target, aplikasi, dan fasilitas computer di lokasi alternatif dalam kondisi darurat?'),
(358, 2, 7, 20, 57, 'i358', 'Indikator 358', 'Apakah Penyelenggara Pusat Data sudah menerapkan manajemen fasilitas pusat data seperti menyusun daftar perangkat/fasilitas, manajemen perawatan fasilitas, menyusun kontrak perawatan, memastikan ketersedian dokumen manajemen dan pelaporan\nperawatan?'),
(359, 2, 7, 20, 57, 'i359', 'Indikator 359', 'Apakah Penyelenggara Pusat Data sudah menerapkan manajemen konfigurasi pusat\ndata?'),
(360, 2, 7, 20, 58, 'i360', 'Indikator 360', 'Apakah Penyelenggara Pusat Data sudah memiliki sistem manajemen untuk mengelola\nkompetensi sumberdaya manusia dan tenaga ahli rangka memastikan tersedianya layanan pusat data yang berkualitas?'),
(361, 2, 7, 20, 58, 'i361', 'Indikator 361', 'Apakah Penyelenggara Pusat Data sudah memiliki program pelatihan karyawan sesuai dengan rencana peningkatan karir dan kompetensinya meliputi peraturan dan regulasi, keselamatan kerja, pengetahuan dan keterampilan dalam bidang tertentu, etika kerja,\npenanggulangan kondisi darurat dan prosedur standar operasi?'),
(362, 2, 7, 20, 58, 'i362', 'Indikator 362', 'Apakah Penyelenggara Pusat Data sudah menetapkan kebijakan dan mekanisme kerja untuk mengukur kinerja sumber daya manusia yang meliputi kompetensi yang diperlukan, rencana peningkatan, dan sasaran yang terukur?'),
(363, 2, 7, 20, 59, 'i363', 'Indikator 363', 'Apakah Penyelenggara Pusat Data sudah menerapkan monitoring, pelaporan dan pengendalian?'),
(364, 2, 7, 20, 60, 'i364', 'Indikator 364', 'Apakah Penyelenggara Pusat Data sudah menerapkan manajemen keberlangsungan kegiatan?'),
(365, 2, 7, 20, 60, 'i365', 'Indikator 365', 'Apakah Penyelenggara Pusat Data sudah memperhatikan keberlangsungan lingkungan pada saat melakukan perencanaan dan pengoperasian layanan pusat data?'),
(366, 2, 7, 20, 61, 'i366', 'Indikator 366', 'Apakah Penyelenggara Pusat Data sudah menerapkan manajemen dokumen kelayakan?'),
(367, 2, 7, 20, 61, 'i367', 'Indikator 367', 'Apakah Penyelenggara Pusat Data sudah menerapkan manajemen keselamatan kerja untuk karyawan, tamu pengguna layanan pusat data dan pengguna layanan pusat data yang menetap dan berada di lingkungan gedung pusat data pada saat kejadian insiden?'),
(368, 2, 7, 20, 61, 'i368', 'Indikator 368', 'Apakah Penyelenggara Pusat Data sudah menerapkan manajemen proyek?'),
(369, 2, 7, 21, 62, 'i369', 'Indikator 369', 'Apakah setiap staf Pusat Data dan/atau kontraktor yang bertugas dalam pemeliharaan memiliki kompetensi yang sesuai?'),
(370, 2, 7, 21, 62, 'i370', 'Indikator 370', 'Apakah setiap peralatan yang membutuhkan pemeliharaan sudah memiliki daftar dan catatan pemeliharaan yang merinci peralatan, tanggal pemeliharaan, hasil dan kontak\nrinci?'),
(371, 2, 7, 21, 62, 'i371', 'Indikator 371', 'Apakah sudah mendeskripsikan siklus hidup peralatan dan perangkat (identifikasi garansi/lifetime, perjanjian pemeliharaan dan laporan kinerja peralatan)?'),
(372, 2, 7, 21, 62, 'i372', 'Indikator 372', 'Apakah sudah memiliki SOP pemeliharaan komponen dan penggantian suku cadang sesuai standard?'),
(373, 2, 7, 21, 62, 'i373', 'Indikator 373', 'Apakah sudah menyusun laporan perencanaan dan penjadwalan pemeliharaaan komponen Pusat Data?'),
(374, 2, 7, 21, 63, 'i374', 'Indikator 374', 'Apakah sudah ditentukan apa saja yang menjadi lingkup manajemen konfigurasi perangkat keras?'),
(375, 2, 7, 21, 63, 'i375', 'Indikator 375', 'Bagaimana cara mengelola konfigurasi perangkat keras?'),
(376, 2, 7, 21, 63, 'i376', 'Indikator 376', 'Apa saja aktivitas yang dilakukan pada proses manajemen konfigurasi perangkat keras?'),
(377, 2, 7, 21, 63, 'i377', 'Indikator 377', 'Apakah sudah memiliki jadwal untuk melakukan proses manajemen konfigurasi perangkat keras?'),
(378, 2, 7, 21, 63, 'i378', 'Indikator 378', 'Apakah sudah memiliki sumberdaya untuk melakukan proses manajemen konfigurasi perangkat keras?'),
(379, 2, 7, 21, 64, 'i379', 'Indikator 379', 'Apakah Pusat Data sudah memiliki kajian analisa risiko yang meliputi risiko yang\nmungkin terjadi, dampak, dan strategi mengurangi risiko yang dipantau terus menerus?'),
(380, 2, 7, 21, 64, 'i380', 'Indikator 380', 'Apakah seluruh perangkat kritis seperti status UPS, kondisi gangguan, dan lain-lain sudah dipantau secara kontinyu?'),
(381, 2, 7, 21, 64, 'i381', 'Indikator 381', 'Apakah Pusat Data memiliki sistem monitoring lingkungan Pusat Data (environtment monitoring system) yang meliputi antara lain monitoring temperatur, kelembapan, asap, kebakaran, kebocoran air, dan tegangan listrik?'),
(382, 2, 7, 21, 64, 'i382', 'Indikator 382', 'Apakah Penyelenggara Pusat Data sudah membuat laporan pemantauan yang meliputi tren laju pemanfaatan sumber daya listrik, pendingin, rak server, rekaman alarm dan kejadian per periode?'),
(383, 2, 7, 21, 64, 'i383', 'Indikator 383', 'Apakah efisiensi energi sudah dimonitor secara berkala sekurang-kurangnya 2 (dua) kali dalam 1 (satu) tahun dengan menggunakan acuan pengukuran power usage effectiveness (PUE)?'),
(384, 2, 8, 22, 65, 'i384', 'Indikator 384', 'Apakah Penyelenggara Pusat Data sudah menempatkan Pusat Data dan pusat pemulihan bencana di wilayah Indonesia untuk kepentingan penegakan hukum,\nperlindungan, dan penegakan kedaulatan negara terhadap data warga negaranya?'),
(385, 2, 8, 22, 66, 'i385', 'Indikator 385', 'Apakah Pusat Data yang digunakan untuk penempatan aplikasi umum sudah mengacu pada SNI 8799-1:2019 tentang Teknologi Informasi - Pusat Data - Bagian 1: Panduan Spesifikasi Teknis Pusat Data?'),
(386, 2, 8, 22, 66, 'i386', 'Indikator 386', 'Apakah Pusat Data yang digunakan untuk penempatan aplikasi umum sudah mengacu\npada SNI 8799-1:2019 tentang Teknologi Informasi - Pusat Data - Bagian 2: Panduan Manajemen Pusat Data?'),
(387, 2, 8, 22, 66, 'i387', 'Indikator 387', 'Apakah Pusat Data yang digunakan untuk penempatan aplikasi umum sudah mengacu pada SNI 8799-3:2019 tentang Teknologi Informasi - Pusat Data - Bagian 3: Panduan\nAudit Pusat Data?'),
(388, 2, 8, 22, 66, 'i388', 'Indikator 388', 'Apakah repositori aplikasi SPBE sudah ditempatkan pada Pusat Data?'),
(389, 2, 8, 22, 66, 'i389', 'Indikator 389', 'Apakah data terkait dengan aplikasi umum sudah ditempatkan di Pusat Data?'),
(390, 2, 8, 22, 66, 'i390', 'Indikator 390', 'Apakah Pusat Data yang digunakan untuk aplikasi umum serta data sudah memiliki Pusat Pemulihan Bencana yang didukung dengan rencana keberlangsungan kegiatan (Business Continuity Plan)?'),
(391, 2, 8, 22, 66, 'i391', 'Indikator 391', 'Apakah Standar Infrastruktur Pusat Data sudah memperhatikan aspek kesehatan, keselamatan manusia, fisik, kelistrikan, mekanik, dan manajemen energi, sesuai dengan standar yang berlaku?'),
(392, 2, 8, 23, 67, 'i392', 'Indikator 392', 'Apakah Penyelenggara Pusat Data sudah memperoleh Sertifikasi Kelaikan Sistem Elektronik dari Menteri Komunikasi dan Informatika dan wajib terdaftar di Kementerian\nKomunikasi dan Informatika?'),
(393, 2, 8, 23, 67, 'i393', 'Indikator 393', 'Apakah Pusat Data sudah mendapatkan sertifikasi dari lembaga yang kompeten dan diakui secara nasional dan internasional seperti ANSI/TIA-942, Uptime Institute dan lain- lain?'),
(394, 2, 8, 23, 67, 'i394', 'Indikator 394', 'Apakah Pusat Data mendapatkan sertifikasi di bidang manajemen mutu dari lembaga yang kompeten dan diakui secara nasional dan internasional seperti ISO 9001 dan lain-\nlain?'),
(395, 2, 8, 23, 67, 'i395', 'Indikator 395', 'Apakah Pusat Data mendapatkan sertifikasi di bidang manajemen layanan dari lembaga yang kompeten dan diakui secara nasional dan internasional seperti ISO 20000 dan lain-\nlain?'),
(396, 2, 8, 23, 67, 'i396', 'Indikator 396', 'Apakah Pusat Data mendapatkan sertifikasi di bidang manajemen lingkungan dari lembaga yang kompeten dan diakui secara nasional dan internasional seperti ISO 14001\ndan lain-lain?'),
(397, 2, 8, 23, 67, 'i397', 'Indikator 397', 'Apakah Pusat Data mendapatkan sertifikasi di bidang manajemen kesehatan dan keselamatan kerja dari lembaga yang kompeten dan diakui secara nasional dan internasional seperti OHSAS 18001 dan lain-lain?'),
(398, 2, 8, 23, 68, 'i398', 'Indikator 398', 'Apakah Pusat Data sudah didukung oleh tim ahli tersertifikasi seperti Certified Data Center Expert (CDCE), Certified Data Center Operational Manager (CDFOM), CDCP (Certified Data Center Professional) dan lain-lain?'),
(399, 2, 8, 23, 68, 'i399', 'Indikator 399', 'Apakah Pusat Data sudah memiliki personil yang tersertifikasi dalam perencanaan dan pengembangan seperti : Certified Data Centre Professional (CDCP), Certified Data Centre Specialist (CDCS), Certified Data Centre Expert (CDCE) dll?'),
(400, 2, 8, 23, 68, 'i400', 'Indikator 400', 'Apakah Pusat Data sudah memiliki personil yang tersertifikasi di bidang operasional dan tata kelola seperti : Certified Data Centre Facilities Operations Specialist (CDFOS), Certified Data Centre Facilities Operations Manager (CDFOM), Certified Data Centre Risk\nProfessional (CDRP), Certified Data Centre Migration Specialist (CDMS) dll?'),
(401, 2, 8, 23, 68, 'i401', 'Indikator 401', 'Apakah Pusat Data sudah memiliki personil yang tersertifikasi di bidang standard dan compliance seperti : Certified TIA-942 Design Consultant (CTDC), Certified TIA-942 Internal Auditor (CTIA), Certified TIA-942 External Auditor (CTEA) dll?');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_jawaban`
--

CREATE TABLE `tbl_jawaban` (
  `id_jawaban` int(5) NOT NULL,
  `id_audit` int(5) NOT NULL,
  `id_domain` int(5) NOT NULL,
  `id_tahapan` int(5) NOT NULL,
  `id_aktivitas` int(5) NOT NULL,
  `id_user` int(5) NOT NULL,
  `id_indikator` int(5) NOT NULL,
  `isi` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_penilaian`
--

CREATE TABLE `tbl_penilaian` (
  `id_penilaian` int(5) NOT NULL,
  `id_user` int(5) NOT NULL,
  `id_indikator` int(5) NOT NULL,
  `jawaban` varchar(500) NOT NULL,
  `status` enum('Menunggu','Ditolak','Revisi','Diterima') NOT NULL,
  `ket` varchar(500) NOT NULL,
  `tgl_laporan` datetime NOT NULL,
  `tgl_penilaian` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_penilaian`
--

INSERT INTO `tbl_penilaian` (`id_penilaian`, `id_user`, `id_indikator`, `jawaban`, `status`, `ket`, `tgl_laporan`, `tgl_penilaian`) VALUES
(1, 3, 1, 'asdasdas', 'Ditolak', 'Ngawur', '2022-05-12 05:31:20', '2022-05-12 07:58:05'),
(2, 3, 2, 'asdsa dsad sadasd', 'Diterima', 'Bagus', '2022-05-12 05:31:20', '2022-05-12 08:07:44'),
(3, 3, 3, 'asdsadasd asdasd', 'Menunggu', '', '2022-05-12 05:31:20', '0000-00-00 00:00:00'),
(4, 3, 4, 'asdsadsadasd sadasd', 'Ditolak', 'Ngawur', '2022-05-12 05:31:20', '2022-05-12 08:18:32'),
(5, 3, 5, 'asdasdas sdsadas', 'Menunggu', '', '2022-05-12 05:31:21', '0000-00-00 00:00:00'),
(6, 3, 374, 'asdsad', 'Menunggu', '', '2022-05-12 06:03:52', '0000-00-00 00:00:00'),
(7, 3, 375, 'asdsad', 'Menunggu', '', '2022-05-12 06:03:52', '0000-00-00 00:00:00'),
(8, 3, 376, 'asdasd', 'Menunggu', '', '2022-05-12 06:03:52', '0000-00-00 00:00:00'),
(9, 3, 377, 'asdsad', 'Menunggu', '', '2022-05-12 06:03:52', '0000-00-00 00:00:00'),
(10, 3, 378, 'asdsad', 'Menunggu', '', '2022-05-12 06:03:52', '0000-00-00 00:00:00'),
(11, 3, 215, 'sdfdf', 'Menunggu', '', '2022-05-12 06:42:59', '0000-00-00 00:00:00'),
(12, 3, 216, 'sdfsdfsddf s dfsdf', 'Menunggu', '', '2022-05-12 06:42:59', '0000-00-00 00:00:00'),
(13, 3, 217, 'sdfsdfsdf', 'Ditolak', 'Ngawur', '2022-05-12 06:42:59', '2022-05-12 08:17:39');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_tahapan`
--

CREATE TABLE `tbl_tahapan` (
  `id_tahapan` int(5) NOT NULL,
  `id_domain` int(5) NOT NULL,
  `tahapan` varchar(100) NOT NULL,
  `nama_tahapan` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_tahapan`
--

INSERT INTO `tbl_tahapan` (`id_tahapan`, `id_domain`, `tahapan`, `nama_tahapan`) VALUES
(1, 1, 'Tahapan 1', 'Tahapan 1'),
(2, 2, 'Tahapan 1', 'Perencanaan TIK'),
(3, 2, 'Tahapan 2', 'Pengembangan TIK'),
(4, 2, 'Tahapan 3', 'Pengoperasian TIK'),
(5, 2, 'Tahapan 4', 'Pemantauan TIK'),
(6, 3, 'Tahapan 1', 'Perencanaan'),
(7, 3, 'Tahapan 2', 'Pengembangan'),
(8, 3, 'Tahapan 3', 'Pengoperasian'),
(9, 3, 'Tahapan 4', 'Pemeliharaan'),
(10, 4, 'Tahapan 1', 'Kepatuhan'),
(11, 4, 'Tahapan 2', 'Sertifikasi'),
(12, 5, 'Tahapan 1', 'Perencanaan'),
(13, 5, 'Tahapan 2', 'Pengembangan'),
(14, 5, 'Tahapan 3', 'Pengoperasian'),
(15, 5, 'Tahapan 4', 'Pemeliharaan'),
(16, 6, 'Tahapan 1', 'Kepatuhan'),
(17, 6, 'Tahapan 2', 'Sertifikasi'),
(18, 7, 'Tahapan 1', 'Perencanaan'),
(19, 7, 'Tahapan 2', 'Pengembangan'),
(20, 7, 'Tahapan 3', 'Pengoperasian'),
(21, 7, 'Tahapan 4', 'Pemeliharaan'),
(22, 8, 'Tahapan 1', 'Kepatuhan'),
(23, 8, 'Tahapan 2', 'Sertifikasi');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `id_user` int(5) NOT NULL,
  `nama_lengkap` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `level` enum('1','2') NOT NULL,
  `foto` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`id_user`, `nama_lengkap`, `username`, `password`, `level`, `foto`) VALUES
(1, 'Admin', 'admin@mail.com', '21232f297a57a5a743894a0e4a801fc3', '1', ''),
(2, 'bandot', 'bandot@mail.com', '6437c3b4b3d02621c7dc204cc769a0ce', '1', ''),
(3, 'user coba', 'user@mail.com', 'ee11cbb19052e40b07aac0ca060c23ee', '2', '1652196041.PNG'),
(5, 'baru', 'baru@mail.com', '5ef035d11d74713fcb36f2df26aa7c3d', '2', '');

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_aktivitas`
-- (See below for the actual view)
--
CREATE TABLE `v_aktivitas` (
`id_aktivitas` int(5)
,`id_tahapan` int(5)
,`aktivitas` varchar(100)
,`nama_aktivitas` varchar(100)
,`tahapan` varchar(100)
,`nama_tahapan` varchar(100)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_domain`
-- (See below for the actual view)
--
CREATE TABLE `v_domain` (
`id_domain` int(5)
,`id_audit` int(5)
,`domain` varchar(100)
,`nama_domain` varchar(100)
,`nama_audit` varchar(100)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_indi`
-- (See below for the actual view)
--
CREATE TABLE `v_indi` (
`id_indikator` int(5)
,`id_aktivitas` int(5)
,`indikator` varchar(100)
,`nama_indikator` varchar(500)
,`aktivitas` varchar(100)
,`nama_aktivitas` varchar(100)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_penilaian`
-- (See below for the actual view)
--
CREATE TABLE `v_penilaian` (
`id_penilaian` int(5)
,`id_user` int(5)
,`id_aktivitas` int(5)
,`id_indikator` int(5)
,`nama_indikator` varchar(500)
,`jawaban` varchar(500)
,`status` enum('Menunggu','Ditolak','Revisi','Diterima')
,`ket` varchar(500)
,`tgl_laporan` datetime
,`tgl_penilaian` datetime
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_tahapan`
-- (See below for the actual view)
--
CREATE TABLE `v_tahapan` (
`id_tahapan` int(5)
,`id_domain` int(5)
,`tahapan` varchar(100)
,`nama_tahapan` varchar(100)
,`domain` varchar(100)
,`nama_domain` varchar(100)
);

-- --------------------------------------------------------

--
-- Structure for view `v_aktivitas`
--
DROP TABLE IF EXISTS `v_aktivitas`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_aktivitas`  AS  select `p`.`id_aktivitas` AS `id_aktivitas`,`p`.`id_tahapan` AS `id_tahapan`,`p`.`aktivitas` AS `aktivitas`,`p`.`nama_aktivitas` AS `nama_aktivitas`,`k`.`tahapan` AS `tahapan`,`k`.`nama_tahapan` AS `nama_tahapan` from (`tbl_aktivitas` `p` join `tbl_tahapan` `k` on(`p`.`id_tahapan` = `k`.`id_tahapan`)) ;

-- --------------------------------------------------------

--
-- Structure for view `v_domain`
--
DROP TABLE IF EXISTS `v_domain`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_domain`  AS  select `p`.`id_domain` AS `id_domain`,`p`.`id_audit` AS `id_audit`,`p`.`domain` AS `domain`,`p`.`nama_domain` AS `nama_domain`,`k`.`nama_audit` AS `nama_audit` from (`tbl_domain` `p` join `tbl_audit` `k` on(`p`.`id_audit` = `k`.`id_audit`)) ;

-- --------------------------------------------------------

--
-- Structure for view `v_indi`
--
DROP TABLE IF EXISTS `v_indi`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_indi`  AS  select `p`.`id_indikator` AS `id_indikator`,`p`.`id_aktivitas` AS `id_aktivitas`,`p`.`indikator` AS `indikator`,`p`.`nama_indikator` AS `nama_indikator`,`k`.`aktivitas` AS `aktivitas`,`k`.`nama_aktivitas` AS `nama_aktivitas` from (`tbl_indikator` `p` join `tbl_aktivitas` `k` on(`p`.`id_aktivitas` = `k`.`id_aktivitas`)) ;

-- --------------------------------------------------------

--
-- Structure for view `v_penilaian`
--
DROP TABLE IF EXISTS `v_penilaian`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_penilaian`  AS  select `p`.`id_penilaian` AS `id_penilaian`,`p`.`id_user` AS `id_user`,`k`.`id_aktivitas` AS `id_aktivitas`,`p`.`id_indikator` AS `id_indikator`,`k`.`nama_indikator` AS `nama_indikator`,`p`.`jawaban` AS `jawaban`,`p`.`status` AS `status`,`p`.`ket` AS `ket`,`p`.`tgl_laporan` AS `tgl_laporan`,`p`.`tgl_penilaian` AS `tgl_penilaian` from (`tbl_penilaian` `p` join `tbl_indikator` `k` on(`p`.`id_indikator` = `k`.`id_indikator`)) ;

-- --------------------------------------------------------

--
-- Structure for view `v_tahapan`
--
DROP TABLE IF EXISTS `v_tahapan`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_tahapan`  AS  select `p`.`id_tahapan` AS `id_tahapan`,`p`.`id_domain` AS `id_domain`,`p`.`tahapan` AS `tahapan`,`p`.`nama_tahapan` AS `nama_tahapan`,`k`.`domain` AS `domain`,`k`.`nama_domain` AS `nama_domain` from (`tbl_tahapan` `p` join `tbl_domain` `k` on(`p`.`id_domain` = `k`.`id_domain`)) ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_aktivitas`
--
ALTER TABLE `tbl_aktivitas`
  ADD PRIMARY KEY (`id_aktivitas`),
  ADD KEY `id_tahapan` (`id_tahapan`);

--
-- Indexes for table `tbl_audit`
--
ALTER TABLE `tbl_audit`
  ADD PRIMARY KEY (`id_audit`);

--
-- Indexes for table `tbl_domain`
--
ALTER TABLE `tbl_domain`
  ADD PRIMARY KEY (`id_domain`),
  ADD KEY `id_audit` (`id_audit`);

--
-- Indexes for table `tbl_indikator`
--
ALTER TABLE `tbl_indikator`
  ADD PRIMARY KEY (`id_indikator`),
  ADD KEY `id_aktivitas` (`id_aktivitas`),
  ADD KEY `id_audit` (`id_audit`),
  ADD KEY `id_domain` (`id_domain`),
  ADD KEY `id_tahapan` (`id_tahapan`);

--
-- Indexes for table `tbl_jawaban`
--
ALTER TABLE `tbl_jawaban`
  ADD PRIMARY KEY (`id_jawaban`),
  ADD KEY `id_tahapan` (`id_aktivitas`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_indikator` (`id_indikator`),
  ADD KEY `id_tahapan_2` (`id_tahapan`),
  ADD KEY `id_domain` (`id_domain`),
  ADD KEY `id_audit` (`id_audit`);

--
-- Indexes for table `tbl_penilaian`
--
ALTER TABLE `tbl_penilaian`
  ADD PRIMARY KEY (`id_penilaian`),
  ADD KEY `id_jawaban` (`id_indikator`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `tbl_tahapan`
--
ALTER TABLE `tbl_tahapan`
  ADD PRIMARY KEY (`id_tahapan`),
  ADD KEY `id_domain` (`id_domain`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_aktivitas`
--
ALTER TABLE `tbl_aktivitas`
  MODIFY `id_aktivitas` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- AUTO_INCREMENT for table `tbl_audit`
--
ALTER TABLE `tbl_audit`
  MODIFY `id_audit` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_domain`
--
ALTER TABLE `tbl_domain`
  MODIFY `id_domain` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_indikator`
--
ALTER TABLE `tbl_indikator`
  MODIFY `id_indikator` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=403;

--
-- AUTO_INCREMENT for table `tbl_jawaban`
--
ALTER TABLE `tbl_jawaban`
  MODIFY `id_jawaban` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=153;

--
-- AUTO_INCREMENT for table `tbl_penilaian`
--
ALTER TABLE `tbl_penilaian`
  MODIFY `id_penilaian` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbl_tahapan`
--
ALTER TABLE `tbl_tahapan`
  MODIFY `id_tahapan` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `id_user` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tbl_aktivitas`
--
ALTER TABLE `tbl_aktivitas`
  ADD CONSTRAINT `tbl_aktivitas_ibfk_1` FOREIGN KEY (`id_tahapan`) REFERENCES `tbl_tahapan` (`id_tahapan`);

--
-- Constraints for table `tbl_domain`
--
ALTER TABLE `tbl_domain`
  ADD CONSTRAINT `tbl_domain_ibfk_1` FOREIGN KEY (`id_audit`) REFERENCES `tbl_audit` (`id_audit`);

--
-- Constraints for table `tbl_tahapan`
--
ALTER TABLE `tbl_tahapan`
  ADD CONSTRAINT `tbl_tahapan_ibfk_1` FOREIGN KEY (`id_domain`) REFERENCES `tbl_domain` (`id_domain`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
