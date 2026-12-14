<?php
declare(strict_types=1);

require_once __DIR__ . '/../backend/auth_check.php';

$adminTitle = 'จัดการข้อมูลครูผู้สอน';
$pdo = getDB();
$editItem = null;

if ($pdo) {
    $editId = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT) ?: 0;
    if ($editId > 0) {
        $stmt = $pdo->prepare('SELECT * FROM teachers WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $editId]);
        $editItem = $stmt->fetch() ?: null;
    }
    $teachers = $pdo->query('SELECT * FROM teachers ORDER BY display_order ASC, id ASC')->fetchAll();
} else {
    $teachers = [];
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="cd-card p-4">
            <h5 class="fw-bold text-primary mb-3">
                <?= $editItem ? 'แก้ไขข้อมูลครูผู้สอน' : 'เพิ่มข้อมูลครูผู้สอนใหม่' ?>
            </h5>
            <form action="/backend/teacher_handler.php" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="<?= $editItem ? 'update' : 'create' ?>">
                <?php if ($editItem): ?>
                    <input type="hidden" name="id" value="<?= (int) $editItem['id'] ?>">
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label fw-semibold">ชื่อ-นามสกุล <span class="text-danger">*</span></label>
                    <input type="text" name="full_name" class="form-control" required value="<?= e($editItem['full_name'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">ตำแหน่ง <span class="text-danger">*</span></label>
                    <input type="text" name="position" class="form-control" required value="<?= e($editItem['position'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">ความเชี่ยวชาญ <span class="text-danger">*</span></label>
                    <input type="text" name="specialty" class="form-control" required value="<?= e($editItem['specialty'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">วุฒิการศึกษา</label>
                    <input type="text" name="education" class="form-control" value="<?= e($editItem['education'] ?? '') ?>">
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">อีเมล</label>
                        <input type="email" name="email" class="form-control" value="<?= e($editItem['email'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">เบอร์โทรศัพท์</label>
                        <input type="text" name="phone" class="form-control" value="<?= e($editItem['phone'] ?? '') ?>">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">อัปโหลดรูปโปรไฟล์</label>
                    <input type="file" name="photo_file" accept="image/jpeg,image/png,image/webp" class="form-control" data-preview-target="#teacherPreview">
                    <img id="teacherPreview" src="<?= e($editItem['photo_url'] ?? '') ?>"
                         class="img-fluid rounded-3 mt-2 <?= empty($editItem['photo_url']) ? 'd-none' : '' ?>" style="max-height: 140px;">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">หรือระบุ URL รูปภาพ</label>
                    <input type="url" name="photo_url" class="form-control" placeholder="https://..." value="<?= e($editItem['photo_url'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">ลำดับการแสดงผล</label>
                    <input type="number" name="display_order" class="form-control" value="<?= (int) ($editItem['display_order'] ?? 0) ?>">
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-cd-primary">
                        <i class="bi bi-save me-1"></i><?= $editItem ? 'บันทึกการแก้ไข' : 'เพิ่มข้อมูล' ?>
                    </button>
                    <?php if ($editItem): ?>
                        <a href="/admin/teachers.php" class="btn btn-outline-secondary">ยกเลิก</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="cd-card p-4">
            <h5 class="fw-bold text-primary mb-3">รายชื่อบุคลากร (<?= count($teachers) ?>)</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle small">
                    <thead>
                        <tr><th>ชื่อ-นามสกุล</th><th>ตำแหน่ง</th><th>ความเชี่ยวชาญ</th><th class="text-end">จัดการ</th></tr>
                    </thead>
                    <tbody>
                        <?php if (empty($teachers)): ?>
                            <tr><td colspan="4" class="text-center text-muted py-4">ยังไม่มีข้อมูลครูผู้สอน</td></tr>
                        <?php else: ?>
                            <?php foreach ($teachers as $t): ?>
                                <tr>
                                    <td class="fw-semibold"><?= e($t['full_name']) ?></td>
                                    <td><?= e($t['position']) ?></td>
                                    <td class="text-muted"><?= e($t['specialty']) ?></td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-1">
                                            <a href="/admin/teachers.php?edit=<?= (int) $t['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                            <form action="/backend/teacher_handler.php" method="POST" onsubmit="return confirm('ยืนยันการลบข้อมูลครูท่านนี้?');">
                                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?= (int) $t['id'] ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
