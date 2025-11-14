<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';

if (!isAdminLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

$pageTitle = 'Manajemen Provinsi';
include '../includes/header.php';
include '../includes/sidebar.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add') {
            $stmt = $pdo->prepare("INSERT INTO provinces (name, capital, population, area, description, region, timezone, vehicle_code) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$_POST['name'], $_POST['capital'], $_POST['population'], $_POST['area'], $_POST['description'], $_POST['region'], $_POST['timezone'], $_POST['vehicle_code']]);
            $success = "Provinsi berhasil ditambahkan";
        } elseif ($_POST['action'] === 'edit') {
            $stmt = $pdo->prepare("UPDATE provinces SET name=?, capital=?, population=?, area=?, description=?, region=?, timezone=?, vehicle_code=? WHERE province_id=?");
            $stmt->execute([$_POST['name'], $_POST['capital'], $_POST['population'], $_POST['area'], $_POST['description'], $_POST['region'], $_POST['timezone'], $_POST['vehicle_code'], $_POST['province_id']]);
            $success = "Provinsi berhasil diupdate";
        } elseif ($_POST['action'] === 'delete') {
            $stmt = $pdo->prepare("DELETE FROM provinces WHERE province_id = ?");
            $stmt->execute([$_POST['province_id']]);
            $success = "Provinsi berhasil dihapus";
        }
    }
}

// Get edit data
$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM provinces WHERE province_id = ?");
    $stmt->execute([$_GET['edit']]);
    $editData = $stmt->fetch();
}

// Get provinces
$stmt = $pdo->query("SELECT * FROM provinces ORDER BY name");
$provinces = $stmt->fetchAll();
?>

<div class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-map-marked-alt"></i> Manajemen Provinsi</h1>
        <button class="btn btn-primary" onclick="document.getElementById('formModal').style.display='block'">
            <i class="fas fa-plus"></i> Tambah Provinsi
        </button>
    </div>

    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <div class="table-card">
        <div class="card-header">
            <h3>Daftar Provinsi (<?= count($provinces) ?>)</h3>
        </div>
        <div class="card-body">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Provinsi</th>
                        <th>Ibu Kota</th>
                        <th>Populasi</th>
                        <th>Luas</th>
                        <th>Region</th>
                        <th>Kode Kendaraan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($provinces as $prov): ?>
                        <tr>
                            <td><?= $prov['province_id'] ?></td>
                            <td><?= htmlspecialchars($prov['name']) ?></td>
                            <td><?= htmlspecialchars($prov['capital']) ?></td>
                            <td><?= htmlspecialchars($prov['population']) ?></td>
                            <td><?= htmlspecialchars($prov['area']) ?></td>
                            <td><span class="region-badge"><?= $prov['region'] ?></span></td>
                            <td><span class="vehicle-badge"><?= $prov['vehicle_code'] ?></span></td>
                            <td>
                                <a href="?edit=<?= $prov['province_id'] ?>" class="btn-icon" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Yakin hapus provinsi ini?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="province_id" value="<?= $prov['province_id'] ?>">
                                    <button type="submit" class="btn-icon btn-danger" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Form -->
<div id="formModal" class="modal" style="display: <?= $editData ? 'block' : 'none' ?>">
    <div class="modal-content" style="max-width: 800px;">
        <span class="close" onclick="document.getElementById('formModal').style.display='none'">&times;</span>
        <h2><?= $editData ? 'Edit' : 'Tambah' ?> Provinsi</h2>
        <form method="POST">
            <input type="hidden" name="action" value="<?= $editData ? 'edit' : 'add' ?>">
            <?php if ($editData): ?>
                <input type="hidden" name="province_id" value="<?= $editData['province_id'] ?>">
            <?php endif; ?>
            
            <div class="form-grid">
                <div class="form-group">
                    <label>Nama Provinsi *</label>
                    <input type="text" name="name" required value="<?= $editData['name'] ?? '' ?>">
                </div>
                <div class="form-group">
                    <label>Ibu Kota *</label>
                    <input type="text" name="capital" required value="<?= $editData['capital'] ?? '' ?>">
                </div>
                <div class="form-group">
                    <label>Populasi</label>
                    <input type="text" name="population" value="<?= $editData['population'] ?? '' ?>">
                </div>
                <div class="form-group">
                    <label>Luas Wilayah</label>
                    <input type="text" name="area" value="<?= $editData['area'] ?? '' ?>">
                </div>
                <div class="form-group">
                    <label>Region *</label>
                    <select name="region" required>
                        <option value="Sumatera" <?= ($editData['region'] ?? '') === 'Sumatera' ? 'selected' : '' ?>>Sumatera</option>
                        <option value="Jawa" <?= ($editData['region'] ?? '') === 'Jawa' ? 'selected' : '' ?>>Jawa</option>
                        <option value="Kalimantan" <?= ($editData['region'] ?? '') === 'Kalimantan' ? 'selected' : '' ?>>Kalimantan</option>
                        <option value="Sulawesi" <?= ($editData['region'] ?? '') === 'Sulawesi' ? 'selected' : '' ?>>Sulawesi</option>
                        <option value="Maluku" <?= ($editData['region'] ?? '') === 'Maluku' ? 'selected' : '' ?>>Maluku</option>
                        <option value="Nusa Tenggara" <?= ($editData['region'] ?? '') === 'Nusa Tenggara' ? 'selected' : '' ?>>Nusa Tenggara</option>
                        <option value="Papua" <?= ($editData['region'] ?? '') === 'Papua' ? 'selected' : '' ?>>Papua</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Timezone</label>
                    <select name="timezone">
                        <option value="WIB" <?= ($editData['timezone'] ?? '') === 'WIB' ? 'selected' : '' ?>>WIB</option>
                        <option value="WITA" <?= ($editData['timezone'] ?? '') === 'WITA' ? 'selected' : '' ?>>WITA</option>
                        <option value="WIT" <?= ($editData['timezone'] ?? '') === 'WIT' ? 'selected' : '' ?>>WIT</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Kode Kendaraan</label>
                    <input type="text" name="vehicle_code" value="<?= $editData['vehicle_code'] ?? '' ?>">
                </div>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="description" rows="4"><?= $editData['description'] ?? '' ?></textarea>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan
                </button>
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('formModal').style.display='none'">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
