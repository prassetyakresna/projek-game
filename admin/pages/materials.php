<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';

if (!isAdminLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

$pageTitle = 'Manajemen Materi';
include '../includes/header.php';
include '../includes/sidebar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add') {
            $stmt = $pdo->prepare("INSERT INTO learning_materials (category, title, content, icon, order_number, is_active) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$_POST['category'], $_POST['title'], $_POST['content'], $_POST['icon'], $_POST['order_number'], isset($_POST['is_active']) ? 1 : 0]);
            $success = "Materi berhasil ditambahkan";
        } elseif ($_POST['action'] === 'edit') {
            $stmt = $pdo->prepare("UPDATE learning_materials SET category=?, title=?, content=?, icon=?, order_number=?, is_active=? WHERE material_id=?");
            $stmt->execute([$_POST['category'], $_POST['title'], $_POST['content'], $_POST['icon'], $_POST['order_number'], isset($_POST['is_active']) ? 1 : 0, $_POST['material_id']]);
            $success = "Materi berhasil diupdate";
        } elseif ($_POST['action'] === 'delete') {
            $stmt = $pdo->prepare("DELETE FROM learning_materials WHERE material_id = ?");
            $stmt->execute([$_POST['material_id']]);
            $success = "Materi berhasil dihapus";
        }
    }
}

$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM learning_materials WHERE material_id = ?");
    $stmt->execute([$_GET['edit']]);
    $editData = $stmt->fetch();
}

$stmt = $pdo->query("SELECT * FROM learning_materials ORDER BY category, order_number");
$materials = $stmt->fetchAll();
?>

<div class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-book"></i> Manajemen Materi Pembelajaran</h1>
        <button class="btn btn-primary" onclick="document.getElementById('formModal').style.display='block'">
            <i class="fas fa-plus"></i> Tambah Materi
        </button>
    </div>

    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <div class="table-card">
        <div class="card-header">
            <h3>Daftar Materi (<?= count($materials) ?>)</h3>
        </div>
        <div class="card-body">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Kategori</th>
                        <th>Judul</th>
                        <th>Icon</th>
                        <th>Urutan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($materials as $mat): ?>
                        <tr>
                            <td><?= $mat['material_id'] ?></td>
                            <td><span class="category-badge <?= $mat['category'] ?>"><?= ucfirst($mat['category']) ?></span></td>
                            <td><?= htmlspecialchars($mat['title']) ?></td>
                            <td><i class="fas <?= $mat['icon'] ?>"></i></td>
                            <td><?= $mat['order_number'] ?></td>
                            <td><span class="status-badge <?= $mat['is_active'] ? 'active' : 'inactive' ?>"><?= $mat['is_active'] ? 'Aktif' : 'Nonaktif' ?></span></td>
                            <td>
                                <a href="?edit=<?= $mat['material_id'] ?>" class="btn-icon"><i class="fas fa-edit"></i></a>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Yakin hapus materi ini?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="material_id" value="<?= $mat['material_id'] ?>">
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
    <div class="modal-content" style="max-width: 900px;">
        <span class="close" onclick="document.getElementById('formModal').style.display='none'">&times;</span>
        <h2><?= $editData ? 'Edit' : 'Tambah' ?> Materi</h2>
        <form method="POST">
            <input type="hidden" name="action" value="<?= $editData ? 'edit' : 'add' ?>">
            <?php if ($editData): ?>
                <input type="hidden" name="material_id" value="<?= $editData['material_id'] ?>">
            <?php endif; ?>
            
            <div class="form-grid">
                <div class="form-group">
                    <label>Kategori *</label>
                    <select name="category" required>
                        <option value="geografis" <?= ($editData['category'] ?? '') === 'geografis' ? 'selected' : '' ?>>Geografis</option>
                        <option value="demografi" <?= ($editData['category'] ?? '') === 'demografi' ? 'selected' : '' ?>>Demografi</option>
                        <option value="ekonomi" <?= ($editData['category'] ?? '') === 'ekonomi' ? 'selected' : '' ?>>Ekonomi</option>
                        <option value="budaya" <?= ($editData['category'] ?? '') === 'budaya' ? 'selected' : '' ?>>Budaya</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Icon (FontAwesome)</label>
                    <input type="text" name="icon" value="<?= $editData['icon'] ?? 'fa-book' ?>" placeholder="fa-book">
                </div>
                <div class="form-group">
                    <label>Urutan</label>
                    <input type="number" name="order_number" value="<?= $editData['order_number'] ?? 0 ?>">
                </div>
            </div>
            
            <div class="form-group">
                <label>Judul *</label>
                <input type="text" name="title" required value="<?= $editData['title'] ?? '' ?>">
            </div>
            
            <div class="form-group">
                <label>Konten *</label>
                <textarea name="content" rows="10" required><?= $editData['content'] ?? '' ?></textarea>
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
