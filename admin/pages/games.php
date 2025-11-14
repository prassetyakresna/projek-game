<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';

if (!isAdminLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

$pageTitle = 'Manajemen Game';
include '../includes/header.php';
include '../includes/sidebar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add') {
            $stmt = $pdo->prepare("INSERT INTO games (name, slug, description, difficulty, category, folder_path, max_score, time_limit, exp_reward, coin_reward, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$_POST['name'], $_POST['slug'], $_POST['description'], $_POST['difficulty'], $_POST['category'], $_POST['folder_path'], $_POST['max_score'], $_POST['time_limit'], $_POST['exp_reward'], $_POST['coin_reward'], isset($_POST['is_active']) ? 1 : 0]);
            $success = "Game berhasil ditambahkan";
        } elseif ($_POST['action'] === 'edit') {
            $stmt = $pdo->prepare("UPDATE games SET name=?, slug=?, description=?, difficulty=?, category=?, folder_path=?, max_score=?, time_limit=?, exp_reward=?, coin_reward=?, is_active=? WHERE game_id=?");
            $stmt->execute([$_POST['name'], $_POST['slug'], $_POST['description'], $_POST['difficulty'], $_POST['category'], $_POST['folder_path'], $_POST['max_score'], $_POST['time_limit'], $_POST['exp_reward'], $_POST['coin_reward'], isset($_POST['is_active']) ? 1 : 0, $_POST['game_id']]);
            $success = "Game berhasil diupdate";
        } elseif ($_POST['action'] === 'delete') {
            $stmt = $pdo->prepare("DELETE FROM games WHERE game_id = ?");
            $stmt->execute([$_POST['game_id']]);
            $success = "Game berhasil dihapus";
        }
    }
}

$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM games WHERE game_id = ?");
    $stmt->execute([$_GET['edit']]);
    $editData = $stmt->fetch();
}

$stmt = $pdo->query("SELECT * FROM games ORDER BY game_id");
$games = $stmt->fetchAll();
?>

<div class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-gamepad"></i> Manajemen Game</h1>
        <button class="btn btn-primary" onclick="document.getElementById('formModal').style.display='block'">
            <i class="fas fa-plus"></i> Tambah Game
        </button>
    </div>

    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <div class="table-card">
        <div class="card-header">
            <h3>Daftar Game (<?= count($games) ?>)</h3>
        </div>
        <div class="card-body">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Game</th>
                        <th>Slug</th>
                        <th>Kesulitan</th>
                        <th>Max Score</th>
                        <th>Time Limit</th>
                        <th>Reward</th>
                        <th>Dimainkan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($games as $game): ?>
                        <tr>
                            <td><?= $game['game_id'] ?></td>
                            <td><?= htmlspecialchars($game['name']) ?></td>
                            <td><code><?= $game['slug'] ?></code></td>
                            <td><span class="difficulty-badge <?= $game['difficulty'] ?>"><?= ucfirst($game['difficulty']) ?></span></td>
                            <td><?= $game['max_score'] ?></td>
                            <td><?= $game['time_limit'] ?>s</td>
                            <td><?= $game['exp_reward'] ?> EXP / <?= $game['coin_reward'] ?> Coins</td>
                            <td><?= number_format($game['play_count']) ?>x</td>
                            <td><span class="status-badge <?= $game['is_active'] ? 'active' : 'inactive' ?>"><?= $game['is_active'] ? 'Aktif' : 'Nonaktif' ?></span></td>
                            <td>
                                <a href="?edit=<?= $game['game_id'] ?>" class="btn-icon"><i class="fas fa-edit"></i></a>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Yakin hapus game ini?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="game_id" value="<?= $game['game_id'] ?>">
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
        <h2><?= $editData ? 'Edit' : 'Tambah' ?> Game</h2>
        <form method="POST">
            <input type="hidden" name="action" value="<?= $editData ? 'edit' : 'add' ?>">
            <?php if ($editData): ?>
                <input type="hidden" name="game_id" value="<?= $editData['game_id'] ?>">
            <?php endif; ?>
            
            <div class="form-grid">
                <div class="form-group">
                    <label>Nama Game *</label>
                    <input type="text" name="name" required value="<?= $editData['name'] ?? '' ?>">
                </div>
                <div class="form-group">
                    <label>Slug *</label>
                    <input type="text" name="slug" required value="<?= $editData['slug'] ?? '' ?>">
                </div>
                <div class="form-group">
                    <label>Kesulitan *</label>
                    <select name="difficulty" required>
                        <option value="mudah" <?= ($editData['difficulty'] ?? '') === 'mudah' ? 'selected' : '' ?>>Mudah</option>
                        <option value="sedang" <?= ($editData['difficulty'] ?? '') === 'sedang' ? 'selected' : '' ?>>Sedang</option>
                        <option value="sulit" <?= ($editData['difficulty'] ?? '') === 'sulit' ? 'selected' : '' ?>>Sulit</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <input type="text" name="category" value="<?= $editData['category'] ?? '' ?>">
                </div>
                <div class="form-group">
                    <label>Folder Path</label>
                    <input type="text" name="folder_path" value="<?= $editData['folder_path'] ?? '' ?>">
                </div>
                <div class="form-group">
                    <label>Max Score</label>
                    <input type="number" name="max_score" value="<?= $editData['max_score'] ?? 100 ?>">
                </div>
                <div class="form-group">
                    <label>Time Limit (detik)</label>
                    <input type="number" name="time_limit" value="<?= $editData['time_limit'] ?? 0 ?>">
                </div>
                <div class="form-group">
                    <label>EXP Reward</label>
                    <input type="number" name="exp_reward" value="<?= $editData['exp_reward'] ?? 10 ?>">
                </div>
                <div class="form-group">
                    <label>Coin Reward</label>
                    <input type="number" name="coin_reward" value="<?= $editData['coin_reward'] ?? 5 ?>">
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
