<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';
require_login();

$adminTitle = 'จัดการคำถามที่พบบ่อย (FAQ)';
$adminActive = 'faq';
$faqs = getDB()->query('SELECT * FROM faqs ORDER BY sort_order ASC, faq_id ASC')->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <span class="text-muted small">ทั้งหมด <?= count($faqs) ?> คำถาม</span>
    <a href="<?= e(url('admin/faq/create.php')) ?>" class="btn btn-cd-blue btn-sm"><i class="fa-solid fa-plus me-1"></i>เพิ่มคำถาม</a>
</div>

<div class="cd-card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead><tr><th>ลำดับ</th><th>คำถาม</th><th>คำตอบ</th><th class="text-end">จัดการ</th></tr></thead>
            <tbody>
                <?php foreach ($faqs as $f): ?>
                    <tr>
                        <td><?= (int) $f['sort_order'] ?></td>
                        <td class="fw-semibold"><?= e($f['question']) ?></td>
                        <td class="text-muted"><?= e($f['answer']) ?></td>
                        <td class="text-end text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                <a href="<?= e(url('admin/faq/edit.php?id=' . (int) $f['faq_id'])) ?>" class="btn btn-sm btn-outline-primary" title="แก้ไข"><i class="fa-solid fa-pen"></i></a>
                                <form action="<?= e(url('admin/faq/delete.php')) ?>" method="POST" class="d-inline js-delete-form" data-item-name="<?= e($f['question']) ?>">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int) $f['faq_id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="ลบ"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
