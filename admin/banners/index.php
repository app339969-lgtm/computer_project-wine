<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';
require_login();

$adminTitle = 'จัดการภาพแบนเนอร์';
$adminActive = 'banners';
$banners = getDB()->query('SELECT * FROM banners ORDER BY sort_order ASC, banner_id ASC')->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <span class="text-muted small">ทั้งหมด <?= count($banners) ?> รายการ</span>
    <a href="<?= e(url('admin/banners/create.php')) ?>" class="btn btn-cd-blue btn-sm"><i class="fa-solid fa-plus me-1"></i>เพิ่มแบนเนอร์</a>
</div>

<div class="cd-card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead><tr><th>ลำดับ</th><th>ชื่อแบนเนอร์</th><th>สถานะ</th><th class="text-end">จัดการ</th></tr></thead>
            <tbody>
                <?php foreach ($banners as $b): ?>
                    <tr>
                        <td><?= (int) $b['sort_order'] ?></td>
                        <td class="fw-semibold"><?= e($b['title']) ?></td>
                        <td><?= $b['status'] === 'active' ? '<span class="badge bg-success">เปิดใช้งาน</span>' : '<span class="badge bg-secondary">ปิด</span>' ?></td>
                        <td class="text-end text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                <a href="<?= e(url('admin/banners/edit.php?id=' . (int) $b['banner_id'])) ?>" class="btn btn-sm btn-outline-primary" title="แก้ไข"><i class="fa-solid fa-pen"></i></a>
                                <form action="<?= e(url('admin/banners/delete.php')) ?>" method="POST" class="d-inline js-delete-form" data-item-name="<?= e($b['title']) ?>">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int) $b['banner_id'] ?>">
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
