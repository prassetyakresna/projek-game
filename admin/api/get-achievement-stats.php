<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

try {
    $stmt = $pdo->query("
        SELECT 
            a.name,
            COUNT(ua.user_id) as unlock_count
        FROM achievements a
        LEFT JOIN user_achievements ua ON a.achievement_id = ua.achievement_id
        GROUP BY a.achievement_id, a.name
        ORDER BY unlock_count DESC
        LIMIT 8
    ");
    
    $data = $stmt->fetchAll();
    
    $response = [
        'labels' => array_map(function($row) {
            return $row['name'];
        }, $data),
        'values' => array_map(function($row) {
            return (int)$row['unlock_count'];
        }, $data)
    ];
    
    echo json_encode($response);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
