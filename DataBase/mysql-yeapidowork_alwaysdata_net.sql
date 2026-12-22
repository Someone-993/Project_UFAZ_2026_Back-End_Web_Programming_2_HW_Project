-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: mysql-yeapidowork.alwaysdata.net
-- Generation Time: May 12, 2026 at 04:47 PM
-- Server version: 11.4.9-MariaDB
-- PHP Version: 8.4.19

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `yeapidowork_hw`
--
CREATE DATABASE IF NOT EXISTS `yeapidowork_hw` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `yeapidowork_hw`;

-- --------------------------------------------------------

--
-- Table structure for table `folders`
--

CREATE TABLE `folders` (
  `idFolder` int(10) UNSIGNED NOT NULL,
  `nameFolder` varchar(100) NOT NULL,
  `createdAt` datetime DEFAULT current_timestamp(),
  `idUser` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `folders`
--

INSERT INTO `folders` (`idFolder`, `nameFolder`, `createdAt`, `idUser`) VALUES
(1, 'Work Project', '2026-04-30 07:18:33', 1),
(2, 'Personal Goals', '2026-04-30 07:18:33', 1),
(3, 'Marketing Campaign', '2026-04-30 07:18:33', 2);

-- --------------------------------------------------------

--
-- Table structure for table `priorities`
--

CREATE TABLE `priorities` (
  `idPriority` tinyint(3) UNSIGNED NOT NULL,
  `namePriority` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `priorities`
--

INSERT INTO `priorities` (`idPriority`, `namePriority`) VALUES
(1, 'Low'),
(2, 'Medium'),
(3, 'High'),
(4, 'Urgent');

-- --------------------------------------------------------

--
-- Table structure for table `statuses`
--

CREATE TABLE `statuses` (
  `idStatus` tinyint(3) UNSIGNED NOT NULL,
  `nameStatus` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `statuses`
--

INSERT INTO `statuses` (`idStatus`, `nameStatus`) VALUES
(1, 'Pending'),
(2, 'In Progress'),
(3, 'Completed'),
(4, 'Archived');

-- --------------------------------------------------------

--
-- Table structure for table `tags`
--

CREATE TABLE `tags` (
  `idTag` smallint(5) UNSIGNED NOT NULL,
  `nameTag` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tags`
--

INSERT INTO `tags` (`idTag`, `nameTag`) VALUES
(1, 'Frontend'),
(2, 'Bug'),
(3, 'Meeting'),
(4, 'Urgent'),
(5, 'Learning');

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `idTask` int(10) UNSIGNED NOT NULL,
  `titleTask` varchar(100) NOT NULL,
  `descriptionTask` varchar(255) DEFAULT NULL,
  `createdAt` datetime DEFAULT current_timestamp(),
  `dueDate` datetime DEFAULT NULL,
  `idUser` int(10) UNSIGNED NOT NULL,
  `idFolder` int(10) UNSIGNED DEFAULT NULL,
  `idStatus` tinyint(3) UNSIGNED DEFAULT NULL,
  `idPriority` tinyint(3) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`idTask`, `titleTask`, `descriptionTask`, `createdAt`, `dueDate`, `idUser`, `idFolder`, `idStatus`, `idPriority`) VALUES
(1, 'Setup React App', 'Initial project structure using Vite', '2026-04-30 07:18:33', '2026-05-10 12:00:00', 1, 1, 3, 3),
(2, 'Fix Login CSS', 'Align the login button to the center', '2026-04-30 07:18:33', '2026-05-02 18:00:00', 1, 1, 2, 2),
(3, 'Buy Milk', 'Grocery shopping list', '2026-04-30 07:18:33', '2026-04-30 20:00:00', 1, 2, 1, 1),
(4, 'Team Sync', 'Weekly meeting with the design team', '2026-04-30 07:18:33', '2026-05-04 10:00:00', 2, 3, 1, 4);

-- --------------------------------------------------------

--
-- Table structure for table `tasks_tags`
--

CREATE TABLE `tasks_tags` (
  `idTask` int(10) UNSIGNED NOT NULL,
  `idTag` smallint(5) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tasks_tags`
--

INSERT INTO `tasks_tags` (`idTask`, `idTag`) VALUES
(1, 1),
(2, 2),
(4, 3),
(4, 4),
(1, 5);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `idUser` int(10) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`idUser`, `username`, `email`, `password`) VALUES
(1, 'alex_dev', 'alex@example.com', 'hash_pass_123'),
(2, 'marina_manager', 'marina@work.com', 'secure_pass_456');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `folders`
--
ALTER TABLE `folders`
  ADD PRIMARY KEY (`idFolder`),
  ADD KEY `idUser` (`idUser`);

--
-- Indexes for table `priorities`
--
ALTER TABLE `priorities`
  ADD PRIMARY KEY (`idPriority`);

--
-- Indexes for table `statuses`
--
ALTER TABLE `statuses`
  ADD PRIMARY KEY (`idStatus`);

--
-- Indexes for table `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`idTag`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`idTask`),
  ADD KEY `idUser` (`idUser`),
  ADD KEY `idFolder` (`idFolder`),
  ADD KEY `idStatus` (`idStatus`),
  ADD KEY `idPriority` (`idPriority`);

--
-- Indexes for table `tasks_tags`
--
ALTER TABLE `tasks_tags`
  ADD PRIMARY KEY (`idTask`,`idTag`),
  ADD KEY `idTag` (`idTag`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`idUser`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `folders`
--
ALTER TABLE `folders`
  MODIFY `idFolder` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `priorities`
--
ALTER TABLE `priorities`
  MODIFY `idPriority` tinyint(3) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `statuses`
--
ALTER TABLE `statuses`
  MODIFY `idStatus` tinyint(3) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tags`
--
ALTER TABLE `tags`
  MODIFY `idTag` smallint(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `idTask` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `idUser` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `folders`
--
ALTER TABLE `folders`
  ADD CONSTRAINT `folders_ibfk_1` FOREIGN KEY (`idUser`) REFERENCES `users` (`idUser`) ON DELETE CASCADE;

--
-- Constraints for table `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `tasks_ibfk_1` FOREIGN KEY (`idUser`) REFERENCES `users` (`idUser`) ON DELETE CASCADE,
  ADD CONSTRAINT `tasks_ibfk_2` FOREIGN KEY (`idFolder`) REFERENCES `folders` (`idFolder`) ON DELETE CASCADE,
  ADD CONSTRAINT `tasks_ibfk_3` FOREIGN KEY (`idStatus`) REFERENCES `statuses` (`idStatus`) ON DELETE SET NULL,
  ADD CONSTRAINT `tasks_ibfk_4` FOREIGN KEY (`idPriority`) REFERENCES `priorities` (`idPriority`) ON DELETE SET NULL;

--
-- Constraints for table `tasks_tags`
--
ALTER TABLE `tasks_tags`
  ADD CONSTRAINT `tasks_tags_ibfk_1` FOREIGN KEY (`idTask`) REFERENCES `tasks` (`idTask`) ON DELETE CASCADE,
  ADD CONSTRAINT `tasks_tags_ibfk_2` FOREIGN KEY (`idTag`) REFERENCES `tags` (`idTag`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
