<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';
require_login();

$adminTitle = 'จัดการกิจกรรมและภาพถ่าย';
$adminActive = 'gallery';
$list = getDB()->query(
    'SELECT g.*, (SELECT COUNT(*) FROM gallery_images gi WHERE gi.gallery_id = g.gallery_id) AS img_count
     FROM gallery g ORDER BY g.event_date DESC, g.gallery_id DESC'
)->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <span class="text-muted small">ทั้งหมด <?= count($list) ?> กิจกรรม</span>
    <a href="<?= e(url('admin/gallery/create.php')) ?>" class="btn btn-cd-blue btn-sm"><i class="fa-solid fa-plus me-1"></i>เพิ่มกิจกรรมใหม่</a>
</div>

<div class="cd-card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead><tr><th>ชื่อกิจกรรม</th><th>วันที่จัดกิจกรรม</th><th>รูปในอัลบั้ม</th><th class="text-end">จัดการ</th></tr></thead>
            <tbody>
                <?php foreach ($list as $g): ?>
                    <tr>
                        <td class="fw-semibold"><?= e($g['title']) ?></td>
                        <td><?= format_date_th($g['event_date']) ?></td>
                        <td><span class="badge cd-badge-category"><?= (int) $g['img_count'] ?> ภาพ</span></td>
                        <td class="text-end text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                <a href="<?= e(url('admin/gallery/edit.php?id=' . (int) $g['gallery_id'])) ?>" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i> แก้ไข / อัลบั้ม</a>
                                <form action="<?= e(url('admin/gallery/delete.php')) ?>" method="POST" class="d-inline js-delete-form" data-item-name="<?= e($g['title']) ?>">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int) $g['gallery_id'] ?>">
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
