<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';

if (!isAdminLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

$pageTitle = 'Leaderboard';
include '../includes/header.php';
include '../includes/sidebar.php';

$stmt = $pdo->query("
    SELECT u.user_id, u.username, u.full_name, u.level, u.total_exp, u.total_coins, u.avatar,
           COUNT(DISTINCT gs.game_id) as games_played,
           COUNT(gs.session_id) as total_sessions,
           COALESCE(SUM(gs.score), 0) as total_score,
           COALESCE(AVG(gs.score), 0) as avg_score
    FROM users u
    LEFT JOIN game_sessions gs ON u.user_id = gs.user_id
    WHERE u.is_active = 1
    GROUP BY u.user_id
    ORDER BY u.total_exp DESC
    LIMIT 100
");
$leaderboard = $stmt->fetchAll();
?>

<div class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-crown"></i> Leaderboard</h1>
    </div>

    <div class="table-card">
        <div class="card-header">
            <h3>Top 100 Pengguna</h3>
        </div>
        <div class="card-body">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>Username</th>
                        <th>Nama Lengkap</th>
                        <th>Level</th>
                        <th>Total EXP</th>
                        <th>Total Coins</th>
                        <th>Games Played</th>
                        <th>Total Score</th>
                        <th>Avg Score</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $rank = 1;
                    foreach ($leaderboard as $user): 
                    ?>
                        <tr>
                            <td>
                                <span class="rank-badge rank-<?= $rank ?>">
                                    <?php if ($rank === 1): ?>
                                        🥇
                                    <?php elseif ($rank === 2): ?>
                                        🥈
                                    <?php elseif ($rank === 3): ?>
                                        🥉
                                    <?php else: ?>
                                        #<?= $rank ?>
                                    <?php endif; ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($user['username']) ?></td>
                            <td><?= htmlspecialchars($user['full_name']) ?></td>
                            <td><span class="level-badge">Lv <?= $user['level'] ?></span></td>
                            <td><?= number_format($user['total_exp']) ?></td>
                            <td><i class="fas fa-coins text-warning"></i> <?= number_format($user['total_coins']) ?></td>
                            <td><?= $user['games_played'] ?> games</td>
                            <td><?= number_format($user['total_score']) ?></td>
                            <td><?= number_format($user['avg_score'], 1) ?></td>
                        </tr>
                    <?php 
                    $rank++;
                    endforeach; 
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
