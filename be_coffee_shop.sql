-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Sep 25, 2025 at 04:53 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `be_coffee_shop`
--

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id_produk` int NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `kategori` enum('Coffee','Non-Coffee','Snack','Dessert') NOT NULL,
  `deskripsi` text,
  `harga` decimal(10,2) NOT NULL,
  `ukuran` enum('Small','Medium','Large') DEFAULT NULL,
  `topping` set('Extra Shot','Whipped Cream','Coklat Bubuk') DEFAULT NULL,
  `id_admin` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id_produk`, `nama_produk`, `kategori`, `deskripsi`, `harga`, `ukuran`, `topping`, `id_admin`, `created_at`) VALUES
(6, 'Espresso', 'Coffee', 'Kopi Ireng', 17000.00, 'Large', 'Extra Shot', 'agus123', '2025-09-25 16:48:04'),
(7, 'Caffe Late', 'Coffee', 'Kopi dan Susu', 22000.00, 'Medium', 'Whipped Cream,Coklat Bubuk', 'josjis123', '2025-09-25 16:49:21'),
(8, 'Waffle', 'Dessert', 'Waffle vanilla', 25000.00, 'Small', 'Coklat Bubuk', 'joiyu1234', '2025-09-25 16:51:00'),
(9, 'Matcha Latte', 'Non-Coffee', 'Minuman Rasa Suket/rumput', 24000.00, 'Large', 'Extra Shot,Whipped Cream,Coklat Bubuk', 'raenak123', '2025-09-25 16:52:51');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
