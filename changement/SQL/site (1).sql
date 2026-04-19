-- phpMyAdmin SQL Dump
-- version 6.0.0-dev+20260412.9edf12e957
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 19, 2026 at 08:52 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `site`
--

-- --------------------------------------------------------

--
-- Table structure for table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `id` int NOT NULL,
  `pseudo` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Dumping data for table `utilisateur`
--

INSERT INTO `utilisateur` (`id`, `pseudo`, `email`, `mot_de_passe`) VALUES
(3, 'pipi', 'qfsqfqs@koko.fr', '$2y$10$YYi2rTXgQ.MXK/887xZ9o.3cM1kZKPe2HUDcIVgn4rfZz.DZEoHo6'),
(4, 'pipi', 'qfsqfqs@koko.fr', '$2y$10$zUhY8YFUM9u5LiJQYWvGV.WDGV5OwnSqoAKnVwQr3UurvazdF524G'),
(5, 'uhuhuh', 'qfsqfqs@koko.fr', '$2y$10$RcmzVQbx6pbN7JomelOMn.D5rDOuI8DOcEWWQ9mOeWhi2Zyx6O/u2'),
(6, 'pipi', 'qfsqfqs@koko.fr', '$2y$10$2K5PLzcF2FKb.YfjzY49BuWsQsn3lImn.T71ZeAZ8wJmJx1SfOB/S'),
(7, 'uhuhuh', 'qfsqfqs@koko.fr', '$2y$10$OBSUa5GClqu7gQRwNPcMiOMOU6A3kCMUtIE9t0ZU/q8ufIXTU2raq'),
(8, 'uhuhuh', 'qfsqfqs@koko.fr', '$2y$10$HKgohJ0.A83HHuzKDg5ve.FI8uke2yRu8sjUhPyinrkaiWshDXgdm'),
(9, 'uhuhuh', 'qfsqfqs@koko.fr', '$2y$10$cvWELeGpfOIKdFNF9WSwk.h8zbjI4W3mpCvEwJxdmx.QtLyojWQ0y'),
(10, 'pipi', 'azerty@koko.fr', '$2y$10$2nGlBiVIsYwGm5JN0WiAcOFt/eHPJ4x0yND/IfREg8RbOec8VWp56');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
