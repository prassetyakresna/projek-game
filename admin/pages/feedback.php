<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';

if (!isAdminLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

$pageTitle = 'Feedback';
include '../includes/header.php';
include '../includes/sidebar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'mark_reviewed') {
        $stmt = $pdo->prepare("UPDATE feedback SET is_reviewed = 1, reviewed_by = ? WHERE feedback_id = ?");
        $stmt->execute([$_SESSION['admin_id'], $_POST['feedback_id']]);
        $success = "Feedback berhasil ditandai sebagai reviewed";
    }
}

$stmt = $pdo->query("SELECT f.*, u.username, g.name as game_name FROM feedback f LEFT JOIN users u ON f.user_id = u.user_id LEFT JOIN games g ON f.game_id = g.game_id ORDER BY f.created_at DESC");
$feedbacks = $stmt->fetchAll();
?>

<div class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-comments"></i> Feedback</h1>
    </div>

    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <div class="table-card">
        <div class="card-header">
            <h3>Daftar Feedback (<?= count($feedbacks) ?>)</h3>
        </div>
        <div class="card-body">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Game</th>
                        <th>Rating</th>
                        <th>Komentar</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($feedbacks as $fb): ?>
                        <tr>
                            <td><?= $fb['feedback_id'] ?></td>
                            <td><?= htmlspecialchars($fb['username'] ?? 'Unknown') ?></td>
                            <td><?= htmlspecialchars($fb['game_name'] ?? 'N/A') ?></td>
                            <td>
                                <?php for ($i = 0; $i < $fb['rating']; $i++): ?>
                                    ⭐
                                <?php endfor; ?>
                                (<?= $fb['rating'] ?>/5)
                            </td>
                            <td><?= htmlspecialchars(substr($fb['comment'], 0, 50)) ?>...</td>
                            <td><?= date('d/m/Y H:i', strtotime($fb['created_at'])) ?></td>
                            <td>
                                <?php if ($fb['is_reviewed']): ?>
                                    <span class="status-badge active">Reviewed</span>
                                <?php else: ?>
                                    <span class="status-badge inactive">Pending</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!$fb['is_reviewed']): ?>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="action" value="mark_reviewed">
                                        <input type="hidden" name="feedback_id" value="<?= $fb['feedback_id'] ?>">
                                        <button type="submit" class="btn-icon" title="Mark as Reviewed">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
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
