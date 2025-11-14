<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';

if (!isAdminLoggedIn() || getAdminData()['role'] !== 'super_admin') {
    header('Location: ../index.php');
    exit;
}

$pageTitle = 'Pengaturan Sistem';
include '../includes/header.php';
include '../includes/sidebar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $key => $value) {
        if ($key !== 'action') {
            $stmt = $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ?");
            $stmt->execute([$value, $key]);
        }
    }
    $success = "Pengaturan berhasil disimpan";
}

$stmt = $pdo->query("SELECT setting_key, setting_value FROM settings ORDER BY setting_key");
$settings = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
?>

<div class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-cog"></i> Pengaturan Sistem</h1>
    </div>

    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="action" value="save">
        
        <div class="settings-grid">
            <div class="settings-card">
                <div class="card-header">
                    <h3><i class="fas fa-globe"></i> Informasi Website</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label>Nama Website</label>
                        <input type="text" name="site_name" value="<?= $settings['site_name'] ?? '' ?>">
                    </div>
                    <div class="form-group">
                        <label>Deskripsi Website</label>
                        <textarea name="site_description" rows="3"><?= $settings['site_description'] ?? '' ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Email Kontak</label>
                        <input type="email" name="site_email" value="<?= $settings['site_email'] ?? '' ?>">
                    </div>
                    <div class="form-group">
                        <label>Nomor Telepon</label>
                        <input type="text" name="site_phone" value="<?= $settings['site_phone'] ?? '' ?>">
                    </div>
                </div>
            </div>

            <div class="settings-card">
                <div class="card-header">
                    <h3><i class="fas fa-shield-alt"></i> Keamanan</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label>Max Login Attempts</label>
                        <input type="number" name="max_login_attempts" value="<?= $settings['max_login_attempts'] ?? 5 ?>">
                    </div>
                    <div class="form-group">
                        <label>Session Timeout (detik)</label>
                        <input type="number" name="session_timeout" value="<?= $settings['session_timeout'] ?? 3600 ?>">
                    </div>
                    <div class="form-group">
                        <label>Admin Session Timeout (detik)</label>
                        <input type="number" name="admin_session_timeout" value="<?= $settings['admin_session_timeout'] ?? 7200 ?>">
                    </div>
                </div>
            </div>

            <div class="settings-card">
                <div class="card-header">
                    <h3><i class="fas fa-users"></i> User Management</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="registration_enabled" value="1" <?= ($settings['registration_enabled'] ?? 1) ? 'checked' : '' ?>>
                            Aktifkan Registrasi User Baru
                        </label>
                    </div>
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="email_verification" value="1" <?= ($settings['email_verification'] ?? 0) ? 'checked' : '' ?>>
                            Aktifkan Verifikasi Email
                        </label>
                    </div>
                </div>
            </div>

            <div class="settings-card">
                <div class="card-header">
                    <h3><i class="fas fa-gamepad"></i> Game Settings</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label>EXP Per Level</label>
                        <input type="number" name="exp_per_level" value="<?= $settings['exp_per_level'] ?? 100 ?>">
                    </div>
                    <div class="form-group">
                        <label>Coin Reward Multiplier</label>
                        <input type="number" step="0.1" name="coin_reward_multiplier" value="<?= $settings['coin_reward_multiplier'] ?? 1.0 ?>">
                    </div>
                    <div class="form-group">
                        <label>Game Time Bonus</label>
                        <input type="number" name="game_time_bonus" value="<?= $settings['game_time_bonus'] ?? 10 ?>">
                    </div>
                    <div class="form-group">
                        <label>Leaderboard Limit</label>
                        <input type="number" name="leaderboard_limit" value="<?= $settings['leaderboard_limit'] ?? 100 ?>">
                    </div>
                </div>
            </div>

            <div class="settings-card">
                <div class="card-header">
                    <h3><i class="fas fa-wrench"></i> Maintenance</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="maintenance_mode" value="1" <?= ($settings['maintenance_mode'] ?? 0) ? 'checked' : '' ?>>
                            Mode Maintenance
                        </label>
                    </div>
                    <div class="form-group">
                        <label>Pesan Maintenance</label>
                        <textarea name="maintenance_message" rows="3"><?= $settings['maintenance_message'] ?? '' ?></textarea>
                    </div>
                </div>
            </div>

            <div class="settings-card">
                <div class="card-header">
                    <h3><i class="fas fa-database"></i> Backup</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="backup_auto_enabled" value="1" <?= ($settings['backup_auto_enabled'] ?? 1) ? 'checked' : '' ?>>
                            Backup Otomatis
                        </label>
                    </div>
                    <div class="form-group">
                        <label>Frekuensi Backup</label>
                        <select name="backup_frequency">
                            <option value="daily" <?= ($settings['backup_frequency'] ?? 'daily') === 'daily' ? 'selected' : '' ?>>Harian</option>
                            <option value="weekly" <?= ($settings['backup_frequency'] ?? 'daily') === 'weekly' ? 'selected' : '' ?>>Mingguan</option>
                            <option value="monthly" <?= ($settings['backup_frequency'] ?? 'daily') === 'monthly' ? 'selected' : '' ?>>Bulanan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Log Retention (hari)</label>
                        <input type="number" name="log_retention_days" value="<?= $settings['log_retention_days'] ?? 90 ?>">
                    </div>
                </div>
            </div>
        </div>

        <div class="form-actions" style="margin-top: 20px; text-align: center;">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="fas fa-save"></i> Simpan Semua Pengaturan
            </button>
        </div>
    </form>
</div>

<style>
.settings-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 20px;
}
.settings-card {
    background: white;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
.settings-card .card-header {
    padding: 15px 20px;
    border-bottom: 1px solid #eee;
}
.settings-card .card-body {
    padding: 20px;
}
</style>

<?php include '../includes/footer.php'; ?>
