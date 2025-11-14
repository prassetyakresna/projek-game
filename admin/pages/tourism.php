<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';

if (!isAdminLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

$pageTitle = 'Manajemen Wisata';
include '../includes/header.php';
include '../includes/sidebar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add') {
            $stmt = $pdo->prepare("INSERT INTO tourist_destinations (province_id, name, category, description, rating) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$_POST['province_id'], $_POST['name'], $_POST['category'], $_POST['description'], $_POST['rating']]);
            $success = "Destinasi wisata berhasil ditambahkan";
        } elseif ($_POST['action'] === 'delete') {
            $stmt = $pdo->prepare("DELETE FROM tourist_destinations WHERE destination_id = ?");
            $stmt->execute([$_POST['destination_id']]);
            $success = "Destinasi wisata berhasil dihapus";
        }
    }
}

$stmt = $pdo->query("SELECT td.*, p.name as province_name FROM tourist_destinations td JOIN provinces p ON td.province_id = p.province_id ORDER BY p.name");
$destinations = $stmt->fetchAll();

$provinces = $pdo->query("SELECT province_id, name FROM provinces ORDER BY name")->fetchAll();
?>

<div class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-camera"></i> Manajemen Wisata</h1>
        <button class="btn btn-primary" onclick="document.getElementById('formModal').style.display='block'">
            <i class="fas fa-plus"></i> Tambah Destinasi
        </button>
    </div>

    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <div class="table-card">
        <div class="card-header">
            <h3>Daftar Destinasi Wisata (<?= count($destinations) ?>)</h3>
        </div>
        <div class="card-body">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Provinsi</th>
                        <th>Nama Destinasi</th>
                        <th>Kategori</th>
                        <th>Rating</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($destinations as $dest): ?>
                        <tr>
                            <td><?= $dest['destination_id'] ?></td>
                            <td><?= htmlspecialchars($dest['province_name']) ?></td>
                            <td><?= htmlspecialchars($dest['name']) ?></td>
                            <td><span class="category-badge"><?= ucfirst($dest['category']) ?></span></td>
                            <td>
                                <?php for ($i = 0; $i < floor($dest['rating']); $i++): ?>⭐<?php endfor; ?>
                                (<?= $dest['rating'] ?>)
                            </td>
                            <td>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Yakin hapus destinasi ini?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="destination_id" value="<?= $dest['destination_id'] ?>">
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
        <h2>Tambah Destinasi Wisata</h2>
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
                        <option value="alam">Alam</option>
                        <option value="budaya">Budaya</option>
                        <option value="sejarah">Sejarah</option>
                        <option value="religi">Religi</option>
                        <option value="kuliner">Kuliner</option>
                        <option value="belanja">Belanja</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Rating (0-5)</label>
                    <input type="number" name="rating" min="0" max="5" step="0.1" value="0">
                </div>
            </div>
            
            <div class="form-group">
                <label>Nama Destinasi *</label>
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
