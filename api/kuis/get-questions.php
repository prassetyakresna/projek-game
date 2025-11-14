<?php
require_once '../config.php';

$difficulty = $_GET['difficulty'] ?? 'all';
$limit = intval($_GET['limit'] ?? 15);
$type = $_GET['type'] ?? 'all';

$sql = "SELECT q.*, GROUP_CONCAT(CONCAT(a.answer_id, ':', a.answer_text, ':', a.is_correct, ':', a.order_number) SEPARATOR '|') as answers 
        FROM quiz_questions q 
        LEFT JOIN quiz_answers a ON q.question_id = a.question_id 
        WHERE q.is_active = 1";

if ($difficulty !== 'all') {
    $sql .= " AND q.difficulty = :difficulty";
}

if ($type !== 'all') {
    $sql .= " AND q.question_type = :type";
}

$sql .= " GROUP BY q.question_id ORDER BY RAND() LIMIT :limit";

$stmt = $pdo->prepare($sql);
if ($difficulty !== 'all') {
    $stmt->bindValue(':difficulty', $difficulty);
}
if ($type !== 'all') {
    $stmt->bindValue(':type', $type);
}
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->execute();

$questions = $stmt->fetchAll();

foreach ($questions as &$question) {
    $answers = [];
    if ($question['answers']) {
        $answerList = [];
        foreach (explode('|', $question['answers']) as $ans) {
            if (empty($ans)) continue;
            $parts = explode(':', $ans, 4);
            if (count($parts) >= 4) {
                list($id, $text, $correct, $order) = $parts;
                $answerList[] = [
                    'id' => intval($id), 
                    'text' => $text, 
                    'is_correct' => $correct == '1', 
                    'order' => intval($order)
                ];
            }
        }
        usort($answerList, function($a, $b) { return $a['order'] - $b['order']; });
        $answers = $answerList;
    }
    $question['options'] = $answers;
    unset($question['answers']);
}

jsonResponse(true, 'Soal berhasil diambil', $questions);
