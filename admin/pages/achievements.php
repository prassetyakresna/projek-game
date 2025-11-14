<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';

if (!isAdminLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

$pageTitle = 'Manajemen Achievement';
include '../includes/header.php';
include '../includes/sidebar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add') {
            $stmt = $pdo->prepare("INSERT INTO achievements (name, description, icon, category, requirement_type, requirement_value, exp_reward, coin_reward, badge_color, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$_POST['name'], $_POST['description'], $_POST['icon'], $_POST['category'], $_POST['requirement_type'], $_POST['requirement_value'], $_POST['exp_reward'], $_POST['coin_reward'], $_POST['badge_color'], isset($_POST['is_active']) ? 1 : 0]);
            $success = "Achievement berhasil ditambahkan";
        } elseif ($_POST['action'] === 'edit') {
            $stmt = $pdo->prepare("UPDATE achievements SET name=?, description=?, icon=?, category=?, requirement_type=?, requirement_value=?, exp_reward=?, coin_reward=?, badge_color=?, is_active=? WHERE achievement_id=?");
            $stmt->execute([$_POST['name'], $_POST['description'], $_POST['icon'], $_POST['category'], $_POST['requirement_type'], $_POST['requirement_value'], $_POST['exp_reward'], $_POST['coin_reward'], $_POST['badge_color'], isset($_POST['is_active']) ? 1 : 0, $_POST['achievement_id']]);
            $success = "Achievement berhasil diupdate";
        } elseif ($_POST['action'] === 'delete') {
            $stmt = $pdo->prepare("DELETE FROM achievements WHERE achievement_id = ?");
            $stmt->execute([$_POST['achievement_id']]);
            $success = "Achievement berhasil dihapus";
        }
    }
}

$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM achievements WHERE achievement_id = ?");
    $stmt->execute([$_GET['edit']]);
    $editData = $stmt->fetch();
}

$stmt = $pdo->query("SELECT a.*, COUNT(ua.user_achievement_id) as unlock_count FROM achievements a LEFT JOIN user_achievements ua ON a.achievement_id = ua.achievement_id GROUP BY a.achievement_id ORDER BY a.achievement_id");
$achievements = $stmt->fetchAll();
?>

<div class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-trophy"></i> Manajemen Achievement</h1>
        <button class="btn btn-primary" onclick="document.getElementById('formModal').style.display='block'">
            <i class="fas fa-plus"></i> Tambah Achievement
        </button>
    </div>

    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <div class="table-card">
        <div class="card-header">
            <h3>Daftar Achievement (<?= count($achievements) ?>)</h3>
        </div>
        <div class="card-body">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Requirement</th>
                        <th>Reward</th>
                        <th>Unlocked</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($achievements as $ach): ?>
                        <tr>
                            <td><?= $ach['achievement_id'] ?></td>
                            <td>
                                <span style="color: <?= $ach['badge_color'] ?>">
                                    <?= $ach['icon'] ?> <?= htmlspecialchars($ach['name']) ?>
                                </span>
                            </td>
                            <td><span class="category-badge"><?= ucfirst($ach['category']) ?></span></td>
                            <td><?= $ach['requirement_type'] ?>: <?= $ach['requirement_value'] ?></td>
                            <td><?= $ach['exp_reward'] ?> EXP / <?= $ach['coin_reward'] ?> Coins</td>
                            <td><?= $ach['unlock_count'] ?> users</td>
                            <td><span class="status-badge <?= $ach['is_active'] ? 'active' : 'inactive' ?>"><?= $ach['is_active'] ? 'Aktif' : 'Nonaktif' ?></span></td>
                            <td>
                                <a href="?edit=<?= $ach['achievement_id'] ?>" class="btn-icon"><i class="fas fa-edit"></i></a>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Yakin hapus achievement ini?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="achievement_id" value="<?= $ach['achievement_id'] ?>">
                                    <button type="submit" class="btn-icon btn-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="formModal" class="modal" style="display: <?= $editData ? 'block' : 'none' ?>">
    <div class="modal-content" style="max-width: 800px;">
        <span class="close" onclick="document.getElementById('formModal').style.display='none'">&times;</span>
        <h2><?= $editData ? 'Edit' : 'Tambah' ?> Achievement</h2>
        <form method="POST">
            <input type="hidden" name="action" value="<?= $editData ? 'edit' : 'add' ?>">
            <?php if ($editData): ?>
                <input type="hidden" name="achievement_id" value="<?= $editData['achievement_id'] ?>">
            <?php endif; ?>
            
            <div class="form-grid">
                <div class="form-group">
                    <label>Nama *</label>
                    <input type="text" name="name" required value="<?= $editData['name'] ?? '' ?>">
                </div>
                <div class="form-group">
                    <label>Icon (Emoji)</label>
                    <input type="text" name="icon" value="<?= $editData['icon'] ?? '🏆' ?>">
                </div>
                <div class="form-group">
                    <label>Kategori *</label>
                    <select name="category" required>
                        <option value="game" <?= ($editData['category'] ?? '') === 'game' ? 'selected' : '' ?>>Game</option>
                        <option value="learning" <?= ($editData['category'] ?? '') === 'learning' ? 'selected' : '' ?>>Learning</option>
                        <option value="exploration" <?= ($editData['category'] ?? '') === 'exploration' ? 'selected' : '' ?>>Exploration</option>
                        <option value="social" <?= ($editData['category'] ?? '') === 'social' ? 'selected' : '' ?>>Social</option>
                        <option value="special" <?= ($editData['category'] ?? '') === 'special' ? 'selected' : '' ?>>Special</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Badge Color</label>
                    <input type="text" name="badge_color" value="<?= $editData['badge_color'] ?? 'gold' ?>">
                </div>
                <div class="form-group">
                    <label>Requirement Type</label>
                    <input type="text" name="requirement_type" value="<?= $editData['requirement_type'] ?? '' ?>" placeholder="games_completed">
                </div>
                <div class="form-group">
                    <label>Requirement Value</label>
                    <input type="number" name="requirement_value" value="<?= $editData['requirement_value'] ?? 0 ?>">
                </div>
                <div class="form-group">
                    <label>EXP Reward</label>
                    <input type="number" name="exp_reward" value="<?= $editData['exp_reward'] ?? 0 ?>">
                </div>
                <div class="form-group">
                    <label>Coin Reward</label>
                    <input type="number" name="coin_reward" value="<?= $editData['coin_reward'] ?? 0 ?>">
                </div>
            </div>
            
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="description" rows="3"><?= $editData['description'] ?? '' ?></textarea>
            </div>

            <div class="form-group">
                <label><input type="checkbox" name="is_active" <?= ($editData['is_active'] ?? 1) ? 'checked' : '' ?>> Aktif</label>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('formModal').style.display='none'">Batal</button>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
