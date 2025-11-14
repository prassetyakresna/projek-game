<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'projek_game');

// Site Configuration
define('SITE_NAME', 'Game Edukasi Provinsi Indonesia');
define('SITE_URL', 'http://localhost/projek_game');
define('ADMIN_URL', SITE_URL . '/admin');

// Session Configuration
define('SESSION_TIMEOUT', 7200); // 2 hours

// Database Connection
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Helper Functions
function getDashboardStats() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM v_admin_dashboard LIMIT 1");
    return $stmt->fetch();
}

function getRecentActivities($limit = 10) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT * FROM activity_logs 
        ORDER BY created_at DESC 
        LIMIT :limit
    ");
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function getTopUsers($limit = 10) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT user_id, username, level, total_exp, total_coins 
        FROM users 
        WHERE is_active = 1 
        ORDER BY total_exp DESC 
        LIMIT :limit
    ");
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function getPendingReports($limit = 5) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT * FROM reports 
        WHERE status = 'pending' 
        ORDER BY created_at DESC 
        LIMIT :limit
    ");
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function getActivityIcon($action) {
    $icons = [
        'login' => 'fas fa-sign-in-alt',
        'admin_login' => 'fas fa-user-shield',
        'user_created' => 'fas fa-user-plus',
        'user_deleted' => 'fas fa-user-minus',
        'game_updated' => 'fas fa-gamepad',
        'province_updated' => 'fas fa-map-marked-alt',
        'quiz_created' => 'fas fa-question-circle',
        'default' => 'fas fa-info-circle'
    ];
    return $icons[$action] ?? $icons['default'];
}

function getActivityIconClass($action) {
    $classes = [
        'login' => 'success',
        'admin_login' => 'primary',
        'user_created' => 'success',
        'user_deleted' => 'danger',
        'game_updated' => 'info',
        'province_updated' => 'warning',
        'quiz_created' => 'primary',
        'default' => 'primary'
    ];
    return $classes[$action] ?? $classes['default'];
}

function timeAgo($datetime) {
    $timestamp = strtotime($datetime);
    $diff = time() - $timestamp;
    
    if ($diff < 60) return $diff . ' detik yang lalu';
    if ($diff < 3600) return floor($diff / 60) . ' menit yang lalu';
    if ($diff < 86400) return floor($diff / 3600) . ' jam yang lalu';
    if ($diff < 604800) return floor($diff / 86400) . ' hari yang lalu';
    
    return date('d M Y H:i', $timestamp);
}
