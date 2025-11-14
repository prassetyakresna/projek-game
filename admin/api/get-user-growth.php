<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

try {
    $stmt = $pdo->query("
        SELECT 
            DATE_FORMAT(created_at, '%Y-%m') as month,
            COUNT(*) as total_users
        FROM users
        WHERE created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
        GROUP BY DATE_FORMAT(created_at, '%Y-%m')
        ORDER BY month ASC
    ");
    
    $data = $stmt->fetchAll();
    $cumulative = 0;
    
    $response = [
        'labels' => array_map(function($row) {
            return date('M Y', strtotime($row['month'] . '-01'));
        }, $data),
        'values' => array_map(function($row) use (&$cumulative) {
            $cumulative += (int)$row['total_users'];
            return $cumulative;
        }, $data)
    ];
    
    echo json_encode($response);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
