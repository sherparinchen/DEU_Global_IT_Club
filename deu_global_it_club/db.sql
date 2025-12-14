-- =====================================
-- DEU Global IT Club - FINAL SQL DUMP
-- Compatible with MariaDB 10.4 / PHP 8.2
-- =====================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

-- =====================================
-- Create database
-- =====================================
CREATE DATABASE IF NOT EXISTS `deu_global_it_club`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `deu_global_it_club`;

-- =====================================
-- EVENTS
-- =====================================
CREATE TABLE IF NOT EXISTS `events` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `date` date NOT NULL,
  `image` varchar(255) DEFAULT 'placeholder.png',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

INSERT INTO `events` (`id`, `title`, `description`, `date`, `image`, `created_at`) VALUES
(13, 'Programming Competition',
'Intelligence Computing Department Hosts Programming Competition on November 7, 2025',
'2025-11-01',
'1765707280_UOSZCHTUPKUFwVFwzvEebNISiQ.jpg',
'2025-12-14 10:14:40')
ON DUPLICATE KEY UPDATE
title=VALUES(title), description=VALUES(description),
date=VALUES(date), image=VALUES(image);

-- =====================================
-- FORUM POSTS
-- =====================================
CREATE TABLE IF NOT EXISTS `forum_posts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `author_name` varchar(100) DEFAULT NULL,
  `is_anonymous` tinyint(1) DEFAULT 0,
  `avatar` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `views` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

INSERT INTO `forum_posts` VALUES
(2,'How to fix a index?','So my code is running into error','Rinchen',0,
'b59d4da5865c41c5c98752b0dacf8c15.png',
'90b4a837f6c8d640ef509c814f6fa9ad.jpg','approved',9,'2025-12-14 12:23:05'),
(3,'ok','ok','',0,NULL,NULL,'approved',9,'2025-12-14 12:36:57'),
(4,'What is Life?','Life is a long conversation...','Mashruf',0,
'f70bdd2231e70d382aaa42864184df23.png',
'80a981f4791728f833b25992d604c5a7.png','approved',12,'2025-12-14 12:47:20'),
(5,'What is 2+2?','I am bad at maths.','',0,
'932f7b42bdacf8284d4f2f7da3aeb18d.png',NULL,'approved',3,'2025-12-14 13:11:55')
ON DUPLICATE KEY UPDATE title=VALUES(title);

-- =====================================
-- FORUM COMMENTS (REPLY SUPPORT)
-- =====================================
CREATE TABLE IF NOT EXISTS `forum_comments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `post_id` int(11) NOT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `content` text NOT NULL,
  `author_name` varchar(100) DEFAULT NULL,
  `is_anonymous` tinyint(1) DEFAULT 0,
  `avatar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_post_parent` (`post_id`,`parent_id`),
  CONSTRAINT `fk_comment_post`
    FOREIGN KEY (`post_id`)
    REFERENCES `forum_posts` (`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO `forum_comments` VALUES
(6,3,5,'ok','',0,NULL,'2025-12-14 12:38:02'),
(7,2,NULL,'good job','',0,NULL,'2025-12-14 12:43:28'),
(8,2,7,'yes','haha',0,NULL,'2025-12-14 12:43:46'),
(9,4,NULL,'okay','',0,NULL,'2025-12-14 13:24:40')
ON DUPLICATE KEY UPDATE content=VALUES(content);

-- =====================================
-- GALLERY
-- =====================================
CREATE TABLE IF NOT EXISTS `gallery` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

INSERT INTO `gallery` VALUES
(2,'DEU First Event','Beda Joshi gave announcement',
'1765125225_background_login.jpg','2025-12-07 16:33:45')
ON DUPLICATE KEY UPDATE title=VALUES(title);

-- =====================================
-- MEMBERS
-- =====================================
CREATE TABLE IF NOT EXISTS `members` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT 'placeholder.png',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

INSERT INTO `members` VALUES
(11,'Rinchen Sherpa','Executive Member','1765122560_rinchen.png'),
(12,'Tanvir Faisal','Executive Member','1765122667_Screenshot 2025-12-08 005032.png'),
(13,'Beda Joshi','Executive Member','1765122738_Screenshot 2025-12-08 005154.png'),
(14,'Mehedi Aashik','President',
'1765122751_480863454_1148966136686710_7619553100348768165_n.jpg')
ON DUPLICATE KEY UPDATE name=VALUES(name);

-- =====================================
-- MESSAGES
-- =====================================
CREATE TABLE IF NOT EXISTS `messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

INSERT INTO `messages` VALUES
(1,'rinchen','sherparinchen78@gmail.com','hi','2025-12-06 23:48:22'),
(2,'Visitor','visitor@example.com','Hello, I want to know about membership.','2025-12-07 00:16:36'),
(4,'Beda Joshi','bedajoshi@gmail.com','Hi, I want to join your club','2025-12-07 16:41:05')
ON DUPLICATE KEY UPDATE message=VALUES(message);

-- =====================================
-- USERS
-- =====================================
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','member') DEFAULT 'member',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

INSERT INTO `users` VALUES
(1,'deu',
'$2y$10$WQdX8BMCg3qK8n4z35lm8.scPoxhF79uO3YGcvvdsn7h//ansoRkW',
'admin','2025-12-06 23:35:15')
ON DUPLICATE KEY UPDATE password=VALUES(password);

COMMIT;
