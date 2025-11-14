<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

try {
    $stmt = $pdo->query("
        SELECT 
            rating,
            COUNT(*) as count
        FROM feedback
        WHERE rating IS NOT NULL
        GROUP BY rating
        ORDER BY rating ASC
    ");
    
    $data = $stmt->fetchAll();
    
    $response = [
        'labels' => array_map(function($row) {
            return $row['rating'] . ' Bintang';
        }, $data),
        'values' => array_map(function($row) {
            return (int)$row['count'];
        }, $data)
    ];
    
    echo json_encode($response);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
