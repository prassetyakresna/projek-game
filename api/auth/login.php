<?php
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Invalid request method');
}

$data = json_decode(file_get_contents('php://input'), true);
$username = trim($data['username'] ?? '');
$password = $data['password'] ?? '';

if (empty($username) || empty($password)) {
    jsonResponse(false, 'Username dan password harus diisi');
}

$stmt = $pdo->prepare("SELECT user_id, username, email, password, full_name, level, total_exp, total_coins FROM users WHERE username = ? OR email = ?");
$stmt->execute([$username, $username]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password'])) {
    jsonResponse(false, 'Username atau password salah');
}

$pdo->prepare("UPDATE users SET last_login = NOW() WHERE user_id = ?")->execute([$user['user_id']]);

$_SESSION['user_id'] = $user['user_id'];
$_SESSION['username'] = $user['username'];

unset($user['password']);
jsonResponse(true, 'Login berhasil', $user);
