<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';
require_login();

$pdo = getDB();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$stmt = $pdo->prepare('SELECT * FROM faqs WHERE faq_id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$f = $stmt->fetch();
if (!$f) {
    set_flash('danger', 'ไม่พบคำถาม');
    redirect('admin/faq/index.php');
}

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
            $upd = $pdo->prepare('UPDATE faqs SET question=:q, answer=:a, sort_order=:ord WHERE faq_id=:id');
            $upd->execute([':q' => $q, ':a' => $a, ':ord' => $ord, ':id' => $id]);
            set_flash('success', 'แก้ไขคำถามเรียบร้อยแล้ว');
            redirect('admin/faq/index.php');
        }
    }
}

$adminTitle = 'แก้ไขคำถามที่พบบ่อย';
$adminActive = 'faq';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="cd-card p-4" style="max-width: 680px;">
    <?php if ($error !== ''): ?><div class="alert alert-danger small"><?= e($error) ?></div><?php endif; ?>
    <form method="POST">
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label fw-semibold small">คำถาม *</label><input type="text" name="question" class="form-control" required value="<?= e($f['question']) ?>"></div>
        <div class="mb-3"><label class="form-label fw-semibold small">คำตอบ *</label><textarea name="answer" rows="4" class="form-control" required><?= e($f['answer']) ?></textarea></div>
        <div class="mb-4"><label class="form-label fw-semibold small">ลำดับ</label><input type="number" name="sort_order" class="form-control" value="<?= (int) $f['sort_order'] ?>"></div>
        <button type="submit" class="btn btn-cd-blue btn-sm">บันทึกการแก้ไข</button>
        <a href="<?= e(url('admin/faq/index.php')) ?>" class="btn btn-outline-secondary btn-sm">ยกเลิก</a>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
