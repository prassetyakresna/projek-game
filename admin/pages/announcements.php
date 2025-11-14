<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';

if (!isAdminLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

$pageTitle = 'Manajemen Pengumuman';
include '../includes/header.php';
include '../includes/sidebar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $admin_id = $_SESSION['admin_id'];
        if ($_POST['action'] === 'add') {
            $stmt = $pdo->prepare("INSERT INTO announcements (title, content, type, is_active, start_date, end_date, created_by) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$_POST['title'], $_POST['content'], $_POST['type'], isset($_POST['is_active']) ? 1 : 0, $_POST['start_date'] ?: null, $_POST['end_date'] ?: null, $admin_id]);
            $success = "Pengumuman berhasil ditambahkan";
        } elseif ($_POST['action'] === 'edit') {
            $stmt = $pdo->prepare("UPDATE announcements SET title=?, content=?, type=?, is_active=?, start_date=?, end_date=? WHERE announcement_id=?");
            $stmt->execute([$_POST['title'], $_POST['content'], $_POST['type'], isset($_POST['is_active']) ? 1 : 0, $_POST['start_date'] ?: null, $_POST['end_date'] ?: null, $_POST['announcement_id']]);
            $success = "Pengumuman berhasil diupdate";
        } elseif ($_POST['action'] === 'delete') {
            $stmt = $pdo->prepare("DELETE FROM announcements WHERE announcement_id = ?");
            $stmt->execute([$_POST['announcement_id']]);
            $success = "Pengumuman berhasil dihapus";
        }
    }
}

$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM announcements WHERE announcement_id = ?");
    $stmt->execute([$_GET['edit']]);
    $editData = $stmt->fetch();
}

$stmt = $pdo->query("SELECT a.*, ad.full_name as creator FROM announcements a LEFT JOIN admins ad ON a.created_by = ad.admin_id ORDER BY a.created_at DESC");
$announcements = $stmt->fetchAll();
?>

<div class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-bullhorn"></i> Manajemen Pengumuman</h1>
        <button class="btn btn-primary" onclick="document.getElementById('formModal').style.display='block'">
            <i class="fas fa-plus"></i> Tambah Pengumuman
        </button>
    </div>

    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <div class="table-card">
        <div class="card-header">
            <h3>Daftar Pengumuman (<?= count($announcements) ?>)</h3>
        </div>
        <div class="card-body">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Judul</th>
                        <th>Tipe</th>
                        <th>Periode</th>
                        <th>Dibuat Oleh</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($announcements as $ann): ?>
                        <tr>
                            <td><?= $ann['announcement_id'] ?></td>
                            <td><?= htmlspecialchars($ann['title']) ?></td>
                            <td><span class="type-badge <?= $ann['type'] ?>"><?= ucfirst($ann['type']) ?></span></td>
                            <td>
                                <?php if ($ann['start_date']): ?>
                                    <?= date('d/m/Y', strtotime($ann['start_date'])) ?> - 
                                    <?= $ann['end_date'] ? date('d/m/Y', strtotime($ann['end_date'])) : 'Selamanya' ?>
                                <?php else: ?>
                                    Selamanya
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($ann['creator'] ?? 'Unknown') ?></td>
                            <td><span class="status-badge <?= $ann['is_active'] ? 'active' : 'inactive' ?>"><?= $ann['is_active'] ? 'Aktif' : 'Nonaktif' ?></span></td>
                            <td>
                                <a href="?edit=<?= $ann['announcement_id'] ?>" class="btn-icon"><i class="fas fa-edit"></i></a>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Yakin hapus pengumuman ini?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="announcement_id" value="<?= $ann['announcement_id'] ?>">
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
        <h2><?= $editData ? 'Edit' : 'Tambah' ?> Pengumuman</h2>
        <form method="POST">
            <input type="hidden" name="action" value="<?= $editData ? 'edit' : 'add' ?>">
            <?php if ($editData): ?>
                <input type="hidden" name="announcement_id" value="<?= $editData['announcement_id'] ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label>Judul *</label>
                <input type="text" name="title" required value="<?= $editData['title'] ?? '' ?>">
            </div>
            
            <div class="form-group">
                <label>Konten *</label>
                <textarea name="content" rows="5" required><?= $editData['content'] ?? '' ?></textarea>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label>Tipe *</label>
                    <select name="type" required>
                        <option value="info" <?= ($editData['type'] ?? '') === 'info' ? 'selected' : '' ?>>Info</option>
                        <option value="warning" <?= ($editData['type'] ?? '') === 'warning' ? 'selected' : '' ?>>Warning</option>
                        <option value="success" <?= ($editData['type'] ?? '') === 'success' ? 'selected' : '' ?>>Success</option>
                        <option value="danger" <?= ($editData['type'] ?? '') === 'danger' ? 'selected' : '' ?>>Danger</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Tanggal Mulai</label>
                    <input type="date" name="start_date" value="<?= $editData['start_date'] ?? '' ?>">
                </div>
                <div class="form-group">
                    <label>Tanggal Selesai</label>
                    <input type="date" name="end_date" value="<?= $editData['end_date'] ?? '' ?>">
                </div>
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
