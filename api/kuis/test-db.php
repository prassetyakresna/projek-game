<?php
require_once '../config.php';

// Test koneksi
echo "Database connection: OK<br>";

// Cek jumlah soal
$stmt = $pdo->query("SELECT COUNT(*) as total FROM quiz_questions WHERE is_active = 1");
$result = $stmt->fetch();
echo "Total questions: " . $result['total'] . "<br>";

// Cek jumlah jawaban
$stmt = $pdo->query("SELECT COUNT(*) as total FROM quiz_answers");
$result = $stmt->fetch();
echo "Total answers: " . $result['total'] . "<br>";

// Ambil 1 soal sample
$stmt = $pdo->query("SELECT q.*, GROUP_CONCAT(CONCAT(a.answer_text, ':', a.is_correct) SEPARATOR '|') as answers 
                     FROM quiz_questions q 
                     LEFT JOIN quiz_answers a ON q.question_id = a.question_id 
                     WHERE q.is_active = 1 
                     GROUP BY q.question_id 
                     LIMIT 1");
$question = $stmt->fetch();

echo "<br>Sample question:<br>";
echo "<pre>";
print_r($question);
echo "</pre>";
