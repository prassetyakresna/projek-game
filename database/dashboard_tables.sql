-- Dashboard Tables for Admin Statistics
-- Run this SQL if tables don't exist yet

-- Activity Logs Table
CREATE TABLE IF NOT EXISTS `activity_logs` (
  `activity_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`activity_id`),
  KEY `user_id` (`user_id`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- System Stats Table
CREATE TABLE IF NOT EXISTS `system_stats` (
  `stat_id` int(11) NOT NULL AUTO_INCREMENT,
  `stat_date` date NOT NULL,
  `active_users` int(11) DEFAULT 0,
  `new_users` int(11) DEFAULT 0,
  `total_sessions` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`stat_id`),
  UNIQUE KEY `stat_date` (`stat_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Games Table (if not exists)
CREATE TABLE IF NOT EXISTS `games` (
  `game_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text,
  `play_count` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`game_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Game Sessions Table
CREATE TABLE IF NOT EXISTS `game_sessions` (
  `session_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `game_id` int(11) NOT NULL,
  `score` int(11) DEFAULT NULL,
  `play_duration` int(11) DEFAULT NULL COMMENT 'in seconds',
  `completed` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`session_id`),
  KEY `user_id` (`user_id`),
  KEY `game_id` (`game_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Achievements Table
CREATE TABLE IF NOT EXISTS `achievements` (
  `achievement_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text,
  `icon` varchar(255) DEFAULT NULL,
  `points` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`achievement_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- User Achievements Table
CREATE TABLE IF NOT EXISTS `user_achievements` (
  `user_achievement_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `achievement_id` int(11) NOT NULL,
  `unlocked_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_achievement_id`),
  UNIQUE KEY `user_achievement` (`user_id`, `achievement_id`),
  KEY `achievement_id` (`achievement_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Provinces Table
CREATE TABLE IF NOT EXISTS `provinces` (
  `province_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `capital` varchar(100) DEFAULT NULL,
  `description` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`province_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Province Learning Table
CREATE TABLE IF NOT EXISTS `province_learning` (
  `learning_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `province_id` int(11) NOT NULL,
  `learned_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`learning_id`),
  KEY `user_id` (`user_id`),
  KEY `province_id` (`province_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Feedback Table
CREATE TABLE IF NOT EXISTS `feedback` (
  `feedback_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` >= 1 AND `rating` <= 5),
  `message` text,
  `is_reviewed` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`feedback_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Reports Table
CREATE TABLE IF NOT EXISTS `reports` (
  `report_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `report_type` enum('bug','content','user','game','other') DEFAULT 'other',
  `subject` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `priority` enum('low','medium','high','critical') DEFAULT 'medium',
  `status` enum('pending','in_progress','resolved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`report_id`),
  KEY `user_id` (`user_id`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Users Table (if not exists)
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `level` int(11) DEFAULT 1,
  `total_exp` int(11) DEFAULT 0,
  `total_coins` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dashboard View
CREATE OR REPLACE VIEW `v_admin_dashboard` AS
SELECT 
    (SELECT COUNT(*) FROM users WHERE is_active = 1) as total_users,
    (SELECT COUNT(*) FROM users WHERE DATE(created_at) = CURDATE()) as new_users_today,
    (SELECT COUNT(*) FROM games WHERE is_active = 1) as total_games,
    (SELECT COUNT(*) FROM game_sessions WHERE DATE(created_at) = CURDATE()) as games_played_today,
    38 as total_provinces,
    (SELECT COUNT(*) FROM achievements) as total_achievements,
    (SELECT COALESCE(AVG(rating), 0) FROM feedback WHERE rating IS NOT NULL) as avg_feedback_rating,
    (SELECT COUNT(*) FROM feedback WHERE is_reviewed = 0) as unreviewed_feedback,
    (SELECT COUNT(*) FROM reports WHERE status = 'pending') as pending_reports;

-- Insert sample data for testing (optional)
-- You can remove this section if you already have data

-- Sample Games
INSERT IGNORE INTO `games` (`game_id`, `name`, `description`, `play_count`) VALUES
(1, 'Quick Quiz', 'Kuis cepat tentang provinsi Indonesia', 1250),
(2, 'Memory Match', 'Permainan mencocokkan kartu provinsi', 980),
(3, 'Province Puzzle', 'Teka-teki peta provinsi', 750),
(4, 'Speed Type', 'Ketik nama provinsi dengan cepat', 620),
(5, 'Word Scramble', 'Susun huruf nama provinsi', 890),
(6, 'Speed Match', 'Cocokkan provinsi dengan ibukota', 540);

-- Sample Achievements
INSERT IGNORE INTO `achievements` (`achievement_id`, `name`, `description`, `points`) VALUES
(1, 'Pemula', 'Selesaikan game pertama', 10),
(2, 'Penjelajah', 'Pelajari 10 provinsi', 25),
(3, 'Master Provinsi', 'Pelajari semua provinsi', 100),
(4, 'Kolektor', 'Dapatkan 5 achievement', 50),
(5, 'Juara Quiz', 'Skor sempurna di Quick Quiz', 75),
(6, 'Cepat Kilat', 'Selesaikan Speed Type dalam 30 detik', 60),
(7, 'Ahli Geografi', 'Skor 1000+ di Province Puzzle', 80),
(8, 'Dedikasi', 'Login 7 hari berturut-turut', 40);

-- Sample System Stats (last 7 days)
INSERT IGNORE INTO `system_stats` (`stat_date`, `active_users`, `new_users`) VALUES
(DATE_SUB(CURDATE(), INTERVAL 6 DAY), 45, 8),
(DATE_SUB(CURDATE(), INTERVAL 5 DAY), 52, 12),
(DATE_SUB(CURDATE(), INTERVAL 4 DAY), 48, 6),
(DATE_SUB(CURDATE(), INTERVAL 3 DAY), 61, 15),
(DATE_SUB(CURDATE(), INTERVAL 2 DAY), 58, 9),
(DATE_SUB(CURDATE(), INTERVAL 1 DAY), 67, 18),
(CURDATE(), 72, 14);
