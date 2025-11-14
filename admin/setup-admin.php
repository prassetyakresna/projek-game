<?php
// Setup Admin - Jalankan sekali untuk membuat akun admin
require_once 'includes/config.php';

try {
    // Hash password
    $password = password_hash('admin123', PASSWORD_DEFAULT);
    
    // Cek apakah admin sudah ada
    $check = $pdo->query("SELECT COUNT(*) FROM admins WHERE username = 'admin'");
    if ($check->fetchColumn() > 0) {
        echo "Admin sudah ada. Mengupdate password...\n";
        $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE username = 'admin'");
        $stmt->execute([$password]);
        echo "Password admin berhasil diupdate!\n";
    } else {
        echo "Membuat admin baru...\n";
        $stmt = $pdo->prepare("
            INSERT INTO admins (username, email, password, full_name, role) 
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute(['admin', 'admin@projekgame.com', $password, 'Super Admin', 'super_admin']);
        echo "Admin baru berhasil dibuat!\n";
    }
    
    echo "\n=================================\n";
    echo "Login Credentials:\n";
    echo "Username: admin\n";
    echo "Password: admin123\n";
    echo "=================================\n";
    echo "\nSilakan login di: " . ADMIN_URL . "/login.php\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
