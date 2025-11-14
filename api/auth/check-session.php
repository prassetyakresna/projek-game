<?php
require_once '../config.php';

if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT user_id, username, email, full_name, level, total_exp, total_coins, avatar FROM users WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    
    if ($user) {
        jsonResponse(true, 'Session active', $user);
    }
}

jsonResponse(false, 'No active session');
