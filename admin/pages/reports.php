<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';

if (!isAdminLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

$pageTitle = 'Laporan';
include '../includes/header.php';
include '../includes/sidebar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'update_status') {
        $stmt = $pdo->prepare("UPDATE reports SET status = ? WHERE report_id = ?");
        $stmt->execute([$_POST['status'], $_POST['report_id']]);
        $success = "Status laporan berhasil diupdate";
    }
}

$stmt = $pdo->query("SELECT r.*, u.username FROM reports r LEFT JOIN users u ON r.user_id = u.user_id ORDER BY r.created_at DESC");
$reports = $stmt->fetchAll();
?>

<div class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-exclamation-triangle"></i> Laporan</h1>
    </div>

    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <div class="table-card">
        <div class="card-header">
            <h3>Daftar Laporan (<?= count($reports) ?>)</h3>
        </div>
        <div class="card-body">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Tipe</th>
                        <th>Subject</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reports as $report): ?>
                        <tr>
                            <td><?= $report['report_id'] ?></td>
                            <td><?= htmlspecialchars($report['username'] ?? 'Unknown') ?></td>
                            <td><span class="type-badge <?= $report['report_type'] ?>"><?= ucfirst($report['report_type']) ?></span></td>
                            <td><?= htmlspecialchars($report['subject']) ?></td>
                            <td><span class="priority-badge <?= $report['priority'] ?>"><?= ucfirst($report['priority']) ?></span></td>
                            <td>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="action" value="update_status">
                                    <input type="hidden" name="report_id" value="<?= $report['report_id'] ?>">
                                    <select name="status" onchange="this.form.submit()" class="status-select">
                                        <option value="pending" <?= $report['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="in_progress" <?= $report['status'] === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                                        <option value="resolved" <?= $report['status'] === 'resolved' ? 'selected' : '' ?>>Resolved</option>
                                        <option value="rejected" <?= $report['status'] === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                                    </select>
                                </form>
                            </td>
                            <td><?= date('d/m/Y H:i', strtotime($report['created_at'])) ?></td>
                            <td>
                                <button class="btn-icon" onclick="alert('<?= htmlspecialchars($report['description']) ?>')" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.status-select {
    padding: 5px 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 12px;
}
</style>

<?php include '../includes/footer.php'; ?>
