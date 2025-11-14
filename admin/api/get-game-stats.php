<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

try {
    $stmt = $pdo->query("
        SELECT 
            name,
            play_count
        FROM games
        WHERE is_active = 1
        ORDER BY play_count DESC
        LIMIT 6
    ");
    
    $data = $stmt->fetchAll();
    
    $response = [
        'labels' => array_map(function($row) {
            return $row['name'];
        }, $data),
        'values' => array_map(function($row) {
            return (int)$row['play_count'];
        }, $data)
    ];
    
    echo json_encode($response);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
