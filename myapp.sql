-- Complete database for the Core PHP PDO Start project.
-- Import it in phpMyAdmin: open the Import tab, choose this file and click Import.
-- Safe to import more than once: it never deletes existing data.
-- This file is public on GitHub, so keep only sample data in it.

-- 1. Create the database and select it.
CREATE DATABASE IF NOT EXISTS `myapp`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `myapp`;

-- 2. The posts table.
CREATE TABLE IF NOT EXISTS `posts` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. The users table. "admin" is 0 for a normal user and 1 for an admin.
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `admin` tinyint(2) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8;

-- 4. The posts. IGNORE skips a post if its id is already there.
INSERT IGNORE INTO `posts` (`id`, `title`) VALUES
  (1, 'First Post'),
  (2, 'Second Post');
