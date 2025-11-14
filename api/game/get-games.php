<?php
require_once '../config.php';

$stmt = $pdo->query("SELECT * FROM games WHERE is_active = 1 ORDER BY game_id");
$games = $stmt->fetchAll();

jsonResponse(true, 'Data games berhasil diambil', $games);
