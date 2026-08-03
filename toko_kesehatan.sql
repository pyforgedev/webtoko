-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 24, 2025 at 03:59 AM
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
-- Database: `toko_kesehatan`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `username_admin` varchar(50) NOT NULL,
  `password_admin` varchar(255) NOT NULL,
  `email_admin` varchar(100) NOT NULL,
  `kontak_admin` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `username_admin`, `password_admin`, `email_admin`, `kontak_admin`) VALUES
(1, 'a', 'a', 'a@gmail.com', 'a');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id_produk` varchar(255) NOT NULL,
  `nama_produk` varchar(255) NOT NULL,
  `jumlah` int(255) NOT NULL,
  `harga` int(255) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `kategori` varchar(255) NOT NULL,
  `deskripsi` longtext NOT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id_produk`, `nama_produk`, `jumlah`, `harga`, `gambar`, `kategori`, `deskripsi`, `user_id`) VALUES
('qwe1010', 'Timbangan Bayi', 7, 599000, 'timbangan.jpg', 'Ibu dan Anak', 'Timbangan ini dirancang khusus untuk bayi, baik yang baru lahir maupun yang sudah lebih besar, dan tersedia dalam dua jenis utama: manual (analog) dan digital. ', NULL),
('qwe11', 'Termometer', 93, 30000, 'termometer.png', 'alat ukur', 'Termometer yang dirancang khusus untuk pengukuran suhu melalui ketiak, sering digunakan untuk bayi dan anak-anak', NULL),
('qwe22', 'Tensimeter', 98, 300000, 'tensimeter.jpg', 'alat ukur', 'Mengukur tekanan darah, baik sistolik (tekanan saat jantung memompa darah) maupun diastolik (tekanan saat jantung beristirahat). ', NULL),
('qwe33', 'Oxymeter', 100, 20000, 'oximeter.jpeg', 'alat ukur', 'Oximeter adalah alat untuk mengukur SpO2 (kadar oksigen dalam darah), dan denyut nadi secara mudah dan akurat dalam waktu singkat dengan menjepitkan alat pada ujung jari. Didesain menarik, ringan, mungil dan praktis dibawa kemana-mana, lebih tahan getaran dan goncangan sehingga pengukuran lebih akurat.', NULL),
('qwe44', 'Kursi Roda', 10, 2500000, 'kursi.jpg', 'alat bantu', 'Digerakkan oleh motor dan baterai, memungkinkan pengguna untuk mengontrol pergerakan kursi roda melalui joystick atau kontrol lainnya. ', NULL),
('qwe55', 'Hearing Aid', 25, 140000, 'hear.jpg', 'alat bantu', 'Alat bantu dengar (hearing aid) adalah perangkat elektronik yang dirancang untuk membantu orang dengan gangguan pendengaran agar dapat mendengar lebih baik. Alat ini memperkuat suara dari lingkungan sekitar dan mengirimkannya ke telinga, sehingga percakapan dan suara lain menjadi lebih jelas. Alat bantu dengar tersedia dalam berbagai model dan fitur, disesuaikan dengan kebutuhan dan preferensi pengguna. ', NULL),
('qwe66', 'Kotak P3K', 99, 145000, 'p3k.jpg', 'Pertolongan Pertama', 'Kotak P3K adalah wadah yang berisi perlengkapan medis dasar untuk memberikan pertolongan pertama', NULL),
('qwe77', 'Perban', 45, 17000, 'perban.jpg', 'Pertolongan Pertama', 'Digunakan untuk membalut luka dan memberikan tekanan untuk menghentikan pendarahan. ', NULL),
('qwe88', 'Brast Pump', 20, 275000, 'pump.jpeg', 'Ibu dan Anak', 'alat yang dirancang untuk membantu ibu mengeluarkan ASI dari payudara, baik untuk disusui langsung atau disimpan. Alat ini sangat berguna bagi ibu menyusui untuk berbagai keperluan, seperti menampung ASI perah, mencegah pembengkakan payudara, atau saat ibu harus berjauhan dengan bayi. ', NULL),
('qwe99', 'Testpack', 99, 15000, 'testpack.jpg', 'qwerj', 'asdfgnm', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `email` varchar(100) DEFAULT NULL,
  `lahir` date DEFAULT NULL,
  `gender` text DEFAULT NULL,
  `address` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `kontak` varchar(100) DEFAULT NULL,
  `nomor` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `created_at`, `email`, `lahir`, `gender`, `address`, `city`, `kontak`, `nomor`) VALUES
(21, 'c', 'c', '2025-06-23 18:54:46', 'c@gmail.com', '2025-06-05', 'Perempuan', 'c', 'Surabaya', 'c', 'c'),
(22, 'alvintri', 'qwerty123', '2025-06-24 00:49:07', 'atmnettwork@gmail.com', '2025-06-01', 'Male', 'qwerrr', 'Surabaya', '02222222', '25252525');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD UNIQUE KEY `id_produk` (`id_produk`),
  ADD KEY `fk_produk_user` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `fk_produk_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
