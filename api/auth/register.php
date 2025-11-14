<?php
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Invalid request method');
}

$data = json_decode(file_get_contents('php://input'), true);
$username = trim($data['username'] ?? '');
$email = trim($data['email'] ?? '');
$password = $data['password'] ?? '';
$full_name = trim($data['full_name'] ?? '');

if (empty($username) || empty($email) || empty($password) || empty($full_name)) {
    jsonResponse(false, 'Semua field harus diisi');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse(false, 'Email tidak valid');
}

if (strlen($password) < 6) {
    jsonResponse(false, 'Password minimal 6 karakter');
}

$stmt = $pdo->prepare("SELECT user_id FROM users WHERE username = ? OR email = ?");
$stmt->execute([$username, $email]);
if ($stmt->fetch()) {
    jsonResponse(false, 'Username atau email sudah terdaftar');
}

$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO users (username, email, password, full_name) VALUES (?, ?, ?, ?)");

if ($stmt->execute([$username, $email, $hashed_password, $full_name])) {
    $user_id = $pdo->lastInsertId();
    $_SESSION['user_id'] = $user_id;
    $_SESSION['username'] = $username;
    jsonResponse(true, 'Registrasi berhasil', ['user_id' => $user_id, 'username' => $username]);
} else {
    jsonResponse(false, 'Registrasi gagal');
}
