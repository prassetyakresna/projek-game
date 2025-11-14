<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';

if (!isAdminLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

$pageTitle = 'Manajemen Budaya';
include '../includes/header.php';
include '../includes/sidebar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add') {
            $stmt = $pdo->prepare("INSERT INTO cultures (province_id, category, name, description) VALUES (?, ?, ?, ?)");
            $stmt->execute([$_POST['province_id'], $_POST['category'], $_POST['name'], $_POST['description']]);
            $success = "Budaya berhasil ditambahkan";
        } elseif ($_POST['action'] === 'delete') {
            $stmt = $pdo->prepare("DELETE FROM cultures WHERE culture_id = ?");
            $stmt->execute([$_POST['culture_id']]);
            $success = "Budaya berhasil dihapus";
        }
    }
}

$stmt = $pdo->query("SELECT c.*, p.name as province_name FROM cultures c JOIN provinces p ON c.province_id = p.province_id ORDER BY p.name, c.category");
$cultures = $stmt->fetchAll();

$provinces = $pdo->query("SELECT province_id, name FROM provinces ORDER BY name")->fetchAll();
?>

<div class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-theater-masks"></i> Manajemen Budaya</h1>
        <button class="btn btn-primary" onclick="document.getElementById('formModal').style.display='block'">
            <i class="fas fa-plus"></i> Tambah Budaya
        </button>
    </div>

    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <div class="table-card">
        <div class="card-header">
            <h3>Daftar Budaya (<?= count($cultures) ?>)</h3>
        </div>
        <div class="card-body">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Provinsi</th>
                        <th>Kategori</th>
                        <th>Nama</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cultures as $culture): ?>
                        <tr>
                            <td><?= $culture['culture_id'] ?></td>
                            <td><?= htmlspecialchars($culture['province_name']) ?></td>
                            <td><span class="category-badge"><?= ucfirst($culture['category']) ?></span></td>
                            <td><?= htmlspecialchars($culture['name']) ?></td>
                            <td><?= htmlspecialchars(substr($culture['description'], 0, 60)) ?>...</td>
                            <td>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Yakin hapus budaya ini?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="culture_id" value="<?= $culture['culture_id'] ?>">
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

<div id="formModal" class="modal">
    <div class="modal-content" style="max-width: 700px;">
        <span class="close" onclick="document.getElementById('formModal').style.display='none'">&times;</span>
        <h2>Tambah Budaya</h2>
        <form method="POST">
            <input type="hidden" name="action" value="add">
            
            <div class="form-grid">
                <div class="form-group">
                    <label>Provinsi *</label>
                    <select name="province_id" required>
                        <option value="">Pilih Provinsi</option>
                        <?php foreach ($provinces as $prov): ?>
                            <option value="<?= $prov['province_id'] ?>"><?= htmlspecialchars($prov['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Kategori *</label>
                    <select name="category" required>
                        <option value="tarian">Tarian</option>
                        <option value="musik">Musik</option>
                        <option value="pakaian_adat">Pakaian Adat</option>
                        <option value="rumah_adat">Rumah Adat</option>
                        <option value="upacara_adat">Upacara Adat</option>
                        <option value="kuliner">Kuliner</option>
                        <option value="kerajinan">Kerajinan</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label>Nama *</label>
                <input type="text" name="name" required>
            </div>
            
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="description" rows="4"></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('formModal').style.display='none'">Batal</button>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
