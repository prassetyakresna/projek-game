<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/auth.php';

// Redirect if already logged in
if (isAdminLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (loginAdmin($username, $password)) {
        header('Location: index.php');
        exit;
    } else {
        $error = 'Username atau password salah!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=VT323&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= ADMIN_URL ?>/css/login-style.css">
</head>
<body>
    <button class="theme-toggle" id="themeToggle" aria-label="Toggle Theme">
        <i class="fas fa-moon"></i>
    </button>
    <div class="login-container">
        <div class="login-left">
            <div class="login-header">
                <div class="login-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h2>ADMIN PANEL</h2>
                <p>Game Edukasi Provinsi Indonesia</p>
                <div class="admin-badge">
                    <i class="fas fa-crown"></i> AKSES TERBATAS
                </div>
            </div>

            <div class="login-description">
                <p>
                    <i class="fas fa-info-circle"></i>
                    Area khusus untuk administrator. Kelola pengguna, konten, game, dan seluruh sistem platform pembelajaran.
                </p>
            </div>

            <div class="login-footer">
                <p>🎮 SISTEM MANAJEMEN ADMIN 🎮</p>
                <div class="security-note">
                    <i class="fas fa-lock"></i>
                    <span>Koneksi Aman & Terenkripsi</span>
                </div>
            </div>
        </div>

        <div class="login-right">
            <?php if ($error): ?>
                <div class="alert">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?= $error ?></span>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="input-group">
                        <i class="fas fa-user"></i>
                        <input type="text" id="username" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-group">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </form>
        </div>
    </div>

    <script>
        // Initialize theme on page load
        (function initTheme() {
            const savedTheme = localStorage.getItem('adminTheme') || 'dark';
            const body = document.body;
            const themeIcon = document.querySelector('#themeToggle i');
            
            if (savedTheme === 'light') {
                body.classList.add('light-mode');
                if (themeIcon) themeIcon.className = 'fas fa-sun';
            } else {
                body.classList.remove('light-mode');
                if (themeIcon) themeIcon.className = 'fas fa-moon';
            }
        })();

        // Theme toggle button handler
        document.addEventListener('DOMContentLoaded', function() {
            const themeToggle = document.getElementById('themeToggle');
            
            if (themeToggle) {
                themeToggle.addEventListener('click', function() {
                    const body = document.body;
                    const icon = this.querySelector('i');
                    
                    body.classList.toggle('light-mode');
                    
                    if (body.classList.contains('light-mode')) {
                        icon.className = 'fas fa-sun';
                        localStorage.setItem('adminTheme', 'light');
                    } else {
                        icon.className = 'fas fa-moon';
                        localStorage.setItem('adminTheme', 'dark');
                    }
                });
            }
        });
    </script>
</body>
</html>
