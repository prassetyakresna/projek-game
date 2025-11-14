<?php
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Invalid request method');
}

$data = json_decode(file_get_contents('php://input'), true);
$user_id = $_SESSION['user_id'] ?? null;
$game_id = intval($data['game_id'] ?? 0);
$score = intval($data['score'] ?? 0);
$time_taken = intval($data['time_taken'] ?? 0);
$completed = boolval($data['completed'] ?? false);
$level = intval($data['level'] ?? 1);

if (!$user_id) {
    jsonResponse(false, 'User belum login');
}

if ($game_id <= 0 || $score < 0) {
    jsonResponse(false, 'Data tidak valid');
}

$stmt = $pdo->prepare("SELECT exp_reward, coin_reward FROM games WHERE game_id = ?");
$stmt->execute([$game_id]);
$game = $stmt->fetch();

if (!$game) {
    jsonResponse(false, 'Game tidak ditemukan');
}

$exp_earned = $completed ? $game['exp_reward'] : 0;
$coins_earned = $completed ? $game['coin_reward'] : 0;

$stmt = $pdo->prepare("INSERT INTO game_sessions (user_id, game_id, score, time_taken, exp_earned, coins_earned, completed) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->execute([$user_id, $game_id, $score, $time_taken, $exp_earned, $coins_earned, $completed ? 1 : 0]);

if ($completed) {
    $pdo->prepare("UPDATE users SET total_exp = total_exp + ?, total_coins = total_coins + ? WHERE user_id = ?")->execute([$exp_earned, $coins_earned, $user_id]);
}

jsonResponse(true, 'Skor berhasil disimpan', ['exp_earned' => $exp_earned, 'coins_earned' => $coins_earned]);
