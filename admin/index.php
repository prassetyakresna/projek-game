<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/auth.php';

// Check if admin is logged in
if (!isAdminLoggedIn()) {
    header('Location: login.php');
    exit;
}

$pageTitle = 'Dashboard';
$includeCharts = true;
include 'includes/header.php';
include 'includes/sidebar.php';

// Get dashboard statistics
$stats = getDashboardStats();
?>

<div class="main-content">
    <div class="page-header">
        <div>
            <h1><i class="fas fa-chart-line"></i> Dashboard</h1>
            <p class="text-muted">Selamat datang di Admin Panel Game Edukasi Provinsi Indonesia</p>
        </div>
        <div id="dashboard-clock"></div>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card stat-primary">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-content">
                <h3><?= number_format($stats['total_users']) ?></h3>
                <p>Total Pengguna</p>
                <span class="stat-badge success">+<?= $stats['new_users_today'] ?> hari ini</span>
            </div>
        </div>

        <div class="stat-card stat-success">
            <div class="stat-icon">
                <i class="fas fa-gamepad"></i>
            </div>
            <div class="stat-content">
                <h3><?= number_format($stats['total_games']) ?></h3>
                <p>Total Game</p>
                <span class="stat-badge info"><?= $stats['games_played_today'] ?> dimainkan hari ini</span>
            </div>
        </div>

        <div class="stat-card stat-warning">
            <div class="stat-icon">
                <i class="fas fa-map-marked-alt"></i>
            </div>
            <div class="stat-content">
                <h3><?= number_format($stats['total_provinces']) ?></h3>
                <p>Total Provinsi</p>
                <span class="stat-badge">38 Provinsi Indonesia</span>
            </div>
        </div>

        <div class="stat-card stat-info">
            <div class="stat-icon">
                <i class="fas fa-question-circle"></i>
            </div>
            <div class="stat-content">
                <h3><?= number_format($stats['total_questions']) ?></h3>
                <p>Soal Kuis</p>
                <span class="stat-badge warning"><?= $stats['pending_reports'] ?> laporan pending</span>
            </div>
        </div>

        <div class="stat-card stat-danger">
            <div class="stat-icon">
                <i class="fas fa-trophy"></i>
            </div>
            <div class="stat-content">
                <h3><?= number_format($stats['total_achievements']) ?></h3>
                <p>Achievement</p>
                <span class="stat-badge">Tersedia</span>
            </div>
        </div>

        <div class="stat-card stat-purple">
            <div class="stat-icon">
                <i class="fas fa-star"></i>
            </div>
            <div class="stat-content">
                <h3><?= number_format($stats['avg_feedback_rating'], 1) ?></h3>
                <p>Rating Rata-rata</p>
                <span class="stat-badge info"><?= $stats['unreviewed_feedback'] ?> feedback baru</span>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="charts-grid">
        <div class="chart-card">
            <div class="card-header">
                <h3><i class="fas fa-chart-line"></i> Statistik Pengguna (7 Hari Terakhir)</h3>
            </div>
            <div class="card-body">
                <canvas id="userStatsChart"></canvas>
            </div>
        </div>

        <div class="chart-card">
            <div class="card-header">
                <h3><i class="fas fa-chart-pie"></i> Game Populer</h3>
            </div>
            <div class="card-body">
                <canvas id="gamePopularityChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Additional Charts Section -->
    <div class="charts-grid">
        <div class="chart-card">
            <div class="card-header">
                <h3><i class="fas fa-chart-bar"></i> Aktivitas Harian (30 Hari)</h3>
            </div>
            <div class="card-body">
                <canvas id="dailyActivityChart"></canvas>
            </div>
        </div>

        <div class="chart-card">
            <div class="card-header">
                <h3><i class="fas fa-chart-area"></i> Pertumbuhan Pengguna</h3>
            </div>
            <div class="card-body">
                <canvas id="userGrowthChart"></canvas>
            </div>
        </div>
    </div>

    <div class="charts-grid">
        <div class="chart-card">
            <div class="card-header">
                <h3><i class="fas fa-trophy"></i> Achievement Terpopuler</h3>
            </div>
            <div class="card-body">
                <canvas id="achievementChart"></canvas>
            </div>
        </div>

        <div class="chart-card">
            <div class="card-header">
                <h3><i class="fas fa-clock"></i> Waktu Bermain Rata-rata</h3>
            </div>
            <div class="card-body">
                <canvas id="playTimeChart"></canvas>
            </div>
        </div>
    </div>

    <div class="charts-grid">
        <div class="chart-card">
            <div class="card-header">
                <h3><i class="fas fa-map-marked-alt"></i> Provinsi Paling Dipelajari</h3>
            </div>
            <div class="card-body">
                <canvas id="provinceChart"></canvas>
            </div>
        </div>

        <div class="chart-card">
            <div class="card-header">
                <h3><i class="fas fa-star"></i> Rating & Feedback</h3>
            </div>
            <div class="card-body">
                <canvas id="ratingChart"></canvas>
            </div>
        </div>
    </div>

    <div class="charts-grid">
        <div class="chart-card chart-card-full">
            <div class="card-header">
                <h3><i class="fas fa-chart-line"></i> Performa Game (Skor Rata-rata)</h3>
            </div>
            <div class="card-body">
                <canvas id="gamePerformanceChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Activity & Quick Actions -->
    <div class="activity-grid">
        <div class="activity-card">
            <div class="card-header">
                <h3><i class="fas fa-clock"></i> Aktivitas Terbaru</h3>
                <a href="pages/activity-logs.php" class="btn-link">Lihat Semua</a>
            </div>
            <div class="card-body">
                <div class="activity-list">
                    <?php
                    $recentActivities = getRecentActivities(10);
                    foreach ($recentActivities as $activity): ?>
                        <div class="activity-item">
                            <div class="activity-icon <?= getActivityIconClass($activity['action']) ?>">
                                <i class="<?= getActivityIcon($activity['action']) ?>"></i>
                            </div>
                            <div class="activity-content">
                                <p><?= htmlspecialchars($activity['description']) ?></p>
                                <span class="activity-time"><?= timeAgo($activity['created_at']) ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="activity-card">
            <div class="card-header">
                <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
            </div>
            <div class="card-body">
                <div class="quick-actions">
                    <a href="pages/users.php?action=add" class="quick-action-btn primary">
                        <i class="fas fa-user-plus"></i>
                        <span>Tambah User</span>
                    </a>
                    <a href="pages/games.php?action=add" class="quick-action-btn success">
                        <i class="fas fa-gamepad"></i>
                        <span>Tambah Game</span>
                    </a>
                    <a href="pages/provinces.php?action=add" class="quick-action-btn warning">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Tambah Provinsi</span>
                    </a>
                    <a href="pages/quiz.php?action=add" class="quick-action-btn info">
                        <i class="fas fa-question"></i>
                        <span>Tambah Soal</span>
                    </a>
                    <a href="pages/announcements.php?action=add" class="quick-action-btn danger">
                        <i class="fas fa-bullhorn"></i>
                        <span>Buat Pengumuman</span>
                    </a>
                    <a href="pages/backup.php" class="quick-action-btn purple">
                        <i class="fas fa-database"></i>
                        <span>Backup Database</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Users & Reports -->
    <div class="bottom-grid">
        <div class="table-card">
            <div class="card-header">
                <h3><i class="fas fa-crown"></i> Top 10 Pengguna</h3>
                <a href="pages/leaderboard.php" class="btn-link">Lihat Leaderboard</a>
            </div>
            <div class="card-body">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th>Username</th>
                            <th>Level</th>
                            <th>Total EXP</th>
                            <th>Total Coins</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $topUsers = getTopUsers(10);
                        $rank = 1;
                        foreach ($topUsers as $user): ?>
                            <tr>
                                <td><span class="rank-badge rank-<?= $rank ?>">#<?= $rank ?></span></td>
                                <td><?= htmlspecialchars($user['username']) ?></td>
                                <td><span class="level-badge">Lv <?= $user['level'] ?></span></td>
                                <td><?= number_format($user['total_exp']) ?></td>
                                <td><i class="fas fa-coins text-warning"></i> <?= number_format($user['total_coins']) ?></td>
                            </tr>
                        <?php $rank++; endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="table-card">
            <div class="card-header">
                <h3><i class="fas fa-exclamation-triangle"></i> Laporan Pending</h3>
                <a href="pages/reports.php" class="btn-link">Lihat Semua</a>
            </div>
            <div class="card-body">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Tipe</th>
                            <th>Subject</th>
                            <th>Priority</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $pendingReports = getPendingReports(5);
                        foreach ($pendingReports as $report): ?>
                            <tr>
                                <td><span class="type-badge <?= $report['report_type'] ?>"><?= ucfirst($report['report_type']) ?></span></td>
                                <td><?= htmlspecialchars(substr($report['subject'], 0, 40)) ?>...</td>
                                <td><span class="priority-badge <?= $report['priority'] ?>"><?= ucfirst($report['priority']) ?></span></td>
                                <td><span class="status-badge <?= $report['status'] ?>"><?= ucfirst($report['status']) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
