-- ============================================================
-- CS301 Final Project - database.sql (final submission)
-- Project: IT Help Desk Ticket System
-- Author:  Roy Mazumder
-- Database: helpdesk_db
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `helpdesk_db`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `helpdesk_db`;

-- Drop in child-to-parent order so re-importing works cleanly
DROP TABLE IF EXISTS `ticket_comments`;
DROP TABLE IF EXISTS `tickets`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `users`;

-- ------------------------------------------------------------
-- Table: users  (people who submit or work on tickets)
-- ------------------------------------------------------------
CREATE TABLE `users` (
  `user_id`       INT(11)      NOT NULL AUTO_INCREMENT,
  `first_name`    VARCHAR(50)  NOT NULL,
  `last_name`     VARCHAR(50)  NOT NULL,
  `email`         VARCHAR(100) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role`          ENUM('user','technician','admin') NOT NULL DEFAULT 'user',
  `created_at`    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Table: categories  (type of IT problem)
-- ------------------------------------------------------------
CREATE TABLE `categories` (
  `category_id`   INT(11)      NOT NULL AUTO_INCREMENT,
  `category_name` VARCHAR(50)  NOT NULL,
  `description`   VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`category_id`),
  UNIQUE KEY `uq_categories_name` (`category_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Table: tickets  (support requests)
-- ------------------------------------------------------------
CREATE TABLE `tickets` (
  `ticket_id`      INT(11)      NOT NULL AUTO_INCREMENT,
  `user_id`        INT(11)      NOT NULL,          -- who submitted it
  `assigned_to`    INT(11)      DEFAULT NULL,      -- technician working it
  `category_id`    INT(11)      NOT NULL,
  `title`          VARCHAR(150) NOT NULL,
  `description`    TEXT         NOT NULL,
  `priority`       ENUM('Low','Medium','High','Urgent') NOT NULL DEFAULT 'Medium',
  `status`         ENUM('Open','In Progress','Resolved','Closed') NOT NULL DEFAULT 'Open',
  `attachment`     VARCHAR(255) DEFAULT NULL,       -- screenshot file name in uploads/
  `created_at`     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`ticket_id`),
  KEY `idx_tickets_user` (`user_id`),
  KEY `idx_tickets_assigned` (`assigned_to`),
  KEY `idx_tickets_category` (`category_id`),
  CONSTRAINT `fk_tickets_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_tickets_assigned`
    FOREIGN KEY (`assigned_to`) REFERENCES `users` (`user_id`)
    ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_tickets_category`
    FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Table: ticket_comments  (updates/replies on a ticket)
-- ------------------------------------------------------------
CREATE TABLE `ticket_comments` (
  `comment_id`   INT(11)  NOT NULL AUTO_INCREMENT,
  `ticket_id`    INT(11)  NOT NULL,
  `user_id`      INT(11)  NOT NULL,
  `comment_text` TEXT     NOT NULL,
  `created_at`   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`comment_id`),
  KEY `idx_comments_ticket` (`ticket_id`),
  KEY `idx_comments_user` (`user_id`),
  CONSTRAINT `fk_comments_ticket`
    FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`ticket_id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_comments_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Sample records
-- password_hash values were made with PHP's password_hash().
--   roymazumder4@gmail.com (admin)       password: password
-- Every other sample account's password is:  pa55word
--   admin@helpdesk.test    (admin)
--   mlopez@helpdesk.test   (technician)
--   jcarter@helpdesk.test  (technician)
--   pshah@helpdesk.test    (user)
--   kobrien@helpdesk.test  (user)
-- ============================================================

INSERT INTO `users` (`user_id`, `first_name`, `last_name`, `email`, `password_hash`, `role`) VALUES
(1, 'Admin',  'User',     'admin@helpdesk.test',   '$2y$10$tSIlS.KWC.Pxtv/kxJY7OutZXOQlxUKrjYs0wWgMgCo21oK3nV7V.', 'admin'),
(2, 'Maria',  'Lopez',    'mlopez@helpdesk.test',  '$2y$10$xC3b50pYqBQLYdNc2p5G5.20b.FpA9GZ5.JPvq/SNcQsFdA8ShGFe', 'technician'),
(3, 'James',  'Carter',   'jcarter@helpdesk.test', '$2y$10$2CwWA/F0Tnp37nfYDxz8Guwwl636ZQEM74kg5HBZc3Rm0RPrB0lLm', 'technician'),
(4, 'Priya',  'Shah',     'pshah@helpdesk.test',   '$2y$10$EHZKdfdSdxJdXNUjfVeUhOHcHw.6DTKX3cJnVGL0iCi4c.B9jvzQG', 'user'),
(5, 'Kevin',  'O''Brien', 'kobrien@helpdesk.test', '$2y$10$i41lgeonR6r8FVEb8cOK8e8YWidwPUZpdXnoXT1jcvtHpyP9macK2', 'user'),
(6, 'Roy',    'Mazumder', 'roymazumder4@gmail.com', '$2y$10$K8QffnB4SFC/0O3Pn0nZ0eLL8kfd8tarjccU04YZCQW2/Ae2WMx4i', 'admin');

INSERT INTO `categories` (`category_id`, `category_name`, `description`) VALUES
(1, 'Hardware', 'Laptops, desktops, printers, peripherals'),
(2, 'Software', 'Application installs, errors and licensing'),
(3, 'Network',  'Wi-Fi, VPN and internet connectivity'),
(4, 'Account',  'Password resets, login and access requests');

INSERT INTO `tickets` (`ticket_id`, `user_id`, `assigned_to`, `category_id`, `title`, `description`, `priority`, `status`) VALUES
(1, 4, 2,    3, 'Cannot connect to campus Wi-Fi', 'Laptop shows "connected, no internet" in the library since this morning.', 'High',   'In Progress'),
(2, 5, NULL, 4, 'Password reset needed',          'Locked out of student portal after too many login attempts.',              'Urgent', 'Open'),
(3, 4, 3,    1, 'Printer jamming in Room 204',    'The HP printer jams on every double-sided print job.',                     'Medium', 'Resolved'),
(4, 5, 2,    2, 'Need Microsoft Office installed','New lab computer is missing Word and Excel.',                              'Low',    'Closed');

INSERT INTO `ticket_comments` (`comment_id`, `ticket_id`, `user_id`, `comment_text`) VALUES
(1, 1, 2, 'Checked the access point in the library. Restarting it now.'),
(2, 1, 4, 'Still not working after the restart.'),
(3, 3, 3, 'Cleared paper path and replaced the duplex roller. Printing normally.'),
(4, 4, 2, 'Office installed and activated on the lab machine.');

-- ============================================================
-- Database user for the PHP site (see model/database.php)
-- Privileges are granted per table so the site can only
-- read and write the help desk tables.
-- ============================================================
CREATE USER IF NOT EXISTS 'helpdesk_user'@'localhost' IDENTIFIED BY 'pa55word';
GRANT SELECT, INSERT, UPDATE, DELETE ON `helpdesk_db`.`users`           TO 'helpdesk_user'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON `helpdesk_db`.`categories`      TO 'helpdesk_user'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON `helpdesk_db`.`tickets`         TO 'helpdesk_user'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON `helpdesk_db`.`ticket_comments` TO 'helpdesk_user'@'localhost';
