-- ============================================
-- DATABASE PROJEK GAME EDUKASI PROVINSI INDONESIA
-- ============================================

-- Buat database
CREATE DATABASE IF NOT EXISTS projek_game CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE projek_game;

-- ============================================
-- TABEL USER MANAGEMENT
-- ============================================

-- Tabel Users (untuk siswa/pengguna umum)
CREATE TABLE users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    avatar VARCHAR(255) DEFAULT 'default-avatar.png',
    level INT DEFAULT 1,
    total_exp INT DEFAULT 0,
    total_coins INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    is_active BOOLEAN DEFAULT TRUE,
    INDEX idx_username (username),
    INDEX idx_email (email)
) ENGINE=InnoDB;

-- Tabel Admin
CREATE TABLE admins (
    admin_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('super_admin', 'admin', 'moderator') DEFAULT 'admin',
    avatar VARCHAR(255) DEFAULT 'default-admin.png',
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_by INT,
    INDEX idx_username (username),
    INDEX idx_role (role)
) ENGINE=InnoDB;

-- Tabel Admin Permissions
CREATE TABLE admin_permissions (
    permission_id INT PRIMARY KEY AUTO_INCREMENT,
    role ENUM('super_admin', 'admin', 'moderator') NOT NULL,
    module VARCHAR(50) NOT NULL,
    can_view BOOLEAN DEFAULT FALSE,
    can_create BOOLEAN DEFAULT FALSE,
    can_edit BOOLEAN DEFAULT FALSE,
    can_delete BOOLEAN DEFAULT FALSE,
    UNIQUE KEY unique_role_module (role, module),
    INDEX idx_role (role)
) ENGINE=InnoDB;

-- Tabel Admin Sessions
CREATE TABLE admin_sessions (
    session_id INT PRIMARY KEY AUTO_INCREMENT,
    admin_id INT NOT NULL,
    session_token VARCHAR(255) UNIQUE NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    expires_at TIMESTAMP NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES admins(admin_id) ON DELETE CASCADE,
    INDEX idx_admin (admin_id),
    INDEX idx_token (session_token)
) ENGINE=InnoDB;

-- ============================================
-- TABEL PROVINSI
-- ============================================

CREATE TABLE provinces (
    province_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL UNIQUE,
    capital VARCHAR(100) NOT NULL,
    population VARCHAR(50),
    area VARCHAR(50),
    description TEXT,
    image_url VARCHAR(255),
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    region ENUM('Sumatera', 'Jawa', 'Kalimantan', 'Sulawesi', 'Maluku', 'Nusa Tenggara', 'Papua') NOT NULL,
    established_date DATE,
    timezone VARCHAR(10),
    postal_code_prefix VARCHAR(5),
    vehicle_code VARCHAR(5),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_name (name),
    INDEX idx_region (region)
) ENGINE=InnoDB;

-- Tabel Detail Provinsi (informasi tambahan)
CREATE TABLE province_details (
    detail_id INT PRIMARY KEY AUTO_INCREMENT,
    province_id INT NOT NULL,
    governor VARCHAR(100),
    vice_governor VARCHAR(100),
    gdp VARCHAR(50),
    gdp_per_capita VARCHAR(50),
    hdi_score DECIMAL(4, 3),
    poverty_rate DECIMAL(5, 2),
    unemployment_rate DECIMAL(5, 2),
    literacy_rate DECIMAL(5, 2),
    life_expectancy DECIMAL(5, 2),
    official_website VARCHAR(255),
    FOREIGN KEY (province_id) REFERENCES provinces(province_id) ON DELETE CASCADE,
    INDEX idx_province (province_id)
) ENGINE=InnoDB;

-- Tabel Suku Bangsa per Provinsi
CREATE TABLE ethnic_groups (
    ethnic_id INT PRIMARY KEY AUTO_INCREMENT,
    province_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    population_percentage DECIMAL(5, 2),
    description TEXT,
    language VARCHAR(100),
    FOREIGN KEY (province_id) REFERENCES provinces(province_id) ON DELETE CASCADE,
    INDEX idx_province (province_id)
) ENGINE=InnoDB;

-- Tabel Budaya & Tradisi
CREATE TABLE cultures (
    culture_id INT PRIMARY KEY AUTO_INCREMENT,
    province_id INT NOT NULL,
    category ENUM('tarian', 'musik', 'pakaian_adat', 'rumah_adat', 'upacara_adat', 'kuliner', 'kerajinan') NOT NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    image_url VARCHAR(255),
    FOREIGN KEY (province_id) REFERENCES provinces(province_id) ON DELETE CASCADE,
    INDEX idx_province (province_id),
    INDEX idx_category (category)
) ENGINE=InnoDB;

-- Tabel Wisata
CREATE TABLE tourist_destinations (
    destination_id INT PRIMARY KEY AUTO_INCREMENT,
    province_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    category ENUM('alam', 'budaya', 'sejarah', 'religi', 'kuliner', 'belanja') NOT NULL,
    description TEXT,
    address TEXT,
    image_url VARCHAR(255),
    rating DECIMAL(3, 2) DEFAULT 0.00,
    FOREIGN KEY (province_id) REFERENCES provinces(province_id) ON DELETE CASCADE,
    INDEX idx_province (province_id),
    INDEX idx_category (category)
) ENGINE=InnoDB;

-- Tabel Ekonomi & Sumber Daya
CREATE TABLE economic_resources (
    resource_id INT PRIMARY KEY AUTO_INCREMENT,
    province_id INT NOT NULL,
    category ENUM('pertanian', 'perkebunan', 'perikanan', 'pertambangan', 'industri', 'jasa', 'pariwisata') NOT NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    production_value VARCHAR(100),
    FOREIGN KEY (province_id) REFERENCES provinces(province_id) ON DELETE CASCADE,
    INDEX idx_province (province_id),
    INDEX idx_category (category)
) ENGINE=InnoDB;

-- ============================================
-- TABEL MATERI PEMBELAJARAN
-- ============================================

CREATE TABLE learning_materials (
    material_id INT PRIMARY KEY AUTO_INCREMENT,
    category ENUM('geografis', 'demografi', 'ekonomi', 'budaya') NOT NULL,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    icon VARCHAR(50),
    order_number INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_category (category)
) ENGINE=InnoDB;

-- Tabel Sub Materi
CREATE TABLE material_sections (
    section_id INT PRIMARY KEY AUTO_INCREMENT,
    material_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    order_number INT DEFAULT 0,
    FOREIGN KEY (material_id) REFERENCES learning_materials(material_id) ON DELETE CASCADE,
    INDEX idx_material (material_id)
) ENGINE=InnoDB;

-- ============================================
-- TABEL KOMPETENSI
-- ============================================

CREATE TABLE competencies (
    competency_id INT PRIMARY KEY AUTO_INCREMENT,
    type ENUM('standar_kompetensi', 'kompetensi_dasar', 'indikator', 'tujuan_pembelajaran') NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    order_number INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_type (type)
) ENGINE=InnoDB;

-- Tabel Detail Kompetensi
CREATE TABLE competency_details (
    detail_id INT PRIMARY KEY AUTO_INCREMENT,
    competency_id INT NOT NULL,
    sub_title VARCHAR(255),
    content TEXT NOT NULL,
    order_number INT DEFAULT 0,
    FOREIGN KEY (competency_id) REFERENCES competencies(competency_id) ON DELETE CASCADE,
    INDEX idx_competency (competency_id)
) ENGINE=InnoDB;

-- ============================================
-- TABEL GAMES
-- ============================================

CREATE TABLE games (
    game_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    difficulty ENUM('mudah', 'sedang', 'sulit') DEFAULT 'sedang',
    category VARCHAR(50),
    icon VARCHAR(50),
    folder_path VARCHAR(255),
    min_score INT DEFAULT 0,
    max_score INT DEFAULT 100,
    time_limit INT DEFAULT 0,
    exp_reward INT DEFAULT 10,
    coin_reward INT DEFAULT 5,
    is_active BOOLEAN DEFAULT TRUE,
    play_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_slug (slug),
    INDEX idx_difficulty (difficulty)
) ENGINE=InnoDB;

-- Tabel Soal Kuis
CREATE TABLE quiz_questions (
    question_id INT PRIMARY KEY AUTO_INCREMENT,
    game_id INT,
    province_id INT,
    question_text TEXT NOT NULL,
    question_type ENUM('multiple_choice', 'true_false', 'matching', 'fill_blank') DEFAULT 'multiple_choice',
    difficulty ENUM('mudah', 'sedang', 'sulit') DEFAULT 'sedang',
    points INT DEFAULT 10,
    time_limit INT DEFAULT 30,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (game_id) REFERENCES games(game_id) ON DELETE SET NULL,
    FOREIGN KEY (province_id) REFERENCES provinces(province_id) ON DELETE SET NULL,
    INDEX idx_game (game_id),
    INDEX idx_province (province_id),
    INDEX idx_difficulty (difficulty)
) ENGINE=InnoDB;

-- Tabel Jawaban Kuis
CREATE TABLE quiz_answers (
    answer_id INT PRIMARY KEY AUTO_INCREMENT,
    question_id INT NOT NULL,
    answer_text TEXT NOT NULL,
    is_correct BOOLEAN DEFAULT FALSE,
    order_number INT DEFAULT 0,
    FOREIGN KEY (question_id) REFERENCES quiz_questions(question_id) ON DELETE CASCADE,
    INDEX idx_question (question_id)
) ENGINE=InnoDB;

-- ============================================
-- TABEL PROGRESS & ACHIEVEMENT
-- ============================================

-- Tabel Progress User
CREATE TABLE user_progress (
    progress_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    province_id INT,
    material_id INT,
    completion_percentage INT DEFAULT 0,
    last_accessed TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (province_id) REFERENCES provinces(province_id) ON DELETE SET NULL,
    FOREIGN KEY (material_id) REFERENCES learning_materials(material_id) ON DELETE SET NULL,
    INDEX idx_user (user_id),
    INDEX idx_province (province_id)
) ENGINE=InnoDB;

-- Tabel Game Sessions
CREATE TABLE game_sessions (
    session_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    game_id INT NOT NULL,
    score INT DEFAULT 0,
    time_taken INT DEFAULT 0,
    exp_earned INT DEFAULT 0,
    coins_earned INT DEFAULT 0,
    completed BOOLEAN DEFAULT FALSE,
    played_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (game_id) REFERENCES games(game_id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_game (game_id),
    INDEX idx_played_at (played_at)
) ENGINE=InnoDB;

-- Tabel Achievements
CREATE TABLE achievements (
    achievement_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    icon VARCHAR(255),
    category ENUM('game', 'learning', 'exploration', 'social', 'special') DEFAULT 'game',
    requirement_type VARCHAR(50),
    requirement_value INT,
    exp_reward INT DEFAULT 0,
    coin_reward INT DEFAULT 0,
    badge_color VARCHAR(20),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_category (category)
) ENGINE=InnoDB;

-- Tabel User Achievements
CREATE TABLE user_achievements (
    user_achievement_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    achievement_id INT NOT NULL,
    unlocked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (achievement_id) REFERENCES achievements(achievement_id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_achievement (user_id, achievement_id),
    INDEX idx_user (user_id),
    INDEX idx_achievement (achievement_id)
) ENGINE=InnoDB;

-- Tabel Leaderboard
CREATE TABLE leaderboard (
    rank_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    total_score INT DEFAULT 0,
    total_games_played INT DEFAULT 0,
    average_score DECIMAL(5, 2) DEFAULT 0.00,
    rank_position INT,
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_rank (user_id),
    INDEX idx_total_score (total_score DESC),
    INDEX idx_rank (rank_position)
) ENGINE=InnoDB;

-- ============================================
-- TABEL SISTEM & LOGS
-- ============================================

-- Tabel Activity Logs
CREATE TABLE activity_logs (
    log_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    admin_id INT,
    action VARCHAR(100) NOT NULL,
    description TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL,
    FOREIGN KEY (admin_id) REFERENCES admins(admin_id) ON DELETE SET NULL,
    INDEX idx_user (user_id),
    INDEX idx_admin (admin_id),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB;

-- Tabel Settings
CREATE TABLE settings (
    setting_id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    description TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_key (setting_key)
) ENGINE=InnoDB;

-- Tabel Notifications
CREATE TABLE notifications (
    notification_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('info', 'success', 'warning', 'achievement') DEFAULT 'info',
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_is_read (is_read)
) ENGINE=InnoDB;

-- Tabel Content Management
CREATE TABLE content_pages (
    page_id INT PRIMARY KEY AUTO_INCREMENT,
    slug VARCHAR(100) UNIQUE NOT NULL,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    meta_description TEXT,
    is_published BOOLEAN DEFAULT FALSE,
    created_by INT,
    updated_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES admins(admin_id) ON DELETE SET NULL,
    FOREIGN KEY (updated_by) REFERENCES admins(admin_id) ON DELETE SET NULL,
    INDEX idx_slug (slug)
) ENGINE=InnoDB;

-- Tabel Announcements
CREATE TABLE announcements (
    announcement_id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    type ENUM('info', 'warning', 'success', 'danger') DEFAULT 'info',
    is_active BOOLEAN DEFAULT TRUE,
    start_date TIMESTAMP NULL,
    end_date TIMESTAMP NULL,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES admins(admin_id) ON DELETE SET NULL,
    INDEX idx_active (is_active),
    INDEX idx_dates (start_date, end_date)
) ENGINE=InnoDB;

-- Tabel Reports
CREATE TABLE reports (
    report_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    report_type ENUM('bug', 'content', 'user', 'game', 'other') NOT NULL,
    subject VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    status ENUM('pending', 'in_progress', 'resolved', 'rejected') DEFAULT 'pending',
    priority ENUM('low', 'medium', 'high', 'critical') DEFAULT 'medium',
    assigned_to INT,
    resolved_by INT,
    resolved_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL,
    FOREIGN KEY (assigned_to) REFERENCES admins(admin_id) ON DELETE SET NULL,
    FOREIGN KEY (resolved_by) REFERENCES admins(admin_id) ON DELETE SET NULL,
    INDEX idx_status (status),
    INDEX idx_priority (priority)
) ENGINE=InnoDB;

-- Tabel Feedback
CREATE TABLE feedback (
    feedback_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    game_id INT,
    rating INT CHECK (rating BETWEEN 1 AND 5),
    comment TEXT,
    is_reviewed BOOLEAN DEFAULT FALSE,
    reviewed_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL,
    FOREIGN KEY (game_id) REFERENCES games(game_id) ON DELETE SET NULL,
    FOREIGN KEY (reviewed_by) REFERENCES admins(admin_id) ON DELETE SET NULL,
    INDEX idx_game (game_id),
    INDEX idx_rating (rating)
) ENGINE=InnoDB;

-- Tabel Backup Logs
CREATE TABLE backup_logs (
    backup_id INT PRIMARY KEY AUTO_INCREMENT,
    backup_type ENUM('full', 'partial', 'auto') NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    file_size VARCHAR(50),
    status ENUM('success', 'failed', 'in_progress') DEFAULT 'in_progress',
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES admins(admin_id) ON DELETE SET NULL,
    INDEX idx_status (status),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB;

-- Tabel System Monitoring
CREATE TABLE system_stats (
    stat_id INT PRIMARY KEY AUTO_INCREMENT,
    stat_date DATE NOT NULL,
    total_users INT DEFAULT 0,
    new_users INT DEFAULT 0,
    active_users INT DEFAULT 0,
    total_games_played INT DEFAULT 0,
    total_page_views INT DEFAULT 0,
    avg_session_duration INT DEFAULT 0,
    server_uptime INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_stat_date (stat_date),
    INDEX idx_date (stat_date)
) ENGINE=InnoDB;

-- ============================================
-- INSERT DATA PROVINSI (38 PROVINSI LENGKAP)
-- ============================================

INSERT INTO provinces (name, capital, population, area, description, region, timezone, vehicle_code) VALUES
-- SUMATERA (10 Provinsi)
('Aceh', 'Banda Aceh', '5.512.100', '57.956 km²', 'Provinsi paling barat Indonesia, dikenal sebagai Serambi Mekkah dengan otonomi khusus dan penerapan syariah Islam.', 'Sumatera', 'WIB', 'BL'),
('Sumatera Utara', 'Medan', '15.432.800', '72.981 km²', 'Provinsi dengan populasi terbesar ke-4 di Indonesia, memiliki Danau Toba sebagai destinasi wisata utama.', 'Sumatera', 'WIB', 'BB'),
('Sumatera Barat', 'Padang', '5.534.500', '42.013 km²', 'Tanah Minangkabau dengan budaya matrilineal, terkenal dengan Rumah Gadang dan masakan Padang.', 'Sumatera', 'WIB', 'BA'),
('Riau', 'Pekanbaru', '6.812.400', '87.024 km²', 'Provinsi penghasil minyak bumi dan kelapa sawit terbesar di Indonesia.', 'Sumatera', 'WIB', 'BM'),
('Kepulauan Riau', 'Tanjung Pinang', '2.274.500', '8.202 km²', 'Provinsi kepulauan yang berbatasan dengan Singapura dan Malaysia, pusat perdagangan maritim.', 'Sumatera', 'WIB', 'BP'),
('Jambi', 'Jambi', '3.679.200', '50.058 km²', 'Provinsi dengan sejarah Kerajaan Melayu Jambi, penghasil karet dan kelapa sawit.', 'Sumatera', 'WIB', 'BH'),
('Sumatera Selatan', 'Palembang', '8.743.500', '91.592 km²', 'Bekas pusat Kerajaan Sriwijaya, terkenal dengan Jembatan Ampera dan pempek.', 'Sumatera', 'WIB', 'BG'),
('Bangka Belitung', 'Pangkal Pinang', '1.517.600', '16.424 km²', 'Provinsi kepulauan penghasil timah terbesar di Indonesia dengan pantai indah.', 'Sumatera', 'WIB', 'BN'),
('Bengkulu', 'Bengkulu', '2.159.500', '19.919 km²', 'Tempat pengasingan Soekarno, memiliki Benteng Marlborough peninggalan Inggris.', 'Sumatera', 'WIB', 'BD'),
('Lampung', 'Bandar Lampung', '9.313.900', '34.624 km²', 'Gerbang Sumatera, penghasil kopi robusta terbesar di Indonesia.', 'Sumatera', 'WIB', 'BE'),

-- JAWA (6 Provinsi)
('DKI Jakarta', 'Jakarta', '10.679.000', '664 km²', 'Ibu kota negara Indonesia, pusat pemerintahan, ekonomi, dan budaya.', 'Jawa', 'WIB', 'B'),
('Jawa Barat', 'Bandung', '50.394.900', '35.378 km²', 'Provinsi dengan populasi terbesar di Indonesia, Bandung dikenal sebagai Paris van Java.', 'Jawa', 'WIB', 'D'),
('Banten', 'Serang', '13.084.900', '9.663 km²', 'Provinsi industri dengan Pelabuhan Merak dan Kawasan Ekonomi Khusus.', 'Jawa', 'WIB', 'A'),
('Jawa Tengah', 'Semarang', '37.032.400', '32.801 km²', 'Jantung budaya Jawa dengan Candi Borobudur dan Prambanan.', 'Jawa', 'WIB', 'G'),
('DI Yogyakarta', 'Yogyakarta', '3.668.500', '3.133 km²', 'Daerah Istimewa dengan Sultan sebagai gubernur, pusat pendidikan dan budaya.', 'Jawa', 'WIB', 'AB'),
('Jawa Timur', 'Surabaya', '40.665.700', '47.800 km²', 'Provinsi dengan ekonomi terbesar ke-2 di Indonesia, kota pahlawan Surabaya.', 'Jawa', 'WIB', 'L'),

-- KALIMANTAN (5 Provinsi)
('Kalimantan Barat', 'Pontianak', '5.414.400', '147.307 km²', 'Provinsi di khatulistiwa dengan Tugu Khatulistiwa, berbatasan dengan Malaysia.', 'Kalimantan', 'WIB', 'KB'),
('Kalimantan Tengah', 'Palangkaraya', '2.809.700', '153.565 km²', 'Provinsi terluas di Kalimantan, memiliki Taman Nasional Tanjung Puting.', 'Kalimantan', 'WIB', 'KH'),
('Kalimantan Selatan', 'Banjarmasin', '4.182.700', '38.744 km²', 'Kota seribu sungai dengan Pasar Terapung yang terkenal.', 'Kalimantan', 'WIB', 'DA'),
('Kalimantan Timur', 'Samarinda', '3.766.000', '127.347 km²', 'Provinsi penghasil batubara dan minyak bumi terbesar di Indonesia.', 'Kalimantan', 'WITA', 'KT'),
('Kalimantan Utara', 'Tanjung Selor', '742.000', '75.467 km²', 'Provinsi termuda di Kalimantan, berbatasan dengan Malaysia.', 'Kalimantan', 'WITA', 'KU'),

-- SULAWESI (6 Provinsi)
('Sulawesi Utara', 'Manado', '2.621.400', '13.852 km²', 'Provinsi dengan mayoritas Kristen, terkenal dengan Bunaken dan kuliner ekstrem.', 'Sulawesi', 'WITA', 'DB'),
('Sulawesi Tengah', 'Palu', '3.077.500', '61.841 km²', 'Provinsi dengan Danau Poso dan Taman Nasional Lore Lindu.', 'Sulawesi', 'WITA', 'DN'),
('Sulawesi Selatan', 'Makassar', '9.073.500', '46.717 km²', 'Provinsi dengan suku Bugis dan Makassar, pelabuhan tersibuk di Indonesia Timur.', 'Sulawesi', 'WITA', 'DD'),
('Sulawesi Tenggara', 'Kendari', '2.711.900', '38.068 km²', 'Provinsi dengan Pulau Wakatobi, surga diving dunia.', 'Sulawesi', 'WITA', 'DT'),
('Gorontalo', 'Gorontalo', '1.211.500', '11.257 km²', 'Provinsi kecil dengan budaya unik dan Danau Limboto.', 'Sulawesi', 'WITA', 'DM'),
('Sulawesi Barat', 'Mamuju', '1.437.600', '16.787 km²', 'Provinsi termuda di Sulawesi dengan potensi pertanian dan perikanan.', 'Sulawesi', 'WITA', 'SR'),

-- NUSA TENGGARA (2 Provinsi)
('Bali', 'Denpasar', '4.317.400', '5.780 km²', 'Pulau Dewata, destinasi wisata nomor 1 Indonesia dengan budaya Hindu yang kuat.', 'Nusa Tenggara', 'WITA', 'DK'),
('Nusa Tenggara Barat', 'Mataram', '5.320.200', '18.572 km²', 'Provinsi dengan Lombok dan Sumbawa, memiliki Gunung Rinjani.', 'Nusa Tenggara', 'WITA', 'DR'),
('Nusa Tenggara Timur', 'Kupang', '5.456.200', '48.718 km²', 'Provinsi dengan Pulau Komodo, habitat asli komodo.', 'Nusa Tenggara', 'WITA', 'EB'),

-- MALUKU (2 Provinsi)
('Maluku', 'Ambon', '1.848.900', '46.914 km²', 'Kepulauan Rempah dengan sejarah perdagangan rempah dunia.', 'Maluku', 'WIT', 'DE'),
('Maluku Utara', 'Sofifi', '1.282.900', '31.983 km²', 'Provinsi kepulauan dengan Ternate dan Tidore, bekas kerajaan rempah.', 'Maluku', 'WIT', 'DG'),

-- PAPUA (7 Provinsi - termasuk pemekaran terbaru)
('Papua', 'Jayapura', '4.303.700', '319.036 km²', 'Provinsi terluas di Indonesia dengan Puncak Jaya (4.884 mdpl), gunung tertinggi di Indonesia.', 'Papua', 'WIT', 'PA'),
('Papua Barat', 'Manokwari', '1.134.100', '99.671 km²', 'Provinsi dengan Raja Ampat, surga diving terbaik di dunia.', 'Papua', 'WIT', 'PB'),
('Papua Selatan', 'Merauke', '522.600', '34.472 km²', 'Provinsi baru hasil pemekaran dengan Taman Nasional Wasur.', 'Papua', 'WIT', 'PS'),
('Papua Tengah', 'Nabire', '1.452.500', '61.588 km²', 'Provinsi baru dengan potensi tambang emas Grasberg.', 'Papua', 'WIT', 'PT'),
('Papua Pegunungan', 'Jayawijaya', '1.134.100', '95.561 km²', 'Provinsi pegunungan dengan budaya suku Dani yang kuat.', 'Papua', 'WIT', 'PP'),
('Papua Barat Daya', 'Sorong', '565.600', '36.821 km²', 'Provinsi baru dengan Sorong sebagai gerbang Raja Ampat.', 'Papua', 'WIT', 'PD');


-- ============================================
-- INSERT DATA BUDAYA & TRADISI
-- ============================================

INSERT INTO cultures (province_id, category, name, description) VALUES
-- Aceh
(1, 'tarian', 'Tari Saman', 'Tarian tradisional yang diakui UNESCO sebagai warisan budaya dunia'),
(1, 'pakaian_adat', 'Ulee Balang', 'Pakaian adat Aceh dengan warna hitam dan emas'),
(1, 'rumah_adat', 'Rumoh Aceh', 'Rumah panggung khas Aceh dengan ornamen ukiran'),
(1, 'kuliner', 'Mie Aceh', 'Mi kuah pedas khas Aceh dengan rempah kuat'),

-- Sumatera Utara
(2, 'tarian', 'Tari Tor-Tor', 'Tarian sakral suku Batak dalam upacara adat'),
(2, 'pakaian_adat', 'Ulos', 'Kain tenun khas Batak dengan makna filosofis'),
(2, 'rumah_adat', 'Rumah Bolon', 'Rumah adat Batak dengan atap tinggi melengkung'),
(2, 'kuliner', 'Saksang', 'Masakan daging babi khas Batak dengan bumbu andaliman'),

-- Sumatera Barat
(3, 'tarian', 'Tari Piring', 'Tarian dengan piring di tangan yang dimainkan dengan lincah'),
(3, 'pakaian_adat', 'Bundo Kanduang', 'Pakaian adat Minangkabau dengan hiasan emas'),
(3, 'rumah_adat', 'Rumah Gadang', 'Rumah adat dengan atap gonjong melengkung ke atas'),
(3, 'kuliner', 'Rendang', 'Masakan daging dengan santan dan rempah, terbaik di dunia'),

-- Jawa Barat
(12, 'tarian', 'Tari Jaipong', 'Tarian dinamis khas Sunda dengan gerakan enerjik'),
(12, 'pakaian_adat', 'Kebaya Sunda', 'Kebaya dengan kain batik atau songket'),
(12, 'rumah_adat', 'Rumah Kasepuhan', 'Rumah panggung khas Sunda'),
(12, 'kuliner', 'Nasi Timbel', 'Nasi dibungkus daun pisang dengan lauk khas Sunda'),

-- DKI Jakarta
(11, 'tarian', 'Tari Yapong', 'Tarian modern khas Betawi yang enerjik'),
(11, 'pakaian_adat', 'Baju Sadariah', 'Pakaian adat Betawi dengan warna cerah'),
(11, 'rumah_adat', 'Rumah Kebaya', 'Rumah dengan atap pelana khas Betawi'),
(11, 'kuliner', 'Kerak Telor', 'Makanan tradisional dari telur dan beras ketan'),

-- Jawa Tengah
(14, 'tarian', 'Tari Serimpi', 'Tarian istana Jawa yang anggun dan halus'),
(14, 'pakaian_adat', 'Kebaya Jawa', 'Kebaya dengan kain batik dan sanggul'),
(14, 'rumah_adat', 'Rumah Joglo', 'Rumah tradisional Jawa dengan empat pilar utama'),
(14, 'kuliner', 'Gudeg', 'Masakan nangka muda dengan santan khas Yogyakarta'),

-- Bali
(28, 'tarian', 'Tari Kecak', 'Tarian dengan iringan suara "cak" dari puluhan penari'),
(28, 'pakaian_adat', 'Payas Agung', 'Pakaian adat Bali dengan hiasan emas'),
(28, 'rumah_adat', 'Gapura Candi Bentar', 'Gerbang khas Bali yang terbelah'),
(28, 'kuliner', 'Babi Guling', 'Babi panggang dengan bumbu khas Bali'),

-- Papua
(33, 'tarian', 'Tari Yospan', 'Tarian pergaulan masyarakat Papua'),
(33, 'pakaian_adat', 'Koteka', 'Pakaian tradisional suku Dani'),
(33, 'rumah_adat', 'Honai', 'Rumah bulat khas Papua dengan atap jerami'),
(33, 'kuliner', 'Papeda', 'Makanan pokok dari sagu dengan kuah ikan');

-- ============================================
-- INSERT DATA MATERI PEMBELAJARAN
-- ============================================

INSERT INTO learning_materials (category, title, content, icon, order_number) VALUES
('geografis', 'Letak Geografis Indonesia', 'Indonesia terletak di posisi strategis antara dua benua (Asia-Australia) dan dua samudera (Hindia-Pasifik). Berdasarkan koordinat astronomis, Indonesia berada pada 6°LU - 11°LS dan 95°BT - 141°BT. Total luas wilayah Indonesia mencapai 1.904.569 km² dengan 17.504 pulau.', 'fa-map', 1),
('geografis', 'Batas Wilayah Indonesia', 'Indonesia berbatasan dengan Malaysia, Singapura, Filipina, Palau di utara. Di selatan berbatasan dengan Australia, Timor Leste, dan Samudra Hindia. Di barat berbatasan dengan Samudra Hindia dan India. Di timur berbatasan dengan Papua Nugini dan Samudra Pasifik.', 'fa-globe-asia', 2),
('geografis', 'Pembagian Wilayah Laut', 'Indonesia memiliki 3 wilayah laut utama: Laut Teritorial (12 mil dari garis pantai), Zona Ekonomi Eksklusif (200 mil dari garis pantai), dan Landas Kontinen (sampai kedalaman 200 meter). Indonesia memiliki garis pantai sepanjang 99.093 km.', 'fa-water', 3),
('demografi', 'Komposisi Penduduk', 'Indonesia memiliki populasi lebih dari 270 juta jiwa dengan kepadatan 141 jiwa/km². Pertumbuhan penduduk 1.1% per tahun dengan struktur umur: 24% usia 0-14 tahun, 68% usia 15-64 tahun.', 'fa-users', 1),
('demografi', 'Keanekaragaman Etnis', 'Indonesia memiliki lebih dari 1.300 suku bangsa dengan 5 suku terbesar: Jawa (41%), Sunda (15%), Melayu (4%), Batak (3%), dan Madura (3%). Terdapat 718 bahasa daerah dengan Bahasa Indonesia sebagai bahasa pemersatu.', 'fa-people-arrows', 2),
('ekonomi', 'Sektor Ekonomi Utama', 'Perekonomian Indonesia didukung oleh: Pertanian (13% PDB), Industri (40% PDB), dan Jasa (47% PDB). Indonesia merupakan produsen minyak sawit terbesar di dunia dan pengekspor batubara termal terbesar.', 'fa-industry', 1),
('ekonomi', 'Potensi Ekonomi Regional', 'Setiap wilayah memiliki keunggulan: Sumatera (perkebunan sawit, batubara), Jawa (manufaktur, pemerintahan), Kalimantan (batubara, karet), Sulawesi (pertanian, perikanan), Papua (tambang emas).', 'fa-chart-pie', 2),
('budaya', 'Warisan Budaya', 'Indonesia memiliki Warisan Dunia UNESCO: Borobudur, Prambanan, Komodo, Subak Bali. Terdapat 718 bahasa daerah dan keragaman agama: Islam (87%), Kristen (10%), Hindu (1.7%), Buddha (0.7%).', 'fa-monument', 1),
('budaya', 'Arsitektur Tradisional', 'Beragam rumah adat: Rumah Gadang (Minangkabau), Rumah Bolon (Batak), Joglo (Jawa), Honai (Papua), Tongkonan (Toraja), dan masih banyak lagi yang mencerminkan kearifan lokal.', 'fa-archway', 2);

-- ============================================
-- INSERT DATA KOMPETENSI
-- ============================================

INSERT INTO competencies (type, title, description, order_number) VALUES
('standar_kompetensi', 'Standar Kompetensi', 'Memahami karakteristik dan potensi provinsi-provinsi di Indonesia sebagai bagian dari pembelajaran geografi sosial, termasuk aspek fisik, sosial, budaya, dan ekonomi.', 1),
('kompetensi_dasar', 'Kompetensi Dasar', 'Mengidentifikasi karakteristik geografis, budaya, dan sumber daya alam setiap provinsi di Indonesia untuk meningkatkan pemahaman tentang keberagaman nasional dan pengembangan potensi daerah.', 2),
('indikator', 'Indikator Pencapaian Kompetensi', 'Siswa mampu mengidentifikasi, menganalisis, dan mengevaluasi karakteristik provinsi di Indonesia dengan berbagai aspek kognitif, psikomotorik, dan afektif.', 3),
('tujuan_pembelajaran', 'Tujuan Pembelajaran', 'Setelah mengikuti pembelajaran ini, siswa diharapkan mampu memahami dan menghargai keberagaman provinsi di Indonesia sebagai kekayaan bangsa.', 4);

INSERT INTO competency_details (competency_id, sub_title, content, order_number) VALUES
(1, 'Aspek Geografis', 'Memahami letak astronomis, geologis, dan strategis setiap provinsi', 1),
(1, 'Aspek Demografis', 'Menganalisis komposisi penduduk, kepadatan, dan persebaran', 2),
(1, 'Aspek Ekonomi', 'Mengenal potensi sumber daya dan sektor unggulan', 3),
(1, 'Aspek Sosial-Budaya', 'Menghargai keberagaman suku, bahasa, dan tradisi', 4),
(2, 'Kompetensi Pengetahuan', 'Mengidentifikasi 38 provinsi di Indonesia beserta ibu kota dan letak geografisnya', 1),
(2, 'Kompetensi Keterampilan', 'Membaca dan menginterpretasi peta Indonesia dengan akurat', 2),
(2, 'Kompetensi Sikap', 'Menghargai keberagaman budaya dan suku bangsa Indonesia', 3),
(3, 'Indikator Kognitif', 'Menyebutkan nama 38 provinsi dan ibu kotanya dengan benar', 1),
(3, 'Indikator Psikomotorik', 'Menggambar peta Indonesia dan menandai lokasi provinsi dengan tepat', 2),
(3, 'Indikator Afektif', 'Menunjukkan antusiasme dalam mempelajari keberagaman Indonesia', 3),
(4, 'Tujuan Umum', 'Memahami dan menghargai keberagaman provinsi di Indonesia sebagai kekayaan bangsa', 1),
(4, 'Tujuan Khusus', 'Menyebutkan dan menunjukkan lokasi 38 provinsi di Indonesia pada peta dengan akurasi 100%', 2);


-- ============================================
-- INSERT DATA GAMES
-- ============================================

INSERT INTO games (name, slug, description, difficulty, category, folder_path, max_score, time_limit, exp_reward, coin_reward) VALUES
('Memory Match', 'memory-match', 'Cocokkan kartu provinsi dengan ibu kotanya dalam waktu singkat', 'sedang', 'memory', 'games/memory-match/', 100, 180, 15, 10),
('Province Puzzle', 'province-puzzle', 'Susun puzzle peta Indonesia dan kenali setiap provinsi', 'sulit', 'puzzle', 'games/province-puzzle/', 100, 300, 20, 15),
('Quick Quiz', 'quick-quiz', 'Jawab pertanyaan seputar provinsi Indonesia dengan cepat', 'mudah', 'quiz', 'games/quick-quiz/', 100, 120, 10, 5),
('Speed Match', 'speed-match', 'Cocokkan provinsi dengan karakteristiknya secepat mungkin', 'sedang', 'matching', 'games/speed-match/', 100, 150, 15, 10),
('Speed Type', 'speed-type', 'Ketik nama provinsi dan ibu kota dengan cepat dan akurat', 'sedang', 'typing', 'games/speed-type/', 100, 120, 15, 10),
('Word Scramble', 'word-scramble', 'Susun huruf acak menjadi nama provinsi yang benar', 'mudah', 'word', 'games/word-scramble/', 100, 180, 10, 5);

-- ============================================
-- INSERT DATA SOAL KUIS (50+ SOAL)
-- ============================================

-- MULTIPLE CHOICE QUESTIONS
INSERT INTO quiz_questions (game_id, province_id, question_text, question_type, difficulty, points) VALUES
-- Ibukota Easy
(3, 28, 'Ibukota provinsi Bali adalah?', 'multiple_choice', 'mudah', 10),
(3, 14, 'Ibukota provinsi Jawa Tengah adalah?', 'multiple_choice', 'mudah', 10),
(3, 12, 'Ibukota provinsi Jawa Barat adalah?', 'multiple_choice', 'mudah', 10),
(3, 2, 'Ibukota provinsi Sumatera Utara adalah?', 'multiple_choice', 'mudah', 10),
(3, 16, 'Ibukota provinsi Jawa Timur adalah?', 'multiple_choice', 'mudah', 10),
(3, 23, 'Ibukota provinsi Sulawesi Selatan adalah?', 'multiple_choice', 'mudah', 10),
(3, 20, 'Ibukota provinsi Kalimantan Timur adalah?', 'multiple_choice', 'mudah', 10),
-- Ibukota Medium
(3, 30, 'Ibukota provinsi Nusa Tenggara Timur adalah?', 'multiple_choice', 'sedang', 15),
(3, 22, 'Ibukota provinsi Sulawesi Tengah adalah?', 'multiple_choice', 'sedang', 15),
(3, 31, 'Ibukota provinsi Maluku adalah?', 'multiple_choice', 'sedang', 15),
(3, 9, 'Ibukota provinsi Bengkulu adalah?', 'multiple_choice', 'sedang', 15),
-- Ibukota Hard
(3, 34, 'Ibukota provinsi Papua Barat adalah?', 'multiple_choice', 'sulit', 20),
(3, 21, 'Ibukota provinsi Kalimantan Utara adalah?', 'multiple_choice', 'sulit', 20),
(3, 26, 'Ibukota provinsi Sulawesi Barat adalah?', 'multiple_choice', 'sulit', 20),
(3, 25, 'Ibukota provinsi Gorontalo adalah?', 'multiple_choice', 'sulit', 20),
-- Geografis Easy
(3, 33, 'Provinsi yang terletak di ujung timur Indonesia adalah?', 'multiple_choice', 'mudah', 10),
(3, NULL, 'Pulau terbesar di Indonesia adalah?', 'multiple_choice', 'mudah', 10),
(3, NULL, 'Selat yang memisahkan Jawa dan Sumatera adalah?', 'multiple_choice', 'mudah', 10),
(3, 4, 'Provinsi yang berbatasan langsung dengan Malaysia adalah?', 'multiple_choice', 'mudah', 10),
-- Geografis Medium
(3, 33, 'Gunung tertinggi di Indonesia (Puncak Jaya) berada di provinsi?', 'multiple_choice', 'sedang', 15),
(3, 2, 'Danau Toba terletak di kabupaten?', 'multiple_choice', 'sedang', 15),
(3, 30, 'Provinsi yang memiliki pulau terluar Indonesia (Pulau Rote) adalah?', 'multiple_choice', 'sedang', 15),
(3, NULL, 'Sungai terpanjang di Indonesia adalah?', 'multiple_choice', 'sedang', 15),
-- Wisata Easy
(3, 2, 'Provinsi yang terkenal dengan Danau Toba adalah?', 'multiple_choice', 'mudah', 10),
(3, 14, 'Candi Borobudur terletak di provinsi?', 'multiple_choice', 'mudah', 10),
(3, 30, 'Taman Nasional Komodo terletak di provinsi?', 'multiple_choice', 'mudah', 10),
(3, 15, 'Candi Prambanan terletak di provinsi?', 'multiple_choice', 'mudah', 10),
-- Wisata Medium
(3, 20, 'Provinsi yang memiliki Pulau Derawan adalah?', 'multiple_choice', 'sedang', 15),
(3, 34, 'Raja Ampat terletak di provinsi?', 'multiple_choice', 'sedang', 15),
(3, 27, 'Taman Nasional Bunaken terletak di provinsi?', 'multiple_choice', 'sedang', 15),
(3, 16, 'Kawah Ijen terletak di provinsi?', 'multiple_choice', 'sedang', 15),
-- Budaya Easy
(3, 28, 'Provinsi yang terkenal dengan Tari Pendet adalah?', 'multiple_choice', 'mudah', 10),
(3, 3, 'Provinsi yang memiliki Rumah Gadang sebagai rumah adat adalah?', 'multiple_choice', 'mudah', 10),
(3, 1, 'Provinsi yang terkenal dengan Tari Saman adalah?', 'multiple_choice', 'mudah', 10),
(3, 14, 'Wayang Kulit berasal dari provinsi?', 'multiple_choice', 'mudah', 10),
-- Budaya Medium
(3, 23, 'Rumah adat Tongkonan berasal dari?', 'multiple_choice', 'sedang', 15),
(3, 12, 'Tari Jaipong berasal dari provinsi?', 'multiple_choice', 'sedang', 15),
(3, 12, 'Angklung adalah alat musik tradisional dari?', 'multiple_choice', 'sedang', 15),
(3, 28, 'Tari Kecak berasal dari provinsi?', 'multiple_choice', 'sedang', 15),
-- Ekonomi
(3, 4, 'Provinsi penghasil minyak sawit terbesar di Indonesia adalah?', 'multiple_choice', 'mudah', 10),
(3, 7, 'Provinsi penghasil kopi terbesar adalah?', 'multiple_choice', 'mudah', 10),
(3, 20, 'Provinsi penghasil batubara terbesar adalah?', 'multiple_choice', 'sedang', 15),
(3, 12, 'Provinsi penghasil teh terbesar adalah?', 'multiple_choice', 'sedang', 15),
-- Sejarah
(3, 7, 'Provinsi yang memiliki julukan Bumi Sriwijaya adalah?', 'multiple_choice', 'mudah', 10),
(3, 31, 'Maluku dikenal sebagai?', 'multiple_choice', 'mudah', 10),
(3, 16, 'Kerajaan Majapahit berpusat di provinsi?', 'multiple_choice', 'sedang', 15),
(3, 14, 'Kerajaan Mataram Islam berpusat di?', 'multiple_choice', 'sedang', 15);

-- TRUE/FALSE QUESTIONS
INSERT INTO quiz_questions (game_id, province_id, question_text, question_type, difficulty, points) VALUES
(3, 11, 'Jakarta adalah ibukota Indonesia', 'true_false', 'mudah', 10),
(3, 28, 'Bali terletak di Pulau Jawa', 'true_false', 'mudah', 10),
(3, 14, 'Tari Kecak berasal dari Jawa Tengah', 'true_false', 'mudah', 10),
(3, NULL, 'Batik telah diakui UNESCO sebagai warisan budaya', 'true_false', 'mudah', 10),
(3, 31, 'Maluku dikenal sebagai Kepulauan Rempah', 'true_false', 'mudah', 10),
(3, NULL, 'Sumatera adalah pulau terbesar di Indonesia', 'true_false', 'mudah', 10),
(3, 14, 'Candi Borobudur adalah candi Hindu', 'true_false', 'mudah', 10),
(3, 2, 'Danau Toba adalah danau vulkanik terbesar di dunia', 'true_false', 'mudah', 10),
(3, 2, 'Sumatera Utara berbatasan dengan Malaysia', 'true_false', 'sedang', 15),
(3, 25, 'Provinsi Gorontalo terletak di Pulau Sulawesi', 'true_false', 'sedang', 15),
(3, 15, 'Candi Prambanan adalah candi Buddha', 'true_false', 'sedang', 15),
(3, NULL, 'Kalimantan adalah pulau terbesar di Indonesia', 'true_false', 'sedang', 15),
(3, 30, 'Komodo hanya ada di Indonesia', 'true_false', 'sedang', 15),
(3, 12, 'Angklung berasal dari Jawa Tengah', 'true_false', 'sedang', 15),
(3, NULL, 'Papua memiliki 2 provinsi', 'true_false', 'sulit', 20),
(3, NULL, 'Indonesia memiliki 34 provinsi', 'true_false', 'sulit', 20),
(3, 33, 'Puncak Jaya lebih tinggi dari Gunung Kerinci', 'true_false', 'sulit', 20),
(3, NULL, 'Sungai Kapuas adalah sungai terpanjang di Indonesia', 'true_false', 'sulit', 20);

-- FILL BLANK QUESTIONS
INSERT INTO quiz_questions (game_id, province_id, question_text, question_type, difficulty, points) VALUES
(3, 12, 'Ibukota provinsi Jawa Barat adalah ___', 'fill_blank', 'mudah', 10),
(3, 14, 'Provinsi yang memiliki Candi Borobudur adalah ___', 'fill_blank', 'mudah', 10),
(3, 2, 'Danau terbesar di Indonesia adalah Danau ___', 'fill_blank', 'mudah', 10),
(3, 11, 'Ibukota Indonesia adalah ___', 'fill_blank', 'mudah', 10),
(3, NULL, 'Pulau terbesar di Indonesia adalah ___', 'fill_blank', 'mudah', 10),
(3, 23, 'Rumah adat Tongkonan berasal dari ___', 'fill_blank', 'sedang', 15),
(3, 30, 'Ibukota provinsi Nusa Tenggara Timur adalah ___', 'fill_blank', 'sedang', 15),
(3, 12, 'Tari Jaipong berasal dari provinsi ___', 'fill_blank', 'sedang', 15),
(3, NULL, 'Sungai terpanjang di Indonesia adalah Sungai ___', 'fill_blank', 'sedang', 15),
(3, 33, 'Gunung tertinggi di Indonesia adalah Puncak ___', 'fill_blank', 'sedang', 15),
(3, 21, 'Ibukota provinsi Kalimantan Utara adalah ___', 'fill_blank', 'sulit', 20),
(3, 34, 'Ibukota provinsi Papua Barat adalah ___', 'fill_blank', 'sulit', 20),
(3, 16, 'Kerajaan Majapahit berpusat di provinsi ___', 'fill_blank', 'sulit', 20);

-- INSERT INTO quiz_questions (game_id, province_id, question_text, question_type, difficulty, points) VALUES
-- -- Soal Mudah
-- (3, 1, 'Apa ibu kota provinsi Aceh?', 'multiple_choice', 'mudah', 10),
-- (3, 2, 'Danau Toba terletak di provinsi mana?', 'multiple_choice', 'mudah', 10),
-- (3, 3, 'Rumah Gadang adalah rumah adat dari provinsi?', 'multiple_choice', 'mudah', 10),
-- (3, 11, 'Jakarta adalah ibu kota provinsi?', 'multiple_choice', 'mudah', 10),
-- (3, 12, 'Ibu kota Jawa Barat adalah?', 'multiple_choice', 'mudah', 10),
-- (3, 28, 'Pulau Dewata adalah julukan untuk provinsi?', 'multiple_choice', 'mudah', 10),
-- (3, 33, 'Puncak Jaya, gunung tertinggi di Indonesia, terletak di provinsi?', 'multiple_choice', 'mudah', 10),
-- (3, 7, 'Jembatan Ampera terletak di kota?', 'multiple_choice', 'mudah', 10),
-- (3, 16, 'Surabaya adalah ibu kota provinsi?', 'multiple_choice', 'mudah', 10),
-- (3, 23, 'Makassar adalah ibu kota provinsi?', 'multiple_choice', 'mudah', 10),

-- -- Soal Sedang
-- (3, 4, 'Provinsi penghasil minyak bumi terbesar di Sumatera adalah?', 'multiple_choice', 'sedang', 15),
-- (3, 8, 'Provinsi penghasil timah terbesar di Indonesia adalah?', 'multiple_choice', 'sedang', 15),
-- (3, 14, 'Candi Borobudur dan Prambanan terletak di provinsi?', 'multiple_choice', 'sedang', 15),
-- (3, 20, 'Provinsi penghasil batubara terbesar di Indonesia adalah?', 'multiple_choice', 'sedang', 15),
-- (3, 29, 'Gunung Rinjani terletak di provinsi?', 'multiple_choice', 'sedang', 15),
-- (3, 30, 'Pulau Komodo, habitat asli komodo, terletak di provinsi?', 'multiple_choice', 'sedang', 15),
-- (3, 34, 'Raja Ampat, surga diving dunia, terletak di provinsi?', 'multiple_choice', 'sedang', 15),
-- (3, 21, 'Tugu Khatulistiwa terletak di kota?', 'multiple_choice', 'sedang', 15),
-- (3, 24, 'Wakatobi, destinasi diving terkenal, terletak di provinsi?', 'multiple_choice', 'sedang', 15),
-- (3, 31, 'Kepulauan Rempah adalah julukan untuk provinsi?', 'multiple_choice', 'sedang', 15),

-- -- Soal Sulit
-- (3, NULL, 'Berapa jumlah provinsi di Indonesia saat ini?', 'multiple_choice', 'sulit', 20),
-- (3, NULL, 'Provinsi dengan populasi terbesar di Indonesia adalah?', 'multiple_choice', 'sulit', 20),
-- (3, NULL, 'Provinsi terluas di Indonesia adalah?', 'multiple_choice', 'sulit', 20),
-- (3, NULL, 'Provinsi termuda di Indonesia adalah?', 'multiple_choice', 'sulit', 20),
-- (3, NULL, 'Berapa panjang garis pantai Indonesia?', 'multiple_choice', 'sulit', 20),
-- (3, 15, 'Daerah Istimewa Yogyakarta memiliki status khusus karena?', 'multiple_choice', 'sulit', 20),
-- (3, 1, 'Aceh memiliki otonomi khusus dalam hal?', 'multiple_choice', 'sulit', 20),
-- (3, NULL, 'Suku bangsa terbesar di Indonesia adalah?', 'multiple_choice', 'sulit', 20),
-- (3, NULL, 'Berapa jumlah bahasa daerah di Indonesia?', 'multiple_choice', 'sulit', 20),
-- (3, NULL, 'Pulau terpadat di dunia adalah?', 'multiple_choice', 'sulit', 20);

-- ============================================
-- INSERT JAWABAN KUIS
-- ============================================

-- Jawaban untuk "Apa ibu kota provinsi Aceh?"
INSERT INTO quiz_answers (question_id, answer_text, is_correct, order_number) VALUES
(1, 'Banda Aceh', TRUE, 1),
(1, 'Medan', FALSE, 2),
(1, 'Padang', FALSE, 3),
(1, 'Pekanbaru', FALSE, 4);

-- Jawaban untuk "Danau Toba terletak di provinsi mana?"
INSERT INTO quiz_answers (question_id, answer_text, is_correct, order_number) VALUES
(2, 'Sumatera Utara', TRUE, 1),
(2, 'Sumatera Barat', FALSE, 2),
(2, 'Sumatera Selatan', FALSE, 3),
(2, 'Riau', FALSE, 4);

-- Jawaban untuk "Rumah Gadang adalah rumah adat dari provinsi?"
INSERT INTO quiz_answers (question_id, answer_text, is_correct, order_number) VALUES
(3, 'Sumatera Barat', TRUE, 1),
(3, 'Sumatera Utara', FALSE, 2),
(3, 'Jambi', FALSE, 3),
(3, 'Bengkulu', FALSE, 4);

-- Jawaban untuk "Jakarta adalah ibu kota provinsi?"
INSERT INTO quiz_answers (question_id, answer_text, is_correct, order_number) VALUES
(4, 'DKI Jakarta', TRUE, 1),
(4, 'Jawa Barat', FALSE, 2),
(4, 'Banten', FALSE, 3),
(4, 'Jawa Tengah', FALSE, 4);

-- Jawaban untuk "Ibu kota Jawa Barat adalah?"
INSERT INTO quiz_answers (question_id, answer_text, is_correct, order_number) VALUES
(5, 'Bandung', TRUE, 1),
(5, 'Jakarta', FALSE, 2),
(5, 'Semarang', FALSE, 3),
(5, 'Surabaya', FALSE, 4);

-- Jawaban untuk "Pulau Dewata adalah julukan untuk provinsi?"
INSERT INTO quiz_answers (question_id, answer_text, is_correct, order_number) VALUES
(6, 'Bali', TRUE, 1),
(6, 'Jawa Tengah', FALSE, 2),
(6, 'Yogyakarta', FALSE, 3),
(6, 'Nusa Tenggara Barat', FALSE, 4);

-- Jawaban untuk "Puncak Jaya terletak di provinsi?"
INSERT INTO quiz_answers (question_id, answer_text, is_correct, order_number) VALUES
(7, 'Papua', TRUE, 1),
(7, 'Papua Barat', FALSE, 2),
(7, 'Maluku', FALSE, 3),
(7, 'Sulawesi Utara', FALSE, 4);

-- Jawaban untuk question_id 8: "Jembatan Ampera terletak di kota?"
INSERT INTO quiz_answers (question_id, answer_text, is_correct, order_number) VALUES
(8, 'Palembang', TRUE, 1),
(8, 'Jambi', FALSE, 2),
(8, 'Pekanbaru', FALSE, 3),
(8, 'Bandar Lampung', FALSE, 4);

-- Jawaban untuk question_id 9: "Surabaya adalah ibu kota provinsi?"
INSERT INTO quiz_answers (question_id, answer_text, is_correct, order_number) VALUES
(9, 'Jawa Timur', TRUE, 1),
(9, 'Jawa Tengah', FALSE, 2),
(9, 'Jawa Barat', FALSE, 3),
(9, 'Banten', FALSE, 4);

-- Jawaban untuk question_id 10: "Makassar adalah ibu kota provinsi?"
INSERT INTO quiz_answers (question_id, answer_text, is_correct, order_number) VALUES
(10, 'Sulawesi Selatan', TRUE, 1),
(10, 'Sulawesi Utara', FALSE, 2),
(10, 'Sulawesi Tengah', FALSE, 3),
(10, 'Sulawesi Tenggara', FALSE, 4);

-- Jawaban untuk question_id 11: "Provinsi penghasil minyak bumi terbesar di Sumatera adalah?"
INSERT INTO quiz_answers (question_id, answer_text, is_correct, order_number) VALUES
(11, 'Riau', TRUE, 1),
(11, 'Aceh', FALSE, 2),
(11, 'Sumatera Selatan', FALSE, 3),
(11, 'Jambi', FALSE, 4);

-- Jawaban untuk question_id 12: "Provinsi penghasil timah terbesar di Indonesia adalah?"
INSERT INTO quiz_answers (question_id, answer_text, is_correct, order_number) VALUES
(12, 'Bangka Belitung', TRUE, 1),
(12, 'Riau', FALSE, 2),
(12, 'Kalimantan Barat', FALSE, 3),
(12, 'Sulawesi Utara', FALSE, 4);

-- Jawaban untuk question_id 13: "Candi Borobudur dan Prambanan terletak di provinsi?"
INSERT INTO quiz_answers (question_id, answer_text, is_correct, order_number) VALUES
(13, 'Jawa Tengah', TRUE, 1),
(13, 'Jawa Timur', FALSE, 2),
(13, 'DI Yogyakarta', FALSE, 3),
(13, 'Jawa Barat', FALSE, 4);

-- Jawaban untuk question_id 14: "Provinsi penghasil batubara terbesar di Indonesia adalah?"
INSERT INTO quiz_answers (question_id, answer_text, is_correct, order_number) VALUES
(14, 'Kalimantan Timur', TRUE, 1),
(14, 'Kalimantan Selatan', FALSE, 2),
(14, 'Sumatera Selatan', FALSE, 3),
(14, 'Kalimantan Tengah', FALSE, 4);

-- Jawaban untuk question_id 15: "Gunung Rinjani terletak di provinsi?"
INSERT INTO quiz_answers (question_id, answer_text, is_correct, order_number) VALUES
(15, 'Nusa Tenggara Barat', TRUE, 1),
(15, 'Bali', FALSE, 2),
(15, 'Nusa Tenggara Timur', FALSE, 3),
(15, 'Jawa Timur', FALSE, 4);

-- Jawaban untuk question_id 16: "Pulau Komodo, habitat asli komodo, terletak di provinsi?"
INSERT INTO quiz_answers (question_id, answer_text, is_correct, order_number) VALUES
(16, 'Nusa Tenggara Timur', TRUE, 1),
(16, 'Nusa Tenggara Barat', FALSE, 2),
(16, 'Bali', FALSE, 3),
(16, 'Maluku', FALSE, 4);

-- Jawaban untuk question_id 17: "Raja Ampat, surga diving dunia, terletak di provinsi?"
INSERT INTO quiz_answers (question_id, answer_text, is_correct, order_number) VALUES
(17, 'Papua Barat', TRUE, 1),
(17, 'Papua', FALSE, 2),
(17, 'Maluku Utara', FALSE, 3),
(17, 'Sulawesi Utara', FALSE, 4);

-- Jawaban untuk question_id 18: "Tugu Khatulistiwa terletak di kota?"
INSERT INTO quiz_answers (question_id, answer_text, is_correct, order_number) VALUES
(18, 'Pontianak', TRUE, 1),
(18, 'Palangkaraya', FALSE, 2),
(18, 'Banjarmasin', FALSE, 3),
(18, 'Samarinda', FALSE, 4);

-- Jawaban untuk question_id 19: "Wakatobi, destinasi diving terkenal, terletak di provinsi?"
INSERT INTO quiz_answers (question_id, answer_text, is_correct, order_number) VALUES
(19, 'Sulawesi Tenggara', TRUE, 1),
(19, 'Sulawesi Selatan', FALSE, 2),
(19, 'Sulawesi Tengah', FALSE, 3),
(19, 'Maluku', FALSE, 4);

-- Jawaban untuk question_id 20: "Kepulauan Rempah adalah julukan untuk provinsi?"
INSERT INTO quiz_answers (question_id, answer_text, is_correct, order_number) VALUES
(20, 'Maluku', TRUE, 1),
(20, 'Maluku Utara', FALSE, 2),
(20, 'Papua Barat', FALSE, 3),
(20, 'Nusa Tenggara Timur', FALSE, 4);

-- Jawaban untuk "Berapa jumlah provinsi di Indonesia saat ini?"
INSERT INTO quiz_answers (question_id, answer_text, is_correct, order_number) VALUES
(21, '38 provinsi', TRUE, 1),
(21, '34 provinsi', FALSE, 2),
(21, '35 provinsi', FALSE, 3),
(21, '37 provinsi', FALSE, 4);

-- Jawaban untuk "Provinsi dengan populasi terbesar di Indonesia adalah?"
INSERT INTO quiz_answers (question_id, answer_text, is_correct, order_number) VALUES
(22, 'Jawa Barat', TRUE, 1),
(22, 'Jawa Timur', FALSE, 2),
(22, 'Jawa Tengah', FALSE, 3),
(22, 'DKI Jakarta', FALSE, 4);

-- Jawaban untuk "Provinsi terluas di Indonesia adalah?"
INSERT INTO quiz_answers (question_id, answer_text, is_correct, order_number) VALUES
(23, 'Papua', TRUE, 1),
(23, 'Kalimantan Timur', FALSE, 2),
(23, 'Kalimantan Tengah', FALSE, 3),
(23, 'Papua Barat', FALSE, 4);

-- Jawaban untuk question_id 24: "Provinsi termuda di Indonesia adalah?"
INSERT INTO quiz_answers (question_id, answer_text, is_correct, order_number) VALUES
(24, 'Papua Barat Daya', TRUE, 1),
(24, 'Kalimantan Utara', FALSE, 2),
(24, 'Sulawesi Barat', FALSE, 3),
(24, 'Papua Pegunungan', FALSE, 4);

-- Jawaban untuk question_id 25: "Berapa panjang garis pantai Indonesia?"
INSERT INTO quiz_answers (question_id, answer_text, is_correct, order_number) VALUES
(25, '99.093 km', TRUE, 1),
(25, '54.716 km', FALSE, 2),
(25, '81.290 km', FALSE, 3),
(25, '108.000 km', FALSE, 4);

-- Jawaban untuk question_id 26: "Daerah Istimewa Yogyakarta memiliki status khusus karena?"
INSERT INTO quiz_answers (question_id, answer_text, is_correct, order_number) VALUES
(26, 'Dipimpin oleh Sultan sebagai Gubernur', TRUE, 1),
(26, 'Menerapkan syariah Islam', FALSE, 2),
(26, 'Berbatasan dengan negara lain', FALSE, 3),
(26, 'Memiliki bahasa resmi sendiri', FALSE, 4);

-- Jawaban untuk question_id 27: "Aceh memiliki otonomi khusus dalam hal?"
INSERT INTO quiz_answers (question_id, answer_text, is_correct, order_number) VALUES
(27, 'Penerapan syariah Islam', TRUE, 1),
(27, 'Sistem pemerintahan kerajaan', FALSE, 2),
(27, 'Mata uang sendiri', FALSE, 3),
(27, 'Bahasa resmi berbeda', FALSE, 4);

-- Jawaban untuk question_id 28: "Suku bangsa terbesar di Indonesia adalah?"
INSERT INTO quiz_answers (question_id, answer_text, is_correct, order_number) VALUES
(28, 'Jawa', TRUE, 1),
(28, 'Sunda', FALSE, 2),
(28, 'Melayu', FALSE, 3),
(28, 'Batak', FALSE, 4);

-- Jawaban untuk question_id 29: "Berapa jumlah bahasa daerah di Indonesia?"
INSERT INTO quiz_answers (question_id, answer_text, is_correct, order_number) VALUES
(29, '718 bahasa', TRUE, 1),
(29, '583 bahasa', FALSE, 2),
(29, '456 bahasa', FALSE, 3),
(29, '892 bahasa', FALSE, 4);

-- Jawaban untuk question_id 30: "Pulau terpadat di dunia adalah?"
INSERT INTO quiz_answers (question_id, answer_text, is_correct, order_number) VALUES
(30, 'Jawa', TRUE, 1),
(30, 'Sumatera', FALSE, 2),
(30, 'Kalimantan', FALSE, 3),
(30, 'Sulawesi', FALSE, 4);

INSERT INTO quiz_answers (question_id, answer_text, is_correct, order_number) VALUES
-- Q31: Ibukota Bali
(31, 'Mataram', FALSE, 1), (31, 'Denpasar', TRUE, 2), (31, 'Singaraja', FALSE, 3), (31, 'Gianyar', FALSE, 4),
-- Q32: Ibukota Jawa Tengah
(32, 'Yogyakarta', FALSE, 1), (32, 'Semarang', TRUE, 2), (32, 'Surakarta', FALSE, 3), (32, 'Salatiga', FALSE, 4),
-- Q33: Ibukota Jawa Barat
(33, 'Bandung', TRUE, 1), (33, 'Bogor', FALSE, 2), (33, 'Bekasi', FALSE, 3), (33, 'Cirebon', FALSE, 4),
-- Q34: Ibukota Sumatera Utara
(34, 'Padang', FALSE, 1), (34, 'Medan', TRUE, 2), (34, 'Pekanbaru', FALSE, 3), (34, 'Palembang', FALSE, 4),
-- Q35: Ibukota Jawa Timur
(35, 'Malang', FALSE, 1), (35, 'Surabaya', TRUE, 2), (35, 'Kediri', FALSE, 3), (35, 'Madiun', FALSE, 4),
-- Q36: Ibukota Sulawesi Selatan
(36, 'Manado', FALSE, 1), (36, 'Palu', FALSE, 2), (36, 'Makassar', TRUE, 3), (36, 'Kendari', FALSE, 4),
-- Q37: Ibukota Kalimantan Timur
(37, 'Balikpapan', FALSE, 1), (37, 'Samarinda', TRUE, 2), (37, 'Pontianak', FALSE, 3), (37, 'Banjarmasin', FALSE, 4),
-- Q38: Ibukota NTT
(38, 'Mataram', FALSE, 1), (38, 'Kupang', TRUE, 2), (38, 'Ende', FALSE, 3), (38, 'Maumere', FALSE, 4),
-- Q39: Ibukota Sulawesi Tengah
(39, 'Palu', TRUE, 1), (39, 'Gorontalo', FALSE, 2), (39, 'Kendari', FALSE, 3), (39, 'Mamuju', FALSE, 4),
-- Q40: Ibukota Maluku
(40, 'Ternate', FALSE, 1), (40, 'Ambon', TRUE, 2), (40, 'Sofifi', FALSE, 3), (40, 'Tual', FALSE, 4),
-- Q41: Ibukota Bengkulu
(41, 'Bengkulu', TRUE, 1), (41, 'Curup', FALSE, 2), (41, 'Manna', FALSE, 3), (41, 'Argamakmur', FALSE, 4),
-- Q42: Ibukota Papua Barat
(42, 'Jayapura', FALSE, 1), (42, 'Manokwari', TRUE, 2), (42, 'Sorong', FALSE, 3), (42, 'Merauke', FALSE, 4),
-- Q43: Ibukota Kalimantan Utara
(43, 'Samarinda', FALSE, 1), (43, 'Balikpapan', FALSE, 2), (43, 'Tanjung Selor', TRUE, 3), (43, 'Tarakan', FALSE, 4),
-- Q44: Ibukota Sulawesi Barat
(44, 'Makassar', FALSE, 1), (44, 'Mamuju', TRUE, 2), (44, 'Palu', FALSE, 3), (44, 'Manado', FALSE, 4),
-- Q45: Ibukota Gorontalo
(45, 'Gorontalo', TRUE, 1), (45, 'Limboto', FALSE, 2), (45, 'Marisa', FALSE, 3), (45, 'Kwandang', FALSE, 4),
-- Q46: Ujung timur Indonesia
(46, 'Papua', TRUE, 1), (46, 'Maluku', FALSE, 2), (46, 'Nusa Tenggara Timur', FALSE, 3), (46, 'Sulawesi Tenggara', FALSE, 4),
-- Q47: Pulau terbesar
(47, 'Jawa', FALSE, 1), (47, 'Sumatera', FALSE, 2), (47, 'Kalimantan', TRUE, 3), (47, 'Papua', FALSE, 4),
-- Q48: Selat Sunda
(48, 'Selat Bali', FALSE, 1), (48, 'Selat Sunda', TRUE, 2), (48, 'Selat Madura', FALSE, 3), (48, 'Selat Malaka', FALSE, 4),
-- Q49: Berbatasan Malaysia
(49, 'Riau', TRUE, 1), (49, 'Jambi', FALSE, 2), (49, 'Bengkulu', FALSE, 3), (49, 'Lampung', FALSE, 4),
-- Q50: Puncak Jaya
(50, 'Papua', TRUE, 1), (50, 'Papua Barat', FALSE, 2), (50, 'Maluku', FALSE, 3), (50, 'Sulawesi Utara', FALSE, 4),
-- Q51: Danau Toba kabupaten
(51, 'Tapanuli Utara', FALSE, 1), (51, 'Toba Samosir', FALSE, 2), (51, 'Samosir', FALSE, 3), (51, 'Semua benar', TRUE, 4),
-- Q52: Pulau Rote
(52, 'Nusa Tenggara Barat', FALSE, 1), (52, 'Nusa Tenggara Timur', TRUE, 2), (52, 'Maluku', FALSE, 3), (52, 'Papua', FALSE, 4),
-- Q53: Sungai terpanjang
(53, 'Sungai Musi', FALSE, 1), (53, 'Sungai Mahakam', FALSE, 2), (53, 'Sungai Kapuas', TRUE, 3), (53, 'Sungai Barito', FALSE, 4),
-- Q54: Danau Toba
(54, 'Sumatera Barat', FALSE, 1), (54, 'Sumatera Utara', TRUE, 2), (54, 'Riau', FALSE, 3), (54, 'Jambi', FALSE, 4),
-- Q55: Borobudur
(55, 'Jawa Timur', FALSE, 1), (55, 'Jawa Tengah', TRUE, 2), (55, 'Yogyakarta', FALSE, 3), (55, 'Jawa Barat', FALSE, 4),
-- Q56: Komodo
(56, 'Nusa Tenggara Barat', FALSE, 1), (56, 'Nusa Tenggara Timur', TRUE, 2), (56, 'Bali', FALSE, 3), (56, 'Jawa Timur', FALSE, 4),
-- Q57: Prambanan
(57, 'Jawa Barat', FALSE, 1), (57, 'Jawa Tengah', FALSE, 2), (57, 'Yogyakarta', TRUE, 3), (57, 'Jawa Timur', FALSE, 4),
-- Q58: Derawan
(58, 'Kalimantan Timur', TRUE, 1), (58, 'Kalimantan Utara', FALSE, 2), (58, 'Sulawesi Utara', FALSE, 3), (58, 'Maluku Utara', FALSE, 4),
-- Q59: Raja Ampat
(59, 'Papua', FALSE, 1), (59, 'Papua Barat', TRUE, 2), (59, 'Maluku', FALSE, 3), (59, 'Maluku Utara', FALSE, 4),
-- Q60: Bunaken
(60, 'Sulawesi Tengah', FALSE, 1), (60, 'Sulawesi Utara', TRUE, 2), (60, 'Sulawesi Selatan', FALSE, 3), (60, 'Gorontalo', FALSE, 4),
-- Q61: Kawah Ijen
(61, 'Jawa Tengah', FALSE, 1), (61, 'Jawa Timur', TRUE, 2), (61, 'Bali', FALSE, 3), (61, 'Yogyakarta', FALSE, 4),
-- Q62: Tari Pendet
(62, 'Jawa Tengah', FALSE, 1), (62, 'Bali', TRUE, 2), (62, 'Nusa Tenggara Barat', FALSE, 3), (62, 'Yogyakarta', FALSE, 4),
-- Q63: Rumah Gadang
(63, 'Sumatera Utara', FALSE, 1), (63, 'Sumatera Barat', TRUE, 2), (63, 'Riau', FALSE, 3), (63, 'Jambi', FALSE, 4),
-- Q64: Tari Saman
(64, 'Aceh', TRUE, 1), (64, 'Sumatera Utara', FALSE, 2), (64, 'Sumatera Barat', FALSE, 3), (64, 'Riau', FALSE, 4),
-- Q65: Wayang Kulit
(65, 'Jawa Barat', FALSE, 1), (65, 'Jawa Tengah', TRUE, 2), (65, 'Jawa Timur', FALSE, 3), (65, 'Yogyakarta', FALSE, 4),
-- Q66: Tongkonan
(66, 'Sulawesi Utara', FALSE, 1), (66, 'Sulawesi Tengah', FALSE, 2), (66, 'Sulawesi Selatan', TRUE, 3), (66, 'Sulawesi Tenggara', FALSE, 4),
-- Q67: Jaipong
(67, 'Jawa Barat', TRUE, 1), (67, 'Jawa Tengah', FALSE, 2), (67, 'Banten', FALSE, 3), (67, 'DKI Jakarta', FALSE, 4),
-- Q68: Angklung
(68, 'Jawa Tengah', FALSE, 1), (68, 'Jawa Barat', TRUE, 2), (68, 'Banten', FALSE, 3), (68, 'Yogyakarta', FALSE, 4),
-- Q69: Tari Kecak
(69, 'Jawa Timur', FALSE, 1), (69, 'Bali', TRUE, 2), (69, 'Nusa Tenggara Barat', FALSE, 3), (69, 'Yogyakarta', FALSE, 4),
-- Q70: Minyak sawit
(70, 'Riau', TRUE, 1), (70, 'Kalimantan Tengah', FALSE, 2), (70, 'Sumatera Utara', FALSE, 3), (70, 'Jambi', FALSE, 4),
-- Q71: Kopi
(71, 'Aceh', FALSE, 1), (71, 'Sumatera Utara', FALSE, 2), (71, 'Sumatera Selatan', TRUE, 3), (71, 'Lampung', FALSE, 4),
-- Q72: Batubara
(72, 'Kalimantan Timur', TRUE, 1), (72, 'Kalimantan Selatan', FALSE, 2), (72, 'Sumatera Selatan', FALSE, 3), (72, 'Riau', FALSE, 4),
-- Q73: Teh
(73, 'Jawa Barat', TRUE, 1), (73, 'Jawa Tengah', FALSE, 2), (73, 'Jawa Timur', FALSE, 3), (73, 'Sumatera Utara', FALSE, 4),
-- Q74: Bumi Sriwijaya
(74, 'Lampung', FALSE, 1), (74, 'Bengkulu', FALSE, 2), (74, 'Sumatera Selatan', TRUE, 3), (74, 'Jambi', FALSE, 4),
-- Q75: Kepulauan Rempah
(75, 'Kepulauan Seribu', FALSE, 1), (75, 'Kepulauan Rempah', TRUE, 2), (75, 'Kepulauan Dewata', FALSE, 3), (75, 'Kepulauan Sunda', FALSE, 4),
-- Q76: Majapahit
(76, 'Jawa Tengah', FALSE, 1), (76, 'Jawa Timur', TRUE, 2), (76, 'Yogyakarta', FALSE, 3), (76, 'Bali', FALSE, 4),
-- Q77: Mataram Islam
(77, 'Jawa Barat', FALSE, 1), (77, 'Jawa Tengah', TRUE, 2), (77, 'Yogyakarta', FALSE, 3), (77, 'Jawa Timur', FALSE, 4);

-- JAWABAN TRUE/FALSE (dimulai dari question_id 78)
INSERT INTO quiz_answers (question_id, answer_text, is_correct, order_number) VALUES
(78, 'Benar', TRUE, 1), (78, 'Salah', FALSE, 2),
(79, 'Benar', FALSE, 1), (79, 'Salah', TRUE, 2),
(80, 'Benar', FALSE, 1), (80, 'Salah', TRUE, 2),
(81, 'Benar', TRUE, 1), (81, 'Salah', FALSE, 2),
(82, 'Benar', TRUE, 1), (82, 'Salah', FALSE, 2),
(83, 'Benar', FALSE, 1), (83, 'Salah', TRUE, 2),
(84, 'Benar', FALSE, 1), (84, 'Salah', TRUE, 2),
(85, 'Benar', TRUE, 1), (85, 'Salah', FALSE, 2),
(86, 'Benar', TRUE, 1), (86, 'Salah', FALSE, 2),
(87, 'Benar', TRUE, 1), (87, 'Salah', FALSE, 2),
(88, 'Benar', FALSE, 1), (88, 'Salah', TRUE, 2),
(89, 'Benar', TRUE, 1), (89, 'Salah', FALSE, 2),
(90, 'Benar', TRUE, 1), (90, 'Salah', FALSE, 2),
(91, 'Benar', FALSE, 1), (91, 'Salah', TRUE, 2),
(92, 'Benar', FALSE, 1), (92, 'Salah', TRUE, 2),
(93, 'Benar', TRUE, 1), (93, 'Salah', FALSE, 2),
(94, 'Benar', TRUE, 1), (94, 'Salah', FALSE, 2),
(95, 'Benar', TRUE, 1), (95, 'Salah', FALSE, 2);

-- JAWABAN FILL BLANK (dimulai dari question_id 96)
INSERT INTO quiz_answers (question_id, answer_text, is_correct, order_number) VALUES
(96, 'bandung', TRUE, 1),
(97, 'jawa tengah', TRUE, 1),
(98, 'toba', TRUE, 1),
(99, 'jakarta', TRUE, 1),
(100, 'kalimantan', TRUE, 1),
(101, 'sulawesi selatan', TRUE, 1),
(102, 'kupang', TRUE, 1),
(103, 'jawa barat', TRUE, 1),
(104, 'kapuas', TRUE, 1),
(105, 'jaya', TRUE, 1),
(106, 'tanjung selor', TRUE, 1),
(107, 'manokwari', TRUE, 1),
(108, 'jawa timur', TRUE, 1);


-- ============================================
-- INSERT DATA ACHIEVEMENTS
-- ============================================

INSERT INTO achievements (name, description, category, requirement_type, requirement_value, exp_reward, coin_reward, badge_color) VALUES
('Penjelajah Pemula', 'Selesaikan 5 game pertama kali', 'game', 'games_completed', 5, 50, 25, 'bronze'),
('Penjelajah Handal', 'Selesaikan 25 game', 'game', 'games_completed', 25, 150, 75, 'silver'),
('Penjelajah Master', 'Selesaikan 100 game', 'game', 'games_completed', 100, 500, 250, 'gold'),
('Ahli Geografi', 'Pelajari semua materi geografis', 'learning', 'materials_completed', 4, 100, 50, 'blue'),
('Kolektor Provinsi', 'Kunjungi informasi 10 provinsi', 'exploration', 'provinces_visited', 10, 75, 35, 'green'),
('Penakluk Nusantara', 'Kunjungi informasi semua 38 provinsi', 'exploration', 'provinces_visited', 38, 300, 150, 'gold'),
('Juara Kuis', 'Dapatkan skor sempurna di 10 kuis', 'game', 'perfect_scores', 10, 200, 100, 'purple'),
('Cepat & Tepat', 'Selesaikan game dalam waktu kurang dari 1 menit', 'game', 'speed_completion', 1, 100, 50, 'red'),
('Pembelajar Rajin', 'Login selama 7 hari berturut-turut', 'special', 'login_streak', 7, 150, 75, 'orange'),
('Naik Level', 'Capai level 10', 'special', 'level_reached', 10, 250, 125, 'gold'),
('Kaya Raya', 'Kumpulkan 1000 koin', 'special', 'coins_collected', 1000, 200, 0, 'yellow'),
('Budayawan', 'Pelajari 20 budaya dari berbagai provinsi', 'learning', 'cultures_learned', 20, 150, 75, 'purple'),
('Petualang Sejati', 'Mainkan semua jenis game minimal 1 kali', 'game', 'all_games_played', 6, 200, 100, 'rainbow'),
('Konsisten', 'Login selama 30 hari berturut-turut', 'special', 'login_streak', 30, 500, 250, 'platinum'),
('Legenda Nusantara', 'Capai level 50', 'special', 'level_reached', 50, 1000, 500, 'diamond');

-- ============================================
-- INSERT DATA ADMIN PERMISSIONS
-- ============================================

-- Super Admin - Full Access
INSERT INTO admin_permissions (role, module, can_view, can_create, can_edit, can_delete) VALUES
('super_admin', 'dashboard', TRUE, TRUE, TRUE, TRUE),
('super_admin', 'users', TRUE, TRUE, TRUE, TRUE),
('super_admin', 'admins', TRUE, TRUE, TRUE, TRUE),
('super_admin', 'provinces', TRUE, TRUE, TRUE, TRUE),
('super_admin', 'games', TRUE, TRUE, TRUE, TRUE),
('super_admin', 'quiz', TRUE, TRUE, TRUE, TRUE),
('super_admin', 'materials', TRUE, TRUE, TRUE, TRUE),
('super_admin', 'achievements', TRUE, TRUE, TRUE, TRUE),
('super_admin', 'reports', TRUE, TRUE, TRUE, TRUE),
('super_admin', 'feedback', TRUE, TRUE, TRUE, TRUE),
('super_admin', 'settings', TRUE, TRUE, TRUE, TRUE),
('super_admin', 'logs', TRUE, TRUE, TRUE, TRUE),
('super_admin', 'backup', TRUE, TRUE, TRUE, TRUE),
('super_admin', 'content', TRUE, TRUE, TRUE, TRUE),
('super_admin', 'announcements', TRUE, TRUE, TRUE, TRUE);

-- Admin - Limited Access
INSERT INTO admin_permissions (role, module, can_view, can_create, can_edit, can_delete) VALUES
('admin', 'dashboard', TRUE, FALSE, FALSE, FALSE),
('admin', 'users', TRUE, TRUE, TRUE, FALSE),
('admin', 'admins', TRUE, FALSE, FALSE, FALSE),
('admin', 'provinces', TRUE, TRUE, TRUE, TRUE),
('admin', 'games', TRUE, TRUE, TRUE, TRUE),
('admin', 'quiz', TRUE, TRUE, TRUE, TRUE),
('admin', 'materials', TRUE, TRUE, TRUE, TRUE),
('admin', 'achievements', TRUE, TRUE, TRUE, TRUE),
('admin', 'reports', TRUE, TRUE, TRUE, FALSE),
('admin', 'feedback', TRUE, TRUE, TRUE, FALSE),
('admin', 'settings', TRUE, FALSE, TRUE, FALSE),
('admin', 'logs', TRUE, FALSE, FALSE, FALSE),
('admin', 'backup', TRUE, TRUE, FALSE, FALSE),
('admin', 'content', TRUE, TRUE, TRUE, TRUE),
('admin', 'announcements', TRUE, TRUE, TRUE, TRUE);

-- Moderator - View and Edit Only
INSERT INTO admin_permissions (role, module, can_view, can_create, can_edit, can_delete) VALUES
('moderator', 'dashboard', TRUE, FALSE, FALSE, FALSE),
('moderator', 'users', TRUE, FALSE, TRUE, FALSE),
('moderator', 'admins', FALSE, FALSE, FALSE, FALSE),
('moderator', 'provinces', TRUE, FALSE, TRUE, FALSE),
('moderator', 'games', TRUE, FALSE, TRUE, FALSE),
('moderator', 'quiz', TRUE, TRUE, TRUE, FALSE),
('moderator', 'materials', TRUE, TRUE, TRUE, FALSE),
('moderator', 'achievements', TRUE, FALSE, FALSE, FALSE),
('moderator', 'reports', TRUE, FALSE, TRUE, FALSE),
('moderator', 'feedback', TRUE, FALSE, TRUE, FALSE),
('moderator', 'settings', TRUE, FALSE, FALSE, FALSE),
('moderator', 'logs', TRUE, FALSE, FALSE, FALSE),
('moderator', 'backup', FALSE, FALSE, FALSE, FALSE),
('moderator', 'content', TRUE, TRUE, TRUE, FALSE),
('moderator', 'announcements', TRUE, TRUE, TRUE, FALSE);

-- ============================================
-- INSERT DATA ADMIN DEFAULT
-- ============================================

-- Password: admin123 (hashed dengan bcrypt)
INSERT INTO admins (username, email, password, full_name, role, phone) VALUES
('admin', 'admin@projekgame.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Super Admin', 'super_admin', '081234567890'),
('moderator', 'moderator@projekgame.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Moderator', 'moderator', '081234567891'),
('editor', 'editor@projekgame.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Content Editor', 'admin', '081234567892');

-- ============================================
-- INSERT DATA USER DEMO
-- ============================================

-- Password: demo123 (hashed dengan bcrypt)
INSERT INTO users (username, email, password, full_name, level, total_exp, total_coins) VALUES
('demo_user', 'demo@projekgame.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Demo User', 5, 450, 250),
('siswa1', 'siswa1@projekgame.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Siswa Satu', 3, 200, 100),
('siswa2', 'siswa2@projekgame.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Siswa Dua', 2, 100, 50);

-- ============================================
-- INSERT DATA CONTENT PAGES
-- ============================================

INSERT INTO content_pages (slug, title, content, meta_description, is_published, created_by) VALUES
('tentang-kami', 'Tentang Kami', 'Game Edukasi Provinsi Indonesia adalah platform pembelajaran interaktif yang dirancang untuk membantu siswa memahami keberagaman provinsi di Indonesia melalui permainan edukatif yang menyenangkan.', 'Pelajari lebih lanjut tentang platform Game Edukasi Provinsi Indonesia', TRUE, 1),
('panduan', 'Panduan Penggunaan', 'Panduan lengkap cara menggunakan platform, bermain game, dan memaksimalkan pembelajaran Anda.', 'Panduan lengkap menggunakan Game Edukasi Provinsi Indonesia', TRUE, 1),
('kebijakan-privasi', 'Kebijakan Privasi', 'Kami menghargai privasi Anda. Halaman ini menjelaskan bagaimana kami mengumpulkan, menggunakan, dan melindungi data pribadi Anda.', 'Kebijakan privasi Game Edukasi Provinsi Indonesia', TRUE, 1),
('syarat-ketentuan', 'Syarat dan Ketentuan', 'Dengan menggunakan platform ini, Anda setuju dengan syarat dan ketentuan yang berlaku.', 'Syarat dan ketentuan penggunaan platform', TRUE, 1);

-- ============================================
-- INSERT DATA ANNOUNCEMENTS
-- ============================================

INSERT INTO announcements (title, content, type, is_active, start_date, created_by) VALUES
('Selamat Datang!', 'Selamat datang di Game Edukasi Provinsi Indonesia! Mari belajar tentang keberagaman Indonesia dengan cara yang menyenangkan.', 'success', TRUE, NOW(), 1),
('Update Terbaru', 'Kami telah menambahkan 3 game baru dan 100+ soal kuis. Selamat bermain!', 'info', TRUE, NOW(), 1),
('Maintenance Terjadwal', 'Sistem akan menjalani maintenance pada hari Minggu, 00:00 - 02:00 WIB.', 'warning', FALSE, NULL, 1);

-- ============================================
-- INSERT DATA SETTINGS
-- ============================================

INSERT INTO settings (setting_key, setting_value, description) VALUES
('site_name', 'Game Edukasi Provinsi Indonesia', 'Nama website'),
('site_description', 'Platform pembelajaran interaktif tentang provinsi-provinsi di Indonesia', 'Deskripsi website'),
('site_email', 'info@projekgame.com', 'Email kontak website'),
('site_phone', '021-12345678', 'Nomor telepon kontak'),
('max_login_attempts', '5', 'Maksimal percobaan login'),
('session_timeout', '3600', 'Timeout sesi dalam detik'),
('admin_session_timeout', '7200', 'Timeout sesi admin dalam detik'),
('maintenance_mode', '0', 'Mode maintenance (0=off, 1=on)'),
('maintenance_message', 'Website sedang dalam perbaikan. Mohon kembali lagi nanti.', 'Pesan maintenance'),
('registration_enabled', '1', 'Registrasi user baru (0=off, 1=on)'),
('email_verification', '0', 'Verifikasi email (0=off, 1=on)'),
('exp_per_level', '100', 'EXP yang dibutuhkan per level'),
('coin_reward_multiplier', '1.0', 'Multiplier reward koin'),
('leaderboard_limit', '100', 'Jumlah user di leaderboard'),
('game_time_bonus', '10', 'Bonus poin untuk menyelesaikan game cepat'),
('max_file_upload', '5', 'Maksimal ukuran file upload (MB)'),
('allowed_file_types', 'jpg,jpeg,png,gif,pdf', 'Tipe file yang diizinkan'),
('backup_auto_enabled', '1', 'Backup otomatis (0=off, 1=on)'),
('backup_frequency', 'daily', 'Frekuensi backup (daily, weekly, monthly)'),
('log_retention_days', '90', 'Lama penyimpanan log (hari)');

-- ============================================
-- INSERT DATA WISATA POPULER
-- ============================================

INSERT INTO tourist_destinations (province_id, name, category, description, rating) VALUES
(1, 'Masjid Raya Baiturrahman', 'religi', 'Masjid bersejarah dengan arsitektur megah di Banda Aceh', 4.8),
(2, 'Danau Toba', 'alam', 'Danau vulkanik terbesar di Indonesia dengan Pulau Samosir di tengahnya', 4.9),
(3, 'Jam Gadang', 'sejarah', 'Menara jam ikonik di Bukittinggi, Sumatera Barat', 4.7),
(11, 'Monumen Nasional (Monas)', 'sejarah', 'Simbol kemerdekaan Indonesia di pusat Jakarta', 4.6),
(12, 'Kawah Putih', 'alam', 'Danau kawah dengan air berwarna putih kehijauan di Bandung', 4.7),
(14, 'Candi Borobudur', 'budaya', 'Candi Buddha terbesar di dunia, warisan UNESCO', 4.9),
(15, 'Keraton Yogyakarta', 'budaya', 'Istana Sultan Yogyakarta yang masih berfungsi', 4.8),
(16, 'Tugu Pahlawan', 'sejarah', 'Monumen perjuangan arek-arek Suroboyo', 4.7),
(28, 'Tanah Lot', 'budaya', 'Pura di atas batu karang di tepi laut', 4.8),
(28, 'Ubud', 'budaya', 'Pusat seni dan budaya Bali', 4.9),
(33, 'Raja Ampat', 'alam', 'Surga diving dengan keanekaragaman hayati laut terkaya', 5.0),
(30, 'Taman Nasional Komodo', 'alam', 'Habitat asli komodo, hewan purba yang masih hidup', 4.9);

-- ============================================
-- INSERT DATA SUMBER DAYA EKONOMI
-- ============================================

INSERT INTO economic_resources (province_id, category, name, description, production_value) VALUES
(1, 'pertanian', 'Padi', 'Aceh adalah penghasil padi berkualitas tinggi', '1.2 juta ton/tahun'),
(1, 'perikanan', 'Ikan Tuna', 'Perikanan tangkap di Samudra Hindia', '500 ribu ton/tahun'),
(2, 'perkebunan', 'Kelapa Sawit', 'Perkebunan kelapa sawit terluas di Sumatera', '5 juta ton/tahun'),
(3, 'pertanian', 'Kopi Arabica', 'Kopi berkualitas tinggi dari dataran tinggi', '50 ribu ton/tahun'),
(4, 'pertambangan', 'Minyak Bumi', 'Ladang minyak Duri dan Minas', '300 ribu barel/hari'),
(4, 'perkebunan', 'Kelapa Sawit', 'Produsen CPO terbesar di Indonesia', '8 juta ton/tahun'),
(7, 'pertambangan', 'Batubara', 'Tambang batubara Bukit Asam', '20 juta ton/tahun'),
(8, 'pertambangan', 'Timah', 'Penghasil timah terbesar di Indonesia', '70 ribu ton/tahun'),
(11, 'jasa', 'Keuangan & Perbankan', 'Pusat keuangan dan bisnis Indonesia', 'Rp 2.000 triliun/tahun'),
(12, 'industri', 'Tekstil & Garmen', 'Industri tekstil terbesar di Indonesia', 'Rp 150 triliun/tahun'),
(14, 'pariwisata', 'Wisata Budaya', 'Borobudur, Prambanan, dan destinasi budaya', 'Rp 50 triliun/tahun'),
(20, 'pertambangan', 'Batubara', 'Produsen batubara terbesar di Indonesia', '100 juta ton/tahun'),
(28, 'pariwisata', 'Wisata Internasional', 'Destinasi wisata nomor 1 Indonesia', 'Rp 80 triliun/tahun'),
(33, 'pertambangan', 'Emas & Tembaga', 'Tambang Grasberg, salah satu terbesar di dunia', 'USD 3 miliar/tahun');

-- ============================================
-- INSERT DATA SUKU BANGSA
-- ============================================

INSERT INTO ethnic_groups (province_id, name, population_percentage, language) VALUES
(1, 'Aceh', 85.5, 'Bahasa Aceh'),
(1, 'Gayo', 8.2, 'Bahasa Gayo'),
(2, 'Batak Toba', 35.0, 'Bahasa Batak Toba'),
(2, 'Batak Karo', 18.0, 'Bahasa Karo'),
(2, 'Melayu', 15.0, 'Bahasa Melayu'),
(3, 'Minangkabau', 88.0, 'Bahasa Minangkabau'),
(11, 'Betawi', 28.0, 'Bahasa Betawi'),
(11, 'Jawa', 35.0, 'Bahasa Jawa'),
(11, 'Sunda', 15.0, 'Bahasa Sunda'),
(12, 'Sunda', 75.0, 'Bahasa Sunda'),
(14, 'Jawa', 98.0, 'Bahasa Jawa'),
(28, 'Bali', 89.0, 'Bahasa Bali'),
(33, 'Dani', 25.0, 'Bahasa Dani'),
(33, 'Asmat', 15.0, 'Bahasa Asmat');

-- ============================================
-- VIEWS UNTUK REPORTING
-- ============================================

-- View untuk statistik user
CREATE VIEW v_user_statistics AS
SELECT 
    u.user_id,
    u.username,
    u.full_name,
    u.level,
    u.total_exp,
    u.total_coins,
    COUNT(DISTINCT gs.game_id) as games_played,
    COUNT(gs.session_id) as total_sessions,
    AVG(gs.score) as average_score,
    COUNT(ua.achievement_id) as achievements_unlocked
FROM users u
LEFT JOIN game_sessions gs ON u.user_id = gs.user_id
LEFT JOIN user_achievements ua ON u.user_id = ua.user_id
GROUP BY u.user_id;

-- View untuk statistik game
CREATE VIEW v_game_statistics AS
SELECT 
    g.game_id,
    g.name,
    g.slug,
    g.difficulty,
    COUNT(gs.session_id) as total_plays,
    AVG(gs.score) as average_score,
    MAX(gs.score) as highest_score,
    AVG(gs.time_taken) as average_time
FROM games g
LEFT JOIN game_sessions gs ON g.game_id = gs.game_id
GROUP BY g.game_id;

-- View untuk provinsi populer
CREATE VIEW v_popular_provinces AS
SELECT 
    p.province_id,
    p.name,
    p.capital,
    p.region,
    COUNT(DISTINCT up.user_id) as visitors,
    AVG(up.completion_percentage) as avg_completion
FROM provinces p
LEFT JOIN user_progress up ON p.province_id = up.province_id
GROUP BY p.province_id
ORDER BY visitors DESC;

-- View untuk admin dashboard statistics
CREATE VIEW v_admin_dashboard AS
SELECT 
    (SELECT COUNT(*) FROM users WHERE is_active = TRUE) as total_users,
    (SELECT COUNT(*) FROM users WHERE DATE(created_at) = CURDATE()) as new_users_today,
    (SELECT COUNT(*) FROM users WHERE last_login >= DATE_SUB(NOW(), INTERVAL 7 DAY)) as active_users_week,
    (SELECT COUNT(*) FROM provinces) as total_provinces,
    (SELECT COUNT(*) FROM games WHERE is_active = TRUE) as total_games,
    (SELECT COUNT(*) FROM game_sessions WHERE DATE(played_at) = CURDATE()) as games_played_today,
    (SELECT COUNT(*) FROM quiz_questions WHERE is_active = TRUE) as total_questions,
    (SELECT COUNT(*) FROM achievements) as total_achievements,
    (SELECT COUNT(*) FROM reports WHERE status = 'pending') as pending_reports,
    (SELECT COUNT(*) FROM feedback WHERE is_reviewed = FALSE) as unreviewed_feedback,
    (SELECT AVG(rating) FROM feedback) as avg_feedback_rating;

-- View untuk user activity
CREATE VIEW v_user_activity AS
SELECT 
    u.user_id,
    u.username,
    u.full_name,
    u.email,
    u.level,
    u.total_exp,
    u.total_coins,
    u.last_login,
    COUNT(DISTINCT gs.game_id) as unique_games_played,
    COUNT(gs.session_id) as total_sessions,
    COALESCE(SUM(gs.score), 0) as total_score,
    COALESCE(AVG(gs.score), 0) as avg_score
FROM users u
LEFT JOIN game_sessions gs ON u.user_id = gs.user_id
GROUP BY u.user_id;

-- View untuk game performance
CREATE VIEW v_game_performance AS
SELECT 
    g.game_id,
    g.name,
    g.slug,
    g.difficulty,
    g.play_count,
    COUNT(gs.session_id) as total_sessions,
    COUNT(DISTINCT gs.user_id) as unique_players,
    COALESCE(AVG(gs.score), 0) as avg_score,
    COALESCE(MAX(gs.score), 0) as highest_score,
    COALESCE(AVG(gs.time_taken), 0) as avg_time,
    COALESCE(AVG(f.rating), 0) as avg_rating,
    COUNT(f.feedback_id) as total_feedback
FROM games g
LEFT JOIN game_sessions gs ON g.game_id = gs.game_id
LEFT JOIN feedback f ON g.game_id = f.game_id
GROUP BY g.game_id;

-- ============================================
-- STORED PROCEDURES
-- ============================================

DELIMITER //

-- Procedure untuk update level user
CREATE PROCEDURE update_user_level(IN p_user_id INT)
BEGIN
    DECLARE current_exp INT;
    DECLARE exp_needed INT;
    DECLARE new_level INT;
    
    SELECT total_exp INTO current_exp FROM users WHERE user_id = p_user_id;
    SELECT CAST(setting_value AS UNSIGNED) INTO exp_needed FROM settings WHERE setting_key = 'exp_per_level';
    
    SET new_level = FLOOR(current_exp / exp_needed) + 1;
    
    UPDATE users SET level = new_level WHERE user_id = p_user_id;
END //

-- Procedure untuk update leaderboard
CREATE PROCEDURE update_leaderboard()
BEGIN
    TRUNCATE TABLE leaderboard;
    
    INSERT INTO leaderboard (user_id, total_score, total_games_played, average_score, rank_position)
    SELECT 
        u.user_id,
        COALESCE(SUM(gs.score), 0) as total_score,
        COUNT(gs.session_id) as total_games_played,
        COALESCE(AVG(gs.score), 0) as average_score,
        0 as rank_position
    FROM users u
    LEFT JOIN game_sessions gs ON u.user_id = gs.user_id
    GROUP BY u.user_id
    ORDER BY total_score DESC;
    
    SET @rank = 0;
    UPDATE leaderboard SET rank_position = (@rank := @rank + 1) ORDER BY total_score DESC;
END //

-- Procedure untuk generate daily statistics
CREATE PROCEDURE generate_daily_stats(IN p_date DATE)
BEGIN
    INSERT INTO system_stats (stat_date, total_users, new_users, active_users, total_games_played, total_page_views)
    SELECT 
        p_date,
        (SELECT COUNT(*) FROM users WHERE is_active = TRUE),
        (SELECT COUNT(*) FROM users WHERE DATE(created_at) = p_date),
        (SELECT COUNT(DISTINCT user_id) FROM game_sessions WHERE DATE(played_at) = p_date),
        (SELECT COUNT(*) FROM game_sessions WHERE DATE(played_at) = p_date),
        (SELECT COUNT(*) FROM activity_logs WHERE DATE(created_at) = p_date AND action = 'page_view')
    ON DUPLICATE KEY UPDATE
        total_users = VALUES(total_users),
        new_users = VALUES(new_users),
        active_users = VALUES(active_users),
        total_games_played = VALUES(total_games_played),
        total_page_views = VALUES(total_page_views);
END //

-- Procedure untuk ban/unban user
CREATE PROCEDURE toggle_user_status(IN p_user_id INT, IN p_admin_id INT)
BEGIN
    DECLARE current_status BOOLEAN;
    DECLARE user_name VARCHAR(50);
    
    SELECT is_active, username INTO current_status, user_name FROM users WHERE user_id = p_user_id;
    
    UPDATE users SET is_active = NOT current_status WHERE user_id = p_user_id;
    
    INSERT INTO activity_logs (admin_id, action, description)
    VALUES (p_admin_id, 'user_status_change', 
            CONCAT('Changed status of user ', user_name, ' to ', IF(current_status, 'inactive', 'active')));
END //

-- Procedure untuk delete user dan semua data terkait
CREATE PROCEDURE delete_user_complete(IN p_user_id INT, IN p_admin_id INT)
BEGIN
    DECLARE user_name VARCHAR(50);
    
    SELECT username INTO user_name FROM users WHERE user_id = p_user_id;
    
    -- Log aktivitas sebelum delete
    INSERT INTO activity_logs (admin_id, action, description)
    VALUES (p_admin_id, 'user_deleted', CONCAT('Deleted user: ', user_name));
    
    -- Delete user (cascade akan menghapus data terkait)
    DELETE FROM users WHERE user_id = p_user_id;
END //

-- Procedure untuk cleanup old logs
CREATE PROCEDURE cleanup_old_logs(IN p_days INT)
BEGIN
    DELETE FROM activity_logs WHERE created_at < DATE_SUB(NOW(), INTERVAL p_days DAY);
    DELETE FROM admin_sessions WHERE expires_at < NOW();
END //

DELIMITER ;

-- ============================================
-- TRIGGERS
-- ============================================

DELIMITER //

-- Trigger untuk log aktivitas saat user login
CREATE TRIGGER after_user_login
AFTER UPDATE ON users
FOR EACH ROW
BEGIN
    IF NEW.last_login != OLD.last_login THEN
        INSERT INTO activity_logs (user_id, action, description)
        VALUES (NEW.user_id, 'login', CONCAT('User ', NEW.username, ' logged in'));
    END IF;
END //

-- Trigger untuk update play count game
CREATE TRIGGER after_game_session
AFTER INSERT ON game_sessions
FOR EACH ROW
BEGIN
    UPDATE games SET play_count = play_count + 1 WHERE game_id = NEW.game_id;
END //

-- Trigger untuk log admin login
CREATE TRIGGER after_admin_login
AFTER UPDATE ON admins
FOR EACH ROW
BEGIN
    IF NEW.last_login != OLD.last_login THEN
        INSERT INTO activity_logs (admin_id, action, description)
        VALUES (NEW.admin_id, 'admin_login', CONCAT('Admin ', NEW.username, ' logged in'));
    END IF;
END //

-- Trigger untuk log perubahan provinsi
CREATE TRIGGER after_province_update
AFTER UPDATE ON provinces
FOR EACH ROW
BEGIN
    INSERT INTO activity_logs (action, description)
    VALUES ('province_updated', CONCAT('Province ', NEW.name, ' was updated'));
END //

-- Trigger untuk log perubahan game
CREATE TRIGGER after_game_update
AFTER UPDATE ON games
FOR EACH ROW
BEGIN
    INSERT INTO activity_logs (action, description)
    VALUES ('game_updated', CONCAT('Game ', NEW.name, ' was updated'));
END //

-- Trigger untuk log quiz question changes
CREATE TRIGGER after_quiz_insert
AFTER INSERT ON quiz_questions
FOR EACH ROW
BEGIN
    INSERT INTO activity_logs (action, description)
    VALUES ('quiz_created', CONCAT('New quiz question created: ID ', NEW.question_id));
END //

DELIMITER ;

-- ============================================
-- INDEXES TAMBAHAN UNTUK PERFORMA
-- ============================================

CREATE INDEX idx_game_sessions_score ON game_sessions(score DESC);
CREATE INDEX idx_user_level ON users(level DESC);
CREATE INDEX idx_provinces_region ON provinces(region);
CREATE INDEX idx_quiz_difficulty ON quiz_questions(difficulty);

-- ============================================
-- INSERT SAMPLE DATA UNTUK TESTING
-- ============================================

-- Sample Reports
INSERT INTO reports (user_id, report_type, subject, description, status, priority) VALUES
(1, 'bug', 'Error saat load game', 'Game Memory Match tidak bisa dimuat di browser Safari', 'pending', 'high'),
(2, 'content', 'Informasi provinsi kurang lengkap', 'Data ekonomi Provinsi Papua belum lengkap', 'in_progress', 'medium'),
(3, 'game', 'Skor tidak tersimpan', 'Setelah menyelesaikan Quick Quiz, skor tidak tersimpan', 'pending', 'critical');

-- Sample Feedback
INSERT INTO feedback (user_id, game_id, rating, comment) VALUES
(1, 1, 5, 'Game Memory Match sangat seru dan membantu mengingat provinsi!'),
(2, 3, 4, 'Quick Quiz bagus, tapi perlu lebih banyak soal'),
(3, 2, 5, 'Province Puzzle sangat menantang dan edukatif'),
(1, 4, 4, 'Speed Match oke, tapi waktu terlalu singkat'),
(2, 5, 5, 'Speed Type melatih kecepatan mengetik sambil belajar');

-- Sample System Stats (7 hari terakhir)
INSERT INTO system_stats (stat_date, total_users, new_users, active_users, total_games_played, total_page_views) VALUES
(DATE_SUB(CURDATE(), INTERVAL 6 DAY), 3, 1, 2, 15, 45),
(DATE_SUB(CURDATE(), INTERVAL 5 DAY), 3, 0, 3, 22, 67),
(DATE_SUB(CURDATE(), INTERVAL 4 DAY), 4, 1, 3, 18, 54),
(DATE_SUB(CURDATE(), INTERVAL 3 DAY), 5, 1, 4, 28, 89),
(DATE_SUB(CURDATE(), INTERVAL 2 DAY), 6, 1, 5, 35, 102),
(DATE_SUB(CURDATE(), INTERVAL 1 DAY), 8, 2, 6, 42, 125),
(CURDATE(), 10, 2, 8, 38, 98);

-- ============================================
-- SELESAI
-- ============================================

-- Tampilkan ringkasan database
SELECT 'Database projek_game berhasil dibuat!' as Status;
SELECT '========================================' as '';
SELECT 'RINGKASAN DATABASE' as '';
SELECT '========================================' as '';
SELECT COUNT(*) as 'Total Provinsi' FROM provinces;
SELECT COUNT(*) as 'Total Games' FROM games;
SELECT COUNT(*) as 'Total Soal Kuis' FROM quiz_questions;
SELECT COUNT(*) as 'Total Achievements' FROM achievements;
SELECT COUNT(*) as 'Total Materi' FROM learning_materials;
SELECT COUNT(*) as 'Total Kompetensi' FROM competencies;
SELECT COUNT(*) as 'Total Admin' FROM admins;
SELECT COUNT(*) as 'Total Users' FROM users;
SELECT COUNT(*) as 'Total Permissions' FROM admin_permissions;
SELECT COUNT(*) as 'Total Settings' FROM settings;
SELECT '========================================' as '';
SELECT 'Admin Login:' as '';
SELECT 'Username: admin | Password: admin123 | Role: Super Admin' as '';
SELECT 'Username: moderator | Password: admin123 | Role: Moderator' as '';
SELECT 'Username: editor | Password: admin123 | Role: Admin' as '';
