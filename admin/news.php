<?php
declare(strict_types=1);

require_once __DIR__ . '/../backend/auth_check.php';

$adminTitle = 'จัดการข่าวประชาสัมพันธ์';
$pdo = getDB();
$editItem = null;

if ($pdo) {
    $editId = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT) ?: 0;
    if ($editId > 0) {
        $stmt = $pdo->prepare('SELECT * FROM news WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $editId]);
        $editItem = $stmt->fetch() ?: null;
    }
    $newsList = $pdo->query('SELECT * FROM news ORDER BY published_at DESC, id DESC')->fetchAll();
} else {
    $newsList = [];
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="cd-card p-4">
            <h5 class="fw-bold text-primary mb-3">
                <?= $editItem ? 'แก้ไขข่าวประชาสัมพันธ์' : 'เพิ่มข่าวประชาสัมพันธ์ใหม่' ?>
            </h5>
            <form action="/backend/news_handler.php" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="<?= $editItem ? 'update' : 'create' ?>">
                <?php if ($editItem): ?>
                    <input type="hidden" name="id" value="<?= (int) $editItem['id'] ?>">
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label fw-semibold">หัวข้อข่าว <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" required value="<?= e($editItem['title'] ?? '') ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">หมวดหมู่</label>
                    <select name="category" class="form-select">
                        <?php foreach (['ประชาสัมพันธ์', 'กิจกรรม', 'ผลงานนักศึกษา', 'รับสมัครนักศึกษา'] as $cat): ?>
                            <option value="<?= e($cat) ?>" <?= ($editItem['category'] ?? '') === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">สรุปย่อ <span class="text-danger">*</span></label>
                    <textarea name="summary" rows="2" class="form-control" required><?= e($editItem['summary'] ?? '') ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">เนื้อหาข่าว <span class="text-danger">*</span></label>
                    <textarea name="content" rows="4" class="form-control" required><?= e($editItem['content'] ?? '') ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">อัปโหลดรูปภาพข่าว (JPG/PNG/WEBP ไม่เกิน 2MB)</label>
                    <input type="file" name="image_file" accept="image/jpeg,image/png,image/webp" class="form-control" data-preview-target="#newsPreview">
                    <img id="newsPreview" src="<?= e($editItem['image_url'] ?? '') ?>"
                         class="img-fluid rounded-3 mt-2 <?= empty($editItem['image_url']) ? 'd-none' : '' ?>" style="max-height: 150px;">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">หรือระบุ URL รูปภาพ (แนะนำสำหรับ Vercel)</label>
                    <input type="url" name="image_url" class="form-control" placeholder="https://..." value="<?= e($editItem['image_url'] ?? '') ?>">
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="is_published" id="isPublished"
                           <?= !isset($editItem) || (int) $editItem['is_published'] === 1 ? 'checked' : '' ?>>
                    <label class="form-check-label" for="isPublished">เผยแพร่บนหน้าเว็บไซต์</label>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-cd-primary">
                        <i class="bi bi-save me-1"></i><?= $editItem ? 'บันทึกการแก้ไข' : 'เพิ่มข่าว' ?>
                    </button>
                    <?php if ($editItem): ?>
                        <a href="/admin/news.php" class="btn btn-outline-secondary">ยกเลิก</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="cd-card p-4">
            <h5 class="fw-bold text-primary mb-3">รายการข่าวทั้งหมด (<?= count($newsList) ?>)</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle small">
                    <thead>
                        <tr><th>ข่าว</th><th>หมวดหมู่</th><th>สถานะ</th><th class="text-end">จัดการ</th></tr>
                    </thead>
                    <tbody>
                        <?php if (empty($newsList)): ?>
                            <tr><td colspan="4" class="text-center text-muted py-4">ยังไม่มีข่าวประชาสัมพันธ์</td></tr>
                        <?php else: ?>
                            <?php foreach ($newsList as $n): ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold"><?= e($n['title']) ?></div>
                                        <div class="text-muted"><?= format_date_th($n['published_at']) ?> • <?= (int) $n['views'] ?> views</div>
                                    </td>
                                    <td><span class="badge cd-badge-category"><?= e($n['category']) ?></span></td>
                                    <td>
                                        <?= (int) $n['is_published'] === 1 ? '<span class="badge bg-success">เผยแพร่</span>' : '<span class="badge bg-secondary">ซ่อน</span>' ?>
                                    </td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-1">
                                            <a href="/admin/news.php?edit=<?= (int) $n['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                            <form action="/backend/news_handler.php" method="POST" onsubmit="return confirm('ยืนยันการลบข่าวนี้?');">
                                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?= (int) $n['id'] ?>">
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
