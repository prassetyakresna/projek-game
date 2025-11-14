<?php
require_once '../config.php';

$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    jsonResponse(false, 'User belum login');
}

$data = json_decode(file_get_contents('php://input'), true);
$full_name = $data['full_name'] ?? '';
$email = $data['email'] ?? '';

if (empty($full_name) || empty($email)) {
    jsonResponse(false, 'Nama lengkap dan email harus diisi');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse(false, 'Format email tidak valid');
}

// Cek apakah email sudah digunakan user lain
$stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ? AND user_id != ?");
$stmt->execute([$email, $user_id]);
if ($stmt->fetch()) {
    jsonResponse(false, 'Email sudah digunakan');
}

$stmt = $pdo->prepare("UPDATE users SET full_name = ?, email = ? WHERE user_id = ?");
$stmt->execute([$full_name, $email, $user_id]);

jsonResponse(true, 'Profile berhasil diupdate');
