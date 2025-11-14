<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

try {
    $stmt = $pdo->query("
        SELECT 
            stat_date,
            active_users,
            new_users
        FROM system_stats
        ORDER BY stat_date DESC
        LIMIT 7
    ");
    
    $data = $stmt->fetchAll();
    $data = array_reverse($data);
    
    $response = [
        'labels' => array_map(function($row) {
            return date('d M', strtotime($row['stat_date']));
        }, $data),
        'activeUsers' => array_map(function($row) {
            return (int)$row['active_users'];
        }, $data),
        'newUsers' => array_map(function($row) {
            return (int)$row['new_users'];
        }, $data)
    ];
    
    echo json_encode($response);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
