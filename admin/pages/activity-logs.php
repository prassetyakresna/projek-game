<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';

if (!isAdminLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

$pageTitle = 'Activity Logs';
include '../includes/header.php';
include '../includes/sidebar.php';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 50;
$offset = ($page - 1) * $limit;

$stmt = $pdo->query("SELECT COUNT(*) as total FROM activity_logs");
$total = $stmt->fetch()['total'];
$totalPages = ceil($total / $limit);

$stmt = $pdo->prepare("SELECT * FROM activity_logs ORDER BY created_at DESC LIMIT ? OFFSET ?");
$stmt->bindValue(1, $limit, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();
$logs = $stmt->fetchAll();
?>

<div class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-history"></i> Activity Logs</h1>
    </div>

    <div class="table-card">
        <div class="card-header">
            <h3>Log Aktivitas (Total: <?= number_format($total) ?>)</h3>
        </div>
        <div class="card-body">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Action</th>
                        <th>Description</th>
                        <th>IP Address</th>
                        <th>Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($logs as $log): ?>
                        <tr>
                            <td><?= $log['log_id'] ?></td>
                            <td>
                                <span class="activity-icon <?= getActivityIconClass($log['action']) ?>">
                                    <i class="<?= getActivityIcon($log['action']) ?>"></i>
                                </span>
                                <?= htmlspecialchars($log['action']) ?>
                            </td>
                            <td><?= htmlspecialchars($log['description']) ?></td>
                            <td><code><?= htmlspecialchars($log['ip_address']) ?></code></td>
                            <td><?= date('d/m/Y H:i:s', strtotime($log['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <a href="?page=<?= $i ?>" class="page-link <?= $i === $page ? 'active' : '' ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.pagination {
    display: flex;
    gap: 5px;
    justify-content: center;
    margin-top: 20px;
}
.page-link {
    padding: 8px 12px;
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 5px;
    text-decoration: none;
    color: #333;
}
.page-link.active {
    background: #667eea;
    color: white;
    border-color: #667eea;
}
</style>

<?php include '../includes/footer.php'; ?>
