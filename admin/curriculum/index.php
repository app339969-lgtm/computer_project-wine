<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';
require_login();

$adminTitle = 'จัดการข้อมูลหลักสูตร';
$adminActive = 'curriculum';
$list = getDB()->query('SELECT * FROM curriculum ORDER BY curriculum_id ASC')->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <span class="text-muted small">ทั้งหมด <?= count($list) ?> หลักสูตร</span>
    <a href="<?= e(url('admin/curriculum/create.php')) ?>" class="btn btn-cd-blue btn-sm"><i class="fa-solid fa-plus me-1"></i>เพิ่มหลักสูตร</a>
</div>

<div class="cd-card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead><tr><th>ชื่อหลักสูตร</th><th>ระดับ</th><th>ระยะเวลา</th><th class="text-end">จัดการ</th></tr></thead>
            <tbody>
                <?php foreach ($list as $c): ?>
                    <tr>
                        <td class="fw-semibold"><?= e($c['curriculum_name']) ?></td>
                        <td><span class="badge bg-primary"><?= e($c['education_level']) ?></span></td>
                        <td><?= e($c['duration']) ?></td>
                        <td class="text-end text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                <a href="<?= e(url('admin/curriculum/edit.php?id=' . (int) $c['curriculum_id'])) ?>" class="btn btn-sm btn-outline-primary" title="แก้ไข"><i class="fa-solid fa-pen"></i></a>
                                <form action="<?= e(url('admin/curriculum/delete.php')) ?>" method="POST" class="d-inline js-delete-form" data-item-name="<?= e($c['curriculum_name']) ?>">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int) $c['curriculum_id'] ?>">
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
