-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 27, 2026 at 10:46 AM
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
-- Database: `rentalin_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cars`
--

CREATE TABLE `cars` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `brand` varchar(100) NOT NULL,
  `model` varchar(100) NOT NULL,
  `license_plate` varchar(20) NOT NULL,
  `rental_rate_per_day` decimal(12,2) NOT NULL,
  `status` enum('available','rented') DEFAULT 'available',
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cars`
--

INSERT INTO `cars` (`id`, `brand`, `model`, `license_plate`, `rental_rate_per_day`, `status`, `image`, `created_at`, `updated_at`) VALUES
(18, 'Daihatsu', 'Ayla', 'BM 1234 AAA', 200000.00, 'available', '1787812210_ayla.png', '2026-08-26 23:30:10', '2026-08-26 23:30:10'),
(19, 'Daihatsu', 'Ayla', 'BM 1245 AAC', 200000.00, 'available', '1787812210_ayla.png', '2026-08-26 23:30:33', '2026-08-26 23:30:33'),
(20, 'Toyota', 'Agya', 'BM 1898 VA', 200000.00, 'available', '1787812262_agya.png', '2026-08-26 23:31:02', '2026-08-26 23:34:10'),
(22, 'Toyota', 'Calya', 'BM 1998 AAT', 250000.00, 'available', '1787812509_calya.png', '2026-08-26 23:35:09', '2026-08-26 23:35:09'),
(23, 'Daihatsu', 'Sigra', 'BM 1267 OP', 250000.00, 'available', '1787812564_sigra.png', '2026-08-26 23:36:04', '2026-08-26 23:36:04'),
(24, 'Toyota', 'Avanza Old', 'BM 1454 VO', 250000.00, 'available', '1787812605_avanza_old.png', '2026-08-26 23:36:45', '2026-08-26 23:36:45'),
(25, 'Toyota', 'Innova', 'BM 1566 AAC', 400000.00, 'available', '1787812643_innova.png', '2026-08-26 23:37:24', '2026-08-26 23:37:24'),
(26, 'Mitsubishi', 'Xpander', 'BM 1224 AAA', 350000.00, 'available', '1787812722_xpander.png', '2026-08-26 23:38:42', '2026-08-26 23:38:42'),
(27, 'Mitsubishi', 'Pajero Sport', 'BM 1224 AAT', 500000.00, 'available', '1787812755_pajero_sport.png', '2026-08-26 23:39:15', '2026-08-26 23:39:15'),
(28, 'Toyota', 'HiAce', 'BM 1224 AAQ', 1000000.00, 'available', '1787812784_hiace.png', '2026-08-26 23:39:45', '2026-08-26 23:39:45'),
(29, 'Toyota', 'Fortuner', 'BM 1224 AAF', 500000.00, 'available', '1787812812_fortuner.png', '2026-08-26 23:40:12', '2026-08-26 23:40:12'),
(31, 'Toyota', 'Avanza New', 'BM 1335 AAC', 300000.00, 'available', '1787812900_avanza_new.png', '2026-08-26 23:41:40', '2026-08-26 23:41:40'),
(33, 'Honda', 'Brio', 'BM 1445 AAC', 250000.00, 'available', '1787817855_brio.png', '2026-08-27 01:03:45', '2026-08-27 01:04:15');

-- --------------------------------------------------------

--
-- Table structure for table `car_returns`
--

CREATE TABLE `car_returns` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `rental_id` bigint(20) UNSIGNED NOT NULL,
  `return_date` datetime NOT NULL,
  `total_days` int(11) NOT NULL,
  `total_fee` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `car_returns`
--

INSERT INTO `car_returns` (`id`, `rental_id`, `return_date`, `total_days`, `total_fee`, `created_at`, `updated_at`) VALUES
(6, 14, '2026-08-28 12:00:00', 1, 300000.00, '2026-08-27 01:20:31', '2026-08-27 01:20:31');

-- --------------------------------------------------------

--
-- Table structure for table `rentals`
--

CREATE TABLE `rentals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `car_id` bigint(20) UNSIGNED NOT NULL,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `status` enum('active','returned') DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rentals`
--

INSERT INTO `rentals` (`id`, `user_id`, `car_id`, `start_date`, `end_date`, `status`, `created_at`, `updated_at`) VALUES
(14, 2, 31, '2026-08-27 16:00:00', '2026-08-28 12:00:00', 'returned', '2026-08-27 01:06:35', '2026-08-27 01:20:31'),
(15, 5, 18, '2026-08-27 15:00:00', '2026-08-28 11:00:00', 'active', '2026-08-27 01:06:59', '2026-08-27 01:06:59'),
(16, 7, 27, '2026-08-27 09:00:00', '2026-08-28 10:00:00', 'active', '2026-08-27 01:25:39', '2026-08-27 01:25:39');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `phone_number` varchar(20) NOT NULL,
  `sim_number` varchar(50) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `address`, `phone_number`, `sim_number`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Administrator Rentalin', 'admin@rentalin.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Kantor Pusat Rentalin, Pekanbaru', '081234567890', 'SIM-ADM-001', 'admin', '2026-08-26 11:20:08', '2026-08-27 08:00:24'),
(2, 'Budi Santoso', 'budi@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Jl. Merdeka No. 12, Pekanbaru', '081298765432', 'SIM-A-987654321', 'user', '2026-08-26 11:20:08', '2026-08-27 08:00:38'),
(5, 'Siti Rahma', 'siti@gmail.com', '$2y$10$RX.tbGcaiGdkYhA8B/5QQOhnmcanpO7c51TWRGYwgLxpJfPuKJ7SS', 'Jl. HR Soebrantas No. 12, Tampan', '085211223344', 'SIM-9876-5432-1002', 'user', '2026-08-27 01:02:06', '2026-08-27 01:02:06'),
(6, 'Asep Septiawan', 'asep@gmail.com', '$2y$10$N0YZsSTnvAz1msVWvyJS5eNVRylZ50gcH.Vw3emTdfKvw6CqWww4O', 'Jl Nangka No.12, Pekanbaru', '085211223344', 'SIM-6789-123-1334', 'user', '2026-08-27 01:10:10', '2026-08-27 01:10:10'),
(7, 'Andi Wijaya', 'andi@gmail.com', '$2y$10$eR0F1OudV1S9A5TLYKUGM.ySr9lQzBawd/nFPR2zf1Wt2hEGVzPNO', 'Jl. Riau No. 88, Payung Sekaki', '087755667788', 'SIM-5544-3322-1003', 'user', '2026-08-27 01:23:33', '2026-08-27 01:23:33');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `license_plate` (`license_plate`);

--
-- Indexes for table `car_returns`
--
ALTER TABLE `car_returns`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_returns_rental` (`rental_id`);

--
-- Indexes for table `rentals`
--
ALTER TABLE `rentals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_rentals_user` (`user_id`),
  ADD KEY `fk_rentals_car` (`car_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cars`
--
ALTER TABLE `cars`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `car_returns`
--
ALTER TABLE `car_returns`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `rentals`
--
ALTER TABLE `rentals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `car_returns`
--
ALTER TABLE `car_returns`
  ADD CONSTRAINT `fk_returns_rental` FOREIGN KEY (`rental_id`) REFERENCES `rentals` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `rentals`
--
ALTER TABLE `rentals`
  ADD CONSTRAINT `fk_rentals_car` FOREIGN KEY (`car_id`) REFERENCES `cars` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_rentals_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
