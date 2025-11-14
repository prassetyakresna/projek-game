<?php
require_once '../config.php';

$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    jsonResponse(false, 'User belum login');
}

$stmt = $pdo->prepare("SELECT user_id, username, email, full_name, avatar, level, total_exp, total_coins, created_at, last_login FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    jsonResponse(false, 'User tidak ditemukan');
}

$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM game_sessions WHERE user_id = ?");
$stmt->execute([$user_id]);
$user['total_games'] = $stmt->fetch()['total'];

$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM user_achievements WHERE user_id = ?");
$stmt->execute([$user_id]);
$user['total_achievements'] = $stmt->fetch()['total'];

jsonResponse(true, 'Profile berhasil diambil', $user);
