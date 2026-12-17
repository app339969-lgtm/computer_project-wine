<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';
require_login();

$adminTitle = 'จัดการข้อมูลบุคลากรและครูผู้สอน';
$adminActive = 'teachers';
$teachers = getDB()->query('SELECT teacher_id, full_name, position, education, specialty, image, sort_order FROM teachers ORDER BY sort_order ASC, teacher_id ASC')->fetchAll();
$totalTeachers = count($teachers);

require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <span class="text-muted small">ทั้งหมด <?= $totalTeachers ?> ท่าน (กดปุ่ม ▲ / ▼ เพื่อสลับลำดับได้ทันที)</span>
    <a href="<?= e(url('admin/teachers/create.php')) ?>" class="btn btn-cd-blue btn-sm"><i class="fa-solid fa-plus me-1"></i>เพิ่มบุคลากร</a>
</div>

<div class="cd-card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead>
                <tr>
                    <th style="width:96px;">ลำดับ</th>
                    <th style="width:72px;">รูป</th>
                    <th>ชื่อ-นามสกุล</th>
                    <th>ตำแหน่ง</th>
                    <th>วุฒิการศึกษา</th>
                    <th>ด้าน</th>
                    <th class="text-end">จัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($teachers as $idx => $t): ?>
                    <tr>
                        <td>
                            <div class="d-inline-flex align-items-center gap-1">
                                <span class="badge bg-light text-dark border me-1"><?= $idx + 1 ?></span>
                                <form action="<?= e(url('admin/teachers/reorder.php')) ?>" method="POST" class="d-inline">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int) $t['teacher_id'] ?>">
                                    <input type="hidden" name="dir" value="up">
                                    <button type="submit" class="btn btn-sm btn-outline-secondary px-1 py-0" title="เลื่อนขึ้น" <?= $idx === 0 ? 'disabled' : '' ?>>
                                        <i class="fa-solid fa-caret-up"></i>
                                    </button>
                                </form>
                                <form action="<?= e(url('admin/teachers/reorder.php')) ?>" method="POST" class="d-inline">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int) $t['teacher_id'] ?>">
                                    <input type="hidden" name="dir" value="down">
                                    <button type="submit" class="btn btn-sm btn-outline-secondary px-1 py-0" title="เลื่อนลง" <?= $idx === $totalTeachers - 1 ? 'disabled' : '' ?>>
                                        <i class="fa-solid fa-caret-down"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                        <td>
                            <img src="<?= e(image_src($t['image'], 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&q=80')) ?>"
                                 alt="<?= e($t['full_name']) ?>" class="rounded-circle" style="width:44px;height:44px;object-fit:cover;">
                        </td>
                        <td class="fw-semibold"><?= e($t['full_name']) ?></td>
                        <td><?= e($t['position']) ?></td>
                        <td class="text-muted"><?= e($t['education'] ?? '') ?></td>
                        <td class="text-muted"><?= e($t['specialty'] ?? '') ?></td>
                        <td class="text-end text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                <a href="<?= e(url('admin/teachers/edit.php?id=' . (int) $t['teacher_id'])) ?>" class="btn btn-sm btn-outline-primary" title="แก้ไข"><i class="fa-solid fa-pen"></i></a>
                                <form action="<?= e(url('admin/teachers/delete.php')) ?>" method="POST" class="d-inline js-delete-form" data-item-name="<?= e($t['full_name']) ?>">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int) $t['teacher_id'] ?>">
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
