<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

try {
    $stmt = $pdo->query("
        SELECT 
            g.name,
            AVG(gs.score) as avg_score,
            MAX(gs.score) as max_score,
            MIN(gs.score) as min_score
        FROM games g
        LEFT JOIN game_sessions gs ON g.game_id = gs.game_id
        WHERE g.is_active = 1 AND gs.score IS NOT NULL
        GROUP BY g.game_id, g.name
        ORDER BY avg_score DESC
    ");
    
    $data = $stmt->fetchAll();
    
    $response = [
        'labels' => array_map(function($row) {
            return $row['name'];
        }, $data),
        'avgScores' => array_map(function($row) {
            return round((float)$row['avg_score'], 2);
        }, $data),
        'maxScores' => array_map(function($row) {
            return (int)$row['max_score'];
        }, $data),
        'minScores' => array_map(function($row) {
            return (int)$row['min_score'];
        }, $data)
    ];
    
    echo json_encode($response);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
