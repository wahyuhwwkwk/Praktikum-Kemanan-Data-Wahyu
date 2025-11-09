-- sql/security_lab.sql
-- MySQL / MariaDB dump for security_lab (optional)
CREATE DATABASE IF NOT EXISTS `security_lab` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `security_lab`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(100) UNIQUE,
  `password` VARCHAR(255),
  `role` VARCHAR(50)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS `items` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `module` VARCHAR(100),
  `title` TEXT,
  `content` TEXT,
  `owner_id` INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT INTO `users` (username,password,role) VALUES ('admin','admin123','admin'),('alice','alice123','user'),('bob','bob123','user');
INSERT INTO `items` (module,title,content,owner_id) VALUES
('sql_injection','Example Query 1','Sample content for SQLi',1),
('xss','Comment Example','<script>alert("xss")</script>',2),
('file_upload','Uploaded doc','Sample file reference',2),
('broken_access_control','Private note of Bob','Secret note',3);
