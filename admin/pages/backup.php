<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';

if (!isAdminLoggedIn() || getAdminData()['role'] !== 'super_admin') {
    header('Location: ../index.php');
    exit;
}

$pageTitle = 'Backup Database';
include '../includes/header.php';
include '../includes/sidebar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'backup') {
        $filename = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
        $filepath = '../backups/' . $filename;
        
        if (!is_dir('../backups')) {
            mkdir('../backups', 0777, true);
        }
        
        $command = "mysqldump --user=" . DB_USER . " --password=" . DB_PASS . " --host=" . DB_HOST . " " . DB_NAME . " > " . $filepath;
        exec($command, $output, $result);
        
        if ($result === 0) {
            $filesize = filesize($filepath);
            $stmt = $pdo->prepare("INSERT INTO backup_logs (backup_type, file_name, file_size, status, created_by) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute(['manual', $filename, round($filesize/1024/1024, 2) . ' MB', 'success', $_SESSION['admin_id']]);
            $success = "Backup berhasil dibuat: $filename";
        } else {
            $error = "Backup gagal dibuat";
        }
    }
}

$stmt = $pdo->query("SELECT * FROM backup_logs ORDER BY created_at DESC LIMIT 50");
$backups = $stmt->fetchAll();
?>

<div class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-database"></i> Backup Database</h1>
        <form method="POST" style="display: inline;">
            <input type="hidden" name="action" value="backup">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-download"></i> Buat Backup Sekarang
            </button>
        </form>
    </div>

    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <div class="stats-grid" style="margin-bottom: 30px;">
        <div class="stat-card stat-primary">
            <div class="stat-icon"><i class="fas fa-database"></i></div>
            <div class="stat-content">
                <h3><?= count($backups) ?></h3>
                <p>Total Backup</p>
            </div>
        </div>
        <div class="stat-card stat-success">
            <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
            <div class="stat-content">
                <h3><?= count(array_filter($backups, fn($b) => $b['status'] === 'success')) ?></h3>
                <p>Backup Sukses</p>
            </div>
        </div>
        <div class="stat-card stat-danger">
            <div class="stat-icon"><i class="fas fa-times-circle"></i></div>
            <div class="stat-content">
                <h3><?= count(array_filter($backups, fn($b) => $b['status'] === 'failed')) ?></h3>
                <p>Backup Gagal</p>
            </div>
        </div>
    </div>

    <div class="table-card">
        <div class="card-header">
            <h3>Riwayat Backup</h3>
        </div>
        <div class="card-body">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tipe</th>
                        <th>File Name</th>
                        <th>File Size</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($backups as $backup): ?>
                        <tr>
                            <td><?= $backup['backup_id'] ?></td>
                            <td><span class="type-badge"><?= ucfirst($backup['backup_type']) ?></span></td>
                            <td><code><?= htmlspecialchars($backup['file_name']) ?></code></td>
                            <td><?= $backup['file_size'] ?></td>
                            <td><span class="status-badge <?= $backup['status'] ?>"><?= ucfirst($backup['status']) ?></span></td>
                            <td><?= date('d/m/Y H:i:s', strtotime($backup['created_at'])) ?></td>
                            <td>
                                <?php if ($backup['status'] === 'success' && file_exists('../backups/' . $backup['file_name'])): ?>
                                    <a href="../backups/<?= $backup['file_name'] ?>" class="btn-icon" download title="Download">
                                        <i class="fas fa-download"></i>
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
