-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 02, 2025 at 05:21 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `test`
--

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `username`, `password`, `email`, `role`) VALUES
(1, 'tấn vượng', 'tanvuong', '$2y$10$VF7GVgCLrOo6y2BsuxjSU.6T.ZpycBC22I5VakzMZCr42IfnJ/256', 'tanvuong060905@gmail.com', 'user'),
(2, 'Nguyễn Tấn Vượng', 'tanvuong2005', '$2y$10$1KmZfzdE.h5A/gA7AeOcbu3IlkKXJglhftXuQIUGTt1OmEkxYqIbq', 'tanvuong@gmail.com', 'user'),
(3, 'tanvuong', 'user', '$2y$10$rh8.pwpC0slZGbhJC5Clxu7dD2X0BtqCx.YDjyws6fLCltGnID40S', 'user@gmail.com', 'user'),
(4, 'username', 'username1', '$2y$10$3rdh6R8c4YxISvxEoey5l.vJAfq8iqe2Ir/7S4yFA8OVvXGx0W7TC', 'use1@gmail.com', 'user'),
(5, 'manh', 'manh', '$2y$10$YqeGkEsBqrfGjqUwR/mrT.joqRX70y7uT6DQf2e0/vlod.C0wxQXi', 'manh@gmail.com', 'user'),
(6, 'caoduc', 'caoduc', '$2y$10$v87rtQI/P.Lfr.3L90m/zeRlLuuv.puotlytEPlKOW26WztZD/IaS', 'duc@gmail.com', 'user'),
(7, 'duc', 'duc', '$2y$10$A8gS0YjkJ2pUyKLPGJRktO63PeQsUvnQtnFAWpiWpJZvGpv/gd6Zu', 'duc1@gmail.com', 'user'),
(8, 'username222', 'username222', '$2y$10$2VMgJUb69e3SetRh7RH39u8Sh3l/RU/mykA9bwhcwg9PbJgxN8xby', 'username222@gmail.com', 'user'),
(9, 'admin123', 'admin123', '$2y$10$vrPxLRWp.yONPVWkRZz0.eOgm.iJGzxgBNZpHCB6zLpE.SqXQBMwe', 'admin@gmail.com', 'admin'),
(13, 'admin1111', 'admin1111', '$2y$10$BIljC2Ouj7r9NQHS5k.33exv1awwZ0wky2HCwPqLRAqbAMUId0neS', 'admin1111@gmail.com', 'admin'),
(14, 'caoduc1111', 'caoduc1111', '$2y$10$PzQyh3BEU7Lz1i2btf57gusIBrGC7Cwfn1H2eE15UK0YPLRrrx7ZS', 'caoduc1111@gmail.com', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
