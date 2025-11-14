<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

try {
    $stmt = $pdo->query("
        SELECT 
            p.name,
            COUNT(pl.user_id) as learn_count
        FROM provinces p
        LEFT JOIN province_learning pl ON p.province_id = pl.province_id
        GROUP BY p.province_id, p.name
        ORDER BY learn_count DESC
        LIMIT 10
    ");
    
    $data = $stmt->fetchAll();
    
    $response = [
        'labels' => array_map(function($row) {
            return $row['name'];
        }, $data),
        'values' => array_map(function($row) {
            return (int)$row['learn_count'];
        }, $data)
    ];
    
    echo json_encode($response);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
