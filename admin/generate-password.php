<?php
// Script untuk generate password hash
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "Password: $password\n";
echo "Hash: $hash\n";
echo "\n";
echo "Copy hash ini ke database untuk kolom password admin\n";
