<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

try {
    $stmt = $pdo->query("
        SELECT 
            g.name,
            AVG(gs.play_duration) as avg_duration
        FROM games g
        LEFT JOIN game_sessions gs ON g.game_id = gs.game_id
        WHERE g.is_active = 1
        GROUP BY g.game_id, g.name
        ORDER BY avg_duration DESC
        LIMIT 7
    ");
    
    $data = $stmt->fetchAll();
    
    $response = [
        'labels' => array_map(function($row) {
            return $row['name'];
        }, $data),
        'values' => array_map(function($row) {
            return round((float)$row['avg_duration'] / 60, 2);
        }, $data)
    ];
    
    echo json_encode($response);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
