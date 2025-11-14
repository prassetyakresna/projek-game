<?php
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$admin = getAdminData();
?>

<aside class="sidebar">
    <div class="sidebar-header">
        <a href="<?= ADMIN_URL ?>/index.php" class="sidebar-logo">
            <i class="fas fa-shield-alt"></i>
            <span>Admin Panel</span>
        </a>
    </div>

    <nav class="sidebar-menu">
        <div class="menu-section">
            <div class="menu-title">Main Menu</div>
            <a href="<?= ADMIN_URL ?>/index.php" class="menu-item <?= $currentPage === 'index' ? 'active' : '' ?>">
                <i class="fas fa-chart-line"></i>
                <span>Dashboard</span>
            </a>
        </div>

        <div class="menu-section">
            <div class="menu-title">Manajemen Data</div>
            
            <a href="<?= ADMIN_URL ?>/pages/users.php" class="menu-item <?= $currentPage === 'users' ? 'active' : '' ?>">
                <i class="fas fa-users"></i>
                <span>Pengguna</span>
            </a>

            <a href="<?= ADMIN_URL ?>/pages/provinces.php" class="menu-item <?= $currentPage === 'provinces' ? 'active' : '' ?>">
                <i class="fas fa-map-marked-alt"></i>
                <span>Provinsi</span>
            </a>

            <a href="<?= ADMIN_URL ?>/pages/games.php" class="menu-item <?= $currentPage === 'games' ? 'active' : '' ?>">
                <i class="fas fa-gamepad"></i>
                <span>Game</span>
            </a>

            <a href="<?= ADMIN_URL ?>/pages/quiz.php" class="menu-item <?= $currentPage === 'quiz' ? 'active' : '' ?>">
                <i class="fas fa-question-circle"></i>
                <span>Soal Kuis</span>
            </a>

            <a href="<?= ADMIN_URL ?>/pages/quiz-answers.php" class="menu-item <?= $currentPage === 'quiz-answers' ? 'active' : '' ?>">
                <i class="fas fa-list-ul"></i>
                <span>Jawaban Kuis</span>
            </a>

            <a href="<?= ADMIN_URL ?>/pages/materials.php" class="menu-item <?= $currentPage === 'materials' ? 'active' : '' ?>">
                <i class="fas fa-book"></i>
                <span>Materi</span>
            </a>

            <a href="<?= ADMIN_URL ?>/pages/achievements.php" class="menu-item <?= $currentPage === 'achievements' ? 'active' : '' ?>">
                <i class="fas fa-trophy"></i>
                <span>Achievement</span>
            </a>
        </div>

        <div class="menu-section">
            <div class="menu-title">Konten & Media</div>
            
            <a href="<?= ADMIN_URL ?>/pages/cultures.php" class="menu-item <?= $currentPage === 'cultures' ? 'active' : '' ?>">
                <i class="fas fa-theater-masks"></i>
                <span>Budaya</span>
            </a>

            <a href="<?= ADMIN_URL ?>/pages/tourism.php" class="menu-item <?= $currentPage === 'tourism' ? 'active' : '' ?>">
                <i class="fas fa-camera"></i>
                <span>Wisata</span>
            </a>

            <a href="<?= ADMIN_URL ?>/pages/announcements.php" class="menu-item <?= $currentPage === 'announcements' ? 'active' : '' ?>">
                <i class="fas fa-bullhorn"></i>
                <span>Pengumuman</span>
            </a>
        </div>

        <div class="menu-section">
            <div class="menu-title">Laporan & Analitik</div>
            
            <a href="<?= ADMIN_URL ?>/pages/leaderboard.php" class="menu-item <?= $currentPage === 'leaderboard' ? 'active' : '' ?>">
                <i class="fas fa-crown"></i>
                <span>Leaderboard</span>
            </a>

            <a href="<?= ADMIN_URL ?>/pages/reports.php" class="menu-item <?= $currentPage === 'reports' ? 'active' : '' ?>">
                <i class="fas fa-exclamation-triangle"></i>
                <span>Laporan</span>
                <?php
                $stmt = $pdo->query("SELECT COUNT(*) as count FROM reports WHERE status = 'pending'");
                $pendingCount = $stmt->fetch()['count'];
                if ($pendingCount > 0):
                ?>
                    <span class="menu-badge"><?= $pendingCount ?></span>
                <?php endif; ?>
            </a>

            <a href="<?= ADMIN_URL ?>/pages/feedback.php" class="menu-item <?= $currentPage === 'feedback' ? 'active' : '' ?>">
                <i class="fas fa-comments"></i>
                <span>Feedback</span>
            </a>

            <a href="<?= ADMIN_URL ?>/pages/activity-logs.php" class="menu-item <?= $currentPage === 'activity-logs' ? 'active' : '' ?>">
                <i class="fas fa-history"></i>
                <span>Activity Logs</span>
            </a>
        </div>

        <?php if ($admin['role'] === 'super_admin'): ?>
        <div class="menu-section">
            <div class="menu-title">Sistem</div>
            
            <a href="<?= ADMIN_URL ?>/pages/admins.php" class="menu-item <?= $currentPage === 'admins' ? 'active' : '' ?>">
                <i class="fas fa-user-shield"></i>
                <span>Admin</span>
            </a>

            <a href="<?= ADMIN_URL ?>/pages/settings.php" class="menu-item <?= $currentPage === 'settings' ? 'active' : '' ?>">
                <i class="fas fa-cog"></i>
                <span>Pengaturan</span>
            </a>

            <a href="<?= ADMIN_URL ?>/pages/backup.php" class="menu-item <?= $currentPage === 'backup' ? 'active' : '' ?>">
                <i class="fas fa-database"></i>
                <span>Backup</span>
            </a>
        </div>
        <?php endif; ?>

        <div class="menu-section">
            <div class="menu-title">Akun</div>
            
            <a href="<?= ADMIN_URL ?>/pages/profile.php" class="menu-item <?= $currentPage === 'profile' ? 'active' : '' ?>">
                <i class="fas fa-user"></i>
                <span>Profil Saya</span>
            </a>

            <a href="<?= ADMIN_URL ?>/logout.php" class="menu-item">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </nav>
</aside>
