<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';

if (!isAdminLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

$pageTitle = 'Manajemen Jawaban Kuis';
include '../includes/header.php';
include '../includes/sidebar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add') {
            $stmt = $pdo->prepare("INSERT INTO quiz_answers (question_id, answer_text, is_correct, order_number) VALUES (?, ?, ?, ?)");
            $stmt->execute([$_POST['question_id'], $_POST['answer_text'], isset($_POST['is_correct']) ? 1 : 0, $_POST['order_number']]);
            $success = "Jawaban berhasil ditambahkan";
        } elseif ($_POST['action'] === 'edit') {
            $stmt = $pdo->prepare("UPDATE quiz_answers SET question_id = ?, answer_text = ?, is_correct = ?, order_number = ? WHERE answer_id = ?");
            $stmt->execute([$_POST['question_id'], $_POST['answer_text'], isset($_POST['is_correct']) ? 1 : 0, $_POST['order_number'], $_POST['answer_id']]);
            $success = "Jawaban berhasil diupdate";
        } elseif ($_POST['action'] === 'delete') {
            $stmt = $pdo->prepare("DELETE FROM quiz_answers WHERE answer_id = ?");
            $stmt->execute([$_POST['answer_id']]);
            $success = "Jawaban berhasil dihapus";
        }
    }
}

$filter_question = isset($_GET['question_id']) ? $_GET['question_id'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';

$query = "SELECT a.*, q.question_text FROM quiz_answers a JOIN quiz_questions q ON a.question_id = q.question_id WHERE 1=1";
if ($filter_question) {
    $query .= " AND a.question_id = " . intval($filter_question);
}
if ($search) {
    $query .= " AND a.answer_text LIKE '%" . $pdo->quote($search) . "%'";
}
$query .= " ORDER BY a.question_id, a.order_number";

$stmt = $pdo->query($query);
$answers = $stmt->fetchAll();

$questions = $pdo->query("SELECT question_id, question_text FROM quiz_questions ORDER BY question_id DESC")->fetchAll();
?>

<div class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-list-ul"></i> Manajemen Jawaban Kuis</h1>
        <button class="btn btn-primary" onclick="openModal()">
            <i class="fas fa-plus"></i> Tambah Jawaban
        </button>
    </div>

    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <div class="filter-card">
        <form method="GET" class="filter-form">
            <div class="filter-group">
                <label><i class="fas fa-question-circle"></i> Filter Soal</label>
                <select name="question_id" class="filter-select">
                    <option value="">Semua Soal</option>
                    <?php foreach ($questions as $q): ?>
                        <option value="<?= $q['question_id'] ?>" <?= $filter_question == $q['question_id'] ? 'selected' : '' ?>>
                            #<?= $q['question_id'] ?> - <?= substr($q['question_text'], 0, 70) ?>...
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="filter-group">
                <label><i class="fas fa-search"></i> Cari Jawaban</label>
                <input type="text" name="search" class="filter-input" placeholder="Ketik untuk mencari..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="filter-actions">
                <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Terapkan</button>
                <?php if ($filter_question || $search): ?>
                    <a href="quiz-answers.php" class="btn btn-secondary"><i class="fas fa-redo"></i> Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="table-card">
        <div class="card-header">
            <h3>Daftar Jawaban (<?= count($answers) ?>)</h3>
        </div>
        <div class="card-body">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pertanyaan</th>
                        <th>Jawaban</th>
                        <th>Benar</th>
                        <th>Urutan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($answers as $a): ?>
                        <tr>
                            <td><?= $a['answer_id'] ?></td>
                            <td><?= htmlspecialchars(substr($a['question_text'], 0, 50)) ?>...</td>
                            <td><?= htmlspecialchars($a['answer_text']) ?></td>
                            <td><span class="status-badge <?= $a['is_correct'] ? 'active' : 'inactive' ?>"><?= $a['is_correct'] ? 'Ya' : 'Tidak' ?></span></td>
                            <td><?= $a['order_number'] ?></td>
                            <td>
                                <button onclick="editAnswer(<?= htmlspecialchars(json_encode($a)) ?>)" class="btn-icon btn-warning"><i class="fas fa-edit"></i></button>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Yakin hapus jawaban ini?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="answer_id" value="<?= $a['answer_id'] ?>">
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
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h2 id="modalTitle">Tambah Jawaban</h2>
        <form method="POST" id="answerForm">
            <input type="hidden" name="action" id="formAction" value="add">
            <input type="hidden" name="answer_id" id="answerId">
            
            <div class="form-group">
                <label>Soal *</label>
                <select name="question_id" id="questionId" required>
                    <option value="">Pilih Soal</option>
                    <?php foreach ($questions as $q): ?>
                        <option value="<?= $q['question_id'] ?>"><?= htmlspecialchars(substr($q['question_text'], 0, 80)) ?>...</option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Jawaban *</label>
                <textarea name="answer_text" id="answerText" rows="3" required></textarea>
            </div>
            
            <div class="form-grid">
                <div class="form-group">
                    <label>Urutan</label>
                    <input type="number" name="order_number" id="orderNumber" value="0" min="0">
                </div>
                <div class="form-group">
                    <label><input type="checkbox" name="is_correct" id="isCorrect"> Jawaban Benar</label>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Batal</button>
            </div>
        </form>
    </div>
</div>

<style>
.filter-card {
    background: var(--card-bg);
    border-radius: 16px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    box-shadow: 0 6px 15px var(--shadow-color), 0 0 15px var(--glow-color);
    border: 2px solid var(--border-color);
    backdrop-filter: blur(12px);
    transition: all 0.3s ease;
}
body.light-mode .filter-card {
    background: rgba(255, 255, 255, 0.95);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08), 0 0 20px rgba(139, 195, 74, 0.1);
    border: 2px solid rgba(85, 139, 47, 0.25);
}
.filter-form {
    display: grid;
    grid-template-columns: 1fr 1fr auto;
    gap: 1.25rem;
    align-items: end;
}
.filter-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}
.filter-group label {
    font-weight: 600;
    color: var(--text-primary);
    font-size: 0.9rem;
}
body.light-mode .filter-group label {
    color: #1a3a1a;
}
.filter-group label i {
    margin-right: 0.5rem;
    color: #8bc34a;
}
.filter-select, .filter-input {
    padding: 0.75rem;
    border: 2px solid var(--border-color);
    border-radius: 8px;
    background: rgba(255, 255, 255, 0.05);
    color: var(--text-primary);
    font-size: 0.95rem;
    transition: all 0.3s ease;
}
body.light-mode .filter-select,
body.light-mode .filter-input {
    background: white;
    border-color: rgba(85, 139, 47, 0.3);
    color: #1a3a1a;
}
.filter-select:focus, .filter-input:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(85, 139, 47, 0.2);
}
.filter-actions {
    display: flex;
    gap: 0.75rem;
}
@media (max-width: 768px) {
    .filter-form {
        grid-template-columns: 1fr;
    }
    .filter-actions {
        width: 100%;
    }
    .filter-actions .btn {
        flex: 1;
    }
}
</style>

<script>
function openModal() {
    document.getElementById('formModal').style.display = 'block';
    document.getElementById('modalTitle').textContent = 'Tambah Jawaban';
    document.getElementById('formAction').value = 'add';
    document.getElementById('answerForm').reset();
}

function closeModal() {
    document.getElementById('formModal').style.display = 'none';
}

function editAnswer(data) {
    document.getElementById('formModal').style.display = 'block';
    document.getElementById('modalTitle').textContent = 'Edit Jawaban';
    document.getElementById('formAction').value = 'edit';
    document.getElementById('answerId').value = data.answer_id;
    document.getElementById('questionId').value = data.question_id;
    document.getElementById('answerText').value = data.answer_text;
    document.getElementById('orderNumber').value = data.order_number;
    document.getElementById('isCorrect').checked = data.is_correct == 1;
}

window.onclick = function(event) {
    const modal = document.getElementById('formModal');
    if (event.target == modal) {
        closeModal();
    }
}
</script>

<?php include '../includes/footer.php'; ?>
