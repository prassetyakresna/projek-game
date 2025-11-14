<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';

if (!isAdminLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

$pageTitle = 'Manajemen Soal Kuis';
include '../includes/header.php';
include '../includes/sidebar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add_question') {
            $stmt = $pdo->prepare("INSERT INTO quiz_questions (question_text, question_type, difficulty, points, time_limit, is_active) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$_POST['question_text'], $_POST['question_type'], $_POST['difficulty'], $_POST['points'], $_POST['time_limit'], isset($_POST['is_active']) ? 1 : 0]);
            $question_id = $pdo->lastInsertId();
            
            // Add answers
            if (isset($_POST['answers'])) {
                foreach ($_POST['answers'] as $idx => $answer) {
                    if (!empty($answer)) {
                        $is_correct = isset($_POST['correct_answer']) && $_POST['correct_answer'] == $idx ? 1 : 0;
                        $stmt = $pdo->prepare("INSERT INTO quiz_answers (question_id, answer_text, is_correct, order_number) VALUES (?, ?, ?, ?)");
                        $stmt->execute([$question_id, $answer, $is_correct, $idx]);
                    }
                }
            }
            $success = "Soal berhasil ditambahkan";
        } elseif ($_POST['action'] === 'delete') {
            $stmt = $pdo->prepare("DELETE FROM quiz_questions WHERE question_id = ?");
            $stmt->execute([$_POST['question_id']]);
            $success = "Soal berhasil dihapus";
        }
    }
}

$stmt = $pdo->query("SELECT q.*, COUNT(a.answer_id) as answer_count FROM quiz_questions q LEFT JOIN quiz_answers a ON q.question_id = a.question_id GROUP BY q.question_id ORDER BY q.question_id DESC");
$questions = $stmt->fetchAll();
?>

<div class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-question-circle"></i> Manajemen Soal Kuis</h1>
        <button class="btn btn-primary" onclick="document.getElementById('formModal').style.display='block'">
            <i class="fas fa-plus"></i> Tambah Soal
        </button>
    </div>

    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <div class="table-card">
        <div class="card-header">
            <h3>Daftar Soal (<?= count($questions) ?>)</h3>
        </div>
        <div class="card-body">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pertanyaan</th>
                        <th>Tipe</th>
                        <th>Kesulitan</th>
                        <th>Poin</th>
                        <th>Jawaban</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($questions as $q): ?>
                        <tr>
                            <td><?= $q['question_id'] ?></td>
                            <td><?= htmlspecialchars(substr($q['question_text'], 0, 80)) ?>...</td>
                            <td><span class="type-badge"><?= $q['question_type'] ?></span></td>
                            <td><span class="difficulty-badge <?= $q['difficulty'] ?>"><?= ucfirst($q['difficulty']) ?></span></td>
                            <td><?= $q['points'] ?></td>
                            <td><?= $q['answer_count'] ?> jawaban</td>
                            <td><span class="status-badge <?= $q['is_active'] ? 'active' : 'inactive' ?>"><?= $q['is_active'] ? 'Aktif' : 'Nonaktif' ?></span></td>
                            <td>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Yakin hapus soal ini?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="question_id" value="<?= $q['question_id'] ?>">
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
    <div class="modal-content" style="max-width: 800px;">
        <span class="close" onclick="document.getElementById('formModal').style.display='none'">&times;</span>
        <h2>Tambah Soal Kuis</h2>
        <form method="POST">
            <input type="hidden" name="action" value="add_question">
            
            <div class="form-group">
                <label>Pertanyaan *</label>
                <textarea name="question_text" rows="3" required></textarea>
            </div>
            
            <div class="form-grid">
                <div class="form-group">
                    <label>Tipe Soal *</label>
                    <select name="question_type" required>
                        <option value="multiple_choice">Multiple Choice</option>
                        <option value="true_false">True/False</option>
                        <option value="matching">Matching</option>
                        <option value="fill_blank">Fill in the Blank</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Kesulitan *</label>
                    <select name="difficulty" required>
                        <option value="mudah">Mudah</option>
                        <option value="sedang">Sedang</option>
                        <option value="sulit">Sulit</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Poin</label>
                    <input type="number" name="points" value="10">
                </div>
                <div class="form-group">
                    <label>Time Limit (detik)</label>
                    <input type="number" name="time_limit" value="30">
                </div>
            </div>

            <div class="form-group">
                <label>Jawaban</label>
                <div id="answersContainer">
                    <div class="answer-item">
                        <input type="radio" name="correct_answer" value="0" required>
                        <input type="text" name="answers[]" placeholder="Jawaban 1" required>
                    </div>
                    <div class="answer-item">
                        <input type="radio" name="correct_answer" value="1">
                        <input type="text" name="answers[]" placeholder="Jawaban 2">
                    </div>
                    <div class="answer-item">
                        <input type="radio" name="correct_answer" value="2">
                        <input type="text" name="answers[]" placeholder="Jawaban 3">
                    </div>
                    <div class="answer-item">
                        <input type="radio" name="correct_answer" value="3">
                        <input type="text" name="answers[]" placeholder="Jawaban 4">
                    </div>
                </div>
                <small>Pilih radio button untuk jawaban yang benar</small>
            </div>

            <div class="form-group">
                <label><input type="checkbox" name="is_active" checked> Aktif</label>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('formModal').style.display='none'">Batal</button>
            </div>
        </form>
    </div>
</div>

<style>
.answer-item {
    display: flex;
    gap: 10px;
    margin-bottom: 10px;
    align-items: center;
}
.answer-item input[type="text"] {
    flex: 1;
}
</style>

<?php include '../includes/footer.php'; ?>
