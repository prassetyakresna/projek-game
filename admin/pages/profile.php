<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';

if (!isAdminLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

$pageTitle = 'Profil Saya';
include '../includes/header.php';
include '../includes/sidebar.php';

$admin = getAdminData();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'update_profile') {
            $stmt = $pdo->prepare("UPDATE admins SET full_name=?, email=?, phone=? WHERE admin_id=?");
            $stmt->execute([$_POST['full_name'], $_POST['email'], $_POST['phone'], $_SESSION['admin_id']]);
            $success = "Profil berhasil diupdate";
            $admin = getAdminData();
        } elseif ($_POST['action'] === 'change_password') {
            $stmt = $pdo->prepare("SELECT password FROM admins WHERE admin_id = ?");
            $stmt->execute([$_SESSION['admin_id']]);
            $current = $stmt->fetch();
            
            if (password_verify($_POST['current_password'], $current['password'])) {
                if ($_POST['new_password'] === $_POST['confirm_password']) {
                    $new_hash = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE admin_id = ?");
                    $stmt->execute([$new_hash, $_SESSION['admin_id']]);
                    $success = "Password berhasil diubah";
                } else {
                    $error = "Password baru tidak cocok";
                }
            } else {
                $error = "Password lama salah";
            }
        }
    }
}
?>

<div class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-user"></i> Profil Saya</h1>
    </div>

    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <div class="profile-grid">
        <div class="profile-card">
            <div class="profile-header">
                <div class="profile-avatar">
                    <i class="fas fa-user-circle"></i>
                </div>
                <h2><?= htmlspecialchars($admin['full_name']) ?></h2>
                <p class="role-badge <?= $admin['role'] ?>"><?= ucfirst(str_replace('_', ' ', $admin['role'])) ?></p>
            </div>
            <div class="profile-info">
                <div class="info-item">
                    <i class="fas fa-user"></i>
                    <span><?= htmlspecialchars($admin['username']) ?></span>
                </div>
                <div class="info-item">
                    <i class="fas fa-envelope"></i>
                    <span><?= htmlspecialchars($admin['email']) ?></span>
                </div>
                <div class="info-item">
                    <i class="fas fa-phone"></i>
                    <span><?= htmlspecialchars($admin['phone'] ?? '-') ?></span>
                </div>
                <div class="info-item">
                    <i class="fas fa-calendar"></i>
                    <span>Bergabung: <?= date('d M Y', strtotime($admin['created_at'])) ?></span>
                </div>
                <div class="info-item">
                    <i class="fas fa-clock"></i>
                    <span>Last Login: <?= $admin['last_login'] ? date('d M Y H:i', strtotime($admin['last_login'])) : '-' ?></span>
                </div>
            </div>
        </div>

        <div class="forms-container">
            <div class="form-card">
                <div class="card-header">
                    <h3><i class="fas fa-edit"></i> Edit Profil</h3>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="update_profile">
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="full_name" value="<?= htmlspecialchars($admin['full_name']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" value="<?= htmlspecialchars($admin['email']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Phone</label>
                            <input type="text" name="phone" value="<?= htmlspecialchars($admin['phone'] ?? '') ?>">
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>

            <div class="form-card">
                <div class="card-header">
                    <h3><i class="fas fa-lock"></i> Ubah Password</h3>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="change_password">
                        <div class="form-group">
                            <label>Password Lama</label>
                            <input type="password" name="current_password" required>
                        </div>
                        <div class="form-group">
                            <label>Password Baru</label>
                            <input type="password" name="new_password" required>
                        </div>
                        <div class="form-group">
                            <label>Konfirmasi Password Baru</label>
                            <input type="password" name="confirm_password" required>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-key"></i> Ubah Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.profile-grid {
    display: grid;
    grid-template-columns: 350px 1fr;
    gap: 30px;
}
.profile-card {
    background: var(--card-bg);
    border-radius: 16px;
    box-shadow: 0 6px 15px var(--shadow-color), 0 0 15px var(--glow-color);
    overflow: hidden;
    border: 2px solid var(--border-color);
    backdrop-filter: blur(12px);
    transition: all 0.3s ease;
}
body.light-mode .profile-card {
    background: rgba(255, 255, 255, 0.95);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08), 0 0 20px rgba(139, 195, 74, 0.1);
    border: 2px solid rgba(85, 139, 47, 0.25);
}
.profile-header {
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    color: white;
    padding: 40px 20px;
    text-align: center;
}
.profile-avatar {
    font-size: 80px;
    margin-bottom: 15px;
    filter: drop-shadow(0 0 10px rgba(255, 255, 255, 0.3));
}
.profile-header h2 {
    margin: 10px 0;
    font-size: 24px;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
}
.profile-info {
    padding: 20px;
}
.info-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px;
    border-bottom: 1px solid var(--border-color);
    transition: all 0.3s ease;
}
body.light-mode .info-item {
    border-bottom: 1px solid rgba(85, 139, 47, 0.15);
}
.info-item:hover {
    background: rgba(85, 139, 47, 0.1);
}
.info-item i {
    color: var(--primary);
    width: 20px;
    filter: drop-shadow(0 0 5px var(--glow-color));
}
.info-item span {
    color: var(--text-primary);
}
body.light-mode .info-item span {
    color: #1a3a1a;
}
.forms-container {
    display: flex;
    flex-direction: column;
    gap: 20px;
}
.form-card {
    background: var(--card-bg);
    border-radius: 16px;
    box-shadow: 0 6px 15px var(--shadow-color), 0 0 15px var(--glow-color);
    border: 2px solid var(--border-color);
    backdrop-filter: blur(12px);
    transition: all 0.3s ease;
}
body.light-mode .form-card {
    background: rgba(255, 255, 255, 0.95);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08), 0 0 20px rgba(139, 195, 74, 0.1);
    border: 2px solid rgba(85, 139, 47, 0.25);
}
.form-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px var(--shadow-color), 0 0 25px var(--glow-color);
}
body.light-mode .form-card:hover {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12), 0 0 30px rgba(139, 195, 74, 0.2);
}
.form-card .card-header {
    padding: 20px;
    border-bottom: 2px solid var(--border-color);
    background: var(--sidebar-bg-2);
}
body.light-mode .form-card .card-header {
    background: rgba(232, 245, 233, 0.6);
    border-bottom: 2px solid rgba(85, 139, 47, 0.25);
}
.form-card .card-header h3 {
    color: var(--text-primary);
}
body.light-mode .form-card .card-header h3 {
    color: #1a3a1a;
}
.form-card .card-body {
    padding: 20px;
}
@media (max-width: 1024px) {
    .profile-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php include '../includes/footer.php'; ?>
