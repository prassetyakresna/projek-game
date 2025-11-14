<?php
require_once '../config.php';

$category = $_GET['category'] ?? 'all';

if ($category === 'all') {
    $stmt = $pdo->query("SELECT * FROM learning_materials WHERE is_active = 1 ORDER BY order_number");
} else {
    $stmt = $pdo->prepare("SELECT * FROM learning_materials WHERE category = ? AND is_active = 1 ORDER BY order_number");
    $stmt->execute([$category]);
}

$materials = $stmt->fetchAll();
jsonResponse(true, 'Data materi berhasil diambil', $materials);
