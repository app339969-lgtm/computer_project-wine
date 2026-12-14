<?php
declare(strict_types=1);

require_once __DIR__ . '/../backend/auth_check.php';

$adminTitle = 'จัดการข้อมูลหลักสูตร';
$pdo = getDB();
$editItem = null;

if ($pdo) {
    $editId = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT) ?: 0;
    if ($editId > 0) {
        $stmt = $pdo->prepare('SELECT * FROM curriculum WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $editId]);
        $editItem = $stmt->fetch() ?: null;
    }
    $curriculums = $pdo->query(
        'SELECT c.*, t.full_name AS coordinator_name
         FROM curriculum c
         LEFT JOIN teachers t ON c.coordinator_id = t.id
         ORDER BY c.id ASC'
    )->fetchAll();
    $teachers = $pdo->query('SELECT id, full_name FROM teachers ORDER BY display_order ASC, id ASC')->fetchAll();
} else {
    $curriculums = [];
    $teachers = [];
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="cd-card p-4">
            <h5 class="fw-bold text-primary mb-3">
                <?= $editItem ? 'แก้ไขข้อมูลหลักสูตร' : 'เพิ่มหลักสูตรใหม่' ?>
            </h5>
            <form action="/backend/curriculum_handler.php" method="POST" class="needs-validation" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="<?= $editItem ? 'update' : 'create' ?>">
                <?php if ($editItem): ?>
                    <input type="hidden" name="id" value="<?= (int) $editItem['id'] ?>">
                <?php endif; ?>

                <div class="row g-2 mb-3">
                    <div class="col-md-5">
                        <label class="form-label fw-semibold">รหัสหลักสูตร <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control" required value="<?= e($editItem['code'] ?? '') ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">ระดับ <span class="text-danger">*</span></label>
                        <select name="level" class="form-select" required>
                            <?php foreach (['ปวช.', 'ปวส.', 'ปริญญาตรี'] as $lvl): ?>
                                <option value="<?= e($lvl) ?>" <?= ($editItem['level'] ?? '') === $lvl ? 'selected' : '' ?>><?= e($lvl) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">ระยะเวลา <span class="text-danger">*</span></label>
                        <input type="text" name="duration" class="form-control" required placeholder="2 ปี" value="<?= e($editItem['duration'] ?? '') ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">ชื่อหลักสูตร <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" required value="<?= e($editItem['title'] ?? '') ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">คำอธิบายหลักสูตร <span class="text-danger">*</span></label>
                    <textarea name="description" rows="3" class="form-control" required><?= e($editItem['description'] ?? '') ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">สรุปกลุ่มวิชาสำคัญ</label>
                    <textarea name="subjects_summary" rows="2" class="form-control"><?= e($editItem['subjects_summary'] ?? '') ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">อาจารย์ผู้รับผิดชอบหลักสูตร</label>
                    <select name="coordinator_id" class="form-select">
                        <option value="">-- ไม่ระบุ --</option>
                        <?php foreach ($teachers as $t): ?>
                            <option value="<?= (int) $t['id'] ?>" <?= (int) ($editItem['coordinator_id'] ?? 0) === (int) $t['id'] ? 'selected' : '' ?>>
                                <?= e($t['full_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-cd-primary">
                        <i class="bi bi-save me-1"></i><?= $editItem ? 'บันทึกการแก้ไข' : 'เพิ่มหลักสูตร' ?>
                    </button>
                    <?php if ($editItem): ?>
                        <a href="/admin/curriculum.php" class="btn btn-outline-secondary">ยกเลิก</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="cd-card p-4">
            <h5 class="fw-bold text-primary mb-3">รายการหลักสูตร (<?= count($curriculums) ?>)</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle small">
                    <thead>
                        <tr><th>รหัส</th><th>ชื่อหลักสูตร</th><th>ผู้รับผิดชอบ</th><th class="text-end">จัดการ</th></tr>
                    </thead>
                    <tbody>
                        <?php if (empty($curriculums)): ?>
                            <tr><td colspan="4" class="text-center text-muted py-4">ยังไม่มีข้อมูลหลักสูตร</td></tr>
                        <?php else: ?>
                            <?php foreach ($curriculums as $c): ?>
                                <tr>
                                    <td><span class="badge bg-warning text-dark"><?= e($c['code']) ?></span></td>
                                    <td>
                                        <div class="fw-semibold"><?= e($c['title']) ?></div>
                                        <div class="text-muted"><?= e($c['level']) ?> • <?= e($c['duration']) ?></div>
                                    </td>
                                    <td><?= e($c['coordinator_name'] ?? '-') ?></td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-1">
                                            <a href="/admin/curriculum.php?edit=<?= (int) $c['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                            <form action="/backend/curriculum_handler.php" method="POST" onsubmit="return confirm('ยืนยันการลบหลักสูตรนี้?');">
                                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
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
