<?php
require_once '../config.php';

$type = $_GET['type'] ?? 'all';

$sql = "SELECT c.*, GROUP_CONCAT(
            CONCAT(cd.detail_id, ':|:', cd.sub_title, ':|:', cd.content, ':|:', cd.order_number) 
            ORDER BY cd.order_number 
            SEPARATOR '|:|'
        ) as details
        FROM competencies c
        LEFT JOIN competency_details cd ON c.competency_id = cd.competency_id
        WHERE c.is_active = 1";

if ($type !== 'all') {
    $sql .= " AND c.type = :type";
}

$sql .= " GROUP BY c.competency_id ORDER BY c.order_number";

$stmt = $pdo->prepare($sql);
if ($type !== 'all') {
    $stmt->bindValue(':type', $type);
}
$stmt->execute();

$competencies = $stmt->fetchAll();

foreach ($competencies as &$comp) {
    $details = [];
    if ($comp['details']) {
        foreach (explode('|:|', $comp['details']) as $detail) {
            if (empty($detail)) continue;
            $parts = explode(':|:', $detail, 4);
            if (count($parts) >= 4) {
                list($id, $title, $content, $order) = $parts;
                $details[] = [
                    'detail_id' => intval($id),
                    'sub_title' => $title,
                    'content' => $content,
                    'order_number' => intval($order)
                ];
            }
        }
    }
    $comp['details'] = $details;
}

jsonResponse(true, 'Data kompetensi berhasil diambil', $competencies);
