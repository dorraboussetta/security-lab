-- Security Lab | MySQL schema
-- Import locally in phpMyAdmin. No real data or pre-created accounts.
-- The users table follows Partie 2.1; bio is the approved Edit Profile extension.
CREATE DATABASE IF NOT EXISTS `security_lab`
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `security_lab`;

CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `bio` TEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
