-- Database: infosec_lab
CREATE DATABASE IF NOT EXISTS `infosec_lab`;
USE `infosec_lab`;

CREATE TABLE IF NOT EXISTS `students` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` varchar(50) DEFAULT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `email` text DEFAULT NULL,
  `course` varchar(100) DEFAULT NULL,
  `course_description` varchar(255) DEFAULT NULL,
  `phone` varchar(20) NOT NULL,
  `guardian_name_enc` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- For existing DBs, ensure encrypted attribute exists.
ALTER TABLE `students`
  ADD COLUMN IF NOT EXISTS `guardian_name_enc` text NOT NULL;
