<?php
require_once '../config.php';

$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    jsonResponse(false, 'User belum login');
}

$stmt = $pdo->prepare("
    SELECT gs.*, g.name as game_name, g.slug 
    FROM game_sessions gs 
    JOIN games g ON gs.game_id = g.game_id 
    WHERE gs.user_id = ? 
    ORDER BY gs.played_at DESC 
    LIMIT 50
");
$stmt->execute([$user_id]);
$history = $stmt->fetchAll();

jsonResponse(true, 'History berhasil diambil', $history);
