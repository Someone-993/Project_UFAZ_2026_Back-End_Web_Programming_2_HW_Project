-- Task Manager schema for PHP/MySQL
-- Reuses the previous relational model (users, folders, priorities, statuses, tags, tasks, tasks_tags)
-- and adds categories, timestamps, and the Cancelled status required by the back-end assignment.

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `task_manager`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE `task_manager`;

DROP TABLE IF EXISTS `tasks_tags`;
DROP TABLE IF EXISTS `tasks`;
DROP TABLE IF EXISTS `tags`;
DROP TABLE IF EXISTS `folders`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `statuses`;
DROP TABLE IF EXISTS `priorities`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `idUser` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`idUser`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `categories` (
  `idCategory` SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nameCategory` VARCHAR(80) NOT NULL,
  `idUser` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`idCategory`),
  UNIQUE KEY `user_category` (`idUser`, `nameCategory`),
  CONSTRAINT `categories_ibfk_user` FOREIGN KEY (`idUser`) REFERENCES `users` (`idUser`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `folders` (
  `idFolder` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nameFolder` VARCHAR(100) NOT NULL,
  `createdAt` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `idUser` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`idFolder`),
  KEY `idUser` (`idUser`),
  CONSTRAINT `folders_ibfk_1` FOREIGN KEY (`idUser`) REFERENCES `users` (`idUser`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `priorities` (
  `idPriority` TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `namePriority` VARCHAR(50) NOT NULL,
  `sortOrder` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`idPriority`),
  UNIQUE KEY `namePriority` (`namePriority`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `statuses` (
  `idStatus` TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nameStatus` VARCHAR(50) NOT NULL,
  `sortOrder` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`idStatus`),
  UNIQUE KEY `nameStatus` (`nameStatus`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tags` (
  `idTag` SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nameTag` VARCHAR(50) NOT NULL,
  `idUser` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`idTag`),
  UNIQUE KEY `user_tag` (`idUser`, `nameTag`),
  CONSTRAINT `tags_ibfk_user` FOREIGN KEY (`idUser`) REFERENCES `users` (`idUser`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tasks` (
  `idTask` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `titleTask` VARCHAR(120) NOT NULL,
  `descriptionTask` VARCHAR(500) DEFAULT NULL,
  `createdAt` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updatedAt` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `completedAt` DATETIME DEFAULT NULL,
  `dueDate` DATETIME DEFAULT NULL,
  `idUser` INT UNSIGNED NOT NULL,
  `idFolder` INT UNSIGNED DEFAULT NULL,
  `idCategory` SMALLINT UNSIGNED NOT NULL,
  `idStatus` TINYINT UNSIGNED NOT NULL,
  `idPriority` TINYINT UNSIGNED NOT NULL,
  PRIMARY KEY (`idTask`),
  KEY `idUser` (`idUser`),
  KEY `idFolder` (`idFolder`),
  KEY `idCategory` (`idCategory`),
  KEY `idStatus` (`idStatus`),
  KEY `idPriority` (`idPriority`),
  KEY `dueDate` (`dueDate`),
  CONSTRAINT `tasks_ibfk_user` FOREIGN KEY (`idUser`) REFERENCES `users` (`idUser`) ON DELETE CASCADE,
  CONSTRAINT `tasks_ibfk_folder` FOREIGN KEY (`idFolder`) REFERENCES `folders` (`idFolder`) ON DELETE SET NULL,
  CONSTRAINT `tasks_ibfk_category` FOREIGN KEY (`idCategory`) REFERENCES `categories` (`idCategory`) ON DELETE RESTRICT,
  CONSTRAINT `tasks_ibfk_status` FOREIGN KEY (`idStatus`) REFERENCES `statuses` (`idStatus`) ON DELETE RESTRICT,
  CONSTRAINT `tasks_ibfk_priority` FOREIGN KEY (`idPriority`) REFERENCES `priorities` (`idPriority`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Many-to-many: a task can have several tags, and a tag can label several tasks.
CREATE TABLE `tasks_tags` (
  `idTask` INT UNSIGNED NOT NULL,
  `idTag` SMALLINT UNSIGNED NOT NULL,
  PRIMARY KEY (`idTask`, `idTag`),
  KEY `idTag` (`idTag`),
  CONSTRAINT `tasks_tags_ibfk_1` FOREIGN KEY (`idTask`) REFERENCES `tasks` (`idTask`) ON DELETE CASCADE,
  CONSTRAINT `tasks_tags_ibfk_2` FOREIGN KEY (`idTag`) REFERENCES `tags` (`idTag`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`idUser`, `username`, `email`, `password`) VALUES
(1, 'student', 'student@example.com', '$2y$10$vW6/v9FBSEij.Ps78AC3EulW/T4PQIyeSMMutY/txIkliyfBzHeji');

INSERT INTO `categories` (`idCategory`, `nameCategory`, `idUser`) VALUES
(1, 'Studies', 1),
(2, 'Work', 1),
(3, 'Shopping', 1),
(4, 'Home', 1);

INSERT INTO `folders` (`idFolder`, `nameFolder`, `createdAt`, `idUser`) VALUES
(1, 'Semester 1', '2026-09-01 09:00:00', 1),
(2, 'Personal', '2026-09-01 09:00:00', 1),
(3, 'Internship', '2026-09-01 09:00:00', 1);

INSERT INTO `priorities` (`idPriority`, `namePriority`, `sortOrder`) VALUES
(1, 'Low', 1),
(2, 'Medium', 2),
(3, 'High', 3),
(4, 'Urgent', 4);

INSERT INTO `statuses` (`idStatus`, `nameStatus`, `sortOrder`) VALUES
(1, 'Pending', 1),
(2, 'In Progress', 2),
(3, 'Completed', 3),
(4, 'Cancelled', 4),
(5, 'Archived', 5);

INSERT INTO `tags` (`idTag`, `nameTag`, `idUser`) VALUES
(1, 'Exam', 1),
(2, 'Reading', 1),
(3, 'Meeting', 1),
(4, 'Urgent', 1),
(5, 'Errand', 1),
(6, 'Project', 1),
(7, 'Health', 1);

INSERT INTO `tasks`
(`idTask`, `titleTask`, `descriptionTask`, `createdAt`, `updatedAt`, `completedAt`, `dueDate`, `idUser`, `idFolder`, `idCategory`, `idStatus`, `idPriority`)
VALUES
(1, 'Revise SQL joins', 'Practice INNER JOIN and GROUP BY with the task schema.', '2026-09-04 10:00:00', '2026-09-12 18:20:00', '2026-09-12 18:20:00', '2026-09-12 18:00:00', 1, 1, 1, 3, 3),
(2, 'Submit database report', 'Upload the ER diagram and SQL export.', '2026-09-08 09:15:00', '2026-09-20 16:00:00', '2026-09-20 16:00:00', '2026-09-21 23:59:00', 1, 1, 1, 3, 4),
(3, 'Buy printer paper', 'A4 paper for printed summaries.', '2026-09-18 12:00:00', '2026-09-19 11:00:00', '2026-09-19 11:00:00', '2026-09-19 19:00:00', 1, 2, 3, 3, 1),
(4, 'Prepare PHP CRUD notes', 'Write examples of PDO prepared statements.', '2026-10-02 08:40:00', '2026-10-11 14:10:00', '2026-10-11 14:10:00', '2026-10-10 18:00:00', 1, 1, 1, 3, 3),
(5, 'Team meeting slides', 'Progress slides for the internship weekly.', '2026-10-06 09:00:00', '2026-10-08 17:30:00', '2026-10-08 17:30:00', '2026-10-08 10:00:00', 1, 3, 2, 3, 2),
(6, 'Clean the kitchen', 'Wipe counters and take out recycling.', '2026-10-14 19:00:00', '2026-10-15 20:00:00', '2026-10-15 20:00:00', '2026-10-15 21:00:00', 1, 2, 4, 3, 1),
(7, 'Read chapter on sessions', 'PHP session lifecycle and CSRF tokens.', '2026-11-01 10:00:00', '2026-11-09 13:00:00', '2026-11-09 13:00:00', '2026-11-08 18:00:00', 1, 1, 1, 3, 2),
(8, 'Grocery run', 'Milk, fruit, and rice.', '2026-11-03 17:00:00', '2026-11-03 19:10:00', '2026-11-03 19:10:00', '2026-11-03 20:00:00', 1, 2, 3, 3, 2),
(9, 'Fix dashboard query', 'Count tasks per status with LEFT JOIN.', '2026-11-12 11:20:00', '2026-11-18 16:45:00', '2026-11-18 16:45:00', '2026-11-17 18:00:00', 1, 3, 2, 3, 3),
(10, 'Pay electricity bill', 'Check the due date on the invoice.', '2026-11-20 09:00:00', '2026-11-22 12:00:00', '2026-11-22 12:00:00', '2026-11-25 18:00:00', 1, 2, 4, 3, 3),
(11, 'Draft technical report', 'Architecture, security, and original features.', '2026-12-01 10:00:00', '2026-12-10 15:00:00', '2026-12-10 15:00:00', '2026-12-12 18:00:00', 1, 1, 1, 3, 3),
(12, 'Mockup review', 'Check mobile layout of the task form.', '2026-12-03 14:00:00', '2026-12-05 11:00:00', '2026-12-05 11:00:00', '2026-12-05 17:00:00', 1, 3, 2, 3, 2),
(13, 'Finish Chart.js reports', 'Status, priority, category, and monthly charts.', '2026-12-08 09:30:00', '2026-12-18 16:20:00', NULL, '2026-12-20 18:00:00', 1, 1, 1, 2, 4),
(14, 'Deploy to remote host', 'Upload PHP files and import the SQL script.', '2026-12-10 10:00:00', '2026-12-21 09:00:00', NULL, '2026-12-23 18:00:00', 1, 3, 2, 2, 4),
(15, 'Buy USB drive', 'Backup of the project archive.', '2026-12-14 13:00:00', '2026-12-14 13:00:00', NULL, '2026-12-22 19:00:00', 1, 2, 3, 1, 2),
(16, 'Water the plants', 'Living room and balcony.', '2026-12-16 08:00:00', '2026-12-16 08:00:00', NULL, '2026-12-21 09:00:00', 1, 2, 4, 1, 1),
(17, 'Prepare oral defense', 'Explain many-to-many tags and PDO security.', '2026-12-17 11:00:00', '2026-12-19 18:00:00', NULL, '2026-12-28 10:00:00', 1, 1, 1, 2, 3),
(18, 'Archive old internship notes', 'Move completed internship tasks out of the active list.', '2026-12-18 15:00:00', '2026-12-18 15:00:00', NULL, '2026-12-30 18:00:00', 1, 3, 2, 1, 1),
(19, 'Cancelled cinema outing', 'Plan changed after the exam timetable.', '2026-12-04 18:00:00', '2026-12-06 12:00:00', NULL, '2026-12-07 20:00:00', 1, 2, 4, 4, 1),
(20, 'Old shopping list', 'Already purchased items from November.', '2026-11-08 10:00:00', '2026-11-10 10:00:00', '2026-11-09 17:00:00', '2026-11-09 18:00:00', 1, 2, 3, 5, 1),
(21, 'Write unit checks', 'Manually test create, edit, filter, and status update.', '2026-12-19 09:00:00', '2026-12-19 09:00:00', NULL, '2026-12-24 18:00:00', 1, 1, 1, 1, 3),
(22, 'Call the landlord', 'Ask about the heating repair.', '2026-12-20 12:00:00', '2026-12-20 12:00:00', NULL, NULL, 1, 2, 4, 1, 2);

INSERT INTO `tasks_tags` (`idTask`, `idTag`) VALUES
(1, 2),
(2, 1),
(2, 6),
(4, 2),
(5, 3),
(7, 2),
(8, 5),
(9, 6),
(11, 6),
(13, 6),
(13, 4),
(14, 4),
(14, 6),
(15, 5),
(17, 1),
(17, 6),
(21, 6),
(16, 7);

SET FOREIGN_KEY_CHECKS = 1;
