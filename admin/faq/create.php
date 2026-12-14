<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';
require_login();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'CSRF Token ไม่ถูกต้อง';
    } else {
        $q = trim($_POST['question'] ?? '');
        $a = trim($_POST['answer'] ?? '');
        $ord = filter_input(INPUT_POST, 'sort_order', FILTER_VALIDATE_INT) ?: 0;
        if ($q === '' || $a === '') {
            $error = 'กรุณากรอกคำถามและคำตอบ';
        } else {
            $stmt = getDB()->prepare('INSERT INTO faqs (question, answer, sort_order) VALUES (:q, :a, :ord)');
            $stmt->execute([':q' => $q, ':a' => $a, ':ord' => $ord]);
            set_flash('success', 'เพิ่มคำถามเรียบร้อยแล้ว');
            redirect('admin/faq/index.php');
        }
    }
}

$adminTitle = 'เพิ่มคำถามที่พบบ่อย';
$adminActive = 'faq';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="cd-card p-4" style="max-width: 680px;">
    <?php if ($error !== ''): ?><div class="alert alert-danger small"><?= e($error) ?></div><?php endif; ?>
    <form method="POST">
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label fw-semibold small">คำถาม *</label><input type="text" name="question" class="form-control" required></div>
        <div class="mb-3"><label class="form-label fw-semibold small">คำตอบ *</label><textarea name="answer" rows="4" class="form-control" required></textarea></div>
        <div class="mb-4"><label class="form-label fw-semibold small">ลำดับ</label><input type="number" name="sort_order" class="form-control" value="1"></div>
        <button type="submit" class="btn btn-cd-blue btn-sm">บันทึกคำถาม</button>
        <a href="<?= e(url('admin/faq/index.php')) ?>" class="btn btn-outline-secondary btn-sm">ยกเลิก</a>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
