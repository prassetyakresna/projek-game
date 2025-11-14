<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';

if (!isAdminLoggedIn() || getAdminData()['role'] !== 'super_admin') {
    header('Location: ../index.php');
    exit;
}

$pageTitle = 'Manajemen Admin';
include '../includes/header.php';
include '../includes/sidebar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add') {
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO admins (username, email, password, full_name, role, phone, created_by) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$_POST['username'], $_POST['email'], $password, $_POST['full_name'], $_POST['role'], $_POST['phone'], $_SESSION['admin_id']]);
            $success = "Admin berhasil ditambahkan";
        } elseif ($_POST['action'] === 'edit') {
            if (!empty($_POST['password'])) {
                $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE admins SET username=?, email=?, password=?, full_name=?, role=?, phone=? WHERE admin_id=?");
                $stmt->execute([$_POST['username'], $_POST['email'], $password, $_POST['full_name'], $_POST['role'], $_POST['phone'], $_POST['admin_id']]);
            } else {
                $stmt = $pdo->prepare("UPDATE admins SET username=?, email=?, full_name=?, role=?, phone=? WHERE admin_id=?");
                $stmt->execute([$_POST['username'], $_POST['email'], $_POST['full_name'], $_POST['role'], $_POST['phone'], $_POST['admin_id']]);
            }
            $success = "Admin berhasil diupdate";
        } elseif ($_POST['action'] === 'delete') {
            $stmt = $pdo->prepare("DELETE FROM admins WHERE admin_id = ?");
            $stmt->execute([$_POST['admin_id']]);
            $success = "Admin berhasil dihapus";
        } elseif ($_POST['action'] === 'toggle_status') {
            $stmt = $pdo->prepare("UPDATE admins SET is_active = NOT is_active WHERE admin_id = ?");
            $stmt->execute([$_POST['admin_id']]);
            $success = "Status admin berhasil diubah";
        }
    }
}

$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE admin_id = ?");
    $stmt->execute([$_GET['edit']]);
    $editData = $stmt->fetch();
}

$stmt = $pdo->query("SELECT * FROM admins ORDER BY created_at DESC");
$admins = $stmt->fetchAll();
?>

<div class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-user-shield"></i> Manajemen Admin</h1>
        <button class="btn btn-primary" onclick="document.getElementById('formModal').style.display='block'">
            <i class="fas fa-plus"></i> Tambah Admin
        </button>
    </div>

    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <div class="table-card">
        <div class="card-header">
            <h3>Daftar Admin (<?= count($admins) ?>)</h3>
        </div>
        <div class="card-body">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Nama Lengkap</th>
                        <th>Role</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Last Login</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($admins as $admin): ?>
                        <tr>
                            <td><?= $admin['admin_id'] ?></td>
                            <td><?= htmlspecialchars($admin['username']) ?></td>
                            <td><?= htmlspecialchars($admin['email']) ?></td>
                            <td><?= htmlspecialchars($admin['full_name']) ?></td>
                            <td><span class="role-badge <?= $admin['role'] ?>"><?= ucfirst(str_replace('_', ' ', $admin['role'])) ?></span></td>
                            <td><?= htmlspecialchars($admin['phone']) ?></td>
                            <td><span class="status-badge <?= $admin['is_active'] ? 'active' : 'inactive' ?>"><?= $admin['is_active'] ? 'Aktif' : 'Nonaktif' ?></span></td>
                            <td><?= $admin['last_login'] ? date('d/m/Y H:i', strtotime($admin['last_login'])) : '-' ?></td>
                            <td>
                                <a href="?edit=<?= $admin['admin_id'] ?>" class="btn-icon"><i class="fas fa-edit"></i></a>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="action" value="toggle_status">
                                    <input type="hidden" name="admin_id" value="<?= $admin['admin_id'] ?>">
                                    <button type="submit" class="btn-icon"><i class="fas fa-toggle-on"></i></button>
                                </form>
                                <?php if ($admin['admin_id'] != $_SESSION['admin_id']): ?>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Yakin hapus admin ini?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="admin_id" value="<?= $admin['admin_id'] ?>">
                                    <button type="submit" class="btn-icon btn-danger"><i class="fas fa-trash"></i></button>
                                </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="formModal" class="modal" style="display: <?= $editData ? 'block' : 'none' ?>">
    <div class="modal-content" style="max-width: 700px;">
        <span class="close" onclick="document.getElementById('formModal').style.display='none'">&times;</span>
        <h2><?= $editData ? 'Edit' : 'Tambah' ?> Admin</h2>
        <form method="POST">
            <input type="hidden" name="action" value="<?= $editData ? 'edit' : 'add' ?>">
            <?php if ($editData): ?>
                <input type="hidden" name="admin_id" value="<?= $editData['admin_id'] ?>">
            <?php endif; ?>
            
            <div class="form-grid">
                <div class="form-group">
                    <label>Username *</label>
                    <input type="text" name="username" required value="<?= $editData['username'] ?? '' ?>">
                </div>
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" required value="<?= $editData['email'] ?? '' ?>">
                </div>
            </div>
            
            <div class="form-group">
                <label>Nama Lengkap *</label>
                <input type="text" name="full_name" required value="<?= $editData['full_name'] ?? '' ?>">
            </div>
            
            <div class="form-grid">
                <div class="form-group">
                    <label>Role *</label>
                    <select name="role" required>
                        <option value="admin" <?= ($editData['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
                        <option value="moderator" <?= ($editData['role'] ?? '') === 'moderator' ? 'selected' : '' ?>>Moderator</option>
                        <option value="super_admin" <?= ($editData['role'] ?? '') === 'super_admin' ? 'selected' : '' ?>>Super Admin</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="phone" value="<?= $editData['phone'] ?? '' ?>">
                </div>
            </div>
            
            <div class="form-group">
                <label>Password <?= $editData ? '(Kosongkan jika tidak diubah)' : '*' ?></label>
                <input type="password" name="password" <?= $editData ? '' : 'required' ?>>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('formModal').style.display='none'">Batal</button>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
